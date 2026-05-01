<style>
    /* ============================================================
       SIDEBAR - TemuHunian Admin
       Konsisten: navy #1a2b4a | biru #1a3a7a | hijau #eef4ee
    ============================================================ */
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --sidebar-w:      260px;
        --sidebar-w-mini: 72px;
        --transition:     0.36s cubic-bezier(0.65, 0, 0.35, 1);
        --fade-transition: 0.2s ease;
    }

    * { box-sizing: border-box; }

    /* Matikan semua transisi saat inisialisasi (anti-FOUC) */
    .sb-no-transition,
    .sb-no-transition * {
        transition: none !important;
    }

    /* ── Sidebar wrapper ── */
    #adminSidebar {
        width: var(--sidebar-w);
        min-height: 100vh;
        background: #1a2b4a;
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        transition: width var(--transition);
        overflow: hidden;
        box-shadow: 4px 0 24px rgba(10, 18, 45, 0.18);
        will-change: width;
    }

    /* State tersembunyi → mini rail */
    #adminSidebar.collapsed,
    html.sb-collapsed #adminSidebar {
        width: var(--sidebar-w-mini);
    }

    /* ── Brand ── */
    .sb-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 18px;
        border-bottom: 1px solid rgba(255,255,255,0.08);
        text-decoration: none;
        flex-shrink: 0;
        white-space: nowrap;
        overflow: hidden;
        transition: padding var(--transition), justify-content var(--transition);
        min-height: 80px;
    }

    #adminSidebar.collapsed .sb-brand,
    html.sb-collapsed #adminSidebar .sb-brand {
        justify-content: center;
        padding: 20px 0;
        gap: 0;
    }

    .sb-brand-icon {
        width: 38px;
        height: 38px;
        background: #1a3a7a;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background var(--transition);
    }

    .sb-brand-icon svg {
        width: 20px;
        height: 20px;
        color: #ffffff;
    }

    .sb-brand-text {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 18px;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.3px;
        opacity: 1;
        max-width: 160px;
        transition: opacity var(--transition), max-width var(--transition);
        white-space: nowrap;
        overflow: hidden;
    }

    #adminSidebar.collapsed .sb-brand-text,
    html.sb-collapsed #adminSidebar .sb-brand-text {
        opacity: 0;
        max-width: 0;
        overflow: hidden;
    }

    .navbar-logo {
        width: 55px;
        height: 55px;
    }

    /* Mobile: menu dropdown vertikal */
        @media (max-width: 991px) {
        .navbar-logo { width: 38px; height: 38px; }
        }

        /* Sangat kecil (< 400px) */
        @media (max-width: 400px) {
            .navbar-logo { width: 32px; height: 32px; }
        }
    /* ── Nav ── */
    .sb-nav {
        flex: 1;
        padding: 16px 10px;
        overflow-y: auto;
        overflow-x: hidden;
        list-style: none;
        margin: 0;
    }

    .sb-nav::-webkit-scrollbar { width: 4px; }
    .sb-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 4px; }

    .sb-section-label {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.28);
        padding: 10px 10px 6px;
        white-space: nowrap;
        overflow: hidden;
        opacity: 1;
        max-height: 40px;
        transition: opacity var(--transition), max-height var(--transition), padding var(--transition);
    }

    #adminSidebar.collapsed .sb-section-label,
    html.sb-collapsed #adminSidebar .sb-section-label {
        opacity: 0;
        max-height: 0;
        padding-top: 0;
        padding-bottom: 0;
        pointer-events: none;
    }

    /* Nav item */
    .sb-nav-item {
        margin-bottom: 2px;
    }

    .sb-nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 12px;
        border-radius: 12px;
        text-decoration: none;
        color: rgba(255,255,255,0.62);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        transition: background 0.2s ease, color 0.2s ease, padding var(--transition), justify-content var(--transition);
        position: relative;
    }

    .sb-nav-link:hover {
        background: rgba(255,255,255,0.08);
        color: #ffffff;
    }

    .sb-nav-link.active {
        background: #1a3a7a;
        color: #ffffff;
        box-shadow: 0 4px 16px rgba(26,58,122,0.35);
    }

    /* Ikon nav */
    .sb-nav-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    /* Label nav - sembunyikan saat collapsed */
    .sb-nav-label {
        opacity: 1;
        max-width: 160px;
        transition: opacity var(--transition), max-width var(--transition);
        white-space: nowrap;
        overflow: hidden;
        flex-shrink: 0;
    }

    #adminSidebar.collapsed .sb-nav-label,
    html.sb-collapsed #adminSidebar .sb-nav-label {
        opacity: 0;
        max-width: 0;
        pointer-events: none;
    }

    /* Collapsed: center icon tanpa jump */
    #adminSidebar.collapsed .sb-nav-link,
    html.sb-collapsed #adminSidebar .sb-nav-link {
        padding: 11px;
        justify-content: center;
        gap: 0;
    }

    #adminSidebar.collapsed .sb-nav-link::after {
        content: attr(data-tooltip);
        position: fixed;
        left: calc(var(--sidebar-w-mini) + 10px);
        background: #1a2b4a;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 8px;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        box-shadow: 0 4px 16px rgba(0,0,0,0.3);
        transition: opacity 0.15s ease;
        z-index: 2000;
        transform: translateY(-50%);
        top: 50%;
        border: 1px solid rgba(255,255,255,0.08);
    }

    #adminSidebar.collapsed .sb-nav-link:hover::after {
        opacity: 1;
    }

    /* ── Divider ── */
    .sb-divider {
        height: 1px;
        background: rgba(255,255,255,0.08);
        margin: 10px 10px;
    }

    /* ── Logout (merah) ── */
    .sb-nav-link.logout {
        color: rgba(248, 113, 113, 0.75);
    }

    .sb-nav-link.logout:hover {
        background: rgba(239, 68, 68, 0.12);
        color: #fca5a5;
    }

    /* ── Toggle Button ── */
    #sbToggleBtn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 18px;
        border-top: 1px solid rgba(255,255,255,0.08);
        background: transparent;
        border-left: none;
        border-right: none;
        border-bottom: none;
        cursor: pointer;
        width: 100%;
        color: rgba(255,255,255,0.45);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        transition: color 0.2s ease, background 0.2s ease, padding var(--transition), justify-content var(--transition), gap var(--transition);
        flex-shrink: 0;
        justify-content: flex-start;
    }

    #adminSidebar.collapsed #sbToggleBtn {
        justify-content: center;
        padding: 16px;
        gap: 0;
    }
    #sbToggleBtn:hover {
        color: #ffffff;
        background: rgba(255,255,255,0.06);
    }

    .sb-toggle-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        transition: transform var(--transition);
    }

    #adminSidebar.collapsed .sb-toggle-icon {
        transform: rotate(180deg);
    }

    .sb-toggle-label {
        opacity: 1;
        max-width: 160px;
        overflow: hidden;
        transition: opacity var(--transition), max-width var(--transition);
        white-space: nowrap;
    }

    #adminSidebar.collapsed .sb-toggle-label {
        opacity: 0;
        max-width: 0;
        pointer-events: none;
    }

    /* ── Overlay mobile ── */
    #sbOverlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(10, 18, 45, 0.5);
        z-index: 999;
        backdrop-filter: blur(2px);
        transition: opacity 0.3s ease;
    }

    /* ── Main content margin - digerakkan oleh class di html element ── */
    .admin-main-content {
        margin-left: var(--sidebar-w);
        transition: margin-left var(--transition);
        min-height: 100vh;
    }

    /* html.sb-collapsed → semua halaman langsung ikut */
    html.sb-collapsed .admin-main-content {
        margin-left: var(--sidebar-w-mini);
    }

    /* Tetap support class di element langsung (backward compat) */
    .admin-main-content.sidebar-collapsed {
        margin-left: var(--sidebar-w-mini);
    }

    /* ── Responsive mobile ── */
    @media (max-width: 768px) {
        #adminSidebar {
            width: var(--sidebar-w) !important;
            transform: translateX(-100%);
            transition: transform var(--transition);
        }

        #adminSidebar.mobile-open {
            transform: translateX(0);
        }

        #adminSidebar.collapsed {
            width: var(--sidebar-w) !important;
        }

        #sbOverlay { display: block; opacity: 0; pointer-events: none; }
        #sbOverlay.visible { opacity: 1; pointer-events: all; }

        .admin-main-content,
        html.sb-collapsed .admin-main-content,
        .admin-main-content.sidebar-collapsed {
            margin-left: 0 !important;
        }

        .sb-mobile-toggle {
            display: flex !important;
        }
    }

    /* Tombol hamburger mobile (di header admin) */
    .sb-mobile-toggle {
        display: none;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #1a3a7a;
        border: none;
        cursor: pointer;
        color: #ffffff;
    }
</style>

{{-- ================================================================
     ANTI-FOUC: Set class di <html> SEBELUM sidebar render
     Sehingga tidak ada flash dari expanded → collapsed
================================================================ --}}
<script>
(function() {
    if (window.innerWidth > 768 && localStorage.getItem('sb_collapsed') === '1') {
        document.documentElement.classList.add('sb-collapsed');
    }
})();
</script>

{{-- ── Overlay mobile ── --}}
<div id="sbOverlay"></div>

{{-- ================================================================
     SIDEBAR
================================================================ --}}
<div id="adminSidebar">

    {{-- Brand --}}
    <a href="/admin/dashboard" class="sb-brand">
        <img src="{{ asset('asset/img/LogoTemuHunianlight.png') }}" 
         alt="Logo TemuHunian" 
         class="navbar-logo">
        <span class="sb-brand-text">TemuHunian</span>
    </a>

    {{-- Nav utama --}}
    <ul class="sb-nav">

        <li><p class="sb-section-label">Menu Utama</p></li>

        {{-- Dashboard --}}
        <li class="sb-nav-item">
            <a href="/admin/dashboard"
               class="sb-nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"
               data-tooltip="Dashboard">
                <svg class="sb-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                <span class="sb-nav-label">Dashboard</span>
            </a>
        </li>

        <li><div class="sb-divider"></div></li>
        <li><p class="sb-section-label">Manajemen</p></li>

        {{-- Housing Projects --}}
        <li class="sb-nav-item">
            <a href="/admin/housing"
               class="sb-nav-link {{ request()->is('admin/housing*') ? 'active' : '' }}"
               data-tooltip="Housing Projects">
                <svg class="sb-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                    <path d="M9 21V12h6v9"/>
                </svg>
                <span class="sb-nav-label">Housing Projects</span>
            </a>
        </li>

        {{-- House Types --}}
        <li class="sb-nav-item">
            <a href="/admin/house-types"
               class="sb-nav-link {{ request()->is('admin/house-types*') ? 'active' : '' }}"
               data-tooltip="House Types">
                <svg class="sb-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/>
                </svg>
                <span class="sb-nav-label">House Types</span>
            </a>
        </li>

        {{-- Booking Schedule --}}
        <li class="sb-nav-item">
            <a href="{{ route('admin.bookings.index') }}"
               class="sb-nav-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}"
               data-tooltip="Booking Schedule">
                <svg class="sb-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                    <path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/>
                </svg>
                <span class="sb-nav-label">Booking Schedule</span>
            </a>
        </li>

        <li><div class="sb-divider"></div></li>
        <li><p class="sb-section-label">Akun</p></li>

        {{-- Logout --}}
        <li class="sb-nav-item">
            <a href="/admin/logout"
               class="sb-nav-link logout"
               data-tooltip="Logout">
                <svg class="sb-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span class="sb-nav-label">Logout</span>
            </a>
        </li>

    </ul>

    {{-- Tombol collapse/expand ── --}}
    <button id="sbToggleBtn" aria-label="Toggle sidebar">
        <svg class="sb-toggle-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        <span class="sb-toggle-label">Sembunyikan</span>
    </button>

</div>

{{-- Anti-FOUC: terapkan collapsed TANPA animasi sebelum browser paint pertama --}}
<script>
(function() {
    var sb = document.getElementById('adminSidebar');
    if (!sb) return;
    var isMobile = window.innerWidth <= 768;
    if (!isMobile && localStorage.getItem('sb_collapsed') === '1') {
        /* Tambah class no-transition ke sidebar agar tidak ada flash animasi */
        sb.classList.add('sb-no-transition', 'collapsed');
        /* Paksa reflow agar browser terapkan style sebelum frame berikutnya */
        sb.getBoundingClientRect();
        /* Lepas no-transition setelah 2 frame — transisi normal bisa aktif kembali */
        requestAnimationFrame(function() {
            requestAnimationFrame(function() {
                sb.classList.remove('sb-no-transition');
            });
        });
    }
})();
</script>
<script>
(function () {
    const sidebar   = document.getElementById('adminSidebar');
    const toggleBtn = document.getElementById('sbToggleBtn');
    const overlay   = document.getElementById('sbOverlay');
    const STORAGE   = 'sb_collapsed';
    const isMobile  = () => window.innerWidth <= 768;

    if (!sidebar || !toggleBtn) return;

    /* ── syncMainContent: pakai html element sebagai state carrier
       sehingga berlaku untuk SEMUA halaman tanpa perlu tunggu DOM ── */
    function syncMainContent(collapsed) {
        /* 1. Tandai di <html> → CSS langsung berlaku di semua halaman */
        document.documentElement.classList.toggle('sb-collapsed', collapsed);

        /* 2. Juga tandai di .admin-main-content jika ada (backward compat) */
        const main = document.querySelector('.admin-main-content');
        if (main) main.classList.toggle('sidebar-collapsed', collapsed);
    }

    /* Sync main content berdasarkan state sidebar saat ini (sudah diterapkan oleh anti-FOUC) */
    const initCollapsed = sidebar.classList.contains('collapsed');
    syncMainContent(initCollapsed);

    /* Jalankan lagi setelah DOM penuh untuk pastikan .admin-main-content tertangkap */
    document.addEventListener('DOMContentLoaded', function () {
        if (isMobile()) return;
        const isCollapsed = sidebar.classList.contains('collapsed');
        syncMainContent(isCollapsed);
    });

    /* ── Toggle ── */
    toggleBtn.addEventListener('click', function () {
        if (isMobile()) {
            closeMobile();
        } else {
            const isCollapsed = sidebar.classList.toggle('collapsed');
            localStorage.setItem(STORAGE, isCollapsed ? '1' : '0');
            syncMainContent(isCollapsed);
        }
    });

    /* ── Overlay mobile ── */
    overlay.addEventListener('click', closeMobile);

    /* ── Tutup sidebar mobile ── */
    function closeMobile() {
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('visible');
        document.body.style.overflow = '';
    }

    /* ── Buka sidebar mobile (dipanggil dari hamburger di layout) ── */
    window.openAdminSidebar = function () {
        sidebar.classList.add('mobile-open');
        overlay.classList.add('visible');
        document.body.style.overflow = 'hidden';
    };

    /* ── Handle resize (desktop ↔ mobile) ── */
    window.addEventListener('resize', function () {
        if (!isMobile()) {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('visible');
            document.body.style.overflow = '';
            const saved = localStorage.getItem(STORAGE) === '1';
            sidebar.classList.toggle('collapsed', saved);
            syncMainContent(saved);
        } else {
            syncMainContent(false);
        }
    });
})();
</script>