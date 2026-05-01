@extends('admin.layout.app')

@section('content')

<style>
    /* ============================================================
       BOOKING DETAIL - TemuHunian Admin
    ============================================================ */
    .bd-wrapper { padding:32px 36px; background-color:#f4f7f4; min-height:100vh; font-family:'Plus Jakarta Sans',sans-serif; overflow-x:hidden; }
    .admin-main-content { margin-left:260px; transition:margin-left 0.38s cubic-bezier(0.77,0,0.18,1); min-height:100vh; }
    html.sb-collapsed .admin-main-content, .admin-main-content.sidebar-collapsed { margin-left:72px; }
    @media(max-width:768px){ .admin-main-content,html.sb-collapsed .admin-main-content,.admin-main-content.sidebar-collapsed{margin-left:0!important;} .bd-wrapper{padding:20px 16px;} .bd-layout{grid-template-columns:1fr!important;} }

    /* ── Header ── */
    .bd-header { display:flex; align-items:center; gap:16px; margin-bottom:32px; }
    .bd-back-btn { width:40px; height:40px; border-radius:11px; background:#fff; border:1.5px solid #e2e8f0; display:flex; align-items:center; justify-content:center; text-decoration:none; transition:all .2s; flex-shrink:0; }
    .bd-back-btn:hover { background:#1a3a7a; border-color:#1a3a7a; transform:translateX(-2px); }
    .bd-back-btn svg { width:18px; height:18px; color:#1a2b4a; transition:color .2s; }
    .bd-back-btn:hover svg { color:#fff; }
    .bd-breadcrumb { font-size:12px; font-weight:600; color:#8a95a8; letter-spacing:.4px; text-transform:uppercase; margin-bottom:3px; }
    .bd-breadcrumb span { color:#1a3a7a; }
    .bd-title { font-size:24px; font-weight:800; color:#1a2b4a; letter-spacing:-.5px; margin:0; }

    /* Kode booking badge besar di header */
    .bd-code-badge {
        display:inline-flex; align-items:center; gap:8px;
        background:#1a3a7a; color:#fff;
        font-size:14px; font-weight:800;
        font-family:'Courier New',monospace;
        letter-spacing:1px;
        padding:7px 18px; border-radius:10px;
        margin-top:6px;
    }

    .bd-code-badge svg { width:15px; height:15px; }

    /* ── Layout 2 kolom ── */
    .bd-layout { display:grid; grid-template-columns:1fr 300px; gap:24px; align-items:start; }

    /* ── Card ── */
    .bd-card { background:#fff; border-radius:18px; border:1.5px solid #eaeff4; padding:28px 30px; box-shadow:0 4px 20px rgba(10,18,45,.05); margin-bottom:20px; }
    .bd-card-title { font-size:14px; font-weight:700; color:#1a2b4a; margin-bottom:20px; padding-bottom:14px; border-bottom:1.5px solid #f1f5f9; display:flex; align-items:center; gap:8px; }
    .bd-card-dot { width:7px; height:7px; border-radius:50%; background:#1a3a7a; flex-shrink:0; }

    /* Info row */
    .bd-info-row { display:flex; align-items:flex-start; gap:14px; padding:13px 0; border-bottom:1px solid #f8fafc; }
    .bd-info-row:last-child { border-bottom:none; }
    .bd-info-icon { width:34px; height:34px; border-radius:9px; background:#eef2ff; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .bd-info-icon svg { width:16px; height:16px; color:#1a3a7a; }
    .bd-info-label { font-size:11px; color:#8a95a8; font-weight:600; margin-bottom:2px; text-transform:uppercase; letter-spacing:.3px; }
    .bd-info-value { font-size:14px; color:#1a2b4a; font-weight:600; }

    /* Catatan */
    .bd-notes-box { background:#f8fafc; border-radius:10px; padding:14px 16px; font-size:14px; color:#4a5568; font-weight:400; line-height:1.7; }

    /* ── Status card (kanan) ── */
    .bd-status-card { background:#fff; border-radius:18px; border:1.5px solid #eaeff4; padding:28px; box-shadow:0 4px 20px rgba(10,18,45,.05); position:sticky; top:92px; }
    .bd-status-title { font-size:15px; font-weight:800; color:#1a2b4a; margin-bottom:20px; padding-bottom:14px; border-bottom:1.5px solid #f1f5f9; display:flex; align-items:center; gap:8px; }

    /* Status indicator besar */
    .bd-status-display {
        text-align:center;
        padding:20px;
        border-radius:14px;
        margin-bottom:24px;
    }

    .bd-status-display.pending   { background:#fff7ed; border:1.5px solid #fed7aa; }
    .bd-status-display.confirmed { background:#f0fdf4; border:1.5px solid #bbf7d0; }
    .bd-status-display.cancelled { background:#fef2f2; border:1.5px solid #fecaca; }

    .bd-status-icon {
        width:52px; height:52px;
        border-radius:50%;
        display:flex; align-items:center; justify-content:center;
        margin:0 auto 12px;
    }

    .bd-status-icon svg { width:26px; height:26px; }

    .bd-status-display.pending   .bd-status-icon { background:#fed7aa; }
    .bd-status-display.confirmed .bd-status-icon { background:#bbf7d0; }
    .bd-status-display.cancelled .bd-status-icon { background:#fecaca; }

    .bd-status-display.pending   .bd-status-icon svg { color:#ea580c; }
    .bd-status-display.confirmed .bd-status-icon svg { color:#16a34a; }
    .bd-status-display.cancelled .bd-status-icon svg { color:#dc2626; }

    .bd-status-text { font-size:16px; font-weight:800; }
    .bd-status-display.pending   .bd-status-text { color:#ea580c; }
    .bd-status-display.confirmed .bd-status-text { color:#16a34a; }
    .bd-status-display.cancelled .bd-status-text { color:#dc2626; }

    .bd-status-sub { font-size:12px; font-weight:500; margin-top:4px; }
    .bd-status-display.pending   .bd-status-sub { color:#9a3412; }
    .bd-status-display.confirmed .bd-status-sub { color:#166534; }
    .bd-status-display.cancelled .bd-status-sub { color:#991b1b; }

    /* Tombol aksi */
    .btn-bd-confirm {
        display:flex; align-items:center; justify-content:center; gap:8px;
        width:100%; height:46px;
        background:#22c55e; color:#fff;
        border:none; border-radius:11px;
        font-family:'Plus Jakarta Sans',sans-serif; font-size:14px; font-weight:700;
        text-decoration:none; cursor:pointer;
        transition:background .2s, transform .15s, box-shadow .2s;
        margin-bottom:10px;
    }

    .btn-bd-confirm:hover { background:#16a34a; color:#fff; transform:translateY(-2px); box-shadow:0 8px 20px rgba(34,197,94,.28); }
    .btn-bd-confirm svg { width:16px; height:16px; }

    .btn-bd-cancel {
        display:flex; align-items:center; justify-content:center; gap:8px;
        width:100%; height:46px;
        background:#fef2f2; color:#dc2626;
        border:1.5px solid #fecaca; border-radius:11px;
        font-family:'Plus Jakarta Sans',sans-serif; font-size:14px; font-weight:700;
        text-decoration:none; cursor:pointer;
        transition:background .2s, border-color .2s, transform .15s;
    }

    .btn-bd-cancel:hover { background:#dc2626; color:#fff; border-color:#dc2626; transform:translateY(-2px); }
    .btn-bd-cancel svg { width:16px; height:16px; }

    .bd-action-divider { height:1px; background:#f1f5f9; margin:20px 0; }

    /* Kontak cepat */
    .bd-contact-row { display:flex; align-items:center; gap:10px; font-size:13px; color:#6b7a94; font-weight:500; margin-bottom:10px; }
    .bd-contact-row:last-child { margin-bottom:0; }
    .bd-contact-row svg { width:15px; height:15px; color:#1a3a7a; flex-shrink:0; }
    .bd-contact-row a { color:#1a3a7a; text-decoration:none; font-weight:600; }
    .bd-contact-row a:hover { text-decoration:underline; }

    /* Animasi */
    .bd-animate { animation:bdFadeUp .4s ease both; }
    .bd-animate:nth-child(1){animation-delay:.04s;}
    .bd-animate:nth-child(2){animation-delay:.09s;}
    .bd-animate:nth-child(3){animation-delay:.14s;}
    @keyframes bdFadeUp{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);}}
</style>

<div class="admin-main-content">
<div class="bd-wrapper">

    {{-- Header ── --}}
    <div class="bd-header bd-animate">
        <a href="{{ route('admin.bookings.index') }}" class="bd-back-btn" title="Kembali">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div>
            <p class="bd-breadcrumb">Admin / Booking Schedule / <span>Detail</span></p>
            <h1 class="bd-title">Detail Booking</h1>
            <span class="bd-code-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                {{ $booking->booking_code }}
            </span>
        </div>
    </div>

    {{-- Layout ── --}}
    <div class="bd-layout">

        {{-- Kolom Kiri: Info Detail ── --}}
        <div class="bd-animate">

            {{-- Data Pengunjung --}}
            <div class="bd-card">
                <div class="bd-card-title">
                    <span class="bd-card-dot"></span>
                    Data Pengunjung
                </div>

                <div class="bd-info-row">
                    <div class="bd-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
                    <div><p class="bd-info-label">Nama</p><p class="bd-info-value">{{ $booking->visitor_name }}</p></div>
                </div>

                <div class="bd-info-row">
                    <div class="bd-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg></div>
                    <div>
                        <p class="bd-info-label">No. WhatsApp</p>
                        <p class="bd-info-value">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$booking->visitor_phone) }}"
                               target="_blank" style="color:#1a3a7a;text-decoration:none;font-weight:700;">
                                {{ $booking->visitor_phone }}
                            </a>
                        </p>
                    </div>
                </div>

                @if($booking->visitor_email)
                <div class="bd-info-row">
                    <div class="bd-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
                    <div><p class="bd-info-label">Email</p><p class="bd-info-value">{{ $booking->visitor_email }}</p></div>
                </div>
                @endif
            </div>

            {{-- Informasi Properti --}}
            <div class="bd-card">
                <div class="bd-card-title">
                    <span class="bd-card-dot" style="background:#22c55e;"></span>
                    Informasi Properti
                </div>

                <div class="bd-info-row">
                    <div class="bd-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/><path d="M9 21V12h6v9"/></svg></div>
                    <div><p class="bd-info-label">Perumahan</p><p class="bd-info-value">{{ $booking->housingProject->name }}</p></div>
                </div>

                <div class="bd-info-row">
                    <div class="bd-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/></svg></div>
                    <div><p class="bd-info-label">Tipe Rumah</p><p class="bd-info-value">{{ $booking->houseType->name }}</p></div>
                </div>

                <div class="bd-info-row">
                    <div class="bd-info-icon" style="background:#fff7ed;"><svg viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg></div>
                    <div><p class="bd-info-label">Harga</p><p class="bd-info-value" style="color:#ea580c;">Rp {{ number_format($booking->houseType->price) }}</p></div>
                </div>
            </div>

            {{-- Jadwal --}}
            <div class="bd-card">
                <div class="bd-card-title">
                    <span class="bd-card-dot" style="background:#f97316;"></span>
                    Jadwal Kunjungan
                </div>

                <div class="bd-info-row">
                    <div class="bd-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
                    <div><p class="bd-info-label">Tanggal</p><p class="bd-info-value">{{ \Carbon\Carbon::parse($booking->schedule_date)->format('l, d F Y') }}</p></div>
                </div>

                <div class="bd-info-row">
                    <div class="bd-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                    <div><p class="bd-info-label">Jam</p><p class="bd-info-value">{{ \Carbon\Carbon::parse($booking->schedule_time)->format('H:i') }} WIB</p></div>
                </div>

                @if($booking->notes)
                <div style="margin-top:16px;">
                    <p class="bd-info-label" style="margin-bottom:8px;">Catatan dari Pengunjung</p>
                    <div class="bd-notes-box">{{ $booking->notes }}</div>
                </div>
                @endif
            </div>

        </div>

        {{-- Kolom Kanan: Status & Aksi ── --}}
        <div class="bd-animate" style="animation-delay:.09s;">
            <div class="bd-status-card">
                <div class="bd-status-title">
                    <span class="bd-card-dot" style="@if($booking->status=='confirmed') background:#22c55e; @elseif($booking->status=='cancelled') background:#ef4444; @else background:#f97316; @endif"></span>
                    Status Booking
                </div>

                {{-- Status display besar ── --}}
                <div class="bd-status-display {{ $booking->status }}">
                    <div class="bd-status-icon">
                        @if($booking->status == 'confirmed')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        @elseif($booking->status == 'cancelled')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        @endif
                    </div>
                    <p class="bd-status-text">{{ ucfirst($booking->status) }}</p>
                    <p class="bd-status-sub">
                        @if($booking->status == 'confirmed') Booking telah dikonfirmasi
                        @elseif($booking->status == 'cancelled') Booking dibatalkan
                        @else Menunggu konfirmasi admin
                        @endif
                    </p>
                </div>

                {{-- Tombol Confirm & Cancel ── --}}
                @if($booking->status != 'confirmed')
                <a href="/admin/booking/{{ $booking->id }}/status/confirmed" class="btn-bd-confirm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Konfirmasi Booking
                </a>
                @endif

                @if($booking->status != 'cancelled')
                <a href="/admin/booking/{{ $booking->id }}/status/cancelled" class="btn-bd-cancel"
                   onclick="return confirm('Yakin ingin membatalkan booking ini?')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    Batalkan Booking
                </a>
                @endif

                <div class="bd-action-divider"></div>

                {{-- Kontak cepat ── --}}
                <p style="font-size:12px;font-weight:700;color:#8a95a8;letter-spacing:.4px;text-transform:uppercase;margin-bottom:12px;">Hubungi Pengunjung</p>

                <div class="bd-contact-row">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$booking->visitor_phone) }}" target="_blank">
                        {{ $booking->visitor_phone }}
                    </a>
                </div>

                @if($booking->visitor_email)
                <div class="bd-contact-row">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <a href="mailto:{{ $booking->visitor_email }}">{{ $booking->visitor_email }}</a>
                </div>
                @endif

            </div>
        </div>

    </div>

</div>
</div>{{-- .admin-main-content --}}

@endsection