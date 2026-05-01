<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Admin Login - TemuHunian</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('asset/img/LogoTab.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('asset/img/LogoTab.png') }}" type="image/png">
    <style>
        /* ============================================================
           LOGIN PAGE - TemuHunian Admin
           Konsisten: navy #1a2b4a | biru #1a3a7a | hijau #eef4ee
           RESPONSIVE: Tablet & HP tanpa mengubah UI desktop
        ============================================================ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f4f7f4;
            overflow-x: hidden;
            overflow-y: auto;
        }

        /* Untuk desktop - layout horizontal */
        @media (min-width: 1025px) {
            body {
                overflow: hidden;
            }
        }

        .navbar-logo {
            width: 50px;
            height: 50px;
        }

        /* ── Panel Kiri - Ilustrasi / Branding ── */
        .login-left {
            flex: 1;
            background: #1a2b4a;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 60px 56px;
            overflow: hidden;
        }

        /* Foto latar */
        .login-left-bg {
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80');
            background-size: cover;
            background-position: center;
            z-index: 0;
        }

        /* Overlay gradient biru navy */
        .login-left-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                135deg,
                rgba(10, 18, 45, 0.90) 0%,
                rgba(26, 42, 74, 0.82) 50%,
                rgba(26, 58, 122, 0.70) 100%
            );
            z-index: 1;
        }

        /* Dot pattern dekoratif */
        .login-left-dots {
            position: absolute;
            top: 40px;
            left: 40px;
            width: 160px;
            height: 160px;
            background-image: radial-gradient(circle, rgba(59, 130, 246, 0.5) 1.5px, transparent 1.5px);
            background-size: 18px 18px;
            z-index: 2;
            pointer-events: none;
        }

        .login-left-dots-br {
            position: absolute;
            bottom: 60px;
            right: 40px;
            width: 120px;
            height: 120px;
            background-image: radial-gradient(circle, rgba(255,255,255,0.12) 1.5px, transparent 1.5px);
            background-size: 18px 18px;
            z-index: 2;
            pointer-events: none;
        }

        /* Lingkaran dekoratif */
        .login-circle-1 {
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.06);
            z-index: 2;
        }

        .login-circle-2 {
            position: absolute;
            top: -60px;
            right: -60px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.05);
            z-index: 2;
        }

        /* Konten kiri */
        .login-left-content {
            position: relative;
            z-index: 3;
        }

        .login-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 56px;
        }

        .login-brand-icon {
            width: 55px;
            height: 55px;
            background: #ffffff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-brand-icon svg {
            width: 22px;
            height: 22px;
            color: #ffffff;
        }

        .login-brand-name {
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.3px;
        }

        .login-left-title {
            font-size: clamp(28px, 3vw, 40px);
            font-weight: 800;
            color: #ffffff;
            line-height: 1.18;
            letter-spacing: -0.8px;
            margin-bottom: 16px;
        }

        .login-left-title span {
            color: rgba(255,255,255,0.45);
        }

        .login-left-desc {
            font-size: 15px;
            font-weight: 400;
            color: rgba(255,255,255,0.62);
            line-height: 1.7;
            max-width: 360px;
        }

        /* Stat kecil di bawah */
        .login-stats {
            display: flex;
            gap: 32px;
            margin-top: 56px;
        }

        .login-stat-item {
            display: flex;
            flex-direction: column;
        }

        .login-stat-num {
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .login-stat-label {
            font-size: 12px;
            color: rgba(255,255,255,0.45);
            font-weight: 500;
            margin-top: 2px;
        }

        .login-stat-divider {
            width: 1px;
            background: rgba(255,255,255,0.12);
            align-self: stretch;
        }

        /* ── Panel Kanan - Form ── */
        .login-right {
            width: 460px;
            flex-shrink: 0;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 48px;
            position: relative;
            box-shadow: -8px 0 48px rgba(10,18,45,0.10);
        }

        .login-right-header {
            margin-bottom: 36px;
        }

        .login-right-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #1a3a7a;
            background: #eef2ff;
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        .login-right-title {
            font-size: 26px;
            font-weight: 800;
            color: #1a2b4a;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .login-right-sub {
            font-size: 14px;
            color: #8a95a8;
            font-weight: 400;
        }

        /* Form fields */
        .login-field-group {
            margin-bottom: 20px;
        }

        .login-field-label {
            font-size: 13px;
            font-weight: 700;
            color: #1a2b4a;
            margin-bottom: 8px;
            display: block;
        }

        .login-field-wrap {
            position: relative;
        }

        .login-field-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: #8a95a8;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .login-input {
            width: 100%;
            height: 48px;
            padding: 0 44px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #1a2b4a;
            background: #f8fafc;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }

        .login-input::placeholder { color: #b0b8c8; }

        .login-input:focus {
            border-color: #1a3a7a;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(26, 58, 122, 0.10);
        }

        .login-input:focus + .login-field-icon,
        .login-field-wrap:focus-within .login-field-icon {
            color: #1a3a7a;
        }

        /* Toggle password */
        .login-pwd-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #8a95a8;
            padding: 0;
            display: flex;
            align-items: center;
            transition: color 0.2s ease;
        }

        .login-pwd-toggle:hover { color: #1a3a7a; }
        .login-pwd-toggle svg { width: 18px; height: 18px; }

        /* Alert error */
        .login-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #fef2f2;
            border: 1.5px solid #fecaca;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 24px;
        }

        .login-alert svg {
            width: 18px;
            height: 18px;
            color: #dc2626;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .login-alert-text {
            font-size: 13px;
            font-weight: 500;
            color: #991b1b;
        }

        /* Tombol submit */
        .login-btn {
            width: 100%;
            height: 50px;
            background: #1a3a7a;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.3px;
            transition: background 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 8px;
        }

        .login-btn:hover {
            background: #142d61;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(26, 58, 122, 0.30);
        }

        .login-btn:active { transform: translateY(0); }

        .login-btn svg { width: 18px; height: 18px; }

        /* Footer kecil */
        .login-footer {
            margin-top: 32px;
            text-align: center;
            font-size: 12px;
            color: #b0b8c8;
            font-weight: 500;
        }

        /* ============================================================
           RESPONSIVE DESIGN - Tablet & HP (tanpa mengubah UI desktop)
        ============================================================ */

        /* Tablet Landscape & Portrait (768px - 1024px) */
        @media (min-width: 769px) and (max-width: 1024px) {
            body {
                flex-direction: column;
                overflow-y: auto;
                background: #1a2b4a;
            }

            /* Panel Kiri untuk Tablet - menjadi hero section di atas */
            .login-left {
                width: 100%;
                min-height: 380px;
                padding: 48px 40px;
                align-items: center;
                text-align: center;
            }

            .login-left-content {
                width: 100%;
                max-width: 550px;
                margin: 0 auto;
            }

            .login-brand {
                justify-content: center;
                margin-bottom: 32px;
            }

            .login-left-title {
                text-align: center;
                font-size: 32px;
            }

            .login-left-desc {
                text-align: center;
                max-width: 500px;
                margin-left: auto;
                margin-right: auto;
            }

            .login-stats {
                justify-content: center;
                gap: 40px;
                margin-top: 40px;
            }

            /* Dekorasi untuk tablet */
            .login-left-dots {
                top: 20px;
                left: 20px;
                width: 100px;
                height: 100px;
            }

            .login-left-dots-br {
                bottom: 20px;
                right: 20px;
                width: 80px;
                height: 80px;
            }

            .login-circle-1 {
                width: 250px;
                height: 250px;
                bottom: -60px;
                left: -60px;
            }

            .login-circle-2 {
                width: 200px;
                height: 200px;
                top: -50px;
                right: -50px;
            }

            /* Panel Kanan untuk Tablet */
            .login-right {
                width: 100%;
                max-width: 550px;
                margin: 0 auto;
                padding: 48px 40px;
                box-shadow: 0 -8px 32px rgba(10,18,45,0.15);
                border-radius: 32px 32px 0 0;
            }

            .login-right-header {
                text-align: center;
            }

            .login-right-title {
                font-size: 28px;
            }

            .login-right-sub {
                font-size: 14px;
            }

            /* Tombol tetap full width */
            .login-btn {
                height: 52px;
                font-size: 16px;
            }
        }

        /* Mobile HP (max-width: 768px) */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
                overflow-y: auto;
                background: #1a2b4a;
            }

            /* Panel Kiri untuk Mobile */
            .login-left {
                width: 100%;
                min-height: auto;
                padding: 40px 24px 32px 24px;
                align-items: center;
                text-align: center;
            }

            .login-left-content {
                width: 100%;
            }

            .login-brand {
                justify-content: center;
                margin-bottom: 28px;
                gap: 10px;
            }

            .login-brand-icon {
                width: 48px;
                height: 48px;
            }

            .navbar-logo {
                width: 40px;
                height: 40px;
            }

            .login-brand-name {
                font-size: 20px;
            }

            .login-left-title {
                font-size: 26px;
                text-align: center;
                margin-bottom: 12px;
            }

            .login-left-desc {
                font-size: 14px;
                text-align: center;
                max-width: 100%;
                padding: 0 8px;
            }

            .login-stats {
                justify-content: center;
                gap: 24px;
                margin-top: 32px;
                flex-wrap: wrap;
            }

            .login-stat-num {
                font-size: 20px;
            }

            .login-stat-label {
                font-size: 11px;
            }

            .login-stat-divider {
                display: none;
            }

            /* Dekorasi untuk mobile - diperkecil */
            .login-left-dots {
                top: 15px;
                left: 15px;
                width: 80px;
                height: 80px;
                background-size: 12px 12px;
            }

            .login-left-dots-br {
                bottom: 15px;
                right: 15px;
                width: 60px;
                height: 60px;
                background-size: 12px 12px;
            }

            .login-circle-1 {
                width: 180px;
                height: 180px;
                bottom: -40px;
                left: -40px;
            }

            .login-circle-2 {
                width: 140px;
                height: 140px;
                top: -30px;
                right: -30px;
            }

            /* Panel Kanan untuk Mobile */
            .login-right {
                width: 100%;
                padding: 36px 24px 40px 24px;
                box-shadow: 0 -4px 24px rgba(10,18,45,0.12);
                border-radius: 28px 28px 0 0;
            }

            .login-right-header {
                margin-bottom: 28px;
                text-align: center;
            }

            .login-right-tag {
                font-size: 10px;
                padding: 4px 10px;
                margin-bottom: 12px;
            }

            .login-right-title {
                font-size: 24px;
                margin-bottom: 6px;
            }

            .login-right-sub {
                font-size: 13px;
            }

            /* Form field untuk mobile - touch friendly */
            .login-field-group {
                margin-bottom: 18px;
            }

            .login-field-label {
                font-size: 13px;
                margin-bottom: 6px;
            }

            .login-input {
                height: 52px;
                font-size: 15px;
                padding: 0 44px;
            }

            .login-field-icon {
                width: 18px;
                height: 18px;
                left: 14px;
            }

            .login-pwd-toggle {
                right: 14px;
            }

            .login-pwd-toggle svg {
                width: 18px;
                height: 18px;
            }

            /* Alert untuk mobile */
            .login-alert {
                padding: 10px 14px;
                margin-bottom: 20px;
            }

            .login-alert svg {
                width: 16px;
                height: 16px;
            }

            .login-alert-text {
                font-size: 12px;
            }

            /* Tombol untuk mobile - lebih besar untuk tap */
            .login-btn {
                height: 52px;
                font-size: 15px;
                margin-top: 8px;
            }

            .login-btn svg {
                width: 18px;
                height: 18px;
            }

            /* Footer */
            .login-footer {
                margin-top: 28px;
                font-size: 11px;
            }
        }

        /* Untuk HP yang lebih kecil (max-width: 480px) */
        @media (max-width: 480px) {
            .login-left {
                padding: 32px 20px 28px 20px;
            }

            .login-brand {
                margin-bottom: 24px;
            }

            .login-brand-icon {
                width: 44px;
                height: 44px;
            }

            .navbar-logo {
                width: 36px;
                height: 36px;
            }

            .login-brand-name {
                font-size: 18px;
            }

            .login-left-title {
                font-size: 24px;
            }

            .login-left-desc {
                font-size: 13px;
                padding: 0 4px;
            }

            .login-stats {
                gap: 20px;
                margin-top: 28px;
            }

            .login-stat-num {
                font-size: 18px;
            }

            .login-stat-label {
                font-size: 10px;
            }

            .login-right {
                padding: 28px 20px 32px 20px;
            }

            .login-right-title {
                font-size: 22px;
            }

            .login-right-sub {
                font-size: 12px;
            }

            .login-input {
                height: 50px;
                font-size: 14px;
            }

            .login-btn {
                height: 50px;
                font-size: 14px;
            }
        }

        /* Animasi masuk */
        .login-right-header,
        .login-field-group,
        .login-btn,
        .login-footer {
            animation: loginFadeUp 0.45s ease both;
        }

        .login-field-group:nth-child(2) { animation-delay: 0.05s; }
        .login-field-group:nth-child(3) { animation-delay: 0.10s; }
        .login-btn { animation-delay: 0.15s; }
        .login-footer { animation-delay: 0.20s; }

        @keyframes loginFadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

    {{-- ── Panel Kiri ── --}}
    <div class="login-left">
        <div class="login-left-bg"></div>
        <div class="login-left-overlay"></div>
        <div class="login-left-dots"></div>
        <div class="login-left-dots-br"></div>
        <div class="login-circle-1"></div>
        <div class="login-circle-2"></div>

        <div class="login-left-content">
            {{-- Brand --}}
            <div class="login-brand">
                <div class="login-brand-icon">
                    <img src="{{ asset('asset/img/LogoTemuHunian-new.png') }}" 
                    alt="Logo TemuHunian" 
                    class="navbar-logo">
                </div>
                <span class="login-brand-name">TemuHunian</span>
            </div>

            {{-- Judul --}}
            <h1 class="login-left-title">
                Panel Admin<br>
                <span>TemuHunian</span>
            </h1>
            <p class="login-left-desc">
                Kelola perumahan, tipe rumah, dan jadwal kunjungan
                dari satu dashboard yang terpusat dan mudah digunakan.
            </p>

            {{-- Statistik kecil --}}
            <div class="login-stats">
                <div class="login-stat-item">
                    <span class="login-stat-num">100+</span>
                    <span class="login-stat-label">Unit Tersedia</span>
                </div>
                <div class="login-stat-divider"></div>
                <div class="login-stat-item">
                    <span class="login-stat-num">50+</span>
                    <span class="login-stat-label">Booking Aktif</span>
                </div>
                <div class="login-stat-divider"></div>
                <div class="login-stat-item">
                    <span class="login-stat-num">10+</span>
                    <span class="login-stat-label">Proyek Perumahan</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Panel Kanan - Form ── --}}
    <div class="login-right">

        {{-- Header --}}
        <div class="login-right-header">
            <span class="login-right-tag">Admin Portal</span>
            <h2 class="login-right-title">Masuk ke Dashboard</h2>
            <p class="login-right-sub">Masukkan kredensial admin Anda untuk melanjutkan.</p>
        </div>

        {{-- Alert error --}}
        @if(session('error'))
        <div class="login-alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span class="login-alert-text">{{ session('error') }}</span>
        </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="/admin/login">
            @csrf

            {{-- Email --}}
            <div class="login-field-group">
                <label class="login-field-label" for="email">Email</label>
                <div class="login-field-wrap">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="login-input"
                        placeholder="admin@temuhunian.com"
                        autocomplete="email"
                        required
                    >
                    <svg class="login-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                </div>
            </div>

            {{-- Password --}}
            <div class="login-field-group">
                <label class="login-field-label" for="password">Password</label>
                <div class="login-field-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="login-input"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                    <svg class="login-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0110 0v4"/>
                    </svg>
                    {{-- Toggle show/hide password --}}
                    <button type="button" class="login-pwd-toggle" id="pwdToggle" aria-label="Tampilkan password">
                        <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Tombol Login --}}
            <button type="submit" class="login-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/>
                    <polyline points="10 17 15 12 10 7"/>
                    <line x1="15" y1="12" x2="3" y2="12"/>
                </svg>
                Masuk ke Dashboard
            </button>

        </form>

        {{-- Footer --}}
        <p class="login-footer">© {{ date('Y') }} TemuHunian. All rights reserved.</p>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        /* Toggle show/hide password */
        const pwdInput  = document.getElementById('password');
        const pwdToggle = document.getElementById('pwdToggle');
        const eyeIcon   = document.getElementById('eyeIcon');

        const eyeOpen = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                         <circle cx="12" cy="12" r="3"/>`;
        const eyeOff  = `<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/>
                         <path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/>
                         <line x1="1" y1="1" x2="23" y2="23"/>`;

        if (pwdToggle && pwdInput) {
            pwdToggle.addEventListener('click', function () {
                const isHidden = pwdInput.type === 'password';
                pwdInput.type  = isHidden ? 'text' : 'password';
                eyeIcon.innerHTML = isHidden ? eyeOff : eyeOpen;
            });
        }
    </script>
</body>
</html>