@extends('layouts.dashboard')
@section('title', __('Harga Beras Banjar — E-Zakat'))
@section('page-title', __('Pengelolaan Harga Beras Banjar'))
@section('page-sub', __('Harga ini menjadi acuan perhitungan Zakat Fitrah'))

@section('head')
<style>
html:not(.dark) body:not(.dark) #beras-current-price-card { color:#14261C !important; }
html:not(.dark) body:not(.dark) #beras-current-price-card .beras-label-item { color:#2E6B47 !important; font-weight:700 !important; }
html:not(.dark) body:not(.dark) #beras-current-price-card .beras-muted-item { color:#475569 !important; }
html:not(.dark) body:not(.dark) #beras-nominal-box { display:inline-block; background-color:#F4F1EA !important; border:1px solid rgba(194,178,128,0.75) !important; color:#14261C !important; font-size:2.25rem !important; padding:0.25rem 0.75rem !important; border-radius:0.5rem !important; }
</style>
@endsection


@section('content')
<div class="grid lg:grid-cols-3 gap-4">
    <div class="lg:col-span-1 space-y-4">
        <div id="beras-current-price-card" class="bg-olive rounded-[20px] p-5 text-white">
            <div class="beras-label-item text-xs tracking-[0.14em] font-semibold text-cream/80">{{ __('HARGA SAAT INI') }}</div>
            <div id="beras-nominal-box" class="text-4xl font-black mt-2">Rp {{ number_format($current->price ?? 16000,0,',','.') }}</div>
            <div class="beras-muted-item text-cream/70 text-xs">{{ __('per kilogram Beras Banjar') }}</div>
            <div class="beras-muted-item mt-3 text-xs text-cream/70"><i class="fa-regular fa-clock mr-1"></i> {{ $current?->updated_at?->translatedFormat('d M Y, H:i') ?? '-' }}</div>
            <div class="beras-muted-item text-xs text-cream/70"><i class="fa-solid fa-user-pen mr-1"></i> {{ $current?->updater?->name ?? __('Sistem') }}</div>
        </div>

        <form method="POST" action="{{ route('admin.beras.update') }}" class="rounded-[20px] border border-cream3/30 p-5 space-y-4">
            @csrf
            <div class="font-bold text-oliveDark text-sm"><i class="fa-solid fa-pen-to-square text-olive mr-2"></i> {{ __('Perbarui Harga') }}</div>
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Harga baru (Rp / kg)') }} *</label>
                                <div class="mt-1 flex items-center gap-2 px-4 py-3" style="background:rgba(255,255,255,0.10); border:1px solid rgba(255,255,255,0.30); border-radius:16px;">
                    <span class="text-sm font-bold text-olive">Rp</span>
                    <input name="price_display" id="priceDisplay" type="text" inputmode="numeric" value="{{ $current->price ?? 16000 }}" required class="w-full outline-none font-bold text-xl text-olive min-w-0" style="background-color:transparent !important; border:none !important; box-shadow:none !important;">
                    <input type="hidden" name="price" id="priceHidden" value="{{ $current->price ?? 16000 }}">
                    <span class="text-xs text-olive/60 font-semibold whitespace-nowrap">{{ __('/kg') }}</span>
                </div>
                <p class="text-[11px] text-olive/50 mt-1">{{ __('Valid: Rp5.000 – Rp100.000 per kg.') }}</p>
            </div>
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Catatan perubahan') }}</label>
                <input name="note" class="mt-1 w-full outline-none text-sm px-4 py-3" style="background:rgba(255,255,255,0.10) !important; border:1px solid rgba(255,255,255,0.30) !important; border-radius:16px;" placeholder="{{ __('mis. Penyesuaian harga pasar') }}">
            </div>
            <button class="w-full bg-olive text-white font-bold py-3 rounded-full hover:bg-olive2"><i class="fa-solid fa-floppy-disk mr-1"></i> {{ __('Simpan Harga Baru') }}</button>
            <p class="text-[11px] text-olive/50"><i class="fa-solid fa-circle-info mr-1"></i> {{ __('Setiap perubahan dicatat dalam riwayat.') }}</p>
        </form>
    </div>

    <div class="lg:col-span-2">
        <div class="rounded-[20px] border border-cream3/30 p-5 lg:p-6 space-y-4" style="background: rgba(255,255,255,0.32); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);">
            <div class="font-bold text-oliveDark text-sm mb-3"><i class="fa-solid fa-clock-rotate-left text-olive mr-2"></i> {{ __('Riwayat Perubahan Harga') }}</div>
            <div class="overflow-x-auto" style="max-height:420px; overflow-y:auto;">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs text-olive/50 border-b border-cream3">
                        <th class="py-2 pr-3">{{ __('Harga') }}</th><th class="py-2 pr-3">{{ __('Catatan') }}</th><th class="py-2 pr-3">{{ __('Diubah oleh') }}</th><th class="py-2">{{ __('Waktu') }}</th>
                    </tr></thead>
                    <tbody>
                    @forelse($history as $h)
                        <tr class="border-b border-cream2">
                            <td class="py-2.5 pr-3 font-bold text-olive">Rp {{ number_format($h->price,0,',','.') }}</td>
                            <td class="py-2.5 pr-3 text-xs text-olive/70">{{ $h->note }}</td>
                            <td class="py-2.5 pr-3 text-xs">{{ $h->updater->name ?? __('Sistem') }}</td>
                            <td class="py-2.5 text-xs text-olive/50">{{ $h->created_at->translatedFormat('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-olive/40 text-xs">{{ __('Belum ada riwayat perubahan.') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $history->links() }}</div>
        </div>
    </div>
</div>

<script>
(function(){
    const display = document.getElementById('priceDisplay');
    const hidden = document.getElementById('priceHidden');
    if(!display || !hidden) return;
    const fmt = n => n.replace(/\D/g,'').replace(/\B(?=(\d{3})+(?!\d))/g,'.');
    display.addEventListener('input', function(){
        hidden.value = display.value.replace(/\D/g,'');
        display.value = fmt(display.value);
    });
    display.addEventListener('blur', function(){
        hidden.value = display.value.replace(/\D/g,'');
        display.value = fmt(display.value);
    });
})();
</script>
@endsection
