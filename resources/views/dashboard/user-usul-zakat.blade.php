@extends('layouts.dashboard')

@section('title', __('Usul Zakat — E-Zakat'))
@section('page-title', __('Usul Zakat'))
@section('page-sub', __('Laporkan warga yang memerlukan zakat untuk diverifikasi admin'))

@section('head')
<style>
    /*
      Dark mode aplikasi memakai toggle `body.dark-mode` (bukan prefers-color-scheme),
      sedangkan `dark:` Tailwind di proyek ini mengikuti OS. Blok kecil berikut
      memastikan gaya dark tetap benar saat toggle aplikasi dinyalakan,
      dengan nilai yang sama persis seperti `dark:` pada struktur di bawah.
    */
    body.dark-mode .uz-panel { background-color:#14261C !important; border-color:rgba(255,255,255,.10) !important; }
    body.dark-mode .uz-title,
    body.dark-mode .uz-label { color:#ffffff !important; }
    body.dark-mode .uz-sub { color:rgba(255,255,255,.75) !important; }
    body.dark-mode .uz-input { background-color:rgba(255,255,255,.10) !important; color:#ffffff !important; border-color:rgba(255,255,255,.15) !important; }
    body.dark-mode .uz-item { background-color:rgba(255,255,255,.05) !important; border-color:rgba(255,255,255,.10) !important; }
    body.dark-mode .uz-item-name { color:#ffffff !important; }
    body.dark-mode .uz-item-sub { color:rgba(255,255,255,.85) !important; }
    body.dark-mode .uz-item-date { color:rgba(255,255,255,.60) !important; }

    /* Light Mode: paksa kontras terang ketika toggle light (html tanpa class dark),
       mengabaikan preferensi OS gelap yang bisa mengaktifkan dark: berbasis media.
       (Dark Mode TIDAK tersentuh — selector hanya berlaku saat html TANPA .dark.) */
    html:not(.dark) .uz-panel { background:#ffffff !important; border-color:rgba(194,194,128,.5) !important; }
    html:not(.dark) .uz-title,
    html:not(.dark) .uz-label,
    html:not(.dark) .uz-input { color:#14261C !important; }
    html:not(.dark) .uz-input { background:#ffffff !important; border-color:#C2B280 !important; }
    html:not(.dark) .uz-input::placeholder { color:#475569 !important; }
    html:not(.dark) .uz-sub,
    html:not(.dark) .uz-item-sub,
    html:not(.dark) .uz-item-date { color:#475569 !important; }
    html:not(.dark) .uz-item { background:#F9F7F2 !important; border-color:rgba(194,194,128,.6) !important; }
    html:not(.dark) .uz-item-name { color:#14261C !important; }
</style>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

    {{-- FORM USUL ZAKAT --}}
    <div class="uz-panel bg-white border border-[#C2B280]/50 rounded-2xl p-6 shadow-sm dark:bg-[#14261C]/95 dark:border-white/10">
        <h3 class="uz-title font-bold text-sm mb-1 flex items-center gap-2 text-[#14261C] dark:text-white">
            <span class="w-8 h-8 rounded-full bg-olive/10 text-olive flex items-center justify-center"><i class="fa-solid fa-hand-holding-heart text-xs"></i></span>
            {{ __('Usulan Warga Yang Memerlukan') }}
        </h3>
        <p class="uz-sub text-[11px] mb-4 text-slate-600 dark:text-white/75">{{ __('Isi data diri warga yang Anda usulkan. Admin akan memverifikasi dan lokasinya akan muncul di peta penyaluran.') }}</p>

        @if($errors->any())
        <div class="mb-4 text-xs bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ __('Periksa kembali isian Anda.') }}</div>
        @endif

        <form method="POST" action="{{ route('user.usul-zakat.store') }}" class="space-y-3">
            @csrf

            <div>
                <label class="uz-label block text-xs font-semibold text-[#14261C] dark:text-white">{{ __('Nama Warga *') }}</label>
                <input name="warga_name" value="{{ old('warga_name') }}" required class="uz-input mt-1 w-full bg-white text-[#14261C] border border-[#C2B280] rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 dark:bg-white/10 dark:text-white dark:border-white/15">
                @error('warga_name')<div class="text-[10px] text-red-500 mt-1">{{ $message }}</div>@enderror
            </div>

            <div>
                <label class="uz-label block text-xs font-semibold text-[#14261C] dark:text-white">{{ __('NIK (opsional)') }}</label>
                <input name="nik" value="{{ old('nik') }}" inputmode="numeric" maxlength="16" placeholder="{{ __('16 digit') }}" class="uz-input mt-1 w-full bg-white text-[#14261C] border border-[#C2B280] rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 dark:bg-white/10 dark:text-white dark:border-white/15">
                @error('nik')<div class="text-[10px] text-red-500 mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="uz-label block text-xs font-semibold text-[#14261C] dark:text-white">{{ __('Telepon') }}</label>
                    <input name="phone" value="{{ old('phone') }}" class="uz-input mt-1 w-full bg-white text-[#14261C] border border-[#C2B280] rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 dark:bg-white/10 dark:text-white dark:border-white/15">
                </div>
                <div>
                    <label class="uz-label block text-xs font-semibold text-[#14261C] dark:text-white">{{ __('Kelurahan') }}</label>
                    <input name="kelurahan" value="{{ old('kelurahan') }}" class="uz-input mt-1 w-full bg-white text-[#14261C] border border-[#C2B280] rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 dark:bg-white/10 dark:text-white dark:border-white/15">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="uz-label block text-xs font-semibold text-[#14261C] dark:text-white">{{ __('Kecamatan') }}</label>
                    <input name="kecamatan" value="{{ old('kecamatan') }}" class="uz-input mt-1 w-full bg-white text-[#14261C] border border-[#C2B280] rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 dark:bg-white/10 dark:text-white dark:border-white/15">
                </div>
                <div>
                    <label class="uz-label block text-xs font-semibold text-[#14261C] dark:text-white">{{ __('Alamat') }}</label>
                    <input name="address" value="{{ old('address') }}" class="uz-input mt-1 w-full bg-white text-[#14261C] border border-[#C2B280] rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 dark:bg-white/10 dark:text-white dark:border-white/15">
                </div>
            </div>

            <div>
                <label class="uz-label block text-xs font-semibold text-[#14261C] dark:text-white">{{ __('Deskripsi Kondisi / Kebutuhan') }}</label>
                <textarea name="description" rows="3" class="uz-input mt-1 w-full bg-white text-[#14261C] border border-[#C2B280] rounded-2xl px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 dark:bg-white/10 dark:text-white dark:border-white/15">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="w-full bg-[#2E6B47] hover:bg-[#245a3a] text-white font-bold py-2.5 rounded-full text-sm shadow-md transition active:scale-[0.98]"><i class="fa-solid fa-paper-plane mr-2"></i>{{ __('Kirim Usulan') }}</button>
        </form>
    </div>

    {{-- DAFTAR USULAN SAYA --}}
    <div class="uz-panel bg-white border border-[#C2B280]/50 rounded-2xl p-6 shadow-sm dark:bg-[#14261C]/95 dark:border-white/10">
        <h3 class="uz-title font-bold text-sm mb-3 flex items-center gap-2 text-[#14261C] dark:text-white">
            <span class="w-8 h-8 rounded-full bg-olive/10 text-olive flex items-center justify-center"><i class="fa-solid fa-list-check text-xs"></i></span>
            {{ __('Riwayat Usulan Saya') }}
        </h3>

        @forelse($proposals as $p)
        <div class="uz-item bg-[#F9F7F2] border border-[#C2B280]/60 rounded-2xl p-4 mb-3 dark:bg-white/5 dark:border-white/10">
            <div class="flex items-center justify-between gap-2">
                <div class="uz-item-name font-bold text-sm text-[#14261C] dark:text-white">{{ $p->warga_name }}</div>
                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full text-white
                    {{ $p->status === 'verified' ? 'bg-emerald-600'
                       : ($p->status === 'rejected' ? 'bg-red-600'
                       : 'bg-amber-500') }}}">
                    {{ $p->statusLabel() }}
                </span>
            </div>
            @if($p->address || $p->kelurahan)
            <div class="uz-item-sub text-xs mt-1 text-slate-700 dark:text-white/85"><i class="fa-solid fa-location-dot mr-1 text-[10px]"></i>{{ $p->address }}@if($p->address && ($p->kelurahan || $p->kecamatan)), @endif {{ $p->kelurahan }} @if($p->kelurahan && $p->kecamatan), @endif {{ $p->kecamatan }}</div>
            @endif
            @if($p->description)<p class="uz-item-sub text-xs mt-2 text-slate-700 dark:text-white/85">{{ $p->description }}</p>@endif
            <div class="uz-item-date text-[10px] mt-2 text-slate-500 dark:text-white/60">{{ $p->created_at->format('d M Y H:i') }}</div>
        </div>
        @empty
        <div class="uz-item-sub text-center py-10 text-sm text-slate-500 dark:text-white/60">{{ __('Belum ada usulan.') }}</div>
        @endforelse

        <div class="mt-2">{{ $proposals->links() }}</div>
    </div>

</div>
@endsection
