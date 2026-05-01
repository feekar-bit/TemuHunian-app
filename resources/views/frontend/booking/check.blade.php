@extends('layouts.app')

@section('content')

@push('styles')
<style>
    .check-page {
        background: #f4f7f4;
        font-family: 'Plus Jakarta Sans', sans-serif;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero */
    .check-hero {
        background: linear-gradient(135deg, #1a2b4a 0%, #1a3a7a 100%);
        padding: 48px 0 44px;
        position: relative;
        overflow: hidden;
    }

    .check-hero::before { content:''; position:absolute; top:-40px; right:-40px; width:260px; height:260px; border-radius:50%; border:1px solid rgba(255,255,255,.06); }
    .check-hero::after  { content:''; position:absolute; bottom:10px; left:20px; width:110px; height:110px; background-image:radial-gradient(circle,rgba(59,130,246,.28) 1.5px,transparent 1.5px); background-size:16px 16px; }

    .check-hero-content { position:relative; z-index:2; }
    .check-hero-badge { display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.18); color:rgba(255,255,255,.85); font-size:12px; font-weight:700; padding:5px 14px; border-radius:999px; margin-bottom:14px; }
    .check-hero-badge svg { width:13px; height:13px; }
    .check-hero-title { font-size:clamp(24px,3.5vw,36px); font-weight:800; color:#fff; letter-spacing:-.5px; margin-bottom:8px; }
    .check-hero-sub { font-size:15px; color:rgba(255,255,255,.68); margin:0; }

    /* Main */
    .check-main { padding:48px 0; }

    .check-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1.5px solid #eaeff4;
        padding: 36px 40px;
        box-shadow: 0 4px 24px rgba(10,18,45,.06);
        max-width: 520px;
        margin: 0 auto;
    }

    .check-card-title {
        font-size: 16px;
        font-weight: 800;
        color: #1a2b4a;
        margin-bottom: 6px;
    }

    .check-card-sub {
        font-size: 14px;
        color: #8a95a8;
        font-weight: 400;
        margin-bottom: 28px;
        line-height: 1.6;
    }

    /* Alert error */
    .check-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: #fef2f2;
        border: 1.5px solid #fecaca;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 24px;
    }

    .check-alert svg { width: 18px; height: 18px; color: #dc2626; flex-shrink: 0; margin-top: 1px; }
    .check-alert p { font-size: 13px; font-weight: 500; color: #991b1b; margin: 0; }

    /* Field */
    .check-field { margin-bottom: 24px; }
    .check-label { display:block; font-size:13px; font-weight:700; color:#1a2b4a; margin-bottom:8px; }
    .check-label-required::after { content:' *'; color:#dc2626; }

    .check-input-wrap { position:relative; }
    .check-input-icon { position:absolute; left:14px; top:50%; transform:translateY(-50%); width:18px; height:18px; color:#8a95a8; pointer-events:none; transition:color .2s; }
    .check-input-wrap:focus-within .check-input-icon { color:#1a3a7a; }

    .check-input {
        width:100%; height:52px;
        padding:0 14px 0 44px;
        border:1.5px solid #e2e8f0;
        border-radius:12px;
        font-family:'Plus Jakarta Sans',sans-serif;
        font-size:15px; font-weight:700;
        color:#1a2b4a;
        background:#f8fafc;
        outline:none;
        letter-spacing:1px;
        transition:border-color .2s, box-shadow .2s, background .2s;
    }

    .check-input::placeholder { color:#b0b8c8; font-weight:400; letter-spacing:0; }
    .check-input:focus { border-color:#1a3a7a; background:#fff; box-shadow:0 0 0 3px rgba(26,58,122,.09); }

    .btn-check-submit {
        width:100%; height:52px;
        background:#1a3a7a; color:#fff;
        border:none; border-radius:12px;
        font-family:'Plus Jakarta Sans',sans-serif;
        font-size:15px; font-weight:700;
        cursor:pointer;
        display:flex; align-items:center; justify-content:center; gap:8px;
        transition:background .2s, transform .15s, box-shadow .2s;
    }

    .btn-check-submit:hover { background:#142d61; transform:translateY(-2px); box-shadow:0 8px 24px rgba(26,58,122,.28); }
    .btn-check-submit svg { width:18px; height:18px; }

    /* Divider */
    .check-divider { height:1px; background:#f1f5f9; margin:28px 0; }

    /* Hint */
    .check-hint {
        background: #eef2ff;
        border: 1.5px solid #c7d2fe;
        border-radius: 12px;
        padding: 14px 16px;
        display: flex;
        gap: 10px;
        align-items: flex-start;
    }

    .check-hint-icon { width:18px; height:18px; color:#1a3a7a; flex-shrink:0; margin-top:1px; }
    .check-hint-text { font-size:13px; color:#4a5568; font-weight:500; line-height:1.6; }
    .check-hint-text strong { color:#1a3a7a; }

    /* Link ke halaman perumahan */
    .check-back-link {
        display:flex; align-items:center; justify-content:center; gap:6px;
        margin-top:20px;
        font-size:14px; font-weight:600; color:#8a95a8;
        text-decoration:none;
        transition:color .2s;
    }

    .check-back-link:hover { color:#1a3a7a; }
    .check-back-link svg { width:15px; height:15px; }

    /* Animasi */
    .ck-animate { animation: ckFadeUp .4s ease both; }
    @keyframes ckFadeUp { from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);} }

    /* ── Mobile Responsiveness ── */
    @media(max-width:767px) {
        .check-hero { padding:32px 0 28px; }
        .check-hero-title { font-size:22px; }
        .check-hero-sub { font-size:13px; }
        .check-main { padding:28px 0; }

        .check-card {
            padding:24px 18px;
            border-radius:16px;
            margin: 0 4px;
        }

        .check-card-title { font-size:15px; }
        .check-card-sub { font-size:13px; margin-bottom:22px; }

        .check-input {
            height:48px;
            font-size:14px;
        }

        .btn-check-submit {
            height:48px;
            font-size:14px;
        }

        .check-hint {
            padding:12px 14px;
            gap:8px;
        }

        .check-hint-text { font-size:12px; }

        .check-divider { margin:22px 0; }

        .check-back-link { font-size:13px; margin-top:16px; }
    }

    @media(max-width:400px) {
        .check-card { padding:20px 14px; margin:0; }
        .check-input { font-size:13px; }
        .btn-check-submit { font-size:13px; height:46px; }
    }
</style>
@endpush

<div class="check-page">

    {{-- Hero --}}
    <div class="check-hero">
        <div class="container check-hero-content">
            <span class="check-hero-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Cek Status
            </span>
            <h1 class="check-hero-title">Cek Status Booking Survey</h1>
            <p class="check-hero-sub">Masukkan kode booking yang Anda terima untuk melihat status terkini.</p>
        </div>
    </div>

    {{-- Main --}}
    <div class="check-main">
        <div class="container">

            <div class="check-card ck-animate">

                <h2 class="check-card-title">Lacak Booking Anda</h2>
                <p class="check-card-sub">Kode booking dapat ditemukan di halaman konfirmasi setelah Anda melakukan booking.</p>

                {{-- Alert error --}}
                @if(session('error'))
                <div class="check-alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <p>{{ session('error') }}</p>
                </div>
                @endif

                {{-- Form --}}
                <form action="{{ route('booking.check') }}" method="POST">
                    @csrf

                    <div class="check-field">
                        <label class="check-label check-label-required" for="booking_code">Kode Booking</label>
                        <div class="check-input-wrap">
                            <svg class="check-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                            <input type="text" id="booking_code" name="booking_code"
                                   class="check-input"
                                   placeholder="Contoh: TH-AB12CD"
                                   value="{{ old('booking_code') }}"
                                   autocomplete="off"
                                   style="text-transform:uppercase;">
                        </div>
                    </div>

                    <button type="submit" class="btn-check-submit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Cek Status Sekarang
                    </button>
                </form>

                <div class="check-divider"></div>

                <div class="check-hint">
                    <svg class="check-hint-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <p class="check-hint-text">
                        Kode booking terdiri dari prefix <strong>TH-</strong> diikuti kombinasi huruf dan angka.
                        Jika lupa kode booking, hubungi kami di <strong>022-6545-2041</strong> atau email ke <strong>temuhunian@gmail.com</strong>.
                    </p>
                </div>

                <a href="{{ route('perumahan.index') }}" class="check-back-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                    Kembali ke Daftar Perumahan
                </a>

            </div>

        </div>
    </div>

</div>

{{-- ============================================================
     FOOTER
============================================================ --}}

@push('styles')
<style>
    /* ============================================================
       FOOTER - TemuHunian
    ============================================================ */
    .site-footer {
        background: #1a2b4a;
        color: rgba(255,255,255,0.72);
        font-family: 'Plus Jakarta Sans', sans-serif;
        position: relative;
        overflow: hidden;
    }

    /* Dot dekoratif kiri */
    .site-footer::before {
        content: '';
        position: absolute;
        top: 30px;
        left: 30px;
        width: 140px;
        height: 140px;
        background-image: radial-gradient(circle, rgba(59,130,246,0.20) 1.5px, transparent 1.5px);
        background-size: 18px 18px;
        pointer-events: none;
    }

    /* Lingkaran dekoratif kanan bawah */
    .site-footer::after {
        content: '';
        position: absolute;
        bottom: -80px;
        right: -80px;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,0.05);
        pointer-events: none;
    }

    /* ── Main footer body ── */
    .footer-main {
        padding: 72px 0 48px;
        position: relative;
        z-index: 1;
    }

    /* ── Brand kolom kiri ── */
    .footer-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        text-decoration: none;
    }

    .footer-brand-icon {
        width: 40px;
        height: 40px;
        background: #1a3a7a;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .footer-brand-icon svg {
        width: 20px;
        height: 20px;
        color: #ffffff;
    }

    .footer-brand-name {
        font-size: 20px;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.3px;
    }

    .footer-brand-desc {
        font-size: 14px;
        line-height: 1.7;
        color: rgba(255,255,255,0.55);
        max-width: 280px;
        margin-bottom: 28px;
    }

    /* Sosmed icons */
    .footer-socials {
        display: flex;
        gap: 10px;
    }

    .footer-social-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.10);
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: background 0.22s ease, border-color 0.22s ease, transform 0.18s ease;
    }

    .footer-social-btn:hover {
        background: #1a3a7a;
        border-color: #1a3a7a;
        transform: translateY(-2px);
    }

    .footer-social-btn svg {
        width: 16px;
        height: 16px;
        color: rgba(255,255,255,0.70);
        transition: color 0.22s ease;
    }

    .footer-social-btn:hover svg { color: #ffffff; }

    /* ── Kolom heading ── */
    .footer-col-title {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: #ffffff;
        margin-bottom: 20px;
    }

    /* ── Nav list ── */
    .footer-nav {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .footer-nav li a {
        font-size: 14px;
        font-weight: 500;
        color: rgba(255,255,255,0.55);
        text-decoration: none;
        transition: color 0.2s ease, padding-left 0.2s ease;
        display: inline-block;
    }

    .footer-nav li a:hover {
        color: #ffffff;
        padding-left: 4px;
    }

    /* ── Kontak info ── */
    .footer-contact-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .footer-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .footer-contact-icon {
        width: 32px;
        height: 32px;
        background: rgba(255,255,255,0.07);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .footer-contact-icon svg {
        width: 14px;
        height: 14px;
        color: rgba(255,255,255,0.65);
    }

    .footer-contact-text {
        font-size: 13px;
        color: rgba(255,255,255,0.55);
        line-height: 1.55;
        font-weight: 500;
    }

    /* ── Divider ── */
    .footer-divider {
        height: 1px;
        background: rgba(255,255,255,0.08);
        position: relative;
        z-index: 1;
    }

    /* ── Bottom bar ── */
    .footer-bottom {
        padding: 20px 0;
        position: relative;
        z-index: 1;
    }

    .footer-bottom-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .footer-copy {
        font-size: 13px;
        color: rgba(255,255,255,0.38);
        font-weight: 400;
    }

    .footer-copy span { color: rgba(255,255,255,0.55); }

    .footer-bottom-links {
        display: flex;
        gap: 20px;
    }

    .footer-bottom-links a {
        font-size: 13px;
        color: rgba(255,255,255,0.38);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .footer-bottom-links a:hover { color: rgba(255,255,255,0.75); }

    @media (max-width: 768px) {
        .footer-main { padding: 52px 0 36px; }
        .footer-bottom-inner { justify-content: center; text-align: center; }
        .footer-bottom-links { justify-content: center; }
    }
</style>
@endpush

<footer class="site-footer">

    <div class="footer-main">
        <div class="container">
            <div class="row g-5">

                {{-- ── Kolom 1: Brand & Sosmed ── --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="/" class="footer-brand">
                        <div class="footer-brand-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                                <path d="M9 21V12h6v9"/>
                            </svg>
                        </div>
                        <span class="footer-brand-name">TemuHunian</span>
                    </a>

                    <p class="footer-brand-desc">
                        Platform pencarian hunian terbaik dengan informasi lengkap,
                        harga transparan, dan sistem booking yang terorganisir.
                    </p>

                    <div class="footer-socials">
                        {{-- Instagram --}}
                        <a href="#" class="footer-social-btn" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                <circle cx="12" cy="12" r="4"/>
                                <circle cx="17.5" cy="6.5" r="0.5" fill="currentColor"/>
                            </svg>
                        </a>
                        {{-- Facebook --}}
                        <a href="#" class="footer-social-btn" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                            </svg>
                        </a>
                        {{-- Twitter / X --}}
                        <a href="#" class="footer-social-btn" aria-label="Twitter">
                            <svg viewBox="0 0 24 24" fill="currentColor" stroke="none">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                        {{-- WhatsApp --}}
                        <a href="#" class="footer-social-btn" aria-label="WhatsApp">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- ── Kolom 2: Navigasi ── --}}
                <div class="col-6 col-md-3 col-lg-2">
                    <p class="footer-col-title">Navigasi</p>
                    <ul class="footer-nav">
                        <li><a href="/">Beranda</a></li>
                        <li><a href="{{ route('perumahan.index') }}">Perumahan</a></li>
                        <li><a href="{{ route('booking.check.form') }}">Cek Status</a></li>
                        <li><a href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>

                {{-- ── Kolom 3: Layanan ── --}}
                <div class="col-6 col-md-3 col-lg-2">
                    <p class="footer-col-title">Layanan</p>
                    <ul class="footer-nav">
                        <li><a href="/perumahan">Cari Perumahan</a></li>
                        <li><a href="/cek-status">Booking Kunjungan</a></li>
                        <li><a href="/perumahan">Tipe Rumah</a></li>
                        <li><a href="/contact">Konsultasi</a></li>
                    </ul>
                </div>

                {{-- ── Kolom 4: Kontak ── --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <p class="footer-col-title">Hubungi Kami</p>
                    <ul class="footer-contact-list">

                        <li class="footer-contact-item">
                            <div class="footer-contact-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                                    <circle cx="12" cy="9" r="2.5"/>
                                </svg>
                            </div>
                            <span class="footer-contact-text">Jl. Ahmad Yani No.1<br>Sidoarjo, Jawa Timur</span>
                        </li>

                        <li class="footer-contact-item">
                            <div class="footer-contact-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.362 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
                                </svg>
                            </div>
                            <span class="footer-contact-text">022-6545-2041</span>
                        </li>

                        <li class="footer-contact-item">
                            <div class="footer-contact-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                            </div>
                            <span class="footer-contact-text">temuhunian@gmail.com</span>
                        </li>

                        <li class="footer-contact-item">
                            <div class="footer-contact-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </div>
                            <span class="footer-contact-text">Senin – Sabtu: 08.00 – 17.00 WIB</span>
                        </li>

                    </ul>
                </div>

            </div>
        </div>
    </div>

    {{-- Divider ── --}}
    <div class="footer-divider"></div>

    {{-- Bottom bar ── --}}
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-inner">
                <p class="footer-copy mb-0">
                    © <span id="footerYear"></span> <span>TemuHunian</span>. Hak cipta dilindungi.
                </p>
                <div class="footer-bottom-links">
                    <a href="#">Kebijakan Privasi</a>
                    <a href="#">Syarat & Ketentuan</a>
                    <a href="#">Sitemap</a>
                </div>
            </div>
        </div>
    </div>

</footer>

<script>
    document.getElementById('footerYear').textContent = new Date().getFullYear();
</script>

@endsection