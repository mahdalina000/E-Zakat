@extends('layouts.dashboard')
@section('title', __('Profil Warga — E-Zakat'))
@section('page-title', __('Profil & Data Diri'))
@section('page-sub', __('Kelola data diri, kategori zakat, dan catatan perhitungan'))
@section('head')
<style>
/* Dark Mode: cegah teks opsi dropdown <select> putih di atas latar putih (native list) */
html.dark select, body.dark-mode select {
    color-scheme: dark;
}
html.dark select option, body.dark-mode select option {
    background-color: #14261C !important;
    color: #FFFFFF !important;
}
/* Mode Terang: latar krem terang + border emas lembut + teks gelap (dipaksakan agar terbaca) */
html:not(.dark) .kz-box {
    background-color: #F4F1EA !important;
    border: 1px solid rgba(194,178,128,0.6) !important;
    color: #14261C !important;
}
/* Dark mode: sub-blok Kategori Zakat lebih tegas (tidak menyatu dengan kartu) */
body.dark-mode .kz-box {
    background-color: #1C3527 !important;
    border: 1px solid rgba(255,255,255,.15) !important;
}
</style>
@endsection
@section('content')
<div class="glass-page w-full">

@php
    $profile = auth()->user()->wargaProfile;
@endphp

{{-- Kartu header profil (foto, nama, email, tanggal) --}}
@include('settings.partials.profile-header')

{{-- CARD DATA DIRI --}}
<div class="bg-white rounded-[20px] border border-cream3 p-5 lg:p-6">
    <div class="flex items-center justify-between mb-4">
        <div class="font-bold text-oliveDark text-sm flex items-center gap-2">
            <i class="fa-solid fa-id-card text-olive"></i> {{ __('Data Diri') }}
        </div>
        <a href="{{ route('user.profile.edit') }}" class="bg-olive text-white text-xs font-semibold px-3 py-1.5 rounded-full hover:bg-olive2">
            <i class="fa-solid fa-pen mr-1"></i> {{ __('Edit Data') }}
        </a>
    </div>

    @if($profile)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
        <div class="pf-box pf-id"><div class="pf-icon"><i class="fa-solid fa-id-card"></i></div><div><div class="pf-label">{{ __('NIK') }}</div><div class="pf-val break-words">{{ mask_sensitive($profile->nik) ?: '-' }}</div></div></div>
        <div class="pf-box pf-gender"><div class="pf-icon"><i class="fa-solid fa-venus-mars"></i></div><div><div class="pf-label">{{ __('Jenis Kelamin') }}</div><div class="pf-val">{{ $profile->genderLabel() }}</div></div></div>
        <div class="pf-box pf-birth"><div class="pf-icon"><i class="fa-solid fa-cake-candles"></i></div><div><div class="pf-label">{{ __('Tanggal Lahir') }}</div><div class="pf-val">{{ $profile->birth_date?->translatedFormat('d M Y') ?? '-' }}</div></div></div>
        <div class="pf-box pf-marital"><div class="pf-icon"><i class="fa-solid fa-ring"></i></div><div><div class="pf-label">{{ __('Status Pernikahan') }}</div><div class="pf-val">{{ $profile->statusPernikahanLabel() }}</div></div></div>
        <div class="pf-box pf-job"><div class="pf-icon"><i class="fa-solid fa-briefcase"></i></div><div><div class="pf-label">{{ __('Pekerjaan') }}</div><div class="pf-val">{{ $profile->occupation ?? '-' }}</div></div></div>
        <div class="pf-box pf-dep"><div class="pf-icon"><i class="fa-solid fa-people-group"></i></div><div><div class="pf-label">{{ __('Tanggungan') }}</div><div class="pf-val">{{ $profile->dependents_count ?? 0 }} {{ __('jiwa') }}</div></div></div>
        <div class="pf-box pf-income"><div class="pf-icon"><i class="fa-solid fa-money-bill-wave"></i></div><div><div class="pf-label">{{ __('Penghasilan/Bulan') }}</div><div class="pf-val">Rp {{ number_format($profile->monthly_income ?? 0, 0, ',', '.') }}</div></div></div>
        <div class="pf-box pf-debt"><div class="pf-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div><div><div class="pf-label">{{ __('Total Hutang') }}</div><div class="pf-val">Rp {{ number_format($profile->debt_amount ?? 0, 0, ',', '.') }}</div></div></div>
        <div class="pf-box pf-asset"><div class="pf-icon"><i class="fa-solid fa-landmark"></i></div><div><div class="pf-label">{{ __('Total Aset') }}</div><div class="pf-val">Rp {{ number_format($profile->totalAsset(), 0, ',', '.') }}</div></div></div>
        <div class="pf-box pf-addr col-span-full"><div class="pf-icon"><i class="fa-solid fa-house"></i></div><div><div class="pf-label">{{ __('Alamat') }}</div><div class="pf-val break-words">{{ mask_sensitive($profile->address_line1) ?: '-' }}</div></div></div>
    </div>
    @else
    <div class="text-center py-8">
        <div class="text-olive/40 text-sm mb-3">{{ __('Data diri belum diisi.') }}</div>
        <a href="{{ route('user.profile.edit') }}" class="bg-olive text-white text-xs font-semibold px-4 py-2 rounded-full">{{ __('Isi Data Diri Sekarang') }}</a>
    </div>
    @endif
</div>

{{-- CARD KATEGORI ZAKAT --}}
<div class="bg-white rounded-[20px] border border-cream3 p-5 lg:p-6 mt-4">
    <div class="font-bold text-oliveDark text-sm mb-3 flex items-center gap-2">
        <i class="fa-solid fa-scale-balanced text-olive"></i> {{ __('Kategori Zakat') }}
    </div>
    @if($profile?->zakat_category)
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="kz-box bg-olive/10 rounded-xl p-4 dark:bg-[#1C3527] dark:border dark:border-white/15">
            <div class="text-xs font-bold text-olive uppercase tracking-wider">{{ __('Status Zakat') }}</div>
            <div class="text-lg font-black text-oliveDark mt-1">{{ $profile->kategoriLabel() }}</div>
            @if($profile->zakat_category_reason)
            <div class="text-xs text-olive/70 mt-1">{{ __('Alasan:') }} {{ $profile->zakat_category_reason }}</div>
            @endif
            @if($profile->category_approved)
            <div class="text-[11px] text-olive font-semibold mt-2 inline-block bg-olive/10 rounded-full px-2 py-0.5">{{ __('✓ Diverifikasi admin') }}</div>
            @else
            <div class="text-[11px] text-amber-600 font-semibold mt-2 inline-block bg-amber-50 rounded-full px-2 py-0.5">{{ __('⏳ Menunggu verifikasi admin') }}</div>
            @endif
        </div>
        <div class="kz-box bg-cream2 rounded-xl p-4 dark:bg-[#1C3527] dark:border dark:border-white/15">
            <div class="text-xs font-bold text-olive uppercase tracking-wider">{{ __('Pengaturan') }}</div>
            <p class="text-xs text-olive/60 mt-1 leading-relaxed">{{ __('Kategori ditentukan otomatis berdasarkan penghasilan, tanggungan, dan hutang. Status akhir akan dikunci setelah diverifikasi admin.') }}</p>
        </div>
    </div>
    @else
    <div class="text-center py-6 text-olive/40 text-sm">{{ __('Kategori belum ditentukan. Isi data diri lengkap terlebih dahulu.') }}</div>
    @endif

    <div class="kz-box mt-4 bg-cream2 rounded-xl p-4 text-xs text-oliveDark dark:bg-[#1C3527] dark:border dark:border-white/15">
        <div class="font-bold text-oliveDark uppercase tracking-wider text-xs mb-2">{{ __('Cara Menghitung Kategori') }}</div>
        <ol class="list-decimal list-inside space-y-1.5 leading-relaxed text-oliveDark">
            <li>{{ __('Hitung') }} <b class="text-oliveDark">{{ __('kebutuhan pokok keluarga') }}</b> {{ __('= Rp1.500.000 × jumlah tanggungan (minimal 1).') }}</li>
            <li>{{ __('Punya') }} <b class="text-oliveDark">{{ __('hutang') }}</b> {{ __('dan penghasilan ≤ kebutuhan pokok →') }} <b class="text-oliveDark">{{ __('Gharimin') }}</b>.</li>
            <li><b class="text-oliveDark">{{ __('Tanpa penghasilan & tanpa harta') }}</b> → <b class="text-oliveDark">{{ __('Fakir') }}</b>.</li>
            <li>{{ __('Penghasilan') }} <b class="text-oliveDark">{{ __('≤ kebutuhan pokok') }}</b> → <b class="text-oliveDark">{{ __('Kurang / Tidak Mampu') }}</b>.</li>
            <li>{{ __('Penghasilan') }} <b class="text-oliveDark">{{ __('≥ Rp5.000.000') }}</b> {{ __('& total aset') }} <b class="text-oliveDark">{{ __('≥ Rp10.000.000') }}</b> → <b class="text-oliveDark">{{ __('Pemberi Zakat') }}</b>.</li>
            <li>{{ __('Selain itu →') }} <b class="text-oliveDark">{{ __('Netral') }}</b>.</li>
        </ol>
        <div class="mt-2.5 pt-2.5 border-t border-cream3 text-oliveDark">
            {{ __('Data yang dipakai: penghasilan/bulan, tanggungan, hutang, dan total aset. Edit data diri untuk memperbarui status.') }}
        </div>
    </div>
</div>

{{-- CARD CATATAN ZAKAT --}}
<div class="bg-white rounded-[20px] border border-cream3 p-5 lg:p-6 mt-4">
    <div class="flex items-center justify-between mb-4 gap-3 flex-wrap">
        <div class="font-bold text-oliveDark text-sm flex items-center gap-2">
            <i class="fa-solid fa-clipboard-list text-olive"></i> {{ __('Catatan Zakat') }}
        </div>
        <div class="flex gap-2 flex-wrap">
            <button type="button" onclick="openRecordModal()" class="bg-olive text-white text-xs font-semibold px-3 py-1.5 rounded-full hover:bg-olive2">
                <i class="fa-solid fa-plus mr-1"></i> {{ __('Tambah') }}
            </button>
            <button onclick="location.href='{{ route('user.export') }}'" class="bg-cream border border-cream3 text-olive text-xs font-semibold px-3 py-1.5 rounded-full hover:bg-cream3">
                <i class="fa-solid fa-file-excel mr-1"></i> {{ __('Export') }}
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
        <div class="relative">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-olive/40 text-xs pointer-events-none"></i>
            <input type="text" id="recordSearch" placeholder="{{ __('Cari catatan…') }}" style="padding-left:2.25rem"
                class="w-full border border-cream3 rounded-full pr-4 py-2 text-xs bg-cream2 outline-none focus:border-olive">
        </div>
        <select id="recordTypeFilter" class="w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 outline-none focus:border-olive">
            <option value="">{{ __('Semua Jenis') }}</option>
            <option value="zakat_fitrah">{{ __('Zakat Fitrah') }}</option>
            <option value="zakat_maal">{{ __('Zakat Maal') }}</option>
            <option value="zakat_penghasilan">{{ __('Zakat Penghasilan') }}</option>
            <option value="zakat_pertanian">{{ __('Zakat Pertanian') }}</option>
            <option value="zakat_perdagangan">{{ __('Zakat Perdagangan') }}</option>
            <option value="fidyah">{{ __('Fidyah') }}</option>
            <option value="infak_sedekah">{{ __('Infak & Sedekah') }}</option>
        </select>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[640px]">
            <thead><tr class="text-left text-xs text-olive/50 border-b border-cream3">
                <th class="py-2 pr-4">{{ __('Jenis') }}</th><th class="py-2 pr-4">{{ __('Jumlah') }}</th>
                <th class="py-2 pr-4">{{ __('Total (Rp)') }}</th><th class="py-2 pr-4">{{ __('Tanggal') }}</th>
                <th class="py-2 pr-4">{{ __('Metode') }}</th><th class="py-2 pr-4">{{ __('Tujuan') }}</th>
                <th class="py-2 pr-4">{{ __('Keterangan') }}</th>
                <th class="py-2 pr-4">{{ __('Bukti') }}</th>
                <th class="py-2 text-right">{{ __('Aksi') }}</th>
            </tr></thead>
            <tbody id="recordsTableBody">
            @forelse($records as $r)
                <tr class="border-b border-cream2 hover:bg-cream2/50" data-id="{{ $r->id }}" data-type="{{ $r->zakat_type }}" data-proof="{{ $r->payment_proof }}" data-beras-price="{{ $r->beras_price }}" data-search="{{ strtolower($r->zakatTypeLabel().' '.$r->paymentMethodLabel().' '.($r->tujuanLabel() ?? '').' '.($r->notes ?? '').' '.($r->payment_date?->format('d M Y') ?? '')) }}">
                    <td class="py-2.5 pr-3"><span class="text-[11px] px-2 py-0.5 rounded-full bg-olive/10 text-olive font-semibold whitespace-nowrap">{{ $r->zakatTypeLabel() }}</span></td>
                    <td class="py-2.5 pr-3 text-xs whitespace-nowrap">{{ $r->jiwa_count }} {{ __('jiwa') }} @if($r->beras_kg) • {{ $r->beras_kg }} {{ __('kg beras') }} @endif</td>
                    <td class="py-2.5 pr-3 font-bold text-oliveDark whitespace-nowrap">Rp {{ number_format($r->total_amount ?? 0, 0, ',', '.') }}</td>
                    <td class="py-2.5 pr-3 text-xs text-olive/60 whitespace-nowrap">{{ $r->payment_date?->translatedFormat('d M Y') ?? ($r->due_date?->translatedFormat('d M Y') ?? '-') }}</td>
                    <td class="py-2.5 pr-3 text-xs whitespace-nowrap">{{ $r->paymentMethodLabel() }}</td>
                    <td class="py-2.5 pr-3 text-xs whitespace-nowrap">{{ $r->tujuanLabel() }}</td>
                    <td class="py-2.5 pr-3 text-xs text-olive/70 max-w-[140px] truncate">{{ Str::limit($r->notes, 40) }}</td>
                    <td class="py-2.5 pr-3 text-xs whitespace-nowrap">
                        @if($r->payment_proof)
                        <img src="{{ asset('storage/' . $r->payment_proof) }}" alt="{{ __('Bukti pembayaran') }}" title="{{ __('Klik untuk perbesar') }}" class="h-9 w-9 object-cover rounded-lg border border-cream3 shadow-sm cursor-pointer" onclick="window.open(this.src,'_blank','width=900,height=700')">
                        @else
                        <span class="text-olive/40">—</span>
                        @endif
                    </td>
                    <td class="py-2.5 pr-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                        <button type="button" onclick="openEditModal({{ $r->id }})" class="w-8 h-8 rounded-lg bg-olive/10 text-olive hover:bg-olive/20 text-xs flex items-center justify-center" title="{{ __('Edit') }}"><i class="fa-solid fa-pen"></i></button>
                        <form method="POST" action="{{ route('user.records.destroy', $r) }}" onsubmit="event.preventDefault()" class="inline">
                            @csrf @method('DELETE')
                            <button type="button" data-title="{{ __('Hapus') }}" data-message="{{ __('Hapus catatan ini?') }}" data-action="{{ route('user.records.destroy', $r) }}" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 text-xs flex items-center justify-center" title="{{ __('Hapus') }}" onclick="event.preventDefault(); confirmDelete({ title: this.dataset.title, message: this.dataset.message, action: this.dataset.action })"><i class="fa-solid fa-trash"></i></button>
                        </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="py-8 text-center text-olive/40">{{ __('Belum ada catatan zakat.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH / EDIT CATATAN --}}
<div id="recordModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="fixed inset-0 bg-black/50"></div>
    <div id="recordModalInner" class="relative flex p-4" style="min-height:100%;overscroll-behavior:contain">
        <div id="recordModalBox" class="w-full max-w-lg bg-white rounded-2xl p-5" style="margin:auto;max-height:90vh;display:flex;flex-direction:column">
            <h3 id="recordModalTitle" class="font-bold text-oliveDark text-sm mb-3">{{ __('Tambah Catatan Zakat') }}</h3>
            @error('jumlah')
                <div class="text-xs text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2 mb-3">{{ $message }}</div>
            @enderror
        <form method="POST" action="{{ route('user.records.store') }}" id="recordForm" enctype="multipart/form-data" style="display:flex;flex-direction:column;flex:1 1 0%;min-height:0">
            @csrf
            <input type="hidden" name="_method" id="recordMethod" value="POST">
            <div class="space-y-3" style="flex:1 1 0%;min-height:0;overflow-y:auto">
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Jenis Zakat *') }}</label>
                <select name="zakat_type" id="f_zakat_type" required class="mt-1 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 outline-none">
                    <option value="zakat_fitrah">{{ __('Zakat Fitrah') }}</option>
                    <option value="zakat_maal">{{ __('Zakat Maal') }}</option>
                    <option value="zakat_penghasilan">{{ __('Zakat Penghasilan') }}</option>
                    <option value="zakat_pertanian">{{ __('Zakat Pertanian') }}</option>
                    <option value="zakat_perdagangan">{{ __('Zakat Perdagangan') }}</option>
                    <option value="fidyah">{{ __('Fidyah') }}</option>
                    <option value="infak_sedekah">{{ __('Infak & Sedekah') }}</option>
                </select>
            </div>
            <div id="fitrahFieldsWrap" class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-oliveDark">{{ __('Jumlah Jiwa') }}</label>
                        <input name="jiwa_count" id="f_jiwa_count" type="number" min="1" class="mt-1 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-oliveDark">{{ __('Beras (kg)') }}</label>
                        <input name="beras_kg" id="f_beras_kg" type="number" step="0.01" class="mt-1 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 outline-none">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-semibold text-oliveDark">{{ __('Harga Beras per Kg (Rp)') }}</label>
                    <input type="text" id="f_beras_price" placeholder="0" inputmode="numeric"
                           value="{{ number_format($berasPrice ?? 16000, 0, ',', '.') }}"
                           class="mt-1 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 outline-none font-bold"
                           oninput="recalcFitrahTotal(this)">
                    <input type="hidden" name="beras_price" id="f_beras_price_hidden" value="{{ $berasPrice ?? 16000 }}">
                    <p class="text-[10px] text-olive/60 mt-1" id="fitrahCalcNote">{{ __('Total dibayar = Beras (kg) × Harga beras per kg') }}</p>
                </div>
            </div>

            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Total Nilai (Rp)') }}</label>
                <input type="text" id="total_amount_formatted" placeholder="0"
                       class="mt-1 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 outline-none"
                       oninput="formatRupiahDirect(this)">
                <input type="hidden" name="total_amount" id="total_amount">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-oliveDark block mb-1">{{ __('Tanggal Bayar') }}</label>
                    <input name="payment_date" id="f_payment_date"
                           type="date"
                           onclick="this.showPicker()"
                           class="w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 outline-none cursor-pointer text-oliveDark">
                </div>
                <div>
                    <label class="text-xs font-semibold text-oliveDark block mb-1">{{ __('Metode Pembayaran') }}</label>
                    <select name="payment_method" id="f_payment_method" class="w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 outline-none">
                        <option value="tunai">{{ __('Tunai') }}</option>
                        <option value="transfer">{{ __('Transfer') }}</option>
                        <option value="qris">{{ __('QRIS') }}</option>
                        <option value="beras_fisik">{{ __('Beras Fisik') }}</option>
                        <option value="makanan">{{ __('Makanan') }}</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Tujuan Zakat') }}</label>
                <select name="tujuan" id="f_tujuan" class="mt-1 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 outline-none">
                    <option value="">{{ __('— Pilih Tujuan —') }}</option>
                    <option value="warga">{{ __('Warga (mustahik)') }}</option>
                    <option value="upz">{{ __('Ke UPZ / Masjid') }}</option>
                    <option value="baznas">{{ __('Ke BAZNAS') }}</option>
                </select>
            </div>
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Bukti Foto Pembayaran') }}</label>
                <label for="f_payment_proof" class="mt-1 block w-full cursor-pointer rounded-full bg-olive hover:bg-olive2 text-white text-center px-4 py-2.5 text-xs font-semibold transition shadow-sm"><i class="fa-solid fa-cloud-arrow-up mr-1"></i>{{ __('Pilih File Bukti') }}</label>
                <input type="file" name="payment_proof" id="f_payment_proof" accept="image/*" onchange="showProofPreview(this)" class="sr-only">
                <p class="text-[10px] text-olive/50 mt-1.5 text-center">{{ __('JPG / PNG / WEBP · maks 2 MB (opsional)') }}</p>
                <div id="f_payment_proof_preview" class="hidden mt-2 flex justify-center"></div>
            </div>
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Keterangan') }}</label>
                <textarea name="notes" id="f_notes" rows="2" class="mt-1 w-full border border-cream3 rounded-xl px-4 py-2 text-xs bg-cream2 outline-none" style="resize:none" placeholder="{{ __('mis. Zakat fitrah keluarga, 4 jiwa × 2.5 kg') }}"></textarea>
            </div>
            </div>
            <div class="flex gap-3 pt-3 border-t border-cream3" style="flex-shrink:0">
                <button class="bg-olive text-white font-semibold px-6 py-2 rounded-full text-xs hover:bg-olive2" id="recordSubmitBtn">{{ __('Simpan Catatan') }}</button>
                <button type="button" onclick="closeRecordModal()" class="bg-cream border border-cream3 text-olive font-semibold px-6 py-2 rounded-full text-xs">{{ __('Batal') }}</button>
            </div>
        </form>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4">
    <a href="{{ route('user.waris') }}" class="bg-olive/10 border border-olive/20 rounded-xl p-3 text-center hover:bg-olive/20 transition">
        <i class="fa-solid fa-scale-balanced text-olive text-lg"></i>
        <div class="text-xs font-bold text-oliveDark mt-1">{{ __('Kalkulator Waris') }}</div>
    </a>
    <a href="{{ route('user.histories') }}" class="bg-cream2 border border-cream3 rounded-xl p-3 text-center hover:bg-cream3 transition">
        <i class="fa-solid fa-clock-rotate-left text-olive text-lg"></i>
        <div class="text-xs font-bold text-oliveDark mt-1">{{ __('Riwayat Perhitungan') }}</div>
    </a>
</div>

<style>
input[type="date"].no-calendar-icon::-webkit-calendar-picker-indicator,
input[type="date"].no-calendar-icon::-webkit-inner-spin-button,
input[type="date"].no-calendar-icon::-webkit-clear-button {
    display: none !important;
    -webkit-appearance: none !important;
}
</style>

<script>
function formatRupiahDirect(el) {
    let val = el.value.replace(/[^0-9]/g, '');
    let hiddenInput = document.getElementById('total_amount');
    if (hiddenInput) {
        hiddenInput.value = val;
    }
    if (val) {
        el.value = new Intl.NumberFormat('id-ID').format(val);
    } else {
        el.value = '';
    }
}
function showProofPreview(input) {
    const pv = document.getElementById('f_payment_proof_preview');
    if (!pv) return;
    const f = input.files && input.files[0];
    if (f) {
        const rd = new FileReader();
        rd.onload = function (e) {
            pv.classList.remove('hidden');
            pv.innerHTML = '<img src="' + e.target.result + '" class="h-16 w-16 object-cover rounded-xl border border-cream3 shadow-sm">';
        };
        rd.readAsDataURL(f);
    } else {
        pv.classList.add('hidden');
        pv.innerHTML = '';
    }
}
(function () {
    var jiwa = document.getElementById('f_jiwa_count');
    var beras = document.getElementById('f_beras_kg');
    if (jiwa && beras) {
        jiwa.addEventListener('input', function () {
            var j = parseFloat(jiwa.value);
            if (!isNaN(j) && j > 0) {
                var b = j * 2.5;
                beras.value = (Number.isInteger(b) ? b : b.toFixed(2)).toString().replace('.00', '');
            }
            recalcFitrahTotal();
        });
        beras.addEventListener('input', recalcFitrahTotal);
    }
})();

// ====== Zakat Fitrah: Harga beras manual × kg = Total Dibayar (real-time) ======
function recalcFitrahTotal(el) {
    var priceEl = document.getElementById('f_beras_price');
    var kgEl = document.getElementById('f_beras_kg');
    var hidden = document.getElementById('f_beras_price_hidden');
    var totalEl = document.getElementById('total_amount_formatted');
    var totalHidden = document.getElementById('total_amount');
    var note = document.getElementById('fitrahCalcNote');
    if (!priceEl || !kgEl) return;

    var digits = (priceEl.value || '').replace(/[^0-9]/g, '');
    if (el === priceEl) {
        priceEl.value = digits ? new Intl.NumberFormat('id-ID').format(parseInt(digits, 10)) : '';
    }
    if (hidden) hidden.value = digits ? digits : '';

    var harga = parseInt(digits || '0', 10);
    var kg = parseFloat(kgEl.value || '0');
    if (!isNaN(kg) && kg > 0 && harga > 0) {
        var total = Math.round(kg * harga);
        if (totalEl) totalEl.value = new Intl.NumberFormat('id-ID').format(total);
        if (totalHidden) totalHidden.value = total;
        if (note) note.textContent = kg.toLocaleString('id-ID') + ' kg × Rp ' + harga.toLocaleString('id-ID') + ' = Rp ' + total.toLocaleString('id-ID');
    } else if (note) {
        note.textContent = 'Total dibayar = Beras (kg) × Harga beras per kg';
    }
}

// ====== Tampilkan/sembunyikan field beras sesuai jenis zakat ======
function applyRecordTypeFields() {
    var typeEl = document.getElementById('f_zakat_type');
    var wrap = document.getElementById('fitrahFieldsWrap');
    if (!typeEl || !wrap) return;
    var isFitrah = typeEl.value === 'zakat_fitrah';
    wrap.classList.toggle('hidden', !isFitrah);
    ['f_jiwa_count', 'f_beras_kg', 'f_beras_price'].forEach(function (id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (isFitrah) {
            el.removeAttribute('disabled');
        } else {
            el.setAttribute('disabled', 'disabled');
            // bersihkan agar tidak ikut terkirim
            if (id === 'f_beras_price') { el.value = ''; var h = document.getElementById('f_beras_price_hidden'); if (h) h.value = ''; }
            else el.value = '';
        }
    });
    if (!isFitrah) {
        var tEl = document.getElementById('total_amount_formatted');
        if (tEl) tEl.classList.remove('hidden');
    }
}
document.getElementById('f_zakat_type')?.addEventListener('change', applyRecordTypeFields);

function openRecordModal() {
    document.getElementById('recordForm').reset();
    document.getElementById('recordMethod').value = 'POST';
    document.getElementById('recordForm').action = '{{ route('user.records.store') }}';
    document.getElementById('recordModalTitle').textContent = 'Tambah Catatan Zakat';
    document.getElementById('recordSubmitBtn').textContent = 'Simpan Catatan';
    document.getElementById('total_amount').value = '';
    document.getElementById('total_amount_formatted').value = '';
    var priceDefault = document.getElementById('f_beras_price');
    if (priceDefault) priceDefault.value = '{{ number_format($berasPrice ?? 16000, 0, ',', '.') }}';
    var priceHiddenDefault = document.getElementById('f_beras_price_hidden');
    if (priceHiddenDefault) priceHiddenDefault.value = '{{ $berasPrice ?? 16000 }}';
    applyRecordTypeFields();
    const pfReset = document.getElementById('f_payment_proof');
    if (pfReset) pfReset.value = '';
    const pvReset = document.getElementById('f_payment_proof_preview');
    if (pvReset) { pvReset.classList.add('hidden'); pvReset.innerHTML = ''; }
    document.getElementById('recordModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    document.getElementById('recordModal').scrollTop = 0;
}
function closeRecordModal() {
    document.getElementById('recordModal').classList.add('hidden');
    document.body.style.overflow = '';
}
function openEditModal(id) {
    const row = document.querySelector(`#recordsTableBody tr[data-id="${id}"]`) || document.querySelector('#recordsTableBody tr').cloneNode(true);
    const form = document.getElementById('recordForm');
    const method = document.getElementById('recordMethod');
    const title = document.getElementById('recordModalTitle');
    const btn = document.getElementById('recordSubmitBtn');
    method.value = 'PUT';
    form.action = `{{ url('user/records') }}/${id}`;
    title.textContent = 'Edit Catatan Zakat';
    btn.textContent = 'Perbarui Catatan';
    // Ambil data dari baris
    const cells = row.querySelectorAll('td');
    if (cells.length >= 5) {
        const typeRaw = cells[0].querySelector('span')?.textContent.trim() || '';
        const typeMap = {'Zakat Fitrah':'zakat_fitrah','Zakat Maal':'zakat_maal','Zakat Penghasilan':'zakat_penghasilan','Zakat Pertanian':'zakat_pertanian','Zakat Perdagangan':'zakat_perdagangan','Fidyah':'fidyah','Infak & Sedekah':'infak_sedekah'};
        const typeVal = Object.keys(typeMap).find(k => typeRaw.startsWith(k)) ? typeMap[Object.keys(typeMap).find(k => typeRaw.startsWith(k))] : 'zakat_fitrah';
        document.getElementById('f_zakat_type').value = typeVal;
        const jumlahText = cells[1].textContent.trim();
        const jiwa = (jumlahText.match(/(\d+)\s*jiwa/) || [])[1] || '';
        const beras = (jumlahText.match(/([\d.]+)\s*kg/) || [])[1] || '';
        document.getElementById('f_jiwa_count').value = jiwa;
        document.getElementById('f_beras_kg').value = beras;
        applyRecordTypeFields();
        if (typeVal === 'zakat_fitrah') {
            var priceEdit = document.getElementById('f_beras_price');
            var priceFromRow = parseFloat(row.dataset.berasPrice || '0');
            if (priceEdit) {
                if (priceFromRow > 0) {
                    priceEdit.value = new Intl.NumberFormat('id-ID').format(priceFromRow);
                    var ph = document.getElementById('f_beras_price_hidden');
                    if (ph) ph.value = priceFromRow;
                } else if (!priceEdit.value) {
                    priceEdit.value = '{{ number_format($berasPrice ?? 16000, 0, ',', '.') }}';
                    var ph2 = document.getElementById('f_beras_price_hidden');
                    if (ph2) ph2.value = '{{ $berasPrice ?? 16000 }}';
                }
            }
            recalcFitrahTotal();
        }
        document.getElementById('total_amount_formatted').value = cells[2].textContent.trim().replace('Rp ','');
        document.getElementById('total_amount').value = cells[2].textContent.replace(/[^0-9]/g,'');
        const tgl = cells[3].textContent.trim();
        if (tgl && tgl !== '-') {
            const parts = tgl.split(' ');
            const bulanMap = {'Jan':'01','Feb':'02','Mar':'03','Apr':'04','Mei':'05','Jun':'06','Jul':'07','Agu':'08','Sep':'09','Okt':'10','Nov':'11','Des':'12'};
            if (parts.length === 3) {
                const bulan = bulanMap[parts[1]] || '01';
                document.getElementById('f_payment_date').value = `${parts[2]}-${bulan}-${parts[0]}`;
            }
        }
        const metode = cells[4].textContent.trim();
        const metodeMap = {'Tunai':'tunai','Transfer':'transfer','QRIS':'qris','Beras Fisik':'beras_fisik','Makanan':'makanan'};
        document.getElementById('f_payment_method').value = metodeMap[metode] || 'tunai';
        const tujuan = cells[5].textContent.trim();
        const tujuanMap = {'Warga (mustahik)':'warga','Ke UPZ / Masjid':'upz','Ke BAZNAS':'baznas','Distribusi langsung ke mustahik':'distribusi','Dibayar langsung / sendiri':'sendiri'};
        document.getElementById('f_tujuan').value = tujuanMap[tujuan] || '';
        const ket = cells[6].textContent.trim();
        document.getElementById('f_notes').value = (ket && ket !== '-') ? ket : '';
        const proofVal = row.dataset.proof || '';
        const pvEdit = document.getElementById('f_payment_proof_preview');
        if (pvEdit) {
            if (proofVal) {
                pvEdit.classList.remove('hidden');
                pvEdit.innerHTML = '<div class="flex items-center gap-2"><img src="{{ asset('storage') }}/' + proofVal + '" class="h-12 w-12 object-cover rounded-lg border border-cream3"><span class="text-[10px] text-olive/60">Foto bukti lama — unggah baru untuk mengganti</span></div>';
            } else {
                pvEdit.classList.add('hidden');
                pvEdit.innerHTML = '';
            }
        }
    }
    document.getElementById('recordModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    document.getElementById('recordModal').scrollTop = 0;
}
// Tutup saat klik backdrop / area luar kotak
document.getElementById('recordModalInner')?.addEventListener('click', function(e) {
    if (e.target === this) closeRecordModal();
});

// Pindahkan modal ke <body> agar position:fixed relatif viewport
// (ancestor dengan transform/animasi membuat fixed menyimpang)
(function () {
    const rm = document.getElementById('recordModal');
    if (rm && rm.parentElement && rm.parentElement !== document.body) {
        document.body.appendChild(rm);
    }
})();
</script>
@endsection

@section('scripts')
<script>
    (function () {
        const search = document.getElementById('recordSearch');
        const filter = document.getElementById('recordTypeFilter');
        const tbody = document.getElementById('recordsTableBody');
        const rows = tbody ? Array.from(tbody.querySelectorAll('tr')) : [];
        const emptyRow = tbody && tbody.querySelector('tr[colspan]') ? tbody.querySelector('tr[colspan]') : null;

        function apply() {
            const q = (search.value || '').trim().toLowerCase();
            const type = filter.value;
            let visible = 0;
            rows.forEach(function (row) {
                if (row === emptyRow) return;
                const mType = row.dataset.type || '';
                const mSearch = row.dataset.search || '';
                const okType = !type || mType === type;
                const okSearch = !q || mSearch.indexOf(q) !== -1;
                const show = okType && okSearch;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            if (emptyRow) {
                emptyRow.style.display = visible === 0 ? '' : 'none';
            }
        }

        if (search) search.addEventListener('input', apply);
        if (filter) filter.addEventListener('change', apply);
    })();
</script>
</div>
@endsection
