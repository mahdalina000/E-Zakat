@extends('layouts.dashboard')
@section('title', __('Dashboard Admin — E-Zakat'))
@section('page-title'){{ __('Dashboard Admin') }} {{ auth()->user()->isAdminBaznas() ? 'BAZNAS' : 'UPZ' }}@endsection
@section('page-sub', __('Kelola lokasi penyaluran & harga beras'))
@section('content')
<style>
body:not(.dark-mode) .loc-item{ background:#ffffff !important; border:1px solid rgba(36,108,66,0.16); box-shadow:0 1px 4px rgba(0,0,0,0.05); }
body:not(.dark-mode) .loc-item .text-olive\/50{ color:rgba(36,108,66,0.62) !important; }
body:not(.dark-mode) .overflow-y-auto::-webkit-scrollbar{ width:6px; }
body:not(.dark-mode) .overflow-y-auto::-webkit-scrollbar-track{ background:transparent; }
body:not(.dark-mode) .overflow-y-auto::-webkit-scrollbar-thumb{ background:rgba(36,108,66,0.25); border-radius:999px; }
</style>


<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="stat-card sc-sky">
        <div class="flex items-start justify-between">
            <div class="sc-icon"><i class="fa-solid fa-map-location-dot"></i></div>
            <span class="sc-label">{{ __('LOKASI') }}</span>
        </div>
        <div class="sc-num">{{ $myLocations->count() }}</div>
        <div class="sc-sub">{{ __('Lokasi Saya Kelola') }}</div>
    </div>
    <div class="stat-card sc-olive">
        <div class="flex items-start justify-between">
            <div class="sc-icon"><i class="fa-solid fa-building-columns"></i></div>
            <span class="sc-label">{{ __('BAZNAS') }}</span>
        </div>
        <div class="sc-num">{{ $locationsByType['baznas'] }}</div>
        <div class="sc-sub">{{ __('Total BAZNAS') }}</div>
    </div>
    <div class="stat-card sc-gold">
        <div class="flex items-start justify-between">
            <div class="sc-icon"><i class="fa-solid fa-mosque"></i></div>
            <span class="sc-label">{{ __('UPZ') }}</span>
        </div>
        <div class="sc-num">{{ $locationsByType['upz'] }}</div>
        <div class="sc-sub">{{ __('Total UPZ/Masjid') }}</div>
    </div>
    <div class="stat-solid">
        <div class="absolute -right-4 -top-4 w-16 h-16 rounded-full bg-white/10 pointer-events-none"></div>
        <div class="absolute right-6 bottom-2 text-white/10 text-3xl pointer-events-none"><i class="fa-solid fa-wheat-awn"></i></div>
        <div class="relative z-10 flex items-center justify-between">
            <div class="sc-icon"><i class="fa-solid fa-wheat-awn"></i></div>
            <span class="sc-label !text-white">{{ __('HARGA') }}</span>
        </div>
        <div class="sc-num !text-[#F5DEB3]">Rp {{ number_format($beras->price ?? 16000,0,',','.') }}</div>
        <div class="sc-sub !text-white">{{ __('Beras Banjar /kg') }}</div>
    </div>
</div>


{{-- QUICK LINKS --}}
<div class="grid sm:grid-cols-3 gap-3 mt-4">
    <a href="{{ route('admin.baznas') }}" class="group bg-gradient-to-br from-gold/15 via-white to-cream2 border border-gold/30 rounded-2xl p-4 text-center hover:-translate-y-0.5 hover:shadow-md transition shadow-sm card-hover">
        <div class="w-11 h-11 mx-auto bg-gradient-to-br from-gold to-earth text-white rounded-xl flex items-center justify-center"><i class="fa-solid fa-users"></i></div>
        <div class="text-xs font-bold text-oliveDark mt-2">{{ __('Kelola Warga Zakat') }}</div>
    </a>
    <button type="button" onclick="openExportModal()" class="group bg-gradient-to-br from-white to-cream2 border border-emerald-500/30 rounded-2xl p-4 text-center hover:-translate-y-0.5 hover:shadow-md transition shadow-sm cursor-pointer w-full card-hover">
        <div class="w-11 h-11 mx-auto bg-emerald-500 text-white rounded-xl flex items-center justify-center"><i class="fa-solid fa-file-excel"></i></div>
        <div class="text-xs font-bold text-oliveDark mt-2">{{ __('Export Catatan') }}</div>
    </button>
    <a href="{{ route('admin.locations.create') }}" class="group bg-gradient-to-br from-olive/10 via-white to-cream2 border border-olive/15 rounded-2xl p-4 text-center hover:-translate-y-0.5 hover:shadow-md transition shadow-sm card-hover">
        <div class="w-11 h-11 mx-auto bg-gradient-to-br from-olive to-olive2 text-white rounded-xl flex items-center justify-center"><i class="fa-solid fa-map-location-dot"></i></div>
        <div class="text-xs font-bold text-oliveDark mt-2">{{ __('Tambah Lokasi') }}</div>
    </a>
</div>

<div class="grid lg:grid-cols-2 gap-4 mt-4">
    <div class="rounded-[20px] border border-cream3/30 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2 font-bold text-oliveDark text-sm"><span class="w-7 h-7 inline-flex items-center justify-center rounded-lg bg-olive/10 text-olive"><i class="fa-solid fa-map-location-dot text-xs"></i></span> {{ __('Lokasi Saya') }}</div>
            <a href="{{ route('admin.locations.create') }}" class="bg-olive text-white text-xs font-semibold px-3 py-1.5 rounded-full hover:bg-olive2"><i class="fa-solid fa-plus mr-1"></i> {{ __('Tambah') }}</a>
        </div>
        <div class="space-y-2 max-h-[300px] overflow-y-auto pr-2">
            @forelse($myLocations as $l)
            <div class="loc-item card-hover flex items-center gap-3 bg-cream rounded-xl p-3">
                <span class="w-3 h-3 rounded-full flex-shrink-0" style="background: #{{ ltrim($l->typeColor(),'#') }}"></span>
                <div class="min-w-0 flex-1">
                    <div class="text-sm font-semibold truncate">{{ $l->name }}</div>
                    <div class="text-[11px] text-olive/50 truncate">{{ $l->kelurahan }}, {{ $l->kecamatan }}</div>
                </div>
                <span class="text-[10px] px-2 py-0.5 rounded-full border border-cream3 text-olive">{{ $l->typeLabel() }}</span>
            </div>
            @empty
            <div class="text-center py-8 text-olive/40 text-xs">{{ __('Belum ada lokasi.') }} <a href="{{ route('admin.locations.create') }}" class="text-olive underline">{{ __('Tambah sekarang') }}</a></div>
            @endforelse
        </div>
    </div>

    <div class="space-y-4">
        <div class="rounded-[20px] bg-white border border-cream3/70 shadow-sm p-5">
            <div class="flex items-center gap-2 font-bold text-oliveDark text-sm mb-3"><span class="w-7 h-7 inline-flex items-center justify-center rounded-lg bg-olive/10 text-olive"><i class="fa-solid fa-wheat-awn text-xs"></i></span> {{ __('Harga Beras Banjar') }}</div>
            <div class="flex items-end justify-between bg-cream rounded-xl p-4">
                <div>
                    <div class="text-xs text-olive/60">{{ __('Harga saat ini') }}</div>
                    <div class="text-3xl font-black text-olive">Rp {{ number_format($beras->price ?? 16000,0,',','.') }}<span class="text-sm">{{ __('/kg') }}</span></div>
                    <div class="text-[11px] text-olive/50 mt-1">{{ __('Diperbarui') }} {{ $beras?->updated_at?->diffForHumans() ?? '-' }}</div>
                </div>
                <a href="{{ route('admin.beras.index') }}" class="bg-olive text-white text-xs font-semibold px-4 py-2 rounded-full hover:bg-olive2">{{ __('Kelola') }}</a>
            </div>
        </div>

        <div class="bg-olive rounded-[20px] p-5 text-white">
            <div class="font-bold text-sm kewenangan-title"><i class="fa-solid fa-circle-info mr-2"></i> {{ __('Kewenangan Role Anda') }}</div>
            <ul class="text-xs kewenangan-list font-medium mt-3 space-y-1.5 list-disc list-inside">
                @if(auth()->user()->isAdminBaznas())
                    <li>{{ __('Kelola seluruh lokasi penyaluran') }}</li>
                    <li>{{ __('Perbarui harga Beras Banjar') }}</li>
                    <li>{{ __('Memantau data UPZ') }}</li>
                @else
                    <li>{{ __('Menambah & mengelola lokasi UPZ milik Anda') }}</li>
                    <li>{{ __('Melihat data lokasi yang Anda kelola') }}</li>
                    <li>{{ __('Tidak dapat mengubah data BAZNAS') }}</li>
                @endif
            </ul>
        </div>
    </div>
</div>

{{-- MODAL EXPORT CATATAN (filter kategori/status warga) --}}
<div id="exportModal" class="ez-modal-overlay hidden">
    <div class="ez-modal-card">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2 font-bold text-lg ez-modal-title">
                <span class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-emerald-500 text-white text-sm"><i class="fa-solid fa-file-excel"></i></span>
                {{ __('Export Catatan') }}
            </div>
            <button type="button" onclick="closeExportModal()" class="w-8 h-8 rounded-full ez-modal-close" aria-label="{{ __('Tutup') }}"><i class="fa-solid fa-xmark text-sm"></i></button>
        </div>
        <p class="text-sm ez-modal-sub mb-4">{{ __('Pilih kategori/status warga yang ingin diekspor.') }}</p>

        <form method="GET" action="{{ route('admin.export') }}">
            <div class="space-y-2.5">
                <label class="flex items-center gap-3 ez-modal-check">
                    <input type="checkbox" id="exportAll" class="ez-cb" onchange="toggleExportAll(this)">
                    <span class="text-sm font-semibold">{{ __('Semuanya (semua warga)') }}</span>
                </label>
                <label class="flex items-center gap-3 ez-modal-check">
                    <input type="checkbox" name="kategori[]" value="pemberi" class="ez-cb ez-cat">
                    <span class="text-sm">{{ __('Mampu / Pemberi (Muzakki)') }}</span>
                </label>
                <label class="flex items-center gap-3 ez-modal-check">
                    <input type="checkbox" name="kategori[]" value="fakir" class="ez-cb ez-cat">
                    <span class="text-sm">{{ __('Fakir') }}</span>
                </label>
                <label class="flex items-center gap-3 ez-modal-check">
                    <input type="checkbox" name="kategori[]" value="miskin" class="ez-cb ez-cat">
                    <span class="text-sm">{{ __('Miskin') }}</span>
                </label>
                <label class="flex items-center gap-3 ez-modal-check">
                    <input type="checkbox" name="kategori[]" value="gharimin" class="ez-cb ez-cat">
                    <span class="text-sm">{{ __('Gharimin') }}</span>
                </label>
                <label class="flex items-center gap-3 ez-modal-check">
                    <input type="checkbox" name="kategori[]" value="mustahik_lain" class="ez-cb ez-cat">
                    <span class="text-sm">{{ __('Golongan Mustahik Lainnya') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-2 mt-5">
                <button type="button" onclick="closeExportModal()" class="ez-btn-ghost">{{ __('Batal') }}</button>
                <button type="submit" class="ez-btn-primary"><i class="fa-solid fa-download mr-2"></i>{{ __('Export') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    window.openExportModal = function () {
        document.getElementById('exportModal').classList.remove('hidden');
    };
    window.closeExportModal = function () {
        document.getElementById('exportModal').classList.add('hidden');
    };
    window.toggleExportAll = function (cb) {
        document.querySelectorAll('.ez-cat').forEach(function (c) {
            c.checked = false;
            c.disabled = cb.checked;
        });
    };
    // Tutup saat klik di luar kartu
    document.addEventListener('click', function (e) {
        var ov = document.getElementById('exportModal');
        if (!ov) return;
        if (e.target === ov) ov.classList.add('hidden');
    });
})();
</script>
@endsection
