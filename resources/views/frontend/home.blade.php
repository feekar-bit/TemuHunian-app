@extends('layouts.app')

@section('content')

@push('styles')
<style>
    /* ============================================================
       HERO SECTION
    ============================================================ */
    .hero {
        position: relative;
        width: 100%;
        height: calc(100vh - 72px);
        min-height: 580px;
        max-height: 720px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .hero-bg {
        position: absolute;
        inset: 0;
        background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=80');
        background-size: cover;
        background-position: center;
        z-index: 0;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to right,
            rgba(10, 18, 35, 0.82) 0%,
            rgba(10, 18, 35, 0.65) 30%,
            rgba(10, 18, 35, 0.30) 55%,
            rgba(10, 18, 35, 0.0) 75%
        );
        z-index: 1;
    }

    .hero-dots {
        position: absolute;
        inset: 0;
        z-index: 2;
        pointer-events: none;
        overflow: hidden;
    }

    .hero-dots::before,
    .hero-dots::after {
        content: '';
        position: absolute;
        width: 220px;
        height: 500px;
        background-image: radial-gradient(circle, rgba(59, 130, 246, 0.65) 1.5px, transparent 1.5px);
        background-size: 18px 18px;
    }

    .hero-dots::before {
        top: 40px;
        left: 20px;
        opacity: 0.85;
    }

    .hero-dots::after {
        bottom: 80px;
        left: 40px;
        opacity: 0.6;
        width: 160px;
        height: 280px;
    }

    .hero-content {
        position: relative;
        z-index: 3;
        padding: 0 64px;
        max-width: 600px;
        margin-bottom: 60px;
    }

    .hero-title {
        font-size: clamp(38px, 5vw, 58px);
        font-weight: 800;
        color: #ffffff;
        line-height: 1.12;
        letter-spacing: -1px;
        margin-bottom: 20px;
    }

    .hero-subtitle {
        font-size: 15px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.88);
        line-height: 1.65;
        max-width: 440px;
    }

    /* ============================================================
       HERO STATS BAR — Pengganti search bar
    ============================================================ */
    .hero-stats-wrapper {
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 82%;
        max-width: 1020px;
        z-index: 10;
    }

    .hero-stats-bar {
        display: flex;
        align-items: stretch;
        background: rgba(255, 255, 255, 0.10);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-bottom: none;
        border-radius: 20px 20px 0 0;
        overflow: hidden;
        box-shadow:
            0 -8px 40px rgba(0, 0, 0, 0.22),
            inset 0 1px 0 rgba(255,255,255,0.18);
    }

    /* Tiap stat item */
    .hstat-item {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px 28px;
        position: relative;
        transition: background 0.3s ease;
        text-decoration: none;
        cursor: default;
    }

    .hstat-item:hover {
        background: rgba(255,255,255,0.08);
    }

    /* Garis pemisah vertikal */
    .hstat-item:not(:last-child)::after {
        content: '';
        position: absolute;
        right: 0;
        top: 18%;
        height: 64%;
        width: 1px;
        background: rgba(255, 255, 255, 0.18);
    }

    /* Icon bulat */
    .hstat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background 0.3s ease, transform 0.3s ease;
    }

    .hstat-item:hover .hstat-icon {
        background: rgba(255, 255, 255, 0.22);
        transform: translateY(-2px);
    }

    .hstat-icon svg {
        width: 22px;
        height: 22px;
        color: #ffffff;
        flex-shrink: 0;
    }

    /* Teks */
    .hstat-text {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .hstat-number {
        font-size: 22px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.1;
        letter-spacing: -0.5px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .hstat-number span {
        color: #60a5fa; /* aksen biru muda */
        font-size: 14px;
        font-weight: 700;
    }

    .hstat-label {
        font-size: 12.5px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.68);
        letter-spacing: 0.1px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Animasi counter saat masuk viewport */
    @keyframes hstatFadeUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .hstat-item {
        animation: hstatFadeUp 0.55s ease both;
    }
    .hstat-item:nth-child(1) { animation-delay: 0.10s; }
    .hstat-item:nth-child(2) { animation-delay: 0.20s; }
    .hstat-item:nth-child(3) { animation-delay: 0.30s; }
    .hstat-item:nth-child(4) { animation-delay: 0.40s; }

    /* Glow biru tipis di atas bar */
    .hero-stats-bar::before {
        content: '';
        position: absolute;
        top: -1px;
        left: 10%;
        width: 80%;
        height: 2px;
        background: linear-gradient(
            to right,
            transparent 0%,
            rgba(96, 165, 250, 0.70) 30%,
            rgba(147, 197, 253, 0.90) 50%,
            rgba(96, 165, 250, 0.70) 70%,
            transparent 100%
        );
        border-radius: 2px;
    }

    /* ── Responsive ── */
    @media (max-width: 992px) {
        .hero-stats-wrapper { width: 92%; }
        .hstat-item { padding: 18px 20px; gap: 12px; }
        .hstat-icon { width: 42px; height: 42px; }
        .hstat-number { font-size: 19px; }
        .hstat-label { font-size: 11.5px; }
    }

    @media (max-width: 768px) {
        .hero-stats-wrapper { width: 100%; }
        .hero-stats-bar { border-radius: 18px 18px 0 0; }
        .hstat-item { padding: 15px 14px; gap: 10px; }
        .hstat-icon { width: 36px; height: 36px; border-radius: 10px; }
        .hstat-icon svg { width: 18px; height: 18px; }
        .hstat-number { font-size: 16px; }
        .hstat-label { font-size: 10.5px; }
    }

    @media (max-width: 480px) {
        .hero-stats-bar { border-radius: 16px 16px 0 0; }
        /* Di HP kecil: 2 kolom x 2 baris */
        .hero-stats-bar { flex-wrap: wrap; }
        .hstat-item { flex: 1 1 50%; min-width: 50%; padding: 14px 16px; }
        .hstat-item:nth-child(2)::after { display: none; }
        .hstat-item:not(:last-child)::after { display: block; }
        /* Hapus border kanan item ke-2 & ke-4 */
        .hstat-item:nth-child(2n)::after { display: none; }
        /* Border horizontal antara baris */
        .hstat-item:nth-child(3),
        .hstat-item:nth-child(4) {
            border-top: 1px solid rgba(255,255,255,0.12);
        }
    }

    /* ============================================================
       SECTION 2 - PERUMAHAN PILIHAN
    ============================================================ */

    .section-perumahan {
    padding: 60px 0;
    background: #f4f7f4;
}

.section-perumahan-title {
    font-size: 28px;
    font-weight: 800;
    color: #1a2b4a;
}

.section-perumahan-subtitle {
    font-size: 14px;
    color: #6b7a94;
}

/* CARD */
.prop-card {
    background: #ffffff;
    border-radius: 20px;
    overflow: hidden;
    border: 1.5px solid #eaeff4;
    box-shadow: 0 4px 20px rgba(10,18,45,0.06);
    transition: 0.3s;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.prop-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 48px rgba(10,18,45,0.13);
}

/* IMAGE */
.prop-card-img-wrap {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.prop-card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* STATUS */
.prop-status-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    font-size: 11px;
    font-weight: 700;
    padding: 5px 10px;
    border-radius: 999px;
    color: #fff;
}

.prop-status-available { background: #16a34a; }
.prop-status-sold { background: #dc2626; }
.prop-status-preorder { background: #ea580c; }

/* BODY */
.prop-card-body {
    padding: 20px;
    flex: 1;
}

.prop-card-name {
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 6px;
}

.prop-card-location {
    font-size: 13px;
    color: #6b7a94;
    margin-bottom: 12px;
}

.prop-card-price {
    font-size: 15px;
    font-weight: bold;
    color: #1a3a7a;
    margin-bottom: 15px;
}

/* BUTTON */
.btn-prop-detail {
    display: block;
    text-align: center;
    padding: 10px;
    background: #1a3a7a;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
}

.btn-prop-detail:hover {
    background: #142d61;
}

/* ANIMASI */
.prop-card-wrap {
    animation: fadeUp 0.4s ease both;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}


    /* --------------------------------------------------------------------------- */

    .section-perumahan {
        background-color: #eef4ee;
        padding: 72px 0 60px;
        position: relative;
        overflow: hidden;
    }

    .section-perumahan::before {
        content: '';
        position: absolute;
        top: 10px;
        left: 16px;
        width: 100px;
        height: 100px;
        background-image: radial-gradient(circle, rgba(59, 130, 246, 0.55) 1.5px, transparent 1.5px);
        background-size: 16px 16px;
        pointer-events: none;
    }

    .section-perumahan-title {
        font-size: clamp(28px, 4vw, 48px);
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -0.5px;
        margin-bottom: 12px;
    }

    .section-perumahan-subtitle {
        font-size: 15px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 0;
    }

    .property-card {
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.07);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        height: 100%;
    }

    .property-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 36px rgba(0, 0, 0, 0.13);
    }

    .property-card-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 16px 16px 0 0;
        display: block;
    }

    .property-card-body {
        padding: 20px 22px 22px;
    }

    .property-card-name {
        font-size: 20px;
        font-weight: 800;
        color: #1a2b4a;
        margin-bottom: 8px;
        letter-spacing: -0.3px;
    }

    .property-card-location {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #6b7a94;
        margin-bottom: 18px;
        font-weight: 500;
    }

    .property-card-location svg {
        flex-shrink: 0;
        width: 16px;
        height: 16px;
    }

    .property-specs {
        display: flex;
        border: 1.5px dashed #c8d0dc;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .property-spec-item {
        flex: 1;
        padding: 10px 8px 12px;
        text-align: center;
        position: relative;
    }

    .property-spec-item:not(:last-child)::after {
        content: '';
        position: absolute;
        right: 0;
        top: 10%;
        height: 80%;
        width: 1.5px;
        background: #c8d0dc;
    }

    .property-spec-label {
        font-size: 11px;
        font-weight: 600;
        color: #8a95a8;
        letter-spacing: 0.2px;
        margin-bottom: 6px;
        display: block;
    }

    .property-spec-value {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        font-size: 14px;
        font-weight: 700;
        color: #1a2b4a;
    }

    .property-spec-value svg {
        width: 22px;
        height: 22px;
        color: #1a2b4a;
        flex-shrink: 0;
    }

    .property-card-actions {
        display: flex;
        gap: 12px;
    }

    .btn-available {
        flex: 1;
        background-color: #1a3a7a;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 10px 0;
        font-size: 14px;
        font-weight: 600;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: background-color 0.2s ease;
        text-align: center;
        text-decoration: none;
        display: inline-block;
    }

    .btn-available:hover {
        background-color: #142d61;
        color: #fff;
    }

    .btn-detail {
        flex: 1;
        background-color: transparent;
        color: #1a2b4a;
        border: 1.5px solid #c8d0dc;
        border-radius: 8px;
        padding: 10px 0;
        font-size: 14px;
        font-weight: 600;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: border-color 0.2s ease, background-color 0.2s ease;
        text-align: center;
        text-decoration: none;
        display: inline-block;
    }

    .btn-detail:hover {
        border-color: #1a3a7a;
        background-color: #f0f4ff;
        color: #1a3a7a;
    }

    .lihat-lainnya {
        display: inline-block;
        font-size: 15px;
        font-weight: 600;
        color: #4a5568;
        text-decoration: none;
        transition: color 0.2s ease;
        border-bottom: 1.5px solid transparent;
        padding-bottom: 2px;
    }

    .lihat-lainnya:hover {
        color: #1a3a7a;
        border-bottom-color: #1a3a7a;
    }

    .property-empty {
        text-align: center;
        padding: 60px 20px;
        color: #8a95a8;
    }

    .property-empty svg {
        width: 64px;
        height: 64px;
        margin-bottom: 16px;
        opacity: 0.4;
    }

    .property-empty p {
        font-size: 15px;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .section-perumahan { padding: 48px 0 40px; }
        .property-card-img { height: 180px; }
    }

    /* ============================================================
       SECTION 3 - ABOUT
    ============================================================ */
    .section-about {
        position: relative;
        padding: 80px 0 0;
        overflow: visible;
    }

    .section-about-bg {
        position: absolute;
        inset: 0;
        background-image: url('https://images.unsplash.com/photo-1672938801569-7eec210f5a0f?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
        background-size: cover;
        background-position: center top;
        z-index: 0;
    }

    .section-about-bg::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(13, 30, 65, 0.72);
    }

    .section-about-header {
        position: relative;
        z-index: 2;
        text-align: center;
        padding-bottom: 200px;
    }

    .section-about-title {
        font-size: clamp(28px, 4vw, 46px);
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.5px;
        margin-bottom: 16px;
    }

    .section-about-subtitle {
        font-size: 16px;
        font-weight: 400;
        color: rgba(255, 255, 255, 0.85);
        max-width: 640px;
        margin: 0 auto;
        line-height: 1.65;
    }

    .section-about-cards {
        position: relative;
        z-index: 3;
        margin-top: -160px;
        padding-bottom: 80px;
    }

    .about-card {
        border-radius: 16px;
        padding: 44px 32px 40px;
        text-align: center;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        background-color: #ffffff;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.10);
        transition: background-color 0.35s ease, box-shadow 0.35s ease, transform 0.35s ease;
    }

    .about-card:hover {
        background-color: #1a3a7a;
        box-shadow: 0 12px 40px rgba(26, 58, 122, 0.40);
        transform: translateY(-6px);
    }

    .about-card-title {
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 14px;
        letter-spacing: -0.2px;
        color: #1a3a7a;
        transition: color 0.35s ease;
    }

    .about-card:hover .about-card-title {
        color: #ffffff;
    }

    .about-card-desc {
        font-size: 14px;
        font-weight: 400;
        line-height: 1.7;
        margin: 0;
        color: #6b7a94;
        transition: color 0.35s ease;
    }

    .about-card:hover .about-card-desc {
        color: rgba(255, 255, 255, 0.82);
    }

    .about-card-icon {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 28px;
        flex-shrink: 0;
        background-color: #eef2ff;
        transition: background-color 0.35s ease;
    }

    .about-card:hover .about-card-icon {
        background-color: rgba(255, 255, 255, 0.18);
    }

    .about-card-icon svg {
        width: 52px;
        height: 52px;
    }

    @media (max-width: 768px) {
        .section-about { padding: 60px 0 0; }
        .section-about-header { padding-bottom: 160px; }
        .section-about-cards { margin-top: -120px; padding-bottom: 40px; }
        .about-card { margin-bottom: 16px; }
    }

    /* ============================================================
       SECTION 4 - FITUR RUMAH SLIDER
    ============================================================ */
    .section-fitur {
        background-color: #eef4ee;
        padding: 80px 0 90px;
        overflow: hidden;
    }

    .section-fitur-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        padding: 0 60px;
        margin-bottom: 48px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .section-fitur-title {
        font-size: clamp(24px, 3vw, 36px);
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -0.5px;
        margin: 0;
    }

    .section-fitur-sub {
        font-size: 15px;
        color: #8a95a8;
        font-weight: 500;
        margin-top: 6px;
    }

    .fitur-nav-arrows {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-shrink: 0;
    }

    .fitur-arrow {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        flex-shrink: 0;
    }

    .fitur-arrow:hover {
        background: #1a3a7a;
        border-color: #1a3a7a;
        box-shadow: 0 6px 20px rgba(26,58,122,0.22);
    }

    .fitur-arrow svg {
        width: 18px;
        height: 18px;
        color: #1a2b4a;
        transition: color 0.22s ease;
    }

    .fitur-arrow:hover svg { color: #ffffff; }

    /* ── Slider viewport ── */
    .fitur-slider-outer {
        position: relative;
        overflow: hidden;
        padding: 20px 60px 28px;
    }

    .fitur-slider-outer::before,
    .fitur-slider-outer::after {
        content: '';
        position: absolute;
        top: 0; bottom: 0;
        width: 100px;
        z-index: 2;
        pointer-events: none;
    }
    .fitur-slider-outer::before {
        left: 0;
        background: linear-gradient(to right, #eef4ee 10%, transparent 100%);
    }
    .fitur-slider-outer::after {
        right: 0;
        background: linear-gradient(to left, #eef4ee 10%, transparent 100%);
    }

    .fitur-slider-track {
        display: flex;
        gap: 24px;
        will-change: transform;
        user-select: none;
        cursor: grab;
        transition: transform 0.72s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .fitur-slider-track.is-dragging {
        transition: none !important;
        cursor: grabbing;
    }

    /* ── Setiap slide: default non-aktif ── */
    .fitur-slide {
        flex-shrink: 0;
        width: 300px;
        height: 400px;
        border-radius: 22px;
        overflow: hidden;
        position: relative;
        background: #1a2b4a;
        transform: scale(0.88) translateY(16px);
        opacity: 0.5;
        filter: brightness(0.72);
        box-shadow: 0 4px 16px rgba(10,18,45,0.08);
        transition:
            transform  0.72s cubic-bezier(0.16, 1, 0.3, 1),
            opacity    0.72s cubic-bezier(0.16, 1, 0.3, 1),
            filter     0.72s ease,
            box-shadow 0.72s ease;
    }

    /* Tetangga langsung aktif */
    .fitur-slide.is-near {
        transform: scale(0.94) translateY(8px);
        opacity: 0.78;
        filter: brightness(0.88);
        box-shadow: 0 10px 32px rgba(10,18,45,0.13);
    }

    /* Slide tengah / aktif */
    .fitur-slide.is-active {
        transform: scale(1) translateY(0);
        opacity: 1;
        filter: brightness(1);
        box-shadow: 0 20px 56px rgba(10,18,45,0.24);
        cursor: pointer;
    }

    .fitur-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.72s cubic-bezier(0.16, 1, 0.3, 1);
        pointer-events: none;
    }

    .fitur-slide.is-active:hover img {
        transform: scale(1.05);
    }

    /* Overlay selalu ada, sedikit gelap di bawah */
    .fitur-slide-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(10, 18, 45, 0.78) 0%,
            rgba(10, 18, 45, 0.15) 50%,
            transparent 75%
        );
        pointer-events: none;
    }

    /* Info nama selalu terlihat di bawah */
    .fitur-slide-info {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 20px 22px 24px;
        pointer-events: none;
    }

    .fitur-slide-name {
        font-size: 18px;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.2px;
        margin: 0 0 3px;
    }

    .fitur-slide-type {
        font-size: 12px;
        font-weight: 500;
        color: rgba(255,255,255,0.65);
        margin: 0;
    }

    /* Dot indicators */
    .fitur-dots {
        display: flex;
        justify-content: center;
        gap: 6px;
        margin-top: 32px;
    }

    .fitur-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #c8d0dc;
        cursor: pointer;
        transition: width 0.4s cubic-bezier(0.16, 1, 0.3, 1), background 0.4s ease, border-radius 0.4s ease, opacity 0.3s ease;
        border: none;
        padding: 0;
        opacity: 0.6;
    }

    .fitur-dot.active {
        width: 28px;
        border-radius: 3px;
        background: #1a3a7a;
        opacity: 1;
    }

    .btn-lihat-semua {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: #1a3a7a;
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        font-family: 'Plus Jakarta Sans', sans-serif;
        padding: 12px 28px;
        border-radius: 10px;
        text-decoration: none;
        transition: background 0.2s ease, transform 0.15s ease;
    }

    .btn-lihat-semua:hover {
        background-color: #142d61;
        color: #fff;
        transform: translateY(-1px);
    }

    @media (max-width: 992px) {
        .section-fitur-header { padding: 0 24px; }
        .fitur-slider-outer { padding: 0 24px; }
        .fitur-slide { width: 260px; height: 340px; }
    }

    @media (max-width: 768px) {
        .section-fitur-header { padding: 0 20px; }
        .fitur-slider-outer { padding: 0 20px; }
        .fitur-slide { width: 220px; height: 300px; }
        .fitur-slide-name { font-size: 15px; }
    }

    /* ============================================================
       SECTION 5 - KONSULTASI & KONTAK
    ============================================================ */
    .section-konsultasi {
        position: relative;
        overflow: hidden;
        min-height: 520px;
        display: flex;
        align-items: stretch;
    }

    .konsultasi-bg {
        position: absolute;
        inset: 0;
        background-image: url('https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=1600&q=80');
        background-size: cover;
        background-position: center;
        z-index: 0;
    }

    .konsultasi-bg-overlay {
        position: absolute;
        inset: 0;
        background: rgba(13, 25, 55, 0.70);
        z-index: 1;
    }

    .konsultasi-container {
        position: relative;
        z-index: 2;
        width: 100%;
        padding: 72px 60px;
        display: flex;
        align-items: center;
        gap: 64px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .konsultasi-info {
        flex: 1;
        color: #ffffff;
        min-width: 0;
    }

    .konsultasi-title {
        font-size: clamp(26px, 3.5vw, 38px);
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 10px;
        color: #ffffff;
        letter-spacing: -0.5px;
    }

    .konsultasi-subtitle {
        font-size: 18px;
        font-weight: 600;
        color: rgba(255,255,255,0.85);
        margin-bottom: 40px;
    }

    .contact-details {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .contact-icon {
        width: 36px;
        height: 36px;
        background: rgba(255,255,255,0.15);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .contact-icon svg {
        width: 17px;
        height: 17px;
        color: #ffffff;
    }

    .contact-text p {
        font-size: 14px;
        color: rgba(255,255,255,0.85);
        margin: 0;
        line-height: 1.5;
        font-weight: 500;
    }

    .konsultasi-form-wrapper {
        width: 400px;
        flex-shrink: 0;
        background: #ffffff;
        border-radius: 20px;
        padding: 44px 38px 48px;
        box-shadow: 0 24px 64px rgba(0,0,0,0.22);
    }

    .form-title {
        font-size: 22px;
        font-weight: 800;
        color: #1a2b4a;
        margin-bottom: 24px;
        letter-spacing: -0.3px;
        text-align: center;
    }

    .konsultasi-form {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .konsultasi-input {
        width: 100%;
        height: 48px;
        padding: 0 16px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: #1a2b4a;
        background: #f8fafc;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .konsultasi-input::placeholder { color: #b0b8c8; }
    .konsultasi-input:focus {
        border-color: #1a3a7a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(26,58,122,0.09);
    }

    .konsultasi-textarea {
        width: 100%;
        padding: 14px 16px;
        height: 110px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: #1a2b4a;
        background: #f8fafc;
        outline: none;
        resize: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .konsultasi-textarea::placeholder { color: #b0b8c8; }
    .konsultasi-textarea:focus {
        border-color: #1a3a7a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(26,58,122,0.09);
    }

    .btn-submit {
        width: 100%;
        height: 48px;
        background: #1a3a7a;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        letter-spacing: 0.3px;
        transition: background 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        margin-top: 4px;
    }

    .btn-submit:hover {
        background: #142d61;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(26,58,122,0.30);
    }

    .btn-submit:active { transform: translateY(0); }

    @media (max-width: 768px) {
        .konsultasi-container {
            flex-direction: column;
            padding: 48px 24px;
            gap: 36px;
        }
        .konsultasi-form-wrapper {
            width: 100%;
            padding: 32px 22px;
        }
    }

    @media (max-width: 576px) {
        .konsultasi-container { padding: 36px 16px; }
        .konsultasi-form-wrapper { padding: 28px 18px; }
    }
        
        .contact-item {
            gap: 12px;
        }
        
        .btn-submit {
            padding: 12px 24px;
            font-size: 14px;
        }
    }

    /* ═══════════════════════════════════════════════════════════
       RESPONSIVE KOMPREHENSIF - SEMUA SECTION
       Breakpoints: 992px (tablet landscape) | 768px (tablet) | 576px (mobile)
    ═══════════════════════════════════════════════════════════ */

    /* ── HERO ── */
    @media (max-width: 992px) {
        .hero { min-height: 500px; max-height: 640px; }
        .hero-content { padding: 0 40px; }
        .hero-stats-wrapper { width: 90%; }
    }

    @media (max-width: 768px) {
        .hero {
            height: calc(100svh - 72px);
            min-height: 480px;
            max-height: 620px;
        }

        /* Gradient cover full di mobile agar teks terbaca */
        .hero-overlay {
            background: linear-gradient(
                to right,
                rgba(10,18,35,0.88) 0%,
                rgba(10,18,35,0.75) 60%,
                rgba(10,18,35,0.55) 100%
            );
        }

        .hero-content {
            padding: 0 24px;
            max-width: 100%;
            margin-bottom: 80px;
        }

        .hero-title { font-size: clamp(28px, 7vw, 42px); }
        .hero-subtitle { font-size: 14px; }

        /* Stats bar tablet */
        .hero-stats-wrapper { width: 100%; }
        .hero-stats-bar { border-radius: 16px 16px 0 0; }
    }

    @media (max-width: 480px) {
        .hero-content { padding: 0 16px; }
        .hero-title { font-size: 26px; }
        .hero-subtitle { font-size: 13px; }
        .hero-dots::before, .hero-dots::after { opacity: 0.4; }
    }

    /* ── SECTION 2 - PERUMAHAN ── */
    @media (max-width: 768px) {
        .section-perumahan { padding: 48px 0 40px; }
        .section-perumahan-title { font-size: 26px; }
        .property-card-img { height: 200px; }
        .property-card-name { font-size: 17px; }
    }

    @media (max-width: 480px) {
        .section-perumahan { padding: 40px 0 32px; }
        .property-card-img { height: 180px; }
    }

    /* ── SECTION 3 - ABOUT ── */
    @media (max-width: 992px) {
        .section-about-header { padding-bottom: 180px; }
        .section-about-cards { margin-top: -140px; }
    }

    @media (max-width: 768px) {
        .section-about { padding: 52px 0 0; }
        .section-about-header { padding-bottom: 140px; }
        .section-about-cards { margin-top: -100px; padding-bottom: 36px; }
        .section-about-title { font-size: 24px; }
        .section-about-subtitle { font-size: 14px; }
        .about-card { padding: 32px 24px 28px; margin-bottom: 12px; }
        .about-card-icon { width: 72px; height: 72px; }
        .about-card-title { font-size: 17px; }
        .about-card-desc { font-size: 13px; }
    }

    @media (max-width: 480px) {
        .section-about-header { padding-bottom: 120px; }
        .section-about-cards { margin-top: -80px; }
        .about-card { padding: 24px 18px 22px; }
    }

    /* ── SECTION 4 - FITUR SLIDER ── */
    @media (max-width: 992px) {
        .section-fitur { padding: 60px 0 70px; }
        .section-fitur-header { padding: 0 24px; margin-bottom: 32px; }
        .fitur-slider-outer { padding: 16px 24px 24px; }
        .fitur-slide { width: 240px; height: 320px; }
        .fitur-arrow { width: 38px; height: 38px; }
    }

    @media (max-width: 768px) {
        .section-fitur { padding: 48px 0 56px; }
        .section-fitur-header { padding: 0 16px; flex-direction: column; align-items: flex-start; gap: 12px; margin-bottom: 24px; }
        .section-fitur-title { font-size: 22px; }
        .section-fitur-sub { font-size: 13px; }
        .fitur-slider-outer { padding: 12px 16px 20px; }
        .fitur-slider-outer::before, .fitur-slider-outer::after { width: 40px; }
        .fitur-slide { width: 200px; height: 280px; }
        .fitur-arrow { width: 34px; height: 34px; }
        .fitur-arrow svg { width: 14px; height: 14px; }
        .fitur-slide-name { font-size: 14px; }
        .fitur-slide-type { font-size: 11px; }
        .fitur-slide-info { padding: 14px 14px 18px; }
        .btn-lihat-semua { font-size: 13px; padding: 10px 20px; }
    }

    @media (max-width: 480px) {
        .fitur-slide { width: 170px; height: 250px; }
        .fitur-arrow { width: 30px; height: 30px; }
        .fitur-arrow svg { width: 12px; height: 12px; }
        .fitur-slider-outer::before, .fitur-slider-outer::after { width: 24px; }
    }

    /* ── SECTION 5 - KONSULTASI ── */
    @media (max-width: 992px) {
        .konsultasi-container { padding: 56px 36px; gap: 40px; }
        .konsultasi-form-wrapper { width: 360px; }
    }

    @media (max-width: 768px) {
        .section-konsultasi { min-height: auto; }
        .konsultasi-container {
            flex-direction: column;
            padding: 48px 20px 52px;
            gap: 32px;
            align-items: stretch;
        }
        .konsultasi-title { font-size: 24px; }
        .konsultasi-subtitle { font-size: 16px; margin-bottom: 28px; }
        .konsultasi-form-wrapper {
            width: 100%;
            padding: 32px 24px 36px;
            border-radius: 16px;
        }
        .form-title { font-size: 20px; margin-bottom: 20px; }
        .contact-item { gap: 12px; }
    }

    @media (max-width: 480px) {
        .konsultasi-container { padding: 36px 16px 44px; }
        .konsultasi-form-wrapper { padding: 24px 16px 28px; }
        .konsultasi-title { font-size: 22px; }
        .konsultasi-subtitle { font-size: 15px; }
        .konsultasi-input, .btn-submit { height: 46px; }
        .konsultasi-textarea { height: 100px; }
    }

    /* ── FOOTER ── */
    @media (max-width: 768px) {
        .footer-main { padding: 48px 0 32px; }
        .footer-brand-desc { max-width: 100%; }
        .footer-bottom-inner { flex-direction: column; align-items: center; text-align: center; gap: 8px; }
        .footer-bottom-links { justify-content: center; flex-wrap: wrap; gap: 12px; }
    }

    @media (max-width: 480px) {
        .footer-main { padding: 36px 0 24px; }
        .footer-bottom-links { gap: 10px; }
        .footer-brand-name { font-size: 17px; }
    }

    /* ── GLOBAL UTILS ── */
    @media (max-width: 768px) {
        /* Hapus padding horizontal berlebih di container */
        .container { padding-left: 20px; padding-right: 20px; }
        /* Row gap lebih kecil */
        .row.g-4 { --bs-gutter-y: 16px; --bs-gutter-x: 16px; }
        .row.g-5 { --bs-gutter-y: 24px; --bs-gutter-x: 20px; }
    }

    /* ═══════════════════════════════════════════════════════════
       MOBILE ENHANCEMENTS — ≤ 480px
       Khusus tampilan HP: UX lebih nyaman, tap target lebih besar,
       layout vertikal, tipografi optimal untuk layar kecil.
    ═══════════════════════════════════════════════════════════ */

    @media (max-width: 480px) {

        /* ── HERO ── */
        .hero {
            height: 100svh;
            min-height: 560px;
            max-height: none;
        }

        /* Gradient full agar teks terbaca di semua foto */
        .hero-overlay {
            background: linear-gradient(
                160deg,
                rgba(10, 18, 35, 0.92) 0%,
                rgba(10, 18, 35, 0.80) 50%,
                rgba(10, 18, 35, 0.50) 100%
            );
        }

        .hero-content {
            padding: 0 20px;
            max-width: 100%;
            margin-bottom: 120px; /* beri ruang untuk stats bar */
        }

        .hero-title {
            font-size: 30px;
            line-height: 1.18;
            letter-spacing: -0.5px;
            margin-bottom: 14px;
        }

        .hero-subtitle {
            font-size: 13.5px;
            line-height: 1.6;
            max-width: 90%;
        }

        /* ── STATS BAR MOBILE — 2 kolom x 2 baris ── */
        .hero-stats-wrapper {
            width: 100%;
            left: 0;
            transform: none;
            padding: 0;
        }

        .hero-stats-bar {
            border-radius: 16px 16px 0 0;
            flex-wrap: wrap;
        }

        .hstat-item {
            flex: 1 1 50%;
            min-width: 50%;
            padding: 14px 16px;
            gap: 10px;
        }

        .hstat-item:nth-child(2n)::after { display: none; }

        .hstat-item:nth-child(3),
        .hstat-item:nth-child(4) {
            border-top: 1px solid rgba(255,255,255,0.12);
        }

        .hstat-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
        }

        .hstat-icon svg { width: 17px; height: 17px; }
        .hstat-number { font-size: 17px; }
        .hstat-label { font-size: 10.5px; }

        /* ── SECTION 2 - PERUMAHAN PILIHAN ── */
        .section-perumahan {
            padding: 44px 0 36px;
        }

        .section-perumahan-title {
            font-size: 22px;
            letter-spacing: -0.3px;
        }

        .section-perumahan-subtitle {
            font-size: 13px;
            line-height: 1.55;
        }

        /* Card: tampilkan gambar lebih proporsional */
        .prop-card {
            border-radius: 16px;
        }

        .prop-card-img-wrap {
            height: 190px;
        }

        .prop-card-body {
            padding: 16px 18px 18px;
        }

        .prop-card-name {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .prop-card-location {
            font-size: 12.5px;
            margin-bottom: 10px;
        }

        .prop-card-price {
            font-size: 14px;
            margin-bottom: 14px;
        }

        /* Tombol detail — lebih tinggi untuk tap */
        .btn-prop-detail {
            padding: 13px;
            font-size: 14px;
            border-radius: 10px;
        }

        /* property-card (section berbeda tapi sama) */
        .property-card {
            border-radius: 16px;
        }

        .property-card-img {
            height: 185px;
        }

        .property-card-name {
            font-size: 17px;
        }

        .property-card-location {
            font-size: 12.5px;
        }

        /* Spec bar lebih compact */
        .property-spec-item {
            padding: 9px 6px 10px;
        }

        .property-spec-label {
            font-size: 10px;
        }

        .property-spec-value {
            font-size: 13px;
        }

        .property-spec-value svg {
            width: 18px;
            height: 18px;
        }

        /* Tombol aksi: tap target besar */
        .btn-available,
        .btn-detail {
            padding: 12px 0;
            font-size: 13.5px;
            border-radius: 10px;
        }

        /* "Lihat Lainnya" */
        .lihat-lainnya {
            font-size: 14px;
            padding: 10px 24px;
            border: 1.5px solid #1a3a7a;
            border-radius: 10px;
            color: #1a3a7a;
        }

        /* ── SECTION 3 - ABOUT ── */
        .section-about {
            padding: 48px 0 0;
        }

        .section-about-header {
            padding-bottom: 110px;
            padding-left: 20px;
            padding-right: 20px;
        }

        .section-about-title {
            font-size: 22px;
            line-height: 1.25;
        }

        .section-about-subtitle {
            font-size: 13.5px;
            line-height: 1.6;
        }

        .section-about-cards {
            margin-top: -75px;
            padding-bottom: 32px;
        }

        .about-card {
            padding: 28px 22px 26px;
            border-radius: 16px;
            margin-bottom: 12px;
        }

        .about-card-icon {
            width: 68px;
            height: 68px;
            margin-bottom: 20px;
        }

        .about-card-icon svg {
            width: 40px;
            height: 40px;
        }

        .about-card-title {
            font-size: 16.5px;
            margin-bottom: 10px;
        }

        .about-card-desc {
            font-size: 13px;
            line-height: 1.65;
        }

        /* ── SECTION 4 - FITUR SLIDER ── */
        .section-fitur {
            padding: 44px 0 52px;
        }

        .section-fitur-header {
            padding: 0 20px;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .section-fitur-title {
            font-size: 20px;
        }

        .section-fitur-sub {
            font-size: 12.5px;
        }

        /* Arrow + tombol sejajar di bawah judul */
        .fitur-nav-arrows {
            align-self: flex-end;
        }

        .fitur-arrow {
            width: 38px;
            height: 38px;
        }

        .fitur-arrow svg {
            width: 15px;
            height: 15px;
        }

        /* Slide lebih besar relatif layar HP */
        .fitur-slider-outer {
            padding: 10px 0 18px;
        }

        .fitur-slider-outer::before,
        .fitur-slider-outer::after {
            width: 20px;
        }

        .fitur-slide {
            width: 220px;
            height: 295px;
            border-radius: 18px;
        }

        .fitur-slide-name {
            font-size: 15px;
        }

        .fitur-slide-type {
            font-size: 11.5px;
        }

        .fitur-slide-info {
            padding: 14px 16px 18px;
        }

        /* Dots lebih besar — mudah tap */
        .fitur-dot {
            width: 8px;
            height: 8px;
        }

        .fitur-dot.active {
            width: 32px;
        }

        .fitur-dots {
            gap: 7px;
            margin-top: 24px;
        }

        /* "Lihat Semua" */
        .btn-lihat-semua {
            font-size: 13px;
            padding: 10px 18px;
            border-radius: 10px;
        }

        /* Baris dots+btn */
        .d-flex.align-items-center.justify-content-between.px-4 {
            padding: 0 20px !important;
            margin-top: 20px !important;
        }

        /* ── SECTION 5 - KONSULTASI ── */
        .section-konsultasi {
            min-height: auto;
        }

        .konsultasi-container {
            flex-direction: column;
            padding: 44px 20px 48px;
            gap: 28px;
            align-items: stretch;
        }

        .konsultasi-title {
            font-size: 22px;
            line-height: 1.25;
            margin-bottom: 8px;
        }

        .konsultasi-subtitle {
            font-size: 14.5px;
            margin-bottom: 24px;
        }

        /* Kontak item */
        .contact-item {
            gap: 12px;
            align-items: flex-start;
        }

        .contact-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .contact-icon svg {
            width: 16px;
            height: 16px;
        }

        .contact-text p {
            font-size: 13.5px;
            line-height: 1.55;
        }

        /* Form putih */
        .konsultasi-form-wrapper {
            width: 100%;
            padding: 28px 20px 32px;
            border-radius: 18px;
        }

        .form-title {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .konsultasi-form {
            gap: 12px;
        }

        /* Input & textarea — tap-friendly */
        .konsultasi-input {
            height: 52px;
            font-size: 14px;
            padding: 0 14px;
            border-radius: 10px;
        }

        .konsultasi-textarea {
            height: 108px;
            font-size: 14px;
            padding: 14px;
            border-radius: 10px;
        }

        /* Tombol kirim */
        .btn-submit {
            height: 52px;
            font-size: 15px;
            border-radius: 10px;
            margin-top: 4px;
        }

        /* ── FOOTER ── */
        .footer-main {
            padding: 40px 0 28px;
        }

        .footer-brand {
            margin-bottom: 14px;
        }

        .footer-brand-name {
            font-size: 17px;
        }

        .footer-brand-desc {
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        /* Sosmed icons lebih besar */
        .footer-social-btn {
            width: 40px;
            height: 40px;
        }

        .footer-col-title {
            font-size: 13px;
            margin-top: 4px;
            margin-bottom: 12px;
        }

        .footer-nav li a {
            font-size: 13px;
            line-height: 2.0;
        }

        .footer-contact-list {
            gap: 14px;
        }

        .footer-contact-icon {
            width: 28px;
            height: 28px;
            border-radius: 7px;
        }

        .footer-contact-text {
            font-size: 12.5px;
        }

        .footer-divider {
            margin: 0 20px;
        }

        .footer-bottom {
            padding: 16px 0;
        }

        .footer-bottom-inner {
            flex-direction: column;
            align-items: center;
            gap: 8px;
            text-align: center;
        }

        .footer-copy {
            font-size: 12px;
        }

        .footer-bottom-links {
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px 16px;
        }

        .footer-bottom-links a {
            font-size: 12px;
        }

        /* ── GLOBAL: Tap target minimum 44px ── */
        a, button {
            -webkit-tap-highlight-color: rgba(26,58,122,0.12);
        }

        /* Hilangkan hover transform di mobile (tidak ada hover di HP) */
        .prop-card:hover,
        .property-card:hover,
        .about-card:hover {
            transform: none;
        }

        /* Smooth scroll native */
        html {
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }
    }
</style>
@endpush


{{-- ============================================================
     SECTION 1 - HERO
============================================================ --}}
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-dots"></div>

    <div class="container-fluid px-0 position-relative" style="z-index:3;">
        <div class="row g-0">
            <div class="col-12 col-md-6 col-lg-5">
                <div class="hero-content">
                    <h1 class="hero-title">Temukan Rumah<br>Impianmu</h1>
                    <p class="hero-subtitle">
                        Temukan pilihan perumahan terbaik dengan informasi lengkap,
                        harga transparan, dan sistem booking jadwal kunjungan
                        yang terorganisir.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-stats-wrapper">
        <div class="hero-stats-bar">

            {{-- Stat 1: Perumahan tersedia --}}
            <div class="hstat-item">
                <div class="hstat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                        <path d="M9 21V12h6v9"/>
                    </svg>
                </div>
                <div class="hstat-text">
                    <div class="hstat-number" data-target="{{ $projects->count() }}">{{ $projects->count() }}<span>+</span></div>
                    <div class="hstat-label">Perumahan Tersedia</div>
                </div>
            </div>

            {{-- Stat 2: Kota terjangkau --}}
            <div class="hstat-item">
                <div class="hstat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                        <circle cx="12" cy="9" r="2.5"/>
                    </svg>
                </div>
                <div class="hstat-text">
                    <div class="hstat-number">15<span>+ Kota</span></div>
                    <div class="hstat-label">Lokasi Strategis</div>
                </div>
            </div>

            {{-- Stat 3: Keluarga --}}
            <div class="hstat-item">
                <div class="hstat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                        <path d="M16 3.13a4 4 0 010 7.75"/>
                    </svg>
                </div>
                <div class="hstat-text">
                    <div class="hstat-number">2.4K<span>+</span></div>
                    <div class="hstat-label">Keluarga Bahagia</div>
                </div>
            </div>

            {{-- Stat 4: Rating kepuasan --}}
            <div class="hstat-item">
                <div class="hstat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"
                                 fill="rgba(250,204,21,0.25)" stroke="#facc15"/>
                    </svg>
                </div>
                <div class="hstat-text">
                    <div class="hstat-number">4.9<span>/5</span></div>
                    <div class="hstat-label">Rating Kepuasan</div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ============================================================
     SECTION 2 - PERUMAHAN PILIHAN
============================================================ --}}
<section class="section-perumahan">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-perumahan-title">Perumahan Pilihan Untuk Anda</h2>
            <p class="section-perumahan-subtitle">
                Temukan hunian terbaik dengan lokasi strategis dan harga terjangkau.
            </p>
        </div>

        @if($projects->count() > 0)
            <div class="row g-4">

                @foreach($projects->take(3) as $index => $project)
                <div class="col-12 col-md-6 col-lg-4 prop-card-wrap"
                     style="animation-delay: {{ $index * 0.06 }}s">

                    <div class="prop-card">

                        {{-- Gambar --}}
                        <div class="prop-card-img-wrap">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}"
                                     class="prop-card-img">
                            @else
                                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&q=80"
                                     class="prop-card-img">
                            @endif

                            {{-- Status --}}
                            <span class="prop-status-badge
                                @if($project->status == 'available') prop-status-available
                                @elseif($project->status == 'sold') prop-status-sold
                                @else prop-status-preorder
                                @endif">
                                {{ ucfirst($project->status) }}
                            </span>
                        </div>

                        {{-- Body --}}
                        <div class="prop-card-body">
                            <h3 class="prop-card-name">{{ $project->name }}</h3>

                            <div class="prop-card-location">
                                {{ $project->district }}, {{ $project->city }}
                            </div>

                            <div class="prop-card-price">
                                Rp {{ number_format($project->price_start) }} -
                                {{ number_format($project->price_end) }}
                            </div>

                            <div class="prop-card-footer">
                                <a href="{{ route('perumahan.show', $project->id) }}"
                                   class="btn-prop-detail">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                @endforeach

            </div>

            {{-- Tombol --}}
            <div class="text-center mt-5">
                <a href="{{ route('perumahan.index') }}" class="lihat-lainnya">
                    Lihat Lainnya...
                </a>
            </div>

        @else
            <div class="text-center">
                <p>Belum ada perumahan tersedia.</p>
            </div>
        @endif

    </div>
</section>


{{-- ============================================================
     SECTION 3 - ABOUT
============================================================ --}}
<section class="section-about">
    <div class="section-about-bg"></div>

    <div class="section-about-header">
        <div class="container">
            <h2 class="section-about-title">Temukan Rumah Impianmu</h2>
            <p class="section-about-subtitle">
                sekarang Anda dapat menghemat semua hal stres, waktu, dan biaya
                tersembunyi, dengan ratusan rumah untuk anda
            </p>
        </div>
    </div>

    <div class="section-about-cards">
        <div class="container">
            <div class="row g-3 g-lg-4 align-items-stretch">
                <div class="col-12 col-md-4">
                    <div class="about-card h-100">
                        <div class="about-card-icon">
                            <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 30L32 12L54 30" stroke="#1a3a7a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16 26V52H48V26" stroke="#1a3a7a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="25" y="38" width="14" height="14" rx="1.5" stroke="#1a3a7a" stroke-width="2"/>
                                <path d="M25 44H39" stroke="#1a3a7a" stroke-width="1.5"/>
                                <path d="M32 38V52" stroke="#1a3a7a" stroke-width="1.5"/>
                                <rect x="14" y="30" width="8" height="7" rx="1" stroke="#1a3a7a" stroke-width="1.5"/>
                                <rect x="42" y="30" width="8" height="7" rx="1" stroke="#1a3a7a" stroke-width="1.5"/>
                                <path d="M14 56C14 56 20 53 32 53C44 53 50 56 50 56" stroke="#f97316" stroke-width="2.5" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h3 class="about-card-title">Property Baru</h3>
                        <p class="about-card-desc">
                            Rumah impian kini jadi kenyataan, Beli
                            rumah baru dengan fasilitas terbaik
                            dengan lingkungan yang nyaman.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="about-card h-100">
                        <div class="about-card-icon">
                            <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <ellipse cx="36" cy="20" rx="12" ry="5" fill="#1a3a7a" fill-opacity="0.15" stroke="#1a3a7a" stroke-width="1.8"/>
                                <path d="M24 20V25C24 27.8 29.4 30 36 30C42.6 30 48 27.8 48 25V20" stroke="#1a3a7a" stroke-width="1.8" stroke-linecap="round"/>
                                <path d="M24 25V30C24 32.8 29.4 35 36 35C42.6 35 48 32.8 48 30V25" stroke="#1a3a7a" stroke-width="1.8" stroke-linecap="round"/>
                                <path d="M14 42C14 42 18 38 26 38H34C36.2 38 38 39.8 38 42C38 44.2 36.2 46 34 46H26" stroke="#1a3a7a" stroke-width="2" stroke-linecap="round"/>
                                <path d="M38 40L44 36C45.7 35 47.7 35.6 48.6 37.3C49.5 39 48.8 41.1 47 41.9L34 48H26C22 48 18 46 18 46" stroke="#1a3a7a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14 40V50" stroke="#1a3a7a" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h3 class="about-card-title">Terjangkau</h3>
                        <p class="about-card-desc">
                            Dengan Harga yang terjangkau dan fasilitas
                            yang terbaik bagi pembeli
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="about-card h-100">
                        <div class="about-card-icon">
                            <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="10" y="30" width="18" height="24" rx="2" stroke="#1a3a7a" stroke-width="1.8" fill="#1a3a7a" fill-opacity="0.08"/>
                                <rect x="13" y="34" width="4" height="4" rx="0.5" fill="#1a3a7a" opacity="0.5"/>
                                <rect x="20" y="34" width="4" height="4" rx="0.5" fill="#1a3a7a" opacity="0.5"/>
                                <rect x="13" y="41" width="4" height="4" rx="0.5" fill="#1a3a7a" opacity="0.5"/>
                                <rect x="20" y="41" width="4" height="4" rx="0.5" fill="#1a3a7a" opacity="0.5"/>
                                <rect x="32" y="18" width="22" height="36" rx="2" stroke="#1a3a7a" stroke-width="1.8" fill="#1a3a7a" fill-opacity="0.08"/>
                                <rect x="35" y="22" width="4" height="4" rx="0.5" fill="#1a3a7a" opacity="0.5"/>
                                <rect x="42" y="22" width="4" height="4" rx="0.5" fill="#1a3a7a" opacity="0.5"/>
                                <rect x="35" y="30" width="4" height="4" rx="0.5" fill="#1a3a7a" opacity="0.5"/>
                                <rect x="42" y="30" width="4" height="4" rx="0.5" fill="#1a3a7a" opacity="0.5"/>
                                <rect x="35" y="38" width="4" height="4" rx="0.5" fill="#1a3a7a" opacity="0.5"/>
                                <rect x="42" y="38" width="4" height="4" rx="0.5" fill="#1a3a7a" opacity="0.5"/>
                                <rect x="39" y="46" width="8" height="8" rx="1" fill="#1a3a7a" opacity="0.3"/>
                                <circle cx="27" cy="26" r="6" fill="#22c55e" opacity="0.55"/>
                                <rect x="26" y="30" width="2" height="5" fill="#15803d" opacity="0.55"/>
                            </svg>
                        </div>
                        <h3 class="about-card-title">Beli Rumah</h3>
                        <p class="about-card-desc">
                            Beli Rumah sempurna dengan harga
                            terbaik kualitas terjamin dari sumber
                            terpercaya.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ============================================================
     SECTION 4 - FITUR RUMAH SLIDER
============================================================ --}}
<section class="section-fitur">

    {{-- Header: judul + tombol panah ── --}}
    <div class="section-fitur-header">
        <div>
            <h2 class="section-fitur-title">Fitur Rumah</h2>
            <p class="section-fitur-sub">Intip setiap sudut hunian terbaik kami</p>
        </div>
        <div class="fitur-nav-arrows">
            <button class="fitur-arrow" id="fiturPrev" aria-label="Previous">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </button>
            <button class="fitur-arrow" id="fiturNext" aria-label="Next">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Slider track ── --}}
    <div class="fitur-slider-outer">
        <div class="fitur-slider-track" id="fiturTrack">

            <div class="fitur-slide">
                <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=700&q=85" alt="Kamar Tidur">
                <div class="fitur-slide-overlay"></div>
                <div class="fitur-slide-info">
                    <p class="fitur-slide-name">Kamar Tidur</p>
                    <p class="fitur-slide-type">Rumah minimalist Type-A2</p>
                </div>
            </div>

            <div class="fitur-slide">
                <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=700&q=85" alt="Dapur">
                <div class="fitur-slide-overlay"></div>
                <div class="fitur-slide-info">
                    <p class="fitur-slide-name">Dapur</p>
                    <p class="fitur-slide-type">Rumah minimalist Type-A2</p>
                </div>
            </div>

            <div class="fitur-slide">
                <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=700&q=85" alt="Ruang Tamu">
                <div class="fitur-slide-overlay"></div>
                <div class="fitur-slide-info">
                    <p class="fitur-slide-name">Ruang Tamu</p>
                    <p class="fitur-slide-type">Rumah minimalist Type-A2</p>
                </div>
            </div>

            <div class="fitur-slide">
                <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=700&q=85" alt="Kamar Mandi">
                <div class="fitur-slide-overlay"></div>
                <div class="fitur-slide-info">
                    <p class="fitur-slide-name">Kamar Mandi</p>
                    <p class="fitur-slide-type">Rumah minimalist Type-A2</p>
                </div>
            </div>

            <div class="fitur-slide">
                <img src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=700&q=85" alt="Ruang Keluarga">
                <div class="fitur-slide-overlay"></div>
                <div class="fitur-slide-info">
                    <p class="fitur-slide-name">Ruang Keluarga</p>
                    <p class="fitur-slide-type">Rumah minimalist Type-A2</p>
                </div>
            </div>

            <div class="fitur-slide">
                <img src="https://images.unsplash.com/photo-1484101403633-562f891dc89a?w=700&q=85" alt="Teras">
                <div class="fitur-slide-overlay"></div>
                <div class="fitur-slide-info">
                    <p class="fitur-slide-name">Teras</p>
                    <p class="fitur-slide-type">Rumah minimalist Type-A2</p>
                </div>
            </div>

        </div>
    </div>

    {{-- Dot indicators + Lihat Semua ── --}}
    <div class="d-flex align-items-center justify-content-between px-4 px-lg-5 mt-4">
        <div class="fitur-dots" id="fiturDots"></div>
        <a href="/perumahan" class="btn-lihat-semua">
            Lihat Semua..
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
        </a>
    </div>

</section>


{{-- ============================================================
     SECTION 5 - KONSULTASI & KONTAK
============================================================ --}}
<section class="section-konsultasi">

    {{-- Background foto + overlay --}}
    <div class="konsultasi-bg"></div>
    <div class="konsultasi-bg-overlay"></div>

    <div class="konsultasi-container">

        {{-- ── Kiri: Info kontak ── --}}
        <div class="konsultasi-info">
            <h2 class="konsultasi-title">Butuh Konsultasi..?<br>Silahkan kontak kami</h2>
            <p class="konsultasi-subtitle">Kami Siap Membantu</p>

            <div class="contact-details">
                {{-- Alamat --}}
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>
                    </div>
                    <div class="contact-text">
                        <p>Jl. Pakar Pejabat 123 Mading Surabaya Indonesia</p>
                    </div>
                </div>

                {{-- Telepon --}}
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                    </div>
                    <div class="contact-text">
                        <p>022-6545-2041</p>
                    </div>
                </div>

                {{-- Email --}}
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </div>
                    <div class="contact-text">
                        <p>temuhunian@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Kanan: Form putih ── --}}
        <div class="konsultasi-form-wrapper">
            <h3 class="form-title">Kirim Pertanyaan</h3>

            <form id="contactForm" class="konsultasi-form" action="#" method="POST">
                @csrf

                {{-- Email --}}
                <input
                    type="email"
                    name="email"
                    class="konsultasi-input"
                    placeholder="Masukkan email anda disini..."
                    required
                >

                {{-- Pertanyaan --}}
                <textarea
                    name="pertanyaan"
                    class="konsultasi-textarea"
                    placeholder="Masukkan pertanyaan anda..."
                    required
                ></textarea>

                {{-- Tombol --}}
                <button type="submit" class="btn-submit">Kirim</button>
            </form>
        </div>

    </div>

</section>

@push('scripts')
<script>
// ============================================================
// SLIDER SECTION 4 – INFINITE LOOP + CENTER-ACTIVE + DRAG
// ============================================================
(function () {
    const track    = document.getElementById('fiturTrack');
    const btnPrev  = document.getElementById('fiturPrev');
    const btnNext  = document.getElementById('fiturNext');
    const dotsWrap = document.getElementById('fiturDots');

    if (!track || !btnPrev || !btnNext) return;

    /* ── Clone slides untuk infinite loop ──
       Kita duplikasi semua slide di depan dan belakang
       sehingga bisa looping seamless */
    const origSlides  = Array.from(track.querySelectorAll('.fitur-slide'));
    const total       = origSlides.length;

    // Clone: tambah satu set di depan, satu set di belakang
    origSlides.forEach(function (s) {
        const cloneFront = s.cloneNode(true);
        const cloneBack  = s.cloneNode(true);
        cloneFront.setAttribute('aria-hidden', 'true');
        cloneBack.setAttribute('aria-hidden', 'true');
        track.appendChild(cloneFront);
        track.insertBefore(cloneBack, track.firstChild);
    });

    const allSlides = Array.from(track.querySelectorAll('.fitur-slide'));
    const GAP       = 24; // harus sama dengan CSS gap

    /* index real: kita mulai dari offset = total (karena clone di depan) */
    let current   = total; // index di allSlides (mulai di slide asli pertama)
    let isAnimating = false;
    let autoTimer   = null;

    /* ── Buat dots (berdasarkan slide asli saja) ── */
    origSlides.forEach(function (_, i) {
        const dot = document.createElement('button');
        dot.className = 'fitur-dot' + (i === 0 ? ' active' : '');
        dot.setAttribute('aria-label', 'Slide ' + (i + 1));
        dot.addEventListener('click', function () {
            stopAuto();
            goTo(total + i);
            startAuto();
        });
        dotsWrap.appendChild(dot);
    });

    const dots = Array.from(dotsWrap.querySelectorAll('.fitur-dot'));

    /* ── Hitung lebar satu slide ── */
    function slideW() {
        return allSlides[0].offsetWidth + GAP;
    }

    /* ── Hitung translate untuk index tertentu ── */
    function offsetForIndex(idx) {
        const outer      = track.parentElement;
        const outerW     = outer.offsetWidth;
        const slidePx    = slideW();
        // center the active slide
        const centerPad  = (outerW - allSlides[idx].offsetWidth) / 2;
        return idx * slidePx - centerPad;
    }

    /* ── Terapkan translate (dengan/tanpa animasi) ── */
    function setTranslate(px, animate) {
        if (animate) {
            track.style.transition = 'transform 0.72s cubic-bezier(0.16, 1, 0.3, 1)';
        } else {
            track.style.transition = 'none';
        }
        track.style.transform = 'translateX(-' + px + 'px)';
    }

    /* ── Update class is-active / is-near pada semua slide ── */
    function updateClasses() {
        allSlides.forEach(function (s, i) {
            const dist = Math.abs(i - current);
            s.classList.remove('is-active', 'is-near');
            if (dist === 0) s.classList.add('is-active');
            else if (dist === 1) s.classList.add('is-near');
        });
    }

    /* ── Update dots ── */
    function updateDots() {
        const dotIdx = ((current - total) % total + total) % total;
        dots.forEach(function (d, i) {
            d.classList.toggle('active', i === dotIdx);
        });
    }

    /* ── Render ── */
    function render(instant) {
        setTranslate(offsetForIndex(current), !instant);
        updateClasses();
        updateDots();
    }

    /* ── Setelah animasi selesai: lompat diam-diam jika berada di zona clone ── */
    function onTransitionEnd() {
        if (current < total) {
            // berada di clone kiri → lompat ke asli kanan
            current += total;
            setTranslate(offsetForIndex(current), false);
            updateClasses();
            updateDots();
        } else if (current >= total * 2) {
            // berada di clone kanan → lompat ke asli kiri
            current -= total;
            setTranslate(offsetForIndex(current), false);
            updateClasses();
            updateDots();
        }
        isAnimating = false;
    }

    track.addEventListener('transitionend', function (e) {
        if (e.propertyName === 'transform') onTransitionEnd();
    });

    /* ── Navigasi ── */
    function goTo(idx) {
        if (isAnimating) return;
        isAnimating = true;
        current = idx;
        render(false);
        // fallback jika transitionend tidak terpanggil
        setTimeout(function () { isAnimating = false; }, 800);
    }

    function next() { goTo(current + 1); }
    function prev() { goTo(current - 1); }

    btnNext.addEventListener('click', function () { stopAuto(); next(); startAuto(); });
    btnPrev.addEventListener('click', function () { stopAuto(); prev(); startAuto(); });

    /* ── Keyboard ── */
    document.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight') { stopAuto(); next(); startAuto(); }
        if (e.key === 'ArrowLeft')  { stopAuto(); prev(); startAuto(); }
    });

    /* ── Mouse drag ── */
    let mouseStartX  = 0;
    let mouseCurX    = 0;
    let mouseDown    = false;
    let dragged      = false;
    let baseOffset   = 0;
    let lastVelocity = 0;
    let lastMouseX   = 0;
    let lastTime     = 0;

    track.addEventListener('mousedown', function (e) {
        if (e.button !== 0) return;
        track.style.transition = 'none';
        mouseDown    = true;
        dragged      = false;
        mouseStartX  = e.clientX;
        mouseCurX    = e.clientX;
        lastMouseX   = e.clientX;
        lastTime     = Date.now();
        lastVelocity = 0;
        baseOffset   = offsetForIndex(current);
        track.classList.add('is-dragging');
        stopAuto();
        e.preventDefault();
    });

    window.addEventListener('mousemove', function (e) {
        if (!mouseDown) return;
        const now = Date.now();
        const dt  = now - lastTime || 1;
        lastVelocity = (e.clientX - lastMouseX) / dt;
        lastMouseX   = e.clientX;
        lastTime     = now;

        const dx = e.clientX - mouseStartX;
        if (Math.abs(dx) > 4) dragged = true;
        if (dragged) {
            // rubber-band di ujung clone (selalu ada clone jadi tidak ada ujung nyata)
            track.style.transform = 'translateX(-' + (baseOffset - dx) + 'px)';
        }
    });

    window.addEventListener('mouseup', function (e) {
        if (!mouseDown) return;
        mouseDown = false;
        track.classList.remove('is-dragging');

        if (dragged) {
            const dx       = e.clientX - mouseStartX;
            const momentum = lastVelocity * 120; // proyeksi
            const total_dx = dx + momentum;

            if (Math.abs(total_dx) > slideW() * 0.25) {
                total_dx > 0 ? prev() : next();
            } else {
                // snap kembali
                isAnimating = true;
                render(false);
                setTimeout(function () { isAnimating = false; }, 800);
            }
        }
        dragged = false;
        startAuto();
    });

    /* ── Touch / swipe ── */
    let touchStartX = 0, touchStartY = 0, touchBase = 0, touchDragging = false;

    track.addEventListener('touchstart', function (e) {
        touchStartX   = e.touches[0].clientX;
        touchStartY   = e.touches[0].clientY;
        touchBase     = offsetForIndex(current);
        touchDragging = false;
        track.style.transition = 'none';
        stopAuto();
    }, { passive: true });

    track.addEventListener('touchmove', function (e) {
        const dx = e.touches[0].clientX - touchStartX;
        const dy = e.touches[0].clientY - touchStartY;
        if (!touchDragging && Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 6) {
            touchDragging = true;
        }
        if (touchDragging) {
            track.style.transform = 'translateX(-' + (touchBase - dx) + 'px)';
        }
    }, { passive: true });

    track.addEventListener('touchend', function (e) {
        const dx = touchStartX - e.changedTouches[0].clientX;
        if (touchDragging && Math.abs(dx) > 40) {
            dx > 0 ? next() : prev();
        } else {
            isAnimating = true;
            render(false);
            setTimeout(function () { isAnimating = false; }, 800);
        }
        startAuto();
    });

    /* ── Auto-advance ── */
    function startAuto() {
        stopAuto();
        autoTimer = setInterval(function () {
            if (!isAnimating) next();
        }, 4000);
    }

    function stopAuto() {
        clearInterval(autoTimer);
        autoTimer = null;
    }

    track.parentElement.addEventListener('mouseenter', stopAuto);
    track.parentElement.addEventListener('mouseleave', startAuto);

    /* ── Resize ── */
    let resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () { render(true); }, 100);
    });

    /* ── Init ── */
    render(true);
    // Pastikan class terapasang setelah render pertama
    void track.offsetHeight;
    updateClasses();
    startAuto();
})();

// // SECTION 5 - FORM HANDLER
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.querySelector('.toggle-password');
    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            if (passwordInput) {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                const svg = this.querySelector('svg');
                if (type === 'text') {
                    svg.innerHTML = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>`;
                } else {
                    svg.innerHTML = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
                }
            }
        });
    }
    
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('email')?.value;
            const password = document.getElementById('password')?.value;
            const phone = document.getElementById('phone')?.value;
            
            if (!email || !password || !phone) {
                alert('Mohon lengkapi semua field');
                return;
            }
            
            const emailRegex = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Mohon masukkan email yang valid');
                return;
            }
            
            const cleanPhone = phone.replace(/[\s-]/g, '');
            if (!/^[0-9]{10,13}$/.test(cleanPhone)) {
                alert('Mohon masukkan nomor telepon yang valid (10-13 digit)');
                return;
            }
            
            alert('Pesan berhasil dikirim! Kami akan segera menghubungi Anda.');
            this.reset();
        });
    }
});
</script>
@endpush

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