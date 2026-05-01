@extends('layouts.app')

@section('content')

@push('styles')
<style>
    .result-page {
        background: #f4f7f4;
        font-family: 'Plus Jakarta Sans', sans-serif;
        min-height: 100vh;
        padding: 60px 16px;
    }

    .result-wrap {
        max-width: 800px;
        margin: 0 auto;
    }

    .result-card {
        background: #ffffff;
        border-radius: 24px;
        border: 1.5px solid #eaeff4;
        padding: 32px 40px;
        box-shadow: 0 8px 40px rgba(10,18,45,0.09);
    }

    .result-title {
        font-size: 24px;
        font-weight: 800;
        color: #1a2b4a;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid #f1f5f9;
    }

    .info-row {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-label {
        width: 140px;
        font-weight: 600;
        color: #64748b;
        font-size: 14px;
    }

    .info-value {
        flex: 1;
        font-weight: 500;
        color: #1a2b4a;
        font-size: 14px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-pending {
        background: #fff7ed;
        color: #ea580c;
        border: 1.5px solid #fed7aa;
    }

    .status-confirmed {
        background: #f0fdf4;
        color: #16a34a;
        border: 1.5px solid #bbf7d0;
    }

    .status-cancelled {
        background: #fef2f2;
        color: #dc2626;
        border: 1.5px solid #fecaca;
    }

    .admin-note-box {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
    }

    .admin-note-box .label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 6px;
    }

    .admin-note-box .note {
        font-size: 14px;
        color: #1a2b4a;
        margin: 0;
    }

    /* ── Tombol: konsisten dengan success.blade ──
       Baris 1: Kembali (full width)
       Baris 2: Download PDF
    ── */
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 28px;
    }

    .btn-back,
    .btn-download {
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
        width: 100%;
    }

    .btn-back svg, .btn-download svg { width: 16px; height: 16px; flex-shrink: 0; }

    /* Tombol Kembali — outline biru (sekunder) */
    .btn-back {
        background: #eef2ff;
        color: #1a3a7a;
        border: 1.5px solid #c7d2fe;
        font-size: 14px;
    }

    .btn-back:hover {
        background: #e0e7ff;
        border-color: #1a3a7a;
        color: #1a3a7a;
        transform: translateY(-1px);
    }

    /* Tombol Download — biru solid (utama) */
    .btn-download {
        background: #1a3a7a;
        color: #ffffff;
        font-size: 15px;
        box-shadow: 0 4px 16px rgba(26,58,122,0.20);
    }

    .btn-download:hover {
        background: #142d61;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(26,58,122,0.28);
    }

    /* ── Responsive ── */
    @media (max-width: 768px) {
        .result-page { padding: 40px 16px; }
        .result-card { padding: 24px 20px; }
        .result-title { font-size: 20px; margin-bottom: 20px; }
    }

    @media (max-width: 576px) {
        .result-page { padding: 32px 12px; }
        .result-wrap { max-width: 100%; }
        .result-card { padding: 22px 16px; border-radius: 18px; }
        .result-title { font-size: 18px; padding-bottom: 12px; margin-bottom: 16px; }
        .info-row { flex-direction: column; gap: 4px; padding: 10px 0; }
        .info-label { width: 100%; font-size: 11px; text-transform: uppercase; letter-spacing: 0.3px; }
        .info-value { font-size: 14px; }
        .action-buttons { margin-top: 24px; gap: 10px; }
        .btn-back, .btn-download { height: 50px; }
        .admin-note-box { padding: 14px; }
    }

    @media (max-width: 360px) {
        .result-card { padding: 18px 14px; }
        .result-title { font-size: 16px; }
    }
</style>
@endpush

<div class="result-page">
    <div class="result-wrap">
        <div class="result-card">
            <h3 class="result-title">
                <i class="fas fa-clipboard-list me-2"></i>
                Status Booking Survey
            </h3>

            <div class="info-row">
                <div class="info-label">Kode Booking</div>
                <div class="info-value">
                    <strong style="font-family: monospace; font-size: 16px;">{{ $booking->booking_code }}</strong>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Nama Lengkap</div>
                <div class="info-value">{{ $booking->visitor_name }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Tanggal Survey</div>
                <div class="info-value">{{ $booking->schedule_date }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Jam Survey</div>
                <div class="info-value">{{ $booking->schedule_time }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Status</div>
                <div class="info-value">
                    <span class="status-badge 
                        @if($booking->status == 'confirmed') status-confirmed
                        @elseif($booking->status == 'cancelled') status-cancelled
                        @else status-pending
                        @endif">
                        <i class="fas 
                            @if($booking->status == 'confirmed') fa-check-circle
                            @elseif($booking->status == 'cancelled') fa-times-circle
                            @else fa-clock
                            @endif"></i>
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>
            </div>

            @if($booking->admin_note)
            <div class="admin-note-box">
                <div class="label">
                    <i class="fas fa-sticky-note me-1"></i> Catatan Admin
                </div>
                <p class="note">{{ $booking->admin_note }}</p>
            </div>
            @endif

            <div class="action-buttons">

                {{-- Tombol utama: Download PDF (paling penting di halaman hasil) --}}
                <button type="button" class="btn-download" id="downloadStrukBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    Download Struk PDF
                </button>

                {{-- Tombol sekunder: Kembali --}}
                <a href="{{ route('booking.check.form') }}" class="btn-back">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                    Kembali Cek Status
                </a>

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