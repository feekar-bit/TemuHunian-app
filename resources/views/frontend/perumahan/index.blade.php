@extends('layouts.app')

@section('content')

@push('styles')
<style>
    /* ============================================================
       HALAMAN PERUMAHAN - TemuHunian
    ============================================================ */
    .perumahan-page {
        background-color: #f4f7f4;
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* ── Page Hero Strip ── */
    .perumahan-hero {
        background: linear-gradient(135deg, #1a2b4a 0%, #1a3a7a 100%);
        padding: 52px 0 48px;
        position: relative;
        overflow: hidden;
    }

    .perumahan-hero::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 280px; height: 280px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,0.06);
    }

    .perumahan-hero::after {
        content: '';
        position: absolute;
        bottom: 10px; left: 20px;
        width: 120px; height: 120px;
        background-image: radial-gradient(circle, rgba(59,130,246,0.28) 1.5px, transparent 1.5px);
        background-size: 16px 16px;
    }

    .perumahan-hero-title {
        font-size: clamp(26px, 4vw, 40px);
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.5px;
        margin-bottom: 8px;
    }

    .perumahan-hero-sub {
        font-size: 15px;
        color: rgba(255,255,255,0.68);
        font-weight: 400;
        margin: 0;
    }

    .perumahan-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.18);
        color: rgba(255,255,255,0.85);
        font-size: 12px;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 16px;
    }

    /* ── Filter & Sort bar ── */
    .perumahan-toolbar {
        background: #ffffff;
        border-bottom: 1px solid #eaeff4;
        padding: 16px 0;
        position: sticky;
        top: 72px;
        z-index: 50;
        box-shadow: 0 2px 12px rgba(10,18,45,0.05);
    }

    .perumahan-toolbar-inner {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .toolbar-search-wrap {
        position: relative;
        flex: 1;
        min-width: 200px;
    }

    .toolbar-search-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: #8a95a8;
        pointer-events: none;
    }

    .toolbar-search-input {
        width: 100%;
        height: 40px;
        padding: 0 14px 0 36px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: #1a2b4a;
        background: #f8fafc;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .toolbar-search-input::placeholder { color: #b0b8c8; }
    .toolbar-search-input:focus { border-color: #1a3a7a; box-shadow: 0 0 0 3px rgba(26,58,122,0.08); background: #fff; }

    .toolbar-filter-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eef2ff;
        color: #1a3a7a;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 8px;
        border: 1px solid #c7d2fe;
        white-space: nowrap;
    }

    .toolbar-count {
        font-size: 13px;
        color: #8a95a8;
        font-weight: 500;
        white-space: nowrap;
        margin-left: auto;
    }

    .toolbar-count strong { color: #1a2b4a; }

    /* ── Grid Perumahan ── */
    .perumahan-grid-section {
        padding: 40px 0 60px;
    }

    /* ── Property Card ── */
    .prop-card {
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        border: 1.5px solid #eaeff4;
        box-shadow: 0 4px 20px rgba(10,18,45,0.06);
        transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .prop-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 48px rgba(10,18,45,0.13);
        border-color: #c7d2fe;
    }

    .prop-card-img-wrap {
        position: relative;
        overflow: hidden;
        height: 220px;
        flex-shrink: 0;
    }

    .prop-card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .prop-card:hover .prop-card-img {
        transform: scale(1.05);
    }

    /* Status badge di atas foto */
    .prop-status-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        font-size: 11px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 999px;
        letter-spacing: 0.3px;
        backdrop-filter: blur(4px);
    }

    .prop-status-available {
        background: rgba(22, 163, 74, 0.90);
        color: #ffffff;
    }

    .prop-status-sold {
        background: rgba(220, 38, 38, 0.90);
        color: #ffffff;
    }

    .prop-status-preorder {
        background: rgba(234, 88, 12, 0.90);
        color: #ffffff;
    }

    .prop-card-body {
        padding: 20px 22px 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .prop-card-name {
        font-size: 17px;
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -0.3px;
        margin-bottom: 6px;
        line-height: 1.3;
    }

    .prop-card-location {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 13px;
        color: #6b7a94;
        font-weight: 500;
        margin-bottom: 16px;
    }

    .prop-card-location svg {
        width: 13px;
        height: 13px;
        color: #8a95a8;
        flex-shrink: 0;
    }

    .prop-card-price {
        font-size: 15px;
        font-weight: 800;
        color: #1a3a7a;
        letter-spacing: -0.2px;
        margin-bottom: 18px;
    }

    .prop-card-price small {
        font-size: 11px;
        font-weight: 600;
        color: #8a95a8;
        margin-right: 2px;
        letter-spacing: 0;
    }

    .prop-card-footer {
        margin-top: auto;
    }

    .btn-prop-detail {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        height: 44px;
        background: #1a3a7a;
        color: #ffffff;
        border: none;
        border-radius: 11px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.2s, transform 0.15s;
    }

    .btn-prop-detail:hover {
        background: #142d61;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-prop-detail svg { width: 15px; height: 15px; }

    /* ── Empty State ── */
    .prop-empty {
        text-align: center;
        padding: 80px 20px;
        color: #b0b8c8;
        grid-column: 1 / -1;
    }

    .prop-empty-icon {
        width: 72px;
        height: 72px;
        background: #f1f5f9;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
    }

    .prop-empty-icon svg { width: 36px; height: 36px; color: #c8d0dc; }
    .prop-empty-title { font-size: 16px; font-weight: 700; color: #8a95a8; margin-bottom: 6px; }
    .prop-empty-sub { font-size: 14px; color: #b0b8c8; }

    /* ── Pagination ── */
    .perumahan-pagination {
        display: flex;
        justify-content: center;
        margin-top: 52px;
        padding-bottom: 8px;
    }

    .perumahan-pagination-inner {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16px;
    }

    /* Info halaman pill */
    .pagination-info {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 999px;
        padding: 7px 18px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: #6b7a94;
        box-shadow: 0 2px 8px rgba(10,18,45,0.05);
    }

    .pagination-info strong {
        color: #1a2b4a;
        font-weight: 700;
    }

    .pagination-dot {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #c8d0dc;
        display: inline-block;
        flex-shrink: 0;
    }

    /* List pagination custom */
    .pagination-custom {
        display: flex;
        align-items: center;
        gap: 5px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    /* Tiap tombol */
    .pg-item .pg-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 13px;
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #1a2b4a;
        text-decoration: none;
        transition: background 0.2s, border-color 0.2s, color 0.2s,
                    box-shadow 0.2s, transform 0.15s;
        box-shadow: 0 1px 4px rgba(10,18,45,0.06);
        line-height: 1;
        cursor: pointer;
    }

    .pg-item .pg-link svg {
        width: 15px;
        height: 15px;
        display: block;
    }

    /* Hover (hanya item yang tidak active/disabled) */
    .pg-item:not(.active):not(.disabled) .pg-link:hover {
        background: #eef2ff;
        border-color: #a5b4fc;
        color: #1a3a7a;
        box-shadow: 0 4px 12px rgba(26,58,122,0.10);
        transform: translateY(-2px);
    }

    /* Aktif */
    .pg-item.active .pg-link {
        background: #1a3a7a;
        border-color: #1a3a7a;
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(26,58,122,0.30);
        transform: translateY(-1px);
        cursor: default;
    }

    /* Disabled (prev/next di ujung & ellipsis) */
    .pg-item.disabled .pg-link {
        background: #f8fafc;
        border-color: #eaeff4;
        color: #c8d0dc;
        box-shadow: none;
        cursor: not-allowed;
        transform: none;
    }

    /* Ellipsis tidak perlu border penuh */
    .pg-ellipsis {
        border-color: transparent !important;
        background: transparent !important;
        box-shadow: none !important;
        color: #b0b8c8 !important;
        font-size: 15px !important;
        letter-spacing: 1px;
        cursor: default !important;
    }

    /* Mobile */
    @media (max-width: 576px) {
        .pg-item .pg-link {
            min-width: 36px;
            height: 36px;
            font-size: 12px;
            padding: 0 10px;
        }
        .pagination-info { font-size: 12px; padding: 6px 14px; }
        .pagination-custom { gap: 4px; }
    }

    /* ── Animasi card masuk ── */
    .prop-card-wrap {
        animation: propFadeUp 0.4s ease both;
    }

    @keyframes propFadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .perumahan-hero { padding: 36px 0 32px; }
        .perumahan-toolbar { top: 60px; }
        .toolbar-count { display: none; }
    }

    /* ── Mobile: 2 card per baris (seperti toko online) ── */
    @media (max-width: 767px) {
        /* Override col-12 jadi 2 kolom di mobile */
        #propGrid .prop-card-wrap {
            width: 50% !important;
            flex: 0 0 50% !important;
            max-width: 50% !important;
            padding-left: 6px !important;
            padding-right: 6px !important;
        }

        /* Kurangi gap antar card di mobile */
        #propGrid {
            --bs-gutter-x: 12px;
            --bs-gutter-y: 12px;
        }

        /* Kompreskan tinggi gambar agar proporsional di layar kecil */
        .prop-card-img-wrap {
            height: 140px;
        }

        /* Sesuaikan padding body card agar lebih compact */
        .prop-card-body {
            padding: 12px 12px 14px;
        }

        /* Font lebih kecil agar muat di kartu sempit */
        .prop-card-name {
            font-size: 13px;
            margin-bottom: 4px;
        }

        .prop-card-location {
            font-size: 11px;
            margin-bottom: 10px;
            gap: 3px;
        }

        .prop-card-location svg {
            width: 11px;
            height: 11px;
        }

        .prop-card-price {
            font-size: 12px;
            margin-bottom: 12px;
        }

        .prop-card-price small {
            font-size: 10px;
        }

        /* Tombol detail lebih compact */
        .btn-prop-detail {
            height: 36px;
            font-size: 12px;
            border-radius: 9px;
            gap: 4px;
        }

        .btn-prop-detail svg {
            width: 12px;
            height: 12px;
        }

        /* Badge status ukuran lebih kecil */
        .prop-status-badge {
            font-size: 10px;
            padding: 4px 8px;
            top: 8px;
            left: 8px;
        }

        /* Kurangi padding section */
        .perumahan-grid-section {
            padding: 24px 0 40px;
        }
    }

    /* Extra small (< 400px): tetap 2 kolom tapi sedikit lebih rapat */
    @media (max-width: 400px) {
        .prop-card-img-wrap { height: 120px; }
        .prop-card-name { font-size: 12px; }
        .prop-card-price { font-size: 11px; }
        .btn-prop-detail { height: 32px; font-size: 11px; }
    }
</style>
@endpush

<div class="perumahan-page">

    {{-- ── Hero Strip ── --}}
    <div class="perumahan-hero">
        <div class="container" style="position:relative;z-index:2;">
            <span class="perumahan-hero-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/><path d="M9 21V12h6v9"/></svg>
                Daftar Perumahan
            </span>
            <h1 class="perumahan-hero-title">Temukan Hunian Impianmu</h1>
            <p class="perumahan-hero-sub">Pilih dari berbagai perumahan terbaik dengan harga transparan & fasilitas lengkap.</p>
        </div>
    </div>

    {{-- ── Toolbar Filter ── --}}
    <div class="perumahan-toolbar">
        <div class="container">
            <div class="perumahan-toolbar-inner">
                <div class="toolbar-search-wrap">
                    <svg class="toolbar-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" class="toolbar-search-input" id="propSearch"
                           placeholder="Cari nama perumahan atau kota...">
                </div>
                <div class="toolbar-count">
                    Menampilkan <strong>{{ $projects->total() }}</strong> perumahan
                </div>
            </div>
        </div>
    </div>

    {{-- ── Grid Perumahan ── --}}
    <div class="perumahan-grid-section">
        <div class="container">

            @if($projects->total() > 0)
            <div class="row g-4" id="propGrid">
                @forelse($projects as $index => $project)
                <div class="col-12 col-md-6 col-lg-4 prop-card-wrap"
                     style="animation-delay: {{ $index * 0.06 }}s"
                     data-name="{{ strtolower($project->name) }}"
                     data-city="{{ strtolower($project->city) }}">
                    <div class="prop-card">

                        {{-- Gambar --}}
                        <div class="prop-card-img-wrap">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}"
                                     alt="{{ $project->name }}" class="prop-card-img">
                            @else
                                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&q=80"
                                     alt="{{ $project->name }}" class="prop-card-img">
                            @endif

                            {{-- Status badge --}}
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
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
                                {{ $project->district }}, {{ $project->city }}
                            </div>

                            <div class="prop-card-price">
                                <small>Rp</small>{{ number_format($project->price_start) }}
                                <small style="font-size:12px;color:#8a95a8;font-weight:400;"> – Rp</small>{{ number_format($project->price_end) }}
                            </div>

                            <div class="prop-card-footer">
                                <a href="{{ route('perumahan.show', $project->id) }}" class="btn-prop-detail">
                                    Lihat Detail
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="prop-empty">
                        <div class="prop-empty-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/><path d="M9 21V12h6v9"/></svg>
                        </div>
                        <p class="prop-empty-title">Belum ada data perumahan</p>
                        <p class="prop-empty-sub">Perumahan akan tampil disini setelah ditambahkan oleh admin.</p>
                    </div>
                </div>
                @endforelse
            </div>

            @else
            <div class="prop-empty">
                <div class="prop-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/><path d="M9 21V12h6v9"/></svg>
                </div>
                <p class="prop-empty-title">Belum ada data perumahan</p>
                <p class="prop-empty-sub">Perumahan akan tampil disini setelah ditambahkan oleh admin.</p>
            </div>
            @endif

            {{-- Pagination --}}
            @if($projects->hasPages())
            <div class="perumahan-pagination">
                <div class="perumahan-pagination-inner">

                    {{-- Info halaman --}}
                    <div class="pagination-info">
                        <span>Halaman <strong>{{ $projects->currentPage() }}</strong> dari <strong>{{ $projects->lastPage() }}</strong></span>
                        <span class="pagination-dot"></span>
                        <span>Total <strong>{{ $projects->total() }}</strong> perumahan</span>
                    </div>

                    {{-- Tombol pagination custom --}}
                    <ul class="pagination-custom">

                        {{-- Tombol Prev --}}
                        <li class="pg-item {{ $projects->onFirstPage() ? 'disabled' : '' }}">
                            @if($projects->onFirstPage())
                                <span class="pg-link">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                                </span>
                            @else
                                <a class="pg-link" href="{{ $projects->appends(request()->query())->previousPageUrl() }}" aria-label="Sebelumnya">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                                </a>
                            @endif
                        </li>

                        {{-- Nomor halaman --}}
                        @php
                            $current  = $projects->currentPage();
                            $last     = $projects->lastPage();
                            $window   = 2; // berapa halaman di kiri & kanan current
                            $from     = max(1, $current - $window);
                            $to       = min($last, $current + $window);
                        @endphp

                        {{-- Halaman 1 + ellipsis awal --}}
                        @if($from > 1)
                            <li class="pg-item">
                                <a class="pg-link" href="{{ $projects->appends(request()->query())->url(1) }}">1</a>
                            </li>
                            @if($from > 2)
                                <li class="pg-item disabled"><span class="pg-link pg-ellipsis">…</span></li>
                            @endif
                        @endif

                        {{-- Halaman di sekitar current --}}
                        @for($p = $from; $p <= $to; $p++)
                            <li class="pg-item {{ $p == $current ? 'active' : '' }}">
                                @if($p == $current)
                                    <span class="pg-link">{{ $p }}</span>
                                @else
                                    <a class="pg-link" href="{{ $projects->appends(request()->query())->url($p) }}">{{ $p }}</a>
                                @endif
                            </li>
                        @endfor

                        {{-- Ellipsis akhir + halaman terakhir --}}
                        @if($to < $last)
                            @if($to < $last - 1)
                                <li class="pg-item disabled"><span class="pg-link pg-ellipsis">…</span></li>
                            @endif
                            <li class="pg-item">
                                <a class="pg-link" href="{{ $projects->appends(request()->query())->url($last) }}">{{ $last }}</a>
                            </li>
                        @endif

                        {{-- Tombol Next --}}
                        <li class="pg-item {{ !$projects->hasMorePages() ? 'disabled' : '' }}">
                            @if(!$projects->hasMorePages())
                                <span class="pg-link">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                </span>
                            @else
                                <a class="pg-link" href="{{ $projects->appends(request()->query())->nextPageUrl() }}" aria-label="Selanjutnya">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                </a>
                            @endif
                        </li>

                    </ul>

                </div>
            </div>
            @endif

        </div>
    </div>

</div>

@push('scripts')
<script>
/* ── Live search perumahan ── */
const propSearch = document.getElementById('propSearch');
const propCards  = document.querySelectorAll('#propGrid [data-name]');

// Isi kembali input search dari URL param (agar saat klik halaman, keyword tidak hilang)
const urlParams = new URLSearchParams(window.location.search);
if (propSearch && urlParams.get('search')) {
    propSearch.value = urlParams.get('search');
}

if (propSearch) {
    propSearch.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();

        propCards.forEach(card => {
            const name = card.dataset.name || '';
            const city = card.dataset.city || '';

            if (name.includes(keyword) || city.includes(keyword)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
}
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