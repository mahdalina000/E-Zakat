/* ============================================================
   E-Zakat — Smooth Page Transition (SPA-feel)
   Dipakai oleh SEMUA layout (app, welcome, guest, dashboard)
   Tidak butuh library eksternal.
   Prinsip: CEPAT — konten tampil langsung, reveal hanya untuk
   konten di bawah layar (agar scroll tetap smooth).
   ============================================================ */
(function () {
    'use strict';

    // ---- 0. State & Util ----
    const isNav = sessionStorage.getItem('zy_nav') === '1';
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hasTurbo = !!(window.Turbo);
    // Elemen konten yang disembunyikan selama preview skeleton (Dashboard).
    // Dimulihkan saat skeleton dihapus agar tidak macet.
    let hiddenContent = null;

    // ---- 2. Deteksi konten utama (robust untuk semua layout) ----
    function markContent() {
        // Autentikasi (login/register): animasikan HANYA kontainer kartu
        // (.neu-container) di atas background — background/latar ilustrasi
        // tetap statis sehingga tidak pernah menjadi layar putih polos.
        if (document.body.classList.contains('zy-auth-page')) {
            const card = document.querySelector('.neu-container');
            if (card) {
                card.setAttribute('data-page-transition', '');
                return card;
            }
        }

        const candidates = [
            document.querySelector('main'),
            document.querySelector('[role="main"]'),
            document.querySelector('.anim-dashboard'),   // dashboard
            document.querySelector('.zy-page-wrap'),      // konten publik (wrapper layout)
            document.querySelector('.max-w-7xl'),         // halaman publik
        ];
        for (const el of candidates) {
            if (el && el !== document.body) {
                el.setAttribute('data-page-transition', '');
                return el;
            }
        }
        document.body.setAttribute('data-page-transition', '');
        return document.body;
    }

    // ---- 3. Interceptor klik link internal (HANYA tanpa Turbo) ----
    // Jika Turbo aktif, Turbo-lah yang menangani klik & navigasi; interceptor
    // ini dinonaktifkan agar tidak duplikat dengan Turbo.
    // Simpan arah navigasi agar animasi masuk bisa disesuaikan
    // (maju: slide dari kanan; kembali: slide dari kiri).
    function markNav(dir) {
        sessionStorage.setItem('zy_dir', dir);
    }

    // ---- Skeleton preview (shimmer) di area konten utama ----
    function removeSkeleton() {
        var s = document.getElementById('zy-skeleton');
        if (s) s.remove();
        // Pulihkan konten yang tadi disembunyikan saat preview.
        if (hiddenContent) {
            hiddenContent.style.opacity = '';
            hiddenContent.removeAttribute('data-zy-hidden');
            hiddenContent = null;
        }
    }
    // Deteksi varian template skeleton berdasarkan rute tujuan (href / pathname)
    function detectVariant(path) {
        if (!path) return 'generic';
        var p = String(path).toLowerCase();
        if (p === '/' || p.indexOf('beranda') > -1) return 'home';
        if (p.indexOf('kalkulator') > -1 || p.indexOf('calculator') > -1) return 'calculator';
        if (p.indexOf('lokasi') > -1 || p.indexOf('locations') > -1) return 'lokasi';
        if (p.indexOf('panduan') > -1) return 'panduan';
        if (p.indexOf('kuis') > -1 || p.indexOf('kuis-zakat') > -1) return 'kuis';
        if (p.indexOf('/admin') > -1 || p.indexOf('/super') > -1 || p.indexOf('dashboard') > -1) return 'dashboard';
        if (p.indexOf('profil') > -1 || p.indexOf('profile') > -1) return 'profil';
        if (p.indexOf('pengaturan') > -1 || p.indexOf('settings') > -1) return 'settings';
        if (p.indexOf('tabel') > -1 || p.indexOf('table') > -1 ||
            p.indexOf('history') > -1 || p.indexOf('histories') > -1 ||
            p.indexOf('warga') > -1 || p.indexOf('users') > -1 ||
            p.indexOf('request') > -1 || p.indexOf('activity') > -1 ||
            p.indexOf('feedback') > -1) return 'table';
        return 'generic';
    }

    // Baris teks dalam kartu skeleton
    function linesHtml(n) {
        n = n || 2;
        var widths = [68, 84, 72, 78, 62, 90];
        var out = '';
        for (var k = 0; k < n; k++) {
            var w = widths[k % widths.length];
            if (k === n - 1 && n > 1) w = Math.floor(w * 0.6);
            out += '<div class="zy-skeleton-line" style="width:' + w + '%;margin-top:' + (k === 0 ? 0 : 10) + 'px"></div>';
        }
        return out;
    }

    function buildSkeleton(variant, rect, isDashboard) {
        var sk = document.createElement('div');
        sk.id = 'zy-skeleton';
        if (isDashboard) sk.classList.add('zy-skel-dash');

        var card = 'zy-skeleton-card zy-skel-fill zy-shimmer' + (isDashboard ? ' zy-skel-dash-card' : '');
        var fill = 'zy-skel-fill zy-shimmer' + (isDashboard ? ' zy-skel-dash-card' : '');
        var html = '';
        var i;

        switch (variant) {
            case 'home':
                html += '<div class="zy-skel-hero ' + fill + '"></div>';
                html += '<div class="zy-skel-grid">';
                for (i = 0; i < 3; i++) html += '<div class="' + card + '">' + linesHtml() + '</div>';
                html += '</div>';
                break;
            case 'calculator':
                html += '<div class="zy-skel-head ' + fill + '"></div>';
                html += '<div class="zy-skel-tabs">';
                for (i = 0; i < 6; i++) html += '<div class="zy-skel-tab ' + fill + '"></div>';
                html += '</div>';
                html += '<div class="zy-skel-cols">';
                html += '<div class="' + card + '">' + linesHtml(2) + '</div>';
                html += '<div class="' + card + '">' + linesHtml(3) + '</div>';
                html += '</div>';
                break;
            case 'lokasi':
                html += '<div class="zy-skel-bar ' + fill + '"></div>';
                html += '<div class="zy-skel-grid">';
                for (i = 0; i < 4; i++) html += '<div class="' + card + '">' + linesHtml() + '</div>';
                html += '</div>';
                break;
            case 'panduan':
                html += '<div class="zy-skel-card ' + fill + ' zy-skel-guide-header"></div>';
                for (i = 0; i < 7; i++) {
                    html += '<div class="zy-skel-card ' + fill + ' zy-skel-guide-row"></div>';
                }
                break;
            case 'kuis':
                html += '<div class="zy-skel-head ' + fill + '"></div>';
                html += '<div class="zy-skel-card ' + fill + ' zy-skel-kuis-badge"></div>';
                html += '<div class="zy-skel-grid">';
                for (i = 0; i < 3; i++) html += '<div class="' + card + ' zy-skel-kuis-level">' + linesHtml(2) + '</div>';
                html += '</div>';
                html += '<div class="zy-skel-card ' + fill + ' zy-skel-kuis-btn"></div>';
                break;
            case 'dashboard':
                html += '<div class="zy-skel-stats">';
                for (i = 0; i < 4; i++) html += '<div class="zy-skel-stat ' + fill + '"></div>';
                html += '</div>';
                html += '<div class="zy-skel-cols">';
                html += '<div class="zy-skel-chart ' + fill + '"></div>';
                html += '<div class="' + card + '">' + linesHtml(3) + '</div>';
                html += '</div>';
                break;
            case 'profil':
                html += '<div class="zy-skel-card ' + fill + ' zy-skel-profile">';
                html += '<div class="zy-skel-avatar ' + fill + '"></div>';
                html += '<div style="flex:1;min-width:0">' + linesHtml(3) + '</div>';
                html += '</div>';
                // Kartu besar "Data Diri": baris judul + grid 3x3 field + 1 lebar penuh
                html += '<div class="zy-skel-card ' + fill + ' zy-skel-profile-form">';
                html += '<div class="zy-skeleton-line" style="width:38%;height:20px;margin-bottom:4px"></div>';
                html += '<div class="zy-skel-profile-grid">';
                for (i = 0; i < 9; i++) html += '<div class="zy-skel-profile-field ' + fill + '"></div>';
                html += '</div>';
                html += '<div class="zy-skel-profile-field ' + fill + ' zy-skel-profile-full"></div>';
                html += '</div>';
                break;
            case 'settings':
                html += '<div class="zy-skel-head ' + fill + '"></div>';
                html += '<div class="zy-skel-choice4">';
                for (i = 0; i < 4; i++) html += '<div class="zy-skeleton-card ' + fill + '">' + linesHtml(1) + '</div>';
                html += '</div>';
                html += '<div class="zy-skel-choice2">';
                for (i = 0; i < 2; i++) html += '<div class="zy-skeleton-card ' + fill + '">' + linesHtml(2) + '</div>';
                html += '</div>';
                break;
            case 'table':
                html += '<div class="zy-skel-table">';
                for (i = 0; i < 7; i++) {
                    html += '<div class="zy-skel-table-row ' + fill + '">';
                    html += '<div class="zy-skeleton-line" style="width:28%;margin-top:14px"></div>';
                    html += '</div>';
                }
                html += '</div>';
                break;
            default:
                var rows = Math.max(3, Math.min(6, Math.round(rect.height / 210)));
                for (i = 0; i < rows; i++) html += '<div class="' + card + '">' + linesHtml() + '</div>';
        }
        sk.innerHTML = '<div class="zy-skel-container' + (isDashboard ? ' zy-skel-dash-container' : '') + '">' + html + '</div>';
        return sk;
    }
    // Pilih elemen konten utama (jangan pernah body agar navbar/sidebar
    // dan ornamen lampion di luar konten tidak tertutup skeleton).
    function pickSkeletonTarget() {
        var q = ['main', '[role="main"]', '.anim-dashboard', '.zy-page-wrap', '.max-w-7xl'];
        for (var i = 0; i < q.length; i++) {
            var el = document.querySelector(q[i]);
            if (el && el !== document.body) return el;
        }
        return null;
    }
    function showSkeleton(variant) {
        try {
            removeSkeleton();
            var sidebar = document.querySelector('#sidebar, aside.sidebar, [data-sidebar]');
            var target = pickSkeletonTarget();
            var sk = buildSkeleton(variant || detectVariant(location.pathname), target ? target.getBoundingClientRect() : null, !!sidebar);

            if (sidebar) {
                // LAYOUT DASHBOARD: mulai tepat di bawah topbar hijau atas
                // (h 64px) & di samping kanan sidebar kiri.
                var sw = sidebar.getBoundingClientRect().width || 260;
                sk.style.top = '64px';
                sk.style.left = sw + 'px';
                // Sembunyikan konten lama selama preview agar tidak tembus/bertumpuk
                if (target && !target.getAttribute('data-zy-hidden')) {
                    hiddenContent = target;
                    target.setAttribute('data-zy-hidden', '1');
                    target.style.opacity = '0';
                }
            } else {
                // PUBLIK: mulai di bawah navbar hijau (72px)
                sk.style.top = '72px';
                sk.style.left = '0px';
            }
            sk.style.right = '0px';
            sk.style.bottom = '0px';

            document.body.appendChild(sk);
            return sk;
        } catch (e) {
            console.error('[Transition] skeleton error:', e);
            return null;
        }
    }

    if (!hasTurbo) {
        document.addEventListener('click', function (e) {
            const a = e.target.closest('a[href]');
            if (!a || e.defaultPrevented) return;
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            if (a.target === '_blank' || a.hasAttribute('download')) return;
            const href = a.getAttribute('href');
            if (!href) return;
            // Skip anchor, mailto, tel, javascript
            if (href.startsWith('#') || href.startsWith('mailto') ||
                href.startsWith('tel:') || href.startsWith('javascript:')) return;
            // Skip eksternal (non-origin)
            if (href.startsWith('http')) {
                try {
                    const u = new URL(href, location.href);
                    if (u.origin !== location.origin) return;
                } catch (_) { return; }
            }
            // Link dalam form
            if (a.closest('form')) return;

            // Tandai navigasi maju + animasi keluar (mulus: 0.32s)
            markNav('f');
            sessionStorage.setItem('zy_nav', '1');
            document.body.classList.add('zy-nav-out');

            // Preview skeleton di area konten (sebelum pindah halaman)
            if (!prefersReduced) showSkeleton(detectVariant(href));

            // Tahan navigasi hingga animasi keluar selesai (340ms), lalu lanjut.
            // (tanpa ini, halaman langsung unload sehingga exit tak terlihat)
            e.preventDefault();
            setTimeout(() => {
                window.location.href = href;
            }, 380);
        }, false);
    } else {
        // Turbo: tandai arah maju saat Turbo mulai navigate
        document.addEventListener('turbo:click', function () {
            markNav('f');
            sessionStorage.setItem('zy_nav', '1');
        });



        // Pasang kelas arah ke <body> SEBELUM render, agar animasi
        // masuk (body.zy-dir-f/b .anim-smooth) langsung berlaku saat
        // konten baru di-inject.
        document.addEventListener('turbo:before-render', function () {
            if (sessionStorage.getItem('zy_nav') === '1') {
                const dir = sessionStorage.getItem('zy_dir');
                document.body.classList.remove('zy-dir-f', 'zy-dir-b');
                document.body.classList.add(dir === 'b' ? 'zy-dir-b' : 'zy-dir-f');
            }
        });

        // Fade-out dekoratif saat mulai navigasi & bersihkan setelah render
        document.addEventListener('turbo:visit', function () {
            document.body.classList.add('zy-exit');
        });
        document.addEventListener('turbo:render', function () {
            document.body.classList.remove('zy-exit');
        });


    }

    // Deteksi tombol kembali/maju browser (popstate)
    window.addEventListener('popstate', function () {
        markNav('b');
        sessionStorage.setItem('zy_nav', '1');
    });

    // Keamanan saat tombol Back/maju (bfcache / pageshow): pulihkan state
    // agar header & konten tampil penuh (tidak macet dalam keadaan keluar).
    window.addEventListener('pageshow', function () {
        document.body.classList.remove('zy-nav-out');
        removeSkeleton();
        const pageEl = document.querySelector('[data-page-transition]');
        if (pageEl) pageEl.classList.add('zy-visible');
        const headerEl = document.querySelector('.zy-header');
        if (headerEl) headerEl.classList.add('zy-visible');
    });

    // ---- 4. Saat halaman baru siap ----
    // Dengan Turbo, pemicunya adalah turbo:load / turbo:render (bukan
    // DOMContentLoaded). Tanpa Turbo, tetap DOMContentLoaded.
    function onPageReady() {
        // Bungkus seluruhnya dengan try/catch: error apa pun di sini TIDAK
        // boleh membuat Turbo jatuh ke fallback full-load (refresh ganda).
        try {
            // Smooth scroll
            document.documentElement.classList.add('zy-smooth-scroll');

            // Mark konten utama
            markContent();

            // Header/navbar hijau: masuk meluncur dari atas
            // (opacity:0 + translateY(-24px) → 1 & 0), dipicu via requestAnimationFrame (280ms).
            const headerEl = document.querySelector('.zy-header');
            if (headerEl) {
                if (prefersReduced) {
                    headerEl.classList.add('zy-visible');
                } else {
                    requestAnimationFrame(() => requestAnimationFrame(() => {
                        headerEl.classList.add('zy-visible');
                    }));
                }
            }

            // Pasang arah navigasi agar animasi slide masuk sesuai arah
            if (sessionStorage.getItem('zy_nav') === '1') {
                const dir = sessionStorage.getItem('zy_dir');
                document.body.classList.remove('zy-dir-f', 'zy-dir-b');
                if (dir === 'b') {
                    document.body.classList.add('zy-dir-b');
                } else {
                    document.body.classList.add('zy-dir-f');
                }
            }

            if (!prefersReduced) {
                // Release overflow:hidden dari halaman sebelumnya (mis. welcome)
                document.body.style.overflow = '';

                // Bersihkan state keluar dari halaman sebelumnya (aman utk tombol Back)
                document.body.classList.remove('zy-nav-out');

                // Animasi MASUK: dari kondisi awal (opacity:0 + translateY(8px))
                // fade-in lembut ke tampil penuh, dipicu via requestAnimationFrame (280ms).
                const pageEl = document.querySelector('[data-page-transition]');
                const incomingFromNav = sessionStorage.getItem('zy_nav') === '1';
                let skel = null;
                if (pageEl && incomingFromNav) {
                    skel = showSkeleton(detectVariant(location.pathname));
                }
                if (pageEl) {
                    requestAnimationFrame(() => requestAnimationFrame(() => {
                        pageEl.classList.add('zy-visible');
                    }));
                }
                // Transisi lembut dari skeleton preview → konten asli (fade 300ms)
                if (skel) {
                    setTimeout(function () { skel.classList.add('zy-skel-done'); }, 160);
                    setTimeout(function () { if (skel.parentNode) skel.remove(); }, 320);
                }

                // Bersihkan flag
                sessionStorage.removeItem('zy_nav');

                // Reveal HANYA konten di bawah layar (biar scroll smooth)
                initBelowFoldReveal();
            }
            // Fresh load: tidak perlu reveal — animasi CSS bawaan (anim-smooth,
            // anim-welcome, anim-auth, anim-dashboard) sudah handle tampil.
        } catch (e) {
            console.error('[Transition] onPageReady error:', e);
        }
    }

    if (hasTurbo) {
        // Jalankan saat halaman dirender oleh Turbo
        document.addEventListener('turbo:render', onPageReady);
        // Fallback untuk kunjungan pertama (full load) sebelum Turbo aktif
        window.addEventListener('DOMContentLoaded', onPageReady);
    } else {
        window.addEventListener('DOMContentLoaded', onPageReady);
    }

    // ---- 5. Reveal KONTEN DI BAWAH LAYAR SAJA ----
    // Tidak ada elemen yang di-hide sampai di-scroll — konten di atas
    // layar langsung tampil. Ini yang bikin navigasi terasa CEPAT.
    function initBelowFoldReveal() {
        if (prefersReduced) return;

        try {
            const targets = document.querySelectorAll(
                ['.grid > *', '.space-y-6 > *', '.anim-dashboard > *'].join(',')
            );
            if (!targets.length) return;

            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('zy-in');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.05, rootMargin: '0px 0px -40px 0px' });

            targets.forEach((el, i) => {
                // Lewati elemen yang sudah punya animasi sendiri
                if (el.classList.contains('anim-smooth') ||
                    el.classList.contains('anim-welcome') ||
                    el.classList.contains('anim-auth') ||
                    el.classList.contains('anim-dashboard') ||
                    el.hasAttribute('data-page-transition')) return;

                // Lewati isi modal/overlay yang tersembunyi saat init.
                // Elemen di dalam modal tidak pernah "intersecting", jadi
                // kelas zy-reveal (opacity:0) akan menempel selamanya dan
                // membuat field tidak terlihat ketika modal dibuka.
                if (el.closest('[role="dialog"], [aria-modal="true"], .fixed, [id*="Modal"], [id*="modal"], [class*="modal"]')) return;
                if (el.offsetParent === null) return;

                // Elemen yang SUDAH terlihat di viewport: langsung reveal,
                // tanpa jeda — biar tidak ada "lambat muncul"
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    el.classList.add('zy-reveal', 'zy-in');
                    return;
                }

                const delay = Math.min(i * 40, 300);
                el.style.setProperty('--zy-delay', delay + 'ms');
                el.classList.add('zy-reveal');
                io.observe(el);
            });
        } catch (e) {
            console.error('[Transition] reveal error:', e);
        }
    }

})();
