@extends('layouts.app')

@section('content')

@push('styles')
<style>
    .contact-page {
        background: #f4f7f4;
        font-family: 'Plus Jakarta Sans', sans-serif;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero Section */
    .contact-hero {
        background: linear-gradient(135deg, #1a2b4a 0%, #1a3a7a 100%);
        padding: 48px 0 44px;
        position: relative;
        overflow: hidden;
    }

    .contact-hero::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,.06);
    }

    .contact-hero::after {
        content: '';
        position: absolute;
        bottom: 10px;
        left: 20px;
        width: 110px;
        height: 110px;
        background-image: radial-gradient(circle, rgba(59,130,246,.28) 1.5px, transparent 1.5px);
        background-size: 16px 16px;
    }

    .contact-hero-content {
        position: relative;
        z-index: 2;
    }

    .contact-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.18);
        color: rgba(255,255,255,.85);
        font-size: 12px;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 14px;
    }

    .contact-hero-badge svg {
        width: 13px;
        height: 13px;
    }

    .contact-hero-title {
        font-size: clamp(24px, 3.5vw, 36px);
        font-weight: 800;
        color: #fff;
        letter-spacing: -.5px;
        margin-bottom: 8px;
    }

    .contact-hero-sub {
        font-size: 15px;
        color: rgba(255,255,255,.68);
        margin: 0;
    }

    /* Main Content */
    .contact-main {
        padding: 48px 0;
    }

    /* Cards */
    .contact-info-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1.5px solid #eaeff4;
        padding: 28px 24px;
        text-align: center;
        transition: transform .2s ease, box-shadow .2s ease;
        height: 100%;
    }

    .contact-info-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(10,18,45,.1);
    }

    .contact-info-icon {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #eef2ff 0%, #e0e8f5 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .contact-info-icon svg {
        width: 28px;
        height: 28px;
        color: #1a3a7a;
    }

    .contact-info-title {
        font-size: 18px;
        font-weight: 800;
        color: #1a2b4a;
        margin-bottom: 12px;
    }

    .contact-info-detail {
        font-size: 14px;
        color: #5a687c;
        line-height: 1.6;
        margin: 0;
    }

    .contact-info-detail a {
        color: #1a3a7a;
        text-decoration: none;
        font-weight: 600;
    }

    .contact-info-detail a:hover {
        text-decoration: underline;
    }

    /* Form Card */
    .contact-form-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1.5px solid #eaeff4;
        padding: 36px 40px;
        box-shadow: 0 4px 24px rgba(10,18,45,.06);
    }

    .contact-form-title {
        font-size: 22px;
        font-weight: 800;
        color: #1a2b4a;
        margin-bottom: 8px;
    }

    .contact-form-sub {
        font-size: 14px;
        color: #8a95a8;
        font-weight: 400;
        margin-bottom: 28px;
        line-height: 1.6;
    }

    /* Alert */
    .contact-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: #fef2f2;
        border: 1.5px solid #fecaca;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 24px;
    }

    .contact-alert svg {
        width: 18px;
        height: 18px;
        color: #dc2626;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .contact-alert p {
        font-size: 13px;
        font-weight: 500;
        color: #991b1b;
        margin: 0;
    }

    .contact-success {
        background: #ecfdf5;
        border-color: #a7f3d0;
    }

    .contact-success svg {
        color: #059669;
    }

    .contact-success p {
        color: #065f46;
    }

    /* Form Fields */
    .contact-field {
        margin-bottom: 24px;
    }

    .contact-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #1a2b4a;
        margin-bottom: 8px;
    }

    .contact-label-required::after {
        content: ' *';
        color: #dc2626;
    }

    .contact-input-wrap {
        position: relative;
    }

    .contact-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: #8a95a8;
        pointer-events: none;
        transition: color .2s;
    }

    .contact-input-wrap:focus-within .contact-input-icon {
        color: #1a3a7a;
    }

    .contact-input,
    .contact-textarea {
        width: 100%;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 15px;
        font-weight: 500;
        color: #1a2b4a;
        background: #f8fafc;
        outline: none;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .contact-input {
        height: 52px;
        padding: 0 14px 0 44px;
    }

    .contact-textarea {
        padding: 14px 14px 14px 44px;
        resize: vertical;
        min-height: 120px;
    }

    .contact-input::placeholder,
    .contact-textarea::placeholder {
        color: #b0b8c8;
        font-weight: 400;
    }

    .contact-input:focus,
    .contact-textarea:focus {
        border-color: #1a3a7a;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(26,58,122,.09);
    }

    /* Submit Button */
    .btn-contact-submit {
        width: 100%;
        height: 52px;
        background: #1a3a7a;
        color: #fff;
        border: none;
        border-radius: 12px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background .2s, transform .15s, box-shadow .2s;
    }

    .btn-contact-submit:hover {
        background: #142d61;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(26,58,122,.28);
    }

    .btn-contact-submit svg {
        width: 18px;
        height: 18px;
    }

    /* Map Section */
    .contact-map-section {
        margin-top: 48px;
    }

    .contact-map-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1.5px solid #eaeff4;
        overflow: hidden;
    }

    .contact-map-title {
        font-size: 16px;
        font-weight: 800;
        color: #1a2b4a;
        padding: 20px 24px 0;
        margin-bottom: 0;
    }

    .contact-map-container {
        width: 100%;
        height: 320px;
    }

    .contact-map-container iframe {
        width: 100%;
        height: 100%;
        border: 0;
    }

    /* Animations */
    .ct-animate {
        animation: ctFadeUp .4s ease both;
    }

    @keyframes ctFadeUp {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ═══════════════════════════════════════
       MOBILE RESPONSIVENESS (max-width: 767px)
    ═══════════════════════════════════════ */
    @media (max-width: 767px) {

        /* Hero */
        .contact-hero { padding: 32px 0 28px; }
        .contact-hero-title { font-size: 22px; }
        .contact-hero-sub { font-size: 13px; }

        /* Main padding lebih rapat */
        .contact-main { padding: 28px 0; }

        /* ── Info Cards: 2 kolom di mobile ── */
        .contact-main .row.mb-5 > div[class*="col-12"] {
            width: 50% !important;
            flex: 0 0 50% !important;
            max-width: 50% !important;
        }

        /* Card info lebih compact */
        .contact-info-card {
            padding: 18px 14px;
            border-radius: 14px;
        }

        .contact-info-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            margin-bottom: 12px;
        }

        .contact-info-icon svg {
            width: 20px;
            height: 20px;
        }

        .contact-info-title {
            font-size: 13px;
            margin-bottom: 8px;
        }

        .contact-info-detail {
            font-size: 12px;
            line-height: 1.55;
        }

        /* Card ketiga (Email & Jam): full width sendiri */
        .contact-main .row.mb-5 > div[class*="col-12"]:last-child {
            width: 100% !important;
            flex: 0 0 100% !important;
            max-width: 100% !important;
        }

        .contact-main .row.mb-5 > div[class*="col-12"]:last-child .contact-info-card {
            display: flex;
            align-items: center;
            text-align: left;
            gap: 14px;
            padding: 16px 18px;
        }

        .contact-main .row.mb-5 > div[class*="col-12"]:last-child .contact-info-icon {
            margin: 0;
            flex-shrink: 0;
        }

        .contact-main .row.mb-5 > div[class*="col-12"]:last-child .contact-info-title {
            margin-bottom: 4px;
        }

        /* ── Form Card ── */
        .contact-form-card {
            padding: 22px 18px;
            border-radius: 16px;
        }

        .contact-form-title { font-size: 18px; }
        .contact-form-sub   { font-size: 13px; margin-bottom: 20px; }

        .contact-field { margin-bottom: 18px; }
        .contact-label { font-size: 12px; margin-bottom: 6px; }

        .contact-input  { height: 46px; font-size: 13px; }
        .contact-textarea { font-size: 13px; min-height: 100px; }

        .btn-contact-submit {
            height: 48px;
            font-size: 14px;
            border-radius: 11px;
        }

        /* ── Map Card ── */
        .contact-map-card { border-radius: 16px; }
        .contact-map-title { font-size: 14px; padding: 16px 18px 0; }
        .contact-map-container { height: 240px; }

        /* Gap antar row lebih rapat */
        .contact-main .row.g-4 { --bs-gutter-y: 16px; }
        .contact-main .row.mb-5 { --bs-gutter-x: 12px; --bs-gutter-y: 12px; margin-bottom: 20px !important; }
    }

    @media (max-width: 400px) {
        .contact-info-card { padding: 14px 10px; }
        .contact-info-title { font-size: 12px; }
        .contact-info-detail { font-size: 11px; }
        .contact-form-card { padding: 18px 14px; }
        .contact-input { height: 44px; }
        .btn-contact-submit { height: 46px; font-size: 13px; }
    }
</style>
@endpush

<div class="contact-page">

    {{-- Hero Section --}}
    <div class="contact-hero">
        <div class="container contact-hero-content">
            <span class="contact-hero-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
                Hubungi Kami
            </span>
            <h1 class="contact-hero-title">Kami Siap Membantu Anda</h1>
            <p class="contact-hero-sub">Ada pertanyaan? Tim kami akan dengan senang hati membantu Anda.</p>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="contact-main">
        <div class="container">

            {{-- Info Cards Row --}}
            <div class="row g-4 mb-5">
                {{-- Alamat --}}
                <div class="col-12 col-md-4">
                    <div class="contact-info-card ct-animate">
                        <div class="contact-info-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                                <circle cx="12" cy="9" r="2.5"/>
                            </svg>
                        </div>
                        <h3 class="contact-info-title">Alamat Kantor</h3>
                        <p class="contact-info-detail">
                            Jl. Ahmad Yani No.1<br>
                            Sidoarjo, Jawa Timur 61219
                        </p>
                    </div>
                </div>

                {{-- Telepon --}}
                <div class="col-12 col-md-4">
                    <div class="contact-info-card ct-animate" style="animation-delay: 0.05s">
                        <div class="contact-info-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.362 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
                            </svg>
                        </div>
                        <h3 class="contact-info-title">Hubungi Kami</h3>
                        <p class="contact-info-detail">
                            <a href="tel:02265452041">022-6545-2041</a><br>
                            <a href="tel:081234567890">0812-3456-7890</a> (WhatsApp)
                        </p>
                    </div>
                </div>

                {{-- Email & Jam --}}
                <div class="col-12 col-md-4">
                    <div class="contact-info-card ct-animate" style="animation-delay: 0.1s">
                        <div class="contact-info-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                        <h3 class="contact-info-title">Email & Jam Kerja</h3>
                        <p class="contact-info-detail">
                            <a href="mailto:admintemuhunian@gmail.com">admintemuhunian@gmail.com</a><br>
                            Senin – Sabtu: 08.00 – 17.00 WIB
                        </p>
                    </div>
                </div>
            </div>

            {{-- Form and Map Row --}}
            <div class="row g-4">
                {{-- Contact Form --}}
                <div class="col-12 col-lg-6">
                    <div class="contact-form-card ct-animate" style="animation-delay: 0.05s">
                        <h2 class="contact-form-title">Kirim Pesan</h2>
                        <p class="contact-form-sub">Isi formulir di bawah ini, tim kami akan merespon dalam 1x24 jam.</p>

                        {{-- Alert Error --}}
                        @if(session('error'))
                        <div class="contact-alert">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <p>{{ session('error') }}</p>
                        </div>
                        @endif

                        {{-- Alert Success --}}
                        @if(session('success'))
                        <div class="contact-alert contact-success">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <polyline points="22 4 12 14.01 9 11.01"/>
                            </svg>
                            <p>{{ session('success') }}</p>
                        </div>
                        @endif

                        {{-- Form --}}
                        <form action="{{ route('contact.send') }}" method="POST">
                            @csrf

                            <div class="contact-field">
                                <label class="contact-label contact-label-required" for="name">Nama Lengkap</label>
                                <div class="contact-input-wrap">
                                    <svg class="contact-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                        <circle cx="12" cy="7" r="4"/>
                                    </svg>
                                    <input type="text" id="name" name="name"
                                           class="contact-input"
                                           placeholder="Contoh: Budi Santoso"
                                           value="{{ old('name') }}"
                                           required>
                                </div>
                                @error('name')
                                    <small style="color: #dc2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="contact-field">
                                <label class="contact-label contact-label-required" for="email">Email</label>
                                <div class="contact-input-wrap">
                                    <svg class="contact-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                        <polyline points="22,6 12,13 2,6"/>
                                    </svg>
                                    <input type="email" id="email" name="email"
                                           class="contact-input"
                                           placeholder="contoh@email.com"
                                           value="{{ old('email') }}"
                                           required>
                                </div>
                                @error('email')
                                    <small style="color: #dc2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="contact-field">
                                <label class="contact-label contact-label-required" for="phone">Nomor Telepon</label>
                                <div class="contact-input-wrap">
                                    <svg class="contact-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.362 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
                                    </svg>
                                    <input type="tel" id="phone" name="phone"
                                           class="contact-input"
                                           placeholder="081234567890"
                                           value="{{ old('phone') }}"
                                           required>
                                </div>
                                @error('phone')
                                    <small style="color: #dc2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="contact-field">
                                <label class="contact-label contact-label-required" for="subject">Subjek</label>
                                <div class="contact-input-wrap">
                                    <svg class="contact-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                    <input type="text" id="subject" name="subject"
                                           class="contact-input"
                                           placeholder="Subjek pesan Anda"
                                           value="{{ old('subject') }}"
                                           required>
                                </div>
                                @error('subject')
                                    <small style="color: #dc2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="contact-field">
                                <label class="contact-label contact-label-required" for="message">Pesan</label>
                                <div class="contact-input-wrap">
                                    <svg class="contact-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                    <textarea id="message" name="message"
                                              class="contact-textarea"
                                              placeholder="Tulis pesan Anda di sini..."
                                              required>{{ old('message') }}</textarea>
                                </div>
                                @error('message')
                                    <small style="color: #dc2626; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn-contact-submit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="22" y1="2" x2="11" y2="13"/>
                                    <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                                </svg>
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Google Maps --}}
                <div class="col-12 col-lg-6">
                    <div class="contact-map-card ct-animate" style="animation-delay: 0.1s">
                        <h3 class="contact-map-title">Lokasi Kami</h3>
                        <div class="contact-map-container">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3425.59207126968!2d112.71528530986727!3d-7.446159223343166!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7e6b4f414d77b%3A0xcfffb9adcd160eb9!2sAlun-Alun%20Sidoarjo%2C%20Kec.%20Sidoarjo%2C%20Kabupaten%20Sidoarjo%2C%20Jawa%20Timur!5e1!3m2!1sid!2sid!4v1776312929508!5m2!1sid!2sid" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>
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

                {{-- Kolom 1: Brand & Sosmed --}}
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
                        <a href="#" class="footer-social-btn" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                <circle cx="12" cy="12" r="4"/>
                                <circle cx="17.5" cy="6.5" r="0.5" fill="currentColor"/>
                            </svg>
                        </a>
                        <a href="#" class="footer-social-btn" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                            </svg>
                        </a>
                        <a href="#" class="footer-social-btn" aria-label="Twitter">
                            <svg viewBox="0 0 24 24" fill="currentColor" stroke="none">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                        <a href="#" class="footer-social-btn" aria-label="WhatsApp">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Kolom 2: Navigasi --}}
                <div class="col-6 col-md-3 col-lg-2">
                    <p class="footer-col-title">Navigasi</p>
                    <ul class="footer-nav">
                        <li><a href="/">Beranda</a></li>
                        <li><a href="{{ route('perumahan.index') }}">Perumahan</a></li>
                        <li><a href="{{ route('booking.check.form') }}">Cek Status</a></li>
                        <li><a href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>

                {{-- Kolom 3: Layanan --}}
                <div class="col-6 col-md-3 col-lg-2">
                    <p class="footer-col-title">Layanan</p>
                    <ul class="footer-nav">
                        <li><a href="/perumahan">Cari Perumahan</a></li>
                        <li><a href="/cek-status">Booking Kunjungan</a></li>
                        <li><a href="/perumahan">Tipe Rumah</a></li>
                        <li><a href="/contact">Konsultasi</a></li>
                    </ul>
                </div>

                {{-- Kolom 4: Kontak --}}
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

    {{-- Divider --}}
    <div class="footer-divider"></div>

    {{-- Bottom bar --}}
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