@extends('admin.layout.app')

@section('content')

    @if (!($types instanceof \Illuminate\Support\Collection))
        @php
            $types = collect($types);
        @endphp
    @endif

<style>
    /* ============================================================
       HOUSE TYPES INDEX - TemuHunian Admin
       Konsisten: navy #1a2b4a | biru #1a3a7a | hijau #eef4ee
    ============================================================ */

    .ht-wrapper {
        padding: 32px 36px;
        background-color: #f4f7f4;
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Layout sync sidebar */
    .admin-main-content {
        margin-left: 260px;
        transition: margin-left 0.38s cubic-bezier(0.77, 0, 0.18, 1);
        min-height: 100vh;
    }

    html.sb-collapsed .admin-main-content,
    .admin-main-content.sidebar-collapsed {
        margin-left: 72px;
    }

    @media (max-width: 768px) {
        .admin-main-content,
        html.sb-collapsed .admin-main-content,
        .admin-main-content.sidebar-collapsed {
            margin-left: 0 !important;
        }
    }

    /* ── Page Header ── */
    .ht-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .ht-breadcrumb {
        font-size: 12px;
        font-weight: 600;
        color: #8a95a8;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .ht-breadcrumb span { color: #1a3a7a; }

    .ht-title {
        font-size: 26px;
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -0.5px;
        margin: 0;
    }

    .ht-subtitle {
        font-size: 13px;
        color: #8a95a8;
        font-weight: 500;
        margin-top: 4px;
    }

    /* Tombol Tambah */
    .btn-tambah {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #1a3a7a;
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 700;
        padding: 11px 22px;
        border-radius: 12px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .btn-tambah:hover {
        background: #142d61;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(26,58,122,0.28);
    }

    .btn-tambah svg { width: 16px; height: 16px; }

    /* ── Stats strip ── */
    .ht-stats-strip {
        display: flex;
        gap: 14px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .ht-stat-pill {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1.5px solid #eaeff4;
        border-radius: 12px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
        color: #1a2b4a;
    }

    .ht-stat-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #1a3a7a;
        flex-shrink: 0;
    }

    .ht-stat-dot.green  { background: #22c55e; }
    .ht-stat-dot.orange { background: #f97316; }

    .ht-stat-num {
        font-size: 16px;
        font-weight: 800;
        color: #1a3a7a;
        margin-right: 2px;
    }

    .ht-stat-num.green  { color: #16a34a; }
    .ht-stat-num.orange { color: #ea580c; }

    /* ── Search & Filter bar ── */
    .ht-toolbar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .ht-search-wrap {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .ht-search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #8a95a8;
        pointer-events: none;
    }

    .ht-search-input {
        width: 100%;
        height: 42px;
        padding: 0 14px 0 40px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: #1a2b4a;
        background: #ffffff;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .ht-search-input::placeholder { color: #b0b8c8; }

    .ht-search-input:focus {
        border-color: #1a3a7a;
        box-shadow: 0 0 0 3px rgba(26,58,122,0.08);
    }

    /* ── Table Card ── */
    .ht-table-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1.5px solid #eaeff4;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(10,18,45,0.05);
    }

    .ht-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .ht-table thead tr {
        background: #f8fafc;
        border-bottom: 2px solid #eaeff4;
    }

    .ht-table thead th {
        padding: 14px 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: #8a95a8;
        white-space: nowrap;
    }

    .ht-table thead th:first-child { width: 52px; text-align: center; }
    .ht-table thead th:last-child  { text-align: center; }

    .ht-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s ease;
    }

    .ht-table tbody tr:last-child { border-bottom: none; }
    .ht-table tbody tr:hover { background: #f8faff; }

    .ht-table tbody td {
        padding: 15px 20px;
        font-size: 14px;
        color: #1a2b4a;
        vertical-align: middle;
    }

    .ht-table tbody td:first-child {
        text-align: center;
        font-size: 12px;
        font-weight: 700;
        color: #b0b8c8;
        width: 52px;
    }

    /* Perumahan parent */
    .ht-parent-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ht-parent-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: #eef2ff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ht-parent-icon svg {
        width: 16px;
        height: 16px;
        color: #1a3a7a;
    }

    .ht-parent-name {
        font-size: 13px;
        font-weight: 600;
        color: #1a2b4a;
    }

    /* Tipe badge */
    .ht-type-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #16a34a;
        font-size: 12px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 999px;
    }

    .ht-type-badge svg {
        width: 12px;
        height: 12px;
    }

    /* Harga */
    .ht-price-cell {
        font-size: 14px;
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -0.2px;
    }

    .ht-price-cell small {
        font-size: 11px;
        font-weight: 600;
        color: #8a95a8;
        margin-right: 2px;
        letter-spacing: 0;
    }

    /* Aksi */
    .ht-action-cell {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #fff7ed;
        color: #ea580c;
        border: 1.5px solid #fed7aa;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 12px;
        font-weight: 700;
        padding: 7px 14px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .btn-edit:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
        transform: translateY(-1px);
    }

    .btn-edit svg { width: 13px; height: 13px; }

    .btn-hapus {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #fef2f2;
        color: #dc2626;
        border: 1.5px solid #fecaca;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 12px;
        font-weight: 700;
        padding: 7px 14px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .btn-hapus:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
        transform: translateY(-1px);
    }

    .btn-hapus svg { width: 13px; height: 13px; }

    /* Empty state */
    .ht-empty {
        text-align: center;
        padding: 72px 20px;
        color: #b0b8c8;
    }

    .ht-empty-icon {
        width: 64px;
        height: 64px;
        background: #f1f5f9;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }

    .ht-empty-icon svg {
        width: 32px;
        height: 32px;
        color: #c8d0dc;
    }

    .ht-empty-title {
        font-size: 15px;
        font-weight: 700;
        color: #8a95a8;
        margin-bottom: 6px;
    }

    .ht-empty-sub {
        font-size: 13px;
        color: #b0b8c8;
        margin-bottom: 20px;
    }

    /* Animasi */
    .ht-animate {
        animation: htFadeUp 0.4s ease both;
    }

    .ht-animate:nth-child(1) { animation-delay: 0.04s; }
    .ht-animate:nth-child(2) { animation-delay: 0.08s; }
    .ht-animate:nth-child(3) { animation-delay: 0.12s; }
    .ht-animate:nth-child(4) { animation-delay: 0.16s; }

    @keyframes htFadeUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .ht-wrapper { padding: 20px 16px; }
        .ht-table thead th:nth-child(2),
        .ht-table tbody td:nth-child(2) { display: none; }
    }
</style>

<div class="admin-main-content">
<div class="ht-wrapper">

    {{-- ── Page Header ── --}}
    <div class="ht-header ht-animate">
        <div>
            <p class="ht-breadcrumb">Admin / <span>House Types</span></p>
            <h1 class="ht-title">House Types</h1>
            <p class="ht-subtitle">Kelola seluruh tipe unit dan harga pada setiap perumahan.</p>
        </div>
        <a href="/admin/house-types/create" class="btn-tambah">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                 stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Tipe Rumah
        </a>
    </div>

    {{-- ── Stats Strip ── --}}
    <div class="ht-stats-strip ht-animate">
        <div class="ht-stat-pill">
            <span class="ht-stat-dot"></span>
            <span class="ht-stat-num">{{ $types->count() }}</span>
            Total Tipe
        </div>
        @php
            $minPrice = $types->min('price');
            $maxPrice = $types->max('price');
        @endphp
        @if($types->count() > 0)
        <div class="ht-stat-pill">
            <span class="ht-stat-dot green"></span>
            <span class="ht-stat-num green">{{ $types->count() }}</span>
            Unit Aktif
        </div>
        <div class="ht-stat-pill" style="gap:6px;">
            <span class="ht-stat-dot orange"></span>
            <span style="font-size:12px; color:#ea580c; font-weight:700;">
                Rp {{ number_format($minPrice) }} – Rp {{ number_format($maxPrice) }}
            </span>
            <span style="font-size:12px; color:#8a95a8;">Range Harga</span>
        </div>
        @endif
    </div>

    {{-- ── Search Bar ── --}}
    <div class="ht-toolbar ht-animate">
        <div class="ht-search-wrap">
            <svg class="ht-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" class="ht-search-input" id="htSearch"
                   placeholder="Cari berdasarkan perumahan, tipe, atau harga...">
        </div>
    </div>

    {{-- ── Table Card ── --}}
    <div class="ht-table-card ht-animate">
        <table class="ht-table" id="htTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Perumahan</th>
                    <th>Tipe Rumah</th>
                    <th>Harga</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="htTableBody">
                @forelse($types as $type)
                <tr class="ht-tr">

                    {{-- No --}}
                    <td>{{ $loop->iteration }}</td>

                    {{-- Perumahan --}}
                    <td>
                        <div class="ht-parent-cell">
                            <div class="ht-parent-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                                    <path d="M9 21V12h6v9"/>
                                </svg>
                            </div>
                            <span class="ht-parent-name">{{ $type->housing->name }}</span>
                        </div>
                    </td>

                    {{-- Tipe --}}
                    <td>
                        <span class="ht-type-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/>
                            </svg>
                            {{ $type->name }}
                        </span>
                    </td>

                    {{-- Harga --}}
                    <td>
                        <span class="ht-price-cell">
                            <small>Rp</small>{{ number_format($type->price) }}
                        </span>
                    </td>

                    {{-- Gambar --}}
                    <td>
                        @if($type->image)
                            <img src="{{ asset('storage/'.$type->image) }}" width="60" class="hp-thumb" alt="Gambar Tipe Rumah">
                        @else
                            <span class="hp-dev-badge" style="background:#f1f5f9; color:#8a95a8;">No Image</span>
                        @endif
                    </td>

                    {{-- Aksi --}}
                    <td>
                        <div class="ht-action-cell">
                            <a href="/admin/house-types/edit/{{ $type->id }}" class="btn-edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                                Edit
                            </a>
                            <a href="/admin/house-types/delete/{{ $type->id }}" class="btn-hapus"
                               onclick="return confirm('Yakin ingin menghapus tipe rumah ini?')">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                                    <path d="M10 11v6M14 11v6"/>
                                    <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                                </svg>
                                Hapus
                            </a>
                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding:0; border:none;">
                        <div class="ht-empty">
                            <div class="ht-empty-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/>
                                </svg>
                            </div>
                            <p class="ht-empty-title">Belum ada tipe rumah</p>
                            <p class="ht-empty-sub">Tambahkan tipe unit pertama untuk perumahan Anda.</p>
                            <a href="/admin/house-types/create" class="btn-tambah"
                               style="margin: 0 auto; display: inline-flex;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"/>
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                </svg>
                                Tambah Sekarang
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</div>{{-- .admin-main-content --}}

<script>
/* ── Live search ── */
const htSearch = document.getElementById('htSearch');
const htRows   = document.querySelectorAll('.ht-tr');

if (htSearch) {
    htSearch.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        htRows.forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
}
</script>

@endsection