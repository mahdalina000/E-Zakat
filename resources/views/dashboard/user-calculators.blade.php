@extends('layouts.dashboard')
@section('title',__('Kalkulator Zakat & Waris — E-Zakat'))
@section('page-title',__('Kalkulator Zakat & Waris'))
@section('page-sub',__('Hitung zakat & waris Anda'))

@section('head')
<style>
    /* ============================================================ */
    /* KHUSUS DARK MODE (TIDAK MENGUBAH TAMPILAN LIGHT MODE)        */
    /* ============================================================ */
    /* Fix khusus Light Mode untuk Radio Button Jenis Kelamin Pewaris */
body:not(.dark-mode) .calc-panel input[name="pewarisJk"] + div {
    background-color: #ffffff !important;
    border-color: #e2e8f0 !important;
    color: #334155 !important;
}

body:not(.dark-mode) .calc-panel input[name="pewarisJk"]:checked + div {
    background-color: #5A6B33 !important; /* Warna hijau khas web */
    border-color: #5A6B33 !important;
    color: #ffffff !important;
    font-weight: 700 !important;
}

/* Pilihan Hukum Pembagian Waris (Faraid / KUHPerdata) — Light Mode.
   Utilitas peer-checked:* Tailwind tidak ter-generate pada build ini,
   jadi state terpilih diatur manual di sini. */
body:not(.dark-mode) .calc-panel input[name="hukumWaris"] + div {
    background-color: #ffffff !important;
    border-color: #e2e8f0 !important;
    color: #334155 !important;
}
body:not(.dark-mode) .calc-panel input[name="hukumWaris"]:checked + div {
    background-color: #5A6B33 !important;
    border-color: #5A6B33 !important;
    color: #ffffff !important;
    font-weight: 700 !important;
}
body:not(.dark-mode) .calc-panel input[name="hukumWaris"]:checked + div > div {
    color: #ffffff !important;
}
    
    /* Container/Card Form Kiri */
    body.dark-mode .calc-panel .bg-white\/90,
    body.dark-mode .calc-panel .bg-cream2\/60,
    body.dark-mode .calc-panel .bg-white {
        background-color: rgba(255, 255, 255, 0.07) !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        backdrop-filter: blur(10px);
    }

    /* Card Hasil Kanan — Samakan dgn /kalkulator Publik: hijau tua gelap gradient */
    body.dark-mode div.bg-olive,
    body.dark-mode .calc-panel div.bg-olive {
        background-color: rgba(20, 38, 28, 0.95) !important;
        background-image: linear-gradient(135deg, #0d2417 0%, #123826 55%, #07160f 100%) !important;
        border: 1px solid rgba(255, 255, 255, 0.10) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
    }

    /* Kotak Inner Dalam Card Hasil — transparan gelap spt bg-panel-2 publik */
    body.dark-mode div.bg-olive .bg-white,
    body.dark-mode div.bg-olive .bg-cream2 {
        background-color: rgba(255, 255, 255, 0.08) !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        color: #ffffff !important;
    }

    /* Judul Setiap Zakat/Kalkulator diubah ke Warna Orange Web */
    body.dark-mode .calc-panel h2,
    body.dark-mode .calc-panel h2 i {
        color: #e2b356 !important; /* Emas utama */
    }

    /* Warna Teks & Label Umum */
    body.dark-mode .calc-panel .text-oliveDark,
    body.dark-mode .calc-panel label {
        color: #f8fafc !important; 
    }

    /* Subteks / Penjelasan / Info Waris agar tidak menabrak / terblok gelap */
    body.dark-mode .calc-panel .text-olive\/70,
    body.dark-mode .calc-panel .text-olive\/60,
    body.dark-mode .calc-panel .text-olive\/50,
    body.dark-mode .calc-panel .text-olive\/40 {
        color: #cbd5e1 !important; 
    }

    /* Input Fields */
    body.dark-mode .calc-panel input[type="text"],
    body.dark-mode .calc-panel input[type="number"],
    body.dark-mode .calc-panel input[type="email"],
    body.dark-mode .calc-panel select {
        background-color: rgba(255, 255, 255, 0.08) !important;
        border-color: rgba(255, 255, 255, 0.18) !important;
        color: #ffffff !important;
    }

    body.dark-mode .calc-panel input::placeholder {
        color: rgba(255, 255, 255, 0.4) !important;
    }

    /* Box / Card Kecil Dalam Form & Hasil */
    body.dark-mode .calc-panel .bg-cream2 {
        background-color: rgba(255, 255, 255, 0.06) !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
    }

    /* Tab yang Tidak Aktif */
    body.dark-mode .calc-tab:not(.bg-olive) {
        background-color: rgba(255, 255, 255, 0.08) !important;
        color: #f1f5f9 !important;
        border-color: rgba(255, 255, 255, 0.15) !important;
    }

    /* Teks Status Belum Wajib (Warna Orange/Kuning Jelas & Tidak Menabrak) */
    body.dark-mode .calc-panel .text-amber-600 {
        color: #fbbf24 !important; /* Yellow-amber terang */
        font-weight: 800 !important;
    }

    /* Teks Status Wajib Zakat */
    body.dark-mode .calc-panel .text-emerald-600 {
        color: #34d399 !important; /* Hijau terang */
        font-weight: 800 !important;
    }
    /* Radio Button Jenis Kelamin Pewaris khusus Dark Mode */
body.dark-mode .calc-panel input[name="pewarisJk"] + div {
    background-color: rgba(255, 255, 255, 0.08) !important;
    border-color: rgba(255, 255, 255, 0.18) !important;
    color: #f1f5f9 !important; /* Teks putih terang agar terbaca */
}

/* Saat Radio Button Dipilih (Checked) */
body.dark-mode .calc-panel input[name="pewarisJk"]:checked + div {
    background-color: #1d5b37 !important; /* Hijau solid khas web */
    border-color: rgba(230,179,86,0.85) !important; /* Border emas */
    color: #ffffff !important;
    font-weight: 800 !important;
}

/* Pilihan Hukum Pembagian Waris (Faraid / KUHPerdata) — Dark Mode */
body.dark-mode .calc-panel input[name="hukumWaris"] + div {
    background-color: rgba(255, 255, 255, 0.08) !important;
    border-color: rgba(255, 255, 255, 0.18) !important;
    color: #f1f5f9 !important;
}
body.dark-mode .calc-panel input[name="hukumWaris"]:checked + div {
    background-color: #1d5b37 !important;
    border-color: rgba(230,179,86,0.85) !important;
    color: #ffffff !important;
    font-weight: 800 !important;
}
body.dark-mode .calc-panel input[name="hukumWaris"]:checked + div > div {
    color: #ffffff !important;
}
/* ============================================================ */
/* PERAPIHAN KOTAK AHLI WARIS (DARK MODE)                       */
/* ============================================================ */

/* Style Dasar Semua Kotak Ahli Waris */
body.dark-mode #calc-panel-wariq .grid > label,
body.dark-mode #calc-panel-wariq .grid > div {
    background-color: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    border-radius: 1rem !important;
    color: #ffffff !important;
}

/* Teks Judul Ahli Waris (Putih Terang) */
body.dark-mode #calc-panel-wariq .text-oliveDark {
    color: #ffffff !important;
    font-weight: 700 !important;
}

/* Subteks Keterangan / Ayat (Putih Agak Redup Agar Tetap Kontras) */
body.dark-mode #calc-panel-wariq .text-olive\/60,
body.dark-mode #calc-panel-wariq .text-olive\/50 {
    color: #cbd5e1 !important;
}

/* SEKSI HARTA PENINGGALAN: satu lapis rapi (tanpa kotak/lapisan ganda) */
body.dark-mode #calc-panel-wariq .rounded-2xl.border.border-cream3.bg-white {
    background: rgba(255,255,255,0.07) !important;
    border-color: rgba(255,255,255,0.14) !important;
}
body.dark-mode #calc-panel-wariq #wariqHarta,
body.dark-mode #calc-panel-wariq #wariqPemakaman,
body.dark-mode #calc-panel-wariq #wariqHutang {
    background: transparent !important;
    border: none !important;
    color: #f1f5f9 !important;
}
body.dark-mode #calc-panel-wariq #wariqHarta::placeholder,
body.dark-mode #calc-panel-wariq #wariqPemakaman::placeholder,
body.dark-mode #calc-panel-wariq #wariqHutang::placeholder {
    color: rgba(255,255,255,0.35) !important;
}

/* Input Angka (Jumlah Anak/Cucu/Saudara) */
body.dark-mode #calc-panel-wariq input[type="number"] {
    background-color: rgba(0, 0, 0, 0.3) !important;
    border: 1px solid rgba(255, 255, 255, 0.25) !important;
    color: #ffffff !important;
}

/* Kotak Centang Saat Dicentang (Efek Aktif Hijau + Border Orange) */
body.dark-mode #calc-panel-wariq label.active,
body.dark-mode #calc-panel-wariq label:has(input[type="checkbox"]:checked) {
    background-color: rgba(29, 91, 55, 0.8) !important;
    border-color: rgba(230,179,86,0.85) !important; /* Emas, konsisten dgn istri */
}

/* ===== KARTU "ISTRI / JANDA" — MENONJOL & BERSIH (LIGHT + DARK) ===== */
#wariqIstriBox,
#calc-panel-wariq .grid > label { transition: background-color .25s ease, border-color .25s ease, box-shadow .25s ease; }
/* dark: box istri (belum aktif) sedikit lebih terang dari kartu lain supaya menonjol tanpa menabrak */
body.dark-mode #wariqIstriBox {
    background-color: rgba(255,255,255,0.12) !important;
    border: 1px solid rgba(255,255,255,0.22) !important;
}
/* saat istri dicentang: hijau utama solid + aksen emas + naik (bayangan) */
#wariqIstriBox:has(#wariqIstri:checked),
body.dark-mode #wariqIstriBox:has(#wariqIstri:checked),
#calc-panel-wariq .grid > label.active,
body.dark-mode #calc-panel-wariq .grid > label.active,
#calc-panel-wariq .grid > label:has(input[type="checkbox"]:checked),
body.dark-mode #calc-panel-wariq .grid > label:has(input[type="checkbox"]:checked) {
    background-color: rgba(36,108,66,0.82) !important;
    border: 1px solid rgba(230,179,86,0.85) !important;
    box-shadow: 0 6px 18px rgba(0,0,0,0.28) !important;
}
/* semua teks di dalam box istri & ahli waris tunggal aktif tetap putih (tidak menabrak background hijau) */
#wariqIstriBox:has(#wariqIstri:checked) .text-oliveDark,
#wariqIstriBox:has(#wariqIstri:checked) .text-olive\/60,
#wariqIstriBox:has(#wariqIstri:checked) .text-olive\/70,
#calc-panel-wariq .grid > label.active .text-oliveDark,
#calc-panel-wariq .grid > label.active .text-olive\/60,
#calc-panel-wariq .grid > label:has(input[type="checkbox"]:checked) .text-oliveDark,
#calc-panel-wariq .grid > label:has(input[type="checkbox"]:checked) .text-olive\/60 {
    color: #ffffff !important;
}
/* PASTIKAN kartu tunggal juga ngeblok saat dicentang (persis seperti istri) */
#wariqSuamiBox:has(#wariqSuami:checked),
#calc-panel-wariq label:has(#wariqAyah:checked),
#calc-panel-wariq label:has(#wariqIbu:checked),
#calc-panel-wariq label:has(#wariqKakek:checked),
#calc-panel-wariq label:has(#wariqNenekIbu:checked),
#calc-panel-wariq label:has(#wariqNenekAyah:checked) {
    background-color: rgba(36,108,66,0.82) !important;
    border: 1px solid rgba(230,179,86,0.85) !important;
    box-shadow: 0 6px 18px rgba(0,0,0,0.28) !important;
}
#wariqSuamiBox:has(#wariqSuami:checked) .text-oliveDark,
#wariqSuamiBox:has(#wariqSuami:checked) .text-olive\/60,
#calc-panel-wariq label:has(#wariqAyah:checked) .text-oliveDark,
#calc-panel-wariq label:has(#wariqAyah:checked) .text-olive\/60,
#calc-panel-wariq label:has(#wariqIbu:checked) .text-oliveDark,
#calc-panel-wariq label:has(#wariqIbu:checked) .text-olive\/60,
#calc-panel-wariq label:has(#wariqKakek:checked) .text-oliveDark,
#calc-panel-wariq label:has(#wariqKakek:checked) .text-olive\/60,
#calc-panel-wariq label:has(#wariqNenekIbu:checked) .text-oliveDark,
#calc-panel-wariq label:has(#wariqNenekIbu:checked) .text-olive\/60,
#calc-panel-wariq label:has(#wariqNenekAyah:checked) .text-oliveDark,
#calc-panel-wariq label:has(#wariqNenekAyah:checked) .text-olive\/60 {
    color:#ffffff !important;
}

/* Saat kartu istri aktif: input jumlah istri diberi blok transparan kontras agar tidak menyatu dengan hijau */
#wariqIstriBox:has(#wariqIstri:checked) #wariqJumlahIstri,
body.dark-mode #wariqIstriBox:has(#wariqIstri:checked) #wariqJumlahIstri {
    background-color: rgba(0, 0, 0, 0.28) !important;
    border: 1px solid rgba(230, 179, 86, 0.75) !important;
    color: #ffffff !important;
    font-weight: 800 !important;
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.25) !important;
}
/* Hindari blok hijau GANDA pada label/teks istri — biarkan hanya blok menyeluruh dari box */
#wariqIstriLabel.active,
body.dark-mode #wariqIstriLabel.active,
#wariqIstriLabel:has(#wariqIstri:checked),
body.dark-mode #wariqIstriLabel:has(#wariqIstri:checked) {
    background-color: transparent !important;
    border-color: transparent !important;
    box-shadow: none !important;
}

/* KARTU "BERJUMLAH" (Anak/Cucu/Saudara): blok hijau saat angka > 0 */
.wariq-qty-card { transition: background-color .25s ease, border-color .25s ease; }
.wariq-qty-card.active,
body.dark-mode .wariq-qty-card.active {
    background-color: rgba(29,91,55,0.8) !important;
    border-color: rgba(230,179,86,0.85) !important;
}
.wariq-qty-card.active .text-oliveDark,
body.dark-mode .wariq-qty-card.active .text-oliveDark { color:#ffffff !important; }
.wariq-qty-card.active .text-olive\\/60,
body.dark-mode .wariq-qty-card.active .text-olive\\/60 { color:rgba(255,255,255,0.78) !important; }
.wariq-qty-card.active input[type="number"],
body.dark-mode .wariq-qty-card.active input[type="number"] {
    background: rgba(255,255,255,0.18) !important;
    border-color: rgba(230,179,86,0.7) !important;
    color:#ffffff !important;
}

/* Kotak info "Apa itu wasiat?" & "Cara pakai" agar ikut gelap (menabrak di dark mode) */
body.dark-mode #calc-panel-wariq .bg-white\/70,
body.dark-mode #calc-panel-wariq .bg-cream2\/70 {
    background-color: rgba(255, 255, 255, 0.07) !important;
    border-color: rgba(255, 255, 255, 0.14) !important;
}
body.dark-mode #calc-panel-wariq .bg-white\/70 .text-oliveDark,
body.dark-mode #calc-panel-wariq .bg-cream2\/70 .text-oliveDark {
    color: #f1f5f9 !important;
}
body.dark-mode #calc-panel-wariq .bg-white\/70 .text-olive,
body.dark-mode #calc-panel-wariq .bg-cream2\/70 .text-olive {
    color: #e2b356 !important;
}

/* Kotak info "Apa itu wasiat?" & "Cara pakai" agar ikut gelap (menabrak di dark mode) */
body.dark-mode #calc-panel-wariq .bg-white\/70,
body.dark-mode #calc-panel-wariq .bg-cream2\/70 {
    background-color: rgba(255, 255, 255, 0.07) !important;
    border-color: rgba(255, 255, 255, 0.14) !important;
}
body.dark-mode #calc-panel-wariq .bg-white\/70 .text-oliveDark,
body.dark-mode #calc-panel-wariq .bg-cream2\/70 .text-oliveDark {
    color: #f1f5f9 !important;
}
body.dark-mode #calc-panel-wariq .bg-white\/70 .text-olive,
body.dark-mode #calc-panel-wariq .bg-cream2\/70 .text-olive {
    color: #e2b356 !important;
}

/* ============================================================ */
/* OVERRIDE: NAVY (#1e293b) -> CREAM HANGAT (khusus kalkulator)  */
/* Ganti latar gelap pada elemen pilihan & sub-blok opsi menjadi  */
/* cream; teks/ikon diubah gelap kontras. Scope .calc-panel.     */
/* ============================================================ */
/* Kartu pilihan RADIO (non-aktif): cream + border cokelat muda */
body.dark-mode .calc-panel .peer:not(:checked) ~ .peer-checked\:bg-olive {
    background-color: #EFE6D5 !important;
    color: #14261C !important;
    border-color: #D2B48C !important;
}
body.dark-mode .calc-panel .peer:not(:checked) ~ .peer-checked\:bg-olive div,
body.dark-mode .calc-panel .peer:not(:checked) ~ .peer-checked\:bg-olive span {
    color: #14261C !important;
}

/* Kartu pilihan CHECKBOX ahli waris (non-aktif): cream */
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) {
    background-color: #EFE6D5 !important;
    border-color: #D2B48C !important;
    color: #14261C !important;
}
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) .text-oliveDark,
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) .text-olive\/60,
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) .text-olive\/70 {
    color: #14261C !important;
}

/* Sub-blok opsi (input/select) di dalam panel: cream + teks gelap */
body.dark-mode .calc-panel input[type="text"],
body.dark-mode .calc-panel input[type="number"],
body.dark-mode .calc-panel select {
    background-color: #F5DEB3 !important;
    color: #14261C !important;
    border-color: #D2B48C !important;
}

/* ============================================================ */
/* REVISI ULTIMATE: CREAM SERAGAM #EDE2CE + TEKS TAJAM (dark)   */
/* Semua scoped .calc-panel / #calc-panel-wariq — tidak menyentuh */
/* light mode maupun halaman lain.                                */
/* ============================================================ */

/* --- A. Semua kotak input nominal/jumlah/select: cream seragam --- */
body.dark-mode .calc-panel input[type="text"],
body.dark-mode .calc-panel input[type="number"],
body.dark-mode .calc-panel select {
    background-color: #EDE2CE !important;
    border-color: #D2B48C !important;
    color: #14261C !important;
    font-weight: 600 !important;
}
body.dark-mode .calc-panel input::placeholder,
body.dark-mode .calc-panel textarea::placeholder {
    color: #78716c !important;  /* stone-500: cokelat keabu-abuan */
    opacity: 1 !important;
}

/* --- B. Radio Jenis Kelamin Pewaris --- */
/* tidak dipilih: cream + teks hijau tua */
body.dark-mode .calc-panel input[name="pewarisJk"]:not(:checked) + div {
    background-color: #EDE2CE !important;
    border-color: #D2B48C !important;
    color: #14261C !important;
    font-weight: 700 !important;
}
/* dipilih: hijau + border emas + teks putih */
body.dark-mode .calc-panel input[name="pewarisJk"]:checked + div {
    background-color: #1d5b37 !important;
    border-color: rgba(230,179,86,0.95) !important;
    color: #ffffff !important;
    font-weight: 800 !important;
}

/* --- C. Kartu pilihan RADIO opsi (non-aktif): cream seragam --- */
body.dark-mode .calc-panel .peer:not(:checked) ~ .peer-checked\:bg-olive {
    background-color: #EDE2CE !important;
    border-color: #D2B48C !important;
    color: #14261C !important;
}
body.dark-mode .calc-panel .peer:not(:checked) ~ .peer-checked\:bg-olive div {
    color: #14261C !important;
}

/* --- D. Kartu Ahli Waris --- */
/* Tidak dicentang: cream + teks gelap (judul + subteks + dalil) */
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) {
    background-color: #EDE2CE !important;
    border-color: #D2B48C !important;
}
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) .text-oliveDark,
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) .text-olive\/60,
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) .text-olive\/70 {
    color: #14261C !important;
    font-weight: 700 !important;
}
/* Dicentang / aktif: hijau solid + border emas + teks putih lembut */
body.dark-mode #calc-panel-wariq label.active,
body.dark-mode #calc-panel-wariq label:has(input[type="checkbox"]:checked) {
    background-color: rgba(34,94,62,0.95) !important;
    border-color: rgba(230,179,86,0.95) !important;
}
body.dark-mode #calc-panel-wariq label.active .text-oliveDark,
body.dark-mode #calc-panel-wariq label:has(input[type="checkbox"]:checked) .text-oliveDark {
    color: #ffffff !important;
}
body.dark-mode #calc-panel-wariq label.active .text-olive\/60,
body.dark-mode #calc-panel-wariq label:has(input[type="checkbox"]:checked) .text-olive\/60 {
    color: rgba(255,255,255,0.82) !important;
}
/* Input di dalam kartu aktif: tetap terang + teks putih (tidak cream) */
body.dark-mode #calc-panel-wariq label.active input,
body.dark-mode #calc-panel-wariq label:has(input[type="checkbox"]:checked) input {
    background: rgba(255,255,255,0.16) !important;
    border-color: rgba(230,179,86,0.6) !important;
    color: #ffffff !important;
}
body.dark-mode #calc-panel-wariq .wariq-qty-card.active input {
    background: rgba(255,255,255,0.16) !important;
    border-color: rgba(230,179,86,0.6) !important;
    color: #ffffff !important;
}

/* ============================================================ */
/* FIX TEKS HITAM: Jenis Kelamin Pewaris & Ahli Waris Tunggal    */
/* (dark only). Latar gelap/frosted + teks terang, menyamai      */
/* kotak Istri/Janda.                                            */
/* ============================================================ */

/* 1. Radio Jenis Kelamin Pewaris — tidak dipilih: gelap + teks terang */
body.dark-mode .calc-panel input[name="pewarisJk"]:not(:checked) + div {
    background-color: rgba(29,91,55,0.55) !important;
    border-color: rgba(255,255,255,0.20) !important;
    color: #F5DEB3 !important;
    font-weight: 700 !important;
}

/* 2. Ahli Waris Tunggal/Pasangan/Orang Tua — belum dicentang:
   latar frosted gelap + judul krem terang + keterangan putih lembut */
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) {
    background-color: rgba(255,255,255,0.10) !important;
    border-color: rgba(255,255,255,0.16) !important;
}
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) .text-oliveDark {
    color: #F5DEB3 !important;
    font-weight: 700 !important;
}
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) .text-olive\/60,
body.dark-mode #calc-panel-wariq .grid > label:not(:has(input:checked)) .text-olive\/70 {
    color: rgba(255,255,255,0.75) !important;
}

/* ============================================================ */
/* REVISI: Jenis Kelamin Pewaris + Ahli Waris Berjumlah (dark)   */
/* Aktif=cream+teks hijau tua; Nonaktif=hijau gelap+teks krem.  */
/* Qty card: judul & keterangan cream.                           */
/* ============================================================ */

/* --- Radio Jenis Kelamin Pewaris: AKTIF = cream + hijau tua --- */
body.dark-mode .calc-panel input[name="pewarisJk"]:checked + div {
    background-color: #EDE2CE !important;
    border-color: #D2B48C !important;
    color: #14261C !important;
    font-weight: 600 !important;
}
/* --- Radio Jenis Kelamin Pewaris: NONAKTIF = hijau gelap + krem --- */
body.dark-mode .calc-panel input[name="pewarisJk"]:not(:checked) + div {
    background-color: #14261C !important;
    border-color: rgba(194,178,128,0.40) !important;
    color: #F5DEB3 !important;
    font-weight: 600 !important;
}

/* --- Ahli Waris Berjumlah: judul & keterangan cream (semua kondisi) --- */
body.dark-mode #calc-panel-wariq .wariq-qty-card.active .text-oliveDark,
body.dark-mode #calc-panel-wariq .wariq-qty-card .text-oliveDark {
    color: #F5DEB3 !important;
    font-weight: 700 !important;
}
body.dark-mode #calc-panel-wariq .wariq-qty-card.active .text-olive\/60,
body.dark-mode #calc-panel-wariq .wariq-qty-card.active .text-olive\/70,
body.dark-mode #calc-panel-wariq .wariq-qty-card .text-olive\/60,
body.dark-mode #calc-panel-wariq .wariq-qty-card .text-olive\/70 {
    color: rgba(245,222,179,0.75) !important;
}

/* ============================================================ */
/* FALLBACK KUAT: tombol Jenis Kelamin Pewaris (dark) + Istri    */
/* ============================================================ */
body.dark-mode .calc-panel input[name="pewarisJk"]:checked + div,
html.dark-mode .calc-panel input[name="pewarisJk"]:checked + div {
    background-color: #EDE2CE !important;
    border-color: #D2B48C !important;
    color: #14261C !important;
    font-weight: 600 !important;
}
body.dark-mode .calc-panel input[name="pewarisJk"]:not(:checked) + div,
html.dark-mode .calc-panel input[name="pewarisJk"]:not(:checked) + div {
    background-color: #14261C !important;
    border-color: rgba(194,178,128,0.40) !important;
    color: #F5DEB3 !important;
    font-weight: 600 !important;
}
/* Samakan kartu Istri/Janda dengan kartu ahli waris lain (default/belum dicentang) */
body.dark-mode #wariqIstriBox,
html.dark-mode #wariqIstriBox {
    background-color: rgba(255,255,255,0.10) !important;
    border: 1px solid rgba(255,255,255,0.16) !important;
}

/* Tombol pewaris: fallback yang dijamin jalan (style inline jadi prioritas utama) */
body.dark-mode .rgv-gender,
html.dark-mode .rgv-gender {
    /* style inline di HTML sudah meng-handle; ini cadangan bila inline dihapus */
    transition: background-color .15s ease, color .15s ease, border-color .15s ease;
}

/* ============================================================ */
/* SAMAKAN DENGAN /KALKULATOR PUBLIK (DARK MODE)               */
/* ============================================================ */

/* Kotak jumlah jiwa & input harga beras: krem terang → gelap transparan */
body.dark-mode .calc-panel #fitrahJiwa,
body.dark-mode .calc-panel #hargaBanjar,
body.dark-mode .calc-panel #hargaLain,
body.dark-mode .calc-panel #namaBerasLain {
    background-color: rgba(255, 255, 255, 0.10) !important;
    border-color: rgba(255, 255, 255, 0.18) !important;
    color: #ffffff !important;
}

/* Tombol Beras Banjar (dipilih) → hijau #5D8736 */
body.dark-mode .calc-panel input[name="beras"][value="banjar"]:checked + div {
    background-color: #5D8736 !important;
    border-color: #5D8736 !important;
    color: #ffffff !important;
}

/* Tombol Beras Lain (dipilih) → gelap #1E293B */
body.dark-mode .calc-panel input[name="beras"][value="lain"]:checked + div {
    background-color: #1E293B !important;
    border-color: rgba(255, 255, 255, 0.25) !important;
    color: #ffffff !important;
}

/* Tombol beras (belum dipilih) → gelap transparan */
body.dark-mode .calc-panel label:has(input[name="beras"]) > div {
    background-color: rgba(255, 255, 255, 0.08) !important;
    border-color: rgba(255, 255, 255, 0.16) !important;
    color: #f1f5f9 !important;
}

/* Kotak info bawah (sumber perhitungan) di dalam hasil → gelap transparan spt publik */
body.dark-mode .calc-panel div.bg-olive .rounded-xl.bg-white {
    background-color: rgba(255, 255, 255, 0.07) !important;
    border: 1px solid rgba(255, 255, 255, 0.14) !important;
    color: #f1f5f9 !important;
}
</style>
@endsection

@section('content')

@php $csrf = csrf_token(); @endphp

{{-- ============================================================ --}}
{{--  TAB BAR --}}
{{-- ============================================================ --}}
<div class="flex flex-wrap gap-2 mb-5">
    <button data-tab="fitrah" class="calc-tab bg-olive text-white px-4 py-2.5 rounded-full text-xs lg:text-sm font-bold shadow transition active:scale-95"><i class="fa-solid fa-wheat-awn mr-2"></i>{{ __('Fitrah') }}</button>
    <button data-tab="maal" class="calc-tab bg-white border border-cream3 text-olive px-4 py-2.5 rounded-full text-xs lg:text-sm font-bold shadow-sm transition active:scale-95"><i class="fa-solid fa-coins mr-2"></i>{{ __('Maal') }}</button>
    <button data-tab="fidyah" class="calc-tab bg-white border border-cream3 text-olive px-4 py-2.5 rounded-full text-xs lg:text-sm font-bold shadow-sm transition active:scale-95"><i class="fa-solid fa-utensils mr-2"></i>{{ __('Fidyah') }}</button>
    <button data-tab="penghasilan" class="calc-tab bg-white border border-cream3 text-olive px-4 py-2.5 rounded-full text-xs lg:text-sm font-bold shadow-sm transition active:scale-95"><i class="fa-solid fa-money-bill-trend-up mr-2"></i>{{ __('Penghasilan') }}</button>
    <button data-tab="pertanian" class="calc-tab bg-white border border-cream3 text-olive px-4 py-2.5 rounded-full text-xs lg:text-sm font-bold shadow-sm transition active:scale-95"><i class="fa-solid fa-seedling mr-2"></i>{{ __('Pertanian') }}</button>
    <button data-tab="perdagangan" class="calc-tab bg-white border border-cream3 text-olive px-4 py-2.5 rounded-full text-xs lg:text-sm font-bold shadow-sm transition active:scale-95"><i class="fa-solid fa-store mr-2"></i>{{ __('Perdagangan') }}</button>
    <button data-tab="wariq" class="calc-tab bg-white border border-cream3 text-olive px-4 py-2.5 rounded-full text-xs lg:text-sm font-bold shadow-sm transition active:scale-95"><i class="fa-solid fa-scale-balanced mr-2"></i>{{ __('Waris') }}</button>
</div>

{{-- ============================================================ --}}
{{--  TAB: ZAKAT FITRAH --}}
{{-- ============================================================ --}}
<div id="calc-panel-fitrah" class="calc-panel">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    {{-- FORM --}}
    <div class="bg-white/90 backdrop-blur-md rounded-[24px] border border-cream3 p-5 lg:p-6 shadow-xl">
        <h2 class="font-extrabold text-oliveDark flex items-center gap-2 text-base"><i class="fa-solid fa-wheat-awn text-olive"></i> {{ __('Zakat Fitrah') }}</h2>
        <p class="text-xs text-olive/70 mt-1">{{ __('Wajib bagi setiap jiwa muslim menjelang Idul Fitri. Besaran: 2,5 kg beras (±3,5 liter) per jiwa.') }}</p>

        <label class="block mt-5 text-xs font-bold text-oliveDark uppercase tracking-wider">{{ __('Jumlah Jiwa') }}</label>
        <div class="mt-2 flex items-center gap-3">
            <button type="button" data-adjust="fitrahJiwa" data-dir="-1" class="w-10 h-10 rounded-full bg-cream2 border border-cream3 text-olive font-bold flex items-center justify-center hover:bg-cream3 transition"><i class="fa-solid fa-minus text-xs"></i></button>
            <input id="fitrahJiwa" type="number" min="1" value="1" class="flex-1 border border-cream3 rounded-full px-4 py-2 text-center font-black text-oliveDark text-base bg-cream2">
            <button type="button" data-adjust="fitrahJiwa" data-dir="1" class="w-10 h-10 rounded-full bg-olive text-white font-bold flex items-center justify-center hover:bg-olive2 transition"><i class="fa-solid fa-plus text-xs"></i></button>
        </div>

        <label class="block mt-5 text-xs font-bold text-oliveDark uppercase tracking-wider">{{ __('Jenis Beras') }}</label>
        <div class="mt-2 grid grid-cols-2 gap-2">
            <label class="cursor-pointer">
                <input type="radio" name="beras" value="banjar" checked class="peer sr-only">
                <div class="peer-checked:bg-olive peer-checked:text-white peer-checked:border-olive bg-cream2 border border-cream3 rounded-2xl p-3 text-center transition shadow-sm">
                    <div class="text-xs font-extrabold">{{ __('Beras Banjar') }}</div>
                    <div class="text-[10px] opacity-80">{{ __('Premium lokal') }}</div>
                    <div class="text-xs mt-1 font-bold">Rp {{ number_format($beras ?? 16000,0,',','.') }} / kg</div>
                </div>
            </label>
            <label class="cursor-pointer">
                <input type="radio" name="beras" value="lain" class="peer sr-only">
                <div class="peer-checked:bg-olive peer-checked:text-white peer-checked:border-olive bg-cream2 border border-cream3 rounded-2xl p-3 text-center transition shadow-sm">
                    <div class="text-xs font-extrabold">{{ __('Beras Lain') }}</div>
                    <div class="text-[10px] opacity-80">{{ __('Atur harga sendiri') }}</div>
                    <div class="text-xs mt-1 font-bold">Rp <span id="berasLainHarga">14.000</span> / kg</div>
                </div>
            </label>
        </div>

        <div id="hargaBanjarBox" class="mt-4">
            <label class="text-xs font-bold text-oliveDark">{{ __('Harga Beras Banjar (per kg)') }}</label>
            <div class="mt-1 flex items-center gap-2">
                <span class="text-xs font-bold text-olive">Rp</span>
                <input id="hargaBanjar" type="text" data-money value="{{ number_format($beras ?? 16000,0,'','') }}" class="flex-1 border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 font-bold">
            </div>
        </div>
        <div id="hargaLainBox" class="mt-4 hidden">
            <label class="text-xs font-bold text-oliveDark">{{ __('Harga Beras Lain (per kg)') }}</label>
            <div class="mt-1 flex items-center gap-2">
                <span class="text-xs font-bold text-olive">Rp</span>
                <input id="hargaLain" type="text" data-money value="14.000" class="flex-1 border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 font-bold">
            </div>
            <input id="namaBerasLain" placeholder="{{ __('Nama beras (opsional)') }}" class="mt-2 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2">
        </div>

        <div class="mt-4 bg-cream2/70 border border-cream3 rounded-2xl p-4 text-xs text-oliveDark leading-relaxed">
            <div class="font-extrabold text-olive flex items-center gap-2"><i class="fa-solid fa-book-open"></i> {{ __('Cara pakai:') }}</div>
            <p class="mt-1">{{ __('Atur jumlah jiwa, pilih jenis beras, dan sesuaikan harga per kg. Hasil berubah otomatis. Boleh setor dalam bentuk beras atau uang (sesuai harga beras lokal).') }}</p>
        </div>
        <button type="button" data-save-calc="zakat_fitrah" class="mt-5 w-full bg-olive text-white font-bold py-3 rounded-full hover:bg-olive2 transition text-sm shadow-md btn-press"><i class="fa-solid fa-floppy-disk mr-2"></i>{{ __('Simpan ke Riwayat') }}</button>
    </div>

    {{-- HASIL --}}
    <div class="bg-olive rounded-[24px] p-6 text-white shadow-xl flex flex-col justify-between">
        <div>
            <div class="text-[10px] tracking-[0.18em] font-extrabold text-earth uppercase">{{ __('HASIL PERHITUNGAN') }}</div>
            <h3 class="font-black text-2xl mt-1">{{ __('Zakat Fitrah') }}</h3>
            <div class="mt-4 bg-white text-oliveDark rounded-2xl p-4 shadow-inner">
                <div class="grid grid-cols-2 gap-3 text-center">
                    <div class="bg-cream2 rounded-xl p-3">
                        <div class="text-[10px] text-olive/70 font-semibold">{{ __('Total Beras') }}</div>
                        <div id="fitrahBeras" class="font-black text-olive text-lg">2,5 kg</div>
                        <div id="fitrahLiter" class="text-[10px] text-olive/60">≈ 3,5 liter</div>
                    </div>
                    <div class="bg-cream2 rounded-xl p-3">
                        <div class="text-[10px] text-olive/70 font-semibold">{{ __('Jiwa') }}</div>
                        <div id="fitrahJiwaOut" class="font-black text-olive text-lg">1</div>
                        <div class="text-[10px] text-olive/60">{{ __('orang') }}</div>
                    </div>
                </div>
                <div class="mt-3 bg-olive text-white rounded-xl p-3.5 text-center shadow-md">
                    <div class="text-[10px] text-cream/80 font-medium">{{ __('Setara Uang') }}</div>
                    <div id="fitrahRupiah" class="font-black text-xl">Rp 40.000</div>
                    <div id="fitrahJenisLabel" class="text-[10px] text-cream/80 mt-0.5">Beras Banjar • Rp{{ number_format($beras ?? 16000,0,',','.') }}/kg</div>
                </div>
                <div id="fitrahRincian" class="mt-3 text-[11px] text-olive/70 leading-relaxed font-medium"></div>
                </div>

                <div class="mt-4 rounded-xl bg-white text-oliveDark p-4 shadow-inner">
                <div class="font-bold text-olive flex items-center gap-1.5 text-[11px]"><i class="fa-solid fa-book"></i> {{ __('Sumber perhitungan') }}</div>
                <ul class="mt-1 list-disc list-inside space-y-0.5 text-[11px] leading-relaxed">
                <li>{{ __('QS. Al-Baqarah {184 (kewajiban fidyah & pembayaran fitrah)') }}
                <li>{{ __("Hadits riwayat Muslim: 1 sha' (±2,5 kg) makanan pokok per jiwa") }}
                <li>{{ __('Fatwa & modul BAZNAS:') }} <a href="https://baznas.go.id" target="_blank" rel="noopener" class="text-olive underline font-semibold">baznas.go.id</a>
                </ul>
                </div>
                </div>
                <p class="text-[11px] text-cream/70 mt-4"><i class="fa-solid fa-clock mr-1"></i> {{ __('Waktu utama: akhir Ramadhan hingga sebelum shalat Id.') }}</p>
    </div>
</div>
</div>

{{-- ============================================================ --}}
{{--  TAB: ZAKAT MAAL --}}
{{-- ============================================================ --}}
<div id="calc-panel-maal" class="calc-panel hidden">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="bg-white/90 backdrop-blur-md rounded-[24px] border border-cream3 p-5 lg:p-6 shadow-xl">
        <h2 class="font-extrabold text-oliveDark flex items-center gap-2 text-base"><i class="fa-solid fa-coins text-olive"></i> {{ __('Zakat Maal (Harta)') }}</h2>
        <p class="text-xs text-olive/70 mt-1">{{ __('2,5% dari harta yang telah mencapai nisab (85 gr emas) dan haul 1 tahun.') }}</p>

        <div class="mt-4 p-3.5 rounded-2xl border-2 border-gold/50 bg-gold/10">
            <label class="block text-xs font-extrabold text-oliveDark mb-1">
                <i class="fa-solid fa-ring mr-1 text-amber-500"></i> {{ __('Emas Milik Pribadi — Hitung Otomatis ke Rupiah') }}
            </label>
            <div class="flex items-center gap-2">
                <input id="gramEmasInput" type="number" min="0" step="0.1" value="100" class="w-full min-w-0 border border-cream3 rounded-full px-3.5 py-2 text-xs font-bold bg-cream2">
                <span class="text-[10px] text-olive/60 shrink-0">gram</span>
            </div>
            <div id="emasKonsiBox" class="mt-2.5 rounded-xl bg-cream2 border border-cream3 p-3">
                <div class="text-[10px] text-olive/70 font-semibold uppercase tracking-wider">{{ __('Nilai Emas Anda (otomatis, tanpa tombol)') }}</div>
                <div class="flex items-baseline gap-2 flex-wrap mt-1">
                    <span class="text-sm font-black text-oliveDark" id="emasKonsiTotal">Rp 130.000.000</span>
                    <span class="text-[10px] text-olive/60">= <span id="emasKonsiGramLabel">100</span> gr × <span id="emasKonsiHarga">Rp 1.300.000</span>/gr</span>
                </div>
                <div class="text-[10px] text-olive/70 mt-1.5 leading-relaxed">
                    {{ __('Nilai ini otomatis masuk ke kolom') }} <b>"{{ __('Total Harta') }}"</b> {{ __('di atas. Ubah gram atau harga emas → nilai & zakat-nya langsung terhitung. Cek status wajib di panel hasil (kanan).') }}
                </div>
            </div>
            <div class="text-[10px] text-olive/60 mt-2">
                <i class="fa-solid fa-circle-info mr-1"></i> {{ __('Nisab BAZNAS 2026:') }} <b>{{ __('85 gr emas') }}</b> {{ __('Gram ≥ 85 →') }} <b>{{ __('Wajib Zakat') }}</b> {{ __('(2,5%).') }}
            </div>
        </div>

        <label class="block mt-4 text-xs font-bold text-oliveDark">{{ __('Harga Emas per gram (Rp)') }}</label>
        <div class="mt-1.5 flex items-center gap-2">
            <span class="text-xs font-bold text-olive shrink-0">Rp</span>
            <input id="maalEmas" type="text" data-money value="{{ number_format(1300000,0,'','.') }}" class="flex-1 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 font-bold">
            <span class="text-[10px] text-olive/60 shrink-0">/gram</span>
        </div>

        {{-- ===== ACUAN KALENDER HIJRIAH: HAUL ===== --}}
        <div class="mt-4 rounded-2xl border border-gold/40 bg-gold/10 p-3.5">
            <label class="block text-xs font-extrabold text-oliveDark">
                <i class="fa-solid fa-calendar-days mr-1 text-amber-500"></i>
                {{ __('Tanggal Mulai Kepemilikan Harta (Haul)') }}
            </label>
            <input id="maalHaulStart" type="date" onclick="this.showPicker && this.showPicker()"
                   class="mt-1.5 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 outline-none">
            <div id="maalHaulInfo" class="mt-2 text-[11px] leading-relaxed text-oliveDark"></div>
        </div>

        <label class="block mt-4 text-xs font-bold text-oliveDark">{{ __('Sudah haul 1 tahun?') }}</label>
        <div class="mt-2 flex gap-2">
            <label class="flex-1 cursor-pointer"><input type="radio" name="haul" value="ya" checked class="peer sr-only"><div class="peer-checked:bg-olive peer-checked:text-white bg-cream2 border border-cream3 rounded-full py-2 text-center text-xs font-bold">{{ __('Ya') }}</div></label>
            <label class="flex-1 cursor-pointer"><input type="radio" name="haul" value="belum" class="peer sr-only"><div class="peer-checked:bg-olive peer-checked:text-white bg-cream2 border border-cream3 rounded-full py-2 text-center text-xs font-bold">{{ __('Belum') }}</div></label>
        </div>

        <div class="mt-5 pt-4 border-t border-cream3">
            <label class="block text-xs font-extrabold text-oliveDark">{{ __('Total Harta (Rp)') }}</label>
            <input id="maalHarta" type="text" data-money value="{{ number_format(130000000,0,'','.') }}" class="mt-1.5 w-full border-2 border-olive/40 rounded-full px-4 py-2.5 text-sm bg-cream2 font-black text-oliveDark">
            <p class="text-[10px] text-olive/60 mt-1">
                <i class="fa-solid fa-circle-info mr-1"></i> {{ __('Otomatis terisi dari gram emas di atas. Bisa juga diketik manual untuk menambah tabungan, deposito, atau harta lain.') }}
            </p>
        </div>
        <button type="button" data-save-calc="zakat_maal" class="mt-5 w-full bg-olive text-white font-bold py-3 rounded-full hover:bg-olive2 transition text-sm shadow-md btn-press"><i class="fa-solid fa-floppy-disk mr-2"></i>Simpan ke Riwayat</button>
    </div>

    <div class="bg-olive rounded-[24px] p-6 text-white shadow-xl flex flex-col justify-between">
        <div>
            <div class="text-[10px] tracking-[0.18em] font-extrabold text-earth uppercase">{{ __('HASIL ZAKAT MAAL') }}</div>
            <div class="mt-4 bg-white text-oliveDark rounded-2xl p-4 shadow-inner">
                <div class="flex justify-between text-xs font-medium"><span class="text-olive/70">{{ __('Nisab (85 gr)') }}</span><span id="maalNisab" class="font-bold">Rp 110.500.000</span></div>
                <div class="flex justify-between text-xs font-medium mt-2"><span class="text-olive/70">{{ __('Harta Anda') }}</span><span id="maalHartaOut" class="font-bold">Rp 100.000.000</span></div>
                <div class="mt-3 bg-cream2 rounded-xl p-3 text-center">
                    <div class="text-[10px] text-olive/70">{{ __('Status') }}</div>
                    <div id="maalStatus" class="font-extrabold text-olive text-sm">{{ __('Belum wajib zakat') }}</div>
                    <div id="maalKet" class="text-[10px] text-olive/60 mt-0.5"></div>
                </div>
                <div class="mt-4 bg-olive text-white rounded-xl p-3.5 text-center shadow-md">
                    <div class="text-[10px] text-cream/80">{{ __('Zakat yang harus dibayar (2,5%)') }}</div>
                    <div id="maalZakat" class="font-black text-xl">Rp 3.250.000</div>
                    <div id="maalZakatGram" class="text-[10px] text-cream/80 mt-0.5">Setara 2,5 gram emas</div>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-white text-oliveDark p-4 shadow-inner">
                <div class="font-bold text-olive flex items-center gap-1.5 text-[11px]"><i class="fa-solid fa-book"></i> {{ __('Sumber perhitungan') }}</div>
                <ul class="mt-1 list-disc list-inside space-y-0.5 text-[11px] leading-relaxed">
                    <li>{{ __('QS. At-Taubah:103 (kewajiban zakat harta)') }}
                    <li>{{ __('Hadits riwayat Bukhari-Muslim: tidak ada zakat < 5 wasaq / nisab 85 gr emas') }}
                    <li>{{ __('Fatwa & modul BAZNAS:') }} <a href="https://baznas.go.id" target="_blank" rel="noopener" class="text-olive underline font-semibold">baznas.go.id</a>
                </ul>
            </div>
        </div>
    </div>
</div>
</div>

{{-- ============================================================ --}}
{{--  TAB: FIDYAH --}}
{{-- ============================================================ --}}
<div id="calc-panel-fidyah" class="calc-panel hidden">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="bg-white/90 backdrop-blur-md rounded-[24px] border border-cream3 p-5 lg:p-6 shadow-xl">
        <h2 class="font-extrabold text-oliveDark flex items-center gap-2 text-base"><i class="fa-solid fa-utensils text-olive"></i> {{ __('Fidyah Puasa') }}</h2>
        <p class="text-xs text-olive/70 mt-1">{{ __('Bagi yang tidak mampu berpuasa (sakit menahun, lansia). 1 hari = 1 mud (±0,75 kg beras) atau 1 porsi makan.') }}</p>

        <label class="block mt-5 text-xs font-bold text-oliveDark">{{ __('Jumlah hari yang ditinggalkan') }}</label>
        <div class="mt-2 flex items-center gap-3">
            <button type="button" data-adjust="fidyahHari" data-dir="-1" class="w-10 h-10 rounded-full bg-cream2 border border-cream3 text-olive font-bold flex items-center justify-center hover:bg-cream3 transition"><i class="fa-solid fa-minus text-xs"></i></button>
            <input id="fidyahHari" type="number" min="1" value="7" class="flex-1 border border-cream3 rounded-full px-4 py-2 text-center font-black text-oliveDark text-base bg-cream2">
            <button type="button" data-adjust="fidyahHari" data-dir="1" class="w-10 h-10 rounded-full bg-olive text-white font-bold flex items-center justify-center hover:bg-olive2 transition"><i class="fa-solid fa-plus text-xs"></i></button>
        </div>

        <label class="block mt-4 text-xs font-bold text-oliveDark">{{ __('Harga 1 porsi makan (Rp)') }}</label>
        <input id="fidyahHarga" type="text" data-money value="{{ number_format(45000,0,'','.') }}" class="mt-1.5 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 font-bold">

        <div class="mt-4 bg-cream2/70 border border-cream3 rounded-2xl p-4 text-xs text-oliveDark leading-relaxed">
            <div class="font-extrabold text-olive flex items-center gap-2"><i class="fa-solid fa-book-open"></i> {{ __('Cara pakai:') }}</div>
            <p class="mt-1">{{ __('Isi jumlah hari puasa yang ditinggalkan & harga 1 porsi makan. Total fidyah otomatis terhitung. Boleh disalurkan berupa uang, beras (±0,75 kg/hari), atau makanan siap saji.') }}</p>
        </div>
        <button type="button" data-save-calc="fidyah" class="mt-5 w-full bg-olive text-white font-bold py-3 rounded-full hover:bg-olive2 transition text-sm shadow-md btn-press"><i class="fa-solid fa-floppy-disk mr-2"></i>Simpan ke Riwayat</button>
    </div>

    <div class="bg-olive rounded-[24px] p-6 text-white shadow-xl flex flex-col justify-between">
        <div>
            <div class="text-[10px] tracking-[0.18em] font-extrabold text-earth uppercase">{{ __('HASIL FIDYAH') }}</div>
            <div class="mt-4 bg-white text-oliveDark rounded-2xl p-4 shadow-inner">
                <div class="grid grid-cols-2 gap-3 text-center">
                    <div class="bg-cream2 rounded-xl p-3"><div class="text-[10px] text-olive/70">{{ __('Hari') }}</div><div id="fidyahHariOut" class="font-black text-olive text-lg">7</div><div class="text-[10px] text-olive/60">{{ __('hari') }}</div></div>
                    <div class="bg-cream2 rounded-xl p-3"><div class="text-[10px] text-olive/70">{{ __('Per hari') }}</div><div id="fidyahPerHari" class="font-bold text-olive text-xs">Rp 45.000</div><div class="text-[10px] text-olive/60">{{ __('1 porsi') }}</div></div>
                </div>
                <div class="mt-4 bg-olive text-white rounded-xl p-3.5 text-center shadow-md">
                    <div class="text-[10px] text-cream/80">{{ __('Total Fidyah') }}</div>
                    <div id="fidyahTotal" class="font-black text-xl">Rp 315.000</div>
                    <div id="fidyahBerasOut" class="text-[10px] text-cream/80 mt-0.5"></div>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-white text-oliveDark p-4 shadow-inner">
                <div class="font-bold text-olive flex items-center gap-1.5 text-[11px]"><i class="fa-solid fa-book"></i> {{ __('Sumber perhitungan') }}</div>
                <ul class="mt-1 list-disc list-inside space-y-0.5 text-[11px] leading-relaxed">
                    <li>{{ __('QS. Al-Baqarah:184 (fidyah pengganti puasa)') }}
                    <li>{{ __('Modul BAZNAS:') }} <a href="https://baznas.go.id" target="_blank" rel="noopener" class="text-olive underline font-semibold">baznas.go.id</a>
                </ul>
            </div>
        </div>
    </div>
</div>
</div>

{{-- ============================================================ --}}
{{--  TAB: ZAKAT PENGHASILAN --}}
{{-- ============================================================ --}}
<div id="calc-panel-penghasilan" class="calc-panel hidden">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="bg-white/90 backdrop-blur-md rounded-[24px] border border-cream3 p-5 lg:p-6 shadow-xl">
        <h2 class="font-extrabold text-oliveDark flex items-center gap-2 text-base"><i class="fa-solid fa-money-bill-trend-up text-olive"></i> {{ __('Zakat Penghasilan') }}</h2>
        <p class="text-xs text-olive/70 mt-1">{{ __('2,5% dari penghasilan bulanan (gaji, honor, dll). Nisab: Rp 7.640.144/bulan (BAZNAS 2026, setara 85 gr emas). Disetorkan setiap bulan.') }}</p>

        <label class="block mt-5 text-xs font-bold text-oliveDark">{{ __('Penghasilan per Bulan (Rp)') }}</label>
        <input id="penghasilanBulan" type="text" data-money value="" placeholder="{{ __('cth: 8500000') }}" class="mt-1.5 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 font-bold">
        <p class="text-[10px] text-olive/50 mt-1"> {{ __('Ketik angka biasa — akan otomatis dipisah ribuan.') }}</p>

        <div class="mt-4 bg-cream2/70 border border-cream3 rounded-2xl p-4 text-xs text-oliveDark leading-relaxed">
            <div class="font-extrabold text-olive flex items-center gap-2"><i class="fa-solid fa-book-open"></i> {{ __('Cara pakai:') }}</div>
            <p class="mt-1">{{ __('Isi penghasilan bersih per bulan (Rp). Wajib zakat jika penghasilan ≥') }} <b>{{ __('Rp 7.640.144/bulan') }}</b>{{ __('. Zakat = 2,5% dari penghasilan per bulan, dibayarkan langsung setiap bulan tanpa menunggu haul.') }}</p>
        </div>
        <button type="button" data-calc-type="zakat_penghasilan" data-save-calc="zakat_penghasilan" class="mt-5 w-full bg-olive text-white font-bold py-3 rounded-full hover:bg-olive2 transition text-sm shadow-md btn-press"><i class="fa-solid fa-floppy-disk mr-2"></i>{{ __('Simpan ke Riwayat') }}</button>
    </div>

    <div class="bg-olive rounded-[24px] p-6 text-white shadow-xl flex flex-col justify-between">
        <div>
            <div class="text-[10px] tracking-[0.18em] font-extrabold text-earth uppercase">{{ __('HASIL ZAKAT PENGHASILAN') }}</div>
            <div class="mt-4 bg-white text-oliveDark rounded-2xl p-4 shadow-inner">
                <div class="flex justify-between text-xs font-medium"><span class="text-olive/70">{{ __('Nisab / bulan') }}</span><span class="font-bold">Rp 7.640.144</span></div>
                <div class="flex justify-between text-xs font-medium mt-2"><span class="text-olive/70">{{ __('Penghasilan Anda') }}</span><span id="penghasilanOut" class="font-bold">Rp 0</span></div>
                <div class="mt-3 bg-cream2 rounded-xl p-3 text-center">
                    <div class="text-[10px] text-olive/70">{{ __('Status') }}</div>
                    <div id="penghasilanStatus" class="font-extrabold text-amber-600 text-sm">{{ __('Belum wajib') }}</div>
                    <div id="penghasilanKet" class="text-[10px] text-olive/60 mt-0.5"></div>
                </div>
                <div class="mt-4 bg-olive text-white rounded-xl p-3.5 text-center shadow-md">
                    <div class="text-[10px] text-cream/80">{{ __('Zakat / Bulan') }}</div>
                    <div id="penghasilanZakat" class="font-black text-xl">Rp 0</div>
                    <div id="penghasilanTahunan" class="text-[10px] text-cream/80 mt-0.5">{{ __('/ tahun: Rp 0') }}</div>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-white text-oliveDark p-4 shadow-inner">
                <div class="font-bold text-olive flex items-center gap-1.5 text-[11px]"><i class="fa-solid fa-book"></i> {{ __('Sumber perhitungan') }}</div>
                <ul class="mt-1 list-disc list-inside space-y-0.5 text-[11px] leading-relaxed">
                    <li>{{ __('Fatwa MUI No. 3/2003 & modul BAZNAS (zakat penghasilan)') }}
                    <li>{{ __('Nisab = nilai 85 gr emas, kadar 2,5%') }}
                    <li>{{ __('Fatwa MUI:') }} <a href="https://mui.or.id" target="_blank" rel="noopener" class="text-olive underline font-semibold">mui.or.id</a> {{ __('· BAZNAS:') }} <a href="https://baznas.go.id" target="_blank" rel="noopener" class="text-olive underline font-semibold">baznas.go.id</a>
                </ul>
            </div>
        </div>
    </div>
</div>
</div>

{{-- ============================================================ --}}
{{--  TAB: ZAKAT PERTANIAN --}}
{{-- ============================================================ --}}
<div id="calc-panel-pertanian" class="calc-panel hidden">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="bg-white/90 backdrop-blur-md rounded-[24px] border border-cream3 p-5 lg:p-6 shadow-xl">
        <h2 class="font-extrabold text-oliveDark flex items-center gap-2 text-base"><i class="fa-solid fa-seedling text-olive"></i> {{ __('Zakat Pertanian') }}</h2>
        <p class="text-xs text-olive/70 mt-1">{{ __('Dihitung dari hasil panen yang mencapai nisab. Kadar: tanpa irigasi/air hujan 10%, gabungan 7,5%, dengan irigasi 5%.') }}</p>

        <label class="block mt-5 text-xs font-bold text-oliveDark">{{ __('Hasil Panen (kg)') }}</label>
        <input id="pertanianPanen" type="text" data-money value="" placeholder="{{ __('cth: 1500') }}" class="mt-1.5 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 font-bold">

        <label class="block mt-4 text-xs font-bold text-oliveDark">{{ __('Sistem Pengairan') }}</label>
        <div class="mt-2 grid grid-cols-1 sm:grid-cols-3 gap-2">
            <label class="flex-1 cursor-pointer"><input type="radio" name="irigasi" value="tidak" checked class="peer sr-only"><div class="peer-checked:bg-olive peer-checked:text-white bg-cream2 border border-cream3 rounded-full py-2 text-center text-xs font-bold">{{ __('Tanpa Irigasi / Air Hujan (10%)') }}</div></label>
            <label class="flex-1 cursor-pointer"><input type="radio" name="irigasi" value="gabungan" class="peer sr-only"><div class="peer-checked:bg-olive peer-checked:text-white bg-cream2 border border-cream3 rounded-full py-2 text-center text-xs font-bold">{{ __('Gabungan (7,5%)') }}</div></label>
            <label class="flex-1 cursor-pointer"><input type="radio" name="irigasi" value="ada" class="peer sr-only"><div class="peer-checked:bg-olive peer-checked:text-white bg-cream2 border border-cream3 rounded-full py-2 text-center text-xs font-bold">{{ __('Dengan Irigasi (5%)') }}</div></label>
        </div>

        <div class="mt-4 bg-cream2/70 border border-cream3 rounded-2xl p-4 text-xs text-oliveDark leading-relaxed">
            <div class="font-extrabold text-olive flex items-center gap-2"><i class="fa-solid fa-book-open"></i> {{ __('Cara pakai:') }}</div>
            <p class="mt-1">{{ __('Isi total hasil panen dalam kg. Pilih sistem pengairan:') }} <b>{{ __('Tanpa Irigasi/Air Hujan') }}</b> {{ __('= 10%,') }} <b>{{ __('Gabungan') }}</b> {{ __('= 7,5%,') }} <b>{{ __('Dengan Irigasi') }}</b> {{ __('= 5%. Wajib jika panen ≥ nisab 960 kg (15,24 kuintal).') }}</p>
        </div>
        <button type="button" data-calc-type="zakat_pertanian" data-save-calc="zakat_pertanian" class="mt-5 w-full bg-olive text-white font-bold py-3 rounded-full hover:bg-olive2 transition text-sm shadow-md btn-press"><i class="fa-solid fa-floppy-disk mr-2"></i>{{ __('Simpan ke Riwayat') }}</button>
    </div>

    <div class="bg-olive rounded-[24px] p-6 text-white shadow-xl flex flex-col justify-between">
        <div>
            <div class="text-[10px] tracking-[0.18em] font-extrabold text-earth uppercase">{{ __('HASIL ZAKAT PERTANIAN') }}</div>
            <div class="mt-4 bg-white text-oliveDark rounded-2xl p-4 shadow-inner">
                <div class="flex justify-between text-xs font-medium"><span class="text-olive/70">{{ __('Nisab') }}</span><span id="pertanianNisab" class="font-bold">1.000 kg</span></div>
                <div class="flex justify-between text-xs font-medium mt-2"><span class="text-olive/70">{{ __('Hasil Panen') }}</span><span id="pertanianPanenOut" class="font-bold">0 kg</span></div>
                <div class="mt-3 bg-cream2 rounded-xl p-3 text-center">
                    <div class="text-[10px] text-olive/70">{{ __('Status') }}</div>
                    <div id="pertanianStatus" class="font-extrabold text-amber-600 text-sm">{{ __('Belum wajib') }}</div>
                    <div id="pertanianKet" class="text-[10px] text-olive/60 mt-0.5"></div>
                </div>
                <div class="mt-4 bg-olive text-white rounded-xl p-3.5 text-center shadow-md">
                    <div class="text-[10px] text-cream/80">{{ __('Zakat (kg beras)') }}</div>
                    <div id="pertanianZakat" class="font-black text-xl">0 kg</div>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-white text-oliveDark p-4 shadow-inner">
                <div class="font-bold text-olive flex items-center gap-1.5 text-[11px]"><i class="fa-solid fa-book"></i> {{ __('Sumber perhitungan') }}</div>
                <ul class="mt-1 list-disc list-inside space-y-0.5 text-[11px] leading-relaxed">
                    <li>{{ __("QS. Al-An'am:141 & Hadits riwayat Bukhari-Muslim: zakat pertanian saat panen") }}
                    <li>{{ __('Nisab 653 kg beras (5 wasaq); kadar 10% (tadah hujan) / 7,5% (gabungan) / 5% (irigasi)') }}</li>
                    <li>{{ __('Fatwa MUI & modul BAZNAS:') }} <a href="https://mui.or.id" target="_blank" rel="noopener" class="text-olive underline font-semibold">mui.or.id</a> · <a href="https://baznas.go.id" target="_blank" rel="noopener" class="text-olive underline font-semibold">baznas.go.id</a>
                </ul>
            </div>
        </div>
    </div>
</div>
</div>

{{-- ============================================================ --}}
{{--  TAB: ZAKAT PERDAGANGAN --}}
{{-- ============================================================ --}}
<div id="calc-panel-perdagangan" class="calc-panel hidden">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="bg-white/90 backdrop-blur-md rounded-[24px] border border-cream3 p-5 lg:p-6 shadow-xl">
        <h2 class="font-extrabold text-oliveDark flex items-center gap-2 text-base"><i class="fa-solid fa-store text-olive"></i> {{ __('Zakat Perdagangan') }}</h2>
        <p class="text-xs text-olive/70 mt-1">{{ __('Untuk pedagang. Total harta = modal + piutang + persediaan − utang. Nisab 85 gr emas, zakat 2,5% bila mencapai nisab & haul 1 tahun.') }}</p>

        <label class="block mt-4 text-xs font-bold text-oliveDark">{{ __('Modal (Rp)') }}</label>
        <input id="dagModal" type="text" data-money value="" placeholder="{{ __('cth: 50000000') }}" class="mt-1.5 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 font-bold">

        <div class="grid grid-cols-2 gap-3 mt-3">
            <div>
                <label class="text-xs font-bold text-oliveDark">{{ __('Piutang (Rp)') }}</label>
                <input id="dagPiutang" type="text" data-money value="0" class="mt-1.5 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 font-bold">
            </div>
            <div>
                <label class="text-xs font-bold text-oliveDark">{{ __('Persediaan (Rp)') }}</label>
                <input id="dagPersediaan" type="text" data-money value="0" class="mt-1.5 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 font-bold">
            </div>
        </div>

        <label class="block mt-3 text-xs font-bold text-oliveDark">{{ __('Utang (Rp)') }}</label>
        <input id="dagUtang" type="text" data-money value="0" class="mt-1.5 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 font-bold">

        <label class="block mt-3 text-xs font-bold text-oliveDark">{{ __('Harga Emas / gr (Rp)') }}</label>
        <input id="dagEmas" type="text" data-money value="{{ $hargaEmas ?? 1300000 }}" class="mt-1.5 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 font-bold">

        <div class="mt-4 rounded-2xl border border-gold/40 bg-gold/10 p-3.5">
            <label class="block text-xs font-extrabold text-oliveDark">
                <i class="fa-solid fa-calendar-days mr-1 text-amber-500"></i>
                {{ __('Tanggal Mulai Kepemilikan Harta (Haul)') }}
            </label>
            <input id="dagHaulStart" type="date" onclick="this.showPicker && this.showPicker()"
                   class="mt-1.5 w-full border border-cream3 rounded-full px-4 py-2 text-xs bg-cream2 outline-none">
            <div id="dagHaulInfo" class="mt-2 text-[11px] leading-relaxed text-oliveDark"></div>
        </div>

        <label class="flex items-center gap-2 text-xs font-semibold mt-3"><input type="checkbox" id="dagHaul" checked class="accent-olive"> {{ __('Sudah genap haul 1 tahun') }}</label>

        <div class="mt-4 bg-cream2/70 border border-cream3 rounded-2xl p-4 text-xs text-oliveDark leading-relaxed">
            <div class="font-extrabold text-olive flex items-center gap-2"><i class="fa-solid fa-book-open"></i> {{ __('Cara pakai:') }}</div>
            <p class="mt-1">{{ __('Masukkan total modal dagang, kurangi utang. Zakat 2,5% hanya jika harta bersih ≥ nisab (85 gr emas) & sudah haul 1 tahun.') }}</p>
        </div>
        <button type="button" data-calc-type="zakat_perdagangan" data-save-calc="zakat_perdagangan" class="mt-5 w-full bg-olive text-white font-bold py-3 rounded-full hover:bg-olive2 transition text-sm shadow-md btn-press"><i class="fa-solid fa-floppy-disk mr-2"></i>{{ __('Simpan ke Riwayat') }}</button>
    </div>

    <div class="bg-olive rounded-[24px] p-6 text-white shadow-xl flex flex-col justify-between">
        <div>
            <div class="text-[10px] tracking-[0.18em] font-extrabold text-earth uppercase">{{ __('HASIL ZAKAT PERDAGANGAN') }}</div>
            <div class="mt-4 bg-white text-oliveDark rounded-2xl p-4 shadow-inner">
                <div class="flex justify-between text-xs font-medium"><span class="text-olive/70">{{ __('Nisab (85 gr emas)') }}</span><span id="dagNisab" class="font-bold">Rp 0</span></div>
                <div class="flex justify-between text-xs font-medium mt-2"><span class="text-olive/70">{{ __('Total Harta') }}</span><span id="dagHarta" class="font-bold">Rp 0</span></div>
                <div class="mt-3 bg-cream2 rounded-xl p-3 text-center">
                    <div class="text-[10px] text-olive/70">{{ __('Status') }}</div>
                    <div id="dagStatus" class="font-extrabold text-amber-600 text-sm">{{ __('Belum wajib') }}</div>
                    <div id="dagKet" class="text-[10px] text-olive/60 mt-0.5"></div>
                </div>
                <div class="mt-4 bg-olive text-white rounded-xl p-3.5 text-center shadow-md">
                    <div class="text-[10px] text-cream/80">{{ __('Zakat (2,5%)') }}</div>
                    <div id="dagZakat" class="font-black text-xl">Rp 0</div>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-white text-oliveDark p-4 shadow-inner">
                <div class="font-bold text-olive flex items-center gap-1.5 text-[11px]"><i class="fa-solid fa-book"></i> {{ __('Sumber perhitungan') }}</div>
                <ul class="mt-1 list-disc list-inside space-y-0.5 text-[11px] leading-relaxed">
                    <li>{{ __('QS. Al-Baqarah:267 & Hadits riwayat Abu Dawud (zakat perdagangan)') }}
                    <li>{{ __('Nisab 85 gr emas; kadar 2,5% dari nilai barang dagang + untung (berjalan 1 tahun)') }}
                    <li>{{ __('Fatwa MUI & modul BAZNAS:') }} <a href="https://mui.or.id" target="_blank" rel="noopener" class="text-olive underline font-semibold">mui.or.id</a> · <a href="https://baznas.go.id" target="_blank" rel="noopener" class="text-olive underline font-semibold">baznas.go.id</a>
                </ul>
            </div>
        </div>
    </div>
</div>
</div>

{{-- ============================================================ --}}
{{--  TAB: WARIS --}}
{{-- ============================================================ --}}
<div id="calc-panel-wariq" class="calc-panel hidden">
<div class="space-y-5">
    <div class="bg-white/90 backdrop-blur-md rounded-[24px] border border-cream3 p-5 lg:p-6 shadow-xl">
        <h2 class="font-extrabold text-oliveDark flex items-center gap-2 text-base"><i class="fa-solid fa-scale-balanced text-olive"></i> {{ __('Waris (Faraidh)') }}</h2>
        <p class="text-xs text-olive/70 mt-1">{{ __('Pembagian harta warisan berdasarkan hukum Islam (Faraid) atau Hukum Perdata (KUHPerdata).') }}</p>

        {{-- ===== PILIHAN HUKUM WARIS ===== --}}
        <div class="mt-4 rounded-2xl border border-gold/40 bg-gold/10 p-4">
            <label class="block text-xs font-extrabold text-oliveDark mb-2">
                <i class="fa-solid fa-gavel mr-1 text-amber-500"></i> {{ __('Pilih Hukum Pembagian') }}
            </label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="hukumWaris" value="islam" checked class="peer sr-only">
                    <div class="peer-checked:bg-olive peer-checked:text-white bg-white border border-cream3 rounded-2xl p-3 text-center transition shadow-sm">
                        <div class="text-xs font-extrabold">{{ __('Hukum Islam (Faraid)') }}</div>
                        <div class="text-[10px] opacity-80 mt-0.5">{{ __('Laki-laki 2× perempuan (2:1)') }}</div>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="hukumWaris" value="perdata" class="peer sr-only">
                    <div class="peer-checked:bg-olive peer-checked:text-white bg-white border border-cream3 rounded-2xl p-3 text-center transition shadow-sm">
                        <div class="text-xs font-extrabold">{{ __('Hukum Perdata (KUHPerdata)') }}</div>
                        <div class="text-[10px] opacity-80 mt-0.5">{{ __('Sama rata, tanpa beda kelamin') }}</div>
                    </div>
                </label>
            </div>
            <p id="hukumWarisInfo" class="text-[10px] text-olive/70 mt-2 leading-relaxed">{{ __('Faraid: bagian laki-laki 2× perempuan, menggunakan furud & ashabah (Qur\'an & hadits).') }}</p>
        </div>

        <div class="mt-4 space-y-4">

    <!-- ===== SEKSI 1: HARTA PENINGGALAN (TIRKAH) ===== -->
    <div class="rounded-2xl border border-cream3 overflow-hidden shadow-sm">
        <div class="flex items-center gap-2.5 px-4 py-3 bg-olive text-white">
            <i class="fa-solid fa-house-chimney text-[13px]"></i>
            <span class="text-[11px] font-extrabold tracking-[0.16em] uppercase">{{ __('Harta Peninggalan (Tirkah)') }}</span>
        </div>
        <div class="p-4">
            <div class="rounded-2xl border border-cream3 bg-white divide-y divide-cream3 overflow-hidden">
                <div class="px-4 py-3">
                    <label class="block text-[10px] font-bold text-oliveDark uppercase tracking-wide">{{ __('Total Harta Kotor *') }}</label>
                    <div class="relative mt-1">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 text-sm font-bold text-olive/50">Rp</span>
                        <input id="wariqHarta" type="text" inputmode="numeric" data-money value="120.000.000" class="w-full bg-transparent outline-none pl-7 pr-3 py-1 text-sm font-bold">
                    </div>
                </div>
                <div class="px-4 py-3">
                    <label class="block text-[10px] font-bold text-oliveDark uppercase tracking-wide">{{ __('Biaya Pengurusan Jenazah') }}</label>
                    <div class="relative mt-1">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 text-sm font-bold text-olive/50">Rp</span>
                        <input id="wariqPemakaman" type="text" inputmode="numeric" data-money value="0" class="w-full bg-transparent outline-none pl-7 pr-3 py-1 text-sm font-bold">
                    </div>
                </div>
                <div class="px-4 py-3">
                    <label class="block text-[10px] font-bold text-oliveDark uppercase tracking-wide">{{ __('Hutang Almarhum/Almarhumah') }}</label>
                    <div class="relative mt-1">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 text-sm font-bold text-olive/50">Rp</span>
                        <input id="wariqHutang" type="text" inputmode="numeric" data-money value="0" class="w-full bg-transparent outline-none pl-7 pr-3 py-1 text-sm font-bold">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== SEKSI 2: JENIS KELAMIN PEWARIS ===== -->
    <div class="rounded-2xl border border-cream3 p-4 bg-cream2/60 shadow-sm">
        <label class="block text-xs font-bold text-oliveDark">{{ __('Jenis Kelamin Pewaris') }} <span class="text-red-500">*</span></label>
        <div class="mt-2 flex gap-2">
            <label class="flex-1 cursor-pointer"><input type="radio" name="pewarisJk" value="L" checked class="peer sr-only"><div class="rgv-gender rounded-full py-2 text-center text-xs font-bold transition" style="background:#EDE2CE;border:1px solid #D2B48C;color:#14261C;font-weight:600">{{ __('Laki-laki') }}</div></label>
            <label class="flex-1 cursor-pointer"><input type="radio" name="pewarisJk" value="P" class="peer sr-only"><div class="rgv-gender rounded-full py-2 text-center text-xs font-bold transition" style="background:#14261C;border:1px solid rgba(194,178,128,0.4);color:#F5DEB3;font-weight:600">{{ __('Perempuan') }}</div></label>
        </div>
    </div>

    <!-- ===== SEKSI 3: AHLI WARIS YANG ADA ===== -->
    <div class="rounded-2xl border border-cream3 overflow-hidden shadow-sm">
        <div class="flex items-center gap-2.5 px-4 py-3 bg-olive text-white">
            <i class="fa-solid fa-people-group text-[13px]"></i>
            <span class="text-[11px] font-extrabold tracking-[0.16em] uppercase">{{ __('Ahli Waris yang Ada') }}</span>
        </div>
        <div class="p-4 bg-cream2/60 space-y-4">

            <!-- KELOMPOK 1: PILIHAN CENTANG (CHECKBOX) -->
            <div>
                <div class="text-xs font-extrabold text-oliveDark mb-2 uppercase tracking-wider">
                    <i class="fa-solid fa-square-check mr-1 text-olive"></i> {{ __('Ahli Waris Tunggal / Pasangan / Orang Tua') }}
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <!-- PASANGAN -->
                    <label id="wariqSuamiBox" class="flex items-start gap-2.5 rounded-2xl p-3 bg-white border border-cream3 cursor-pointer transition hover:border-olive/40 hover:shadow-sm">
                        <input type="checkbox" id="wariqSuami" class="accent-amber-400 mt-0.5">
                        <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Suami (Duda)') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Dzawul furudh · tunggal · QS. 4:12') }}</div></div>
                    </label>
                    <div id="wariqIstriBox" class="rounded-2xl p-3 bg-white border border-cream3">
                        <label id="wariqIstriLabel" class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox" id="wariqIstri" class="accent-amber-400 mt-0.5">
                            <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Istri / Janda') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Dzawul furudh · maks. 4 orang') }}</div></div>
                        </label>
                        <div id="wariqJumlahIstriWrap" class="mt-2 flex items-center gap-2 pl-7" style="display:none">
                            <span class="text-[10px] font-bold text-olive/70">{{ __('Jumlah istri') }}</span>
                            <input type="number" id="wariqJumlahIstri" value="2" min="1" max="4" class="w-16 border border-cream3 rounded-full px-3 py-1 text-xs bg-cream2 outline-none text-center">
                        </div>
                    </div>

                    <!-- ORANG TUA / KAKEK / NENEK -->
                    <label class="flex items-start gap-2.5 rounded-2xl p-3 bg-white border border-cream3 cursor-pointer transition hover:border-olive/40 hover:shadow-sm">
                        <input type="checkbox" id="wariqAyah" class="accent-amber-400 mt-0.5">
                        <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Ayah Kandung') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Furudh/ashabah · QS. 4:11') }}</div></div>
                    </label>
                    <label class="flex items-start gap-2.5 rounded-2xl p-3 bg-white border border-cream3 cursor-pointer transition hover:border-olive/40 hover:shadow-sm">
                        <input type="checkbox" id="wariqIbu" class="accent-amber-400 mt-0.5">
                        <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Ibu Kandung') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Dzawul furudh · QS. 4:11') }}</div></div>
                    </label>
                    <label class="flex items-start gap-2.5 rounded-2xl p-3 bg-white border border-cream3 cursor-pointer transition hover:border-olive/40 hover:shadow-sm">
                        <input type="checkbox" id="wariqKakek" class="accent-amber-400 mt-0.5">
                        <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Kakek (dari Ayah)') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Pengganti ayah jika tidak ada') }}</div></div>
                    </label>
                    <label class="flex items-start gap-2.5 rounded-2xl p-3 bg-white border border-cream3 cursor-pointer transition hover:border-olive/40 hover:shadow-sm">
                        <input type="checkbox" id="wariqNenekIbu" class="accent-amber-400 mt-0.5">
                        <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Nenek (dari Ibu)') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Pengganti ibu jika tidak ada') }}</div></div>
                    </label>
                    <label class="flex items-start gap-2.5 rounded-2xl p-3 bg-white border border-cream3 cursor-pointer transition hover:border-olive/40 hover:shadow-sm">
                        <input type="checkbox" id="wariqNenekAyah" class="accent-amber-400 mt-0.5">
                        <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Nenek (dari Ayah)') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Pengganti ibu jika tidak ada') }}</div></div>
                    </label>
                </div>
            </div>

            <!-- KELOMPOK 2: PILIHAN JUMLAH / ANGKA (INPUT NUMBER) -->
            <div class="pt-2 border-t border-cream3/60">
                <div class="text-xs font-extrabold text-oliveDark mb-2 uppercase tracking-wider">
                    <i class="fa-solid fa-calculator mr-1 text-olive"></i> {{ __('Ahli Waris Berjumlah (Isi Jumlah Jiwa)') }}
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <!-- ANAK & CUCU -->
                    <div class="rounded-2xl p-3 bg-white border border-cream3 wariq-qty-card">
                        <div class="flex items-center justify-between gap-2">
                            <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Anak Laki-laki') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Ashabah · QS. 4:11') }}</div></div>
                            <input id="wariqAnakL" type="number" min="0" max="100" value="0" class="w-14 border border-cream3 rounded-full px-2 py-1.5 text-xs bg-cream2 font-bold text-center">
                        </div>
                    </div>
                    <div class="rounded-2xl p-3 bg-white border border-cream3 wariq-qty-card">
                        <div class="flex items-center justify-between gap-2">
                            <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Anak Perempuan') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Furudh/ashabah · QS. 4:11') }}</div></div>
                            <input id="wariqAnakP" type="number" min="0" max="100" value="0" class="w-14 border border-cream3 rounded-full px-2 py-1.5 text-xs bg-cream2 font-bold text-center">
                        </div>
                    </div>
                    <div class="rounded-2xl p-3 bg-white border border-cream3 wariq-qty-card">
                        <div class="flex items-center justify-between gap-2">
                            <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Cucu Laki-laki') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Jika tidak ada anak') }}</div></div>
                            <input id="wariqCucuL" type="number" min="0" max="100" value="0" class="w-14 border border-cream3 rounded-full px-2 py-1.5 text-xs bg-cream2 font-bold text-center">
                        </div>
                    </div>
                    <div class="rounded-2xl p-3 bg-white border border-cream3 wariq-qty-card">
                        <div class="flex items-center justify-between gap-2">
                            <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Cucu Perempuan') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Jika tidak ada anak') }}</div></div>
                            <input id="wariqCucuP" type="number" min="0" max="100" value="0" class="w-14 border border-cream3 rounded-full px-2 py-1.5 text-xs bg-cream2 font-bold text-center">
                        </div>
                    </div>

                    <!-- SAUDARA -->
                    <div class="rounded-2xl p-3 bg-white border border-cream3 wariq-qty-card">
                        <div class="flex items-center justify-between gap-2">
                            <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Saudara Kandung Laki-laki') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Sekandung/seayah · QS. 4:176') }}</div></div>
                            <input id="wariqSaudaraL" type="number" min="0" max="100" value="0" class="w-14 border border-cream3 rounded-full px-2 py-1.5 text-xs bg-cream2 font-bold text-center">
                        </div>
                    </div>
                    <div class="rounded-2xl p-3 bg-white border border-cream3 wariq-qty-card">
                        <div class="flex items-center justify-between gap-2">
                            <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Saudara Kandung Perempuan') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Sekandung/seayah · QS. 4:176') }}</div></div>
                            <input id="wariqSaudaraP" type="number" min="0" max="100" value="0" class="w-14 border border-cream3 rounded-full px-2 py-1.5 text-xs bg-cream2 font-bold text-center">
                        </div>
                    </div>
                    <div class="rounded-2xl p-3 bg-white border border-cream3 wariq-qty-card">
                        <div class="flex items-center justify-between gap-2">
                            <div><div class="text-xs font-bold text-oliveDark leading-tight">{{ __('Saudara Seibu') }}</div><div class="text-[10px] text-olive/60 mt-0.5">{{ __('Dzawul furudh') }}</div></div>
                            <input id="wariqSaudaraSeibu" type="number" min="0" max="100" value="0" class="w-14 border border-cream3 rounded-full px-2 py-1.5 text-xs bg-cream2 font-bold text-center">
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="px-4 pb-3 pt-2 text-[11px] text-olive/70 font-medium">
            <p><i class="fa-solid fa-circle-info mr-1"></i>{{ __('Cucu hanya berhak bila tidak ada anak. Kakek hanya bila ayah tidak ada. Nenek hanya bila ibu tidak ada. Saudara terhalang bila ada anak/ayah/kakek.') }}</p>
        </div>
    </div>

<div class="mt-4 bg-cream2/70 border border-cream3 rounded-2xl p-4 text-xs text-oliveDark leading-relaxed">
    <div class="font-extrabold text-olive flex items-center gap-2"><i class="fa-solid fa-book-open"></i> {{ __('Cara pakai:') }}</div>
    <p class="mt-1">{{ __('Isi total harta peninggalan kotor beserta kewajiban (biaya jenazah, hutang, wasiat), pilih jenis kelamin pewaris, lalu pilih/isi jumlah ahli waris yang ditinggalkan. Klik tombol hitung untuk melihat pembagian porsi secara otomatis.') }}</p>
</div>

<button type="button" id="wariqHitung" class="mt-5 w-full bg-olive text-white font-bold py-3 rounded-full hover:bg-olive2 transition text-sm shadow-md btn-press"><i class="fa-solid fa-calculator mr-2"></i>{{ __('Hitung & Simpan Pembagian') }}</button>
        <p class="text-[10px] text-olive/70 mt-2 text-center font-medium"><i class="fa-solid fa-lock mr-1"></i> {{ __('Versi login: hasil langsung tersimpan ke riwayat (pembeda kalkulator publik).') }}</p>
    </div>

    <div class="bg-olive rounded-[24px] p-6 text-white shadow-xl">
        <div class="text-[10px] tracking-[0.18em] font-extrabold text-earth uppercase">{{ __('HASIL PEMBAGIAN') }}</div>
        <div id="wariqResult" class="mt-3 bg-white text-oliveDark rounded-2xl p-4 shadow-inner text-sm">
            <div class="text-center text-olive/70 font-medium py-6">{{ __('Belum dihitung. Isi form lalu klik "Hitung Pembagian".') }}</div>
        </div>
    </div>
</div>
</div>

@endsection

@section('scripts')
<script>
const $ = id => document.getElementById(id);
const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');
const fmtKg = n => n.toLocaleString('id-ID', {minimumFractionDigits:1, maximumFractionDigits:1});
const CSRF = @json(csrf_token());
const ROUTE_SAVE = @json(route('user.calculators.save', ':type'));

// ===================== TABS =====================
document.querySelectorAll('.calc-tab').forEach(btn=>{
    btn.addEventListener('click', ()=>{
        document.querySelectorAll('.calc-tab').forEach(b=>b.className='calc-tab bg-white border border-cream3 text-olive px-5 py-2.5 rounded-full text-xs lg:text-sm font-bold shadow-sm transition active:scale-95');
        btn.className='calc-tab bg-olive text-white px-5 py-2.5 rounded-full text-xs lg:text-sm font-bold shadow transition active:scale-95';
        document.querySelectorAll('.calc-panel').forEach(p=>p.classList.add('hidden'));
        $('calc-panel-'+btn.dataset.tab).classList.remove('hidden');
    });
});

// Buka tab yang diminta lewat URL (?tab=wariq dari sidebar "Kalkulator Waris")
(function(){
    const wanted = @json($tab ?? 'fitrah');
    const target = document.querySelector('.calc-tab[data-tab="' + wanted + '"]');
    if (target) target.click();
})();

// ===================== ADJUST (+/-) =====================
document.querySelectorAll('[data-adjust]').forEach(btn=>{
    btn.addEventListener('click', ()=>{
        const el = $(btn.dataset.adjust);
        el.value = Math.max(1, parseInt(el.value||1) + parseInt(btn.dataset.dir));
        refresh();
    });
});

// ===================== HELPERS =====================
function formatRupiah(num){
    const n = Math.round(Number(num)||0);
    return n.toLocaleString('id-ID');
}
function parseRupiah(str){
    return parseInt(String(str||'').replace(/\D/g,''),10)||0;
}
function attachThousandSeparator(input){
    input.addEventListener('input', function(){
        const raw = input.value.replace(/\D/g,'');
        input.value = raw ? parseInt(raw,10).toLocaleString('id-ID') : '';
    });
}
document.querySelectorAll('input[data-money]').forEach(function(input){
    attachThousandSeparator(input);
    // Format nilai awal saat halaman dimuat (mis. harga beras 13000 -> "13.000")
    var raw0 = input.value.replace(/\D/g,'');
    if (raw0) input.value = parseInt(raw0,10).toLocaleString('id-ID');
});

// ===================== KALKULATOR BARU (server) =====================
const ROUTE_CALC = @json(route('user.calculators.calculate', ':type'));

async function calcServer(type, params) {
    const body = new URLSearchParams();
    body.append('_token', CSRF);
    Object.entries(params).forEach(([k,v]) => {
        if (typeof v === 'boolean') body.append(k, v ? '1' : '0');
        else body.append(k, v);
    });
    const res = await fetch(ROUTE_CALC.replace(':type', type), {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        body: body.toString()
    });
    if (!res.ok) {
        let msg = 'Gagal menghitung (HTTP ' + res.status + ')';
        try {
            const j = await res.json();
            if (j.message) msg = j.message;
            if (j.errors) msg += ': ' + Object.values(j.errors).flat().join(', ');
        } catch (e) { }
        throw new Error(msg);
    }
    return res.json();
}

// ---- ZAKAT PENGHASILAN ----
function renderPenghasilan(r) {
    $('penghasilanOut').textContent = fmt(parseRupiah($('penghasilanBulan').value));
    $('penghasilanStatus').textContent = r.wajib ? 'Wajib' : 'Belum wajib';
    $('penghasilanStatus').className = 'font-extrabold ' + (r.wajib ? 'text-emerald-600' : 'text-amber-600') + ' text-sm';
    $('penghasilanKet').textContent = r.keterangan;
    $('penghasilanZakat').textContent = fmt(r.zakat_bulanan);
    $('penghasilanTahunan').textContent = '/ tahun: ' + fmt(r.zakat_tahunan);
}
function calcPenghasilan() {
    const nilai = parseRupiah($('penghasilanBulan').value);
    const nisab = 7640144; // BAZNAS 2026
    const wajib = nilai >= nisab;
    const zakat = wajib ? Math.round(nilai * 0.025) : 0;
    const zakatTahun = zakat * 12;
    $('penghasilanOut').textContent = fmt(nilai);
    $('penghasilanStatus').textContent = wajib ? 'Wajib' : 'Belum wajib';
    $('penghasilanStatus').className = 'font-extrabold ' + (wajib ? 'text-emerald-600' : 'text-amber-600') + ' text-sm';
    $('penghasilanKet').textContent = wajib ? 'Penghasilan mencapai nisab.' : 'Penghasilan masih di bawah nisab.';
    $('penghasilanZakat').textContent = fmt(zakat);
    $('penghasilanTahunan').textContent = '/ tahun: ' + fmt(zakatTahun);
}

// ---- ZAKAT PERTANIAN ----
function renderPertanian(r) {
    $('pertanianNisab').textContent = r.nisab.toLocaleString('id-ID') + ' kg';
    $('pertanianPanenOut').textContent = parseRupiah($('pertanianPanen').value).toLocaleString('id-ID') + ' kg';
    $('pertanianStatus').textContent = r.wajib ? 'Wajib' : 'Belum wajib';
    $('pertanianStatus').className = 'font-extrabold ' + (r.wajib ? 'text-emerald-600' : 'text-amber-600') + ' text-sm';
    $('pertanianKet').textContent = r.keterangan;
    $('pertanianZakat').textContent = r.zakat.toLocaleString('id-ID') + ' kg';
}
function calcPertanian() {
    const panen = parseRupiah($('pertanianPanen').value);
    const irigasi = document.querySelector('input[name=irigasi]:checked').value;
    const kadar = irigasi === 'ada' ? 0.05 : (irigasi === 'gabungan' ? 0.075 : 0.10);
    const nisab = 960;
    const wajib = panen >= nisab;
    const zakat = wajib ? panen * kadar : 0;
    $('pertanianNisab').textContent = nisab.toLocaleString('id-ID') + ' kg';
    $('pertanianPanenOut').textContent = panen.toLocaleString('id-ID') + ' kg';
    $('pertanianStatus').textContent = wajib ? 'Wajib' : 'Belum wajib';
    $('pertanianStatus').className = 'font-extrabold ' + (wajib ? 'text-emerald-600' : 'text-amber-600') + ' text-sm';
    $('pertanianKet').textContent = wajib ? 'Panen mencapai nisab.' : 'Panen belum mencapai nisab.';
    $('pertanianZakat').textContent = zakat.toLocaleString('id-ID') + ' kg';
}

// ---- ZAKAT PERDAGANGAN ----
function renderPerdagangan(r) {
    $('dagNisab').textContent = fmt(r.nisab);
    $('dagHarta').textContent = fmt(r.total_harta);
    $('dagStatus').textContent = r.wajib ? 'Wajib' : 'Belum wajib';
    $('dagStatus').className = 'font-extrabold ' + (r.wajib ? 'text-emerald-600' : 'text-amber-600') + ' text-sm';
    $('dagKet').textContent = r.keterangan;
    $('dagZakat').textContent = fmt(r.zakat);
}
function calcPerdagangan() {
    const modal = parseRupiah($('dagModal').value);
    const utang = parseRupiah($('dagUtang').value);
    const emas = parseRupiah($('dagEmas').value);
    const nisab = 85 * emas;
    const bersih = modal - utang;
    const wajib = bersih >= nisab && $('dagHaul').checked;
    const zakat = wajib ? Math.round(bersih * 0.025) : 0;
    $('dagNisab').textContent = fmt(nisab);
    $('dagHarta').textContent = fmt(bersih);
    $('dagStatus').textContent = wajib ? 'Wajib' : 'Belum wajib';
    $('dagStatus').className = 'font-extrabold ' + (wajib ? 'text-emerald-600' : 'text-amber-600') + ' text-sm';
    $('dagKet').textContent = wajib ? 'Harta bersih mencapai nisab & haul.' : (!$('dagHaul').checked ? 'Belum genap haul.' : 'Harta bersih di bawah nisab.');
    $('dagZakat').textContent = fmt(zakat);
}

// ---- WARIS (server) ----
document.getElementById('wariqIstri').addEventListener('change', function () {
    var wrap = document.getElementById('wariqJumlahIstriWrap');
    if (wrap) { wrap.style.display = this.checked ? 'flex' : 'none'; }
});

// Tampilkan pasangan sesuai jenis kelamin pewaris: istri (bisa berjumlah) untuk L, suami (tunggal) untuk P
function updatePasanganCalc() {
    var jk = document.querySelector('input[name=pewarisJk]:checked');
    if (!jk) return;
    var L = jk.value === 'L';
    var istri = document.getElementById('wariqIstriBox');
    var suami = document.getElementById('wariqSuamiBox');
    if (istri) istri.style.display = L ? '' : 'none';
    if (suami) suami.style.display = L ? 'none' : '';
}
document.querySelectorAll('input[name=pewarisJk]').forEach(function (r) {
    r.addEventListener('change', updatePasanganCalc);
});
updatePasanganCalc();

// ============================================================
// WARNA TOMBOL JENIS KELAMIN PEWARIS (dark-only, via style inline)
// Menjamin warna aktif/nonaktif selalu terwujud, apa pun cascade
// CSS / Tailwind. Real-time saat toggle tema (MutationObserver).
// ============================================================
function applyPewarisColors() {
    var dark = document.body.classList.contains('dark-mode');
    document.querySelectorAll('input[name="pewarisJk"]').forEach(function (r) {
        var d = r.nextElementSibling;
        if (!d) return;
        if (dark) {
            d.style.backgroundColor = r.checked ? '#EDE2CE' : '#14261C';
            d.style.borderColor = r.checked ? '#D2B48C' : 'rgba(194,178,128,0.40)';
            d.style.color = r.checked ? '#14261C' : '#F5DEB3';
            d.style.fontWeight = '600';
        } else {
            // light mode: kembalikan ke default Tailwind/CSS
            d.style.backgroundColor = '';
            d.style.borderColor = '';
            d.style.color = '';
            d.style.fontWeight = '';
        }
    });
}
document.querySelectorAll('input[name="pewarisJk"]').forEach(function (r) {
    r.addEventListener('change', function () {
        applyPewarisColors();
        updatePasanganCalc();
    });
});
applyPewarisColors();
if (window.MutationObserver) {
    new MutationObserver(function () { applyPewarisColors(); })
        .observe(document.body, { attributes: true, attributeFilter: ['class'] });
}

async function calcWariq() {
    const jk = document.querySelector('input[name=pewarisJk]:checked').value;
    const hukumWarisEl = document.querySelector('input[name=hukumWaris]:checked');
    const params = {
        total_harta: parseRupiah($('wariqHarta').value),
        hutang: parseRupiah($('wariqHutang').value),
        biaya_pemakaman: parseRupiah($('wariqPemakaman').value),
        wasiat: 0,
        hukum: hukumWarisEl ? hukumWarisEl.value : 'islam',
        pewaris_jk: jk,
        jumlah_anak_l: parseInt($('wariqAnakL').value||0),
        jumlah_anak_p: parseInt($('wariqAnakP').value||0),
        jumlah_cucu_l: parseInt($('wariqCucuL').value||0),
        jumlah_cucu_p: parseInt($('wariqCucuP').value||0),
        jumlah_saudara_l: parseInt($('wariqSaudaraL').value||0),
        jumlah_saudara_p: parseInt($('wariqSaudaraP').value||0),
        jumlah_saudara_seibu: parseInt($('wariqSaudaraSeibu').value||0),
        ada_ayah: $('wariqAyah').checked,
        ada_ibu: $('wariqIbu').checked,
        ada_kakek: $('wariqKakek').checked,
        ada_nenek_ibu: $('wariqNenekIbu').checked,
        ada_nenek_ayah: $('wariqNenekAyah').checked,
        ada_istri: $('wariqIstri').checked,
        jumlah_istri: parseInt(document.getElementById('wariqJumlahIstri').value || 1),
        ada_suami: $('wariqSuami').checked,
        save: 1
    };
    try {
        const btn = $('wariqHitung');
        const labelAsli = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Menghitung...';
        $('wariqResult').innerHTML = '<div class="space-y-3">'
            + '<div class="skeleton h-5 w-3/4"></div>'
            + '<div class="skeleton h-5 w-1/2"></div>'
            + '<div class="skeleton h-14 w-full"></div>'
            + '<div class="skeleton h-5 w-2/3"></div>'
            + '</div>';

        const r = await calcServer('wariq', params);
        btn.disabled = false;
        btn.innerHTML = labelAsli;
        const potongan = r.potongan && r.potongan.total > 0
            ? '<div class="mb-3 text-[10px] text-olive/70 leading-relaxed border-b border-cream2 pb-2">'
              + '<div class="flex justify-between"><span>Harta warisan</span><span class="font-bold">' + fmt(r.totalHarta) + '</span></div>'
              + (r.potongan.hutang > 0 ? '<div class="flex justify-between"><span>− Hutang</span><span>' + fmt(r.potongan.hutang) + '</span></div>' : '')
              + (r.potongan.biaya_pemakaman > 0 ? '<div class="flex justify-between"><span>− Biaya pemakaman</span><span>' + fmt(r.potongan.biaya_pemakaman) + '</span></div>' : '')
              + (r.potongan.wasiat > 0 ? '<div class="flex justify-between"><span>− Wasiat</span><span>' + fmt(r.potongan.wasiat) + '</span></div>' : '')
              + '<div class="flex justify-between font-bold text-oliveDark"><span>Harta bersih</span><span>' + fmt(r.hartaBersih) + '</span></div>'
              + '</div>'
            : '';
        let rows = (r.hasil||[]).map(h => {
            // Tampilkan satu blok per kelompok ahli waris; angka besar = total kelompok, dan bila jumlah > 1
            // keterangan di bawahnya menunjukkan pembagian per orang (÷ jumlah orang)
            const jml = h.jumlah || 1;
            const besar = h.nilai;
            const sub = jml > 1
                ? '<div class="text-[11px] text-olive/70">· ' + jml + ' orang = ' + fmt(h.nilai_perorang) + '/orang</div>'
                : '<div class="text-[11px] text-olive/70">rupiah</div>';
            return '<div class="flex items-center justify-between border-b border-cream2 pb-2 mb-2">'
            + '<div class="min-w-0"><div class="font-bold text-sm text-oliveDark">' + h.ahli + '</div>'
            + '<div class="text-[10px] text-olive/70">' + h.persen + '% · porsi ' + (h.porsi * 24).toFixed(2) + '/24</div></div>'
            + '<div class="text-right shrink-0 ml-2"><div class="font-bold text-olive text-xs">' + fmt(besar) + '</div>'
            + sub + '</div></div>';
        }).join('');
        let total = (r.hasil||[]).length
            ? '<div class="mt-2 pt-2 border-t-2 border-olive/20 flex justify-between items-center">'
              + '<span class="font-extrabold text-xs text-oliveDark">TOTAL DIBAGIKAN</span>'
              + '<span class="font-black text-olive">' + fmt(r.hartaBersih) + ' <span class="text-[9px] font-normal text-olive/60">rupiah</span></span></div>'
            : '';
        let ket = (r.keterangan||[]).length
            ? '<div class="mt-3 pt-2 border-t border-cream2 text-[10px] text-olive/70 space-y-1">'
              + r.keterangan.map(k => '<div>• ' + k + '</div>').join('') + '</div>'
            : '';
        let savedBadge = r.saved ? '<div class="mt-3 bg-emerald-600 text-white rounded-lg px-2 py-1 text-[10px] font-bold text-center"><i class="fa-solid fa-check mr-1"></i>Tersimpan ke riwayat</div>' : '';
        $('wariqResult').innerHTML = potongan + rows + total + ket + savedBadge || '<div class="text-center text-olive/60 py-4">Tidak ada ahli waris.</div>';
        window.__wariqResult = r;
    } catch(e){
        const btn = $('wariqHitung');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-calculator mr-2"></i>Hitung Pembagian';
        $('wariqResult').innerHTML = '<div class="text-center text-red-400 py-4">Gagal: ' + e.message + '</div>';
    }
}
// ====== Pilihan hukum waris: perbarui keterangan ======
document.querySelectorAll('input[name=hukumWaris]').forEach(function (r) {
    r.addEventListener('change', function () {
        var info = document.getElementById('hukumWarisInfo');
        if (!info) return;
        info.textContent = (r.value === 'perdata')
            ? 'KUHPerdata: anak & pasangan mewaris sama rata tanpa membedakan laki-laki/perempuan (Pasal 852 & 852a).'
            : "Faraid: bagian laki-laki 2× perempuan, menggunakan furud & ashabah (Qur'an & hadits).";
    });
});

$('wariqHitung').addEventListener('click', calcWariq);

// ---- EVENT KALKULATOR BARU ----
$('penghasilanBulan').addEventListener('input', calcPenghasilan);
$('pertanianPanen').addEventListener('input', calcPertanian);
document.querySelectorAll('input[name=irigasi]').forEach(r => r.addEventListener('change', calcPertanian));
['dagModal','dagPiutang','dagPersediaan','dagUtang','dagEmas'].forEach(id => $(id).addEventListener('input', calcPerdagangan));
$('dagHaul').addEventListener('change', calcPerdagangan);

// Label opsi "Beras Lain": ikuti harga input secara live
(function(){
    var inp = document.getElementById('hargaLain'), out = document.getElementById('berasLainHarga');
    if (inp && out) {
        var upd = function(){ out.textContent = formatRupiah(parseRupiah(inp.value)); };
        inp.addEventListener('input', upd);
        upd();
    }
})();

// ===================== KALKULATOR LAMA =====================
function calcFitrah() {
    const jiwa = Math.max(1, parseInt($('fitrahJiwa').value||1));
    const jenis = document.querySelector('input[name=beras]:checked').value;
    const harga = jenis==='banjar' ? parseRupiah($('hargaBanjar').value) : parseRupiah($('hargaLain').value);
    const nama  = jenis==='banjar' ? 'Beras Banjar' : ($('namaBerasLain').value.trim()||'Beras Lain');
    const kg = 2.5*jiwa, liter = 3.5*jiwa, total = kg*harga;
    $('fitrahBeras').textContent = kg.toLocaleString('id-ID',{minimumFractionDigits:1}) + ' kg';
    $('fitrahLiter').textContent = '≈ ' + liter.toLocaleString('id-ID',{minimumFractionDigits:1}) + ' liter';
    $('fitrahJiwaOut').textContent = jiwa;
    $('fitrahRupiah').textContent = fmt(total);
    $('fitrahJenisLabel').textContent = nama + ' • Rp' + Number(harga).toLocaleString('id-ID') + '/kg';
    $('fitrahRincian').textContent = jiwa + ' jiwa × 2,5 kg × Rp' + Number(harga).toLocaleString('id-ID') + ' = ' + fmt(total);
    $('hargaBanjarBox').classList.toggle('hidden', jenis!=='banjar');
    $('hargaLainBox').classList.toggle('hidden', jenis!=='lain');
}
function calcMaal() {
    const harta = parseRupiah($('maalHarta').value);
    const emas = parseRupiah($('maalEmas').value);
    const nisab = 85*emas;
    const haul = document.querySelector('input[name=haul]:checked').value;
    const wajib = harta>=nisab && haul==='ya';
    const zakat = wajib ? Math.round(harta*0.025) : 0;
    $('maalNisab').textContent = fmt(nisab);
    $('maalHartaOut').textContent = fmt(harta);
    $('maalStatus').textContent = wajib ? 'Wajib zakat' : (haul!=='ya' ? 'Belum haul' : 'Belum mencapai nisab');
    $('maalStatus').className = 'font-extrabold ' + (wajib ? 'text-emerald-600' : 'text-amber-600') + ' text-sm';
    $('maalKet').textContent = wajib ? 'Harta mencapai nisab & haul.' : (haul!=='ya' ? 'Tunggu genap 1 tahun hijriah.' : 'Harta masih di bawah nisab.');
    $('maalZakat').textContent = fmt(zakat);
    $('maalZakatGram').textContent = emas>0 ? 'Setara ' + (zakat/emas).toLocaleString('id-ID',{minimumFractionDigits:1, maximumFractionDigits:1}) + ' gram emas' : '';
}
// ===================== ACUAN KALENDER HIJRIAH (HAUL) =====================
// Konversi Masehi → Hijriah memakai kalender Umm al-Qura (Intl), fallback tabular.
const HIJRI_MONTHS = ['Muharram','Safar','Rabiul Awal','Rabiul Akhir','Jumadil Awal','Jumadil Akhir','Rajab','Sya\'ban','Ramadhan','Syawal','Dzulqa\'dah','Dzulhijjah'];

function toHijriParts(date) {
    try {
        const fmt = new Intl.DateTimeFormat('en-u-ca-islamic-umalqura', { day: 'numeric', month: 'numeric', year: 'numeric', timeZone: 'UTC' });
        const parts = fmt.formatToParts(date);
        const y = parseInt(parts.find(p => p.type === 'year').value, 10);
        const m = parseInt(parts.find(p => p.type === 'month').value, 10);
        const d = parseInt(parts.find(p => p.type === 'day').value, 10);
        if (y && m && d) return { y, m, d };
    } catch (e) { /* fallback di bawah */ }
    // Fallback: algoritma tabular Hijriah
    let gy = date.getUTCFullYear(), gm = date.getUTCMonth() + 1, gd = date.getUTCDate();
    let jd = Math.floor((1461 * (gy + 4800 + Math.floor((gm - 14) / 12))) / 4)
           + Math.floor((367 * (gm - 2 - 12 * Math.floor((gm - 14) / 12))) / 12)
           - Math.floor((3 * Math.floor((gy + 4900 + Math.floor((gm - 14) / 12)) / 100)) / 4)
           + gd - 32075;
    let l = jd - 1948440 + 10632;
    let n = Math.floor((l - 1) / 10631);
    l = l - 10631 * n + 354;
    let j = Math.floor((10985 - l) / 5316) * Math.floor((50 * l) / 17719) + Math.floor(l / 5670) * Math.floor((43 * l) / 15238);
    l = l - Math.floor((30 - j) / 15) * Math.floor((17719 * j) / 50) - Math.floor(j / 16) * Math.floor((15238 * j) / 43) + 29;
    const hm = Math.floor((24 * l) / 709);
    const hd = l - Math.floor((709 * hm) / 24);
    const hy = 30 * n + j - 30;
    return { y: hy, m: hm, d: hd };
}

function hijriLabel(p) {
    return p.d + ' ' + (HIJRI_MONTHS[p.m - 1] || '') + ' ' + p.y + ' H';
}

const hariIni = (() => { const d = new Date(); return new Date(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate())); })();

// Tanggal genap haul = hari & bulan Hijriah yang sama di tahun Hijriah berikutnya.
function cariTanggalHaul(startUtc) {
    const h0 = toHijriParts(startUtc);
    const target = { y: h0.y + 1, m: h0.m, d: h0.d };
    // Perkiraan awal: +354 hari, lalu geser maksimal 20 hari untuk mencari yang cocok
    let base = new Date(startUtc.getTime() + 354 * 86400000);
    for (let i = -20; i <= 20; i++) {
        const t = new Date(base.getTime() + i * 86400000);
        const h = toHijriParts(t);
        if (h.y === target.y && h.m === target.m && h.d === target.d) {
            return { date: t, hijri: h };
        }
    }
    return { date: base, hijri: toHijriParts(base) };
}

function fmtTanggalMasehi(d) {
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' });
}

function updateHaulInfo(startId, infoId, mode) {
    const startEl = $(startId), infoEl = $(infoId);
    if (!startEl || !infoEl) return;

    if (!startEl.value) {
        infoEl.textContent = 'Isi tanggal mulai kepemilikan harta agar haul dihitung dengan kalender Hijriah.';
        return;
    }
    const parts = startEl.value.split('-').map(Number);
    const startUtc = new Date(Date.UTC(parts[0], parts[1] - 1, parts[2]));
    if (isNaN(startUtc.getTime())) { infoEl.textContent = ''; return; }

    const h0 = toHijriParts(startUtc);
    const haul = cariTanggalHaul(startUtc);
    const sisaHari = Math.round((haul.date.getTime() - hariIni.getTime()) / 86400000);
    const sudah = sisaHari <= 0;

    const baris1 = 'Mulai: ' + fmtTanggalMasehi(startUtc) + ' = <b>' + hijriLabel(h0) + '</b>';
    const baris2 = 'Haul genap 1 tahun Hijriah: <b>' + hijriLabel(haul.hijri) + '</b> (' + fmtTanggalMasehi(haul.date) + ')';
    const baris3 = sudah
        ? '<span class="text-emerald-600 font-bold">Haul sudah genap</span> — boleh ditunaikan.'
        : 'Sisa <b>' + sisaHari + ' hari</b> lagi — belum wajib zakat.';

    infoEl.innerHTML = '<div>' + baris1 + '</div><div>' + baris2 + '</div><div class="mt-1">' + baris3 + '</div>';

    // Sinkronkan pilihan haul (otomatis)
    if (mode === 'maal') {
        document.querySelectorAll('input[name=haul]').forEach(r => { r.checked = (r.value === (sudah ? 'ya' : 'belum')); });
        calcMaal();
    } else if (mode === 'dagang') {
        const cb = $('dagHaul');
        if (cb) { cb.checked = sudah; calcPerdagangan(); }
    }
}

['maalHaulStart', 'dagHaulStart'].forEach(id => {
    const el = $(id);
    if (el) {
        el.addEventListener('change', () => updateHaulInfo(
            id,
            id === 'maalHaulStart' ? 'maalHaulInfo' : 'dagHaulInfo',
            id === 'maalHaulStart' ? 'maal' : 'dagang'
        ));
    }
});
$('maalHaulStart') && updateHaulInfo('maalHaulStart', 'maalHaulInfo', 'maal');
$('dagHaulStart') && updateHaulInfo('dagHaulStart', 'dagHaulInfo', 'dagang');

// ---- KONVERSI OTOMATIS gram emas → rupiah (tanpa tombol) ----
function calcGramEmasOtomatis() {
    const gram = parseFloat($('gramEmasInput').value || 0);
    const emas = parseRupiah($('maalEmas').value);
    const totalNilai = Math.round(gram * emas);
    $('emasKonsiTotal').textContent = fmt(totalNilai);
    $('emasKonsiGramLabel').textContent = gram || 0;
    $('emasKonsiHarga').textContent = 'Rp ' + Number(emas).toLocaleString('id-ID');
    $('maalHarta').value = totalNilai ? totalNilai.toLocaleString('id-ID') : '';
    calcMaal();
}
$('gramEmasInput').addEventListener('input', calcGramEmasOtomatis);
$('maalEmas').addEventListener('input', calcGramEmasOtomatis);
$('maalHarta').addEventListener('input', calcMaal);
document.querySelectorAll('input[name=haul]').forEach(r=>r.addEventListener('change', calcMaal));
function calcFidyah() {
    const hari = Math.max(1, parseInt($('fidyahHari').value||1));
    const harga = parseRupiah($('fidyahHarga').value);
    const total = hari*harga;
    $('fidyahHariOut').textContent = hari;
    $('fidyahPerHari').textContent = fmt(harga);
    $('fidyahTotal').textContent = fmt(total);
    $('fidyahBerasOut').textContent = 'Setara beras: ' + (0.75*hari).toLocaleString('id-ID',{minimumFractionDigits:1}) + ' kg (' + hari + ' × 0,75 kg)';
}
function refresh(){ calcFitrah(); calcMaal(); calcFidyah(); }
document.querySelectorAll('#calc-panel-fitrah input, #calc-panel-maal input, #calc-panel-fidyah input').forEach(i => i.addEventListener('input', refresh));
document.querySelectorAll('input[name=beras], input[name=haul]').forEach(r => r.addEventListener('change', refresh));

// ===================== SIMPAN KE RIWAYAT =====================
document.querySelectorAll('[data-save-calc]').forEach(btn => {
    btn.addEventListener('click', async () => {
        const type = btn.dataset.saveCalc;
        let inputData = {}, resultData = {}, totalNilai = 0;

        if (type === 'zakat_fitrah') {
            const jiwa = Math.max(1, parseInt($('fitrahJiwa').value||1));
            const jenis = document.querySelector('input[name=beras]:checked').value;
            const harga = jenis==='banjar' ? parseRupiah($('hargaBanjar').value) : parseRupiah($('hargaLain').value);
            totalNilai = 2.5*jiwa*harga;
            inputData = { jiwa, jenis_beras: jenis==='banjar'?'Beras Banjar':($('namaBerasLain').value||'Beras Lain'), harga_per_kg: harga };
            resultData = { total_beras_kg: 2.5*jiwa, total_liter: 3.5*jiwa, total_rupiah: totalNilai };
        }
        else if (type === 'zakat_maal') {
            const harta = parseRupiah($('maalHarta').value), emas = parseRupiah($('maalEmas').value);
            const haul = document.querySelector('input[name=haul]:checked').value;
            const nisab = 85*emas, wajib = harta>=nisab && haul==='ya';
            totalNilai = wajib ? Math.round(harta*0.025) : 0;
            inputData = { harta, emas_per_gram: emas, haul };
            resultData = { nisab, status: wajib?'wajib':'tidak_wajib', zakat: totalNilai };
        }
        else if (type === 'fidyah') {
            const hari = Math.max(1, parseInt($('fidyahHari').value||1)), harga = parseRupiah($('fidyahHarga').value);
            totalNilai = hari*harga;
            inputData = { hari, harga_per_porsi: harga };
            resultData = { total_beras_kg: 0.75*hari, total_rupiah: totalNilai };
        }
        else if (type === 'wariq') {
            if (!window.__wariqResult) { alert('Klik "Hitung Pembagian" terlebih dahulu.'); return; }
            const r = window.__wariqResult;
            totalNilai = r.hartaBersih || r.totalHarta;
            inputData = {
                total_harta: r.totalHarta,
                hutang: r.potongan.hutang, biaya_pemakaman: r.potongan.biaya_pemakaman, wasiat: r.potongan.wasiat,
                pewaris_jk: document.querySelector('input[name=pewarisJk]:checked').value,
                jumlah_anak_l: parseInt($('wariqAnakL').value||0),
                jumlah_anak_p: parseInt($('wariqAnakP').value||0),
                jumlah_cucu_l: parseInt($('wariqCucuL').value||0),
                jumlah_cucu_p: parseInt($('wariqCucuP').value||0),
                jumlah_saudara_l: parseInt($('wariqSaudaraL').value||0),
                jumlah_saudara_p: parseInt($('wariqSaudaraP').value||0),
                jumlah_saudara_seibu: parseInt($('wariqSaudaraSeibu').value||0),
                ada_ayah: $('wariqAyah').checked,
                ada_ibu: $('wariqIbu').checked,
                ada_kakek: $('wariqKakek').checked,
                ada_nenek_ibu: $('wariqNenekIbu').checked,
                ada_nenek_ayah: $('wariqNenekAyah').checked,
                ada_istri: $('wariqIstri').checked,
                ada_suami: $('wariqSuami').checked
            };
            resultData = { hasil: r.hasil, harta_bersih: r.hartaBersih, total: r.hartaBersih };
        }
        else if (type === 'zakat_penghasilan') {
            const v = parseRupiah($('penghasilanBulan').value);
            const r = await calcServer('zakat_penghasilan', { penghasilan_bulan: v });
            totalNilai = r.zakat_bulanan;
            inputData = { penghasilan_bulan: v };
            resultData = { zakat_bulanan: r.zakat_bulanan, zakat_tahunan: r.zakat_tahunan, total: r.zakat_bulanan };
        }
        else if (type === 'zakat_pertanian') {
            const irigasi = document.querySelector('input[name=irigasi]:checked').value;
            const v = parseRupiah($('pertanianPanen').value);
            const r = await calcServer('zakat_pertanian', { hasil_panen_kg: v, tipe_pengairan: irigasi });
            totalNilai = r.zakat;
            inputData = { hasil_panen_kg: v, tipe_pengairan: irigasi };
            resultData = { zakat: r.zakat, nisab: r.nisab, total: r.zakat };
        }
        else if (type === 'zakat_perdagangan') {
            const p = {
                modal: parseRupiah($('dagModal').value), piutang: parseRupiah($('dagPiutang').value),
                persediaan: parseRupiah($('dagPersediaan').value), utang: parseRupiah($('dagUtang').value),
                harga_emas: parseRupiah($('dagEmas').value), sudah_haul: $('dagHaul').checked
            };
            const r = await calcServer('zakat_perdagangan', p);
            totalNilai = r.zakat;
            inputData = p;
            resultData = { total_harta: r.total_harta, nisab: r.nisab, zakat: r.zakat, total: r.zakat };
        }

        const body = new URLSearchParams();
        body.append('_token', CSRF);
        Object.entries(inputData).forEach(([k,v]) => body.append('input_data['+k+']', v));
        Object.entries(resultData).forEach(([k,v]) => {
            if (typeof v === 'object') body.append('result_data['+k+']', JSON.stringify(v));
            else body.append('result_data['+k+']', v);
        });
        body.append('total_nilai', totalNilai);

        try {
            const res = await fetch(ROUTE_SAVE.replace(':type', type), {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': CSRF },
                body: body.toString()
            });
            if (res.ok || res.redirected) {
                const old = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-check mr-2"></i> Tersimpan';
                btn.classList.add('bg-emerald-600');
                setTimeout(() => { btn.innerHTML = old; btn.classList.remove('bg-emerald-600'); window.location.reload(); }, 1200);
            } else alert('Gagal menyimpan riwayat.');
        } catch(e) { alert('Gagal menyimpan: ' + e.message); }
    });
});

calcFitrah(); calcMaal(); calcFidyah();
calcPenghasilan(); calcPertanian(); calcPerdagangan();

// Blok hijau otomatis utk kartu "Berjumlah" & "Ahli Waris Tunggal"
(function () {
    function applyActiveStyle(el, isActive) {
        if (!el) return;
        if (isActive) {
            el.classList.add('active');
            el.style.setProperty('background-color', 'rgba(36, 108, 66, 0.82)', 'important');
            el.style.setProperty('border', '1px solid rgba(230, 179, 86, 0.85)', 'important');
            el.style.setProperty('box-shadow', '0 6px 18px rgba(0, 0, 0, 0.28)', 'important');
            el.querySelectorAll('div').forEach(function (d) {
                d.style.setProperty('color', '#ffffff', 'important');
            });
        } else {
            el.classList.remove('active');
            el.style.removeProperty('background-color');
            el.style.removeProperty('border');
            el.style.removeProperty('box-shadow');
            el.querySelectorAll('div').forEach(function (d) {
                d.style.removeProperty('color');
            });
        }
    }

    function syncWariqCards() {
        document.querySelectorAll('#calc-panel-wariq input[type="number"]').forEach(function (inp) {
            if (!inp.id || inp.id === 'wariqJumlahIstri') return;
            var card = inp.closest('.rounded-2xl');
            var v = parseInt(inp.value, 10) || 0;
            applyActiveStyle(card, v > 0);
        });

        document.querySelectorAll('#calc-panel-wariq input[type="checkbox"]').forEach(function (cb) {
            if (cb.id === 'wariqIstri') return;
            var card = cb.closest('label');
            applyActiveStyle(card, cb.checked);
        });
    }

    document.addEventListener('input', function (e) {
        if (e.target && e.target.closest('#calc-panel-wariq')) {
            syncWariqCards();
        }
    });

    document.addEventListener('change', function (e) {
        if (e.target && e.target.closest('#calc-panel-wariq')) {
            syncWariqCards();
        }
    });

    syncWariqCards();
})();
</script>

<script>
// ============================================================
// WARNA TOMBOL JENIS KELAMIN PEWARIS (dark-only) — script
// terpisah agar tetap jalan walau ada error di script lain.
// ============================================================
(function () {
    function applyPewarisColors() {
        var dark = document.body.classList.contains('dark-mode');
        document.querySelectorAll('input[name="pewarisJk"]').forEach(function (r) {
            var d = r.nextElementSibling;
            if (!d) return;
            if (dark) {
                d.style.backgroundColor = r.checked ? '#EDE2CE' : '#14261C';
                d.style.borderColor = r.checked ? '#D2B48C' : 'rgba(194,178,128,0.40)';
                d.style.color = r.checked ? '#14261C' : '#F5DEB3';
                d.style.fontWeight = '600';
            } else {
                d.style.backgroundColor = d.style.borderColor = d.style.color = d.style.fontWeight = '';
            }
        });
    }
    document.querySelectorAll('input[name="pewarisJk"]').forEach(function (r) {
        r.addEventListener('change', applyPewarisColors);
    });
    applyPewarisColors();
    if (window.MutationObserver) {
        new MutationObserver(applyPewarisColors).observe(document.body,
            { attributes: true, attributeFilter: ['class'] });
    }
})();
</script>

@endsection