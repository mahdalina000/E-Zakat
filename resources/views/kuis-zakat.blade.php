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
</style>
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

        {{-- LAYAR MULAI --}}
        <div id="qStart" class="text-center py-8 sm:py-10 relative bg-emerald-500/5 border border-emerald-500/30 rounded-3xl shadow-2xl overflow-hidden">
            {{-- Aksen cahaya di pojok kartu --}}
            <div class="absolute -left-10 -top-10 w-32 h-32 rounded-full bg-amber-400/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -right-10 -bottom-10 w-32 h-32 rounded-full bg-emerald-400/10 blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                {{-- Badge piala/bintang emas bercahaya --}}
                <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-amber-400 to-yellow-600 text-emerald-950 flex items-center justify-center text-3xl ring-4 ring-amber-400/20 shadow-lg shadow-amber-500/30 mb-5"><i class="fa-solid fa-star"></i></div>

                <div class="text-sm text-olive/70">{{ __('Baca soal dengan teliti, lalu pilih jawaban terbaikmu.') }}</div>

                {{-- 1 kartu info singkat (10 Soal), terpusat --}}
                <div class="flex justify-center mt-6">
                    <div class="rounded-xl bg-white/5 border border-white/10 p-3 px-6">
                        <div class="font-black text-oliveDark text-base">10 Soal</div>
                        <div class="text-[10px] text-olive/60 mt-0.5 text-center">Pilihan Ganda</div>
                    </div>
                </div>

                <button onclick="kuisStart()" class="mt-8 inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-300 text-emerald-950 font-bold text-base px-8 py-3.5 rounded-xl shadow-lg shadow-amber-500/20 transition-all duration-200 ease-out hover:-translate-y-0.5 active:scale-95 btn-press"><i class="fa-solid fa-play"></i> {{ __('Mulai Kuis') }}</button>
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
                <a href="{{ url('/beranda') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-red-600 hover:text-red-700 transition border border-red-200 hover:border-red-300 rounded-full px-4 py-2.5"><i class="fa-solid fa-arrow-left text-xs"></i> {{ __('Logout') }}</a>
                <button id="qNextBtn" onclick="kuisNext()" class="hidden inline-flex items-center gap-2 bg-olive text-white font-bold px-6 py-2.5 rounded-full hover:bg-olive2 transition shadow active:scale-95 btn-press">{{ __('Lanjut') }} <i class="fa-solid fa-arrow-right text-xs"></i></button>
            </div>
        </div>

        {{-- LAYAR SKOR AKHIR --}}
        <div id="qEnd" class="hidden text-center pt-2">
            <div class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-gold mb-4">{{ __('Hasil Akhir') }}</div>

            {{-- Badge piala/bintang emas bercahaya --}}
            <div id="qEndIcon" class="w-20 h-20 mx-auto rounded-full flex items-center justify-center text-4xl ring-4 ring-amber-400/30 bg-gradient-to-br from-amber-400 to-yellow-600 text-emerald-950 shadow-lg shadow-amber-500/30 mb-5"></div>

            {{-- Predikat — lencana pill emas (kontras light/dark, dikontrol JS) --}}
            <div class="inline-flex items-center gap-2 bg-gold/15 border border-gold/40 font-extrabold text-[10px] tracking-[0.2em] px-4 py-1.5 rounded-full mb-3" id="qPredikatWrap">PREDIKAT: <span id="qPredikat"></span></div>

            {{-- Skor besar gradasi emas-putih (light: emas tua, dark: terang) --}}
            <div id="qScore" class="font-black text-6xl leading-none drop-shadow-lg"></div>
            <div id="qScoreSub" class="text-sm text-olive/60 mt-2"></div>

            {{-- 3 kotak statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-6">
                <div class="rounded-2xl bg-emerald-500/10 border border-emerald-400/30 p-3">
                    <div class="text-[9px] font-extrabold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Benar</div>
                    <div id="qStatBenar" class="font-black text-2xl text-emerald-700 dark:text-emerald-400 mt-1"></div>
                </div>
                <div class="rounded-2xl bg-rose-500/10 border border-rose-400/30 p-3">
                    <div class="text-[9px] font-extrabold uppercase tracking-wider text-rose-600 dark:text-rose-400">Salah</div>
                    <div id="qStatSalah" class="font-black text-2xl text-rose-600 dark:text-rose-400 mt-1"></div>
                </div>
                <div class="rounded-2xl bg-gold/15 border border-gold/40 p-3">
                    <div class="text-[9px] font-extrabold uppercase tracking-wider text-amber-700 dark:text-gold kuis-akurasi">Akurasi</div>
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
                <button onclick="kuisStart()" class="inline-flex items-center gap-2 bg-olive text-white font-bold px-7 py-3.5 rounded-full hover:bg-olive2 transition-all duration-200 ease-out shadow-md hover:-translate-y-0.5 active:scale-95 btn-press"><i class="fa-solid fa-rotate-right"></i> {{ __('Main Lagi') }}</button>
                <a href="{{ url('/beranda') }}" class="inline-flex items-center gap-2 bg-gold text-oliveDark font-bold px-7 py-3.5 rounded-full hover:brightness-110 transition-all duration-200 ease-out shadow-md hover:-translate-y-0.5 active:scale-95 btn-press"><i class="fa-solid fa-house"></i> {{ __('Beranda') }}</a>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
// ============ DATA SOAL (10 soal, kunci & penjelasan) ============
const KUIS_SOAL = [
    { t: "Zakat termasuk rukun Islam yang ke berapa?", o: ["Kedua","Ketiga","Keempat","Kelima"], k: "Ketiga", e: "Rukun Islam ke-3 setelah Syahadat dan Shalat." },
    { t: "Membayar zakat fitrah paling lambat dilakukan sebelum...", o: ["Shalat Tarawih","Shalat Idul Fitri","Shalat Idul Adha","Buka Puasa"], k: "Shalat Idul Fitri", e: "Wajib ditunaikan sebelum Shalat Idul Fitri." },
    { t: "Arti kata 'Zakat' secara bahasa adalah...", o: ["Suci, bersih, dan berkah","Kaya raya","Berpuasa","Menahan diri"], k: "Suci, bersih, dan berkah", e: "Menyucikan harta dan jiwa." },
    { t: "Petugas resmi yang mengurus pengumpulan dan pembagian zakat (seperti BAZNAS) disebut...", o: ["Muzakki","Amil","Muallaf","Gharimin"], k: "Amil", e: "Amil adalah panitia/lembaga pengelola zakat." },
    { t: "Bayi yang lahir pada malam takbiran sebelum Idul Fitri, apakah wajib dibayarkan zakat fitrahnya?", o: ["Wajib","Tidak wajib","Makruh","Sunnah saja"], k: "Wajib", e: "Wajib karena sudah hidup sebelum Idul Fitri." },
    { t: "Zakat dari hasil panen padi atau buah-buahan disebut zakat...", o: ["Zakat Fitrah","Zakat Pertanian","Zakat Profesi","Zakat Emas"], k: "Zakat Pertanian", e: "Dikeluarkan saat panen mencapai nisab." },
    { t: "Zakat dari harta simpanan atau kekayaan yang sudah mencapai batas tertentu disebut...", o: ["Zakat Fitrah","Zakat Maal","Fidyah","Sedekah"], k: "Zakat Maal", e: "Zakat atas harta kekayaan yang memenuhi nisab dan haul." },
    { t: "Jika tidak mampu berpuasa Ramadhan karena tua renta atau sakit menahun, wajib menggantinya dengan membayar...", o: ["Zakat Profesi","Fidyah","Qurban","Wakaf"], k: "Fidyah", e: "Tebusan memberi makan fakir miskin." },
    { t: "Zakat Fitrah mulai diwajibkan kepada umat Islam pada bulan...", o: ["Syawal","Muharram","Ramadhan","Dzulhijjah"], k: "Ramadhan", e: "Kewajiban khusus di bulan Ramadhan." },
    { t: "Berapa jumlah total golongan orang yang berhak menerima zakat (Asnaf) menurut Al-Qur'an?", o: ["5 golongan","6 golongan","8 golongan","10 golongan"], k: "8 golongan", e: "Terdapat 8 asnaf dalam QS. At-Taubah ayat 60." }
];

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
function kuisStart() {
    soalAktif = acak(KUIS_SOAL).map(q => ({ ...q, o: acak(q.o) }));
    idx = 0; skor = 0; review = [];
    $id('qStart').classList.add('hidden');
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
        '<div><div class="font-bold">' + (benar ? 'Benar!' : 'Belum tepat.') + '</div>' +
        '<div class="mt-0.5 opacity-90">' + q.e + '</div></div></div>';

    tombol.forEach(b => b.disabled = true);
    review.push({ t: q.t, benar: benar, e: q.e });

    if (idx < soalAktif.length - 1) {
        const lanjut = $id('qNextBtn');
        lanjut.classList.remove('hidden');
        lanjut.innerHTML = 'Lanjut <i class="fa-solid fa-arrow-right text-xs"></i>';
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
    if (pct === 100) return { label: 'Ahli Zakat', icon: 'fa-star' };
    if (pct >= 80) return { label: 'Pemahaman Sangat Baik', icon: 'fa-medal' };
    if (pct >= 60) return { label: 'Pemahaman Baik', icon: 'fa-trophy' };
    if (pct >= 40) return { label: 'Cukup — Terus Belajar', icon: 'fa-book-open' };
    return { label: 'Perlu Baca Panduan Dulu', icon: 'fa-seedling' };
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
    $id('qScoreSub').textContent = 'Benar ' + skor + ' dari ' + total + ' soal';
    $id('qStatBenar').textContent = skor;
    $id('qStatSalah').textContent = salah;
    $id('qStatAkurasi').textContent = pct + '%';
    $id('qReview').innerHTML = review.map(r =>
        '<div class="flex items-start gap-3 rounded-xl bg-cream2/60 border border-cream3 p-3.5 dark:bg-white/5 dark:border-white/10">' +
        '<div class="w-8 h-8 shrink-0 rounded-lg flex items-center justify-center text-sm ' + (r.benar ? 'bg-emerald-500/20 text-emerald-700 dark:text-emerald-400' : 'bg-rose-500/20 text-rose-600 dark:text-rose-400') + '"><i class="fa-solid ' + (r.benar ? 'fa-circle-check' : 'fa-circle-xmark') + '"></i></div>' +
        '<div class="min-w-0"><div class="font-bold text-oliveDark leading-snug text-[13px]">' + r.t + '</div>' +
        '<div class="text-[11px] opacity-75 mt-1">' + r.e + '</div></div></div>'
    ).join('');
}
</script>
@endsection
