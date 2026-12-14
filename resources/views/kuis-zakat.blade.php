@extends('layouts.app')
@section('title','Kuis Zakat Interaktif — E-Zakat Banjarbaru')
@section('head')
<style>
    /* Kartu kuis tengah — tema hijau-emas-krem E-Zakat */
    .kuis-wrap { max-width: 40rem; }
    .kuis-card {
        background: linear-gradient(165deg, #ffffff 0%, #faf4e3 100%);
        border: 1px solid rgba(200,157,68,.35);
        box-shadow: 0 24px 60px -24px rgba(18,60,32,.28);
    }
    body.dark-mode .kuis-card {
        background: linear-gradient(165deg, #0d2417 0%, #0a1711 100%);
        border-color: rgba(245,222,179,.16);
    }
    .kuis-opt {
        transition: all .18s ease-out;
        border: 1px solid rgba(18,60,32,.14);
        background: #fffdf6;
    }
    .kuis-opt:hover { border-color: rgba(36,108,66,.45); transform: translateY(-1px); background:#f6f2e6; }
    body.dark-mode .kuis-opt { background: rgba(255,255,255,.05); border-color: rgba(245,222,179,.18); }
    body.dark-mode .kuis-opt:hover { background: rgba(255,255,255,.1); border-color: rgba(245,222,179,.4); }
    .kuis-opt.selected-correct { background:#064e3b !important; border-color:#34d399 !important; color:#ffffff !important; }
    .kuis-opt.selected-wrong { background:#881337 !important; border-color:#fb7185 !important; color:#ffffff !important; }
    .kuis-opt.reveal-correct { background:#064e3b !important; border-color:#34d399 !important; color:#ffffff !important; }
    .kuis-opt:disabled { cursor: not-allowed; }
    .kuis-fb { border-radius: 1rem; padding: 1rem; font-size: .875rem; animation: kuis-fade .25s ease-out; }
    .kuis-fb-correct { background: #022c22; border: 1px solid #34d399; color: #ecfdf5; }
    .kuis-fb-wrong { background: #4c0519; border: 1px solid #fb7185; color: #ffe4e6; }
    .kuis-feedback { animation: kuis-fade .25s ease-out; }
    @keyframes kuis-fade { from { opacity:0; transform: translateY(6px); } to { opacity:1; transform: translateY(0); } }
    .kuis-progress { transition: width .35s ease-out; }
    /* Kontras tegas light/dark: skor & badge (via CSS scoped body.dark-mode) */
    .kuis-akurasi { color: #b45309; }
    body.dark-mode .kuis-akurasi { color: #D4AF37; }
    /* Custom scrollbar gelap halus untuk ulasan jawaban */
    .kuis-review-scroll::-webkit-scrollbar { width: 6px; }
    .kuis-review-scroll::-webkit-scrollbar-track { background: transparent; }
    .kuis-review-scroll::-webkit-scrollbar-thumb { background: rgba(18,60,32,.25); border-radius: 999px; }
    body.dark-mode .kuis-review-scroll::-webkit-scrollbar-thumb { background: rgba(245,222,179,.25); }
    .kuis-review-scroll { scrollbar-width: thin; scrollbar-color: rgba(18,60,32,.25) transparent; }
    body.dark-mode .kuis-review-scroll { scrollbar-color: rgba(245,222,179,.25) transparent; }
    /* Tombol pilih level */
    .kuis-level-btn { background: rgba(255,255,255,.65); border: 1px solid rgba(18,60,32,.16); color: #133a24; transition: all .18s ease-out; }
    .kuis-level-btn:hover { background: #fff; border-color: rgba(36,108,66,.5); transform: translateY(-1px); }
    body.dark-mode .kuis-level-btn { background: rgba(255,255,255,.08); border-color: rgba(245,222,179,.22); color: #f5deb3; }
    body.dark-mode .kuis-level-btn:hover { background: rgba(255,255,255,.14); border-color: rgba(245,222,179,.45); }
    /* Selebrasi hasil akhir skor tinggi */
    .kuis-celebrate { animation: kuisPopGlow 1.1s ease-in-out infinite; }
    .kuis-congrats { animation: kuisCongrats 1.25s ease-in-out infinite; }
    @keyframes kuisPopGlow { 0%,100%{transform:scale(1);box-shadow:0 0 0 0 rgba(212,175,55,.5)} 50%{transform:scale(1.13);box-shadow:0 0 30px 8px rgba(212,175,55,.55)} }
    @keyframes kuisCongrats { 0%,100%{transform:scale(1)} 50%{transform:scale(1.07)} }
</style>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
@endsection

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 pt-8 sm:pt-12 pb-16 anim-smooth">
    <div class="text-center mb-6">
        <div class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.22em] text-gold bg-gold/10 border border-gold/30 px-4 py-1.5 rounded-full">
            <i class="fa-solid fa-medal"></i> {{ __('Kuis Zakat Interaktif') }}
        </div>
        <h1 class="font-black text-oliveDark text-2xl sm:text-3xl mt-3">{{ __('Seberapa Paham Kamu Soal Zakat?') }}</h1>
        <p class="text-sm text-olive/70 mt-1">{{ __('10 soal pilihan ganda. Pilih jawaban, langsung dapat umpan balik.') }}</p>
    </div>

    <div class="kuis-card rounded-3xl p-5 sm:p-7">

        {{-- TAMPILAN 1: LAYAR PEMILIHAN LEVEL --}}
        <div id="qStart" class="text-center p-6 sm:p-10 relative bg-emerald-500/5 border border-emerald-500/30 rounded-3xl shadow-2xl overflow-hidden">
            {{-- Aksen cahaya di pojok kartu --}}
            <div class="absolute -left-10 -top-10 w-32 h-32 rounded-full bg-amber-400/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -right-10 -bottom-10 w-32 h-32 rounded-full bg-emerald-400/10 blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                {{-- Badge piala/bintang emas bercahaya --}}
                <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-amber-400 to-yellow-600 text-emerald-950 flex items-center justify-center text-3xl ring-4 ring-amber-400/20 shadow-lg shadow-amber-500/30 mb-5"><i class="fa-solid fa-star"></i></div>

                <div class="text-sm text-olive/70">{{ __('Pilih tingkat kesulitan untuk memulai.') }}</div>

                {{-- 5 kartu level (klik langsung → briefing) --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-4 mt-7">
                    <button type="button" onclick="showBriefing(1)" class="kuis-level-btn rounded-2xl p-6 text-center cursor-pointer transition-all duration-200 ease-out hover:-translate-y-1 hover:border-amber-400">
                        <div class="w-11 h-11 mx-auto rounded-full bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-base mb-2"><i class="fa-solid fa-seedling"></i></div>
                        <div class="font-black text-sm">Level 1</div>
                        <div class="text-[10px] opacity-70 mt-0.5">{{ __('Mudah') }} · {{ __('10 Soal') }}</div>
                    </button>
                    <button type="button" onclick="showBriefing(2)" class="kuis-level-btn rounded-2xl p-6 text-center cursor-pointer transition-all duration-200 ease-out hover:-translate-y-1 hover:border-amber-400">
                        <div class="w-11 h-11 mx-auto rounded-full bg-amber-400/20 text-amber-700 dark:text-amber-400 flex items-center justify-center text-base mb-2"><i class="fa-solid fa-book-open"></i></div>
                        <div class="font-black text-sm">Level 2</div>
                        <div class="text-[10px] opacity-70 mt-0.5">{{ __('Sedang') }} · {{ __('10 Soal') }}</div>
                    </button>
                    <button type="button" onclick="showBriefing(3)" class="kuis-level-btn rounded-2xl p-6 text-center cursor-pointer transition-all duration-200 ease-out hover:-translate-y-1 hover:border-amber-400">
                        <div class="w-11 h-11 mx-auto rounded-full bg-rose-500/15 text-rose-600 dark:text-rose-400 flex items-center justify-center text-base mb-2"><i class="fa-solid fa-star"></i></div>
                        <div class="font-black text-sm">Level 3</div>
                        <div class="text-[10px] opacity-70 mt-0.5">{{ __('Sulit') }} · {{ __('10 Soal') }}</div>
                    </button>
                    <button type="button" onclick="showBriefing(4)" class="kuis-level-btn rounded-2xl p-6 text-center cursor-pointer transition-all duration-200 ease-out hover:-translate-y-1 hover:border-amber-400">
                        <div class="w-11 h-11 mx-auto rounded-full bg-sky-500/15 text-sky-700 dark:text-sky-400 flex items-center justify-center text-base mb-2"><i class="fa-solid fa-fire"></i></div>
                        <div class="font-black text-sm">Level 4</div>
                        <div class="text-[10px] opacity-70 mt-0.5">{{ __('Ahli') }} · {{ __('10 Soal') }}</div>
                    </button>
                    <button type="button" onclick="showBriefing(5)" class="kuis-level-btn rounded-2xl p-6 text-center cursor-pointer transition-all duration-200 ease-out hover:-translate-y-1 hover:border-amber-400">
                        <div class="w-11 h-11 mx-auto rounded-full bg-purple-500/15 text-purple-700 dark:text-purple-400 flex items-center justify-center text-base mb-2"><i class="fa-solid fa-crown"></i></div>
                        <div class="font-black text-sm">Level 5</div>
                        <div class="text-[10px] opacity-70 mt-0.5">{{ __('Master') }} · {{ __('10 Soal') }}</div>
                    </button>
                </div>

                {{-- Tombol Logout (kembali ke Beranda) --}}
                <div class="mt-6 flex justify-start">
                    <a href="{{ url('/beranda') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-red-600 hover:text-red-700 transition border border-red-200 hover:border-red-300 rounded-full px-4 py-2.5"><i class="fa-solid fa-arrow-left text-xs"></i> {{ __('Logout') }}</a>
                </div>
            </div>
        </div>

        {{-- TAMPILAN 2: LAYAR PERSIAPAN (BRIEFING) LEVEL TERPILIH --}}
        <div id="qBriefing" class="hidden text-center p-6 sm:p-10 relative bg-emerald-500/5 border border-emerald-500/30 rounded-3xl shadow-2xl overflow-hidden">
            <div class="absolute -left-10 -top-10 w-32 h-32 rounded-full bg-amber-400/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -right-10 -bottom-10 w-32 h-32 rounded-full bg-emerald-400/10 blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                {{-- Lencana level --}}
                <div id="briefingBadge" class="inline-flex items-center gap-2 bg-gold/15 border border-gold/40 font-extrabold text-[10px] tracking-[0.22em] px-4 py-1.5 rounded-full mb-5"></div>

                {{-- Judul sambutan --}}
                <div id="briefingTitle" class="font-black text-oliveDark text-xl"></div>

                {{-- 2 kotak info singkat --}}
                <div class="grid grid-cols-2 gap-4 mt-7 max-w-md mx-auto">
                    <div class="rounded-xl bg-white/5 border border-white/10 p-3">
                        <div class="font-black text-oliveDark text-base">{{ __('10 Soal') }}</div>
                        <div class="text-[10px] text-olive/60 mt-0.5">{{ __('Pilihan Ganda') }}</div>
                    </div>
                    <div id="briefingLevel" class="rounded-xl bg-white/5 border border-white/10 p-3">
                        <div id="briefingLevelName" class="font-black text-oliveDark text-sm"></div>
                        <div class="text-[10px] text-olive/60 mt-0.5">{{ __('Tingkat Kesulitan') }}</div>
                    </div>
                </div>

                {{-- Tombol aksi utama --}}
                <button id="briefingStartBtn" type="button" onclick="kuisStart(selectedLevel)" class="mt-8 inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-300 text-emerald-950 font-bold text-base px-8 py-3.5 rounded-xl shadow-lg shadow-amber-500/25 transition-all duration-200 ease-out hover:-translate-y-0.5 active:scale-95 btn-press"><i class="fa-solid fa-play"></i> {{ __('Mulai Kuis') }}</button>

                <div class="mt-4">
                    <button type="button" onclick="showLevelSelect()" class="inline-flex items-center gap-2 text-xs font-semibold text-olive/70 hover:text-olive transition border border-cream3 rounded-full px-4 py-2.5"><i class="fa-solid fa-arrow-left text-xs"></i> {{ __('Ganti Level') }}</button>
                </div>
            </div>
        </div>

        {{-- LAYAR KUIS --}}
        <div id="qGame" class="hidden">
            {{-- PROGRESS BAR --}}
            <div class="flex items-center gap-3 mb-4">
                <span id="qCounter" class="text-xs font-bold text-oliveDark bg-gold/15 border border-gold/30 px-3 py-1 rounded-full shrink-0">1/10</span>
                <div class="flex-1 h-2.5 bg-cream3/50 rounded-full overflow-hidden">
                    <div id="qProgress" class="kuis-progress h-full bg-gradient-to-r from-olive to-gold rounded-full" style="width:10%"></div>
                </div>
            </div>

            <div id="qText" class="font-bold text-oliveDark text-lg leading-snug mb-5"></div>
            <div id="qOptions" class="space-y-3"></div>

            <div id="qFeedback" class="kuis-feedback hidden mt-8 rounded-2xl p-4 text-sm"></div>

            <div class="flex items-center justify-between mt-6">
                <button type="button" onclick="keluarKuis()" class="inline-flex items-center gap-2 text-xs font-semibold text-red-600 hover:text-red-700 transition border border-red-200 hover:border-red-300 rounded-full px-4 py-2.5"><i class="fa-solid fa-arrow-left text-xs"></i> {{ __('Logout') }}</button>
                <button id="qNextBtn" onclick="kuisNext()" class="hidden inline-flex items-center gap-2 bg-olive text-white font-bold px-6 py-2.5 rounded-full hover:bg-olive2 transition shadow active:scale-95 btn-press">{{ __('Lanjut') }} <i class="fa-solid fa-arrow-right text-xs"></i></button>
            </div>
        </div>

        {{-- LAYAR SKOR AKHIR --}}
        <div id="qEnd" class="hidden text-center pt-2">
            <div class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-gold mb-4">{{ __('Hasil Akhir') }}</div>

            {{-- Badge piala/bintang emas bercahaya --}}
            <div id="qEndIcon" class="w-20 h-20 mx-auto rounded-full flex items-center justify-center text-4xl ring-4 ring-amber-400/30 bg-gradient-to-br from-amber-400 to-yellow-600 text-emerald-950 shadow-lg shadow-amber-500/30 mb-5"></div>

            {{-- Predikat — lencana pill emas (kontras light/dark, dikontrol JS) --}}
            <div class="inline-flex items-center gap-2 bg-gold/15 border border-gold/40 font-extrabold text-[10px] tracking-[0.2em] px-4 py-1.5 rounded-full mb-3" id="qPredikatWrap">{{ __('PREDIKAT') }}: <span id="qPredikat"></span></div>

            {{-- Badge ucapan khusus skor tinggi --}}
            <div id="qCongrats" class="hidden mt-3 inline-flex items-center gap-2 bg-gradient-to-r from-amber-400 to-yellow-500 text-emerald-950 font-extrabold text-xs sm:text-sm px-4 py-2 rounded-full shadow-lg shadow-amber-500/30 kuis-congrats">MasyaAllah, Luar Biasa! 🎉</div>

            {{-- Skor besar gradasi emas-putih (light: emas tua, dark: terang) --}}
            <div id="qScore" class="font-black text-6xl leading-none drop-shadow-lg"></div>
            <div id="qScoreSub" class="text-sm text-olive/60 mt-2"></div>

            {{-- 3 kotak statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-6">
                <div class="rounded-2xl bg-emerald-500/10 border border-emerald-400/30 p-3">
                    <div class="text-[9px] font-extrabold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">{{ __('Benar') }}</div>
                    <div id="qStatBenar" class="font-black text-2xl text-emerald-700 dark:text-emerald-400 mt-1"></div>
                </div>
                <div class="rounded-2xl bg-rose-500/10 border border-rose-400/30 p-3">
                    <div class="text-[9px] font-extrabold uppercase tracking-wider text-rose-600 dark:text-rose-400">{{ __('Salah') }}</div>
                    <div id="qStatSalah" class="font-black text-2xl text-rose-600 dark:text-rose-400 mt-1"></div>
                </div>
                <div class="rounded-2xl bg-gold/15 border border-gold/40 p-3">
                    <div class="text-[9px] font-extrabold uppercase tracking-wider text-amber-700 dark:text-gold kuis-akurasi">{{ __('Akurasi') }}</div>
                    <div id="qStatAkurasi" class="font-black text-2xl mt-1 kuis-akurasi"></div>
                </div>
            </div>

            {{-- Daftar ulasan jawaban --}}
            <div class="mt-6 text-left">
                <div class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-olive/60 mb-2">{{ __('Ulasan Jawaban') }}</div>
                <div id="qReview" class="space-y-2 max-h-72 overflow-y-auto kuis-review-scroll pr-1 pb-1"></div>
            </div>

            {{-- Tombol aksi --}}
            <div class="flex flex-wrap items-center justify-center gap-3 mt-8">
                <button onclick="kembaliKeMenu()" class="inline-flex items-center gap-2 bg-olive text-white font-bold px-7 py-3.5 rounded-full hover:bg-olive2 transition-all duration-200 ease-out shadow-md hover:-translate-y-0.5 active:scale-95 btn-press"><i class="fa-solid fa-rotate-right"></i> {{ __('Pilih Level') }}</button>
                <a href="{{ url('/beranda') }}" class="inline-flex items-center gap-2 bg-gold text-oliveDark font-bold px-7 py-3.5 rounded-full hover:brightness-110 transition-all duration-200 ease-out shadow-md hover:-translate-y-0.5 active:scale-95 btn-press"><i class="fa-solid fa-house"></i> {{ __('Beranda') }}</a>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
// ============ TERJEMAHAN UI (sinkron dengan bahasa aktif) ============
const I18N = {
    easy: @json(__('Mudah')),
    medium: @json(__('Sedang')),
    hard: @json(__('Sulit')),
    expert: @json(__('Ahli')),
    master: @json(__('Master')),
    questions: @json(__('10 Soal')),
    choice: @json(__('Pilihan Ganda')),
    difficulty: @json(__('Tingkat Kesulitan')),
    predicate: @json(__('PREDIKAT')),
    correct: @json(__('Benar')),
    wrong: @json(__('Salah')),
    accuracy: @json(__('Akurasi')),
    next: @json(__('Lanjut')),
    start: @json(__('Mulai Kuis')),
    changeLevel: @json(__('Ganti Level')),
    chooseLevel: @json(__('Pilih Level')),
    finalResult: @json(__('Hasil Akhir')),
    review: @json(__('Ulasan Jawaban')),
    logout: @json(__('Logout')),
    correctFeedback: @json(__('Tepat!')),
    wrongFeedback: @json(__('Belum tepat.')),
    of: @json(__('dari')),
    readyAt: @json(__('Siap Menguji Pemahamanmu di Level')),
    startLevel: @json(__('Mulai Kuis Level')),
    predExpert: @json(__('Ahli Zakat')),
    predGreat: @json(__('Pemahaman Sangat Baik')),
    predGood: @json(__('Pemahaman Baik')),
    predEnough: @json(__('Cukup — Terus Belajar')),
    predRead: @json(__('Perlu Baca Panduan Dulu')),
};

// ============ DATA SOAL (5 level × 10 soal, kunci & pembahasan lengkap) ============
const KUIS_SOAL = {
  1: [
    { t: "Zakat termasuk rukun Islam yang ke berapa?", o: ["Kedua","Ketiga","Keempat","Kelima"], k: "Ketiga", e: "Jawaban yang benar adalah Ketiga. Zakat menempati rukun Islam ke-3 setelah Syahadat dan Shalat. Ini menegaskan bahwa zakat bukan sekadar anjuran, melainkan pilar utama yang wajib ditunaikan bagi setiap muslim yang telah memenuhi syaratnya." },
    { t: "Membayar zakat fitrah paling lambat dilakukan sebelum...", o: ["Shalat Tarawih","Shalat Idul Fitri","Shalat Idul Adha","Buka Puasa"], k: "Shalat Idul Fitri", e: "Jawaban yang benar adalah Shalat Idul Fitri. Zakat fitrah wajib ditunaikan sebelum shalat Idul Fitri; jika ditunda hingga sesudah shalat, maka dihukumi sebagai sedekah biasa, bukan zakat fitrah yang sempurna." },
    { t: "Arti kata 'Zakat' secara bahasa adalah...", o: ["Suci, bersih, dan berkah","Kaya raya","Berpuasa","Menahan diri"], k: "Suci, bersih, dan berkah", e: "Jawaban yang benar adalah Suci, bersih, dan berkah. Secara bahasa, zakat berasal dari kata 'zakaa' yang berarti suci, tumbuh, dan berkah. Dengan berzakat, harta dan jiwa seseorang mensucikan diri sekaligus menumbuhkan berkah." },
    { t: "Petugas resmi yang mengurus pengumpulan dan pembagian zakat (seperti BAZNAS) disebut...", o: ["Muzakki","Amil","Muallaf","Gharimin"], k: "Amil", e: "Jawaban yang benar adalah Amil. Amil adalah panitia atau lembaga resmi yang bertugas mengumpulkan dan menyalurkan zakat, seperti BAZNAS. Mereka termasuk salah satu dari delapan golongan penerima zakat (asnaf)." },
    { t: "Bayi yang lahir pada malam takbiran sebelum Idul Fitri, apakah wajib dibayarkan zakat fitrahnya?", o: ["Wajib","Tidak wajib","Makruh","Sunnah saja"], k: "Wajib", e: "Jawaban yang benar adalah Wajib. Bayi yang lahir sebelum terbenam matahari di hari terakhir Ramadhan (malam takbiran) sudah dianggap hidup pada momen wajibnya zakat fitrah, sehingga wajib dizakati oleh walinya." },
    { t: "Zakat dari hasil panen padi atau buah-buahan disebut zakat...", o: ["Zakat Fitrah","Zakat Pertanian","Zakat Profesi","Zakat Emas"], k: "Zakat Pertanian", e: "Jawaban yang benar adalah Zakat Pertanian. Zakat pertanian dikeluarkan dari hasil panen (padi, buah-buahan, dan sejenisnya) begitu panen mencapai nisab, tanpa menunggu haul satu tahun. Kadarnya 5% jika memakai irigasi berbayar dan 10% jika tadah hujan." },
    { t: "Zakat dari harta simpanan atau kekayaan yang sudah mencapai batas tertentu disebut...", o: ["Zakat Fitrah","Zakat Maal","Fidyah","Sedekah"], k: "Zakat Maal", e: "Jawaban yang benar adalah Zakat Maal. Zakat maal adalah zakat atas harta kekayaan (emas, perak, tabungan, dan harta produktif) yang telah mencapai nisab dan haul satu tahun. Kadarnya umumnya 2,5%." },
    { t: "Jika tidak mampu berpuasa Ramadhan karena tua renta atau sakit menahun, wajib menggantinya dengan membayar...", o: ["Zakat Profesi","Fidyah","Qurban","Wakaf"], k: "Fidyah", e: "Jawaban yang benar adalah Fidyah. Orang yang tidak mampu berpuasa karena tua renta atau sakit menahun wajib membayar fidyah, yaitu memberi makan satu orang miskin untuk setiap hari puasa yang ditinggalkan (±0,75 kg makanan pokok)." },
    { t: "Zakat Fitrah mulai diwajibkan kepada umat Islam pada bulan...", o: ["Syawal","Muharram","Ramadhan","Dzulhijjah"], k: "Ramadhan", e: "Jawaban yang benar adalah Ramadhan. Zakat fitrah disyariatkan pada tahun ke-2 Hijriah, bertepatan dengan diwajibkannya puasa Ramadhan. Hikmahnya adalah menyucikan jiwa dan membantu fakir miskin menyambut Idul Fitri." },
    { t: "Berapa jumlah total golongan orang yang berhak menerima zakat (Asnaf) menurut Al-Qur'an?", o: ["5 golongan","6 golongan","8 golongan","10 golongan"], k: "8 golongan", e: "Jawaban yang benar adalah 8 golongan. Al-Qur'an Surat At-Taubah ayat 60 menyebutkan delapan asnaf: fakir, miskin, amil, muallaf, budak (riqab), gharimin, fisabilillah, dan ibnu sabil." }
  ],
  2: [
    { t: "Besaran zakat fitrah yang umum dibayarkan per jiwa adalah...", o: ["1,5 kg","2,5 kg","3,5 kg","4 kg"], k: "2,5 kg", e: "Jawaban yang benar adalah 2,5 kg. Zakat fitrah dibayarkan setara 1 sha' (±2,5 kg atau 3,5 liter) makanan pokok per jiwa. Ukuran ini berdasarkan hadits Nabi SAW dan umum dipakai di Indonesia, termasuk BAZNAS." },
    { t: "Seseorang yang wajib membayar zakat disebut...", o: ["Amil","Muzakki","Mustahik","Muallaf"], k: "Muzakki", e: "Jawaban yang benar adalah Muzakki. Muzakki adalah orang muslim yang memenuhi syarat harta (nisab dan haul), sehingga wajib mengeluarkan zakat. Sedangkan mustahik adalah yang menerima, dan amil adalah pengelolanya." },
    { t: "Orang yang berhak menerima zakat disebut...", o: ["Muzakki","Mustahik","Amil","Sa'i"], k: "Mustahik", e: "Jawaban yang benar adalah Mustahik. Mustahik adalah golongan yang berhak menerima zakat sesuai delapan asnaf dalam Al-Qur'an. Mereka adalah sasaran penyaluran zakat, bukan pihak yang menunaikannya." },
    { t: "Nisab zakat emas adalah...", o: ["65 gram","85 gram","100 gram","200 gram"], k: "85 gram", e: "Jawaban yang benar adalah 85 gram. Nisab zakat emas adalah 85 gram (setara 20 dinar). Bila emas mencapai 85 gram dan tersimpan selama satu tahun (haul), maka wajib dikeluarkan zakat 2,5% darinya." },
    { t: "Zakat pertanian dikeluarkan saat panen mencapai...", o: ["500 kg","653 kg","850 kg","1 ton"], k: "653 kg", e: "Jawaban yang benar adalah 653 kg. Nisab hasil pertanian adalah 5 wasaq (±653 kg beras). Zakat pertanian dikeluarkan saat panen, tanpa menunggu haul, dengan kadar 5% (irigasi berbayar) atau 10% (tadah hujan)." },
    { t: "Zakat maal diwajibkan setelah harta tersimpan selama...", o: ["1 bulan","6 bulan","1 tahun (haul)","2 tahun"], k: "1 tahun (haul)", e: "Jawaban yang benar adalah 1 tahun (haul). Salah satu syarat wajib zakat maal adalah haul, yaitu harta telah tersimpan selama satu tahun Hijriah (±354 hari) dalam jumlah yang mencapai nisab." },
    { t: "Orang yang berhak menerima zakat untuk melunasi utang disebut...", o: ["Fakir","Miskin","Gharimin","Ibnu Sabil"], k: "Gharimin", e: "Jawaban yang benar adalah Gharimin. Gharimin adalah orang yang berutang untuk kebutuhan yang dibenarkan syariat dan tidak mampu melunasinya. Mereka termasuk salah satu dari delapan asnaf penerima zakat." },
    { t: "Fidyah dibayarkan dengan memberi makan orang miskin sebanyak...", o: ["1/2 mud","1 mud makanan pokok","2 mud","1 kg"], k: "1 mud makanan pokok", e: "Jawaban yang benar adalah 1 mud makanan pokok. Fidyah untuk satu hari puasa yang ditinggalkan adalah memberi makan satu orang miskin sebanyak 1 mud (±0,75 kg) makanan pokok, sesuai ketentuan ulama." },
    { t: "Zakat profesi (penghasilan) dikeluarkan sebesar...", o: ["1%","2,5%","5%","10%"], k: "2,5%", e: "Jawaban yang benar adalah 2,5%. Zakat penghasilan (profesi) umumnya dikeluarkan 2,5% dari penghasilan bruto yang telah mencapai nisab (setara 85 gram emas). Ini mengikuti qiyas zakat maal." },
    { t: "Hukum menunaikan zakat bagi yang telah memenuhi syarat adalah...", o: ["Sunnah","Wajib","Makruh","Mubah"], k: "Wajib", e: "Jawaban yang benar adalah Wajib. Zakat hukumnya wajib bagi muslim yang telah memenuhi syarat (nisab dan haul). Meninggalkannya termasuk dosa besar, karena zakat adalah rukun Islam." }
  ],
  3: [
    { t: "Zakat hasil pertanian yang diairi air hujan (tadah hujan) kadar zakatnya adalah...", o: ["5%","10%","2,5%","20%"], k: "10%", e: "Jawaban yang benar adalah 10%. Jika tanaman diairi dengan air hujan secara alami (tadah hujan), zakatnya 10%. Ini sesuai hadits Nabi, karena tidak ada biaya irigasi, sehingga kadar zakatnya lebih besar." },
    { t: "Zakat hasil pertanian yang menggunakan irigasi berbayar kadar zakatnya adalah...", o: ["10%","5%","2,5%","15%"], k: "5%", e: "Jawaban yang benar adalah 5%. Jika pertanian menggunakan irigasi yang memerlukan biaya, kadar zakatnya 5% karena ada pengurangan biaya pengairan. Ini sejalan dengan kaidah syariat tentang zakat pertanian." },
    { t: "Zakat atas barang temuan (rikaz) kadar zakatnya adalah...", o: ["2,5%","10%","20%","5%"], k: "20%", e: "Jawaban yang benar adalah 20%. Rikaz (harta terpendam/barang temuan) dikenakan zakat 20% (seperlima) dan tidak menunggu haul, karena ia diperoleh tanpa usaha yang bersifat tambahan." },
    { t: "Masa haul untuk zakat harta dihitung berdasarkan...", o: ["1 tahun Masehi","1 tahun Hijriah","12 bulan Masehi","2 tahun"], k: "1 tahun Hijriah", e: "Jawaban yang benar adalah 1 tahun Hijriah. Masa haul zakat harta dihitung berdasarkan kalender Hijriah (±354 hari), bukan Masehi. Ini sesuai ketentuan syariat yang menggunakan perhitungan tahun Hijriah." },
    { t: "Seseorang memiliki emas 90 gram selama 1 tahun. Zakat maal yang wajib ia keluarkan adalah...", o: ["2 gram","2,25 gram","3 gram","4,5 gram"], k: "2,25 gram", e: "Jawaban yang benar adalah 2,25 gram. Karena 90 gram melebihi nisab (85 gram) dan telah haul, zakat yang wajib adalah 2,5% × 90 gram = 2,25 gram emas. Ini menunjukkan penerapan kadar zakat maal." },
    { t: "Golongan 'Ibnu Sabil' yang berhak menerima zakat adalah...", o: ["Orang yang berutang","Musafir yang kehabisan bekal","Panitia zakat","Orang kaya yang terlilit utang"], k: "Musafir yang kehabisan bekal", e: "Jawaban yang benar adalah Musafir yang kehabisan bekal. Ibnu sabil adalah musafir yang terputus perjalanan atau bekalnya di perjalanan, bukan orang yang berutang. Mereka berhak menerima zakat sebagai salah satu asnaf." },
    { t: "Waktu paling utama (afdhal) membayar zakat fitrah adalah...", o: ["Setelah shalat Idul Fitri","Sebelum shalat Idul Fitri","Awal Ramadhan","Bebas kapan saja"], k: "Sebelum shalat Idul Fitri", e: "Jawaban yang benar adalah Sebelum shalat Idul Fitri. Waktu paling utama membayar zakat fitrah adalah di pagi hari sebelum shalat Idul Fitri. Jika dibayar setelah shalat, ia hanya terhitung sedekah biasa, bukan zakat fitrah." },
    { t: "Berbeda dengan zakat maal, zakat fitrah diwajibkan terkait dengan...", o: ["Mencapai haul","Kedatangan Idul Fitri/Ramadhan","Memiliki emas","Penghasilan tetap"], k: "Kedatangan Idul Fitri/Ramadhan", e: "Jawaban yang benar adalah Kedatangan Idul Fitri/Ramadhan. Zakat fitrah diwajibkan terkait dengan berakhirnya Ramadhan menjelang Idul Fitri, bukan berdasarkan nisab dan haul seperti zakat maal. Ini yang membedakan keduanya." },
    { t: "Salah satu golongan asnaf penerima zakat selain fakir dan miskin adalah...", o: ["Fisabilillah","Muzakki","Amil dari keluarga sendiri","Tetangga kaya"], k: "Fisabilillah", e: "Jawaban yang benar adalah Fisabilillah. Fisabilillah adalah orang yang berjuang di jalan Allah dan termasuk delapan asnaf penerima zakat. Muzakki tidak berhak menerima, dan amil harus dari orang yang sah mengelolanya." },
    { t: "Zakat atas harta perniagaan/dagang dikeluarkan sebesar...", o: ["2,5%","5%","10%","20%"], k: "2,5%", e: "Jawaban yang benar adalah 2,5%. Zakat perniagaan dikeluarkan 2,5% dari nilai barang dagangan (aset usaha) setelah mencapai nisab dan haul satu tahun. Ini mengikuti ketentuan zakat maal pada umumnya." }
  ],
  4: [
    { t: "Nisab zakat perak adalah...", o: ["543 gram","595 gram","634 gram","700 gram"], k: "595 gram", e: "Jawaban yang benar adalah 595 gram. Nisab zakat perak adalah 595 gram (setara 200 dirham). Jika perak mencapai nisab dan haul satu tahun, wajib dikeluarkan zakat sebesar 2,5%." },
    { t: "Utang yang dipotong dari harta sebelum menghitung zakat maal adalah...", o: ["Semua utang apa pun","Hanya utang yang sudah jatuh tempo & harus dibayar","Tidak ada utang yang memotong","Utang untuk konsumsi semata"], k: "Hanya utang yang sudah jatuh tempo & harus dibayar", e: "Jawaban yang benar adalah Hanya utang yang sudah jatuh tempo dan harus dibayar. Utang yang belum jatuh tempo tidak mengurangi harta saat perhitungan zakat, karena masih menjadi hak pemanfaatan muzakki." },
    { t: "Zakat TIDAK boleh disalurkan kepada...", o: ["Anak yatim fakir","Fakir miskin","Orang yang wajib kita nafkahi (anak, istri, orang tua)","Muallaf"], k: "Orang yang wajib kita nafkahi (anak, istri, orang tua)", e: "Jawaban yang benar adalah Orang yang wajib kita nafkahi. Zakat tidak boleh diberikan kepada orang yang sudah menjadi tanggungan nafkah kita (anak, istri, orang tua), karena menyalurkan kepada mereka hanya mengembalikan nafkah yang memang sudah menjadi kewajiban kita." },
    { t: "Golongan 'muallaf' yang berhak menerima zakat adalah...", o: ["Orang yang sangat kaya","Orang yang baru masuk Islam atau dilunakkan hatinya","Panitia masjid","Muzakki"], k: "Orang yang baru masuk Islam atau dilunakkan hatinya", e: "Jawaban yang benar adalah Orang yang baru masuk Islam atau dilunakkan hatinya. Muallaf termasuk asnaf penerima zakat, yaitu orang yang diharapkan makin mantap keislamannya atau dilembutkan hatinya." },
    { t: "Zakat fitrah diwajibkan atas...", o: ["Setiap muslim yang mampu, untuk dirinya dan orang yang ia tanggung nafkahnya","Hanya kepala keluarga laki-laki","Hanya yang sudah baligh","Hanya pemilik harta"], k: "Setiap muslim yang mampu, untuk dirinya dan orang yang ia tanggung nafkahnya", e: "Jawaban yang benar adalah Setiap muslim yang mampu, untuk dirinya dan orang yang ia tanggung nafkahnya. Termasuk bayi, anak-anak, dan istri yang menjadi tanggungan — walinya membayarkan zakat fitrah untuk mereka." },
    { t: "Kadar zakat harta perniagaan/perdagangan adalah...", o: ["2,5%","5%","10%","20%"], k: "2,5%", e: "Jawaban yang benar adalah 2,5%. Zakat perniagaan dikenakan 2,5% dari nilai barang dagangan setelah mencapai nisab dan haul, mengikuti ketentuan zakat maal." },
    { t: "Orang yang berutang untuk maksiat (mis. judi) termasuk gharimin?..", o: ["Ya, tetap berhak","Tidak, karena utang untuk hal haram","Hanya jika ia telah bertobat","Selalu berhak tanpa syarat"], k: "Tidak, karena utang untuk hal haram", e: "Jawaban yang benar adalah Tidak, karena utang untuk hal haram. Gharimin yang berhak menerima zakat adalah yang berutang untuk kebutuhan yang dibolehkan syariat dan tidak mampu melunasinya, bukan utang untuk maksiat." },
    { t: "Berbeda dengan zakat maal, zakat atas barang temuan (rikaz) sifatnya...", o: ["Wajib menunggu haul","Tidak menunggu haul dan tidak mensyaratkan nisab","Harus mencapai nisab lebih dulu","Cukup dibayar sekali seumur hidup"], k: "Tidak menunggu haul dan tidak mensyaratkan nisab", e: "Jawaban yang benar adalah Tidak menunggu haul dan tidak mensyaratkan nisab. Rikaz dizakati sebesar 20% segera setelah ditemukan, karena diperoleh tanpa usaha tambahan dan dianggap langsung memenuhi syarat." },
    { t: "Tanaman yang sebagian diairi air hujan dan sebagian irigasi berbayar, zakatnya dihitung...", o: ["Tetap 10%","Tetap 5%","Sesuai bagian masing-masing metode pengairan","Tidak wajib zakat"], k: "Sesuai bagian masing-masing metode pengairan", e: "Jawaban yang benar adalah Sesuai bagian masing-masing metode pengairan. Bagian yang diairi air hujan dizakati 10%, sedangkan bagian yang memakai irigasi berbayar dizakati 5%, sesuai proporsi pengairannya." },
    { t: "Membayar zakat fitrah lebih awal (diajukan) sejak awal Ramadhan hukumnya...", o: ["Boleh diajukan","Tidak sah sama sekali","Makruh","Wajib tepat di hari raya"], k: "Boleh diajukan", e: "Jawaban yang benar adalah Boleh diajukan. Mayoritas ulama memperbolehkan menunaikan zakat fitrah sejak awal Ramadhan, karena kewajibannya terkait dengan bulan Ramadhan; yang terbaik adalah dekat dengan shalat Idul Fitri." }
  ],
  5: [
    { t: "Jika harta mencapai nisab pada akhir haul meski sempat turun di tengah tahun, maka...", o: ["Tidak wajib zakat","Wajib zakat karena dihitung berdasarkan kondisi akhir haul","Wajib separuh","Sunnah saja"], k: "Wajib zakat karena dihitung berdasarkan kondisi akhir haul", e: "Jawaban yang benar adalah Wajib zakat karena dihitung berdasarkan kondisi akhir haul. Yang menjadi acuan adalah kondisi harta pada akhir masa haul; bila saat itu mencapai nisab, zakat tetap wajib." },
    { t: "Pemberian zakat kepada muallaf bertujuan...", o: ["Menambah kekayaan mereka","Melunakkan hati agar makin mantap dalam Islam","Membayar utang mereka","Menggaji panitia"], k: "Melunakkan hati agar makin mantap dalam Islam", e: "Jawaban yang benar adalah Melunakkan hati agar makin mantap dalam Islam. Muallaf dibantu agar hatinya semakin mantap dan nyaman dalam Islam, sehingga termasuk salah satu sasaran penyaluran zakat." },
    { t: "Zakat atas harta warisan yang belum dibagi kepada ahli waris...", o: ["Wajib segera dizakati","Belum wajib sampai diterima penerimanya dan mencapai nisab + haul","Tidak pernah wajib","Wajib separuh dulu"], k: "Belum wajib sampai diterima penerimanya dan mencapai nisab + haul", e: "Jawaban yang benar adalah Belum wajib sampai diterima penerimanya dan mencapai nisab + haul. Harta warisan yang belum dibagi belum menjadi milik penuh seseorang, sehingga kewajiban zakat baru berlaku setelah diterima dan memenuhi ketentuan nisab serta haul." },
    { t: "Menunaikan zakat fitrah dalam bentuk uang menurut banyak organisasi (mis. BAZNAS)...", o: ["Tidak diperbolehkan sama sekali","Diperbolehkan sepanjang senilai makanan pokok","Harus selalu berupa beras","Wajib dalam bentuk emas"], k: "Diperbolehkan sepanjang senilai makanan pokok", e: "Jawaban yang benar adalah Diperbolehkan sepanjang senilai makanan pokok. Banyak lembaga seperti BAZNAS memperbolehkan zakat fitrah dalam bentuk uang yang nilainya setara makanan pokok (mis. 2,5 kg beras) demi kemaslahatan mustahik." },
    { t: "Niat zakat yang benar dilakukan...", o: ["Setelah harta diserahkan","Saat mengeluarkan/menyerahkan zakat","Sebelum memiliki harta","Tidak perlu niat sama sekali"], k: "Saat mengeluarkan/menyerahkan zakat", e: "Jawaban yang benar adalah Saat mengeluarkan/menyerahkan zakat. Niat merupakan rukun zakat dan harus menyertai proses pengeluaran, dengan menetapkan jenis serta wajibnya zakat tersebut." },
    { t: "Prioritas penyaluran zakat sebaiknya didahulukan kepada...", o: ["Fakir miskin terdekat yang sangat membutuhkan","Pejabat daerah","Disimpan untuk masa depan","Dibagi rata tanpa pertimbangan"], k: "Fakir miskin terdekat yang sangat membutuhkan", e: "Jawaban yang benar adalah Fakir miskin terdekat yang sangat membutuhkan. Syariat menganjurkan mendahulukan kerabat atau mustahik terdekat yang paling membutuhkan, agar manfaat zakat lebih cepat terasa." },
    { t: "Objek zakat maal antara lain...", o: ["Emas, perak, tabungan, dan hasil perdagangan","Kebutuhan pokok sehari-hari","Utang jatuh tempo","Harta warisan yang belum dibagi"], k: "Emas, perak, tabungan, dan hasil perdagangan", e: "Jawaban yang benar adalah Emas, perak, tabungan, dan hasil perdagangan. Kebutuhan pokok serta harta yang belum menjadi milik penuh bukan objek zakat maal." },
    { t: "Jika seorang muzakki wafat sebelum menunaikan zakat yang sudah wajib, maka...", o: ["Tanggung jawabnya gugur","Wajib dikeluarkan dari hartanya sebelum dibagi warisan","Tidak ada kewajiban sama sekali","Cukup dibayar oleh ahli waris secara sukarela"], k: "Wajib dikeluarkan dari hartanya sebelum dibagi warisan", e: "Jawaban yang benar adalah Wajib dikeluarkan dari hartanya sebelum dibagi warisan. Zakat yang sudah menjadi kewajiban merupakan hutang kepada Allah yang harus ditunaikan dari harta peninggalan sebelum warisan dibagikan." },
    { t: "Untuk 40 ekor kambing yang telah mencapai nisab selama satu tahun, zakatnya adalah...", o: ["1 ekor kambing umur 1 tahun","2 ekor kambing","1/10 dari nilainya","Uang tunai sebesar 10%"], k: "1 ekor kambing umur 1 tahun", e: "Jawaban yang benar adalah 1 ekor kambing umur 1 tahun. Pada nisab 40–120 ekor kambing, zakatnya satu ekor kambing berumur minimal satu tahun, sebagaimana ketentuan zakat hewan ternak." },
    { t: "Fidyah untuk satu hari puasa yang ditinggalkan dibayarkan kepada...", o: ["Hanya anggota keluarga sendiri","Satu orang miskin untuk setiap hari puasa","Hanya amil","Orang yang berkecukupan"], k: "Satu orang miskin untuk setiap hari puasa", e: "Jawaban yang benar adalah Satu orang miskin untuk setiap hari puasa. Fidyah berupa memberi makan satu orang miskin (±0,75 kg makanan pokok) untuk setiap hari puasa yang tidak mampu dijalankan." }
  ]
};

// ============ STATE ============
let soalAktif = [];
let idx = 0;
let skor = 0;
let sudahJawab = false;
let review = [];

function acak(arr) {
    const a = arr.slice();
    for (let i = a.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [a[i], a[j]] = [a[j], a[i]];
    }
    return a;
}

function $id(id) { return document.getElementById(id); }

// ============ MULAI ============
let selectedLevel = 1;

const LEVEL_META = {
    1: { label: I18N.easy, badge: 'LEVEL 1 • ' + I18N.easy.toUpperCase() },
    2: { label: I18N.medium, badge: 'LEVEL 2 • ' + I18N.medium.toUpperCase() },
    3: { label: I18N.hard, badge: 'LEVEL 3 • ' + I18N.hard.toUpperCase() },
    4: { label: I18N.expert, badge: 'LEVEL 4 • ' + I18N.expert.toUpperCase() },
    5: { label: I18N.master, badge: 'LEVEL 5 • ' + I18N.master.toUpperCase() },
};

// Tampilan 1 → Tampilan 2: pilih level, tampilkan briefing
function showBriefing(level) {
    selectedLevel = level;
    const meta = LEVEL_META[level] || LEVEL_META[1];
    $id('qStart').classList.add('hidden');
    $id('qBriefing').classList.remove('hidden');
    $id('briefingBadge').textContent = meta.badge;
    $id('briefingTitle').textContent = I18N.readyAt + ' ' + level + '?';
    $id('briefingLevelName').textContent = meta.label;
    $id('briefingStartBtn').innerHTML = '<i class="fa-solid fa-play"></i> ' + I18N.startLevel + ' ' + level + ' →';
}

// Tampilan 2 → Tampilan 1: kembali ke pilih level
function showLevelSelect() {
    $id('qBriefing').classList.add('hidden');
    $id('qStart').classList.remove('hidden');
}

// Tombol keluar saat mengerjakan soal: reset progres → kembali ke briefing level
function keluarKuis() {
    idx = 0; skor = 0; review = []; sudahJawab = false;
    $id('qGame').classList.add('hidden');
    $id('qBriefing').classList.remove('hidden');
}

function kuisStart(level) {
    const bank = KUIS_SOAL[level] || KUIS_SOAL[1];
    soalAktif = acak(bank).map(q => ({ ...q, o: acak(q.o) }));
    idx = 0; skor = 0; review = [];
    $id('qStart').classList.add('hidden');
    $id('qBriefing').classList.add('hidden');
    $id('qEnd').classList.add('hidden');
    $id('qGame').classList.remove('hidden');
    $id('qCounter').textContent = '1/' + soalAktif.length;
    $id('qProgress').style.width = (100 / soalAktif.length) + '%';
    renderSoal();
}

function renderSoal() {
    const q = soalAktif[idx];
    sudahJawab = false;
    $id('qCounter').textContent = (idx + 1) + '/' + soalAktif.length;
    $id('qProgress').style.width = (((idx + 1) / soalAktif.length) * 100) + '%';
    $id('qText').textContent = q.t;
    $id('qFeedback').classList.add('hidden');
    $id('qNextBtn').classList.add('hidden');
    $id('qOptions').innerHTML = '';
    q.o.forEach((opt, i) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'kuis-opt w-full text-left px-4 py-3.5 rounded-2xl font-semibold text-sm text-oliveDark';
        btn.textContent = String.fromCharCode(65 + i) + '. ' + opt;
        btn.onclick = () => pilihJawaban(q, opt, btn);
        $id('qOptions').appendChild(btn);
    });
}

function pilihJawaban(q, pilihanTeks, btn) {
    if (sudahJawab) return;
    sudahJawab = true;
    const benar = pilihanTeks === q.k;
    if (benar) skor++;

    const tombol = Array.from($id('qOptions').children);
    const idxBenar = q.o.indexOf(q.k);
    // tandai pilihan benar (berdasar teks, bukan indeks)
    if (idxBenar >= 0) tombol[idxBenar].classList.add('reveal-correct');
    // tandai pilihan salah (jika keliru)
    if (!benar) btn.classList.add('selected-wrong');

    $id('qFeedback').classList.remove('hidden');
    $id('qFeedback').className = 'kuis-fb mt-8 rounded-2xl p-4 text-sm ' + (benar ? 'kuis-fb-correct' : 'kuis-fb-wrong');
    $id('qFeedback').innerHTML =
        '<div class="flex items-start gap-2.5">' +
        '<i class="fa-solid ' + (benar ? 'fa-circle-check' : 'fa-circle-xmark') + ' mt-0.5"></i>' +
        '<div><div class="font-bold">' + (benar ? I18N.correctFeedback : I18N.wrongFeedback) + '</div>' +
        '<div class="mt-0.5 opacity-90">' + q.e + '</div></div></div>';

    tombol.forEach(b => b.disabled = true);
    review.push({ t: q.t, benar: benar, e: q.e });

    if (idx < soalAktif.length - 1) {
        const lanjut = $id('qNextBtn');
        lanjut.classList.remove('hidden');
        lanjut.innerHTML = I18N.next + ' <i class="fa-solid fa-arrow-right text-xs"></i>';
    } else {
        const lanjut = $id('qNextBtn');
        lanjut.classList.remove('hidden');
        lanjut.innerHTML = '<i class="fa-solid fa-flag-checkered mr-1"></i> Lihat Hasil';
    }
}

function kuisNext() {
    if (idx < soalAktif.length - 1) {
        idx++;
        renderSoal();
    } else {
        tampilkanHasil();
    }
}

// ============ HASIL AKHIR ============
function predikat(n, total) {
    const pct = (n / total) * 100;
    if (pct === 100) return { label: I18N.predExpert, icon: 'fa-star' };
    if (pct >= 80) return { label: I18N.predGreat, icon: 'fa-medal' };
    if (pct >= 60) return { label: I18N.predGood, icon: 'fa-trophy' };
    if (pct >= 40) return { label: I18N.predEnough, icon: 'fa-book-open' };
    return { label: I18N.predRead, icon: 'fa-seedling' };
}

function tampilkanHasil() {
    $id('qGame').classList.add('hidden');
    $id('qEnd').classList.remove('hidden');
    const total = soalAktif.length;
    const salah = total - skor;
    const pct = Math.round((skor / total) * 100);
    const p = predikat(skor, total);
    const isDark = document.body.classList.contains('dark-mode');
    const scoreEl = $id('qScore');
    scoreEl.style.setProperty('color', isDark ? '#fcd34d' : '#b45309', 'important'); // dark: kuning terang, light: emas tua tegas
    scoreEl.style.setProperty('text-shadow', isDark ? '0 2px 12px rgba(0,0,0,.4)' : 'none', 'important');
    const predWrap = $id('qPredikatWrap');
    predWrap.style.setProperty('color', isDark ? '#D4AF37' : '#92400e', 'important'); // dark: emas, light: emas tua
    $id('qPredikat').style.setProperty('color', isDark ? '#F2C94C' : '#b45309', 'important');
    // Badge piala/bintang emas bercahaya — class tetap (diatur markup), hanya isi ikon
    $id('qEndIcon').innerHTML = '<i class="fa-solid ' + p.icon + '"></i>';
    $id('qPredikat').textContent = p.label;
    $id('qScore').textContent = skor + ' / ' + total;
    $id('qScoreSub').textContent = I18N.correct + ' ' + skor + ' ' + I18N.of + ' ' + total + ' ' + I18N.questions.toLowerCase();
    $id('qStatBenar').textContent = skor;
    $id('qStatSalah').textContent = salah;
    $id('qStatAkurasi').textContent = pct + '%';
    $id('qReview').innerHTML = review.map(r =>
        '<div class="flex items-start gap-3 rounded-xl bg-cream2/60 border border-cream3 p-3.5 dark:bg-white/5 dark:border-white/10">' +
        '<div class="w-8 h-8 shrink-0 rounded-lg flex items-center justify-center text-sm ' + (r.benar ? 'bg-emerald-500/20 text-emerald-700 dark:text-emerald-400' : 'bg-rose-500/20 text-rose-600 dark:text-rose-400') + '"><i class="fa-solid ' + (r.benar ? 'fa-circle-check' : 'fa-circle-xmark') + '"></i></div>' +
        '<div class="min-w-0"><div class="font-bold text-oliveDark leading-snug text-[13px]">' + r.t + '</div>' +
        '<div class="text-[11px] opacity-75 mt-1">' + r.e + '</div></div></div>'
    ).join('');

    // Selebrasi — badge/glow khusus skor tinggi; confetti setiap kali hasil muncul
    const congrats = $id('qCongrats');
    const endIcon = $id('qEndIcon');
    if (pct >= 80) {
        congrats.classList.remove('hidden');
        endIcon.classList.add('kuis-celebrate');
    } else {
        congrats.classList.add('hidden');
        endIcon.classList.remove('kuis-celebrate');
    }
    try { if (typeof confetti === 'function') rayakanConfetti(); } catch(e) {}
}

// Selebrasi confetti untuk skor tinggi
function rayakanConfetti() {
    var warna = ['#D4AF37','#F2C94C','#246c42','#34d399','#facc15','#ffffff'];
    var durasi = 3500;
    var opsiDasar = { colors: warna, zIndex: 9999 };
    // Tembakan tengah (beruntun)
    var tengah = setInterval(function(){
        confetti(Object.assign({ particleCount: 40, spread: 70, startVelocity: 45, origin: { x: .5, y: .65 } }, opsiDasar));
    }, 350);
    // Tembakan sudut kiri bawah
    var kiri = setInterval(function(){
        confetti(Object.assign({ particleCount: 12, angle: 60, spread: 55, origin: { x: 0, y: .9 } }, opsiDasar));
    }, 250);
    // Tembakan sudut kanan bawah
    var kanan = setInterval(function(){
        confetti(Object.assign({ particleCount: 12, angle: 120, spread: 55, origin: { x: 1, y: .9 } }, opsiDasar));
    }, 250);
    // Stop setelah ±3,6 detik
    setTimeout(function(){
        clearInterval(tengah); clearInterval(kiri); clearInterval(kanan);
    }, durasi);
}

// Kembali ke layar pilih level (dari hasil akhir)
function kembaliKeMenu() {
    $id('qEnd').classList.add('hidden');
    $id('qGame').classList.add('hidden');
    $id('qBriefing').classList.add('hidden');
    $id('qStart').classList.remove('hidden');
}

// Inisialisasi: default ke Tampilan 1 (pilih level)
document.addEventListener('DOMContentLoaded', function () {
    $id('qStart').classList.remove('hidden');
    $id('qBriefing').classList.add('hidden');
    $id('qGame').classList.add('hidden');
    $id('qEnd').classList.add('hidden');
});
</script>
@endsection
