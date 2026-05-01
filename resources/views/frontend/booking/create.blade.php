@extends('layouts.app')

@section('content')

@push('styles')
<style>
    .booking-page { background:#f4f7f4; font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; padding-bottom:80px; }

    .booking-hero { background:linear-gradient(135deg,#1a2b4a 0%,#1a3a7a 100%); padding:48px 0 44px; position:relative; overflow:hidden; }
    .booking-hero::before { content:''; position:absolute; top:-40px; right:-40px; width:260px; height:260px; border-radius:50%; border:1px solid rgba(255,255,255,0.06); }
    .booking-hero::after { content:''; position:absolute; bottom:10px; left:20px; width:110px; height:110px; background-image:radial-gradient(circle,rgba(59,130,246,0.28) 1.5px,transparent 1.5px); background-size:16px 16px; }
    .booking-hero-content { position:relative; z-index:2; }
    .booking-hero-badge { display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.18); color:rgba(255,255,255,0.85); font-size:12px; font-weight:700; padding:5px 14px; border-radius:999px; margin-bottom:14px; }
    .booking-hero-badge svg { width:13px; height:13px; }
    .booking-hero-title { font-size:clamp(24px,3.5vw,36px); font-weight:800; color:#fff; letter-spacing:-.5px; margin-bottom:8px; }
    .booking-hero-sub { font-size:15px; color:rgba(255,255,255,0.68); margin:0; }

    .booking-property-strip { background:#fff; border-bottom:1px solid #eaeff4; padding:16px 0; }
    .booking-property-info { display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
    .booking-property-icon { width:42px; height:42px; background:#eef2ff; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .booking-property-icon svg { width:20px; height:20px; color:#1a3a7a; }
    .booking-property-name { font-size:15px; font-weight:800; color:#1a2b4a; margin:0 0 2px; }
    .booking-property-type { font-size:13px; color:#8a95a8; font-weight:500; margin:0; }
    .booking-property-price { margin-left:auto; font-size:16px; font-weight:800; color:#1a3a7a; }
    .booking-property-price small { font-size:12px; color:#8a95a8; font-weight:600; margin-right:2px; }

    .booking-main { padding:36px 0; }

    .booking-form-card { background:#fff; border-radius:20px; border:1.5px solid #eaeff4; padding:32px 36px 36px; box-shadow:0 4px 24px rgba(10,18,45,.06); }
    .booking-section-title { font-size:14px; font-weight:700; color:#1a2b4a; margin-bottom:20px; padding-bottom:12px; border-bottom:1.5px solid #f1f5f9; display:flex; align-items:center; gap:8px; }
    .booking-section-dot { width:7px; height:7px; border-radius:50%; background:#1a3a7a; flex-shrink:0; }
    .booking-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:18px; }

    .booking-field { margin-bottom:18px; }
    .booking-field:last-child { margin-bottom:0; }
    .booking-label { display:block; font-size:13px; font-weight:700; color:#1a2b4a; margin-bottom:8px; }
    .booking-label-required::after { content:' *'; color:#dc2626; }
    .booking-input, .booking-textarea { width:100%; border:1.5px solid #e2e8f0; border-radius:11px; font-family:'Plus Jakarta Sans',sans-serif; font-size:14px; font-weight:500; color:#1a2b4a; background:#f8fafc; outline:none; transition:border-color .2s, box-shadow .2s, background .2s; }
    .booking-input { height:46px; padding:0 14px; }
    .booking-textarea { padding:12px 14px; height:110px; resize:vertical; }
    .booking-input::placeholder, .booking-textarea::placeholder { color:#b0b8c8; }
    .booking-input:focus, .booking-textarea:focus { border-color:#1a3a7a; background:#fff; box-shadow:0 0 0 3px rgba(26,58,122,.09); }
    .booking-input-wrap { position:relative; }
    .booking-input-icon { position:absolute; left:13px; top:50%; transform:translateY(-50%); width:16px; height:16px; color:#8a95a8; pointer-events:none; transition:color .2s; }
    .booking-input-wrap:focus-within .booking-input-icon { color:#1a3a7a; }
    .booking-input-wrap .booking-input { padding-left:38px; }

    .btn-booking-submit { width:100%; height:52px; background:#1a3a7a; color:#fff; border:none; border-radius:14px; font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px; transition:background .2s, transform .15s, box-shadow .2s; margin-top:28px; }
    .btn-booking-submit:hover { background:#142d61; transform:translateY(-2px); box-shadow:0 8px 24px rgba(26,58,122,.28); }
    .btn-booking-submit svg { width:18px; height:18px; }

    .booking-info-card { background:#fff; border-radius:20px; border:1.5px solid #eaeff4; padding:28px; box-shadow:0 4px 24px rgba(10,18,45,.06); position:sticky; top:92px; }
    .booking-info-title { font-size:15px; font-weight:800; color:#1a2b4a; margin-bottom:18px; padding-bottom:14px; border-bottom:1.5px solid #f1f5f9; display:flex; align-items:center; gap:8px; }
    .booking-info-dot { width:7px; height:7px; border-radius:50%; background:#22c55e; }
    .booking-info-step { display:flex; gap:12px; margin-bottom:20px; }
    .booking-step-num { width:28px; height:28px; border-radius:50%; background:#eef2ff; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:800; color:#1a3a7a; flex-shrink:0; }
    .booking-step-title { font-size:13px; font-weight:700; color:#1a2b4a; margin-bottom:2px; }
    .booking-step-desc { font-size:12px; color:#8a95a8; line-height:1.5; }
    .booking-note { background:#eef2ff; border:1.5px solid #c7d2fe; border-radius:12px; padding:14px 16px; margin-top:20px; }
    .booking-note-title { font-size:12px; font-weight:700; color:#1a3a7a; margin-bottom:6px; display:flex; align-items:center; gap:5px; }
    .booking-note-title svg { width:13px; height:13px; }
    .booking-note p { font-size:12px; color:#4a5568; font-weight:500; margin:0; line-height:1.6; }

    .bk-error { font-size:12px; color:#dc2626; font-weight:500; margin-top:5px; display:flex; align-items:center; gap:4px; }
    .bk-animate { animation:bkFadeUp .4s ease both; }
    @keyframes bkFadeUp { from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);} }

    @media(max-width:768px) {
        .booking-form-card{padding:24px 20px;}
        .booking-grid-2{grid-template-columns:1fr;}
        .booking-info-card{position:static;}
        .booking-property-price{margin-left:0;}
    }

    /* ── Mobile: pindahkan info card ke atas form ── */
    @media(max-width:991px) {
        /* Row menjadi flex column, info card naik ke atas */
        .booking-main .row {
            display:flex;
            flex-direction:column;
        }

        /* Kolom form turun (order lebih tinggi) */
        .booking-main .row > .col-12.col-lg-8 {
            order: 2;
        }

        /* Kolom info card naik ke atas */
        .booking-main .row > .col-12.col-lg-4 {
            order: 1;
        }

        /* Info card jadi horizontal compact di mobile */
        .booking-info-card {
            padding: 20px 20px 16px;
            border-radius: 16px;
        }

        .booking-info-title {
            font-size: 14px;
            margin-bottom: 14px;
            padding-bottom: 12px;
        }

        /* Steps tetap vertikal tapi lebih compact */
        .booking-steps-wrap {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        /* Tiap step compact: nomor + teks sejajar horizontal */
        .booking-info-step {
            display: flex;
            flex-direction: row;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 0;
            padding: 0;
        }

        .booking-step-num {
            width:24px; height:24px;
            font-size:11px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .booking-step-title { font-size:12px; margin-bottom:1px; }
        .booking-step-desc  { font-size:11px; line-height:1.4; }

        .booking-note {
            margin-top: 14px;
            padding: 12px 14px;
        }

        .booking-note-title { font-size:11px; }
        .booking-note p     { font-size:11px; }
    }

    /* ── Extra mobile adjustments ── */
    @media(max-width:767px) {
        .booking-hero { padding:32px 0 28px; }
        .booking-hero-title { font-size:21px; }
        .booking-hero-sub   { font-size:13px; }

        .booking-property-info { gap:10px; }
        .booking-property-name { font-size:14px; }
        .booking-property-type { font-size:12px; }
        .booking-property-price { font-size:14px; }
        .booking-property-icon { width:36px; height:36px; }

        .booking-main { padding:20px 0; }
        .booking-form-card { padding:20px 16px; border-radius:16px; }
        .booking-section-title { font-size:13px; }
        .booking-label { font-size:12px; }
        .booking-input { height:44px; font-size:13px; }
        .booking-textarea { font-size:13px; }
        .btn-booking-submit { height:48px; font-size:14px; margin-top:22px; }
    }

    @media(max-width:400px) {
        .booking-form-card { padding:16px 12px; }
        .booking-input { height:42px; }
        .btn-booking-submit { height:44px; font-size:13px; }
    }
</style>
@endpush

<div class="booking-page">

    <div class="booking-hero">
        <div class="container booking-hero-content">
            <span class="booking-hero-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Booking Kunjungan
            </span>
            <h1 class="booking-hero-title">Jadwalkan Survey Kunjungan</h1>
            <p class="booking-hero-sub">Isi data diri dan pilih jadwal yang sesuai untuk kunjungan langsung ke lokasi.</p>
        </div>
    </div>

    <div class="booking-property-strip">
        <div class="container">
            <div class="booking-property-info">
                <div class="booking-property-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/><path d="M9 21V12h6v9"/></svg>
                </div>
                <div>
                    <p class="booking-property-name">{{ $houseType->housing->name ?? 'Perumahan' }}</p>
                    <p class="booking-property-type">Tipe: {{ $houseType->name }}</p>
                </div>
                <div class="booking-property-price"><small>Rp</small>{{ number_format($houseType->price) }}</div>
            </div>
        </div>
    </div>

    <div class="booking-main">
        <div class="container">
            <div class="row g-4">

                <div class="col-12 col-lg-8 bk-animate">
                    <div class="booking-form-card">
                        <form action="{{ route('booking.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="house_type_id" value="{{ $houseType->id }}">
                            <input type="hidden" name="housing_project_id" value="{{ $houseType->housing_project_id }}">

                            <div class="booking-section-title"><span class="booking-section-dot"></span>Data Diri</div>

                            <div class="booking-grid-2">
                                <div class="booking-field">
                                    <label class="booking-label booking-label-required">Nama Lengkap</label>
                                    <div class="booking-input-wrap">
                                        <svg class="booking-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        <input type="text" name="visitor_name" class="booking-input" placeholder="Nama lengkap Anda" required value="{{ old('visitor_name') }}">
                                    </div>
                                    @error('visitor_name')<p class="bk-error"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>{{ $message }}</p>@enderror
                                </div>
                                <div class="booking-field">
                                    <label class="booking-label booking-label-required">No. WhatsApp</label>
                                    <div class="booking-input-wrap">
                                        <svg class="booking-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
                                        <input type="text" name="visitor_phone" class="booking-input" placeholder="08xxxxxxxxxx" required value="{{ old('visitor_phone') }}">
                                    </div>
                                    @error('visitor_phone')<p class="bk-error"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div class="booking-field">
                                <label class="booking-label">Email (Opsional)</label>
                                <div class="booking-input-wrap">
                                    <svg class="booking-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                    <input type="email" name="visitor_email" class="booking-input" placeholder="email@anda.com" value="{{ old('visitor_email') }}">
                                </div>
                            </div>

                            <div class="booking-section-title" style="margin-top:28px;"><span class="booking-section-dot" style="background:#f97316;"></span>Jadwal Kunjungan</div>

                            <div class="booking-grid-2">
                                <div class="booking-field">
                                    <label class="booking-label booking-label-required">Tanggal Survey</label>
                                    <div class="booking-input-wrap">
                                        <svg class="booking-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        <input type="date" name="schedule_date" class="booking-input" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ old('schedule_date') }}">
                                    </div>
                                    @error('schedule_date')<p class="bk-error"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>{{ $message }}</p>@enderror
                                </div>
                                <div class="booking-field">
                                    <label class="booking-label booking-label-required">Jam Survey</label>
                                    <div class="booking-input-wrap">
                                        <svg class="booking-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <input type="time" name="schedule_time" class="booking-input" required min="08:00" max="17:00" value="{{ old('schedule_time') }}">
                                    </div>
                                    @error('schedule_time')<p class="bk-error"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div class="booking-field">
                                <label class="booking-label">Catatan (Opsional)</label>
                                <textarea name="notes" class="booking-textarea" placeholder="Pertanyaan atau hal yang ingin Anda sampaikan...">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit" class="btn-booking-submit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                Booking Sekarang
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-12 col-lg-4 bk-animate" style="animation-delay:.08s;">
                    <div class="booking-info-card">
                        <div class="booking-info-title"><span class="booking-info-dot"></span>Proses Booking</div>
                        <div class="booking-steps-wrap">
                        <div class="booking-info-step">
                            <div class="booking-step-num">1</div>
                            <div><p class="booking-step-title">Isi Form</p><p class="booking-step-desc">Lengkapi data diri dan pilih jadwal kunjungan yang sesuai.</p></div>
                        </div>
                        <div class="booking-info-step">
                            <div class="booking-step-num">2</div>
                            <div><p class="booking-step-title">Konfirmasi</p><p class="booking-step-desc">Tim kami akan menghubungi Anda via WhatsApp untuk konfirmasi jadwal.</p></div>
                        </div>
                        <div class="booking-info-step">
                            <div class="booking-step-num">3</div>
                            <div><p class="booking-step-title">Kunjungi Lokasi</p><p class="booking-step-desc">Datang ke lokasi pada jadwal yang telah disepakati bersama tim marketing.</p></div>
                        </div>
                        </div>
                        <div class="booking-note">
                            <p class="booking-note-title"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Informasi</p>
                            <p>Kunjungan tersedia Senin – Sabtu pukul 08.00 – 17.00 WIB. Simpan kode booking untuk cek status.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection