@extends('admin.layout.app')

@section('content')

<style>
    /* ============================================================
       HOUSING PROJECTS - TemuHunian Admin
       Konsisten: navy #1a2b4a | biru #1a3a7a | hijau #eef4ee
    ============================================================ */

    /*
    ── LAYOUT SYNC: margin-left mengikuti state sidebar.
       Sidebar JS menambahkan class 'sb-collapsed' ke <html>
       sehingga langsung berlaku di semua halaman tanpa delay.
    ── */
    .admin-main-content {
        margin-left: 260px; /* = --sidebar-w */
        transition: margin-left 0.38s cubic-bezier(0.77, 0, 0.18, 1);
        min-height: 100vh;
    }

    html.sb-collapsed .admin-main-content,
    .admin-main-content.sidebar-collapsed {
        margin-left: 72px; /* = --sidebar-w-mini */
    }

    @media (max-width: 768px) {
        .admin-main-content,
        html.sb-collapsed .admin-main-content,
        .admin-main-content.sidebar-collapsed {
            margin-left: 0 !important;
        }
    }

    .hp-wrapper {
        padding: 32px 36px;
        background-color: #f4f7f4;
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', sans-serif;
        /* Kunci: cegah konten meluber ke luar wrapper */
        overflow-x: hidden;
        max-width: 100%;
    }

    /* ── Page Header ── */
    .hp-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .hp-header-left {}

    .hp-breadcrumb {
        font-size: 12px;
        font-weight: 600;
        color: #8a95a8;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .hp-breadcrumb span { color: #1a3a7a; }

    .hp-title {
        font-size: 26px;
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -0.5px;
        margin: 0;
    }

    .hp-subtitle {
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
    .hp-stats-strip {
        display: flex;
        gap: 14px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .hp-stat-pill {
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

    .hp-stat-pill-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #1a3a7a;
        flex-shrink: 0;
    }

    .hp-stat-pill-dot.green  { background: #22c55e; }
    .hp-stat-pill-dot.orange { background: #f97316; }

    .hp-stat-pill-num {
        font-size: 16px;
        font-weight: 800;
        color: #1a3a7a;
        margin-right: 2px;
    }

    /* ── Search & Filter bar ── */
    .hp-toolbar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .hp-search-wrap {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .hp-search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #8a95a8;
        pointer-events: none;
    }

    .hp-search-input {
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

    .hp-search-input::placeholder { color: #b0b8c8; }
    .hp-search-input:focus {
        border-color: #1a3a7a;
        box-shadow: 0 0 0 3px rgba(26,58,122,0.08);
    }

    /* ── Table Card ── */
    .hp-table-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1.5px solid #eaeff4;
        /* overflow-x di sini saja — hanya tabel yang scroll, bukan halaman */
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(10,18,45,0.05);
    }

    /* Wrapper scroll khusus di dalam card agar border-radius tetap terlihat */
    .hp-table-scroll {
        overflow-x: auto;
        width: 100%;
        /* Scrollbar custom yang lebih tipis dan elegan */
        scrollbar-width: thin;
        scrollbar-color: #d0daf0 transparent;
    }

    .hp-table-scroll::-webkit-scrollbar {
        height: 5px;
    }

    .hp-table-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .hp-table-scroll::-webkit-scrollbar-thumb {
        background: #d0daf0;
        border-radius: 99px;
    }

    .hp-table-scroll::-webkit-scrollbar-thumb:hover {
        background: #1a3a7a;
    }

    .hp-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Plus Jakarta Sans', sans-serif;
        min-width: 800px;
    }

    /* Header tabel */
    .hp-table thead tr {
        background: #f8fafc;
        border-bottom: 2px solid #eaeff4;
    }

    .hp-table thead th {
        padding: 14px 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: #8a95a8;
        white-space: nowrap;
    }

    .hp-table thead th:first-child { width: 52px; text-align: center; }
    .hp-table thead th:last-child  { text-align: center; }

    /* Body baris */
    .hp-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s ease;
    }

    .hp-table tbody tr:last-child { border-bottom: none; }

    .hp-table tbody tr:hover { background: #f8faff; }

    .hp-table tbody td {
        padding: 16px 20px;
        font-size: 14px;
        color: #1a2b4a;
        vertical-align: middle;
    }

    .hp-table tbody td:first-child {
        text-align: center;
        font-size: 12px;
        font-weight: 700;
        color: #b0b8c8;
        width: 52px;
    }

    /* Nama perumahan */
    .hp-name-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .hp-name-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #eef2ff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .hp-name-icon svg {
        width: 18px;
        height: 18px;
        color: #1a3a7a;
    }

    .hp-name-text {
        font-size: 14px;
        font-weight: 700;
        color: #1a2b4a;
        line-height: 1.3;
    }

    /* Lokasi */
    .hp-location-cell {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #6b7a94;
        font-size: 13px;
        font-weight: 500;
    }

    .hp-location-cell svg {
        width: 14px;
        height: 14px;
        color: #8a95a8;
        flex-shrink: 0;
    }

    /* Developer badge */
    .hp-dev-badge {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        background: #eef2ff;
        color: #1a3a7a;
        padding: 4px 12px;
        border-radius: 999px;
    }

    /* Status badge */
    .hp-status-badge {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 999px;
        text-transform: capitalize;
    }

    .hp-status-available {
        background: #dcfce7;
        color: #166534;
    }

    .hp-status-sold {
        background: #fee2e2;
        color: #991b1b;
    }

    .hp-status-preorder {
        background: #fff3e3;
        color: #b45309;
    }

    /* Harga range */
    .hp-price-range {
        font-weight: 600;
        color: #1a3a7a;
        white-space: nowrap;
    }

    /* Gambar thumbnail */
    .hp-thumb {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #eaeff4;
        background: #f8fafc;
    }

    /* Aksi */
    .hp-action-cell {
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
        transition: background 0.2s ease, border-color 0.2s ease, transform 0.15s ease;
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
        transition: background 0.2s ease, border-color 0.2s ease, transform 0.15s ease;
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
    .hp-empty {
        text-align: center;
        padding: 72px 20px;
        color: #b0b8c8;
    }

    .hp-empty-icon {
        width: 64px;
        height: 64px;
        background: #f1f5f9;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }

    .hp-empty-icon svg {
        width: 32px;
        height: 32px;
        color: #c8d0dc;
    }

    .hp-empty-title {
        font-size: 15px;
        font-weight: 700;
        color: #8a95a8;
        margin-bottom: 6px;
    }

    .hp-empty-sub {
        font-size: 13px;
        font-weight: 400;
        color: #b0b8c8;
        margin-bottom: 20px;
    }

    /* Animasi */
    .hp-animate {
        animation: hpFadeUp 0.4s ease both;
    }

    .hp-animate:nth-child(1) { animation-delay: 0.04s; }
    .hp-animate:nth-child(2) { animation-delay: 0.08s; }
    .hp-animate:nth-child(3) { animation-delay: 0.12s; }
    .hp-animate:nth-child(4) { animation-delay: 0.16s; }

    @keyframes hpFadeUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .hp-wrapper { padding: 20px 16px; }
    }
</style>

<div class="admin-main-content">
<div class="hp-wrapper">

    {{-- ── Page Header ── --}}
    <div class="hp-header hp-animate">
        <div class="hp-header-left">
            <p class="hp-breadcrumb">Admin / <span>Housing Projects</span></p>
            <h1 class="hp-title">Housing Projects</h1>
            <p class="hp-subtitle">Kelola seluruh data perumahan yang tersedia di platform.</p>
        </div>
        <a href="/admin/housing/create" class="btn-tambah">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                 stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Perumahan
        </a>
    </div>

    {{-- ── Stats Strip ── --}}
    <div class="hp-stats-strip hp-animate">
        <div class="hp-stat-pill">
            <span class="hp-stat-pill-dot"></span>
            <span class="hp-stat-pill-num">{{ $housings->count() }}</span>
            Total Perumahan
        </div>
        <div class="hp-stat-pill">
            <span class="hp-stat-pill-dot green"></span>
            <span class="hp-stat-pill-num" style="color:#16a34a;">{{ $housings->count() }}</span>
            Aktif
        </div>
    </div>

    {{-- ── Search Bar ── --}}
    <div class="hp-toolbar hp-animate">
        <div class="hp-search-wrap">
            <svg class="hp-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" class="hp-search-input" id="hpSearch"
                   placeholder="Cari berdasarkan nama, lokasi, atau developer...">
        </div>
    </div>

    {{-- ── Table Card ── --}}
    <div class="hp-table-card hp-animate">
        <div class="hp-table-scroll">
        <table class="hp-table" id="hpTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Perumahan</th>
                    <th>Lokasi</th>
                    <th>Kota</th>
                    <th>Developer</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="hpTableBody">
                @forelse($housings as $housing)
                <tr class="hp-tr">
                    {{-- No --}}
                    <td>{{ $loop->iteration }}</td>

                    {{-- Nama --}}
                    <td>
                        <div class="hp-name-cell">
                            <div class="hp-name-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                                    <path d="M9 21V12h6v9"/>
                                </svg>
                            </div>
                            <span class="hp-name-text">{{ $housing->name }}</span>
                        </div>
                    </td>

                    {{-- Lokasi --}}
                    <td>
                        <div class="hp-location-cell">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                                <circle cx="12" cy="9" r="2.5"/>
                            </svg>
                            {{ $housing->location }}
                        </div>
                    </td>

                    {{-- Kota --}}
                    <td>{{ $housing->city ?? '-' }}</td>

                    {{-- Developer --}}
                    <td>
                        <span class="hp-dev-badge">{{ $housing->developer }}</span>
                    </td>

                    {{-- Harga --}}
                    <td>
                        <span class="hp-price-range">
                            {{ number_format($housing->price_start ?? 0, 0, ',', '.') }} - {{ number_format($housing->price_end ?? 0, 0, ',', '.') }}
                        </span>
                    </td>

                    {{-- Status --}}
                    <td>
                        @php
                            $statusClass = '';
                            if($housing->status == 'available') $statusClass = 'hp-status-available';
                            elseif($housing->status == 'sold') $statusClass = 'hp-status-sold';
                            elseif($housing->status == 'preorder') $statusClass = 'hp-status-preorder';
                        @endphp
                        <span class="hp-status-badge {{ $statusClass }}">
                            {{ $housing->status ?? '-' }}
                        </span>
                    </td>

                    {{-- Gambar --}}
                    <td>
                        @if($housing->image)
                            <img src="{{ asset('storage/'.$housing->image) }}" width="60" class="hp-thumb" alt="Gambar Perumahan">
                        @else
                            <span class="hp-dev-badge" style="background:#f1f5f9; color:#8a95a8;">No Image</span>
                        @endif
                    </td>

                    {{-- Aksi --}}
                    <td>
                        <div class="hp-action-cell">
                            <a href="/admin/housing/edit/{{ $housing->id }}" class="btn-edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                                Edit
                            </a>
                            <a href="/admin/housing/delete/{{ $housing->id }}" class="btn-hapus"
                               onclick="return confirm('Yakin ingin menghapus perumahan ini?')">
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
                    <td colspan="9" style="padding:0; border:none;">
                        <div class="hp-empty">
                            <div class="hp-empty-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                                    <path d="M9 21V12h6v9"/>
                                </svg>
                            </div>
                            <p class="hp-empty-title">Belum ada data perumahan</p>
                            <p class="hp-empty-sub">Mulai tambahkan perumahan pertama Anda.</p>
                            <a href="/admin/housing/create" class="btn-tambah" style="margin:0 auto; display:inline-flex;">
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
        </div>{{-- .hp-table-scroll --}}
    </div>

</div>
</div>{{-- .admin-main-content --}}

<script>
/* ── Live search tabel ── */
const searchInput = document.getElementById('hpSearch');
const tableRows   = document.querySelectorAll('.hp-tr');

if (searchInput) {
    searchInput.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        tableRows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });
}
</script>

@endsection