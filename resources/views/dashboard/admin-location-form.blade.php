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
                <input name="latitude" id="lat" value="{{ old('latitude', $location->latitude ?? '-3.4420') }}" required class="mt-1 w-full border border-cream3 rounded-full px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive">
            </div>
            <div>
                <label class="text-xs font-semibold text-oliveDark">{{ __('Longitude') }} * <span class="text-olive/40 font-normal">{{ __('(-180 s/d 180)') }}</span></label>
                <input name="longitude" id="lng" value="{{ old('longitude', $location->longitude ?? '114.8310') }}" required class="mt-1 w-full border border-cream3 rounded-full px-4 py-2.5 text-sm bg-cream2 outline-none focus:border-olive">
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
@endsection
