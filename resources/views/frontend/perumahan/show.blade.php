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

    .btn-pilih-tipe { display:flex; align-items:center; justify-content:center; gap:6px; width:100%; height:44px; background:transparent; color:#1a3a7a; border:1.5px solid #c7d2fe; border-radius:11px; font-family:'Plus Jakarta Sans',sans-serif; font-size:14px; font-weight:700; text-decoration:none; margin-top:auto; transition:background .2s, color .2s, border-color .2s, transform .15s; }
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

        /* Judul section tipe */
        .show-types-title {
            font-size: 17px;
            margin-bottom: 16px;
        }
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

    @media (max-width: 991px) {
        .prop-card-img-wrap { height: 180px; }
    }

    @media (max-width: 767px) {
        .prop-card-img-wrap { height: 140px; }
    }

    @media (max-width: 400px) {
        .prop-card-img-wrap { height: 110px; }
        .type-card-name { font-size: 13px; }
        .type-card-price { font-size: 11px; }
        .type-spec-value { font-size: 10px; }
        .btn-pilih-tipe { height: 34px; font-size: 11px; }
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
                        <p class="show-desc">{{ $project->description }}</p>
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
                            <a href="/booking/{{ $type->id }}" class="btn-pilih-tipe">
                                Pilih Tipe Ini
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                            </a>
                        </div>
                    </div>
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
@endpush
@endsection