@extends('layouts.dashboard')
@section('title', ($location->exists ? __('Edit') : __('Tambah')) . ' ' . __('Lokasi — E-Zakat'))
@section('page-title', $location->exists ? __('Edit Lokasi') : __('Tambah Lokasi Baru'))
@section('page-sub', __('Lengkapi data lokasi penyaluran zakat'))
@section('content')
@php $locPrefix = auth()->user()->isSuperAdmin() ? 'super.locations' : 'admin.locations'; $locIndex = auth()->user()->isSuperAdmin() ? 'super.locations' : 'admin.locations.index'; @endphp
<div class="w-full max-w-none">
    <form method="POST" action="{{ $location->exists ? route("$locPrefix.update", $location) : route("$locPrefix.store") }}" class="rounded-[20px] border border-cream3/30 p-5 lg:p-6 space-y-4">
        @csrf
        @if($location->exists) @method('PUT') @endif

        <div>
            <label class="text-xs font-semibold text-oliveDark">{{ __('Nama Lokasi') }} *</label>
            <input name="name" value="{{ old('name', $location->name) }}" required class="mt-1 w-full border border-cream3 rounded-full px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive" placeholder="{{ __('mis. Masjid Al-Ikhlas') }}">
        </div>

        <div>
            <label class="text-xs font-semibold text-oliveDark">{{ __('Alamat') }} *</label>
            <input name="address" value="{{ old('address', $location->address) }}" required class="mt-1 w-full border border-cream3 rounded-full px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive" placeholder="{{ __('Jl. ...') }}">
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Kelurahan') }} *</label>
                <input name="kelurahan" value="{{ old('kelurahan', $location->kelurahan) }}" required class="mt-1 w-full border border-cream3 rounded-full px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive">
            </div>
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Kecamatan') }} *</label>
                <input name="kecamatan" value="{{ old('kecamatan', $location->kecamatan) }}" required class="mt-1 w-full border border-cream3 rounded-full px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Latitude') }} * <span class="text-olive/40 font-normal">{{ __('(-90 s/d 90)') }}</span></label>
                <input name="latitude" id="lat" value="{{ old('latitude', $location->latitude) }}" placeholder="{{ __('Otomatis saat simpan') }}" class="mt-1 w-full border border-cream3 rounded-full px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive">
            </div>
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Longitude') }} * <span class="text-olive/40 font-normal">{{ __('(-180 s/d 180)') }}</span></label>
                <input name="longitude" id="lng" value="{{ old('longitude', $location->longitude) }}" placeholder="{{ __('Otomatis saat simpan') }}" class="mt-1 w-full border border-cream3 rounded-full px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive">
            </div>
        </div>

        <div class="flex items-center gap-3 flex-wrap pt-0.5">
            <button type="button" id="btnGeocode" class="bg-cream border border-olive/30 text-olive text-xs font-semibold px-4 py-2 rounded-full hover:bg-cream3 inline-flex items-center gap-1.5 transition">
                <i class="fa-solid fa-location-crosshairs"></i> {{ __('Deteksi & verifikasi alamat') }}
            </button>
            <button type="button" id="btnMapPick" class="bg-olive text-white text-xs font-semibold px-4 py-2 rounded-full hover:bg-olive2 inline-flex items-center gap-1.5 transition">
                <i class="fa-solid fa-map-pin"></i> {{ __('Pin dari Peta') }}
            </button>
            <span id="geocodeStatus" class="text-[11px] font-semibold"></span>
        </div>
        <div id="mapPickWrap" class="hidden mt-3 rounded-2xl border border-cream3 overflow-hidden relative" style="height:340px">
            <div id="leafletMap" style="height:100%;width:100%"></div>
            <div id="mapLayerToggle" class="absolute top-2 right-2 z-[500] flex rounded-full overflow-hidden shadow border border-cream3 text-[11px] font-semibold">
                <button type="button" id="btnLayerStreet" class="px-3 py-1.5 bg-white text-olive">Jalan</button>
                <button type="button" id="btnLayerSat" class="px-3 py-1.5 bg-cream text-olive/60">Satelit</button>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Tipe Lokasi') }} *</label>
                <select name="type" class="mt-1 w-full border border-cream3 rounded-full px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive">
                    @php $types = ['upz'=>'UPZ / Masjid']; if(auth()->user()->isAdminBaznas() || auth()->user()->isSuperAdmin()) $types = ['baznas'=>'BAZNAS','upz'=>'UPZ / Masjid','warga'=>'Rumah Warga']; @endphp
                    @foreach($types as $k=>$v)
                        <option value="{{ $k }}" @selected(old('type',$location->type)===$k)>{{ $v }}</option>
                    @endforeach
                </select>
                @if(auth()->user()->isAdminUpz())
                    <p class="text-[11px] text-olive/50 mt-1">{{ __('Admin UPZ hanya dapat menambah lokasi bertipe UPZ/Masjid.') }}</p>
                @endif
            </div>
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Jam Operasional') }}</label>
                <input name="opening_hours" value="{{ old('opening_hours', $location->opening_hours) }}" class="mt-1 w-full border border-cream3 rounded-full px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive" placeholder="{{ __('mis. 08.00–16.00 WITA') }}">
            </div>
        </div>

        <div>
            <label class="text-xs font-semibold text-oliveDark">{{ __('No. Telepon / WA') }}</label>
            <input name="phone" value="{{ old('phone', $location->phone) }}" class="mt-1 w-full border border-cream3 rounded-full px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive" placeholder="{{ __('08xx-xxxx-xxxx') }}">
        </div>

        <div>
            <label class="text-xs font-semibold text-oliveDark">{{ __('Keterangan') }}</label>
            <textarea name="description" rows="3" class="mt-1 w-full border border-cream3 rounded-2xl px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive" placeholder="{{ __('Informasi tambahan...') }}">{{ old('description', $location->description) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $location->is_active ?? true)) class="accent-olive"> {{ __('Lokasi aktif (tampil di peta publik)') }}
        </label>

        <div class="flex gap-3 pt-2">
            <button class="bg-olive text-white font-semibold px-6 py-2.5 rounded-full hover:bg-olive2"><i class="fa-solid fa-floppy-disk mr-1"></i> {{ $location->exists ? __('Simpan Perubahan') : __('Simpan Lokasi') }}</button>
            <a href="{{ route($locIndex) }}" class="bg-cream border border-cream3 text-olive font-semibold px-6 py-2.5 rounded-full hover:bg-cream3">{{ __('Batal') }}</a>
        </div>
    </form>
</div>

@section('scripts')
    <script>
    window.ezOnReady(function () {
        const btn = document.getElementById('btnGeocode');
        if (!btn) return;
        const status = document.getElementById('geocodeStatus');

        btn.addEventListener('click', async function (e) {
            e.preventDefault();
            const address = (document.querySelector('[name=address]')?.value || '').trim();
            const kel = (document.querySelector('[name=kelurahan]')?.value || '').trim();
            const kec = (document.querySelector('[name=kecamatan]')?.value || '').trim();

            if (!address) {
                status.textContent = '{{ __('Isi alamat dahulu.') }}';
                status.style.color = '#dc2626';
                return;
            }

            btn.disabled = true;
            status.textContent = '{{ __('Mencari koordinat…') }}';
            status.style.color = '';

            try {
                const r = await fetch('{{ route("admin.locations.geocode") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ address, kelurahan: kel, kecamatan: kec })
                });
                const j = await r.json();

                if (j.ok) {
                    document.getElementById('lat').value = j.lat.toFixed(7);
                    document.getElementById('lng').value = j.lng.toFixed(7);
                    status.textContent = '✔ ' + '{{ __('Koordinat ditemukan:') }}' + ' ' + j.lat.toFixed(5) + ', ' + j.lng.toFixed(5);
                    status.style.color = '#15803d';
                } else {
                    status.textContent = '✖ ' + j.message;
                    status.style.color = '#dc2626';
                }
            } catch (err) {
                status.textContent = '{{ __('Gagal menghubungi layanan geocoding.') }}';
                status.style.color = '#dc2626';
            } finally {
                btn.disabled = false;
            }
        });

        // ==== PIN DARI PETA (Leaflet) ====
        const btnMap = document.getElementById('btnMapPick');
        const mapWrap = document.getElementById('mapPickWrap');
        let map = null, marker = null;

        function loadLeaflet(cb) {
            if (window.L) { cb(); return; }
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(link);
            const s = document.createElement('script');
            s.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            s.onload = cb;
            document.head.appendChild(s);
        }

        function val(name) {
            return (document.querySelector('[name=' + name + ']')?.value || '').trim();
        }

        function setCoords(lat, lng) {
            document.getElementById('lat').value = lat.toFixed(7);
            document.getElementById('lng').value = lng.toFixed(7);
        }

        function ensureMap() {
            loadLeaflet(function () {
                if (map) { if (map.invalidateSize) setTimeout(() => map.invalidateSize(), 100); return; }
                const lat0 = parseFloat(val('latitude')) || -3.4420;
                const lng0 = parseFloat(val('longitude')) || 114.8310;
                map = L.map('leafletMap').setView([lat0, lng0], 14);

                const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap'
                });
                const satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    attribution: '© Esri'
                });
                streetLayer.addTo(map);

                marker = L.marker([lat0, lng0], { draggable: true }).addTo(map);
                marker.on('dragend', function () {
                    const p = marker.getLatLng();
                    setCoords(p.lat, p.lng);
                    status.textContent = '✔ ' + '{{ __('Posisi disimpan:') }}' + ' ' + p.lat.toFixed(5) + ', ' + p.lng.toFixed(5);
                    status.style.color = '#15803d';
                });
                map.on('click', function (e) {
                    marker.setLatLng(e.latlng);
                    setCoords(e.latlng.lat, e.latlng.lng);
                    status.textContent = '✔ ' + '{{ __('Posisi disimpan:') }}' + ' ' + e.latlng.lat.toFixed(5) + ', ' + e.latlng.lng.toFixed(5);
                    status.style.color = '#15803d';
                });

                // Toggle Jalan ⇄ Satelit
                const btnSt = document.getElementById('btnLayerStreet');
                const btnSat = document.getElementById('btnLayerSat');
                function setLayer(sat) {
                    if (sat) { map.removeLayer(streetLayer); satLayer.addTo(map); btnSat.className = 'px-3 py-1.5 bg-white text-olive'; btnSt.className = 'px-3 py-1.5 bg-cream text-olive/60'; }
                    else { map.removeLayer(satLayer); streetLayer.addTo(map); btnSt.className = 'px-3 py-1.5 bg-white text-olive'; btnSat.className = 'px-3 py-1.5 bg-cream text-olive/60'; }
                }
                btnSt.addEventListener('click', function () { setLayer(false); });
                btnSat.addEventListener('click', function () { setLayer(true); });

                setTimeout(() => map.invalidateSize(), 100);
            });
        }

        function placeOnMap(lat, lng) {
            ensureMap();
            setTimeout(function () {
                if (map) {
                    map.flyTo([lat, lng], 17, { duration: 0.6 });
                    if (marker) marker.setLatLng([lat, lng]);
                    setCoords(lat, lng);
                }
            }, 150);
        }

        if (btnMap && mapWrap) {
            btnMap.addEventListener('click', function () {
                if (mapWrap.classList.contains('hidden')) {
                    mapWrap.classList.remove('hidden');
                    status.textContent = '{{ __('Klik pada peta untuk menandai lokasi presisi.') }}';
                    status.style.color = '#b45309';
                }
                ensureMap();
            });
        }

        // ==== GE0CODING OTOMATIS saat mengetik alamat ====
        let geoDebounce = null;
        function autoGeocodeLoc() {
            const addr = val('address');
            const kel = val('kelurahan');
            const kec = val('kecamatan');
            if (!addr && !kel && !kec) return;
            status.textContent = '{{ __('Mencari koordinat otomatis…') }}';
            status.style.color = '#b45309';
            fetch('{{ route("admin.locations.geocode") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ address: addr, kelurahan: kel, kecamatan: kec })
            }).then(function (r) { return r.json(); }).then(function (j) {
                if (j.ok) {
                    placeOnMap(j.lat, j.lng);
                    status.textContent = '✔ ' + '{{ __('Koordinat ditemukan:') }}' + ' ' + j.lat.toFixed(5) + ', ' + j.lng.toFixed(5);
                    status.style.color = '#15803d';
                } else {
                    status.textContent = '✖ ' + (j.message || '{{ __('Alamat tidak ditemukan.') }}');
                    status.style.color = '#dc2626';
                }
            }).catch(function () {
                status.textContent = '{{ __('Gagal geocoding.') }}';
                status.style.color = '#dc2626';
            });
        }
        ['address', 'kelurahan', 'kecamatan'].forEach(function (nm) {
            const el = document.querySelector('[name=' + nm + ']');
            if (el) el.addEventListener('input', function () {
                clearTimeout(geoDebounce);
                geoDebounce = setTimeout(autoGeocodeLoc, 700);
            });
        });
    });
    </script>
    @endsection
    @endsection
