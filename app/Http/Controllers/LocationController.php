<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Services\GeocoderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LocationController extends Controller
{
    public function __construct(private GeocoderService $geocoder)
    {
    }

    /**
     * Semua admin (UPZ, BAZNAS, Super Admin) melihat seluruh lokasi.
     *
     * Sebelumnya admin UPZ difilter created_by = dirinya, sehingga lokasi
     * milik BAZNAS tidak terlihat sama sekali (hasilnya 0 lokasi).
     */
    private function scoped()
    {
        return Location::query();
    }

    /**
     * Semua admin boleh MELIHAT dan MENGUBAH lokasi mana pun.
     * Yang dibatasi hanya tipe lokasi yang boleh dibuat admin UPZ.
     */
    private function authorizeOwn(Location $location): void
    {
        // sengaja kosong — akses lihat & ubah dibuka untuk semua admin
    }

    /**
     * Hak hapus: hanya Super Admin dan Admin BAZNAS.
     * Admin UPZ hanya boleh melihat dan mengubah.
     */
    private function authorizeDelete(): void
    {
        abort_unless(
            Auth::user()->isSuperAdmin() || Auth::user()->isAdminBaznas(),
            403,
            __('Admin UPZ hanya dapat melihat dan mengubah lokasi, tidak menghapus.')
        );
    }

    public function index()
    {
        $q = request('q');
        $locations = $this->scoped()
            ->when($q, fn ($query) => $query->where('name', 'like', "%$q%"))
            ->latest()->paginate(10)->withQueryString();
        $u = Auth::user();
        return view('dashboard.admin-locations', compact('locations', 'u'));
    }

    public function create()
    {
        return view('dashboard.admin-location-form', ['location' => new Location()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->resolveCoordinates($data, $request);
        $data['created_by'] = Auth::id();
        // Admin UPZ tidak boleh membuat lokasi bertipe baznas
        if (Auth::user()->isAdminUpz() && $data['type'] === 'baznas') {
            $data['type'] = 'upz';
        }
        Location::create($data);
        $home = Auth::user()->isSuperAdmin() ? 'super.locations' : 'admin.locations.index';
        return redirect()->route($home)->with('success', __('Lokasi berhasil ditambahkan.'));
    }

    public function edit(Location $location)
    {
        $this->authorizeOwn($location);
        return view('dashboard.admin-location-form', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $this->authorizeOwn($location);
        $data = $this->validated($request);
        $data = $this->resolveCoordinates($data, $request);
        if (Auth::user()->isAdminUpz() && $data['type'] === 'baznas') {
            $data['type'] = $location->type;
        }
        $location->update($data);
        $home = Auth::user()->isSuperAdmin() ? 'super.locations' : 'admin.locations.index';
        return redirect()->route($home)->with('success', __('Lokasi berhasil diperbarui.'));
    }

    public function destroy(Location $location)
    {
        $this->authorizeDelete();
        $location->delete();
        $home = Auth::user()->isSuperAdmin() ? 'super.locations' : 'admin.locations.index';
        return redirect()->route($home)->with('success', __('Lokasi berhasil dihapus.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:255'],
            'kelurahan' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'type' => ['required', Rule::in(['baznas', 'upz', 'warga'])],
            'description' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:30'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => __('Nama lokasi wajib diisi.'),
            'address.required' => __('Alamat wajib diisi.'),
            'latitude.between' => 'Latitude harus antara -90 sampai 90.',
            'longitude.between' => 'Longitude harus antara -180 sampai 180.',
        ]) + ['is_active' => $request->boolean('is_active', true)];
    }

    /**
     * Endpoint AJAX: deteksi & verifikasi koordinat dari alamat.
     * Dipakai tombol "Deteksi & verifikasi alamat" pada form lokasi.
     */
    public function geocode(Request $request)
    {
        $data = $request->validate([
            'address' => ['required', 'string'],
            'kelurahan' => ['nullable', 'string'],
            'kecamatan' => ['nullable', 'string'],
        ]);

        $citySuffix = 'Banjarbaru, Kalimantan Selatan, Indonesia';
        $queries = array_filter([
            trim(implode(', ', array_filter([$data['address'], $data['kelurahan'] ?? null, $data['kecamatan'] ?? null, $citySuffix]))),
            trim(implode(', ', array_filter([$data['address'], $data['kecamatan'] ?? null, $citySuffix]))),
            trim(implode(', ', array_filter([$data['kelurahan'] ?? null, $data['kecamatan'] ?? null, $citySuffix]))),
            trim(implode(', ', array_filter([$data['kecamatan'] ?? null, $citySuffix]))),
        ]);

        $geo = $this->geocoder->geocodeFirstInBanjarbaru($queries);

        if (!$geo) {
            return response()->json([
                'ok' => false,
                'message' => __('Alamat tidak ditemukan. Periksa kembali atau isi koordinat manual.'),
            ]);
        }

        if (!$this->geocoder->isInBanjarbaru($geo)) {
            return response()->json([
                'ok' => false,
                'message' => __('Alamat berada di luar Kota Banjarbaru. Saat ini aplikasi berfokus pada Banjarbaru.'),
            ]);
        }

        return response()->json([
            'ok' => true,
            'lat' => $geo['lat'],
            'lng' => $geo['lng'],
        ]);
    }

    /**
     * Isi koordinat otomatis bila admin tidak mengisi latitude/longitude.
     * Koordinat di luar Kota Banjarbaru ditolak.
     */
    private function resolveCoordinates(array $data, Request $request): array
    {
        // Jika admin mengisi koordinat manual, pakai itu (tanpa cek wilayah).
        if (filled($request->input('latitude')) || filled($request->input('longitude'))) {
            return $data;
        }

        $citySuffix = 'Banjarbaru, Kalimantan Selatan, Indonesia';
        $queries = array_filter([
            trim(implode(', ', array_filter([$request->input('address'), $request->input('kelurahan'), $request->input('kecamatan'), $citySuffix]))),
            trim(implode(', ', array_filter([$request->input('address'), $request->input('kecamatan'), $citySuffix]))),
            trim(implode(', ', array_filter([$request->input('kelurahan'), $request->input('kecamatan'), $citySuffix]))),
            trim(implode(', ', array_filter([$request->input('kecamatan'), $citySuffix]))),
        ]);

        $geo = $this->geocoder->geocodeFirstInBanjarbaru($queries);

        if (!$geo || !$this->geocoder->isInBanjarbaru($geo)) {
            throw ValidationException::withMessages([
                'latitude' => __('Alamat berada di luar Kota Banjarbaru atau tidak ditemukan. Isi koordinat manual jika yakin.'),
            ]);
        }

        $data['latitude'] = $geo['lat'];
        $data['longitude'] = $geo['lng'];

        return $data;
    }
}
