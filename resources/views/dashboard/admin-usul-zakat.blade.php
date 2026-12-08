@extends('layouts.dashboard')
@section('title', __('Usul Zakat — E-Zakat'))
@section('page-title', __('Usul Zakat'))
@section('page-sub', __('Verifikasi usulan warga yang memerlukan zakat'))

@section('head')
<style>
html:not(.dark) .auz-name { color:#14261C !important; }
html:not(.dark) .auz-badge { background:#d1fae5 !important; color:#065f46 !important; border-color:#6ee7b7 !important; }
html:not(.dark) .auz-verified { color:#047857 !important; }
</style>
@endsection

@section('content')
    <div class="flex items-center justify-between mb-4">
        <p class="text-xs text-olive/60 dark:text-white/60">{{ __('Usulan terverifikasi akan muncul di peta penyaluran.') }}</p>
        <span class="text-xs font-bold px-3.5 py-1.5 rounded-full border bg-[#EDE2CE] text-[#14261C] border-[#C2B280] dark:bg-[#163022] dark:text-white dark:border-white/15">{{ $proposals->total() }} {{ __('usulan') }}</span>
    </div>

    @forelse($proposals as $p)
    <div class="bg-white dark:bg-[#163022] rounded-[16px] border border-cream3 dark:border-white/15 p-4 mb-3">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-[220px] flex-1">
                <div class="flex items-center gap-2">
                    <div class="auz-name font-bold text-[#14261C] dark:text-white text-sm">{{ $p->warga_name }}</div>
                    <span class="auz-badge text-[10px] font-bold px-2.5 py-1 rounded-full
                        {{ $p->status === 'verified' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300 dark:bg-emerald-500/20 dark:text-emerald-300 dark:border-emerald-500/30'
                           : ($p->status === 'rejected' ? 'bg-red-100 text-red-600 dark:bg-red-500/20 dark:text-red-300'
                           : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300') }}">
                        {{ $p->statusLabel() }}
                    </span>
                </div>
                <div class="text-xs text-olive/60 dark:text-white/60 mt-1 space-y-0.5">
                    @if($p->address || $p->kelurahan || $p->kecamatan)
                    <div><i class="fa-solid fa-location-dot mr-1 text-[10px]"></i>{{ $p->address }}@if($p->address && ($p->kelurahan || $p->kecamatan)), @endif {{ $p->kelurahan }}@if($p->kelurahan && $p->kecamatan), @endif {{ $p->kecamatan }}</div>
                    @endif
                    @if($p->phone)<div><i class="fa-solid fa-phone mr-1 text-[10px]"></i>{{ $p->phone }}</div>@endif
                    @if($p->latitude && $p->longitude)<div><i class="fa-solid fa-earth-asia mr-1 text-[10px]"></i>{{ $p->latitude }}, {{ $p->longitude }}</div>@endif
                    <div><i class="fa-solid fa-user-pen mr-1 text-[10px]"></i>{{ __('Dilaporkan oleh:') }} {{ $p->reporter?->name ?? '-' }} · {{ $p->created_at->format('d M Y H:i') }}</div>
                </div>
                @if($p->description)
                <p class="text-xs text-olive/70 dark:text-white/70 mt-2 bg-cream2 dark:bg-white/5 rounded-xl px-3 py-2">{{ $p->description }}</p>
                @endif
                @if($p->status === 'verified' && $p->verifier)
                <div class="auz-verified text-[10px] text-emerald-700 dark:text-emerald-400 mt-2"><i class="fa-solid fa-check-circle mr-1"></i>{{ __('Diverifikasi oleh') }} {{ $p->verifier->name }} · {{ $p->verified_at?->format('d M Y H:i') }}</div>
                @endif
                @if($p->status === 'rejected' && $p->admin_note)
                <div class="text-[10px] text-red-500 dark:text-red-300 mt-2"><i class="fa-solid fa-circle-xmark mr-1"></i>{{ __('Catatan:') }} {{ $p->admin_note }}</div>
                @endif
            </div>

            @if($p->status === 'pending')
            <div class="flex flex-col gap-2">
                <a href="{{ route('admin.usul-zakat.show', $p) }}" class="w-full text-center bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold px-4 py-2 rounded-full shadow transition active:scale-[0.98]"><i class="fa-solid fa-map-location-dot mr-1"></i>{{ __('Verifikasi & Tandai Lokasi') }}</a>
                <button type="button" onclick="window.confirmReject && window.confirmReject({action:'{{ route('admin.usul-zakat.reject', $p) }}'})" class="w-full bg-red-100 text-red-600 dark:bg-red-500/20 dark:text-red-300 text-xs font-bold px-4 py-2 rounded-full border border-red-200 dark:border-red-500/30 transition active:scale-[0.98]"><i class="fa-solid fa-xmark mr-1"></i>{{ __('Tolak') }}</button>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="text-center py-14 text-sm text-olive/50 dark:text-white/50">{{ __('Belum ada usulan.') }}</div>
    @endforelse

    <div class="mt-2">{{ $proposals->links() }}</div>

    @include('components.confirm-reject')
@endsection
