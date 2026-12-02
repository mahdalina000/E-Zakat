@extends('layouts.dashboard')
@section('title', __('Survei Kepuasan Masyarakat — E-Zakat'))
@section('page-title', __('Survei Kepuasan Masyarakat'))
@section('page-sub', __('Bantu kami meningkatkan kualitas layanan'))

@section('head')
<style>
    /* Kartu soal: Light = krem agak gelap (tidak putih), Dark = hijau transparan */
    .skm-q { border:1px solid #CFC0A4; background:#E9DFC9; }
    body.dark-mode .skm-q { border:1px solid rgba(255,255,255,0.12); background:rgba(255,255,255,0.05); }

    /* Warna teks adaptif Light/Dark */
    .skm-title { color:#14261C; }
    body.dark-mode .skm-title { color:#ffffff; }
    .skm-muted { color:rgba(20,38,28,.58); }
    body.dark-mode .skm-muted { color:rgba(245,222,179,.6); }

    /* Radio rating: adaptif */
    .rating-label input { display:none; }
    .rating-label span {
        display:inline-flex; width:34px; height:34px; align-items:center; justify-content:center;
        border-radius:999px; font-weight:700; font-size:13px; color:#14261C;
        background:rgba(20,38,28,.10); border:1px solid rgba(20,38,28,.22);
        cursor:pointer; transition:all .15s ease;
    }
    body.dark-mode .rating-label span {
        color:#cfe0d4; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.15);
    }
    .rating-label input:checked + span { background:#e2b356; color:#12301f; border-color:#e2b356; transform:scale(1.08); box-shadow:0 4px 14px -4px rgba(226,179,86,.6); }
    .rating-label:hover span { border-color:rgba(226,179,86,.6); }

    /* Textarea komentar: adaptif */
    .skm-textarea {
        width:100%; border-radius:0.75rem; padding:0.75rem 1rem; font-size:0.875rem;
        background:rgba(20,38,28,.04); border:1px solid rgba(20,38,28,.12); color:#14261C;
        outline:none;
    }
    .skm-textarea::placeholder { color:rgba(20,38,28,.4); }
    .skm-textarea:focus { border-color:rgba(226,179,86,.6); }
    body.dark-mode .skm-textarea {
        background:rgba(255,255,255,.10); border:1px solid rgba(255,255,255,.15); color:#ffffff;
    }
    body.dark-mode .skm-textarea::placeholder { color:rgba(245,222,179,.4); }
</style>
@endsection

@section('content')
<div class="p-5 lg:p-8 max-w-6xl mx-auto w-full">
    @if($errors->any())
        <div class="mb-4 rounded-xl border border-red-400/50 bg-red-500/10 text-red-200 px-4 py-3 text-sm">
            {{ __('Mohon isi penilaian untuk semua pertanyaan.') }}
        </div>
    @endif

    <form method="POST" action="{{ route('skm.store') }}">
        @csrf

        <!-- Bar informasi ringkas -->
        <div class="skm-q rounded-xl p-4 mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-sm skm-title">
                <i class="fa-solid fa-list-check text-gold2"></i>
                <span class="font-semibold">{{ __('10 Pertanyaan Penilaian') }}</span>
            </div>
            <div class="text-[11px] skm-muted">{{ __('Klik angka 1–5 sesuai pengalaman Anda (1 = sangat buruk, 5 = sangat baik)') }}</div>
        </div>

        <!-- Dua kolom kiri–kanan pada layar lebar, kartu tinggi seragam -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @foreach($questions as $i => $q)
                <div class="skm-q rounded-xl p-4 min-h-[128px] flex flex-col justify-between">
                    <div class="font-semibold text-sm skm-title mb-3">{{ $q }}</div>
                    <div class="flex items-center gap-2 flex-wrap">
                        @for($v = 1; $v <= 5; $v++)
                            <label class="rating-label">
                                <input type="radio" name="answers[{{ $i }}]" value="{{ $v }}" required>
                                <span>{{ $v }}</span>
                            </label>
                        @endfor
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Komentar -->
        <div class="skm-q rounded-xl p-4 mt-6 mb-6">
            <label class="block text-sm font-semibold skm-title mb-2">{{ __('Komentar / Saran (opsional)') }}</label>
            <textarea name="comment" rows="3" placeholder="{{ __('Tulis saran atau masukan Anda...') }}" class="skm-textarea"></textarea>
        </div>

        <button class="bg-gold text-oliveDark font-bold text-sm px-7 py-3 rounded-full shadow hover:brightness-110 transition active:scale-[0.98]">{{ __('Kirim Survei') }}</button>
    </form>
</div>
@endsection
