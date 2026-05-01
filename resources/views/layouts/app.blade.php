<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TemuHunian</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" href="{{ asset('asset/img/LogoTab.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('asset/img/LogoTab.png') }}" type="image/png">
    <style>

        #pageLoader {
    position: fixed;
    inset: 0;
    background: #ffffff;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 99999;
    transition: opacity 0.6s ease, visibility 0.6s ease;
}

.loader-content {
    text-align: center;
}

.loader-content img {
    width: 90px;
    animation: pulseLogo 1.5s infinite;
}

.loader-content p {
    margin-top: 12px;
    font-size: 14px;
    color: #1a2b4a;
    font-weight: 600;
}

@keyframes pulseLogo {
    0% { transform: scale(1); opacity: 0.7; }
    50% { transform: scale(1.08); opacity: 1; }
    100% { transform: scale(1); opacity: 0.7; }
}

#pageLoader.hide {
    opacity: 0;
    visibility: hidden;
}

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f0f4f0;
            padding-top: 60px; /* Space for fixed navbar */
        }

        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .navbar-logo {
            width: 53px;
            height: 53px;
        }

        .navbar-brand-text {
            font-size: 22px;
            font-weight: 800;
            color: #1a2b4a;
            letter-spacing: -0.5px;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 36px;
            list-style: none;
        }

        .navbar-menu li a {
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            color: #1a2b4a;
            letter-spacing: 0.3px;
            padding-bottom: 4px;
            border-bottom: 2px solid transparent;
            transition: border-color 0.25s ease, color 0.25s ease;
        }

        .navbar-menu li a:hover,
        .navbar-menu li a.active {
            border-bottom: 2.5px solid #1a2b4a;
            color: #1a2b4a;
        }

        .navbar-menu li a.active {
            border-bottom-color: #1a2b4a;
        }

        .navbar-auth {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        /* ── Button Admin Panel ── */
        .btn-admin {
            font-size: 13px;
            font-weight: 700;
            color: #1a3a7a;
            background-color: transparent;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 8px;
            border: 2px solid #1a3a7a;
            letter-spacing: 0.5px;
            transition: all 0.28s ease;
            display: flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .btn-admin i {
            font-size: 13px;
            transition: transform 0.28s ease;
        }

        .btn-admin:hover {
            background-color: #1a3a7a;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(26,58,122,0.25);
        }

        .btn-admin:hover i {
            transform: rotate(-8deg) scale(1.1);
        }

        /* ═══════════════════════════════════════
           RESPONSIVE NAVBAR - MOBILE
        ═══════════════════════════════════════ */

        /* Hamburger Bootstrap bawaan disembunyikan, diganti custom */

        /* ═══════════════════════════════════════
           HAMBURGER ICON ANIMATED
        ═══════════════════════════════════════ */
        .hamburger-btn {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            border-radius: 10px;
            transition: background 0.2s ease;
            z-index: 1001;
        }
        .hamburger-btn:hover { background: rgba(26,58,122,0.08); }
        .hamburger-btn:focus { outline: none; }

        .hamburger-box {
            width: 26px;
            height: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .hamburger-line {
            display: block;
            width: 100%;
            height: 2.5px;
            background: #1a2b4a;
            border-radius: 3px;
            transition: transform 0.35s cubic-bezier(0.23, 1, 0.32, 1),
                        opacity 0.25s ease,
                        width 0.3s ease;
            transform-origin: center;
        }

        /* Animasi X saat terbuka */
        .hamburger-btn.open .hamburger-line:nth-child(1) {
            transform: translateY(8.75px) rotate(45deg);
        }
        .hamburger-btn.open .hamburger-line:nth-child(2) {
            opacity: 0;
            width: 0;
        }
        .hamburger-btn.open .hamburger-line:nth-child(3) {
            transform: translateY(-8.75px) rotate(-45deg);
        }

        /* ═══════════════════════════════════════
           MOBILE MENU OVERLAY
        ═══════════════════════════════════════ */
        @media (max-width: 991px) {
            body { padding-top: 72px; }

            /* Navbar wrapper mobile */
            nav.navbar { height: auto !important; min-height: 72px; padding: 12px 20px !important; }

            /* Sembunyikan tombol default Bootstrap */
            .navbar-toggler { display: none !important; }

            /* Tampilkan hamburger custom */
            .hamburger-btn { display: flex !important; }

            /* Dropdown menu mobile — full-width slide down */
            #navbarMain {
                position: fixed;
                top: 72px;
                left: 0;
                right: 0;
                background: #ffffff;
                border-bottom: 2px solid #e4eaf4;
                box-shadow: 0 16px 40px rgba(10,18,45,0.14);
                z-index: 999;

                /* Animasi slide + fade */
                transform: translateY(-12px);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: transform 0.38s cubic-bezier(0.23, 1, 0.32, 1),
                            opacity 0.32s ease,
                            visibility 0s linear 0.38s;
            }

            #navbarMain.show {
                transform: translateY(0);
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
                transition: transform 0.38s cubic-bezier(0.23, 1, 0.32, 1),
                            opacity 0.32s ease,
                            visibility 0s linear 0s;
            }

            /* Menu vertikal mobile */
            ul.navbar-menu.navbar-nav {
                flex-direction: column !important;
                gap: 0 !important;
                align-items: flex-start !important;
                width: 100%;
                padding: 8px 0 4px !important;
            }

            .navbar-menu li.nav-item {
                width: 100%;
                /* Stagger animation: slide dari atas ke bawah */
                opacity: 0;
                transform: translateY(-10px);
                transition: opacity 0.3s ease, transform 0.3s ease;
            }

            /* nth-child dimulai dari 2 karena child ke-1 adalah div.nav-indicator-bar */
            #navbarMain.show .navbar-menu li.nav-item:nth-child(2) { transition-delay: 0.06s; opacity: 1; transform: translateY(0); }
            #navbarMain.show .navbar-menu li.nav-item:nth-child(3) { transition-delay: 0.11s; opacity: 1; transform: translateY(0); }
            #navbarMain.show .navbar-menu li.nav-item:nth-child(4) { transition-delay: 0.16s; opacity: 1; transform: translateY(0); }
            #navbarMain.show .navbar-menu li.nav-item:nth-child(5) { transition-delay: 0.21s; opacity: 1; transform: translateY(0); }

            .navbar-menu li a {
                display: flex !important;
                align-items: center;
                gap: 10px;
                padding: 15px 24px !important;
                border-bottom: 1px solid #f0f3fa !important;
                font-size: 15px !important;
                font-weight: 600 !important;
                width: 100%;
                color: #1a2b4a !important;
                position: relative;
                overflow: hidden;
                transition: background 0.22s ease, color 0.22s ease, padding-left 0.22s ease;
            }

            /* Icon kecil di sebelah teks */
            .navbar-menu li a::before {
                content: '';
                display: inline-block;
                width: 5px;
                height: 5px;
                border-radius: 50%;
                background: #1a3a7a;
                opacity: 0;
                transform: scale(0);
                transition: opacity 0.2s ease, transform 0.2s ease;
                flex-shrink: 0;
            }

            .navbar-menu li a:hover::before,
            .navbar-menu li a.nav-active::before {
                opacity: 1;
                transform: scale(1);
            }

            .navbar-menu li a:hover,
            .navbar-menu li a.nav-active {
                background: linear-gradient(90deg, #eef2ff 0%, #f8f9ff 100%) !important;
                color: #1a3a7a !important;
                padding-left: 30px !important;
            }

            .navbar-menu li a.nav-active {
                font-weight: 700 !important;
            }

            /* Garis aksen kiri untuk item aktif */
            .navbar-menu li a.nav-active::after {
                content: '';
                position: absolute;
                left: 0;
                top: 10%;
                height: 80%;
                width: 3px;
                background: #1a3a7a;
                border-radius: 0 3px 3px 0;
            }

            .navbar-menu li:last-child a { border-bottom: none !important; }

            /* Admin panel di dalam collapse mobile */
            .mobile-admin-wrap {
                display: flex;
                padding: 14px 20px 20px;
                opacity: 0;
                transform: translateY(6px);
                transition: opacity 0.28s ease 0.22s, transform 0.28s ease 0.22s;
            }

            #navbarMain.show .mobile-admin-wrap {
                opacity: 1;
                transform: translateY(0);
            }

            .mobile-admin-wrap .btn-admin {
                width: 100%;
                justify-content: center;
                font-size: 13px !important;
                padding: 12px 18px !important;
                border-radius: 10px !important;
                background: linear-gradient(135deg, #1a3a7a, #2a5aaa) !important;
                color: #ffffff !important;
                box-shadow: 0 4px 16px rgba(26,58,122,0.22);
            }

            .mobile-admin-wrap .btn-admin:hover {
                background: linear-gradient(135deg, #152e62, #1a3a7a) !important;
                transform: translateY(-1px);
                box-shadow: 0 6px 20px rgba(26,58,122,0.32) !important;
            }

            /* Sembunyikan indicator bar & auth desktop di mobile */
            .nav-indicator-bar { display: none !important; }
            .navbar-auth { display: none !important; }

            /* Logo */
            .navbar-logo { width: 40px; height: 40px; }
            .navbar-brand-text { font-size: 19px; }
        }

        @media (max-width: 400px) {
            .navbar-brand-text { font-size: 16px; }
            .navbar-logo { width: 34px; height: 34px; }
        }

        /* ── Active nav indicator: sliding underline ── */
        .nav-indicator-bar {
            position: absolute;
            bottom: -1px;
            height: 2.5px;
            background: #1a3a7a;
            border-radius: 2px 2px 0 0;
            transition: left 0.32s cubic-bezier(0.25, 0.46, 0.45, 0.94),
                        width 0.32s cubic-bezier(0.25, 0.46, 0.45, 0.94),
                        opacity 0.2s ease;
            pointer-events: none;
        }

        /* Hapus border-bottom per-item karena kita pakai indicator bar */
        .navbar-menu li a {
            position: relative;
            border-bottom: none !important;
        }

        .navbar-menu li a.nav-active {
            color: #1a2b4a;
            font-weight: 700;
        }
    </style>

    @stack('styles')
</head>
<body>
<div id="pageLoader">
    <div class="loader-content">
        <img src="{{ asset('asset/img/LogoTemuHunian-new.png') }}" alt="TemuHunian Logo">
        
    </div>
</div>
{{-- ===== NAVBAR ===== --}}
<nav class="navbar navbar-expand-lg px-4 px-lg-5" style="background-color:#f5f8f5; border-bottom:1px solid #e8ece8; height:72px;">
    <a href="/" class="navbar-brand d-flex align-items-center gap-2">
        <img src="{{ asset('asset/img/LogoTemuHunian-new.png') }}" 
         alt="Logo TemuHunian" 
         class="navbar-logo">
        <span class="navbar-brand-text">TemuHunian</span>
    </a>

    {{-- Mobile Toggle Custom --}}
    <button class="hamburger-btn d-lg-none" id="hamburgerBtn" aria-label="Toggle menu" aria-expanded="false">
        <span class="hamburger-box">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="navbarMain">
        <ul class="navbar-menu navbar-nav d-flex flex-row gap-4 mb-0" id="navMenu" style="position:relative;">
            {{-- Sliding indicator bar --}}
            <div class="nav-indicator-bar" id="navIndicator"></div>

            <li class="nav-item"><a href="/" data-nav="home">Beranda</a></li>
            <li class="nav-item"><a href="{{ route('perumahan.index') }}" data-nav="perumahan">Perumahan</a></li>
            <li class="nav-item"><a href="{{ route('booking.check.form') }}" data-nav="cek-status">Cek Status</a></li>
            <li class="nav-item"><a href="{{ route('contact') }}" data-nav="contact">Kontak</a></li>
        </ul>

        {{-- Admin Panel khusus mobile --}}
        <div class="mobile-admin-wrap d-lg-none">
            <a href="{{ url('/admin/login') }}" class="btn-admin">
                <i class="fas fa-user-shield"></i> ADMIN PANEL
            </a>
        </div>
    </div>

    {{-- Admin Panel desktop --}}
    <div class="navbar-auth d-none d-lg-flex align-items-center gap-3 ms-auto">
        <a href="{{ url('/admin/login') }}" class="btn-admin">
            <i class="fas fa-user-shield"></i> ADMIN PANEL
        </a>
    </div>
</nav>

{{-- ===== PAGE CONTENT ===== --}}
@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmF5HBm3V6M7n1E9Nf2vYtNiJAJ" crossorigin="anonymous"></script>
@stack('scripts')

<script>
/* ── Sliding nav indicator ── */
(function () {
    const menu      = document.getElementById('navMenu');
    const indicator = document.getElementById('navIndicator');
    if (!menu || !indicator) return;

    const links = Array.from(menu.querySelectorAll('a[data-nav]'));
    const path  = window.location.pathname;

    /* Tentukan link aktif berdasarkan URL pathname */
    function getActiveByURL() {
        /* Cek prefix match (exclude '/') */
        let active = links.find(a => {
            try {
                const linkPath = new URL(a.href).pathname;
                return linkPath !== '/' && path.startsWith(linkPath);
            } catch(e) { return false; }
        });
        /* Fallback: exact match '/' untuk Beranda */
        if (!active) {
            active = links.find(a => {
                try { return new URL(a.href).pathname === '/'; } catch(e) { return false; }
            });
        }
        return active || links[0];
    }

    /* Posisikan indicator ke link tertentu */
    function moveIndicator(link, animate) {
        if (!link) { indicator.style.opacity = '0'; return; }
        const menuRect = menu.getBoundingClientRect();
        const linkRect = link.getBoundingClientRect();
        indicator.style.transition = animate
            ? 'left 0.32s cubic-bezier(0.25,0.46,0.45,0.94), width 0.32s cubic-bezier(0.25,0.46,0.45,0.94), opacity 0.2s ease'
            : 'none';
        indicator.style.left    = (linkRect.left - menuRect.left) + 'px';
        indicator.style.width   = linkRect.width + 'px';
        indicator.style.opacity = '1';
        links.forEach(l => l.classList.remove('nav-active'));
        link.classList.add('nav-active');
    }

    /* Init: gunakan URL pathname sebagai sumber kebenaran */
    let activeLink = getActiveByURL();
    requestAnimationFrame(() => moveIndicator(activeLink, false));

    /* Hover — geser sementara */
    links.forEach(function (link) {
        link.addEventListener('mouseenter', function () {
            moveIndicator(link, true);
        });
    });

    /* Mouse leave — kembali ke aktif */
    menu.addEventListener('mouseleave', function () {
        moveIndicator(activeLink, true);
    });

    /* Klik — update activeLink lalu biarkan browser navigate */
    links.forEach(function (link) {
        link.addEventListener('click', function () {
            activeLink = link;
            moveIndicator(link, true);
        });
    });

    /* Resize — reposisi tanpa animasi */
    window.addEventListener('resize', function () {
        moveIndicator(activeLink, false);
    });
})();
</script>
<script>
/* ── Custom Hamburger Toggle ── */
(function () {
    const btn  = document.getElementById('hamburgerBtn');
    const menu = document.getElementById('navbarMain');
    if (!btn || !menu) return;

    let isOpen = false;

    function openMenu() {
        isOpen = true;
        menu.classList.add('show');
        btn.classList.add('open');
        btn.setAttribute('aria-expanded', 'true');
    }

    function closeMenu() {
        isOpen = false;
        menu.classList.remove('show');
        btn.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
    }

    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        isOpen ? closeMenu() : openMenu();
    });

    /* Tutup jika klik di luar menu */
    document.addEventListener('click', function (e) {
        if (isOpen && !menu.contains(e.target) && !btn.contains(e.target)) {
            closeMenu();
        }
    });

    /* Tutup otomatis jika layar diperbesar ke desktop */
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) closeMenu();
    });

    /* Tutup ketika salah satu link nav diklik */
    menu.querySelectorAll('a[data-nav]').forEach(function (link) {
        link.addEventListener('click', function () {
            closeMenu();
        });
    });
})();
</script>
<script>
window.addEventListener('load', function () {
    const loader = document.getElementById('pageLoader');

    if (sessionStorage.getItem('loaderShown')) {
        loader.style.display = 'none';
    } else {
        setTimeout(function () {
            loader.classList.add('hide');
            sessionStorage.setItem('loaderShown', 'true');
        }, 1200);
    }
});
</script>
</body>
</html>