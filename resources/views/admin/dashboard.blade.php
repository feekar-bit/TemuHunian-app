@extends('admin.layout.app')

@section('content')

<style>
    /* ============================================================
       DASHBOARD - TemuHunian Admin
       Konsisten dengan palet: navy #1a2b4a | biru #1a3a7a | hijau #eef4ee
    ============================================================ */

    .dash-wrapper {
        margin-left: var(--sidebar-w, 260px); /* default 260px jika variabel tidak terbaca */
        padding: 32px 36px;
        background-color: #f4f7f4;
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    #adminSidebar.collapsed ~ * .dash-wrapper,
    #adminSidebar.collapsed ~ .dash-wrapper {
        margin-left: var(--sidebar-w-mini, 72px);
    }

    /* ── Header ── */
    .dash-header {
        margin-bottom: 32px;
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .dash-header-left {
        flex: 1;
    }

    .dash-greeting {
        font-size: 13px;
        font-weight: 500;
        color: #8a95a8;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .dash-title {
        font-size: 28px;
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -0.5px;
        margin: 0;
    }

    .dash-date {
        font-size: 14px;
        color: #8a95a8;
        font-weight: 500;
        background: #ffffff;
        padding: 6px 16px;
        border-radius: 40px;
        border: 1.5px solid #eaeff4;
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* ── Stat Cards ── */
    .stat-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 28px 28px 24px;
        position: relative;
        overflow: hidden;
        border: 1.5px solid #eaeff4;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 36px rgba(26, 58, 122, 0.12);
        border-color: #d0daf0;
    }

    /* Accent strip kiri */
    .stat-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 20%;
        height: 60%;
        width: 4px;
        border-radius: 0 4px 4px 0;
        background-color: #1a3a7a;
        opacity: 0.15;
        transition: opacity 0.25s ease, height 0.25s ease;
    }

    .stat-card:hover::before {
        opacity: 1;
        height: 50%;
    }

    /* Dekoratif lingkaran pojok kanan atas */
    .stat-card::after {
        content: '';
        position: absolute;
        top: -24px;
        right: -24px;
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: #1a3a7a;
        opacity: 0.04;
        transition: opacity 0.25s ease;
    }

    .stat-card:hover::after {
        opacity: 0.09;
    }

    .stat-icon-wrap {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        background: #eef2ff;
        transition: background 0.25s ease;
    }

    .stat-card:hover .stat-icon-wrap {
        background: #1a3a7a;
    }

    .stat-icon-wrap svg {
        width: 22px;
        height: 22px;
        color: #1a3a7a;
        transition: color 0.25s ease;
    }

    .stat-card:hover .stat-icon-wrap svg {
        color: #ffffff;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #8a95a8;
        margin-bottom: 6px;
    }

    .stat-value {
        font-size: 38px;
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -1.5px;
        line-height: 1;
        margin-bottom: 8px;
    }

    .stat-sub {
        font-size: 12px;
        font-weight: 500;
        color: #b0b8c8;
    }

    /* Warna aksen berbeda per card */
    .stat-card.green::before  { background-color: #22c55e; }
    .stat-card.green .stat-icon-wrap { background: #f0fdf4; }
    .stat-card.green .stat-icon-wrap svg { color: #16a34a; }
    .stat-card.green:hover .stat-icon-wrap { background: #16a34a; }
    .stat-card.green:hover .stat-icon-wrap svg { color: #fff; }
    .stat-card.green:hover { box-shadow: 0 12px 36px rgba(34, 197, 94, 0.12); }

    .stat-card.orange::before  { background-color: #f97316; }
    .stat-card.orange .stat-icon-wrap { background: #fff7ed; }
    .stat-card.orange .stat-icon-wrap svg { color: #ea580c; }
    .stat-card.orange:hover .stat-icon-wrap { background: #ea580c; }
    .stat-card.orange:hover .stat-icon-wrap svg { color: #fff; }
    .stat-card.orange:hover { box-shadow: 0 12px 36px rgba(249, 115, 22, 0.12); }

    .stat-card.red::before  { background-color: #ef4444; }
    .stat-card.red .stat-icon-wrap { background: #fef2f2; }
    .stat-card.red .stat-icon-wrap svg { color: #dc2626; }
    .stat-card.red:hover .stat-icon-wrap { background: #dc2626; }
    .stat-card.red:hover .stat-icon-wrap svg { color: #fff; }
    .stat-card.red:hover { box-shadow: 0 12px 36px rgba(239, 68, 68, 0.12); }

    /* ── Section Judul ── */
    .section-heading {
        font-size: 16px;
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -0.2px;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #eaeff4;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-heading-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #1a3a7a;
        flex-shrink: 0;
    }

    /* ── Activity / Info Panel ── */
    .info-panel {
        background: #ffffff;
        border-radius: 18px;
        padding: 28px;
        border: 1.5px solid #eaeff4;
        height: 100%;
    }

    /* Quick status item */
    .status-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .status-item:last-child { border-bottom: none; }

    .status-item-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .status-dot.blue   { background: #1a3a7a; }
    .status-dot.green  { background: #22c55e; }
    .status-dot.orange { background: #f97316; }
    .status-dot.red    { background: #ef4444; }

    .status-label {
        font-size: 14px;
        font-weight: 600;
        color: #1a2b4a;
    }

    .status-sub {
        font-size: 12px;
        color: #8a95a8;
        margin-top: 1px;
    }

    .status-badge {
        font-size: 12px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 999px;
    }

    .badge-blue   { background: #eef2ff; color: #1a3a7a; }
    .badge-green  { background: #f0fdf4; color: #16a34a; }
    .badge-orange { background: #fff7ed; color: #ea580c; }
    .badge-red    { background: #fef2f2; color: #dc2626; }

    /* ── Welcome Banner ── */
    .welcome-banner {
        background: linear-gradient(135deg, #1a3a7a 0%, #142d61 60%, #0f2247 100%);
        border-radius: 18px;
        padding: 32px 36px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
    }

    .welcome-banner::after {
        content: '';
        position: absolute;
        bottom: -60px;
        right: 80px;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255,255,255,0.04);
    }

    .welcome-dots {
        position: absolute;
        top: 16px;
        right: 200px;
        width: 120px;
        height: 80px;
        background-image: radial-gradient(circle, rgba(255,255,255,0.18) 1.5px, transparent 1.5px);
        background-size: 16px 16px;
        pointer-events: none;
    }

    .welcome-banner-title {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 6px;
        letter-spacing: -0.3px;
        position: relative;
        z-index: 1;
    }

    .welcome-banner-sub {
        font-size: 14px;
        color: rgba(255,255,255,0.72);
        font-weight: 400;
        position: relative;
        z-index: 1;
        max-width: 480px;
        line-height: 1.6;
    }

    .welcome-banner-icon {
        position: absolute;
        right: 36px;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.12;
        z-index: 0;
    }

    .welcome-banner-icon svg {
        width: 120px;
        height: 120px;
        color: #ffffff;
    }

    /* ── Animasi masuk ── */
    .dash-animate {
        animation: dashFadeUp 0.45s ease both;
    }

    @keyframes dashFadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .dash-animate:nth-child(1) { animation-delay: 0.05s; }
    .dash-animate:nth-child(2) { animation-delay: 0.10s; }
    .dash-animate:nth-child(3) { animation-delay: 0.15s; }
    .dash-animate:nth-child(4) { animation-delay: 0.20s; }
</style>

<div class="dash-wrapper">

    {{-- ── Header dengan tanggal di kanan ── --}}
    <div class="dash-header dash-animate">
        <div class="dash-header-left">
            {{-- <p class="dash-greeting">Panel Admin</p> --}}
            <h1 class="dash-title">Dashboard</h1>
        </div>
        <p class="dash-date" id="dashDate"></p>
    </div>

    {{-- ── Welcome Banner ── --}}
    <div class="welcome-banner dash-animate">
        <div class="welcome-dots"></div>
        <div class="welcome-banner-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                <path d="M9 21V12h6v9"/>
            </svg>
        </div>
        <h2 class="welcome-banner-title">Selamat datang di TemuHunian Admin</h2>
        <p class="welcome-banner-sub">
            Kelola seluruh data perumahan, tipe rumah, dan booking kunjungan
            dari satu panel yang terpusat dan mudah digunakan.
        </p>
    </div>

    {{-- ── 4 Stat Cards ── --}}
    <div class="row g-3 mb-4">

        {{-- Total Housing --}}
        <div class="col-6 col-lg-3 dash-animate">
            <div class="stat-card">
                <div class="stat-icon-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                        <path d="M9 21V12h6v9"/>
                    </svg>
                </div>
                <p class="stat-label">Total Housing</p>
                <p class="stat-value">{{ $totalHousing }}</p>
                <p class="stat-sub">Perumahan terdaftar</p>
            </div>
        </div>

        {{-- House Types --}}
        <div class="col-6 col-lg-3 dash-animate">
            <div class="stat-card green">
                <div class="stat-icon-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                </div>
                <p class="stat-label">House Types</p>
                <p class="stat-value">{{ $totalHouseTypes }}</p>
                <p class="stat-sub">Tipe unit tersedia</p>
            </div>
        </div>

        {{-- Total Booking --}}
        <div class="col-6 col-lg-3 dash-animate">
            <div class="stat-card orange">
                <div class="stat-icon-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                        <path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/>
                    </svg>
                </div>
                <p class="stat-label">Total Booking</p>
                <p class="stat-value">{{ $totalBooking }}</p>
                <p class="stat-sub">Jadwal kunjungan</p>
            </div>
        </div>

        {{-- Pending Booking --}}
        <div class="col-6 col-lg-3 dash-animate">
            <div class="stat-card red">
                <div class="stat-icon-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <p class="stat-label">Pending Booking</p>
                <p class="stat-value">{{ $pendingBooking }}</p>
                <p class="stat-sub">Menunggu konfirmasi</p>
            </div>
        </div>

    </div>

    {{-- ── Baris bawah: Status Ringkas + Info ── --}}
    <div class="row g-3">

        {{-- Ringkasan Status --}}
        <div class="col-12 col-lg-7 dash-animate">
            <div class="info-panel">
                <div class="section-heading">
                    <span class="section-heading-dot"></span>
                    Ringkasan Status
                </div>

                <div class="status-item">
                    <div class="status-item-left">
                        <span class="status-dot blue"></span>
                        <div>
                            <p class="status-label">Total Housing</p>
                            <p class="status-sub">Semua perumahan aktif</p>
                        </div>
                    </div>
                    <span class="status-badge badge-blue">{{ $totalHousing }}</span>
                </div>

                <div class="status-item">
                    <div class="status-item-left">
                        <span class="status-dot green"></span>
                        <div>
                            <p class="status-label">Tipe Rumah</p>
                            <p class="status-sub">Variasi unit tersedia</p>
                        </div>
                    </div>
                    <span class="status-badge badge-green">{{ $totalHouseTypes }}</span>
                </div>

                <div class="status-item">
                    <div class="status-item-left">
                        <span class="status-dot orange"></span>
                        <div>
                            <p class="status-label">Total Booking</p>
                            <p class="status-sub">Semua jadwal kunjungan</p>
                        </div>
                    </div>
                    <span class="status-badge badge-orange">{{ $totalBooking }}</span>
                </div>

                <div class="status-item">
                    <div class="status-item-left">
                        <span class="status-dot red"></span>
                        <div>
                            <p class="status-label">Pending Booking</p>
                            <p class="status-sub">Perlu segera dikonfirmasi</p>
                        </div>
                    </div>
                    <span class="status-badge badge-red">{{ $pendingBooking }}</span>
                </div>

            </div>
        </div>

        {{-- Akses Cepat --}}
        <div class="col-12 col-lg-5 dash-animate">
            <div class="info-panel">
                <div class="section-heading">
                    <span class="section-heading-dot" style="background:#22c55e;"></span>
                    Akses Cepat
                </div>

                <div class="d-flex flex-column gap-2 mt-1">

                    <a href="/admin/housing" style="text-decoration:none;">
                        <div style="display:flex;align-items:center;gap:14px;padding:14px 16px;
                                    border-radius:12px;border:1.5px solid #eaeff4;
                                    transition:all 0.2s ease;cursor:pointer;"
                             onmouseover="this.style.background='#eef2ff';this.style.borderColor='#c7d2fe';"
                             onmouseout="this.style.background='transparent';this.style.borderColor='#eaeff4';">
                            <div style="width:36px;height:36px;border-radius:10px;background:#eef2ff;
                                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1a3a7a"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                                    <path d="M9 21V12h6v9"/>
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:14px;font-weight:700;color:#1a2b4a;margin:0;">Kelola Housing</p>
                                <p style="font-size:12px;color:#8a95a8;margin:0;">Tambah & edit perumahan</p>
                            </div>
                        </div>
                    </a>

                    <a href="/admin/house-types" style="text-decoration:none;">
                        <div style="display:flex;align-items:center;gap:14px;padding:14px 16px;
                                    border-radius:12px;border:1.5px solid #eaeff4;
                                    transition:all 0.2s ease;cursor:pointer;"
                             onmouseover="this.style.background='#f0fdf4';this.style.borderColor='#bbf7d0';"
                             onmouseout="this.style.background='transparent';this.style.borderColor='#eaeff4';">
                            <div style="width:36px;height:36px;border-radius:10px;background:#f0fdf4;
                                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:14px;font-weight:700;color:#1a2b4a;margin:0;">Tipe Rumah</p>
                                <p style="font-size:12px;color:#8a95a8;margin:0;">Atur unit & spesifikasi</p>
                            </div>
                        </div>
                    </a>

                    <a href="/admin/bookings" style="text-decoration:none;">
                        <div style="display:flex;align-items:center;gap:14px;padding:14px 16px;
                                    border-radius:12px;border:1.5px solid #eaeff4;
                                    transition:all 0.2s ease;cursor:pointer;"
                             onmouseover="this.style.background='#fff7ed';this.style.borderColor='#fed7aa';"
                             onmouseout="this.style.background='transparent';this.style.borderColor='#eaeff4';">
                            <div style="width:36px;height:36px;border-radius:10px;background:#fff7ed;
                                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ea580c"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                            </div>
                            <div>
                                <p style="font-size:14px;font-weight:700;color:#1a2b4a;margin:0;">Kelola Booking</p>
                                <p style="font-size:12px;color:#8a95a8;margin:0;">Konfirmasi jadwal kunjungan</p>
                            </div>
                        </div>
                    </a>

                </div>
            </div>
        </div>

    </div>

</div>

<script>
    // Tampilkan tanggal hari ini
    const el = document.getElementById('dashDate');
    if (el) {
        const now  = new Date();
        const opts = { weekday:'long', year:'numeric', month:'long', day:'numeric' };
        el.textContent = now.toLocaleDateString('id-ID', opts);
    }
</script>

@endsection