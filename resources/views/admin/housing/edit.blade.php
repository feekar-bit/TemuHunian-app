@extends('admin.layout.app')

@section('content')

<style>
    /* ============================================================
       EDIT HOUSING - TemuHunian Admin
       Konsisten: navy #1a2b4a | biru #1a3a7a | hijau #eef4ee
    ============================================================ */

    .cr-wrapper {
        padding: 32px 36px;
        background-color: #f4f7f4;
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', sans-serif;
        overflow-x: hidden;
    }

    .admin-main-content { margin-left: 260px; transition: margin-left 0.38s cubic-bezier(0.77,0,0.18,1); min-height: 100vh; }
    html.sb-collapsed .admin-main-content, .admin-main-content.sidebar-collapsed { margin-left: 72px; }
    @media (max-width: 768px) {
        .admin-main-content, html.sb-collapsed .admin-main-content, .admin-main-content.sidebar-collapsed { margin-left: 0 !important; }
        .cr-wrapper { padding: 20px 16px; }
        .cr-layout { grid-template-columns: 1fr !important; }
        .cr-grid-2 { grid-template-columns: 1fr !important; }
    }

    /* ── Header ── */
    .cr-header { display: flex; align-items: center; gap: 16px; margin-bottom: 32px; }
    .cr-back-btn { width: 40px; height: 40px; border-radius: 11px; background: #fff; border: 1.5px solid #e2e8f0; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.2s ease; flex-shrink: 0; }
    .cr-back-btn:hover { background: #1a3a7a; border-color: #1a3a7a; transform: translateX(-2px); }
    .cr-back-btn svg { width: 18px; height: 18px; color: #1a2b4a; transition: color 0.2s; }
    .cr-back-btn:hover svg { color: #fff; }
    .cr-breadcrumb { font-size: 12px; font-weight: 600; color: #8a95a8; letter-spacing: 0.4px; text-transform: uppercase; margin-bottom: 3px; }
    .cr-breadcrumb span { color: #1a3a7a; }
    .cr-title { font-size: 24px; font-weight: 800; color: #1a2b4a; letter-spacing: -0.5px; margin: 0; }
    .cr-edit-badge { display: inline-flex; align-items: center; gap: 6px; background: #fff7ed; border: 1.5px solid #fed7aa; color: #ea580c; font-size: 12px; font-weight: 700; padding: 5px 12px; border-radius: 999px; margin-top: 6px; }
    .cr-edit-badge svg { width: 13px; height: 13px; }

    /* ── Layout ── */
    .cr-layout { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }

    /* ── Card ── */
    .cr-card { background: #fff; border-radius: 18px; border: 1.5px solid #eaeff4; padding: 28px 32px; box-shadow: 0 4px 20px rgba(10,18,45,.05); }
    .cr-card + .cr-card { margin-top: 20px; }
    .cr-card-title { font-size: 14px; font-weight: 700; color: #1a2b4a; margin-bottom: 22px; padding-bottom: 14px; border-bottom: 1.5px solid #f1f5f9; display: flex; align-items: center; gap: 8px; }
    .cr-card-title-dot { width: 7px; height: 7px; border-radius: 50%; background: #1a3a7a; flex-shrink: 0; }
    .cr-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* ── Fields ── */
    .cr-field-group { margin-bottom: 18px; }
    .cr-field-group:last-of-type { margin-bottom: 0; }
    .cr-label { display: block; font-size: 13px; font-weight: 700; color: #1a2b4a; margin-bottom: 8px; }
    .cr-label-required::after { content: ' *'; color: #dc2626; }

    .cr-input, .cr-select, .cr-textarea {
        width: 100%; border: 1.5px solid #e2e8f0; border-radius: 11px;
        font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 500;
        color: #1a2b4a; background: #f8fafc; outline: none;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }
    .cr-input, .cr-select { height: 46px; padding: 0 14px; appearance: none; }
    .cr-textarea { padding: 12px 14px; resize: vertical; }
    .cr-input::placeholder, .cr-textarea::placeholder { color: #b0b8c8; }
    .cr-input:focus, .cr-select:focus, .cr-textarea:focus { border-color: #1a3a7a; background: #fff; box-shadow: 0 0 0 3px rgba(26,58,122,.09); }
    .cr-input.is-error, .cr-select.is-error, .cr-textarea.is-error { border-color: #dc2626; }

    .cr-input-wrap { position: relative; }
    .cr-input-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #8a95a8; pointer-events: none; transition: color 0.2s; }
    .cr-input-wrap:focus-within .cr-input-icon { color: #1a3a7a; }
    .cr-input-wrap .cr-input { padding-left: 38px; }

    .cr-select-wrap { position: relative; }
    .cr-select-wrap .cr-select { padding-right: 36px; }
    .cr-select-arrow { position: absolute; right: 13px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #8a95a8; pointer-events: none; }

    .cr-suffix-wrap { position: relative; }
    .cr-suffix { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-size: 12px; font-weight: 700; color: #8a95a8; pointer-events: none; }
    .cr-suffix-wrap .cr-input { padding-right: 48px; }

    /* Status badge styles di select */
    .cr-status-available { color: #16a34a; }
    .cr-status-sold      { color: #dc2626; }
    .cr-status-preorder  { color: #ea580c; }

    /* ── Upload ── */
    .cr-existing-img-wrap { margin-bottom: 14px; position: relative; border-radius: 12px; overflow: hidden; }
    .cr-existing-img { width: 100%; height: 160px; object-fit: cover; display: block; }
    .cr-existing-label { position: absolute; top: 8px; left: 8px; background: rgba(26,42,74,.78); color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; }

    .cr-upload-area { border: 2px dashed #d0daf0; border-radius: 14px; padding: 28px 20px; text-align: center; cursor: pointer; background: #f8faff; transition: border-color .25s, background .25s; position: relative; }
    .cr-upload-area:hover, .cr-upload-area.drag-over { border-color: #1a3a7a; background: #eef2ff; }
    .cr-upload-area input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
    .cr-upload-icon-wrap { width: 44px; height: 44px; border-radius: 12px; background: #eef2ff; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; transition: background .25s; }
    .cr-upload-area:hover .cr-upload-icon-wrap { background: #1a3a7a; }
    .cr-upload-icon-wrap svg { width: 20px; height: 20px; color: #1a3a7a; transition: color .25s; }
    .cr-upload-area:hover .cr-upload-icon-wrap svg { color: #fff; }
    .cr-upload-title { font-size: 13px; font-weight: 700; color: #1a2b4a; margin-bottom: 3px; }
    .cr-upload-sub { font-size: 12px; color: #8a95a8; font-weight: 500; }

    .cr-preview-wrap { display: none; margin-top: 14px; position: relative; border-radius: 12px; overflow: hidden; }
    .cr-preview-wrap.show { display: block; }
    .cr-preview-img { width: 100%; height: 160px; object-fit: cover; display: block; }
    .cr-preview-remove { position: absolute; top: 8px; right: 8px; width: 28px; height: 28px; border-radius: 50%; background: rgba(220,38,38,.9); border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background .2s; }
    .cr-preview-remove:hover { background: #b91c1c; }
    .cr-preview-remove svg { width: 14px; height: 14px; color: #fff; }

    /* ── Aksi ── */
    .cr-actions { display: flex; gap: 10px; margin-top: 24px; }
    .btn-cr-submit { flex: 1; height: 48px; background: #1a3a7a; color: #fff; border: none; border-radius: 12px; font-family: 'Plus Jakarta Sans',sans-serif; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background .2s, transform .15s, box-shadow .2s; }
    .btn-cr-submit:hover { background: #142d61; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(26,58,122,.28); }
    .btn-cr-submit svg { width: 16px; height: 16px; }
    .btn-cr-cancel { height: 48px; padding: 0 22px; background: transparent; color: #6b7a94; border: 1.5px solid #e2e8f0; border-radius: 12px; font-family: 'Plus Jakarta Sans',sans-serif; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; display: flex; align-items: center; transition: all .2s; }
    .btn-cr-cancel:hover { background: #f1f5f9; border-color: #c8d0dc; color: #1a2b4a; }

    /* ── Tips ── */
    .cr-tips { background: #eef2ff; border: 1.5px solid #c7d2fe; border-radius: 14px; padding: 18px 20px; }
    .cr-tips-title { font-size: 12px; font-weight: 700; color: #1a3a7a; letter-spacing: .5px; text-transform: uppercase; margin-bottom: 12px; display: flex; align-items: center; gap: 6px; }
    .cr-tips-title svg { width: 14px; height: 14px; }
    .cr-tips-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
    .cr-tips-list li { font-size: 13px; color: #4a5568; font-weight: 500; display: flex; align-items: flex-start; gap: 8px; line-height: 1.5; }
    .cr-tips-list li::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: #1a3a7a; flex-shrink: 0; margin-top: 6px; }

    /* ── Error ── */
    .cr-error-msg { font-size: 12px; color: #dc2626; font-weight: 500; margin-top: 5px; display: flex; align-items: center; gap: 4px; }

    /* ── Animasi ── */
    .cr-animate { animation: crFadeUp .38s ease both; }
    .cr-animate:nth-child(1) { animation-delay: .04s; }
    .cr-animate:nth-child(2) { animation-delay: .09s; }
    .cr-animate:nth-child(3) { animation-delay: .14s; }
    @keyframes crFadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="admin-main-content">
<div class="cr-wrapper">

    {{-- ── Header ── --}}
    <div class="cr-header cr-animate">
        <a href="/admin/housing" class="cr-back-btn" title="Kembali">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                 stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
        <div>
            <p class="cr-breadcrumb">Admin / Housing Projects / <span>Edit</span></p>
            <h1 class="cr-title">Edit Perumahan</h1>
            <span class="cr-edit-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                Mengedit: {{ $housing->name }}
            </span>
        </div>
    </div>

    {{-- ── Form ── --}}
    <form action="/admin/housing/update/{{ $housing->id }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="cr-layout">

            {{-- ── Kolom Kiri ── --}}
            <div class="cr-animate">

                {{-- Card: Identitas Perumahan --}}
                <div class="cr-card">
                    <div class="cr-card-title">
                        <span class="cr-card-title-dot"></span>
                        Identitas Perumahan
                    </div>

                    {{-- Nama --}}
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
                                   value="{{ old('name', $housing->name) }}" required>
                        </div>
                        @error('name')<p class="cr-error-msg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $message }}</p>@enderror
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
                                   value="{{ old('developer', $housing->developer) }}" required>
                        </div>
                        @error('developer')<p class="cr-error-msg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $message }}</p>@enderror
                    </div>

                    {{-- Status --}}
                    <div class="cr-field-group">
                        <label class="cr-label cr-label-required" for="status">Status</label>
                        <div class="cr-select-wrap">
                            <select id="status" name="status"
                                    class="cr-select @error('status') is-error @enderror" required>
                                <option value="available" {{ old('status', $housing->status) == 'available' ? 'selected' : '' }}>✅ Available</option>
                                <option value="preorder"  {{ old('status', $housing->status) == 'preorder'  ? 'selected' : '' }}>🔖 Preorder</option>
                                <option value="sold"      {{ old('status', $housing->status) == 'sold'      ? 'selected' : '' }}>🔴 Sold</option>
                            </select>
                            <svg class="cr-select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </div>
                        @error('status')<p class="cr-error-msg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Card: Lokasi --}}
                <div class="cr-card">
                    <div class="cr-card-title">
                        <span class="cr-card-title-dot" style="background:#22c55e;"></span>
                        Lokasi
                    </div>

                    {{-- Alamat Lengkap --}}
                    <div class="cr-field-group">
                        <label class="cr-label cr-label-required" for="address">Alamat Lengkap</label>
                        <textarea id="address" name="address" rows="2"
                                  class="cr-textarea @error('address') is-error @enderror"
                                  placeholder="Jl. Nama Jalan No. 1"
                                  style="height:80px;">{{ old('address', $housing->address) }}</textarea>
                        @error('address')<p class="cr-error-msg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $message }}</p>@enderror
                    </div>

                    <div class="cr-grid-2">
                        {{-- Kecamatan --}}
                        <div class="cr-field-group">
                            <label class="cr-label" for="district">Kecamatan</label>
                            <div class="cr-input-wrap">
                                <svg class="cr-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                                    <circle cx="12" cy="9" r="2.5"/>
                                </svg>
                                <input type="text" id="district" name="district"
                                       class="cr-input @error('district') is-error @enderror"
                                       placeholder="Kecamatan"
                                       value="{{ old('district', $housing->district) }}">
                            </div>
                            @error('district')<p class="cr-error-msg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $message }}</p>@enderror
                        </div>

                        {{-- Kota --}}
                        <div class="cr-field-group">
                            <label class="cr-label" for="city">Kota</label>
                            <div class="cr-input-wrap">
                                <svg class="cr-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                                </svg>
                                <input type="text" id="city" name="city"
                                       class="cr-input @error('city') is-error @enderror"
                                       placeholder="Kota/Kabupaten"
                                       value="{{ old('city', $housing->city) }}">
                            </div>
                            @error('city')<p class="cr-error-msg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- Provinsi --}}
                    <div class="cr-field-group">
                        <label class="cr-label" for="province">Provinsi</label>
                        <div class="cr-input-wrap">
                            <svg class="cr-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="3 11 22 2 13 21 11 13 3 11"/>
                            </svg>
                            <input type="text" id="province" name="province"
                                   class="cr-input @error('province') is-error @enderror"
                                   placeholder="Jawa Timur"
                                   value="{{ old('province', $housing->province) }}">
                        </div>
                        @error('province')<p class="cr-error-msg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Card: Harga --}}
                <div class="cr-card">
                    <div class="cr-card-title">
                        <span class="cr-card-title-dot" style="background:#f97316;"></span>
                        Range Harga
                    </div>

                    <div class="cr-grid-2">
                        {{-- Harga Mulai --}}
                        <div class="cr-field-group">
                            <label class="cr-label" for="price_start">Harga Mulai</label>
                            <div class="cr-suffix-wrap">
                                <input type="number" id="price_start" name="price_start"
                                       class="cr-input @error('price_start') is-error @enderror"
                                       placeholder="300000000"
                                       value="{{ old('price_start', $housing->price_start) }}">
                                <span class="cr-suffix">IDR</span>
                            </div>
                            @error('price_start')<p class="cr-error-msg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $message }}</p>@enderror
                        </div>

                        {{-- Harga Maksimal --}}
                        <div class="cr-field-group">
                            <label class="cr-label" for="price_end">Harga Maksimal</label>
                            <div class="cr-suffix-wrap">
                                <input type="number" id="price_end" name="price_end"
                                       class="cr-input @error('price_end') is-error @enderror"
                                       placeholder="600000000"
                                       value="{{ old('price_end', $housing->price_end) }}">
                                <span class="cr-suffix">IDR</span>
                            </div>
                            @error('price_end')<p class="cr-error-msg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $message }}</p>@enderror
                        </div>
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
                        <p class="cr-upload-sub" style="margin-top: 8px;">Klik pada peta untuk mengubah titik lokasi perumahan</p>
                    </div>

                    <div class="cr-grid-2" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="cr-field-group">
                            <label class="cr-label" for="latitude">Latitude</label>
                            <input type="text" id="latitude" name="latitude" class="cr-input" readonly placeholder="Klik peta" value="{{ old('latitude', $housing->latitude ?? '') }}" style="background:#f8fafc;">
                        </div>
                        <div class="cr-field-group">
                            <label class="cr-label" for="longitude">Longitude</label>
                            <input type="text" id="longitude" name="longitude" class="cr-input" readonly placeholder="Klik peta" value="{{ old('longitude', $housing->longitude ?? '') }}" style="background:#f8fafc;">
                        </div>
                    </div>
                </div>

                <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
                <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var latInput = document.getElementById('latitude').value;
                        var lngInput = document.getElementById('longitude').value;
                        
                        var defaultLat = latInput && latInput !== '' ? parseFloat(latInput) : -7.446;
                        var defaultLng = lngInput && lngInput !== '' ? parseFloat(lngInput) : 112.718;
                        
                        var map = L.map('map').setView([defaultLat, defaultLng], 13);

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }).addTo(map);

                        var marker;
                        
                        // Jika sudah ada latitude/longitude, tampilkan marker
                        if (latInput && lngInput && latInput !== '' && lngInput !== '') {
                            marker = L.marker([defaultLat, defaultLng]).addTo(map);
                            marker.bindPopup("Lokasi Perumahan").openPopup();
                        }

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

                {{-- Card: Deskripsi + Aksi --}}
                <div class="cr-card">
                    <div class="cr-card-title">
                        <span class="cr-card-title-dot" style="background:#a855f7;"></span>
                        Deskripsi
                    </div>

                    <div class="cr-field-group">
                        <label class="cr-label" for="description">Deskripsi Perumahan</label>
                        <textarea id="description" name="description"
                                  class="cr-textarea @error('description') is-error @enderror"
                                  style="height:150px;"
                                  placeholder="Tuliskan deskripsi, fasilitas, dan keunggulan perumahan...">{{ old('description', $housing->description) }}</textarea>
                        @error('description')<p class="cr-error-msg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $message }}</p>@enderror
                    </div>

                    <div class="cr-actions">
                        <button type="submit" class="btn-cr-submit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            Update Perumahan
                        </button>
                        <a href="/admin/housing" class="btn-cr-cancel">Batal</a>
                    </div>
                </div>

            </div>

            {{-- ── Kolom Kanan ── --}}
            <div class="cr-animate">

                {{-- Upload Gambar --}}
                <div class="cr-card">
                    <div class="cr-card-title">
                        <span class="cr-card-title-dot" style="background:#ea580c;"></span>
                        Foto Perumahan
                    </div>

                    {{-- Gambar saat ini --}}
                    @if($housing->image)
                    <div class="cr-existing-img-wrap">
                        <img src="{{ asset('storage/' . $housing->image) }}"
                             alt="{{ $housing->name }}" class="cr-existing-img">
                        <span class="cr-existing-label">Foto saat ini</span>
                    </div>
                    @else
                    <div style="background:#f8fafc; border-radius:12px; height:120px; display:flex; align-items:center; justify-content:center; margin-bottom:14px; border:1.5px dashed #e2e8f0;">
                        <span style="font-size:13px; color:#b0b8c8; font-weight:500;">Belum ada foto</span>
                    </div>
                    @endif

                    {{-- Upload baru --}}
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
                        <p class="cr-upload-title">Ganti foto (opsional)</p>
                        <p class="cr-upload-sub">Biarkan kosong jika tidak ingin mengganti</p>
                    </div>

                    <div class="cr-preview-wrap" id="previewWrap">
                        <img src="" alt="Preview baru" class="cr-preview-img" id="previewImg">
                        <button type="button" class="cr-preview-remove" id="removeImg">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"/>
                                <line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </button>
                    </div>
                    @error('image')<p class="cr-error-msg mt-2"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $message }}</p>@enderror
                </div>

                {{-- Tips --}}
                <div class="cr-tips mt-4">
                    <p class="cr-tips-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        Catatan Edit
                    </p>
                    <ul class="cr-tips-list">
                        <li>Perubahan nama akan langsung terlihat di halaman depan dan daftar booking.</li>
                        <li>Pastikan range harga sudah sesuai harga terbaru dari developer.</li>
                        <li>Foto baru hanya diperlukan jika ingin mengganti foto yang sudah ada.</li>
                        <li>Status "Sold" akan otomatis menyembunyikan perumahan dari hasil pencarian.</li>
                    </ul>
                </div>

            </div>

        </div>
    </form>

</div>
</div>{{-- .admin-main-content --}}

<script>
(function () {
    const input = document.getElementById('imageInput');
    const wrap  = document.getElementById('previewWrap');
    const img   = document.getElementById('previewImg');
    const del   = document.getElementById('removeImg');
    const area  = document.getElementById('uploadArea');

    function showPreview(file) {
        if (!file || !file.type.startsWith('image/')) return;
        const r = new FileReader();
        r.onload = e => { img.src = e.target.result; wrap.classList.add('show'); };
        r.readAsDataURL(file);
    }

    if (input) input.addEventListener('change', () => showPreview(input.files[0]));
    if (del) del.addEventListener('click', () => { input.value = ''; img.src = ''; wrap.classList.remove('show'); });

    if (area) {
        area.addEventListener('dragover',  e => { e.preventDefault(); area.classList.add('drag-over'); });
        area.addEventListener('dragleave', () => area.classList.remove('drag-over'));
        area.addEventListener('drop', e => {
            e.preventDefault(); area.classList.remove('drag-over');
            const f = e.dataTransfer.files[0];
            if (f) {
                const dt = new DataTransfer();
                dt.items.add(f);
                input.files = dt.files;
                showPreview(f);
            }
        });
    }
})();
</script>

@endsection