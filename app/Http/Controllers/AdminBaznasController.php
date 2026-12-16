<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Location;
use App\Models\InstitutionProfile;
use App\Models\WargaProfile;
use App\Models\ZakatRecord;
use App\Services\ZakatRecordExport;
use App\Services\GeocoderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class AdminBaznasController extends Controller
{
    public function __construct(private GeocoderService $geocoder)
    {
    }

    /**
     * Dashboard admin BAZNAS/UPZ: kelola warga & penerima zakat.
     */
    public function index()
    {
        $u = Auth::user();
        $q = request('q');

        $warga = User::where('role', 'user')->with('wargaProfile')
            ->when($q, fn ($query) => $query->where(function ($qq) use ($q) {
                $qq->where('name', 'like', "%$q%")
                   ->orWhereHas('wargaProfile', fn ($p) => $p->where('nik', 'like', "%$q%"));
            }))
            ->orderBy('name')->paginate(15)->withQueryString();

        // Warga yang baru dibuat / belum diverifikasi kategorinya
        $pendingWarga = User::where('role', 'user')->with('wargaProfile')
            ->whereHas('wargaProfile', fn ($q) => $q->where(function ($q2) {
                $q2->where('category_approved', false)->orWhereNull('category_approved');
            }))
            ->orderBy('created_at', 'desc')->get();

        $totalPenerima = User::where('role', 'user')
            ->whereHas('wargaProfile', fn ($q) => $q->whereIn('zakat_category', ['penerima_fakir', 'penerima_miskin', 'penerima_gharimin']))
            ->count();

        $totalPemberi = User::where('role', 'user')
            ->whereHas('wargaProfile', fn ($q) => $q->where('zakat_category', 'pemberi'))
            ->count();

        $totalRecords = ZakatRecord::count();

        $locations = ($u->isAdminUpz() ? Location::where('created_by', $u->id) : Location::query())
            ->orderBy('name')->get();

        return view('dashboard.admin-baznas', compact('warga', 'pendingWarga', 'totalPenerima', 'totalPemberi', 'totalRecords', 'locations'));
    }

    /**
     * Tambah warga penerima zakat (buat user + profile sekaligus).
     */
    public function storeWarga(Request $request)
    {
        $u = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'nik' => ['required', 'string', 'max:16', 'unique:warga_profiles,nik'],
            'gender' => ['required', 'string', 'in:male,female'],
            'birth_date' => ['required', 'date'],
            'birth_place' => ['required', 'string', 'max:100'],
            'marital_status' => ['required', 'string', 'in:single,married,divorced,widowed'],
            'occupation' => ['required', 'string', 'max:100'],
            'dependents_count' => ['required', 'integer', 'min:0', 'max:50'],
            'monthly_income' => ['required', 'numeric', 'min:0'],
            'monthly_expense' => ['required', 'numeric', 'min:0'],
            'debt_amount' => ['required', 'numeric', 'min:0'],
            'asset_value' => ['required', 'numeric', 'min:0'],
            'address_line1' => ['required', 'string', 'max:255'],
            // Lokasi (sekaligus menambah lokasi)
            'location_mode' => ['nullable', 'string', 'in:existing,new'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'new_location_name' => ['nullable', 'string', 'max:255'],
            'new_location_address' => ['nullable', 'string', 'max:255'],
            'new_location_kelurahan' => ['nullable', 'string', 'max:100'],
            'new_location_kecamatan' => ['nullable', 'string', 'max:100'],
            'new_location_phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => 'user',
            'is_active' => true,
        ]);

        $profile = new WargaProfile([
            'user_id' => $user->id,
            'full_name' => $data['name'],
            'nik' => $data['nik'],
            'gender' => $data['gender'],
            'birth_date' => $data['birth_date'],
            'birth_place' => $data['birth_place'],
            'marital_status' => $data['marital_status'],
            'occupation' => $data['occupation'],
            'dependents_count' => $data['dependents_count'],
            'monthly_income' => $data['monthly_income'],
            'monthly_expense' => $data['monthly_expense'],
            'debt_amount' => $data['debt_amount'],
            'asset_value' => $data['asset_value'],
            'address_line1' => $data['address_line1'],
        ]);

        // ==== Lokasi: pilih yang ada / buat baru ====
        $locationId = null;
        if (($request->input('location_mode') ?? '') === 'new' && $request->filled('new_location_name')) {
            $street = $request->input('new_location_address') ?: $data['address_line1'];
            $kelurahan = $request->input('new_location_kelurahan');
            $kecamatan = $request->input('new_location_kecamatan');
            $citySuffix = 'Banjarbaru, Kalimantan Selatan, Indonesia';

            // Jika admin memakai "Pin dari Peta" (koordinat presisi), pakai
            // langsung (tetap divalidasi dalam area Banjarbaru).
            $manualLat = $request->input('new_location_lat');
            $manualLng = $request->input('new_location_lng');

            if ($manualLat !== null && $manualLat !== '' && $manualLng !== null && $manualLng !== '') {
                $geo = [
                    'lat' => (float) $manualLat,
                    'lng' => (float) $manualLng,
                    'display_name' => 'Pin manual',
                ];

                if (!$this->geocoder->isInBanjarbaru($geo)) {
                    throw ValidationException::withMessages([
                        'new_location_address' => __('Titik pin berada di luar Kota Banjarbaru. Pilih titik di dalam Kota Banjarbaru.'),
                    ]);
                }
            } else {
                // Coba dari yang paling lengkap ke paling ringkas (fallback),
                // karena alamat penuh sering terlalu rinci untuk Nominatim.
                $queries = array_filter([
                    trim(implode(', ', array_filter([$street, $kelurahan, $kecamatan, $citySuffix]))),
                    trim(implode(', ', array_filter([$street, $kecamatan, $citySuffix]))),
                    trim(implode(', ', array_filter([$kelurahan, $kecamatan, $citySuffix]))),
                    trim(implode(', ', array_filter([$kecamatan, $citySuffix]))),
                ]);

                $geo = $this->geocoder->geocodeFirstInBanjarbaru($queries);

                if (!$geo) {
                    throw ValidationException::withMessages([
                        'new_location_address' => __('Alamat warga berada di luar Kota Banjarbaru atau tidak ditemukan. Warga di luar Banjarbaru belum dapat ditambahkan.'),
                    ]);
                }
            }

            $loc = Location::create([
                'name' => $request->input('new_location_name'),
                'address' => $request->input('new_location_address') ?: $data['address_line1'],
                'kelurahan' => $request->input('new_location_kelurahan') ?: 'Banjarbaru',
                'kecamatan' => $request->input('new_location_kecamatan') ?: '',
                'latitude' => $geo['lat'],
                'longitude' => $geo['lng'],
                'type' => $u->isAdminBaznas() ? 'baznas' : 'upz',
                'phone' => $request->input('new_location_phone'),
                'is_active' => true,
                'created_by' => $u->id,
            ]);
            $locationId = $loc->id;
        } elseif ($request->filled('location_id')) {
            $locationId = $request->input('location_id');
        }

        $profile->location_id = $locationId;

        // Kategorisasi otomatis
        $result = $profile->autoCategorize();
        $profile->zakat_category = $result['category'];
        $profile->zakat_category_reason = $result['reason'];
        $profile->save();

        return redirect()->route('admin.baznas')->with('success', "Warga {$data['name']} berhasil ditambahkan sebagai penerima zakat.");
    }

    /**
     * Tampilkan detail warga (termasuk profil + catatan).
     */
    public function showWarga(User $user)
    {
        $profile = $user->wargaProfile;
        $records = $user->zakatRecords()->latest()->get();
        $locations = \App\Models\Location::where('is_active', true)->orderBy('name')->get();
        return view('dashboard.admin-warga-detail', compact('user', 'profile', 'records', 'locations'));
    }

    /**
     * Edit data warga (profil).
     */
    public function editWarga(User $user)
    {
        $profile = $user->wargaProfile ?? $user->wargaProfile()->firstOrCreate(['user_id' => $user->id, 'full_name' => $user->name]);
        return view('dashboard.admin-warga-edit', compact('user', 'profile'));
    }

    /**
     * Simpan edit warga.
     */
    public function updateWarga(Request $request, User $user)
    {
        $profile = $user->wargaProfile;
        if (!$profile) {
            $profile = $user->wargaProfile()->create(['user_id' => $user->id, 'full_name' => $user->name]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:16', 'unique:warga_profiles,nik,' . $profile->id],
            'gender' => ['required', 'string', 'in:male,female'],
            'birth_date' => ['required', 'date'],
            'birth_place' => ['required', 'string', 'max:100'],
            'marital_status' => ['required', 'string', 'in:single,married,divorced,widowed'],
            'occupation' => ['required', 'string', 'max:100'],
            'dependents_count' => ['required', 'integer', 'min:0', 'max:50'],
            'monthly_income' => ['required', 'numeric', 'min:0'],
            'monthly_expense' => ['required', 'numeric', 'min:0'],
            'debt_amount' => ['required', 'numeric', 'min:0'],
            'asset_value' => ['required', 'numeric', 'min:0'],
            'address_line1' => ['required', 'string', 'max:255'],
        ]);

        // Kategori otomatis — hitung di salinan, jangan rusak atribut $profile
        // (setRawAttributes() membuang id sehingga update() tak mengenai baris apa pun)
        $preview = new WargaProfile($data);
        $result = $preview->autoCategorize();
        $data['zakat_category'] = $result['category'];
        $data['zakat_category_reason'] = $result['reason'];

        // Update nama akun user + hapus dari data profil (warga_profiles pakai full_name)
        $user->update(['name' => $data['name']]);
        unset($data['name']);

        $profile->update($data);

        return redirect()->route('admin.baznas')->with('success', "Data warga {$user->name} berhasil diperbarui.");
    }

    /**
     * Verifikasi kategori/status warga oleh admin → langsung dianggap sah
     * dan warga ikut tampil di peta.
     */
    public function approveWarga(User $user)
    {
        $profile = $user->wargaProfile;
        if (!$profile) {
            abort(404);
        }
        $profile->category_approved = true;
        $profile->category_approved_by = Auth::id();
        $profile->category_approved_at = now();
        $profile->is_verified = true;
        $profile->verified_by = Auth::id();
        $profile->verified_at = now();

        // Pastikan warga punya lokasi agar otomatis tampil di peta.
        // Jika belum ada, buatkan lokasi dari alamat yang tercatat (koordinat default pusat kota).
        if (!$profile->location_id || !$profile->location) {
            $loc = \App\Models\Location::create([
                'name' => 'Warga: ' . $user->name,
                'address' => $profile->address_line1 ?: __('Alamat tidak tercatat'),
                'kelurahan' => 'Banjarbaru',
                'kecamatan' => '',
                'latitude' => -3.4420,
                'longitude' => 114.8310,
                'type' => 'warga',
                'phone' => null,
                'is_active' => true,
                'created_by' => Auth::id(),
            ]);
            $profile->location_id = $loc->id;
        }

        $profile->save();

        return back()->with('success', "Status warga {$user->name} telah diverifikasi dan masuk ke peta.");
    }

    /**
     * Tambah catatan zakat oleh admin (untuk warga tertentu).
     */
    public function storeRecord(Request $request, User $user)
    {
        $data = $request->validate([
            'zakat_type' => ['required', 'in:zakat_fitrah,zakat_maal,zakat_penghasilan,zakat_pertanian,zakat_perdagangan,fidyah,infak_sedekah,wariq'],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
            'beras_kg' => ['nullable', 'numeric', 'min:0'],
            'gold_gram' => ['nullable', 'numeric', 'min:0'],
            'jiwa_count' => ['nullable', 'integer', 'min:1', 'max:100'],
            'due_date' => ['nullable', 'date'],
            'payment_date' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'string', 'in:tunai,transfer,qris,beras_fisik,emas_fisik,makanan'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
            'location_id' => ['nullable', 'exists:locations,id'],
        ]);

        $data['user_id'] = $user->id;
        $data['is_confirmed'] = false;
        ZakatRecord::create($data);

        return redirect()->route('admin.baznas')->with('success', __('Catatan zakat untuk :name berhasil disimpan.', ['name' => $user->name]));
    }

    /**
     * Hapus catatan zakat (admin).
     */
    public function destroyRecord(ZakatRecord $record)
    {
        $record->delete();
        return redirect()->route('admin.baznas')->with('success', __('Catatan zakat dihapus.'));
    }

    /**
     * Ekspor semua catatan zakat (admin) ke Excel.
     */
    public function export(Request $request)
    {
        $u = Auth::user();
        abort_unless($u->isAdmin(), 403);

        $jenis = $request->get('jenis');
        $kategori = $request->input('kategori');
        // Normalkan ke array (form modal mengirim beberapa kategori).
        if (is_string($kategori)) {
            $kategori = [$kategori];
        }
        $kategori = is_array($kategori)
            ? array_values(array_filter($kategori))
            : [];
        $userIds = [];

        return Excel::download(
            new ZakatRecordExport($userIds, $jenis, $kategori),
            'pencatatan-zakat-admin-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /** Pengaturan profil lembaga (UPZ / BAZNAS). */
    public function settings()
    {
        $u = Auth::user();
        $profile = $u->institutionProfile ?? InstitutionProfile::firstOrCreate(
            ['user_id' => $u->id],
            [
                'institution_type' => $u->admin_type ?? ($u->isAdminBaznas() ? 'baznas' : 'upz'),
                'institution_name' => $u->name,
            ]
        );
        return view('dashboard.admin-settings', compact('u', 'profile'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'institution_name' => ['required', 'string', 'max:255'],
            'alias' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:30'],
            'public_email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        InstitutionProfile::updateOrCreate(
            ['user_id' => Auth::id()],
            $request->only(['institution_type', 'institution_name', 'alias', 'address', 'phone', 'public_email', 'website', 'description'])
        );

        // Ganti password akun admin (opsional — hanya jika field diisi)
        if ($request->filled('new_password')) {
            $request->validate([
                'current_password' => ['required', 'string'],
                'new_password' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'new_password.confirmed' => __('Konfirmasi password baru tidak cocok.'),
            ]);

            if (!\Illuminate\Support\Facades\Hash::check($request->input('current_password'), Auth::user()->password)) {
                return back()->withErrors(['current_password' => 'Password lama salah.'])->withInput();
            }

            Auth::user()->update(['password' => \Illuminate\Support\Facades\Hash::make($request->input('new_password'))]);
        }

        return back()->with('success', __('Pengaturan lembaga berhasil disimpan.'));
    }
}
