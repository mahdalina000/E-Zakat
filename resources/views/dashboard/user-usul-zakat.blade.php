@extends('layouts.dashboard')
@section('title', __('Usul Zakat — E-Zakat'))
@section('page-title', __('Usul Zakat'))
@section('page-sub', __('Laporkan warga yang memerlukan zakat untuk diverifikasi admin'))

@section('head')
<style>
    .uz-t { color:#14261C !important; }
    .uz-muted { color:#475569 !important; }
    body.dark-mode .uz-t { color:#fff !important; }
    body.dark-mode .uz-muted { color:rgba(255,255,255,.72) !important; }
    .uz-panel { background:#ffffff; border-color:rgba(194,194,128,.4); }
    body.dark-mode .uz-panel { background:#163022; border-color:rgba(255,255,255,.15); }
    .uz-card { background:#F9F7F2; border-color:rgba(194,194,128,.5); }
    body.dark-mode .uz-card { background:rgba(255,255,255,.05); border-color:rgba(255,255,255,.10); }
    .uz-input { background:#ffffff; border-color:#C2B280; }
    body.dark-mode .uz-input { background:rgba(255,255,255,.10); border-color:rgba(255,255,255,.15); }
</style>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

    {{-- FORM USUL ZAKAT --}}
    <div class="uz-panel rounded-[20px] border p-5 shadow-sm">
        <h3 class="font-bold text-sm mb-1 flex items-center gap-2 uz-t dark:!text-white">
            <span class="w-8 h-8 rounded-full bg-olive/10 text-olive flex items-center justify-center"><i class="fa-solid fa-hand-holding-heart text-xs"></i></span>
            {{ __('Usulan Warga Yang Memerlukan') }}
        </h3>
        <p class="text-[11px] mb-4 uz-muted dark:!text-white/60">{{ __('Isi data diri warga yang Anda usulkan. Admin akan memverifikasi dan lokasinya akan muncul di peta penyaluran.') }}</p>

        @if($errors->any())
        <div class="mb-4 text-xs bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ __('Periksa kembali isian Anda.') }}</div>
        @endif

        <form method="POST" action="{{ route('user.usul-zakat.store') }}" class="space-y-3">
            @csrf

            <div>
                <label class="text-xs font-semibold uz-t dark:!text-white">{{ __('Nama Warga *') }}</label>
                <input name="warga_name" value="{{ old('warga_name') }}" required class="mt-1 w-full border rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 uz-input">
                @error('warga_name')<div class="text-[10px] text-red-500 mt-1">{{ $message }}</div>@enderror
            </div>

            <div>
                <label class="text-xs font-semibold uz-t dark:!text-white">{{ __('NIK (opsional)') }}</label>
                <input name="nik" value="{{ old('nik') }}" inputmode="numeric" maxlength="16" placeholder="{{ __('16 digit') }}" class="mt-1 w-full border rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 uz-input">
                @error('nik')<div class="text-[10px] text-red-500 mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold uz-t dark:!text-white">{{ __('Telepon') }}</label>
                    <input name="phone" value="{{ old('phone') }}" class="mt-1 w-full border rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 uz-input">
                </div>
                <div>
                    <label class="text-xs font-semibold uz-t dark:!text-white">{{ __('Kelurahan') }}</label>
                    <input name="kelurahan" value="{{ old('kelurahan') }}" class="mt-1 w-full border rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 uz-input">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold uz-t dark:!text-white">{{ __('Kecamatan') }}</label>
                    <input name="kecamatan" value="{{ old('kecamatan') }}" class="mt-1 w-full border rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 uz-input">
                </div>
                <div>
                    <label class="text-xs font-semibold uz-t dark:!text-white">{{ __('Alamat') }}</label>
                    <input name="address" value="{{ old('address') }}" class="mt-1 w-full border rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 uz-input">
                </div>
            </div>

            <div>
                <label class="text-xs font-semibold uz-t dark:!text-white">{{ __('Deskripsi Kondisi / Kebutuhan') }}</label>
                <textarea name="description" rows="3" class="mt-1 w-full border rounded-2xl px-4 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2E6B47]/30 uz-input">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="w-full bg-olive hover:bg-olive2 text-white font-bold py-2.5 rounded-full text-sm shadow-md transition active:scale-[0.98]"><i class="fa-solid fa-paper-plane mr-2"></i>{{ __('Kirim Usulan') }}</button>
        </form>
    </div>

    {{-- DAFTAR USULAN SAYA --}}
    <div class="uz-panel rounded-[20px] border p-5 shadow-sm">
        <h3 class="font-bold text-sm mb-3 flex items-center gap-2 uz-t dark:!text-white">
            <span class="w-8 h-8 rounded-full bg-olive/10 text-olive flex items-center justify-center"><i class="fa-solid fa-list-check text-xs"></i></span>
            {{ __('Riwayat Usulan Saya') }}
        </h3>

        @forelse($proposals as $p)
        <div class="uz-card rounded-[16px] border p-4 mb-3">
            <div class="flex items-center justify-between gap-2">
                <div class="font-bold text-sm uz-t dark:!text-white">{{ $p->warga_name }}</div>
                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full text-white
                    {{ $p->status === 'verified' ? 'bg-emerald-600'
                       : ($p->status === 'rejected' ? 'bg-red-600'
                       : 'bg-amber-500') }}">
                    {{ $p->statusLabel() }}
                </span>
            </div>
            @if($p->address || $p->kelurahan)
            <div class="text-xs mt-1 uz-muted dark:!text-white/60"><i class="fa-solid fa-location-dot mr-1 text-[10px]"></i>{{ $p->address }}@if($p->address && ($p->kelurahan || $p->kecamatan)), @endif {{ $p->kelurahan }} @if($p->kelurahan && $p->kecamatan), @endif {{ $p->kecamatan }}</div>
            @endif
            @if($p->description)<p class="text-xs mt-2 uz-t dark:!text-white/70">{{ $p->description }}</p>@endif
            <div class="text-[10px] mt-2 uz-muted dark:!text-white/40">{{ $p->created_at->format('d M Y H:i') }}</div>
        </div>
        @empty
        <div class="text-center py-10 text-sm uz-muted dark:!text-white/50">{{ __('Belum ada usulan.') }}</div>
        @endforelse

        <div class="mt-2">{{ $proposals->links() }}</div>
    </div>

</div>
@endsection
