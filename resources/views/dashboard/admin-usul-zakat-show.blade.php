@extends('layouts.dashboard')
@section('title', __('Verifikasi Usul Zakat — E-Zakat'))
@section('page-title', __('Verifikasi Usul Zakat'))
@section('page-sub', __('Tinjau data warga dan tandai lokasinya di peta'))

@section('head')
<style>
    .vz-map { width:100%; height:320px; border-radius:16px; overflow:hidden; border:1px solid rgba(20,38,28,.15); z-index:1; }
    body.dark-mode .vz-map { border-color:rgba(255,255,255,.15); }
    .vz-map .leaflet-container { border-radius:16px; }
</style>
@endsection

@section('content')
<div class="max-w-4xl">

    <a href="{{ route('admin.usul-zakat') }}" class="inline-flex items-center gap-2 text-xs font-bold text-olive dark:text-white mb-4 hover:underline"><i class="fa-solid fa-arrow-left"></i>{{ __('Kembali ke daftar') }}</a>

    @if($proposal->status !== 'pending')
    <div class="mb-4 text-xs {{ $proposal->status === 'verified' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-600 border border-red-200' }} rounded-xl px-4 py-3">
        <i class="fa-solid fa-circle-info mr-1"></i>{{ __('Usulan ini sudah ') }}<b>{{ $proposal->statusLabel() }}</b>{{ __(' — tidak dapat diverifikasi ulang.') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-5">
        {{-- DATA WARGA --}}
        <div class="bg-white dark:bg-[#163022] rounded-[20px] border border-cream3 dark:border-white/15 p-5">
            <h3 class="font-bold text-oliveDark dark:text-white text-sm mb-4 flex items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-olive/10 text-olive flex items-center justify-center"><i class="fa-solid fa-user text-xs"></i></span>
                {{ __('Data Warga') }}
            </h3>
            <dl class="space-y-2.5 text-xs">
                <div class="flex justify-between gap-3 border-b border-cream3 dark:border-white/10 pb-2">
                    <dt class="text-olive/50 dark:text-white/50">{{ __('Nama') }}</dt>
                    <dd class="font-bold text-oliveDark dark:text-white text-right">{{ $proposal->warga_name }}</dd>
                </div>
                <div class="flex justify-between gap-3 border-b border-cream3 dark:border-white/10 pb-2">
                    <dt class="text-olive/50 dark:text-white/50">{{ __('Telepon') }}</dt>
                    <dd class="text-oliveDark dark:text-white text-right">{{ $proposal->phone ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-3 border-b border-cream3 dark:border-white/10 pb-2">
                    <dt class="text-olive/50 dark:text-white/50">{{ __('NIK') }}</dt>
                    <dd class="text-oliveDark dark:text-white text-right">{{ $proposal->nik ? mask_sensitive($proposal->nik) : '-' }}</dd>
                </div>
                <div class="flex justify-between gap-3 border-b border-cream3 dark:border-white/10 pb-2">
                    <dt class="text-olive/50 dark:text-white/50">{{ __('Kelurahan') }}</dt>
                    <dd class="text-oliveDark dark:text-white text-right">{{ $proposal->kelurahan ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-3 border-b border-cream3 dark:border-white/10 pb-2">
                    <dt class="text-olive/50 dark:text-white/50">{{ __('Kecamatan') }}</dt>
                    <dd class="text-oliveDark dark:text-white text-right">{{ $proposal->kecamatan ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-3 border-b border-cream3 dark:border-white/10 pb-2">
                    <dt class="text-olive/50 dark:text-white/50">{{ __('Alamat') }}</dt>
                    <dd class="text-oliveDark dark:text-white text-right">{{ $proposal->address ?? '-' }}</dd>
                </div>
                @if($proposal->description)
                <div class="pt-1">
                    <dt class="text-olive/50 dark:text-white/50 mb-1">{{ __('Deskripsi Kondisi / Kebutuhan') }}</dt>
                    <dd class="text-oliveDark dark:text-white bg-cream2 dark:bg-white/5 rounded-xl px-3 py-2">{{ $proposal->description }}</dd>
                </div>
                @endif
                <div class="flex justify-between gap-3 pt-1">
                    <dt class="text-olive/50 dark:text-white/50">{{ __('Dilaporkan oleh') }}</dt>
                    <dd class="text-oliveDark dark:text-white text-right">{{ $proposal->reporter?->name ?? '-' }} · {{ $proposal->created_at->format('d M Y') }}</dd>
                </div>
            </dl>
        </div>

        {{-- TANDAI LOKASI --}}
        <div class="bg-white dark:bg-[#163022] rounded-[20px] border border-cream3 dark:border-white/15 p-5">
            <h3 class="font-bold text-oliveDark dark:text-white text-sm mb-1 flex items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-olive/10 text-olive flex items-center justify-center"><i class="fa-solid fa-map-location-dot text-xs"></i></span>
                {{ __('Tandai Lokasi') }}
            </h3>
            <p class="text-[11px] text-olive/60 dark:text-white/60 mb-3">{{ __('Klik peta untuk menandai titik lokasi warga. Lokasi ini yang akan muncul di peta penyaluran setelah diverifikasi.') }}</p>
            <div class="relative">
                <div class="vz-map" id="verifyMap"></div>
                <div class="absolute top-2 right-2 z-[500] flex gap-1 text-[11px] shadow-sm" id="vzLayerCtrl">
                    <button type="button" id="vzBtnStreet" class="px-3 py-1.5 bg-white text-olive rounded-l-xl">Jalan</button>
                    <button type="button" id="vzBtnSat" class="px-3 py-1.5 bg-cream text-olive/60 rounded-r-xl">Satelit</button>
                </div>
            </div>
            <p class="text-[10px] text-olive/50 dark:text-white/50 mt-1" id="vzHint">{{ $proposal->latitude && $proposal->longitude ? __('Koordinat sudah tercatat — klik untuk menyesuaikan.') : __('Klik peta untuk menandai titik lokasi.') }}</p>
        </div>
    </div>

    @if($proposal->status === 'pending')
    <div class="flex flex-col sm:flex-row gap-3">
        <form method="POST" action="{{ route('admin.usul-zakat.verify', $proposal) }}" class="flex-1" onsubmit="if(!document.getElementById('vzLat').value || !document.getElementById('vzLng').value){alert('{{ __("Tandai lokasi di peta terlebih dahulu.") }}');return false;}">
            @csrf
            <input type="hidden" name="latitude" id="vzLat" value="{{ $proposal->latitude }}">
            <input type="hidden" name="longitude" id="vzLng" value="{{ $proposal->longitude }}">
            <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 rounded-full text-sm shadow-md transition active:scale-[0.98]"><i class="fa-solid fa-circle-check mr-2"></i>{{ __('Verifikasi & Simpan Lokasi') }}</button>
        </form>
        <button type="button" onclick="window.confirmReject && window.confirmReject({action:'{{ route('admin.usul-zakat.reject', $proposal) }}'})" class="flex-1 bg-red-100 text-red-600 dark:bg-red-500/20 dark:text-red-300 border border-red-200 dark:border-red-500/30 font-bold py-3 rounded-full text-sm transition active:scale-[0.98]"><i class="fa-solid fa-xmark mr-2"></i>{{ __('Tolak Usulan') }}</button>
    </div>
    @endif

    @include('components.confirm-reject')
</div>
@endsection

@section('scripts')
<script>
window.ezOnReady(function () {
    if (typeof L === 'undefined') return;
    var mapEl = document.getElementById('verifyMap');
    if (!mapEl) return;

    var latInput = document.getElementById('vzLat');
    var lngInput = document.getElementById('vzLng');
    var hint = document.getElementById('vzHint');

    if (L.Icon && L.Icon.Default) {
        try {
            delete L.Icon.Default.prototype._getIconUrl;
            L.Icon.Default.mergeOptions({
                iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png'
            });
        } catch (e) {}
    }

    var cityCenter = [-3.319, 114.589]; // Banjarbaru
    var kecamatanFallback = {
        'landasan ulin': [-3.4448, 114.7789],
        'cempaka': [-3.3720, 114.8770],
        'banjarbaru selatan': [-3.4700, 114.8350],
        'banjarbaru utara': [-3.4300, 114.8170],
        'liang anggang': [-3.3660, 114.8200]
    };

    var map = L.map(mapEl).setView(cityCenter, 13);
    var streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);
    var satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: '&copy; Esri'
    });

    var marker = null;
    function setMarker(lat, lng, zoom) {
        if (marker) map.removeLayer(marker);
        marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        marker.on('dragend', function () {
            var p = marker.getLatLng();
            setMarker(p.lat, p.lng, map.getZoom());
        });
        latInput.value = lat.toFixed(7);
        lngInput.value = lng.toFixed(7);
        hint.textContent = 'Koordinat: ' + lat.toFixed(5) + ', ' + lng.toFixed(5);
        map.flyTo([lat, lng], zoom || 17, { duration: 0.6 });
    }
    map.on('click', function (e) { setMarker(e.latlng.lat, e.latlng.lng); });

    // Toggle Jalan ⇄ Satelit
    var btnSt = document.getElementById('vzBtnStreet');
    var btnSat = document.getElementById('vzBtnSat');
    if (btnSt && btnSat) {
        function setLayer(sat) {
            if (sat) { map.removeLayer(streetLayer); satLayer.addTo(map); btnSat.className = 'px-3 py-1.5 bg-white text-olive'; btnSt.className = 'px-3 py-1.5 bg-cream text-olive/60'; }
            else { map.removeLayer(satLayer); streetLayer.addTo(map); btnSt.className = 'px-3 py-1.5 bg-white text-olive'; btnSat.className = 'px-3 py-1.5 bg-cream text-olive/60'; }
        }
        btnSt.addEventListener('click', function () { setLayer(false); });
        btnSat.addEventListener('click', function () { setLayer(true); });
    }

    var address = @json($proposal->address ?? '');
    var kel = @json($proposal->kelurahan ?? '');
    var kec = @json($proposal->kecamatan ?? '');

    // 1) Koordinat tersimpan → langsung pakai
    if (latInput.value && lngInput.value) {
        setMarker(parseFloat(latInput.value), parseFloat(lngInput.value));
        return;
    }

    // 2) Auto-geocoding alamat warga (route server + fallback bertingkat)
    var placedFallback = false;
    function placeFallback() {
        if (placedFallback) return;
        placedFallback = true;
        var key = (kec || '').toLowerCase();
        var fb = kecamatanFallback[key] || cityCenter;
        setMarker(fb[0], fb[1], 13);
        hint.textContent = 'Lokasi diperkirakan dari ' + (kec || 'kota Banjarbaru') + ' — klik peta untuk menyesuaikan';
        latInput.value = fb[0].toFixed(7);
        lngInput.value = fb[1].toFixed(7);
    }

    if (address || kel || kec) {
        var ctrl = new AbortController();
        var timer = setTimeout(function () { ctrl.abort(); }, 8000);
        fetch('{{ route("admin.locations.geocode") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ address: address, kelurahan: kel, kecamatan: kec }),
            signal: ctrl.signal
        })
            .then(function (r) { return r.json(); })
            .then(function (j) {
                clearTimeout(timer);
                if (j.ok) {
                    setMarker(parseFloat(j.lat), parseFloat(j.lng), 17);
                } else {
                    placeFallback();
                }
            })
            .catch(function () { clearTimeout(timer); placeFallback(); });
    } else {
        placeFallback();
    }
});
</script>
@endsection
