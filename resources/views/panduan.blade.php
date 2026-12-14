@extends('layouts.app')
@section('title', __('Panduan Zakat — E-Zakat Banjarbaru'))

@section('head')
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
    body.dark-mode .text-black\/70,
    body.dark-mode .text-black\/60,
    body.dark-mode .text-black\/50 { color: #e2e8f0 !important; }
    body.dark-mode .text-oliveDark\/70,
    body.dark-mode .text-oliveDark\/60 { color: #cbd5e1 !important; }
    
    /* Aksen emas di dark mode */
    body.dark-mode .text-gold,
    body.dark-mode .text-gold2 { color: #D4AF37 !important; }
    body.dark-mode .bg-gold\/15 { background-color: rgba(212,175,55,0.20) !important; }
    body.dark-mode .border-gold\/40 { border-color: rgba(212,175,55,0.45) !important; }
    
    /* BLOK PUTIH TRANSPARAN SAAT DARK MODE */
    body.dark-mode .bg-panel,
    body.dark-mode .bg-panel-2\/70,
    body.dark-mode .bg-panel-2 { 
        background-color: rgba(255, 255, 255, 0.12) !important; 
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
        border-color: rgba(255, 255, 255, 0.2) !important; 
    }

    /* MENYEMBUNYIKAN SEMUA GLOW ORANYE/KUNING DI BACKGROUND LAYOUT INDUK
       (kotak bg-gold seperti panel "gram emas" TIDAK dihapus) */
    body > div > div[class*="amber"],
    body > div > div[class*="yellow"],
    body > div > div[class*="earth"],
    [class*="bg-amber"],
    [class*="bg-yellow-500"],
    [class*="from-amber"],
    [class*="from-yellow"] {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        background: none !important;
    }

    /* BLOK LAFAL NIAT — HIJAU UTAMA SOLID (menonjol sebagai blok hijau, bukan pucat/transparan) */
    .bg-niat-box {
        background-color: rgba(36, 108, 66, 0.12) !important;
        border: 1px solid rgba(36, 108, 66, 0.40) !important;
    }
    body.dark-mode .bg-niat-box {
        background-color: rgba(255, 255, 255, 0.08) !important;
        border-color: rgba(212, 175, 55, 0.40) !important;
    }
    /* TEKS ARAB (Amiri) — di LIGHT: hitam pekat. DI DARK: hijau muda terang. */
    .bg-niat-box .font-amiri {
        color: #0c1f14 !important;
        font-size: 1.35rem;
        line-height: 2;
    }
    body.dark-mode .bg-niat-box .font-amiri {
        color: #d7f0dc !important;
    }

    /* KONTROL UKURAN ORNAMEN */
    .ornamen-small {
        width: 60px !important;
        height: auto !important;
        opacity: 0.35;
        pointer-events: none;
        position: absolute;
    }

    /* LIGHT MODE: teks kuning/amber terang -> cokelat amber gelap agar kontras di latar hijau muda.
       Dark Mode tetap mempertahankan kuning cerah (body.dark-mode override). */
    .text-gold2,
    .bg-niat-box .text-gold2 {
        color: #78350F !important;
    }
    body.dark-mode .text-gold2,
    body.dark-mode .bg-niat-box .text-gold2 {
        color: #D4AF37 !important;
    }
    .bg-niat-box .font-amiri {
        color: #0c1f14 !important;
    }
    body.dark-mode .bg-niat-box .font-amiri {
        color: #d7f0dc !important;
    }
</style>
@endsection

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6 space-y-4">

    <!-- HEADER PANDUAN DENGAN BLOK TRANSPARAN SERTA AKSELERASI ORNAMEN -->
    <div class="bg-panel rounded-[24px] border border-panel-border p-5 lg:p-6 shadow-sm relative overflow-hidden anim-smooth delay-1 eze-up">
        <svg class="absolute right-4 top-2 w-20 h-20 opacity-15 pointer-events-none text-gold2" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2L15 8L21 9L17 14L18 20L12 17L6 20L7 14L3 9L9 8L12 2Z"/>
        </svg>

        <h1 class="font-black text-oliveDark text-xl lg:text-2xl flex items-center gap-2">
            <i class="fa-solid fa-book-quran text-black"></i> {{ __('Panduan Zakat Lengkap') }}
        </h1>
        <p class="text-xs lg:text-sm text-black/70 mt-1 font-medium">{{ __('Pahami niat, syarat, waktu, besaran, 8 asnaf, dalil, dan tanya jawab — ringkas dan sesuai rujukan syariat.') }}</p>
        <div class="mt-4 flex flex-wrap gap-2 text-xs">
            <a href="#niat" class="bg-olive text-white border border-olive px-3.5 py-1.5 rounded-full font-bold shadow-sm hover-smooth">{{ __('Niat') }}</a>
            <a href="#asnaf" class="bg-panel-2 border border-panel-border px-3.5 py-1.5 rounded-full text-oliveDark font-bold hover:bg-olive hover:text-white transition shadow-sm">{{ __('8 Asnaf') }}</a>
            <a href="#waris" class="bg-panel-2 border border-panel-border px-3.5 py-1.5 rounded-full text-oliveDark font-bold hover:bg-olive hover:text-white transition shadow-sm">{{ __('Waris') }}</a>
            <a href="#faq" class="bg-panel-2 border border-panel-border px-3.5 py-1.5 rounded-full text-oliveDark font-bold hover:bg-olive hover:text-white transition shadow-sm">{{ __('FAQ') }}</a>
        </div>
    </div>

    <div class="grid lg:grid-cols-[1fr_300px] gap-6">
        <div class="space-y-6 eze-col-left">
            {{-- Niat --}}
            <div id="niat" class="bg-panel rounded-[24px] border border-panel-border p-5 lg:p-6 anim-smooth delay-2 shadow-sm">
                <h2 class="font-extrabold text-oliveDark text-base lg:text-lg flex items-center gap-2">
                    <span class="w-8 h-8 bg-olive text-white rounded-xl inline-flex items-center justify-center text-xs shadow-sm font-black">1</span> {{ __('Niat Zakat') }}
                </h2>
                <p class="text-xs text-black/70 mt-1">{{ __('Niat di dalam hati; melafalkan membantu menguatkan. Berikut lafal yang umum diajarkan ulama.') }}</p>

                <div class="mt-4 grid md:grid-cols-2 gap-4">
                    <div class="bg-niat-box rounded-2xl p-4 border border-panel-border">
                        <div class="text-[10px] font-extrabold tracking-wider text-gold2 uppercase">{{ __('NIAT ZAKAT FITRAH UNTUK DIRI SENDIRI') }}</div>
                        <div class="font-amiri text-oliveDark text-base mt-2 leading-relaxed" dir="rtl">نَوَيْتُّ أُنْ أُخْرِجَ زَكَاةَ الِافْطِرِ عَنِ نَفْسِي فَرْضًا لِلهِ تَعَالَى</div>
                        <div class="text-xs text-gold2 mt-2 italic font-semibold">"Nawaitu an ukhrija zakatal fitri 'an nafsi fardhan lillahi ta'ala"</div>
                        <div class="text-[11px] text-black/70 mt-1">{{ __("Artinya: Aku berniat mengeluarkan zakat fitrah untuk diriku sendiri, fardu karena Allah Ta'ala.") }}</div>
                    </div>

                    <div class="bg-niat-box rounded-2xl p-4 border border-panel-border">
                        <div class="text-[10px] font-extrabold tracking-wider text-gold2 uppercase">{{ __('NIAT ZAKAT FITRAH UNTUK KELUARGA') }}</div>
                        <div class="font-amiri text-oliveDark text-base mt-2 leading-relaxed" dir="rtl">نَوَيْتُّ أَنْ أُخْرِجَ زَكَاةَ الْفِطْرِ عَنِّي وَعَنْ جَمِيعِ مَنْ تَلْزَمُنِي نَفَقَتُهُ فَرْضًا لِلَّهِ تَعَالَى</div>
                        <div class="text-xs text-gold2 mt-2 italic font-semibold">"Nawaitu an ukhrija zakatal fitri 'anni wa 'an jami'i man talzmunni nafaqatuhu fardhan lillahi ta'ala"</div>
                        <div class="text-[11px] text-black/70 mt-1">{{ __('Untuk kepala keluarga yang menanggung istri/anak.') }}</div>
                    </div>

                    <div class="bg-niat-box rounded-2xl p-4 border border-panel-border">
                        <div class="text-[10px] font-extrabold tracking-wider text-gold2 uppercase">{{ __('NIAT ZAKAT MAAL') }}</div>
                        <div class="font-amiri text-oliveDark text-base mt-2 leading-relaxed" dir="rtl">نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ مَالِي فَرْضًا لِلَّهِ تَعَالَى</div>
                        <div class="text-xs text-gold2 mt-2 italic font-semibold">"Nawaitu an ukhrija zakata mali fardhan lillahi ta'ala"</div>
                        <div class="text-[11px] text-black/70 mt-1">{{ __("Artinya: Aku berniat mengeluarkan zakat harta kekayaanku, fardu karena Allah Ta'ala.") }}</div>
                    </div>

                    <div class="bg-niat-box rounded-2xl p-4 border border-panel-border">
                        <div class="text-[10px] font-extrabold tracking-wider text-gold2 uppercase">{{ __('NIAT ZAKAT PENGHASILAN') }}</div>
                        <div class="font-amiri text-oliveDark text-base mt-2 leading-relaxed" dir="rtl">نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ دَخْلِي فَرْضًا لِلَّهِ تَعَالَى</div>
                        <div class="text-xs text-gold2 mt-2 italic font-semibold">"Nawaitu an ukhrija zakata dakhli fardhan lillahi ta'ala"</div>
                        <div class="text-[11px] text-black/70 mt-1">{{ __("Artinya: Aku berniat mengeluarkan zakat penghasilanku, fardu karena Allah Ta'ala.") }}</div>
                    </div>

                    <div class="bg-niat-box rounded-2xl p-4 border border-panel-border">
                        <div class="text-[10px] font-extrabold tracking-wider text-gold2 uppercase">{{ __('NIAT ZAKAT PERNIAGAAAN') }}</div>
                        <div class="font-amiri text-oliveDark text-base mt-2 leading-relaxed" dir="rtl">نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ تِجَارَتِي فَرْضًا لِلَّهِ تَعَالَى</div>
                        <div class="text-xs text-gold2 mt-2 italic font-semibold">"Nawaitu an ukhrija zakata tijarati fardhan lillahi ta'ala"</div>
                        <div class="text-[11px] text-black/70 mt-1">{{ __("Artinya: Aku berniat mengeluarkan zakat perniagaan (dagang)ku, fardu karena Allah Ta'ala.") }}</div>
                    </div>

                    <div class="bg-niat-box rounded-2xl p-4 border border-panel-border">
                        <div class="text-[10px] font-extrabold tracking-wider text-gold2 uppercase">{{ __('NIAT ZAKAT PERTANIAN') }}</div>
                        <div class="font-amiri text-oliveDark text-base mt-2 leading-relaxed" dir="rtl">نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ زَرْعِي فَرْضًا لِلَّهِ تَعَالَى</div>
                        <div class="text-xs text-gold2 mt-2 italic font-semibold">"Nawaitu an ukhrija zakata zar'i fardhan lillahi ta'ala"</div>
                        <div class="text-[11px] text-black/70 mt-1">{{ __("Artinya: Aku berniat mengeluarkan zakat hasil pertanianku, fardu karena Allah Ta'ala.") }}</div>
                    </div>

                    <div class="bg-niat-box rounded-2xl p-4 border border-panel-border">
                        <div class="text-[10px] font-extrabold tracking-wider text-gold2 uppercase">{{ __('NIAT FIDYAH') }}</div>
                        <div class="font-amiri text-oliveDark text-base mt-2 leading-relaxed" dir="rtl">نَوَيْتُ أَنْ أُخْرِجَ الْفِدْيَةَ عَنْ تَرْكِ الصَّوْمِ فَرْضًا لِلَّهِ تَعَالَى</div>
                        <div class="text-xs text-gold2 mt-2 italic font-semibold">"Nawaitu an ukhrija al-fidyah 'an tarki ash-shaum fardhan lillahi ta'ala"</div>
                        <div class="text-[11px] text-black/70 mt-1">{{ __("Artinya: Aku berniat mengeluarkan fidyah karena meninggalkan puasa, karena Allah Ta'ala.") }}</div>
                    </div>
                </div>
            </div>

            {{-- 8 Asnaf --}}
            <div id="asnaf" class="bg-panel rounded-[24px] border border-panel-border p-5 lg:p-6 anim-smooth delay-4 shadow-sm">
                <h2 class="font-extrabold text-oliveDark text-base lg:text-lg flex items-center gap-2">
                    <span class="w-8 h-8 bg-olive text-white rounded-xl inline-flex items-center justify-center text-xs shadow-sm">2</span> {{ __('8 Asnaf Penerima Zakat') }}
                </h2>
                <p class="text-xs text-black/70 mt-1">{{ __('QS. At-Taubah: 60 — Sesungguhnya zakat itu hanyalah untuk...') }}</p>
                <div class="mt-4 grid sm:grid-cols-2 gap-3 text-xs">
                    @php $asnafs = [
                        [__('Fakir'),__('Tidak punya harta & penghasilan, atau sangat tidak mencukupi.'),'fa-person-circle-question'],
                        [__('Miskin'),__('Punya penghasilan tapi tidak cukup untuk kebutuhan pokok.'),'fa-hand-holding-heart'],
                        [__('Amil'),__('Pengelola zakat yang ditunjuk.'),'fa-people-group'],
                        [__('Muallaf'),__('Yang dijinakkan hatinya (baru masuk Islam).'),'fa-heart'],
                        [__('Riqab'),__('Budak/hamba sahaya (konteks modern: memerdekakan dari jeratan).'),'fa-link-slash'],
                        [__('Gharimin'),__('Berhutang untuk kebutuhan pokok & tidak mampu membayar.'),'fa-scale-balanced'],
                        [__('Fisabilillah'),__('Di jalan Allah (dakwah, jihad, kepentingan umum syar\'i).'),'fa-mosque'],
                        [__('Ibnu Sabil'),__('Musafir kehabisan bekal.'),'fa-person-walking-luggage'],
                    ]; @endphp
                    @foreach($asnafs as $i=>$a)
                    <div class="bg-panel-2/70 rounded-xl p-3 border border-panel-border flex gap-3 items-center">
                        <div class="w-8 h-8 bg-gold/20 text-gold rounded-lg flex items-center justify-center font-bold shrink-0 shadow-sm"><i class="fa-solid {{ $a[2] }} text-xs"></i></div>
                        <div><div class="font-bold text-oliveDark text-xs">{{ $i+1 }}. {{ $a[0] }}</div><div class="text-[10px] text-black/70 mt-0.5 leading-tight">{{ $a[1] }}</div></div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Waris --}}
            <div id="waris" class="bg-panel rounded-[24px] border border-panel-border p-5 lg:p-6 anim-smooth delay-4 shadow-sm border-l-4 border-l-gold">
                <h2 class="font-extrabold text-oliveDark text-base lg:text-lg flex items-center gap-2">
                    <span class="w-8 h-8 bg-olive text-white rounded-xl inline-flex items-center justify-center text-xs shadow-sm">3</span> {{ __('Waris (Faraidh)') }}
                </h2>
                <p class="text-xs text-black/70 mt-1">{{ __("QS. An-Nisa': 11–12 — Pembagian harta warisan menurut syariat (faraidh) agar adil dan sesuai ketentuan.") }}</p>
                <div class="mt-4 grid md:grid-cols-2 gap-4 text-xs">
                    <div class="space-y-2.5">
                        <div class="bg-panel-2/70 rounded-xl p-3 border border-panel-border"><div class="font-bold text-oliveDark">{{ __('Apa itu?') }}</div><div class="text-black/70 mt-0.5">{{ __("Ketentuan ahli waris yang berhak dan bagian masing-masing, bersumber dari Al-Qur'an, Sunnah, dan ijma' ulama.") }}</div></div>
                        <div class="bg-panel-2/70 rounded-xl p-3 border border-panel-border"><div class="font-bold text-oliveDark">{{ __('Ahli waris utama') }}</div><div class="text-black/70 mt-0.5">{{ __('Anak, suami/istri, ayah, dan ibu — serta saudara ketika tidak ada anak.') }}</div></div>
                    </div>
                    <div class="bg-olive text-white rounded-2xl p-4 flex flex-col justify-between shadow-md border-l-4 border-l-gold2">
                        <div>
                            <div class="text-[10px] text-gold2 font-extrabold uppercase tracking-wider">{{ __('HITUNG WARIS') }}</div>
                            <div class="font-bold mt-1">{{ __('Butuh simulasi pembagian waris?') }}</div>
                            <div class="text-white/80 text-xs mt-1">{{ __('Fitur penghitungan waris tersedia setelah Anda masuk.') }}</div>
                        </div>
                        <a href="{{ url('/login') }}" class="inline-block mt-3 bg-gold2 text-oliveDark text-xs font-extrabold px-4 py-1.5 rounded-full text-center shadow-sm hover:bg-gold transition active:scale-95">{{ __('Masuk untuk Menghitung →') }}</a>
                    </div>
                </div>
            </div>

            {{-- FAQ --}}
            <div id="faq" class="bg-panel rounded-[24px] border border-panel-border p-5 lg:p-6 anim-smooth delay-4 eze-up shadow-sm">
                <h2 class="font-extrabold text-oliveDark text-base lg:text-lg flex items-center gap-2">
                    <span class="w-8 h-8 bg-olive text-white rounded-xl inline-flex items-center justify-center text-xs shadow-sm">4</span> {{ __('FAQ Zakat') }}
                </h2>
                <div class="mt-4 space-y-3 text-xs">
                    <div class="bg-panel-2/70 rounded-xl p-3 border border-panel-border">
                        <div class="font-bold text-oliveDark mb-1"><i class="fa-solid fa-circle-question text-gold2 mr-1.5"></i>{{ __('Apakah zakat fitrah boleh dibayar pakai uang?') }}</div>
                        <div class="text-black/70 mt-0.5 leading-relaxed">{{ __('Boleh, dengan konversi harga beras lokal (±Rp16.500/kg × 2,5 kg/jiwa). Disunnahkan membayar dengan beras langsung agar manfaatnya lebih cepat sampai ke asnaf.') }}</div>
                    </div>
                    <div class="bg-panel-2/70 rounded-xl p-3 border border-panel-border">
                        <div class="font-bold text-oliveDark mb-1"><i class="fa-solid fa-circle-question text-gold2 mr-1.5"></i>{{ __('Kapan waktu membayar zakat fitrah?') }}</div>
                        <div class="text-black/70 mt-0.5 leading-relaxed">{{ __('Sebaiknya sebelum Shalat Idul Fitri. Tidak disarankan melebihkan 2 hari sebelum Id. Waktu ideal: akhir Ramadhan sampai H-1 Idul Fitri.') }}</div>
                    </div>
                    <div class="bg-panel-2/70 rounded-xl p-3 border border-panel-border">
                        <div class="font-bold text-oliveDark mb-1"><i class="fa-solid fa-circle-question text-gold2 mr-1.5"></i>{{ __('Apakah anak & lansia wajib zakat fitrah?') }}</div>
                        <div class="text-black/70 mt-0.5 leading-relaxed">{{ __('Ya — setiap jiwa muslim yang masih hidup di 1 Syawal wajib ditunaikan zakat fitrahnya. Wali/kepala keluarga membayar atas nama mereka.') }}</div>
                    </div>
                    <div class="bg-panel-2/70 rounded-xl p-3 border border-panel-border">
                        <div class="font-bold text-oliveDark mb-1"><i class="fa-solid fa-circle-question text-gold2 mr-1.5"></i>{{ __('Ke mana zakat saya disalurkan?') }}</div>
                        <div class="text-black/70 mt-0.5 leading-relaxed">{{ __('Melalui amil yang sah: BAZNAS, UPZ masjid, atau lembaga yang ditunjuk pemerintah kota Banjarbaru. Lihat') }} <a href="{{ url('/direktori') }}" class="font-bold text-gold2 underline">{{ __('Lokasi Penyaluran') }}</a> {{ __('untuk titik terdekat.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar sticky --}}
        <div class="space-y-4 anim-smooth delay-3 eze-col-right">
            <div class="bg-olive rounded-[24px] p-5 text-white lg:sticky lg:top-[80px] shadow-xl hover-smooth border border-white/20 border-l-4 border-l-gold2 relative overflow-hidden">
                <div class="w-10 h-10 bg-gold2 text-oliveDark rounded-xl flex items-center justify-center font-black shadow-sm"><i class="fa-solid fa-lightbulb text-base"></i></div>
                <div class="font-bold text-sm mt-3">{{ __('Butuh Hitung Cepat?') }}</div>
                <p class="text-xs text-white/80 mt-1 leading-relaxed">{{ __('Buka kalkulator untuk simulasi zakat fitrah, maal, dan fidyah otomatis.') }}</p>
                <a href="{{ url('/kalkulator') }}" class="mt-4 block text-center bg-gold2 text-oliveDark font-extrabold py-2.5 rounded-full text-xs hover:bg-gold transition shadow active:scale-95">{{ __('Buka Kalkulator') }} <i class="fa-solid fa-arrow-right ml-1"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Tombol speaker untuk tiap kartu bacaan niat ---
    if (!('speechSynthesis' in window)) return;
    var synth = window.speechSynthesis;
    var currentUtterance = null;
    var currentBtn = null;
    var currentAudio = null;

    // Muat voice Arab & Indonesia (Chrome/Edge sering kosong saat awal)
    var arVoice = null;
    var idVoice = null;
    function loadVoices() {
        var voices = synth.getVoices() || [];
        arVoice = voices.find(function (v) { return /^ar([-_]|$)/i.test(v.lang); })
              || voices.find(function (v) { return /arabic/i.test(v.name); })
              || null;
        idVoice = voices.find(function (v) { return /^id([-_]|$)/i.test(v.lang); })
              || voices.find(function (v) { return /indonesia/i.test(v.name); })
              || null;
    }
    loadVoices();
    if (synth.onvoiceschanged !== undefined) synth.onvoiceschanged = loadVoices;

    function resetBtn() {
        if (currentBtn) {
            var ic = currentBtn.querySelector('i');
            if (ic) ic.className = 'fa-solid fa-volume-high';
            currentBtn.classList.remove('bg-gold2', 'text-oliveDark');
            currentBtn = null;
        }
        currentUtterance = null;
    }

    function stopSpeaking() {
        synth.cancel();
        if (currentAudio) { currentAudio.pause(); currentAudio = null; }
        resetBtn();
    }

    // Baca teks Arab (ar-SA) lalu artinya (id-ID) berurutan; fallback voice default.
    function speakCard(card, btn) {
        synth.cancel();
        resetBtn();

        // Muat ulang daftar voice saat klik (Chrome/Edge sering baru siap setelah aj)
        loadVoices();

        var arab = card.querySelector('.font-amiri');
        if (!arab) return;
        var meaning = card.querySelector('.text-black\\/70');
        var meaningText = meaning ? meaning.textContent.trim() : '';
        var arabText = arab.textContent.trim();

        var u1 = new SpeechSynthesisUtterance(arabText);
        u1.lang = 'ar-SA';
        if (arVoice) u1.voice = arVoice;
        u1.rate = 0.7;
        u1.volume = 1.0;

        currentBtn = btn;
        var ic = btn.querySelector('i');
        if (ic) ic.className = 'fa-solid fa-stop';
        btn.classList.add('bg-gold2', 'text-oliveDark');

        u1.onend = function () {
            if (meaningText) {
                var u2 = new SpeechSynthesisUtterance(meaningText);
                u2.lang = 'id-ID';
                if (idVoice) u2.voice = idVoice;
                u2.rate = 0.95;
                u2.volume = 1.0;
                u2.onend = function () { resetBtn(); };
                u2.onerror = function () { resetBtn(); };
                currentUtterance = u2;
                // Jeda kecil agar utterance Arab benar-benar selesai sebelum baca arti
                setTimeout(function () { synth.speak(u2); }, 60);
            } else {
                resetBtn();
            }
        };
        u1.onerror = function () { resetBtn(); };

        currentUtterance = u1;
        synth.speak(u1);
    }

    // Baca arti saja (id-ID) setelah MP3 Arab selesai
    function speakMeaningOnly(card, btn) {
        var meaning = card.querySelector('.text-black\\/70');
        var text = meaning ? meaning.textContent.trim() : '';
        if (!text) { resetBtn(); return; }
        loadVoices();
        var u = new SpeechSynthesisUtterance(text);
        u.lang = 'id-ID';
        if (idVoice) u.voice = idVoice;
        u.rate = 0.95;
        u.volume = 1.0;
        u.onend = function () { resetBtn(); };
        u.onerror = function () { resetBtn(); };
        currentUtterance = u;
        synth.speak(u);
    }

    document.querySelectorAll('.bg-niat-box').forEach(function (card, idx) {
        var arab = card.querySelector('.font-amiri');
        if (!arab) return;
        // Buat tombol speaker
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'niat-speaker absolute top-2.5 right-2.5 w-7 h-7 rounded-full bg-white/15 hover:bg-gold2 hover:text-oliveDark text-white transition flex items-center justify-center text-xs';
        btn.title = 'Putar bacaan niat';
        btn.innerHTML = '<i class="fa-solid fa-volume-high"></i>';
        card.classList.add('relative');
        card.appendChild(btn);
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            // Jika sedang memutar kartu ini -> hentikan
            if (currentBtn === btn) { stopSpeaking(); return; }

            // Utamakan MP3 bacaan Arab (dijamin berbunyi di semua perangkat).
            // Bila file belum ada / gagal -> fallback ke TTS (Arab lalu arti).
            var src = '/audio/niat/n' + String(idx + 1).padStart(2, '0') + '.mp3';
            var a = new Audio(src);
            var started = false;
            function fallback() {
                if (started) return;
                started = true;
                if (currentAudio) { currentAudio = null; }
                speakCard(card, btn);
            }
            currentAudio = a;
            currentBtn = btn;
            var ic = btn.querySelector('i');
            if (ic) ic.className = 'fa-solid fa-stop';
            btn.classList.add('bg-gold2', 'text-oliveDark');

            a.play().catch(fallback);
            a.addEventListener('error', fallback);
            a.addEventListener('ended', function () {
                if (!started) {
                    currentAudio = null;
                    // Setelah Arab selesai -> baca artinya (id-ID)
                    setTimeout(function () { speakMeaningOnly(card, btn); }, 200);
                }
            });
        });
    });
});
</script>
@endsection