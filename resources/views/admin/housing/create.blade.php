@extends('admin.layout.app')

@section('content')

<style>
    /* ============================================================
       CREATE HOUSING - TemuHunian Admin
       Konsisten: navy #1a2b4a | biru #1a3a7a | hijau #eef4ee
    ============================================================ */

    .cr-wrapper {
        padding: 32px 36px;
        background-color: #f4f7f4;
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* ── Page Header ── */
    .cr-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 32px;
    }

    .cr-back-btn {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: background 0.2s ease, border-color 0.2s ease, transform 0.15s ease;
        flex-shrink: 0;
    }

    .cr-back-btn:hover {
        background: #1a3a7a;
        border-color: #1a3a7a;
        transform: translateX(-2px);
    }

    .cr-back-btn svg {
        width: 18px;
        height: 18px;
        color: #1a2b4a;
        transition: color 0.2s ease;
    }

    .cr-back-btn:hover svg { color: #ffffff; }

    .cr-header-text {}

    .cr-breadcrumb {
        font-size: 12px;
        font-weight: 600;
        color: #8a95a8;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        margin-bottom: 3px;
    }

    .cr-breadcrumb span { color: #1a3a7a; }

    .cr-title {
        font-size: 24px;
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -0.5px;
        margin: 0;
    }

    /* ── Layout dua kolom ── */
    .cr-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
        align-items: start;
    }

    /* ── Card ── */
    .cr-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1.5px solid #eaeff4;
        padding: 28px 32px;
        box-shadow: 0 4px 20px rgba(10,18,45,0.05);
    }

    .cr-card-title {
        font-size: 14px;
        font-weight: 700;
        color: #1a2b4a;
        letter-spacing: -0.1px;
        margin-bottom: 22px;
        padding-bottom: 14px;
        border-bottom: 1.5px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .cr-card-title-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #1a3a7a;
        flex-shrink: 0;
    }

    /* ── Form fields ── */
    .cr-field-group {
        margin-bottom: 20px;
    }

    .cr-field-group:last-of-type { margin-bottom: 0; }

    .cr-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #1a2b4a;
        margin-bottom: 8px;
    }

    .cr-label-required::after {
        content: ' *';
        color: #dc2626;
        font-weight: 700;
    }

    .cr-input,
    .cr-select {
        width: 100%;
        height: 46px;
        padding: 0 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 11px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: #1a2b4a;
        background: #f8fafc;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        appearance: none;
    }

    .cr-input::placeholder { color: #b0b8c8; }

    .cr-input:focus,
    .cr-select:focus {
        border-color: #1a3a7a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(26,58,122,0.09);
    }

    .cr-textarea {
        width: 100%;
        padding: 12px 14px;
        height: 130px;
        border: 1.5px solid #e2e8f0;
        border-radius: 11px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: #1a2b4a;
        background: #f8fafc;
        outline: none;
        resize: vertical;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .cr-textarea::placeholder { color: #b0b8c8; }

    .cr-textarea:focus {
        border-color: #1a3a7a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(26,58,122,0.09);
    }

    /* Input dengan ikon di kiri */
    .cr-input-wrap {
        position: relative;
    }

    .cr-input-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #8a95a8;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .cr-input-wrap:focus-within .cr-input-icon { color: #1a3a7a; }
    .cr-input-wrap .cr-input { padding-left: 38px; }

    /* ── Upload foto ── */
    .cr-upload-area {
        border: 2px dashed #d0daf0;
        border-radius: 14px;
        padding: 36px 20px;
        text-align: center;
        cursor: pointer;
        background: #f8faff;
        transition: border-color 0.25s ease, background 0.25s ease;
        position: relative;
    }

    .cr-upload-area:hover,
    .cr-upload-area.drag-over {
        border-color: #1a3a7a;
        background: #eef2ff;
    }

    .cr-upload-area input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .cr-upload-icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #eef2ff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        transition: background 0.25s ease;
    }

    .cr-upload-area:hover .cr-upload-icon-wrap { background: #1a3a7a; }

    .cr-upload-icon-wrap svg {
        width: 24px;
        height: 24px;
        color: #1a3a7a;
        transition: color 0.25s ease;
    }

    .cr-upload-area:hover .cr-upload-icon-wrap svg { color: #ffffff; }

    .cr-upload-title {
        font-size: 14px;
        font-weight: 700;
        color: #1a2b4a;
        margin-bottom: 4px;
    }

    .cr-upload-sub {
        font-size: 12px;
        color: #8a95a8;
        font-weight: 500;
    }

    /* Preview gambar */
    .cr-preview-wrap {
        display: none;
        margin-top: 14px;
        position: relative;
    }

    .cr-preview-wrap.show { display: block; }

    .cr-preview-img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 12px;
        display: block;
    }

    .cr-preview-remove {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(220,38,38,0.90);
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease;
    }

    .cr-preview-remove:hover { background: #b91c1c; }
    .cr-preview-remove svg { width: 14px; height: 14px; color: #ffffff; }

    /* ── Tombol Aksi ── */
    .cr-actions {
        display: flex;
        gap: 10px;
        margin-top: 24px;
    }

    .btn-cr-submit {
        flex: 1;
        height: 48px;
        background: #1a3a7a;
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        letter-spacing: 0.2px;
    }

    .btn-cr-submit:hover {
        background: #142d61;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(26,58,122,0.28);
    }

    .btn-cr-submit svg { width: 16px; height: 16px; }

    .btn-cr-cancel {
        height: 48px;
        padding: 0 22px;
        background: transparent;
        color: #6b7a94;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .btn-cr-cancel:hover {
        background: #f1f5f9;
        border-color: #c8d0dc;
        color: #1a2b4a;
    }

    /* ── Tips panel ── */
    .cr-tips {
        background: #eef2ff;
        border: 1.5px solid #c7d2fe;
        border-radius: 14px;
        padding: 18px 20px;
        margin-top: 20px;
    }

    .cr-tips-title {
        font-size: 12px;
        font-weight: 700;
        color: #1a3a7a;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .cr-tips-title svg { width: 14px; height: 14px; }

    .cr-tips-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .cr-tips-list li {
        font-size: 13px;
        color: #4a5568;
        font-weight: 500;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        line-height: 1.5;
    }

    .cr-tips-list li::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #1a3a7a;
        flex-shrink: 0;
        margin-top: 6px;
    }

    /* ── Animasi masuk ── */
    .cr-animate {
        animation: crFadeUp 0.38s ease both;
    }

    .cr-animate:nth-child(1) { animation-delay: 0.04s; }
    .cr-animate:nth-child(2) { animation-delay: 0.09s; }
    .cr-animate:nth-child(3) { animation-delay: 0.14s; }

    @keyframes crFadeUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Validation error */
    .cr-error-msg {
        font-size: 12px;
        color: #dc2626;
        font-weight: 500;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .cr-input.is-error,
    .cr-textarea.is-error { border-color: #dc2626; }

    @media (max-width: 992px) {
        .cr-layout { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
        .cr-wrapper { padding: 20px 16px; }
    }
</style>

<div class="admin-main-content">
<div class="cr-wrapper">

    {{-- ── Page Header ── --}}
    <div class="cr-header cr-animate">
        <a href="/admin/housing" class="cr-back-btn" title="Kembali">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                 stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
        <div class="cr-header-text">
            <p class="cr-breadcrumb">Admin / Housing Projects / <span>Tambah Baru</span></p>
            <h1 class="cr-title">Tambah Perumahan</h1>
        </div>
    </div>

    {{-- ── Form ── --}}
    <form method="POST" action="/admin/housing/store" enctype="multipart/form-data" id="crForm">
        @csrf

        <div class="cr-layout">

            {{-- ── Kolom Kiri: Data Utama ── --}}
            <div class="cr-animate">

                {{-- Card Informasi Dasar --}}
                <div class="cr-card mb-4">
                    <div class="cr-card-title">
                        <span class="cr-card-title-dot"></span>
                        Informasi Dasar
                    </div>

                    {{-- Nama Perumahan --}}
                    <div class="cr-field-group">
                        <label class="cr-label cr-label-required" for="name">Nama Perumahan</label>
                        <div class="cr-input-wrap">
                            <svg class="cr-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                                <path d="M9 21V12h6v9"/>
                            </svg>
                            <input type="text" id="name" name="name"
                                   class="cr-input @error('name') is-error @enderror"
                                   placeholder="Contoh: Seruni Park Residence"
                                   value="{{ old('name') }}" required>
                        </div>
                        @error('name')
                            <p class="cr-error-msg">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
                                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Alamat Lengkap --}}
                    <div class="cr-field-group">
                        <label class="cr-label" for="address">Alamat Lengkap</label>
                        <textarea id="address" name="address" class="cr-textarea" placeholder="Masukkan alamat lengkap perumahan..."></textarea>
                    </div>

                    {{-- Kecamatan --}}
                    <div class="cr-field-group">
                        <label class="cr-label" for="district">Kecamatan</label>
                        <input type="text" id="district" name="district" class="cr-input" placeholder="Contoh: Sukolilo">
                    </div>

                    {{-- Kota --}}
                    <div class="cr-field-group">
                        <label class="cr-label" for="city">Kota</label>
                        <input type="text" id="city" name="city" class="cr-input" placeholder="Contoh: Surabaya">
                    </div>

                    {{-- Provinsi --}}
                    <div class="cr-field-group">
                        <label class="cr-label" for="province">Provinsi</label>
                        <input type="text" id="province" name="province" class="cr-input" placeholder="Contoh: Jawa Timur">
                    </div>

                    {{-- Harga Mulai --}}
                    <div class="cr-field-group">
                        <label class="cr-label" for="price_start">Harga Mulai</label>
                        <input type="number" id="price_start" name="price_start" class="cr-input" placeholder="Contoh: 500000000">
                    </div>

                    {{-- Harga Maksimal --}}
                    <div class="cr-field-group">
                        <label class="cr-label" for="price_end">Harga Maksimal</label>
                        <input type="number" id="price_end" name="price_end" class="cr-input" placeholder="Contoh: 1000000000">
                    </div>

                    {{-- Developer --}}
                    <div class="cr-field-group">
                        <label class="cr-label cr-label-required" for="developer">Developer</label>
                        <div class="cr-input-wrap">
                            <svg class="cr-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="7" width="20" height="14" rx="2"/>
                                <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>
                            </svg>
                            <input type="text" id="developer" name="developer"
                                   class="cr-input @error('developer') is-error @enderror"
                                   placeholder="Contoh: PT. Bangun Sejahtera"
                                   value="{{ old('developer') }}" required>
                        </div>
                        @error('developer')
                            <p class="cr-error-msg">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
                                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="cr-field-group">
                        <label class="cr-label" for="status">Status</label>
                        <select id="status" name="status" class="cr-select">
                            <option value="available">Available</option>
                            <option value="sold">Sold</option>
                            <option value="preorder">Preorder</option>
                        </select>
                    </div>
                </div>

                {{-- Card Lokasi Maps --}}
                <div class="cr-card">
                    <div class="cr-card-title">
                        <span class="cr-card-title-dot" style="background:#22c55e;"></span>
                        Lokasi (Titik pada Peta)
                    </div>

                    <div class="cr-field-group">
                        <label class="cr-label cr-label-required" for="map">Pilih Lokasi Perumahan</label>
                        <div id="map" style="height: 380px; border-radius: 12px; border: 1.5px solid #e2e8f0; overflow: hidden;"></div>
                        <p class="cr-upload-sub" style="margin-top: 8px;">Klik pada peta untuk menentukan titik lokasi perumahan</p>
                    </div>

                    <div class="cr-grid-2" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="cr-field-group">
                            <label class="cr-label" for="latitude">Latitude</label>
                            <input type="text" id="latitude" name="latitude" class="cr-input" readonly placeholder="Klik peta" style="background:#f8fafc;">
                        </div>
                        <div class="cr-field-group">
                            <label class="cr-label" for="longitude">Longitude</label>
                            <input type="text" id="longitude" name="longitude" class="cr-input" readonly placeholder="Klik peta" style="background:#f8fafc;">
                        </div>
                    </div>
                </div>

                <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
                <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var map = L.map('map').setView([-7.446, 112.718], 13); // Sidoarjo default

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }).addTo(map);

                        var marker;

                        map.on('click', function(e) {
                            var lat = e.latlng.lat.toFixed(6);
                            var lng = e.latlng.lng.toFixed(6);

                            document.getElementById('latitude').value = lat;
                            document.getElementById('longitude').value = lng;

                            if (marker) {
                                map.removeLayer(marker);
                            }

                            marker = L.marker([lat, lng]).addTo(map);
                            marker.bindPopup("Lokasi Perumahan").openPopup();
                        });
                    });
                </script>

                {{-- Card Deskripsi --}}
                <div class="cr-card">
                    <div class="cr-card-title">
                        <span class="cr-card-title-dot" style="background:#22c55e;"></span>
                        Deskripsi
                    </div>

                    <div class="cr-field-group">
                        <label class="cr-label" for="description">Deskripsi Perumahan</label>
                        <textarea id="description" name="description"
                                  class="cr-textarea @error('description') is-error @enderror"
                                  placeholder="Tuliskan deskripsi lengkap perumahan, fasilitas, keunggulan, dan informasi lainnya..."
                                  style="height:160px;">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="cr-error-msg">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
                                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="cr-actions">
                        <button type="submit" class="btn-cr-submit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            Simpan Perumahan
                        </button>
                        <a href="/admin/housing" class="btn-cr-cancel">Batal</a>
                    </div>
                </div>

            </div>

            {{-- ── Kolom Kanan: Foto & Tips ── --}}
            <div class="cr-animate">

                {{-- Card Upload Foto --}}
                <div class="cr-card mb-4">
                    <div class="cr-card-title">
                        <span class="cr-card-title-dot" style="background:#f97316;"></span>
                        Foto Perumahan
                    </div>

                    {{-- Drop zone --}}
                    <div class="cr-upload-area" id="uploadArea">
                        <input type="file" name="image" id="imageInput" accept="image/*">
                        <div class="cr-upload-icon-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21 15 16 10 5 21"/>
                            </svg>
                        </div>
                        <p class="cr-upload-title">Klik atau seret foto kesini</p>
                        <p class="cr-upload-sub">PNG, JPG, JPEG · Maks. 2MB</p>
                    </div>

                    {{-- Preview --}}
                    <div class="cr-preview-wrap" id="previewWrap">
                        <img src="" alt="Preview" class="cr-preview-img" id="previewImg">
                        <button type="button" class="cr-preview-remove" id="removeImg" title="Hapus foto">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"/>
                                <line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </button>
                    </div>

                    @error('image')
                        <p class="cr-error-msg mt-2">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Tips Panel --}}
                <div class="cr-tips">
                    <p class="cr-tips-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        Tips Pengisian
                    </p>
                    <ul class="cr-tips-list">
                        <li>Gunakan nama perumahan yang lengkap dan mudah diingat.</li>
                        <li>Tuliskan alamat lengkap beserta kecamatan, kota, dan provinsi secara detail agar mudah ditemukan.</li>
                        <li>Tentukan kisaran harga mulai dan harga maksimal dengan tepat.</li>
                        <li>Deskripsi yang lengkap meningkatkan daya tarik pembeli.</li>
                        <li>Upload foto berkualitas tinggi dengan resolusi minimal 800×600px.</li>
                        <li>Pastikan foto menampilkan eksterior perumahan dengan jelas.</li>
                    </ul>
                </div>

            </div>

        </div>

    </form>

</div>
</div>{{-- .admin-main-content --}}

<script>
(function () {
    /* ── Preview foto ── */
    const input      = document.getElementById('imageInput');
    const previewWrap = document.getElementById('previewWrap');
    const previewImg  = document.getElementById('previewImg');
    const removeBtn   = document.getElementById('removeImg');
    const uploadArea  = document.getElementById('uploadArea');

    if (input) {
        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewWrap.classList.add('show');
            };
            reader.readAsDataURL(file);
        });
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', function () {
            input.value = '';
            previewImg.src = '';
            previewWrap.classList.remove('show');
        });
    }

    /* ── Drag & drop styling ── */
    if (uploadArea) {
        uploadArea.addEventListener('dragover', function (e) {
            e.preventDefault();
            this.classList.add('drag-over');
        });
        uploadArea.addEventListener('dragleave', function () {
            this.classList.remove('drag-over');
        });
        uploadArea.addEventListener('drop', function (e) {
            e.preventDefault();
            this.classList.remove('drag-over');
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                const reader = new FileReader();
                reader.onload = function (ev) {
                    previewImg.src = ev.target.result;
                    previewWrap.classList.add('show');
                };
                reader.readAsDataURL(file);
            }
        });
    }
})();
</script>

@endsection