@extends('layouts.app')

@section('content')

@php
    $type = $project->houseTypes->first();
@endphp

@push('styles')
<style>
    /* ============================================================
       DETAIL PERUMAHAN - TemuHunian
    ============================================================ */
    .show-page { background: #f4f7f4; font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; }

    /* Hero foto - no breadcrumb, so less top spacing */
    .show-hero { position:relative; height:420px; overflow:hidden; background:#1a2b4a; }
    .show-hero-img { width:100%; height:100%; object-fit:cover; display:block; }
    .show-hero-overlay { position:absolute; inset:0; background:linear-gradient(to top, rgba(10,18,45,.85) 0%, rgba(10,18,45,.35) 50%, transparent 75%); }
    .show-hero-content { position:absolute; bottom:0; left:0; right:0; padding:32px 0; z-index:2; }
    .show-hero-badge { display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:700; padding:5px 12px; border-radius:999px; margin-bottom:12px; letter-spacing:.3px; }
    .badge-available { background:rgba(22,163,74,.92); color:#fff; }
    .badge-sold { background:rgba(220,38,38,.92); color:#fff; }
    .badge-preorder { background:rgba(234,88,12,.92); color:#fff; }
    .show-hero-title { font-size:clamp(24px,4vw,40px); font-weight:800; color:#fff; letter-spacing:-.5px; margin-bottom:8px; }
    .show-hero-location { display:flex; align-items:center; gap:6px; font-size:15px; color:rgba(255,255,255,.78); font-weight:500; }
    .show-hero-location svg { width:15px; height:15px; }

    /* Cards */
    .show-main { padding:36px 0 64px; }
    .show-card { background:#fff; border-radius:18px; border:1.5px solid #eaeff4; padding:28px 30px; box-shadow:0 4px 20px rgba(10,18,45,.05); margin-bottom:20px; }
    .show-card-title { font-size:15px; font-weight:800; color:#1a2b4a; margin-bottom:18px; padding-bottom:14px; border-bottom:1.5px solid #f1f5f9; display:flex; align-items:center; gap:8px; }
    .show-card-dot { width:7px; height:7px; border-radius:50%; background:#1a3a7a; flex-shrink:0; }

    /* Harga */
    .show-price-label { font-size:12px; font-weight:700; letter-spacing:.6px; text-transform:uppercase; color:#8a95a8; margin-bottom:6px; }
    .show-price-value { font-size:26px; font-weight:800; color:#1a3a7a; letter-spacing:-.5px; }
    .show-price-value small { font-size:14px; font-weight:600; color:#8a95a8; margin:0 4px; }

    /* Info rows */
    .show-info-row { display:flex; align-items:flex-start; gap:12px; padding:12px 0; border-bottom:1px solid #f8fafc; }
    .show-info-row:last-child { border-bottom:none; }
    .show-info-icon { width:34px; height:34px; border-radius:9px; background:#eef2ff; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .show-info-icon svg { width:16px; height:16px; color:#1a3a7a; }
    .show-info-label { font-size:12px; color:#8a95a8; font-weight:600; margin-bottom:2px; }
    .show-info-value { font-size:14px; color:#1a2b4a; font-weight:600; }

    /* Deskripsi */
    .show-desc { font-size:14px; color:#4a5568; line-height:1.8; }

    /* Booking card */
    .show-booking-card { background:#fff; border-radius:18px; border:1.5px solid #eaeff4; padding:28px; box-shadow:0 8px 32px rgba(10,18,45,.10); position:sticky; top:92px; }
    .show-booking-title { font-size:16px; font-weight:800; color:#1a2b4a; margin-bottom:6px; }
    .show-booking-sub { font-size:13px; color:#8a95a8; margin-bottom:24px; line-height:1.6; }
    .btn-booking { display:flex; align-items:center; justify-content:center; gap:8px; width:100%; height:50px; background:#1a3a7a; color:#fff; border:none; border-radius:12px; font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; text-decoration:none; transition:background .2s, transform .15s, box-shadow .2s; }
    .btn-booking:hover { background:#142d61; color:#fff; transform:translateY(-2px); box-shadow:0 8px 24px rgba(26,58,122,.28); }
    .btn-booking svg { width:18px; height:18px; }
    .show-booking-divider { height:1px; background:#f1f5f9; margin:20px 0; }
    .show-contact-row { display:flex; align-items:center; gap:10px; font-size:13px; color:#6b7a94; font-weight:500; margin-bottom:10px; }
    .show-contact-row svg { width:15px; height:15px; color:#1a3a7a; flex-shrink:0; }

    /* Tipe Rumah */
    .show-types-section { padding-bottom:64px; }
    .show-types-title { font-size:22px; font-weight:800; color:#1a2b4a; letter-spacing:-.3px; margin-bottom:24px; display:flex; align-items:center; gap:10px; }
    .show-types-title-dot { width:8px; height:8px; border-radius:50%; background:#1a3a7a; }

    .type-card { background:#fff; border-radius:18px; border:1.5px solid #eaeff4; overflow:hidden; box-shadow:0 4px 20px rgba(10,18,45,.06); transition:transform .25s, box-shadow .25s, border-color .25s; height:100%; display:flex; flex-direction:column; }
    .type-card:hover { transform:translateY(-5px); box-shadow:0 16px 40px rgba(10,18,45,.12); border-color:#c7d2fe; }
    .type-card-header { background:linear-gradient(135deg, #1a2b4a, #1a3a7a); padding:22px 22px 18px; position:relative; overflow:hidden; }
    .type-card-header::before { content:''; position:absolute; top:-20px; right:-20px; width:80px; height:80px; border-radius:50%; border:1px solid rgba(255,255,255,.08); }
    .type-card-name { font-size:18px; font-weight:800; color:#fff; margin:0; position:relative; z-index:1; }
    .type-card-price { font-size:15px; font-weight:700; color:rgba(255,255,255,.80); margin-top:4px; position:relative; z-index:1; }
    .type-card-body { padding:20px 22px 22px; flex:1; display:flex; flex-direction:column; }

    .type-specs { display:flex; border:1.5px dashed #c8d0dc; border-radius:10px; overflow:hidden; margin-bottom:18px; }
    .type-spec-item { flex:1; padding:10px 8px 12px; text-align:center; position:relative; }
    .type-spec-item:not(:last-child)::after { content:''; position:absolute; right:0; top:10%; height:80%; width:1px; background:#c8d0dc; }
    .type-spec-label { font-size:10px; font-weight:700; color:#8a95a8; text-transform:uppercase; letter-spacing:.3px; margin-bottom:5px; display:block; }
    .type-spec-value { display:flex; align-items:center; justify-content:center; gap:4px; font-size:13px; font-weight:800; color:#1a2b4a; }
    .type-spec-value svg { width:16px; height:16px; color:#1a3a7a; }

    .btn-pilih-tipe { display:flex; align-items:center; justify-content:center; gap:6px; width:100%; height:44px; background:transparent; color:#1a3a7a; border:1.5px solid #c7d2fe; border-radius:11px; font-family:'Plus Jakarta Sans',sans-serif; font-size:14px; font-weight:700; text-decoration:none; margin-top:10px; transition:background .2s, color .2s, border-color .2s, transform .15s; }
    .btn-pilih-tipe:hover { background:#1a3a7a; color:#fff; border-color:#1a3a7a; transform:translateY(-1px); }
    .btn-pilih-tipe svg { width:15px; height:15px; }

    .types-empty { text-align:center; padding:48px 20px; color:#b0b8c8; background:#fff; border-radius:18px; border:1.5px dashed #e2e8f0; }
    .types-empty svg { width:40px; height:40px; margin-bottom:12px; opacity:.4; }
    .types-empty p { font-size:14px; font-weight:500; margin:0; }

    /* Button Maps */
    .btn-maps {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 20px;
        background: #1a3a7a;
        color: #ffffff;
        border: none;
        border-radius: 11px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        margin-top: 16px;
        width: 100%;
    }

    .btn-maps:hover {
        background: #142d61;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(26,58,122,0.28);
        color: #ffffff;
    }

    .btn-maps svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .btn-maps svg:first-child {
        color: #ffffff;
    }

    .btn-maps svg:last-child {
        opacity: 0.8;
    }

    /* Animasi */
    .show-animate { animation: showFadeUp .4s ease both; }
    @keyframes showFadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }

    @media (max-width:768px) {
        .show-hero { height:280px; }
        .show-booking-card { position:static; }
        .show-price-value { font-size:20px; }
    }

    /* ── Mobile: 2 card tipe rumah per baris ── */
    @media (max-width: 767px) {
        /* Section tipe rumah: 2 kolom */
        .show-types-section .row > div[class*="col-12"] {
            width: 50% !important;
            flex: 0 0 50% !important;
            max-width: 50% !important;
            padding-left: 6px !important;
            padding-right: 6px !important;
        }

        .show-types-section .row {
            --bs-gutter-x: 12px;
            --bs-gutter-y: 12px;
        }

        /* Kompreskan header card tipe */
        .type-card-header {
            padding: 14px 14px 12px;
        }

        .type-card-name {
            font-size: 14px;
        }

        .type-card-price {
            font-size: 12px;
        }

        /* Body card tipe */
        .type-card-body {
            padding: 12px 12px 14px;
        }

        /* Specs: ubah ke grid 2x2 agar tidak terpotong */
        .type-specs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-radius: 10px;
        }

        .type-spec-item {
            padding: 8px 6px 9px;
            border-bottom: 1px dashed #c8d0dc;
        }

        /* hapus pseudo-element divider vertikal bawaan flex */
        .type-spec-item:not(:last-child)::after {
            display: none;
        }

        /* tambah border kanan hanya kolom kiri */
        .type-spec-item:nth-child(odd) {
            border-right: 1px dashed #c8d0dc;
        }

        /* item terakhir (LB/LT) span 2 kolom, tidak ada border bawah */
        .type-spec-item:last-child {
            grid-column: 1 / -1;
            border-bottom: none;
            border-right: none;
        }

        .type-spec-label {
            font-size: 9px;
            letter-spacing: 0;
        }

        .type-spec-value {
            font-size: 12px;
            gap: 3px;
        }

        /* sembunyikan icon svg agar lebih hemat ruang */
        .type-spec-value svg {
            display: none;
        }

        /* Tombol pilih tipe */
        .btn-pilih-tipe {
            height: 38px;
            font-size: 12px;
            border-radius: 9px;
        }

        .btn-pilih-tipe svg {
            width: 12px;
            height: 12px;
        }

        /* Tombol lihat deskripsi mobile */
        .btn-lihat-desc {
            height: 38px;
            font-size: 12px;
            border-radius: 9px;
            margin-top: 8px;
        }

        .btn-lihat-desc svg {
            width: 13px;
            height: 13px;
        }

        /* Judul section tipe */
        .show-types-title {
            font-size: 17px;
            margin-bottom: 16px;
        }
    }

    /* ── Modal responsive: layar kecil (bottom sheet) ── */
    @media (max-width: 575px) {
        /* Overlay rata bawah */
        .type-modal {
            padding: 0;
            align-items: flex-end;
        }

        /* Bottom sheet shape */
        .type-modal-content {
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 0;
            border-top-left-radius: 22px;
            border-top-right-radius: 22px;
            max-height: 90vh;
            width: 100%;
        }

        /* Slide-up animation khusus mobile */
        .type-modal-content.is-animating {
            animation: modalSlideUp .36s cubic-bezier(.22,1.3,.36,1) both;
        }
        @keyframes modalSlideUp {
            from { opacity: 0; transform: translateY(100%); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Drag pill indicator di atas */
        .type-modal-content::before {
            content: '';
            display: block;
            width: 36px;
            height: 4px;
            border-radius: 2px;
            background: #dde4f0;
            margin: 10px auto 0;
            flex-shrink: 0;
        }

        /* Gambar hero lebih pendek */
        .type-modal-img-wrap { height: 190px; }

        .type-modal-img-title h3 { font-size: 18px; }
        .type-modal-img-price { font-size: 13px; padding: 3px 10px; }

        /* Badge kecil */
        .type-modal-badge { font-size: 10px; padding: 4px 10px; top: 12px; left: 12px; }

        /* Specs strip 4 kolom tetap tapi lebih compact */
        .type-modal-specs { flex-wrap: nowrap; }
        .type-modal-spec { padding: 10px 4px 10px; }
        .type-modal-spec-icon { width: 26px; height: 26px; border-radius: 7px; }
        .type-modal-spec-icon svg { width: 12px; height: 12px; }
        .type-modal-spec-val { font-size: 13px; }
        .type-modal-spec-lbl { font-size: 9px; }

        /* Body */
        .type-modal-body { padding: 14px 16px 16px; }
        .type-modal-section-label { font-size: 10px; }
        .type-modal-desc-text { font-size: 13.5px; line-height: 1.75; }

        /* Footer tombol lebih tinggi agar mudah di-tap */
        .type-modal-footer { padding: 10px 14px 22px; gap: 8px; }
        .type-modal-btn-close-text { height: 48px; font-size: 13px; flex: 1; }
        .type-modal-btn-booking { height: 48px; font-size: 13px; flex: 2; }

        /* Tombol close posisi lebih ke dalam */
        .type-modal-close { top: 16px; right: 16px; width: 32px; height: 32px; }
    }

    /* ── Layar sangat kecil (< 380px) ── */
    @media (max-width: 380px) {
        .type-modal-img-wrap { height: 160px; }
        .type-modal-spec { padding: 8px 2px 9px; }
        .type-modal-spec-icon { width: 24px; height: 24px; }
        .type-modal-spec-val { font-size: 12px; }
        .type-modal-spec-lbl { font-size: 8.5px; }
        .type-modal-img-title h3 { font-size: 16px; }
        .type-modal-footer { padding: 10px 12px 20px; }
    }

    .prop-card-img-wrap {
        position: relative;
        overflow: hidden;
        width: 100%;
        height: 200px;
        flex-shrink: 0;
        background: #eef2ff;
    }

    .type-card-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .35s ease;
    }

    .type-card:hover .type-card-image {
        transform: scale(1.05);
    }

    /* ── Button Lihat Deskripsi ── */
    .btn-lihat-desc {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        height: 44px;
        background: linear-gradient(135deg, #eef2ff 0%, #e8eeff 100%);
        color: #1a3a7a;
        border: 1.5px solid #c7d2fe;
        border-radius: 11px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        margin-top: 10px;
        letter-spacing: .1px;
        transition: all .22s cubic-bezier(.4,0,.2,1);
        position: relative;
        overflow: hidden;
    }
    .btn-lihat-desc::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #1a3a7a, #2a52a8);
        opacity: 0;
        transition: opacity .22s;
    }
    .btn-lihat-desc:hover::before { opacity: 1; }
    .btn-lihat-desc:hover { color: #fff; border-color: #1a3a7a; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(26,58,122,.22); }
    .btn-lihat-desc span, .btn-lihat-desc svg { position: relative; z-index: 1; }
    .btn-lihat-desc svg { width: 15px; height: 15px; flex-shrink: 0; transition: transform .22s; }
    .btn-lihat-desc:hover svg { transform: rotate(15deg); }

    /* ── Modal Overlay ── */
    .type-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        justify-content: center;
        align-items: center;
        padding: 20px;
        backdrop-filter: blur(12px) brightness(.8);
        -webkit-backdrop-filter: blur(12px) brightness(.8);
        background: rgba(10, 18, 45, 0.45);
    }
    .type-modal.is-open {
        animation: modalOverlayIn .22s ease both;
    }
    @keyframes modalOverlayIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }

    /* ── Modal Box ── */
    .type-modal-content {
        background: #fff;
        max-width: 540px;
        width: 100%;
        border-radius: 24px;
        border: 1px solid rgba(255,255,255,.6);
        box-shadow:
            0 2px 4px rgba(10,18,45,.04),
            0 8px 24px rgba(10,18,45,.10),
            0 32px 72px rgba(10,18,45,.22);
        overflow: hidden;
        position: relative;
        max-height: 88vh;
        display: flex;
        flex-direction: column;
    }
    .type-modal-content.is-animating {
        animation: modalBoxIn .35s cubic-bezier(.22,1.6,.36,1) both;
    }
    @keyframes modalBoxIn {
        from { opacity: 0; transform: translateY(30px) scale(.94); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* ── Modal Hero Image ── */
    .type-modal-img-wrap {
        position: relative;
        width: 100%;
        height: 240px;
        flex-shrink: 0;
        background: linear-gradient(135deg, #1a2b4a, #1a3a7a);
        overflow: hidden;
    }
    .type-modal-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 6s ease;
    }
    .type-modal-content.is-animating .type-modal-image {
        transform: scale(1.04);
    }
    .type-modal-img-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(10,18,45,.82) 0%,
            rgba(10,18,45,.25) 50%,
            transparent 75%
        );
    }

    /* Badge tipe di pojok kiri atas */
    .type-modal-badge {
        position: absolute;
        top: 16px;
        left: 16px;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(255,255,255,.15);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,.25);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .3px;
        padding: 5px 12px;
        border-radius: 999px;
    }
    .type-modal-badge svg { width: 11px; height: 11px; }

    .type-modal-img-title {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 18px 22px 20px;
        z-index: 2;
    }
    .type-modal-img-title h3 {
        font-size: 22px;
        font-weight: 800;
        color: #fff;
        margin: 0 0 4px;
        letter-spacing: -.4px;
        line-height: 1.2;
    }
    .type-modal-img-price {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 15px;
        font-weight: 700;
        color: rgba(255,255,255,.9);
        margin: 0;
        background: rgba(255,255,255,.12);
        backdrop-filter: blur(6px);
        padding: 4px 12px;
        border-radius: 999px;
        border: 1px solid rgba(255,255,255,.18);
    }
    .type-modal-img-price svg { width: 13px; height: 13px; opacity: .8; }

    /* ── Modal Specs Strip ── */
    .type-modal-specs {
        display: flex;
        background: #f8faff;
        border-bottom: 1px solid #eef2ff;
        flex-shrink: 0;
    }
    .type-modal-spec {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 14px 8px 13px;
        position: relative;
        gap: 4px;
    }
    .type-modal-spec:not(:last-child)::after {
        content: '';
        position: absolute;
        right: 0;
        top: 20%;
        height: 60%;
        width: 1px;
        background: #dde4f0;
    }
    .type-modal-spec-icon {
        width: 30px;
        height: 30px;
        background: #eef2ff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 2px;
    }
    .type-modal-spec-icon svg { width: 14px; height: 14px; color: #1a3a7a; }
    .type-modal-spec-val {
        font-size: 14px;
        font-weight: 800;
        color: #1a2b4a;
        line-height: 1;
    }
    .type-modal-spec-lbl {
        font-size: 10px;
        font-weight: 600;
        color: #8a95a8;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    /* ── Modal Body ── */
    .type-modal-body {
        padding: 20px 24px 22px;
        overflow-y: auto;
        flex: 1;
    }
    .type-modal-body::-webkit-scrollbar { width: 4px; }
    .type-modal-body::-webkit-scrollbar-track { background: transparent; }
    .type-modal-body::-webkit-scrollbar-thumb { background: #dde4f0; border-radius: 4px; }

    .type-modal-section-label {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .6px;
        text-transform: uppercase;
        color: #a0aabb;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .type-modal-section-label::before {
        content: '';
        width: 3px;
        height: 14px;
        background: linear-gradient(#1a3a7a, #4a70c4);
        border-radius: 2px;
        flex-shrink: 0;
    }
    .type-modal-desc-text {
        font-size: 14px;
        color: #4a5568;
        line-height: 1.85;
        margin: 0;
    }
    .type-modal-no-desc {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 20px 0 8px;
        color: #b0b8c8;
    }
    .type-modal-no-desc svg { width: 32px; height: 32px; opacity: .35; }
    .type-modal-no-desc p { font-size: 13px; font-style: italic; margin: 0; }

    /* ── Modal Footer ── */
    .type-modal-footer {
        padding: 14px 20px 18px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        gap: 10px;
        flex-shrink: 0;
        background: #fafbff;
    }
    .type-modal-btn-close-text {
        flex: 1;
        height: 46px;
        background: #f1f5f9;
        color: #6b7a94;
        border: none;
        border-radius: 12px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: background .18s, color .18s;
    }
    .type-modal-btn-close-text:hover { background: #e2e8f0; color: #1a2b4a; }
    .type-modal-btn-booking {
        flex: 2;
        height: 46px;
        background: linear-gradient(135deg, #1a3a7a, #2a52a8);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: opacity .18s, transform .18s, box-shadow .18s;
        box-shadow: 0 4px 16px rgba(26,58,122,.3);
    }
    .type-modal-btn-booking:hover {
        opacity: .9;
        transform: translateY(-1px);
        box-shadow: 0 8px 24px rgba(26,58,122,.38);
        color: #fff;
    }
    .type-modal-btn-booking svg { width: 15px; height: 15px; }

    /* ── Modal Close Button ── */
    .type-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255,255,255,.18);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,.3);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        box-shadow: 0 2px 8px rgba(10,18,45,.15);
        transition: background .15s, transform .15s, box-shadow .15s;
    }
    .type-modal-close:hover {
        background: rgba(255,255,255,.32);
        transform: scale(1.1) rotate(90deg);
        box-shadow: 0 4px 14px rgba(10,18,45,.2);
    }
    .type-modal-close svg {
        width: 15px;
        height: 15px;
        color: #fff;
        stroke-width: 2.5;
    }

    .type-modal-price{
        font-weight:700;
        color:#1a3a7a;
        margin-bottom:15px;
    }

    @media (max-width: 991px) { .prop-card-img-wrap { height: 180px; } }
    @media (max-width: 767px) { .prop-card-img-wrap { height: 140px; } }
    @media (max-width: 400px) {
        .prop-card-img-wrap { height: 110px; }
        .type-card-name { font-size: 13px; }
        .type-card-price { font-size: 11px; }
        .type-spec-value { font-size: 10px; }
        .btn-pilih-tipe { height: 34px; font-size: 11px; }
        .btn-lihat-desc { height: 34px; font-size: 11px; }
    }
</style>
@endpush

<div class="show-page">

    {{-- Breadcrumb REMOVED as requested, layout starts directly with hero --}}

    {{-- Hero --}}
    <div class="show-hero">
        @if($project->image)
            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->name }}" class="show-hero-img">
        @else
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1400&q=85" alt="{{ $project->name }}" class="show-hero-img">
        @endif
        <div class="show-hero-overlay"></div>
        <div class="show-hero-content">
            <div class="container">
                <span class="show-hero-badge @if($project->status=='available') badge-available @elseif($project->status=='sold') badge-sold @else badge-preorder @endif">
                    {{ ucfirst($project->status) }}
                </span>
                <h1 class="show-hero-title">{{ $project->name }}</h1>
                <div class="show-hero-location">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
                    {{ $project->district }}, {{ $project->city }}, {{ $project->province }}
                </div>
            </div>
        </div>
    </div>

    {{-- Main --}}
    <div class="show-main">
        <div class="container">
            <div class="row g-4">

                {{-- Kolom Kiri --}}
                <div class="col-12 col-lg-8">

                    <div class="show-card show-animate">
                        <div class="show-card-title"><span class="show-card-dot" style="background:#f97316;"></span>Harga</div>
                        <p class="show-price-label">Range Harga</p>
                        <div class="show-price-value">
                            Rp {{ number_format($project->price_start) }}<small>–</small>Rp {{ number_format($project->price_end) }}
                        </div>
                    </div>

                    <div class="show-card show-animate" style="animation-delay:.06s;">
                        <div class="show-card-title"><span class="show-card-dot"></span>Informasi Umum</div>

                        <div class="show-info-row">
                            <div class="show-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg></div>
                            <div><p class="show-info-label">Developer</p><p class="show-info-value">{{ $project->developer }}</p></div>
                        </div>
                        <div class="show-info-row">
                            <div class="show-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg></div>
                            <div><p class="show-info-label">Lokasi</p><p class="show-info-value">{{ $project->district }}, {{ $project->city }}, {{ $project->province }}</p></div>
                        </div>
                        <div class="show-info-row">
                            <div class="show-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg></div>
                            <div><p class="show-info-label">Status</p><p class="show-info-value">{{ ucfirst($project->status) }}</p></div>
                        </div>

                        {{-- <div class="show-info-row">
                            <div class="show-info-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                                    <circle cx="12" cy="9" r="2.5"/>
                                </svg>
                            </div>
                            <div>
                                <p class="show-info-label">Lokasi</p>
                                <p class="show-info-value">{{ $project->district }}, {{ $project->city }}, {{ $project->province }}</p>
                            </div>
                        </div> --}}
                        {{-- <div class="show-info-row">
                            <div class="show-info-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 8v4l3 3"/>
                                </svg>
                            </div>
                            <div>
                                <p class="show-info-label">Status</p>
                                <p class="show-info-value">{{ ucfirst($project->status) }}</p>
                            </div>
                        </div> --}}

                        {{-- Maps --}}
                        <div style="margin-top: 20px;">
                            <div id="map" style="height: 380px; border-radius: 12px; border: 1.5px solid #eaeff4; overflow: hidden;"></div>
                            <p class="cr-upload-sub" style="margin-top: 8px; font-size: 11px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline; margin-right: 4px;">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="12" y1="8" x2="12" y2="12"/>
                                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                                Lokasi perumahan ditandai dengan marker pada peta
                            </p>
                            @if($project->latitude && $project->longitude)
                                <a href="https://www.google.com/maps?q={{ $project->latitude }},{{ $project->longitude }}" 
                                target="_blank" 
                                class="btn-maps">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                    Lihat Lokasi di Google Maps
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 14px; height: 14px;">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                        <polyline points="15 3 21 3 21 9"/>
                                        <line x1="10" y1="14" x2="21" y2="3"/>
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>

                    @if($project->description)
                    <div class="show-card show-animate" style="animation-delay:.12s;">
                        <div class="show-card-title"><span class="show-card-dot" style="background:#22c55e;"></span>Deskripsi</div>
                        <div class="show-desc">{!! nl2br(e($project->description)) !!}</div>
                    </div>
                    @endif

                </div>

                {{-- Kolom Kanan: Booking --}}
                <div class="col-12 col-lg-4 show-animate" style="animation-delay:.08s;">
                    <div class="show-booking-card">
                        <h3 class="show-booking-title">Jadwalkan Kunjungan</h3>
                        <p class="show-booking-sub">Lihat unit secara langsung dan konsultasikan kebutuhan hunian Anda bersama tim kami.</p>
                        @if($project->houseTypes->count() > 0)
                            <a href="{{ route('booking.create', $project->houseTypes->first()->id) }}" class="btn-booking">
                                Booking Sekarang
                            </a>
                        @else
                            <button class="btn-booking" disabled>Tidak tersedia</button>
                        @endif
                        <div class="show-booking-divider"></div>
                        <div class="show-contact-row">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.362 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            022-6545-2041
                        </div>
                        <div class="show-contact-row">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            temuhunian@gmail.com
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Tipe Rumah --}}
    <div class="show-types-section">
        <div class="container">
            <div class="show-types-title">
                <span class="show-types-title-dot"></span>
                Tipe Rumah Tersedia
            </div>

            @if($project->houseTypes->count() > 0)
            <div class="row g-4">
                @foreach($project->houseTypes as $i => $type)
                <div class="col-12 col-md-6 col-lg-4" style="animation:showFadeUp .4s ease {{ $i * 0.07 }}s both;">
                    <div class="type-card">
                        <div class="prop-card-img-wrap">
                            @if($type->image)
                                <img src="{{ asset('storage/' . $type->image) }}"
                                    alt="{{ $type->name }}"
                                    class="type-card-image">
                            @else
                                <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=600&q=80"
                                    alt="{{ $type->name }}"
                                    class="type-card-image">
                            @endif
                        </div>
                        <div class="type-card-header">
                            <h4 class="type-card-name">{{ $type->name }}</h4>
                            <p class="type-card-price">Rp {{ number_format($type->price) }}</p>
                        </div>
                        <div class="type-card-body">
                            <div class="type-specs">
                                <div class="type-spec-item">
                                    <span class="type-spec-label">Bedroom</span>
                                    <div class="type-spec-value">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9V19H22V9"/><path d="M2 13H22"/><path d="M2 9C2 9 4 5 12 5C20 5 22 9 22 9"/><path d="M7 13V9M17 13V9"/></svg>
                                        {{ $type->bedrooms ?? $type->bedroom }}
                                    </div>
                                </div>
                                <div class="type-spec-item">
                                    <span class="type-spec-label">Bathroom</span>
                                    <div class="type-spec-value">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12H20V17C20 18.1 19.1 19 18 19H6C4.9 19 4 18.1 4 17V12Z"/><path d="M4 12V7C4 5.9 4.9 5 6 5H8V7"/></svg>
                                        {{ $type->bathrooms ?? $type->bathroom }}
                                    </div>
                                </div>
                                <div class="type-spec-item">
                                    <span class="type-spec-label">LB/LT</span>
                                    <div class="type-spec-value" style="font-size:11px;">
                                        {{ $type->building_area }}/{{ $type->land_area }}m²
                                    </div>
                                </div>
                            </div>
                            <button type="button"
                                    class="btn-lihat-desc"
                                    onclick="openTypeModal('{{ $type->id }}')">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                <span>Lihat Deskripsi</span>
                            </button>
                            <a href="/booking/{{ $type->id }}" class="btn-pilih-tipe">
                                Pilih Tipe Ini
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                            </a>
                        </div>
                    </div>

                    {{-- Modal Deskripsi --}}
                    {{-- (dipindah keluar dari loop agar position:fixed bekerja ke viewport, bukan ke card) --}}
                </div>
                @endforeach
            </div>

            @else
            <div class="types-empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/></svg>
                <p>Belum ada tipe rumah tersedia untuk perumahan ini.</p>
            </div>
            @endif

        </div>
    </div>

    {{-- ============================================================
         SEMUA MODAL TIPE RUMAH
         Diletakkan di luar loop & di luar elemen yang punya `transform`/`animation`
         agar position:fixed bekerja relatif ke viewport (tengah layar)
    ============================================================ --}}
    @if($project->houseTypes->count() > 0)
        @foreach($project->houseTypes as $type)
        <div id="typeModal{{ $type->id }}" class="type-modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle{{ $type->id }}">
            <div class="type-modal-content" id="typeModalContent{{ $type->id }}">

                {{-- Close button --}}
                <button class="type-modal-close" onclick="closeTypeModal('{{ $type->id }}')" aria-label="Tutup">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>

                {{-- Hero Image --}}
                <div class="type-modal-img-wrap">
                    @if($type->image)
                        <img src="{{ asset('storage/' . $type->image) }}" class="type-modal-image" alt="{{ $type->name }}">
                    @else
                        <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=700&q=80" class="type-modal-image" alt="{{ $type->name }}">
                    @endif
                    <div class="type-modal-img-overlay"></div>
                    <div class="type-modal-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        Tipe Rumah
                    </div>
                    <div class="type-modal-img-title">
                        <h3 id="modalTitle{{ $type->id }}">{{ $type->name }}</h3>
                        <p class="type-modal-img-price">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            Rp {{ number_format($type->price) }}
                        </p>
                    </div>
                </div>

                {{-- Specs Strip --}}
                <div class="type-modal-specs">
                    <div class="type-modal-spec">
                        <div class="type-modal-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9V19H22V9"/><path d="M2 13H22"/><path d="M2 9C2 9 4 5 12 5C20 5 22 9 22 9"/><path d="M7 13V9M17 13V9"/></svg>
                        </div>
                        <div class="type-modal-spec-val">{{ $type->bedrooms ?? $type->bedroom }}</div>
                        <div class="type-modal-spec-lbl">Bedroom</div>
                    </div>
                    <div class="type-modal-spec">
                        <div class="type-modal-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12H20V17C20 18.1 19.1 19 18 19H6C4.9 19 4 18.1 4 17V12Z"/><path d="M4 12V7C4 5.9 4.9 5 6 5H8V7"/></svg>
                        </div>
                        <div class="type-modal-spec-val">{{ $type->bathrooms ?? $type->bathroom }}</div>
                        <div class="type-modal-spec-lbl">Bathroom</div>
                    </div>
                    <div class="type-modal-spec">
                        <div class="type-modal-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                        </div>
                        <div class="type-modal-spec-val">{{ $type->building_area }}m²</div>
                        <div class="type-modal-spec-lbl">Luas Bgn</div>
                    </div>
                    <div class="type-modal-spec">
                        <div class="type-modal-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
                        </div>
                        <div class="type-modal-spec-val">{{ $type->land_area }}m²</div>
                        <div class="type-modal-spec-lbl">Luas Tanah</div>
                    </div>
                </div>

                {{-- Body: Deskripsi --}}
                <div class="type-modal-body">
                    <p class="type-modal-section-label">Deskripsi</p>
                    @if($type->description)
                        <p class="type-modal-desc-text">{{ $type->description }}</p>
                    @else
                        <div class="type-modal-no-desc">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            <p>Belum ada deskripsi untuk tipe ini.</p>
                        </div>
                    @endif
                </div>

                {{-- Footer CTA --}}
                <div class="type-modal-footer">
                    <button class="type-modal-btn-close-text" onclick="closeTypeModal('{{ $type->id }}')">Tutup</button>
                    <a href="/booking/{{ $type->id }}" class="type-modal-btn-booking">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Pilih &amp; Booking
                    </a>
                </div>

            </div>
        </div>
        @endforeach
    @endif

</div>

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var lat = {{ $project->latitude ?? '-7.446' }};
            var lng = {{ $project->longitude ?? '112.718' }};
            
            var map = L.map('map').setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            L.marker([lat, lng])
                .addTo(map)
                .bindPopup("<b>{{ $project->name }}</b><br>{{ $project->district }}, {{ $project->city }}")
                .openPopup();
        });
    </script>
    <script>
function openTypeModal(id) {
    var modal = document.getElementById('typeModal' + id);
    var content = document.getElementById('typeModalContent' + id);
    modal.style.display = 'flex';
    // Trigger reflow then add animation classes
    requestAnimationFrame(function() {
        modal.classList.add('is-open');
        content.classList.add('is-animating');
    });
    document.body.style.overflow = 'hidden';
}

function closeTypeModal(id) {
    var modal = document.getElementById('typeModal' + id);
    var content = document.getElementById('typeModalContent' + id);
    modal.classList.remove('is-open');
    content.classList.remove('is-animating');
    // Small delay so the overlay fade-out feels intentional
    setTimeout(function() {
        modal.style.display = 'none';
    }, 180);
    document.body.style.overflow = '';
}

window.addEventListener('click', function(event) {
    document.querySelectorAll('.type-modal').forEach(function(modal) {
        if (event.target === modal) {
            var id = modal.id.replace('typeModal', '');
            closeTypeModal(id);
        }
    });
});

window.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.querySelectorAll('.type-modal').forEach(function(modal) {
            if (modal.style.display === 'flex') {
                var id = modal.id.replace('typeModal', '');
                closeTypeModal(id);
            }
        });
    }
});
</script>
@endpush
@endsection
