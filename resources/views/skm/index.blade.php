@extends('layouts.dashboard')

@section('title', __('Survei Kepuasan Masyarakat — E-Zakat'))
@section('page-title', __('Survei Kepuasan Masyarakat'))
@section('page-sub', __('Bantu kami meningkatkan kualitas layanan'))

@section('head')
<style>
    /* ===== Kartu survei (skm-card-box) — persis pola kartu Usul Zakat =====
       Markup memakai `dark:` Tailwind (mengikuti OS), sedangkan toggle aplikasi
       menambah `dark` di <html> & `dark-mode` di <body>. Blok CSS di bawah
       memberi nilai yang sama persis agar dark mengikuti toggle, dan
       `html:not(.dark)` mencegah dark berbasis media bocor ke Light. */

    /* Radio rating — layout dasar (warna diatur class di bawah) */
    .rating-label input { display:none; }
    .rating-label span {
        display:inline-flex; width:34px; height:34px; align-items:center; justify-content:center;
        border-radius:999px; font-weight:700; font-size:13px;
        cursor:pointer; transition:all .15s ease;
    }

    /* Dark Mode (toggle: body.dark-mode) — sama dengan dark: di markup */
    body.dark-mode .skm-card-box { background-color:#14261C !important; border-color:rgba(255,255,255,.10) !important; }
    body.dark-mode .skm-card-box .skm-title { color:#ffffff !important; }
    body.dark-mode .skm-card-box .skm-muted { color:rgba(255,255,255,.75) !important; }
    body.dark-mode .skm-card-box .rating-label span { background-color:rgba(255,255,255,.10) !important; color:#ffffff !important; border-color:rgba(255,255,255,.15) !important; }

    /* Light Mode (toggle light / html tanpa dark) — putih bersih, cegah bocor OS gelap */
    html:not(.dark) .skm-card-box { background:#ffffff !important; border-color:rgba(194,178,128,.5) !important; }
    html:not(.dark) .skm-card-box .skm-title { color:#14261C !important; }
    html:not(.dark) .skm-card-box .skm-muted { color:#475569 !important; }
    html:not(.dark) .skm-card-box .rating-label span { background:#F4F1EA !important; color:#14261C !important; border-color:rgba(194,178,128,.7) !important; }

    /* Lingkaran aktif (kedua mode): hijau #2E6B47 + teks putih */
    .skm-card-box .rating-label input:checked + span {
        background:#2E6B47 !important; color:#ffffff !important; border-color:#2E6B47 !important;
        transform:scale(1.08); box-shadow:0 4px 14px -4px rgba(46,107,71,.5);
    }
    .rating-label:hover span { border-color:rgba(226,179,86,.6); }

    /* Textarea komentar — adaptif */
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
            {{ __('Anda hanya dapat mengisi survei 1 kali per triwulan.') }}
        </div>
    @endif

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-400/50 bg-emerald-500/10 text-emerald-200 px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('info'))
        <div class="mb-4 rounded-xl border border-amber-400/50 bg-amber-500/10 text-amber-200 px-4 py-3 text-sm">
            {{ session('info') }}
        </div>
    @endif

    {{-- Kartu info periode triwulan aktif --}}
    <div class="skm-card-box bg-white border border-[#C2B280]/50 rounded-2xl p-6 mb-6 flex flex-col sm:flex-row sm:items-center gap-4 dark:bg-[#14261C]/95 dark:border-white/10">
        <div class="w-11 h-11 rounded-full bg-gold/20 text-gold flex items-center justify-center shrink-0"><i class="fa-solid fa-calendar-week"></i></div>
        <div class="flex-1">
            <div class="text-sm font-semibold skm-title text-[#14261C] dark:text-white">
                {{ __('Periode Aktif') }}: {{ __('Triwulan') }} {{ $quarter }} ({{ $quarterLabel }} {{ $year }})
            </div>
            <div class="text-[11px] mt-1 skm-muted text-slate-600 dark:text-white/75">
                {{ __('Setiap user hanya dapat mengisi survei 1 kali per triwulan (Jan–Mar, Apr–Jun, Jul–Sep, Okt–Des).') }}
            </div>
        </div>
    </div>

    @if($alreadySubmitted)
        {{-- Kartu terkunci: sudah mengisi triwulan ini --}}
        <div class="skm-card-box bg-white border border-[#C2B280]/50 rounded-2xl p-10 text-center dark:bg-[#14261C]/95 dark:border-white/10">
            <div class="mx-auto w-16 h-16 rounded-full bg-emerald-500/15 text-emerald-600 flex items-center justify-center mb-4">
                <i class="fa-solid fa-circle-check text-3xl"></i>
            </div>
            <h2 class="text-lg font-extrabold skm-title text-[#14261C] dark:text-white mb-2">{{ __('Terima kasih!') }}</h2>
            <p class="text-sm skm-muted text-slate-600 dark:text-white/75 mb-4">
                {{ __('Anda sudah mengisi survei pada periode triwulan ini.') }}
            </p>
            <div class="inline-flex items-center gap-2 text-xs font-bold skm-title text-[#14261C] dark:text-white bg-gold/15 border border-[#C2B280]/50 rounded-full px-4 py-2">
                <i class="fa-solid fa-clock"></i>
                {{ __('Periode berikutnya dibuka pada') }} <b>{{ $nextOpen->locale('id')->translatedFormat('d F Y') }}</b>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('skm.store') }}">
            @csrf

            <!-- Bar informasi ringkas -->
            <div class="skm-card-box bg-white border border-[#C2B280]/50 rounded-2xl p-6 mb-6 flex flex-wrap items-center justify-between gap-3 dark:bg-[#14261C]/95 dark:border-white/10">
                <div class="flex items-center gap-2 text-sm skm-title text-[#14261C] dark:text-white">
                    <i class="fa-solid fa-list-check text-gold2"></i>
                    <span class="font-semibold">{{ __('10 Pertanyaan Penilaian') }}</span>
                </div>
                <div class="text-[11px] skm-muted text-slate-600 dark:text-white/75">{{ __('Klik angka 1–5 sesuai pengalaman Anda (1 = sangat buruk, 5 = sangat baik)') }}</div>
            </div>

            <!-- Dua kolom kiri–kanan pada layar lebar, kartu tinggi seragam -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                @foreach($questions as $i => $q)
                    <div class="skm-card-box bg-white border border-[#C2B280]/50 rounded-2xl p-6 min-h-[128px] flex flex-col justify-between dark:bg-[#14261C]/95 dark:border-white/10">
                        <div class="font-semibold text-sm skm-title text-[#14261C] dark:text-white mb-3">{{ $q }}</div>
                        <div class="flex items-center gap-2 flex-wrap">
                            @for($v = 1; $v <= 5; $v++)
                                <label class="rating-label">
                                    <input type="radio" name="answers[{{ $i }}]" value="{{ $v }}" required>
                                    <span class="bg-[#F4F1EA] text-[#14261C] border border-[#C2B280]/70 dark:bg-white/10 dark:text-white dark:border-white/15">{{ $v }}</span>
                                </label>
                            @endfor
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Komentar -->
            <div class="skm-card-box bg-white border border-[#C2B280]/50 rounded-2xl p-6 mt-6 mb-6 dark:bg-[#14261C]/95 dark:border-white/10">
                <label class="block text-sm font-semibold skm-title text-[#14261C] dark:text-white mb-2">{{ __('Komentar / Saran (opsional)') }}</label>
                <textarea name="comment" rows="3" placeholder="{{ __('Tulis saran atau masukan Anda...') }}" class="skm-textarea"></textarea>
            </div>

            <button class="bg-gold text-oliveDark font-bold text-sm px-7 py-3 rounded-full shadow hover:brightness-110 transition active:scale-[0.98]">{{ __('Kirim Survei') }}</button>
        </form>
    @endif
</div>
@endsection
