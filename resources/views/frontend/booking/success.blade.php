@extends('layouts.app')

@section('content')

@push('styles')
<style>
    .success-page {
        background: #f4f7f4;
        font-family: 'Plus Jakarta Sans', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 16px;
    }

    .success-wrap {
        width: 100%;
        max-width: 540px;
    }

    /* Konfeti animasi lingkaran */
    .success-icon-wrap {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 28px;
        box-shadow: 0 12px 36px rgba(34, 197, 94, 0.32);
        animation: successPop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }

    .success-icon-wrap svg { width: 44px; height: 44px; color: #ffffff; }

    @keyframes successPop {
        from { opacity:0; transform:scale(0.5); }
        to   { opacity:1; transform:scale(1); }
    }

    .success-card {
        background: #ffffff;
        border-radius: 24px;
        border: 1.5px solid #eaeff4;
        padding: 44px 40px 40px;
        box-shadow: 0 8px 40px rgba(10,18,45,0.09);
        text-align: center;
        animation: successSlide 0.45s ease 0.1s both;
    }

    @keyframes successSlide {
        from { opacity:0; transform:translateY(20px); }
        to   { opacity:1; transform:translateY(0); }
    }

    .success-title {
        font-size: 26px;
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -0.5px;
        margin-bottom: 8px;
    }

    .success-sub {
        font-size: 15px;
        color: #8a95a8;
        font-weight: 400;
        margin-bottom: 32px;
        line-height: 1.6;
    }

    /* Kode Booking box */
    .booking-code-box {
        background: linear-gradient(135deg, #1a2b4a, #1a3a7a);
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }

    .booking-code-box::before {
        content: '';
        position: absolute;
        top: -20px; right: -20px;
        width: 80px; height: 80px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,0.08);
    }

    .booking-code-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.6);
        margin-bottom: 8px;
    }

    .booking-code-value {
        font-size: 32px;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: 2px;
        font-family: 'Courier New', monospace;
        margin-bottom: 6px;
    }

    .booking-code-hint {
        font-size: 12px;
        color: rgba(255,255,255,0.5);
        font-weight: 500;
    }

    /* Status badge */
    .success-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        padding: 8px 18px;
        border-radius: 999px;
        margin-bottom: 32px;
    }

    .status-pending  { background: #fff7ed; color: #ea580c; border: 1.5px solid #fed7aa; }
    .status-confirmed { background: #f0fdf4; color: #16a34a; border: 1.5px solid #bbf7d0; }
    .status-cancelled { background: #fef2f2; color: #dc2626; border: 1.5px solid #fecaca; }

    .success-status svg { width: 14px; height: 14px; }

    /* Divider */
    .success-divider {
        height: 1px;
        background: #f1f5f9;
        margin: 28px 0;
    }

    /* Info note */
    .success-note {
        background: #eef2ff;
        border: 1.5px solid #c7d2fe;
        border-radius: 12px;
        padding: 14px 16px;
        text-align: left;
        margin-bottom: 28px;
    }

    .success-note-title {
        font-size: 12px;
        font-weight: 700;
        color: #1a3a7a;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .success-note-title svg { width: 13px; height: 13px; }

    .success-note p {
        font-size: 12px;
        color: #4a5568;
        font-weight: 500;
        margin: 0;
        line-height: 1.6;
    }

    /* ── Tombol: layout 2 baris
       Baris 1: Home (penuh) — tombol utama / CTA
       Baris 2: Cek Status + Download PDF — tombol sekunder berdampingan
    ── */
    .success-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* Baris sekunder: 2 tombol berdampingan */
    .success-actions-row {
        display: flex;
        gap: 10px;
    }

    /* Base style semua tombol */
    .btn-success-home,
    .btn-success-check,
    .btn-success-download {
        height: 50px;
        border-radius: 12px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.2s, border-color 0.2s, color 0.2s, transform 0.15s, box-shadow 0.2s;
        white-space: nowrap;
        cursor: pointer;
        border: none;
    }

    /* Tombol 1 — Home: lebar penuh, paling menonjol */
    .btn-success-home {
        width: 100%;
        background: #1a3a7a;
        color: #ffffff;
        font-size: 15px;
        box-shadow: 0 4px 16px rgba(26,58,122,0.20);
    }

    .btn-success-home:hover {
        background: #142d61;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(26,58,122,0.28);
    }

    /* Tombol 2 — Cek Status: setengah lebar, outline biru */
    .btn-success-check {
        flex: 1;
        background: #eef2ff;
        color: #1a3a7a;
        border: 1.5px solid #c7d2fe;
    }

    .btn-success-check:hover {
        background: #e0e7ff;
        border-color: #1a3a7a;
        color: #1a3a7a;
        transform: translateY(-1px);
    }

    /* Tombol 3 — Download PDF: setengah lebar, outline hijau */
    .btn-success-download {
        flex: 1;
        background: #f0fdf4;
        color: #16a34a;
        border: 1.5px solid #bbf7d0;
    }

    .btn-success-download:hover {
        background: #dcfce7;
        border-color: #16a34a;
        color: #16a34a;
        transform: translateY(-1px);
    }

    .btn-success-home svg,
    .btn-success-check svg,
    .btn-success-download svg { width: 16px; height: 16px; flex-shrink: 0; }

    /* ── Responsive ── */
    @media (max-width: 576px) {
        .success-card { padding: 28px 18px 32px; }
        .booking-code-value { font-size: 22px; letter-spacing: 1px; }
        .success-title { font-size: 22px; }

        /* Tombol: semua full width, vertikal */
        .success-actions-row { flex-direction: column; }
        .btn-success-check,
        .btn-success-download { flex: none; width: 100%; }

        /* Urutan: Home → Cek Status → Download */
        .btn-success-home { font-size: 15px; height: 52px; }
        .btn-success-check,
        .btn-success-download { height: 48px; }
    }

    /* Layar sangat kecil < 360px */
    @media (max-width: 360px) {
        .success-page { padding: 40px 12px; }
        .success-card { padding: 24px 14px 28px; }
        .booking-code-value { font-size: 18px; }
        .success-icon-wrap { width: 72px; height: 72px; }
        .success-icon-wrap svg { width: 34px; height: 34px; }
    }
</style>
@endpush

<div class="success-page">
    <div class="success-wrap">

        {{-- Ikon sukses --}}
        <div class="success-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                 stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>

        <div class="success-card">

            <h2 class="success-title">Booking Berhasil! 🎉</h2>
            <p class="success-sub">
                Jadwal kunjungan Anda telah berhasil dibuat.<br>
                Tim kami akan segera menghubungi Anda untuk konfirmasi.
            </p>

            {{-- Kode Booking --}}
            <div class="booking-code-box">
                <p class="booking-code-label">Kode Booking Anda</p>
                <p class="booking-code-value">{{ $booking->booking_code }}</p>
                <p class="booking-code-hint">Simpan kode ini untuk cek status booking Anda</p>
            </div>

            {{-- Status --}}
            <span class="success-status
                @if($booking->status == 'confirmed') status-confirmed
                @elseif($booking->status == 'cancelled') status-cancelled
                @else status-pending
                @endif">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
                Status: {{ ucfirst($booking->status) }}
            </span>

            {{-- Note --}}
            <div class="success-note">
                <p class="success-note-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    Langkah Selanjutnya
                </p>
                <p>Tim marketing kami akan menghubungi Anda melalui WhatsApp dalam 1×24 jam untuk konfirmasi jadwal kunjungan. Pastikan nomor WhatsApp yang Anda daftarkan aktif.</p>
            </div>

            {{-- Tombol --}}
            <div class="success-actions">

                {{-- Tombol utama: kembali ke home (full width) --}}
                <a href="/" class="btn-success-home">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                        <path d="M9 21V12h6v9"/>
                    </svg>
                    Kembali ke Home
                </a>

                {{-- Tombol sekunder: berdampingan di baris kedua --}}
                <div class="success-actions-row">
                    <a href="{{ route('booking.check.form') }}" class="btn-success-check">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        Cek Status
                    </a>
                    <button type="button" class="btn-success-download" id="downloadStrukBtn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        Download PDF
                    </button>
                </div>

            </div>

        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
document.getElementById('downloadStrukBtn').addEventListener('click', function() {
    // Create PDF content structure
    const pdfContent = `
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Struk Booking - {{ $booking->booking_code }}</title>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
            * { margin:0; padding:0; box-sizing:border-box; }
            body {
                font-family: 'Inter', 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
                background: #f0f4f8;
                padding: 32px 24px;
                min-height: 100vh;
            }
            .page {
                max-width: 480px;
                margin: 0 auto;
            }
            /* ── Header brand ── */
            .pdf-brand {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 24px;
            }
            .pdf-brand-icon {
                width: 36px; height: 36px;
                background: linear-gradient(135deg, #1a2b4a, #1a3a7a);
                border-radius: 10px;
                display: flex; align-items: center; justify-content: center;
            }
            .pdf-brand-icon svg { width:18px; height:18px; color:#fff; }
            .pdf-brand-name {
                font-size: 18px; font-weight: 800; color: #1a2b4a; letter-spacing: -0.3px;
            }
            .pdf-brand-sub { font-size: 11px; color: #8a95a8; font-weight: 500; }
            /* ── Main card ── */
            .pdf-card {
                background: #ffffff;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 8px 32px rgba(10,18,45,0.12);
            }
            /* ── Card header ── */
            .pdf-card-header {
                background: linear-gradient(135deg, #0f1f3d 0%, #1a3a7a 60%, #2563eb 100%);
                padding: 28px 28px 24px;
                position: relative;
                overflow: hidden;
            }
            .pdf-card-header::before {
                content: '';
                position: absolute;
                top: -30px; right: -30px;
                width: 120px; height: 120px;
                border-radius: 50%;
                border: 1px solid rgba(255,255,255,0.08);
            }
            .pdf-card-header::after {
                content: '';
                position: absolute;
                bottom: -20px; left: 20px;
                width: 80px; height: 80px;
                background-image: radial-gradient(circle, rgba(255,255,255,0.12) 1px, transparent 1px);
                background-size: 10px 10px;
            }
            .pdf-header-tag {
                display: inline-block;
                background: rgba(255,255,255,0.15);
                border: 1px solid rgba(255,255,255,0.2);
                border-radius: 999px;
                padding: 4px 12px;
                font-size: 10px;
                font-weight: 700;
                letter-spacing: 0.8px;
                text-transform: uppercase;
                color: rgba(255,255,255,0.85);
                margin-bottom: 14px;
            }
            .pdf-header-title {
                font-size: 22px; font-weight: 900; color: #ffffff;
                letter-spacing: -0.5px; margin-bottom: 4px;
                position: relative; z-index: 1;
            }
            .pdf-header-sub {
                font-size: 13px; color: rgba(255,255,255,0.65);
                font-weight: 500; position: relative; z-index: 1;
            }
            /* ── Kode booking besar ── */
            .pdf-code-section {
                background: rgba(255,255,255,0.08);
                border: 1px solid rgba(255,255,255,0.12);
                border-radius: 14px;
                padding: 16px 20px;
                margin-top: 20px;
                position: relative; z-index: 1;
            }
            .pdf-code-label {
                font-size: 9px; font-weight: 700; letter-spacing: 1.2px;
                text-transform: uppercase; color: rgba(255,255,255,0.55); margin-bottom: 6px;
            }
            .pdf-code-value {
                font-size: 28px; font-weight: 900; color: #ffffff;
                letter-spacing: 3px; font-family: 'Courier New', monospace;
                line-height: 1;
            }
            /* ── Card body ── */
            .pdf-card-body { padding: 24px 28px; }
            /* ── Info grid ── */
            .pdf-info-grid {
                display: grid; gap: 0;
                margin-bottom: 20px;
            }
            .pdf-info-row {
                display: flex;
                align-items: flex-start;
                padding: 11px 0;
                border-bottom: 1px solid #f1f5f9;
            }
            .pdf-info-row:last-child { border-bottom: none; }
            .pdf-info-icon-wrap {
                width: 28px; height: 28px;
                background: #eef2ff;
                border-radius: 8px;
                display: flex; align-items: center; justify-content: center;
                flex-shrink: 0; margin-right: 12px;
            }
            .pdf-info-icon-wrap svg { width:14px; height:14px; color:#1a3a7a; }
            .pdf-info-key {
                font-size: 11px; font-weight: 600; color: #8a95a8;
                margin-bottom: 2px; text-transform: uppercase; letter-spacing: 0.4px;
            }
            .pdf-info-val {
                font-size: 14px; font-weight: 700; color: #1a2b4a;
            }
            /* ── Status section ── */
            .pdf-status-section {
                background: #f8fafc;
                border-radius: 14px;
                padding: 14px 18px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 20px;
            }
            .pdf-status-label {
                font-size: 12px; font-weight: 600; color: #8a95a8; text-transform: uppercase; letter-spacing: 0.5px;
            }
            .pdf-status-badge {
                display: inline-flex; align-items: center; gap: 5px;
                padding: 5px 14px; border-radius: 999px;
                font-size: 12px; font-weight: 700;
            }
            .pdf-status-pending  { background: #fff7ed; color: #ea580c; border: 1px solid #fed7aa; }
            .pdf-status-confirmed { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
            .pdf-status-cancelled { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
            /* ── Admin note ── */
            .pdf-note {
                background: #eef2ff;
                border: 1px solid #c7d2fe;
                border-radius: 12px;
                padding: 14px 16px;
                margin-bottom: 20px;
            }
            .pdf-note-title {
                font-size: 10px; font-weight: 700; color: #1a3a7a;
                text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 6px;
            }
            .pdf-note-text { font-size: 13px; color: #1a2b4a; font-weight: 500; }
            /* ── Disclaimer ── */
            .pdf-disclaimer {
                background: #f8fafc;
                border-radius: 10px;
                padding: 12px 16px;
                text-align: center;
                margin-bottom: 20px;
            }
            .pdf-disclaimer p {
                font-size: 11px; color: #8a95a8; font-weight: 500; line-height: 1.5;
            }
            /* ── Footer ── */
            .pdf-card-footer {
                background: #f8fafc;
                border-top: 1px solid #f1f5f9;
                padding: 16px 28px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            .pdf-footer-brand { font-size: 13px; font-weight: 800; color: #1a2b4a; }
            .pdf-footer-contact { font-size: 11px; color: #8a95a8; font-weight: 500; text-align: right; }
            /* ── Timestamp ── */
            .pdf-timestamp {
                text-align: center; margin-top: 20px;
                font-size: 10px; color: #b0b8c8; font-weight: 500;
            }
        </style>
    </head>
    <body>
        <div class="page">

            {{-- Brand --}}
            <div class="pdf-brand">
                <div class="pdf-brand-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                        <path d="M9 21V12h6v9"/>
                    </svg>
                </div>
                <div>
                    <div class="pdf-brand-name">TemuHunian</div>
                    <div class="pdf-brand-sub">Platform Properti Terpercaya</div>
                </div>
            </div>

            <div class="pdf-card">

                {{-- Header --}}
                <div class="pdf-card-header">
                    <div class="pdf-header-tag">Struk Resmi · Booking Survey</div>
                    <div class="pdf-header-title">Konfirmasi Booking</div>
                    <div class="pdf-header-sub">Jadwal kunjungan survey Anda telah tercatat</div>
                    <div class="pdf-code-section">
                        <div class="pdf-code-label">Kode Booking</div>
                        <div class="pdf-code-value">{{ $booking->booking_code }}</div>
                    </div>
                </div>

                {{-- Body --}}
                <div class="pdf-card-body">

                    {{-- Info detail --}}
                    <div class="pdf-info-grid">
                        <div class="pdf-info-row">
                            <div class="pdf-info-icon-wrap">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </div>
                            <div>
                                <div class="pdf-info-key">Nama Lengkap</div>
                                <div class="pdf-info-val">{{ $booking->visitor_name }}</div>
                            </div>
                        </div>
                        <div class="pdf-info-row">
                            <div class="pdf-info-icon-wrap">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </div>
                            <div>
                                <div class="pdf-info-key">Tanggal Survey</div>
                                <div class="pdf-info-val">{{ $booking->schedule_date }}</div>
                            </div>
                        </div>
                        <div class="pdf-info-row">
                            <div class="pdf-info-icon-wrap">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <div class="pdf-info-key">Jam Survey</div>
                                <div class="pdf-info-val">{{ $booking->schedule_time }} WIB</div>
                            </div>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="pdf-status-section">
                        <span class="pdf-status-label">Status Booking</span>
                        <span class="pdf-status-badge
                            @if($booking->status == 'confirmed') pdf-status-confirmed
                            @elseif($booking->status == 'cancelled') pdf-status-cancelled
                            @else pdf-status-pending
                            @endif">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>

                    @if($booking->admin_note)
                    <div class="pdf-note">
                        <div class="pdf-note-title">Catatan Admin</div>
                        <div class="pdf-note-text">{{ $booking->admin_note }}</div>
                    </div>
                    @endif

                    <div class="pdf-disclaimer">
                        <p>Simpan struk ini sebagai bukti booking survey Anda.<br>
                        Tim kami akan menghubungi Anda via WhatsApp untuk konfirmasi.</p>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="pdf-card-footer">
                    <div class="pdf-footer-brand">TemuHunian</div>
                    <div class="pdf-footer-contact">
                        022-6545-2041<br>temuhunian@gmail.com
                    </div>
                </div>

            </div>

            <div class="pdf-timestamp">
                Dicetak pada: {{ date('d M Y, H:i') }} WIB &nbsp;·&nbsp; TemuHunian © {{ date('Y') }}
            </div>

        </div>
    </body>
    </html>
    `;

    // Configure PDF options
    const opt = {
        margin: [0.5, 0.5, 0.5, 0.5],
        filename: 'struk_booking_{{ $booking->booking_code }}.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, letterRendering: true },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    };

    // Generate PDF
    html2pdf().set(opt).from(pdfContent).save();
});
</script>
@endpush

@endsection