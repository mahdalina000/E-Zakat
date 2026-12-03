<?php

namespace App\Http\Controllers;

use App\Models\ZakatProposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class UsulZakatController extends Controller
{
    /**
     * Halaman usul zakat (user): daftar usulan milik pelapor.
     */
    public function index()
    {
        $proposals = ZakatProposal::with('verifier')
            ->where('reporter_user_id', Auth::id())
            ->latest()->paginate(20);
        return view('dashboard.user-usul-zakat', compact('proposals'));
    }

    /**
     * Simpan usulan baru dari user.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'warga_name' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'digits:16'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'warga_name.required' => __('Nama warga wajib diisi.'),
        ]);

        ZakatProposal::create([
            'reporter_user_id' => Auth::id(),
            'warga_name' => $data['warga_name'],
            'nik' => $data['nik'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'kelurahan' => $data['kelurahan'] ?? null,
            'kecamatan' => $data['kecamatan'] ?? null,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'description' => $data['description'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('user.usul-zakat')->with('success', __('Usulan zakat berhasil dikirim. Menunggu verifikasi admin.'));
    }

    /**
     * Daftar usulan untuk admin.
     */
    public function adminIndex()
    {
        $proposals = ZakatProposal::with('reporter', 'verifier')
            ->latest()->paginate(20);
        return view('dashboard.admin-usul-zakat', compact('proposals'));
    }

    /**
     * Detail + halaman verifikasi untuk admin (dengan peta untuk menandai lokasi).
     */
    public function show(ZakatProposal $proposal)
    {
        $proposal->load(['reporter', 'verifier']);
        return view('dashboard.admin-usul-zakat-show', compact('proposal'));
    }

    /**
     * Verifikasi usulan → muncul di peta publik (admin menandai titik lokasi).
     */
    public function verify(Request $request, ZakatProposal $proposal)
    {
        $data = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $proposal->update([
            'status' => 'verified',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'rejected_at' => null,
            'latitude' => $data['latitude'] ?? $proposal->latitude,
            'longitude' => $data['longitude'] ?? $proposal->longitude,
        ]);
        // Peta /direktori di-cache → buang biar usulan baru langsung tampil.
        Cache::forget('direktori_data');
        return redirect()->route('admin.usul-zakat')->with('success', __('Usulan terverifikasi — lokasi kini muncul di peta.'));
    }

    /**
     * Tolak usulan.
     */
    public function reject(Request $request, ZakatProposal $proposal)
    {
        $data = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);
        $proposal->update([
            'status' => 'rejected',
            'admin_note' => $data['admin_note'] ?? null,
            'rejected_at' => now(),
        ]);
        return back()->with('success', __('Usulan ditolak.'));
    }
}
