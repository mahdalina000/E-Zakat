@extends('layouts.app')
@section('title', __('Lokasi Penyaluran Zakat — E-Zakat Banjarbaru'))

@section('head')
<!-- Leaflet CSS sudah dibundel oleh Vite (melalui app.js) — tidak perlu CDN -->

<style>
    /* KONSISTENSI PANEL PADA LIGHT MODE */
    .bg-panel {
        background-color: rgba(75, 139, 59, 0.12) !important;
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
        border-color: rgba(75, 139, 59, 0.25) !important;
    }
    .bg-panel-2,
    .bg-panel-2\/70 {
        background-color: rgba(255, 255, 255, 0.6) !important;
        border-color: rgba(75, 139, 59, 0.2) !important;
    }

    /* Custom Rules Dark Mode — teks gelap jadi terang, aksen emas tetap terbaca */
    body.dark-mode .text-black,
    body.dark-mode .text-oliveDark { color: #f8fafc !important; }
    body.dark-mode .text-black\/80,
    body.dark-mode .text-black\/70,
    body.dark-mode .text-black\/60,
    body.dark-mode .text-black\/50 { color: #e2e8f0 !important; }
    body.dark-mode .text-oliveDark\/80,
    body.dark-mode .text-oliveDark\/70,
    body.dark-mode .text-oliveDark\/60 { color: #cbd5e1 !important; }
    /* Aksen emas di dark mode */
    body.dark-mode .text-gold,
    body.dark-mode .text-gold2 { color: #D4AF37 !important; }
    body.dark-mode .text-gold { color: #F2C94C !important; }
    body.dark-mode .bg-gold\/15 { background-color: rgba(212,175,55,0.20) !important; }
    body.dark-mode .border-gold\/40 { border-color: rgba(212,175,55,0.45) !important; }

    /* FIX TEKS POPUP MAPS — terang di dark, gelap di light (kontras dua-duanya) */
    .leaflet-popup-content-wrapper,
    .leaflet-popup-content,
    .leaflet-popup-content b,
    .leaflet-popup-content span {
        color: #0F172A !important;
    }
    body.dark-mode .leaflet-popup-content-wrapper {
        background-color: #1e293b !important;
        border-color: rgba(212,175,55,0.3) !important;
    }
    body.dark-mode .leaflet-popup-content,
    body.dark-mode .leaflet-popup-content b,
    body.dark-mode .leaflet-popup-content span {
        color: #f8fafc !important;
    }

    /* BLOK PUTIH TRANSPARAN SAAT DARK MODE */
    body.dark-mode .bg-panel,
    body.dark-mode .bg-panel-2\/70,
    body.dark-mode .bg-panel-2 { 
        background-color: rgba(255, 255, 255, 0.12) !important; 
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
        border-color: rgba(255, 255, 255, 0.2) !important; 
    }

    body.dark-mode input {
        background-color: rgba(255, 255, 255, 0.15) !important;
        border-color: rgba(255, 255, 255, 0.25) !important;
        color: #FFFFFF !important;
    }

    /* MENYEMBUNYIKAN SEMUA CAHAYA/GLOW ORANYE KUNING DI BACKGROUND LAYOUT INDUK
       (tidak lagi menarget .absolute.right-0 agar lentera kanan tetap tampil) */
    body > div > div[class*="amber"],
    body > div > div[class*="yellow"],
    body > div > div[class*="earth"],
    [class*="bg-amber"],
    [class*="bg-yellow-500"],
    [class*="bg-gold"],
    [class*="from-amber"],
    [class*="from-yellow"] {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        background: none !important;
    }

    /* STRUKTUR GRID FIX */
    .fix-grid-layout {
        display: grid !important;
        grid-template-columns: 1fr !important;
        gap: 1.5rem !important;
        width: 100% !important;
    }
    @media (min-width: 1024px) {
        .fix-grid-layout {
            grid-template-columns: repeat(12, minmax(0, 1fr)) !important;
        }
        .fix-col-map {
            grid-column: span 8 / span 8 !important;
        }
        .fix-col-list {
            grid-column: span 4 / span 4 !important;
        }
    }

    .map-wrapper {
        width: 100% !important;
        height: 420px !important;
        position: relative !important;
        border-radius: 16px !important;
        overflow: hidden !important;
    }

    #map {
        width: 100% !important;
        height: 100% !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        z-index: 10 !important;
    }

    .leaflet-container {
        width: 100% !important;
        height: 100% !important;
    }

    /* CUSTOM PIN MARKER MAP */
    .custom-pin {
        width: 34px;
        height: 34px;
        border-radius: 50% 50% 50% 0;
        position: absolute;
        transform: rotate(-45deg);
        left: 50%;
        top: 50%;
        margin: -24px 0 0 -17px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2.5px solid #FFFFFF;
    }
    .custom-pin-icon {
        transform: rotate(45deg);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        filter: drop-shadow(0 1px 1px rgba(0,0,0,0.3));
    }
    .pin-baznas { background: #d4a017; }
    .pin-upz { background: #059669; }
    .pin-warga { background: #2563EB; }
    .pin-usul { background: #8b5cf6; }
</style>
@endsection

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6 space-y-4">

    <!-- BLOK 1: HEADER JUDUL & KARTU STATISTIK PENYALURAN -->
    <div class="bg-panel rounded-[24px] border border-panel-border p-5 lg:p-6 shadow-sm space-y-5 eze-up">
        <div>
            <h1 class="font-black text-oliveDark text-xl lg:text-2xl flex items-center gap-2">
                <i class="fa-solid fa-map-location-dot text-black"></i> {{ __('Lokasi Penyaluran Zakat — Banjarbaru') }}
            </h1>
            <p class="text-xs lg:text-sm text-black/70 mt-1 font-medium">{{ __('Peta interaktif titik penyaluran. Filter berdasarkan kategori dan klik pin untuk detail & rute.') }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="bg-panel-2 rounded-2xl px-4 py-3 border flex items-center justify-between shadow-sm" style="border-color: rgba(36,108,66,0.35);">
                <div class="flex items-center gap-3 min-w-0">
                    <svg viewBox="0 0 24 24" class="w-6 h-6 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-4h6v4M9 10h.01M12 10h.01M15 10h.01M9 14h.01M12 14h.01M15 14h.01"/></svg>
                    <div class="min-w-0">
                        <div class="font-extrabold text-xs text-oliveDark truncate">BAZNAS</div>
                        <div class="text-[10px] text-black/70 truncate">{{ __('Resmi • Kota Banjarbaru') }}</div>
                    </div>
                </div>
                <span id="countBaznas" class="font-black text-sm bg-olive text-white px-2.5 py-0.5 rounded-full shrink-0">0</span>
            </div>

            <div class="bg-panel-2 rounded-2xl px-4 py-3 border border-emerald-500/30 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3 min-w-0">
                    <svg viewBox="0 0 24 24" class="w-6 h-6 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c2.5 1.8 4 4.5 4 7.5H8c0-3 1.5-5.7 4-7.5zM4 21h16M6 21v-8h12v8M12 12v3M12 15v6"/></svg>
                    <div class="min-w-0">
                        <div class="font-extrabold text-xs text-oliveDark truncate">{{ __('UPZ / Masjid') }}</div>
                        <div class="text-[10px] text-black/70 truncate">{{ __('Menerima zakat fitrah & maal') }}</div>
                    </div>
                </div>
                <span id="countUpz" class="font-black text-sm bg-emerald-600 text-white px-2.5 py-0.5 rounded-full shrink-0">0</span>
            </div>

            <div class="bg-panel-2 rounded-2xl px-4 py-3 border border-blue-500/30 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3 min-w-0">
                    <svg viewBox="0 0 24 24" class="w-6 h-6 text-blue-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5M5 9.5V21h14V9.5M10 21v-6h4v6"/></svg>
                    <div class="min-w-0">
                        <div class="font-extrabold text-xs text-oliveDark truncate">{{ __('Rumah Warga') }}</div>
                        <div class="text-[10px] text-black/70 truncate">{{ __('Terdeteksi membutuhkan') }}</div>
                    </div>
                </div>
                <span id="countWarga" class="font-black text-sm bg-blue-600 text-white px-2.5 py-0.5 rounded-full shrink-0">0</span>
            </div>

            <div class="bg-panel-2 rounded-2xl px-4 py-3 border border-purple-500/30 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3 min-w-0">
                    <svg viewBox="0 0 24 24" class="w-6 h-6 text-purple-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3 6 6 .9-4.5 4.3 1 6.4-5.5-2.9-5.5 2.9 1-6.4L3 8.9 9 8l3-6z"/></svg>
                    <div class="min-w-0">
                        <div class="font-extrabold text-xs text-oliveDark truncate">{{ __('Usulan Warga') }}</div>
                        <div class="text-[10px] text-black/70 truncate">{{ __('Diusulkan & terverifikasi') }}</div>
                    </div>
                </div>
                <span id="countUsul" class="font-black text-sm bg-purple-600 text-white px-2.5 py-0.5 rounded-full shrink-0">0</span>
            </div>
        </div>
    </div>

    <!-- BLOK 2: BAR FILTER PETA TERPISAH -->
    <div class="bg-panel rounded-2xl p-3.5 border border-panel-border flex flex-wrap items-center justify-between gap-3 shadow-sm eze-up">
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-oliveDark">{{ __('Filter:') }}</span>
            <button data-filter="all" class="filter-btn bg-olive text-white px-4 py-1.5 rounded-full text-xs font-bold transition active:scale-95 shadow-sm">{{ __('Semua') }}</button>
            <button data-filter="baznas" class="filter-btn border text-black px-4 py-1.5 rounded-full text-xs font-bold transition active:scale-95" style="border-color: rgba(36,108,66,0.45);">BAZNAS</button>
            <button data-filter="upz" class="filter-btn border border-blue-500/40 text-black px-4 py-1.5 rounded-full text-xs font-bold transition active:scale-95">{{ __('UPZ/Masjid') }}</button>
            <button data-filter="warga" class="filter-btn border border-rose-500/40 text-black px-4 py-1.5 rounded-full text-xs font-bold transition active:scale-95">Warga</button>
            <button data-filter="usul" class="filter-btn border border-amber-500/40 text-black px-4 py-1.5 rounded-full text-xs font-bold transition active:scale-95">{{ __('Usulan') }}</button>
        </div>
        <div class="text-[11px] text-black/60 font-medium">
            <i class="fa-solid fa-circle-info mr-1"></i> {{ __('Data live dari pengelolaan Admin UPZ/BAZNAS.') }}
        </div>
    </div>

    <!-- CONTAINER UTAMA PETA & DAFTAR LOKASI -->
    <div class="fix-grid-layout">
        
        <!-- KOLOM PETA (KIRI) -->
        <div class="fix-col-map bg-panel rounded-[24px] border border-panel-border p-3.5 shadow-md w-full flex flex-col justify-between space-y-3 eze-col-left">
            <div class="map-wrapper">
                <div id="map"></div>
            </div>

            <!-- LEGENDA PENJELASAN WARNA PENANDA LOKASI DI BAWAH PETA -->
            <div class="bg-panel-2 rounded-2xl p-3 border border-panel-border">
                <div class="text-[11px] font-extrabold text-oliveDark mb-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-layer-group"></i> {{ __('Penjelasan Warna Titik Lokasi pada Peta:') }}
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px]">
                    <div class="flex items-center gap-2">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-4h6v4M9 10h.01M12 10h.01M15 10h.01M9 14h.01M12 14h.01M15 14h.01"/></svg>
                        <span class="text-black/80 font-semibold">{{ __('Kantor BAZNAS Resmi') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c2.5 1.8 4 4.5 4 7.5H8c0-3 1.5-5.7 4-7.5zM4 21h16M6 21v-8h12v8M12 12v3M12 15v6"/></svg>
                        <span class="text-black/80 font-semibold">{{ __('Masjid / Musholla / UPZ') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 text-blue-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5M5 9.5V21h14V9.5M10 21v-6h4v6"/></svg>
                        <span class="text-black/80 font-semibold">{{ __('Rumah Warga Membutuhkan') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM DAFTAR LOKASI (KANAN) -->
        <div class="fix-col-list bg-panel rounded-[24px] border border-panel-border p-5 shadow-md flex flex-col justify-between space-y-4 w-full eze-col-right">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h2 class="font-black text-xs uppercase tracking-wider text-oliveDark">{{ __('DAFTAR LOKASI') }}</h2>
                    <input id="searchLocation" type="text" placeholder="{{ __('Cari nama / alamat...') }}" class="border border-panel-border rounded-full px-3 py-1 text-xs bg-panel-2 font-medium w-36">
                </div>

                <!-- LIST LOKASI SCROLLABLE -->
                <div id="locationList" class="space-y-2.5 max-h-[350px] overflow-y-auto pr-1">
                    <!-- Item lokasi diproduksi via JS -->
                </div>
            </div>

            <div class="bg-panel-2 rounded-2xl p-3 border border-panel-border text-[11px] text-black/70 leading-relaxed">
                <i class="fa-solid fa-location-arrow text-oliveDark mr-1"></i> {{ __('Klik salah satu lokasi di daftar atau pin di peta untuk melihat rute petunjuk arah.') }}
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
window.ezOnReady(function () {
    const banjarbaruCoords = [-3.4402, 114.8302];
    const mapEl = document.getElementById('map');
    if (!mapEl) return;

    // Pakai kembali peta yang sudah ada HANYA jika container-nya masih elemen
    // yang sama (mis. saat kembali ke halaman ini via Turbo tanpa ganti #map).
    // Jika Turbo mengganti #map dengan elemen baru, buat peta baru agar tidak
    // kosong dan tidak memicu error "Map container is already initialized".
    let map = (window.__ezDirMap && window.__ezDirMap.getContainer() === mapEl)
        ? window.__ezDirMap : null;
    if (!map) {
        map = L.map(mapEl, {
            center: banjarbaruCoords,
            zoom: 13
        });
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);
        window.__ezDirMap = map;
    }

    function fixMapSize() {
        setTimeout(() => { map.invalidateSize(); }, 200);
        setTimeout(() => { map.invalidateSize(); }, 600);
    }
    fixMapSize();
    if (!window.__ezDirResizeBound) {
        window.__ezDirResizeBound = true;
        window.addEventListener('resize', fixMapSize);
    }

    function categoryIcon(category) {
        switch (category) {
            case 'baznas':
                // Gedung bertingkat (kantor resmi)
                return '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-4h6v4M9 10h.01M12 10h.01M15 10h.01M9 14h.01M12 14h.01M15 14h.01"/></svg>';
            case 'warga':
                // Rumah warga
                return '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5M5 9.5V21h14V9.5M10 21v-6h4v6"/></svg>';
            case 'usul':
                // Usulan warga: bintang
                return '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3 6 6 .9-4.5 4.3 1 6.4-5.5-2.9-5.5 2.9 1-6.4L3 8.9 9 8l3-6z"/></svg>';
            case 'upz':
            default:
                // Kubah masjid / musholla
                return '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c2.5 1.8 4 4.5 4 7.5H8c0-3 1.5-5.7 4-7.5zM4 21h16M6 21v-8h12v8M12 12v3M12 15v6"/></svg>';
        }
    }

    function createCustomIcon(category) {
        const catClass = category === 'baznas' ? 'pin-baznas' : (category === 'warga' ? 'pin-warga' : (category === 'usul' ? 'pin-usul' : 'pin-upz'));
        const svg = categoryIcon(category);
        return L.divIcon({
            className: 'custom-pin-wrapper',
            html: `<div class="custom-pin ${catClass}"><span class="custom-pin-icon">${svg}</span></div>`,
            iconSize: [34, 34],
            iconAnchor: [17, 34],
            popupAnchor: [0, -34]
        });
    }

    const locations = {!! json_encode($spots->map(fn ($s) => [
        'id' => $s['id'],
        'cat' => $s['cat'],
        'name' => $s['name'],
        'address' => $s['addr'],
        'lat' => $s['lat'],
        'lng' => $s['lng'],
    ])->values()) !!};

    // Fallback bila data kosong
    if (!locations.length) {
        locations.push({ id: 1, name: "BAZNAS Kota Banjarbaru", cat: "baznas", lat: -3.4428, lng: 114.8315, address: "Jl. Panglima Batur No. 1, Loktabat Utara" });
        locations.push({ id: 2, name: "UPZ Masjid Agung Al-Munawwarah", cat: "upz", lat: -3.4410, lng: 114.8340, address: "Jl. Trikora, Banjarbaru" });
        locations.push({ id: 3, name: "UPZ Masjid Landasan Ulin", cat: "upz", lat: -3.4500, lng: 114.8000, address: "Jl. A. Yani Km. 23, Landasan Ulin" });
        locations.push({ id: 4, name: "Penerima Fidyah & Zakat (Warga 1)", cat: "warga", lat: -3.4350, lng: 114.8250, address: "Guntung Paikat, Banjarbaru" });
    }

    let markers = [];

    function renderLocations(filter = 'all', search = '') {
        const listEl = document.getElementById('locationList');
        if(!listEl) return;
        listEl.innerHTML = '';

        markers.forEach(m => map.removeLayer(m));
        markers = [];

        let countBaznas = 0, countUpz = 0, countWarga = 0, countUsul = 0;

        locations.forEach(loc => {
            if(loc.cat === 'baznas') countBaznas++;
            if(loc.cat === 'upz') countUpz++;
            if(loc.cat === 'warga') countWarga++;
            if(loc.cat === 'usul') countUsul++;

            const matchFilter = filter === 'all' || loc.cat === filter;
            const matchSearch = loc.name.toLowerCase().includes(search.toLowerCase()) || loc.address.toLowerCase().includes(search.toLowerCase());

            if(matchFilter && matchSearch) {
                const marker = L.marker([loc.lat, loc.lng], { icon: createCustomIcon(loc.cat) }).addTo(map)
                    .bindPopup(`<b style="color:#0F172A;">${loc.name}</b><br><span style="font-size:11px; color:#475569;">${loc.address}</span><br><a href="https://www.google.com/maps/search/?api=1&query=${loc.lat},${loc.lng}" target="_blank" rel="noopener" style="display:inline-block;margin-top:6px;font-size:11px;font-weight:700;color:#e2b356;text-decoration:underline;">Buka di Google Maps &rarr;</a>`);
                markers.push(marker);

                const item = document.createElement('div');
                item.className = 'bg-panel-2 rounded-xl p-2.5 border border-panel-border hover:border-olive cursor-pointer transition text-xs flex items-center justify-between';
                
                let iconSvg = '<svg viewBox="0 0 24 24" class="w-5 h-5 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-4h6v4M9 10h.01M12 10h.01M15 10h.01M9 14h.01M12 14h.01M15 14h.01"/></svg>';
                let iconColor = 'text-amber-400';
                if (loc.cat === 'upz') { iconSvg = '<svg viewBox="0 0 24 24" class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c2.5 1.8 4 4.5 4 7.5H8c0-3 1.5-5.7 4-7.5zM4 21h16M6 21v-8h12v8M12 12v3M12 15v6"/></svg>'; iconColor = 'text-emerald-400'; }
                if (loc.cat === 'warga') { iconSvg = '<svg viewBox="0 0 24 24" class="w-5 h-5 text-blue-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5M5 9.5V21h14V9.5M10 21v-6h4v6"/></svg>'; iconColor = 'text-blue-400'; }
                if (loc.cat === 'usul') { iconSvg = '<svg viewBox="0 0 24 24" class="w-5 h-5 text-purple-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3 6 6 .9-4.5 4.3 1 6.4-5.5-2.9-5.5 2.9 1-6.4L3 8.9 9 8l3-6z"/></svg>'; iconColor = 'text-purple-400'; }

                item.innerHTML = `
                    <div class="flex items-start gap-2.5 overflow-hidden">
                        ${iconSvg}
                        <div class="truncate flex-1">
                            <div class="font-extrabold text-oliveDark truncate">${loc.name}</div>
                            <div class="text-[10px] text-black/70 truncate mt-0.5">${loc.address}</div>
                            <a href="https://www.google.com/maps/search/?api=1&query=${loc.lat},${loc.lng}" target="_blank" rel="noopener" onclick="event.stopPropagation()" class="inline-flex items-center gap-1 mt-1 text-[10px] font-bold text-gold2 hover:underline"><i class="fa-solid fa-map-location-dot"></i> Google Maps</a>
                        </div>
                    </div>
                `;
                item.addEventListener('click', () => {
                    map.setView([loc.lat, loc.lng], 15);
                    marker.openPopup();
                });
                listEl.appendChild(item);
            }
        });

        document.getElementById('countBaznas').textContent = countBaznas;
        document.getElementById('countUpz').textContent = countUpz;
        document.getElementById('countWarga').textContent = countWarga;
        document.getElementById('countUsul').textContent = countUsul;
    }

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.className = 'filter-btn border border-panel-border text-black px-4 py-1.5 rounded-full text-xs font-bold transition';
            });
            btn.className = 'filter-btn bg-olive text-white px-4 py-1.5 rounded-full text-xs font-bold transition shadow-sm';
            renderLocations(btn.dataset.filter, document.getElementById('searchLocation').value);
        });
    });

    document.getElementById('searchLocation')?.addEventListener('input', (e) => {
        const activeFilter = document.querySelector('.filter-btn.bg-olive')?.dataset.filter || 'all';
        renderLocations(activeFilter, e.target.value);
    });

    renderLocations();
});
</script>
@endsection