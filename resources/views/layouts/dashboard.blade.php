<!DOCTYPE html>
<html lang="id" data-turbo-progress-bar="false">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('Dashboard — E-Zakat'))</title>
    <!-- Polyfill awal untuk window.ezOnReady -->
    <script>
        window.ezOnReady = window.ezOnReady || (function () {
            var queue = [];
            function ready(fn) { if (typeof fn === 'function') queue.push(fn); }
            ready.flush = function () { while (queue.length) { requestAnimationFrame(queue.shift()); } };
            return ready;
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Amiri:wght@400;700&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body{font-family:'Poppins',sans-serif}
        @keyframes slideUpSmooth {
            from { opacity: 0.6; transform: translateY(26px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .anim-dashboard { animation: slideUpSmooth 1s cubic-bezier(0.22, 0.61, 0.36, 1) both; }

      .sidebar-ornament-img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center; /* Memastikan bagian atas (rantai lampion) menempel sempurna di paling atas */
    pointer-events: none;
    z-index: 0;
    opacity: 0.5;
}
        /* ============================================================ */
        /* LAMPION DITURUNKAN + RANTAI GANTUNG KELIHATAN PENUH          */
        /* ============================================================ */
        .header-lantern-behind {
            position: fixed;
            top: 38px; /* Diturunkan lagi supaya rantai dan badan lampion kelihatan penuh */
            right: 16px;
            z-index: 10; /* Menimpa konten, seperti perilaku semula */
            pointer-events: none;
            filter: drop-shadow(0 0 12px rgba(245, 158, 11, 0.65));
        }

        .candle-flicker {
            animation: candlePulse 1.8s ease-in-out infinite alternate;
            transform-origin: center;
        }
        @keyframes candlePulse {
            0% { opacity: 0.7; transform: scale(0.94); }
            100% { opacity: 1; transform: scale(1.08); }
        }
    
/* Logo E-Zakat: bingkai lapisan rapi (Light default) + Dark overlay */
.ez-logo-badge {
    transition: background-color .25s ease, border-color .25s ease, box-shadow .25s ease;
}
body.dark-mode .ez-logo-badge {
    background: rgba(255,255,255,0.15) !important;
    border: 1px solid rgba(194,178,128,0.35) !important;
    box-shadow: none !important;
}
</style>
    @yield('head')

    <!-- MATIKAN SERVICE WORKER: unregister + bersihkan cache lama agar selalu fresh -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.getRegistrations().then(function (regs) {
                    regs.forEach(function (reg) { reg.unregister(); });
                });
                if (window.caches && caches.keys) {
                    caches.keys().then(function (keys) {
                        keys.forEach(function (k) { caches.delete(k); });
                    });
                }
            });
        }
    </script>
<style>
body.dark-mode body:not(.dark-mode) aside .rounded-xl.bg-cream.p-1 {
  background: transparent !important;
  border: none !important;
  box-shadow: none !important;
}
aside .rounded-xl.bg-cream.p-1 {
  background: rgba(255,255,255,0.14) !important;
  -webkit-backdrop-filter: blur(8px) !important;
  backdrop-filter: blur(8px) !important;
  border: 1px solid rgba(255,255,255,0.28) !important;
  box-shadow: 0 4px 20px rgba(0,0,0,0.25) !important;
}
<style>
</style>
<style>
/* Dekorasi sidebar & header (light mode) */
body:not(.dark-mode) #sidebar {
  background: linear-gradient(180deg,#1d5b37 0%, #246c42 45%, #1f6140 100%) !important;
}
body:not(.dark-mode) #sidebar .sidebar-ornament-img { opacity:0.62; }
body:not(.dark-mode) #sidebar::before{
  content:""; position:absolute; inset:-46px auto auto -46px; width:190px; height:190px;
  border-radius:50%; background: radial-gradient(circle, rgba(255,255,255,0.14), transparent 70%); pointer-events:none; z-index:0;
}
body:not(.dark-mode) #sidebar::after{
  content:""; position:absolute; inset:auto -70px -70px auto; width:240px; height:240px;
  border-radius:50%; background: radial-gradient(circle, rgba(200,157,68,0.38), transparent 70%); pointer-events:none; z-index:0;
}
body:not(.dark-mode) header.sticky {
  background: linear-gradient(90deg,#1d5b37, #246c42 60%, #2f7a4d) !important;
  border-bottom: 2px solid rgba(200,157,68,0.45) !important;
}
/* Pertegas warna menu & label sidebar (light) */
body:not(.dark-mode) #sidebar nav a { border:1px solid transparent; transition:all .15s ease; }
body:not(.dark-mode) #sidebar nav a:hover { border-color:rgba(230,179,86,0.45); background:rgba(255,255,255,0.08); }
body:not(.dark-mode) #sidebar nav a.bg-white { border-color:rgba(230,179,86,0.55); box-shadow:0 2px 10px rgba(200,157,68,0.25); }
body:not(.dark-mode) #sidebar nav a.bg-white i { color:#c89d44; }
body:not(.dark-mode) #sidebar nav .text-cream\/50 { color:rgba(230,179,86,0.85) !important; font-weight:700; letter-spacing:.14em; }
body:not(.dark-mode) #sidebar div[class*="bg-white/10"] { border:1px solid rgba(230,179,86,0.25); }

body:not(.dark-mode) header.sticky::before{
  content:""; position:absolute; inset:0 auto auto 0; width:100%; height:100%;
  background: radial-gradient(circle at 92% 50%, rgba(200,157,68,0.20), transparent 45%); pointer-events:none;
}
</style>
</style>
</head>
<body class="text-oliveDark relative overflow-hidden bg-zy-bg" style="height:100vh">

<!-- LATAR ORNAMEN ISLAMI UTAMA -->
<div class="absolute inset-0 w-full h-full pointer-events-none select-none z-0" aria-hidden="true">
    <div class="absolute inset-0 zy-zy-grad"></div>
    <svg class="absolute inset-0 w-full h-full zy-star" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
        <defs>
            <pattern id="zy-star-pat-db" x="0" y="0" width="80" height="80" patternUnits="userSpaceOnUse">
                <path d="M 40,0 L 48,16 L 64,8 L 56,24 L 72,32 L 56,40 L 72,48 L 56,56 L 64,72 L 48,64 L 40,80 L 32,64 L 16,72 L 24,56 L 8,48 L 24,40 L 8,32 L 24,24 L 16,8 L 32,16 Z" fill="none" stroke="currentColor" stroke-width="1.1"/>
                <path d="M 0,0 L 12,6 L 6,12 Z M 80,0 L 68,6 L 74,12 Z M 0,80 L 12,74 L 6,68 Z M 80,80 L 68,74 L 74,68 Z" fill="none" stroke="currentColor" stroke-width="0.8"/>
                <circle cx="40" cy="40" r="7" fill="none" stroke="currentColor" stroke-width="0.7"/>
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#zy-star-pat-db)" />
    </svg>
</div>

<!-- LAMPION KANAN ATAS (disamakan dengan lampion beranda) -->
<div class="header-lantern-behind hidden sm:block">
<svg width="150" height="312" viewBox="0 0 260 540" fill="none" xmlns="http://www.w3.org/2000/svg" class="drop-shadow-md">
                <defs>
                    <radialGradient id="zy-glow-r" cx="50%" cy="48%" r="48%">
                        <stop offset="0%" stop-color="#fffcf0" stop-opacity="0.98"/>
                        <stop offset="42%" stop-color="#f5c74e" stop-opacity="0.8"/>
                        <stop offset="88%" stop-color="#bf801a" stop-opacity="0.2"/>
                        <stop offset="100%" stop-color="#8a5606" stop-opacity="0"/>
                    </radialGradient>
                    <linearGradient id="zy-brass2" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#8c661c"/>
                        <stop offset="25%" stop-color="#d4a742"/>
                        <stop offset="50%" stop-color="#fadb82"/>
                        <stop offset="75%" stop-color="#c99732"/>
                        <stop offset="100%" stop-color="#7a5512"/>
                    </linearGradient>
                </defs>
                <line x1="65" y1="0" x2="65" y2="95" class="zy-lantern-line" stroke-width="1.6" stroke-dasharray="3.5 3.5"/>
                <g transform="translate(65, 45)">
                    <polygon points="0,-13 3.8,-3.8 13,-3.8 5.5,2.5 8.5,12 0,6.5 -8.5,12 -5.5,2.5 -13,-3.8 -3.8,-3.8" fill="url(#zy-brass2)"/>
                    <circle cx="0" cy="0" r="2.5" fill="#fff8e7"/>
                </g>
                <circle cx="65" cy="95" r="7" stroke="url(#zy-brass2)" stroke-width="2.2" fill="none"/>
                <path d="M 42 118 C 42 104, 88 104, 88 118 L 84 130 L 46 130 Z" fill="url(#zy-brass2)"/>
                <ellipse cx="65" cy="190" rx="30" ry="48" fill="url(#zy-glow-r)"/>
                <path d="M 46 130 L 26 178 L 36 242 L 65 264 L 94 242 L 104 178 L 84 130 Z" fill="none" stroke="url(#zy-brass2)" stroke-width="2.5"/>
                <line x1="65" y1="130" x2="65" y2="264" stroke="url(#zy-brass2)" stroke-width="2.2"/>
                <path d="M 33 165 Q 65 180 97 165 M 30 205 Q 65 224 100 205 M 34 230 Q 65 244 96 230" stroke="#fadb82" stroke-width="1.2" fill="none" opacity="0.9"/>
                <g transform="translate(65, 190)">
                    <polygon points="0,-8 2,-2 8,-2 3,1 5,7 0,4 -5,7 -3,1 -8,-2 -2,-2" fill="#ffffff" opacity="0.85"/>
                </g>
                <path d="M 36 242 L 46 270 L 84 270 L 94 242 Z" fill="url(#zy-brass2)"/>
                <line x1="185" y1="0" x2="185" y2="230" class="zy-lantern-line" stroke-width="1.6" stroke-dasharray="3.5 3.5"/>
                <g transform="translate(185, 75)">
                    <polygon points="0,-14 4,-4 14,-4 6,3 9,13 0,7 -9,13 -6,3 -14,-4 -4,-4" fill="url(#zy-brass2)"/>
                    <circle cx="0" cy="0" r="3" fill="#fff8e7"/>
                </g>
                <g transform="translate(185, 160)">
                    <polygon points="0,-12 3.5,-3.5 12,-3.5 5,2.5 8,11 0,6 -8,11 -5,2.5 -12,-3.5 -3.5,-3.5" fill="url(#zy-brass2)"/>
                    <circle cx="0" cy="0" r="2.5" fill="#fff8e7"/>
                </g>
                <circle cx="185" cy="230" r="7.5" stroke="url(#zy-brass2)" stroke-width="2.2" fill="none"/>
                <path d="M 160 254 C 160 238, 210 238, 210 254 L 205 268 L 165 268 Z" fill="url(#zy-brass2)"/>
                <ellipse cx="185" cy="335" rx="34" ry="54" fill="url(#zy-glow-r)"/>
                <path d="M 165 268 L 142 320 L 153 392 L 185 416 L 217 392 L 228 320 L 205 268 Z" fill="none" stroke="url(#zy-brass2)" stroke-width="2.6"/>
                <line x1="185" y1="268" x2="185" y2="416" stroke="url(#zy-brass2)" stroke-width="2.2"/>
                <path d="M 150 305 Q 185 322 220 305 M 146 350 Q 185 370 224 350 M 151 380 Q 185 395 219 380" stroke="#fadb82" stroke-width="1.2" fill="none" opacity="0.9"/>
                <g transform="translate(185, 335)">
                    <polygon points="0,-9 2.5,-2.5 9,-2.5 4,1.5 6,8 0,4.5 -6,8 -4,1.5 -9,-2.5 -2.5,-2.5" fill="#ffffff" opacity="0.9"/>
                </g>
                <path d="M 153 392 L 164 424 L 206 424 L 217 392 Z" fill="url(#zy-brass2)"/>
                <path d="M 185 424 L 185 452 M 185 452 C 180 464, 190 464, 185 476 C 180 464, 190 464, 185 452" stroke="url(#zy-brass2)" stroke-width="2.2" fill="#f5ce62"/>
            </svg>
</div>

<div class="flex relative z-10" style="height:100vh">
    {{-- Sidebar Kiri --}}
    <aside id="sidebar" class="fixed lg:sticky top-0 z-50 w-[260px] h-screen bg-olive text-white flex flex-col -translate-x-full lg:translate-x-0 transition-transform relative overflow-hidden">
        
        <!-- GAMBAR ORNAMEN EMAS DENGAN OPASITI JELAS -->
        <img src="{{ asset('images/sidebar-ornament.png') }}" alt="Sidebar Ornament" class="sidebar-ornament-img">

        <div class="h-[64px] flex items-center gap-3 px-5 border-b border-white/10 relative z-10">
            <!-- Logo Baru E-Zakat -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="ez-logo-badge w-10 h-10 rounded-2xl bg-cream p-1 flex items-center justify-center ring-2 ring-cream3 shadow-md overflow-hidden shrink-0">
    <img src="{{ asset('images/logo.png') }}" alt="E-Zakat Logo" class="w-full h-full object-contain" fetchpriority="high" decoding="async">
                </div>
                <div class="leading-tight">
                    <div class="font-extrabold text-sm tracking-wide">{{ __('E-ZAKAT') }}</div>
                    <div class="text-[10px] tracking-[0.18em] text-cream/70 -mt-0.5">{{ __('DASHBOARD') }}</div>
                </div>
            </a>
            <button onclick="toggleSidebar()" class="lg:hidden ml-auto w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center text-cream"><i class="fa-solid fa-xmark text-sm"></i></button>
        </div>

        @php $u = auth()->user(); @endphp
        <div class="px-4 py-4 border-b border-white/10 relative z-10">
            <div class="flex items-center gap-3 bg-white/10 rounded-2xl p-3 backdrop-blur-md border border-white/10">
                <img id="sidebarAvatarImg" src="{{ $u->avatarUrl() }}" alt="" class="w-10 h-10 rounded-full object-cover ring-2 ring-gold/70 shrink-0 {{ $u->avatar ? '' : 'hidden' }}">
                <span id="sidebarAvatarInitials" class="w-10 h-10 rounded-full bg-cream text-olive flex items-center justify-center font-bold shadow-inner shrink-0 {{ $u->avatar ? 'hidden' : '' }}">{{ $u->initials() }}</span>
                <div class="min-w-0">
                    <div class="text-sm font-semibold truncate">{{ $u->name }}</div>
                    <div class="text-[10px] text-cream/70 truncate">{{ $u->roleLabel() }}</div>
                </div>
            </div>
        </div>

        <nav class="flex-1 min-h-0 overflow-y-auto px-3 py-4 space-y-1 relative z-10">
            <div class="text-[10px] tracking-[0.16em] text-cream/50 px-3 mb-2">{{ __('Menu') }}</div>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('dashboard*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-gauge-high w-4"></i> {{ __('Dashboard') }}</a>

            @if($u->isSuperAdmin())
                <div class="text-[10px] tracking-[0.16em] text-cream/50 px-3 mt-4 mb-2">{{ __('Manajemen') }}</div>
                <a href="{{ route('super.users') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('super.users') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-users w-4"></i> {{ __('Manajemen User') }}</a>
                <a href="{{ route('super.locations') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('super.locations') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-map-location-dot w-4"></i> {{ __('Semua Lokasi') }}</a>
                <a href="{{ route('admin.holidays.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.holidays.*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-star-and-crescent w-4"></i> {{ __('Banner Hari Raya') }}</a>

                <div class="text-[10px] tracking-[0.16em] text-cream/50 px-3 mt-4 mb-2">{{ __('Pemantauan') }}</div>
                <a href="{{ route('super.activity') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('super.activity') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-clock-rotate-left w-4"></i> {{ __('Aktivitas Login') }}</a>
                <a href="{{ route('super.feedback') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('super.feedback') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-comment-dots w-4"></i> {{ __('Masukan Warga') }}</a>

                <div class="text-[10px] tracking-[0.16em] text-cream/50 px-3 mt-4 mb-2">{{ __('Sistem') }}</div>
                <a href="{{ route('super.settings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('super.settings*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-gear w-4"></i> {{ __('Pengaturan') }}</a>
            @endif

            @if($u->isAdmin())
                <div class="text-[10px] tracking-[0.16em] text-cream/50 px-3 mt-4 mb-2">{{ __('Operasional') }}</div>
                <a href="{{ route('admin.baznas') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.baznas') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-users w-4"></i> {{ __('Kelola Warga Zakat') }}</a>
                <a href="{{ route('admin.zakat-requests') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.zakat-requests*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-paper-plane w-4"></i> {{ __('Pengajuan Hitung Waris') }}</a>
                <a href="{{ route('admin.beras.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.beras.*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-wheat-awn w-4"></i> {{ __('Harga Beras Banjar') }}</a>
                <a href="{{ route('admin.locations.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.locations.*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-map-location-dot w-4"></i> {{ __('Kelola Lokasi') }}</a>
                <a href="{{ route('admin.usul-zakat') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.usul-zakat*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-hand-holding-heart w-4"></i> {{ __('Usul Zakat') }}</a>

                <div class="text-[10px] tracking-[0.16em] text-cream/50 px-3 mt-4 mb-2">{{ __('Laporan & Masukan') }}</div>
                <a href="{{ route('admin.skm') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.skm*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-clipboard-question w-4"></i> {{ __('Kepuasan Masyarakat') }}</a>
                <a href="{{ route('admin.feedback') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.feedback') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-comment-dots w-4"></i> {{ __('Masukan Warga') }}</a>

                <div class="text-[10px] tracking-[0.16em] text-cream/50 px-3 mt-4 mb-2">{{ __('Sistem') }}</div>
                <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.settings*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-gear w-4"></i> {{ __('Pengaturan') }}</a>
            @endif

            @if($u->isUser())
                <div class="text-[10px] tracking-[0.16em] text-cream/50 px-3 mt-4 mb-2">{{ __('Utama') }}</div>
                <a href="{{ route('user.calculators') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('user.calculators*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-calculator w-4"></i> {{ __('Kalkulator Zakat & Waris') }}</a>
                <a href="{{ route('user.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('user.profile*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-id-card w-4"></i> {{ __('Profil & Data Diri') }}</a>
                <a href="{{ route('user.histories') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('user.histories*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-clock-rotate-left w-4"></i> {{ __('Riwayat Perhitungan') }}</a>

                <div class="text-[10px] tracking-[0.16em] text-cream/50 px-3 mt-4 mb-2">{{ __('Layanan') }}</div>
                <a href="{{ route('user.zakat-request') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('user.zakat-request*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-paper-plane w-4"></i> {{ __('Ajukan Hitung Waris') }}</a>
                <a href="{{ route('user.usul-zakat') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('user.usul-zakat*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-hand-holding-heart w-4"></i> {{ __('Usul Zakat') }}</a>
                <a href="{{ route('skm.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('skm*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-clipboard-question w-4"></i> {{ __('Survei Kepuasan') }}</a>
                <a href="{{ route('user.feedback') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('user.feedback*') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-comment-dots w-4"></i> {{ __('Kritik & Saran') }}</a>

                <div class="text-[10px] tracking-[0.16em] text-cream/50 px-3 mt-4 mb-2">{{ __('Pengaturan & Info') }}</div>
                <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('settings.index') ? 'bg-white text-olive font-semibold shadow' : 'text-cream hover:bg-white/10' }}"><i class="fa-solid fa-gear w-4"></i> {{ __('Pengaturan') }}</a>
                <a href="{{ url('/direktori') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-cream hover:bg-white/10"><i class="fa-solid fa-map-location-dot w-4"></i> {{ __('Lokasi Penyaluran') }}</a>
                <a href="{{ url('/panduan') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-cream hover:bg-white/10"><i class="fa-solid fa-book-open w-4"></i> {{ __('Panduan Zakat') }}</a>
            @endif

            <div class="text-[10px] tracking-[0.16em] text-cream/50 px-3 mt-4 mb-2">{{ __('Publik') }}</div>
            <a href="{{ url('/beranda') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-cream hover:bg-white/10"><i class="fa-solid fa-house w-4"></i> {{ __('Beranda Situs') }}</a>
        </nav>

        <div class="p-3 border-t border-white/10 relative z-10 flex-shrink-0">
            <form method="POST" action="{{ route('logout') }}" onsubmit="event.preventDefault()">
                @csrf
                <button type="button" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-red-500/20 border border-red-400/35 text-red-100 font-semibold hover:bg-red-600 hover:border-red-500 hover:text-white hover:shadow-md transition-all duration-200"
                    data-title="{{ __('Keluar') }}"
                    data-message="{{ __('Yakin ingin keluar dari akun ini?') }}"
                    data-action="{{ route('logout') }}"
                    data-method="POST"
                    data-icon="fa-solid fa-right-from-bracket"
                    data-submit-label="{{ __('Ya, Keluar') }}"
                    data-cancel-label="{{ __('Batal') }}"
                    data-submit-class="bg-red-600 hover:bg-red-700"
                    onclick="event.preventDefault(); confirmDelete({ title: this.dataset.title, message: this.dataset.message, action: this.dataset.action, method: this.dataset.method, icon: this.dataset.icon, submitLabel: this.dataset.submitLabel, cancelLabel: this.dataset.cancelLabel, submitClass: this.dataset.submitClass })"><i class="fa-solid fa-right-from-bracket w-4"></i> {{ __('Keluar') }}</button>
            </form>
        </div>
    </aside>

    <div id="overlay" onclick="toggleSidebar()" class="hidden fixed inset-0 bg-black/40 z-40 lg:hidden"></div>

    {{-- Main Content --}}
    <div class="flex-1" style="height:100vh;display:flex;flex-direction:column;min-width:0">
        <!-- HEADER ATAS KANAN -->
        <header class="sticky top-0 z-30 bg-olive/95 backdrop-blur border-b border-gold/30 shadow-sm" style="flex-shrink:0">
            <div class="px-4 lg:px-8 h-[64px] flex items-center justify-between">
                <div class="flex items-center gap-3 min-w-0">
                    <button onclick="toggleSidebar()" class="lg:hidden w-10 h-10 bg-white border border-cream3 rounded-xl flex items-center justify-center text-oliveDark"><i class="fa-solid fa-bars"></i></button>
                    <div class="min-w-0">
                        <div class="font-bold text-white text-sm lg:text-base truncate max-w-[52vw] lg:max-w-md">@yield('page-title','Dashboard')</div>
                        <div class="text-xs text-cream/70 hidden sm:block truncate max-w-[52vw] lg:max-w-md">@yield('page-sub','')</div>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-xs pr-6">
                <div id="bellWrap" class="relative">
                    <button type="button" onclick="toggleNotif(event)" aria-haspopup="true" aria-expanded="false" class="relative w-9 h-9 rounded-full bg-white/15 border border-white/20 text-white hover:bg-white/25 transition flex items-center justify-center" title="{{ __('Notifikasi') }}">
                        <i class="fa-solid fa-bell text-sm"></i>
                        @if($u->unreadNotificationCount() > 0)
                            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-gold text-oliveDark text-[10px] font-bold flex items-center justify-center">{{ $u->unreadNotificationCount() }}</span>
                        @endif
                    </button>

                    <div id="notifPanel" class="hidden notif-dropdown absolute right-0 top-full mt-2 w-80 sm:w-96 rounded-2xl border shadow-2xl overflow-hidden z-50">
                        <div class="notif-head px-4 py-3 border-b border-cream3/70 flex items-center justify-between bg-olive/5">
                            <span class="notif-head-title font-bold text-sm text-oliveDark">{{ __('🔔 Notifikasi') }}</span>
                            <span class="notif-head-count text-[10px] font-semibold text-olive/60">{{ __('Belum dibaca:') }} {{ $u->unreadNotificationCount() }}</span>
                        </div>
                        <div class="max-h-80 overflow-auto divide-y divide-cream3/60 bg-white">
                            @forelse($u->notifications()->latest()->take(6)->get() as $n)
                                <div class="px-4 py-3 {{ $n->read_at ? '' : 'bg-olive/5' }}">
                                    <div class="flex items-start gap-2.5">
                                        <span class="mt-1.5 w-2 h-2 rounded-full shrink-0 {{ $n->read_at ? 'bg-cream3' : 'bg-gold' }}"></span>
                                        <div class="min-w-0 flex-1">
                                            <div class="notif-title text-sm font-semibold text-oliveDark leading-snug">{{ $n->localized_title }}</div>
                                            <div class="notif-msg text-xs text-olive/60 mt-0.5 line-clamp-2">{{ $n->localized_message }}</div>
                                            <div class="notif-time text-[10px] text-olive/40 mt-1">{{ $n->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="notif-empty p-8 text-center text-sm text-olive/50">{{ __('Tidak ada notifikasi.') }}</div>
                            @endforelse
                        </div>
                        <a href="{{ route('notifications.index') }}" class="block text-center py-2.5 text-sm font-bold bg-olive text-white hover:brightness-110 transition">{{ __('Lihat semua notifikasi') }}</a>
                    </div>
                </div>
                    <button id="themeToggleDash" type="button" class="w-9 h-9 rounded-full bg-white/15 border border-white/20 text-white hover:bg-white/25 transition flex items-center justify-center" title="{{ __('Mode gelap / terang') }}"><i id="themeIconDash" class="fa-solid fa-moon"></i></button>
                    <span class="hidden sm:inline bg-white/15 border border-white/20 px-3 py-1.5 rounded-full text-white"><i class="fa-regular fa-calendar mr-1"></i> {{ now()->translatedFormat('d M Y') }}</span>
                    @if($u->isUser())
                    <a href="{{ route('user.profile') }}" class="hidden sm:inline-flex items-center gap-2 bg-white/15 border border-white/25 px-3 py-1.5 rounded-full text-white font-bold hover:bg-white/30 transition" title="{{ __('Buka Profil') }}">
                        <img src="{{ $u->avatarUrl() }}" alt="" class="header-avatar w-6 h-6 rounded-full object-cover {{ $u->avatar ? '' : 'hidden' }}">
                        <i class="header-avatar-icon fa-solid fa-id-card text-[10px] {{ $u->avatar ? 'hidden' : '' }}"></i> {{ $u->name }}</a>
                    @elseif($u->isAdmin())
                    <a href="{{ route('admin.settings') }}" class="hidden sm:inline-flex items-center gap-2 bg-white/15 border border-white/25 px-3 py-1.5 rounded-full text-white font-bold hover:bg-white/30 transition" title="{{ __('Buka Pengaturan') }}">
                        <img src="{{ $u->avatarUrl() }}" alt="" class="header-avatar w-6 h-6 rounded-full object-cover {{ $u->avatar ? '' : 'hidden' }}">
                        <i class="header-avatar-icon fa-solid fa-id-card text-[10px] {{ $u->avatar ? 'hidden' : '' }}"></i> {{ $u->name }}</a>
                    @else
                    <span class="hidden sm:inline-flex items-center gap-2 bg-white/15 border border-white/25 px-3 py-1.5 rounded-full text-white font-bold"><i class="fa-solid fa-id-card text-[10px]"></i> {{ $u->name }}</span>
                    @endif
                </div>
            </div>
        </header>

        <div class="p-4 lg:p-8 anim-dashboard {{ ((str_starts_with(optional(request()->route())->getName() ?? '', 'super.') || str_starts_with(optional(request()->route())->getName() ?? '', 'admin.') || (optional(request()->route())->getName() === 'dashboard' && (auth()->user()?->role ?? '') !== 'user')) ? 'super-page' : '') }}" style="flex:1 1 0%;min-height:0;overflow-y:auto;overflow-x:hidden">
            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-4 py-3 text-sm flex items-center gap-2"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl px-4 py-3 text-sm flex items-center gap-2"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl px-4 py-3 text-sm">
                    <div class="font-semibold mb-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ __('Periksa kembali input Anda:') }}</div>
                    <ul class="list-disc list-inside text-xs space-y-0.5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>


<script>
    function toggleSidebar(){
        const s=document.getElementById('sidebar'), o=document.getElementById('overlay');
        s.classList.toggle('-translate-x-full'); o.classList.toggle('hidden');
    }
    function toggleNotif(e){
        e.stopPropagation();
        document.getElementById('notifPanel')?.classList.toggle('hidden');
    }
    document.addEventListener('click', function(e){
        const panel = document.getElementById('notifPanel');
        if (!panel || panel.classList.contains('hidden')) return;
        const wrap = document.getElementById('bellWrap');
        if (!wrap || !wrap.contains(e.target)) panel.classList.add('hidden');
    });
    (function(){
        const btn = document.getElementById('themeToggleDash');
        // Fungsi global: terapkan tema + sinkronkan IKON navbar & RADIO kartu tema.
        window.EZApplyTheme = function(dark){
            document.documentElement.classList.toggle('dark', !!dark);
            document.body.classList.toggle('dark-mode', !!dark);
            document.querySelectorAll('#themeIconDash, #themeIcon').forEach(function(ic){
                ic.className = dark ? 'fa-solid fa-sun text-earth' : 'fa-solid fa-moon';
            });
            document.querySelectorAll('input[name="theme"]').forEach(function(r){
                r.checked = (r.value === 'dark') === !!dark;
            });
        };
        function init(){ window.EZApplyTheme(localStorage.getItem('theme') === 'dark'); }
        init();
        btn?.addEventListener('click', function(){
            const dark = localStorage.getItem('theme') !== 'dark';
            localStorage.setItem('theme', dark ? 'dark' : 'light');
            window.EZApplyTheme(dark);
        });
        // Sinkron lintas-tab
        window.addEventListener('storage', function(e){
            if (e.key === 'theme') window.EZApplyTheme(localStorage.getItem('theme') === 'dark');
        });
    })();
</script>
@yield('scripts')
<x-confirm-delete />
</body>
</html>