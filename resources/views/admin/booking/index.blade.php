@extends('admin.layout.app')

@section('content')

<style>
    .bk-wrapper { padding:32px 36px; background-color:#f4f7f4; min-height:100vh; font-family:'Plus Jakarta Sans',sans-serif; overflow-x:hidden; }
    .admin-main-content { margin-left:260px; transition:margin-left 0.38s cubic-bezier(0.77,0,0.18,1); min-height:100vh; }
    html.sb-collapsed .admin-main-content, .admin-main-content.sidebar-collapsed { margin-left:72px; }
    @media(max-width:768px){ .admin-main-content,html.sb-collapsed .admin-main-content,.admin-main-content.sidebar-collapsed{margin-left:0!important;} .bk-wrapper{padding:20px 16px;} }

    .bk-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:16px;}
    .bk-breadcrumb{font-size:12px;font-weight:600;color:#8a95a8;letter-spacing:.4px;text-transform:uppercase;margin-bottom:4px;}
    .bk-breadcrumb span{color:#1a3a7a;}
    .bk-title{font-size:26px;font-weight:800;color:#1a2b4a;letter-spacing:-.5px;margin:0;}
    .bk-subtitle{font-size:13px;color:#8a95a8;font-weight:500;margin-top:4px;}

    .bk-stats{display:flex;gap:14px;margin-bottom:24px;flex-wrap:wrap;}
    .bk-stat-pill{display:flex;align-items:center;gap:8px;background:#fff;border:1.5px solid #eaeff4;border-radius:12px;padding:10px 18px;font-size:13px;font-weight:600;color:#1a2b4a;}
    .bk-stat-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;}
    .bk-stat-num{font-size:16px;font-weight:800;}

    .bk-toolbar{display:flex;align-items:center;gap:12px;margin-bottom:20px;}
    .bk-search-wrap{position:relative;flex:1;min-width:220px;}
    .bk-search-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:#8a95a8;pointer-events:none;}
    .bk-search-input{width:100%;height:42px;padding:0 14px 0 40px;border:1.5px solid #e2e8f0;border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:500;color:#1a2b4a;background:#fff;outline:none;transition:border-color .2s,box-shadow .2s;}
    .bk-search-input::placeholder{color:#b0b8c8;}
    .bk-search-input:focus{border-color:#1a3a7a;box-shadow:0 0 0 3px rgba(26,58,122,.08);}

    .bk-table-card{background:#fff;border-radius:18px;border:1.5px solid #eaeff4;overflow:hidden;box-shadow:0 4px 20px rgba(10,18,45,.05);}
    .bk-table-scroll{overflow-x:auto;width:100%;scrollbar-width:thin;scrollbar-color:#d0daf0 transparent;}
    .bk-table-scroll::-webkit-scrollbar{height:5px;}
    .bk-table-scroll::-webkit-scrollbar-thumb{background:#d0daf0;border-radius:99px;}
    .bk-table-scroll::-webkit-scrollbar-thumb:hover{background:#1a3a7a;}
    .bk-table{width:100%;border-collapse:collapse;font-family:'Plus Jakarta Sans',sans-serif;min-width:860px;}
    .bk-table thead tr{background:#f8fafc;border-bottom:2px solid #eaeff4;}
    .bk-table thead th{padding:14px 18px;font-size:11px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:#8a95a8;white-space:nowrap;}
    .bk-table thead th:last-child{text-align:center;}
    .bk-table tbody tr{border-bottom:1px solid #f1f5f9;transition:background .15s;}
    .bk-table tbody tr:last-child{border-bottom:none;}
    .bk-table tbody tr:hover{background:#f8faff;}
    .bk-table tbody td{padding:15px 18px;font-size:14px;color:#1a2b4a;vertical-align:middle;}

    .bk-code{font-family:'Courier New',monospace;font-size:13px;font-weight:700;color:#1a3a7a;background:#eef2ff;padding:4px 10px;border-radius:7px;letter-spacing:.5px;white-space:nowrap;}
    .bk-visitor{display:flex;align-items:center;gap:10px;}
    .bk-visitor-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#1a2b4a,#1a3a7a);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;color:#fff;flex-shrink:0;}
    .bk-prop-cell{display:flex;align-items:center;gap:8px;}
    .bk-prop-icon{width:28px;height:28px;border-radius:8px;background:#eef2ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
    .bk-prop-icon svg{width:14px;height:14px;color:#1a3a7a;}

    .bk-status{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:700;padding:5px 12px;border-radius:999px;white-space:nowrap;}
    .bk-status svg{width:11px;height:11px;}
    .bk-status-pending{background:#fff7ed;color:#ea580c;border:1px solid #fed7aa;}
    .bk-status-confirmed{background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;}
    .bk-status-cancelled{background:#fef2f2;color:#dc2626;border:1px solid #fecaca;}

    .btn-bk-detail{display:inline-flex;align-items:center;gap:5px;background:#eef2ff;color:#1a3a7a;border:1.5px solid #c7d2fe;border-radius:8px;font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:700;padding:7px 14px;text-decoration:none;transition:all .2s;}
    .btn-bk-detail:hover{background:#1a3a7a;color:#fff;border-color:#1a3a7a;transform:translateY(-1px);}
    .btn-bk-detail svg{width:13px;height:13px;}

    .bk-empty{text-align:center;padding:72px 20px;color:#b0b8c8;}
    .bk-empty-icon{width:64px;height:64px;background:#f1f5f9;border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;}
    .bk-empty-icon svg{width:32px;height:32px;color:#c8d0dc;}
    .bk-empty-title{font-size:15px;font-weight:700;color:#8a95a8;margin-bottom:4px;}
    .bk-empty-sub{font-size:13px;color:#b0b8c8;}

    .bk-pagination{padding:16px 20px;border-top:1px solid #f1f5f9;}

    .bk-animate{animation:bkFadeUp .4s ease both;}
    .bk-animate:nth-child(1){animation-delay:.04s;}
    .bk-animate:nth-child(2){animation-delay:.08s;}
    .bk-animate:nth-child(3){animation-delay:.12s;}
    .bk-animate:nth-child(4){animation-delay:.16s;}
    @keyframes bkFadeUp{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);}}
</style>

<div class="admin-main-content">
<div class="bk-wrapper">

    <div class="bk-header bk-animate">
        <div>
            <p class="bk-breadcrumb">Admin / <span>Booking Schedule</span></p>
            <h1 class="bk-title">Data Booking</h1>
            <p class="bk-subtitle">Kelola seluruh jadwal kunjungan dan status booking tamu.</p>
        </div>
    </div>

    <div class="bk-stats bk-animate">
        <div class="bk-stat-pill">
            <span class="bk-stat-dot" style="background:#1a3a7a;"></span>
            <span class="bk-stat-num">{{ $bookings->total() }}</span>
            Total Booking
        </div>
        <div class="bk-stat-pill">
            <span class="bk-stat-dot" style="background:#f97316;"></span>
            <span class="bk-stat-num" style="color:#ea580c;">{{ $bookings->where('status','pending')->count() }}</span>
            Pending
        </div>
        <div class="bk-stat-pill">
            <span class="bk-stat-dot" style="background:#22c55e;"></span>
            <span class="bk-stat-num" style="color:#16a34a;">{{ $bookings->where('status','confirmed')->count() }}</span>
            Confirmed
        </div>
        <div class="bk-stat-pill">
            <span class="bk-stat-dot" style="background:#ef4444;"></span>
            <span class="bk-stat-num" style="color:#dc2626;">{{ $bookings->where('status','cancelled')->count() }}</span>
            Cancelled
        </div>
    </div>

    <div class="bk-toolbar bk-animate">
        <div class="bk-search-wrap">
            <svg class="bk-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" class="bk-search-input" id="bkSearch" placeholder="Cari kode, nama, atau perumahan...">
        </div>
    </div>

    <div class="bk-table-card bk-animate">
        <div class="bk-table-scroll">
            <table class="bk-table">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pengunjung</th>
                        <th>Perumahan & Tipe</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="bkTableBody">
                    @forelse($bookings as $b)
                    <tr class="bk-tr">
                        <td><span class="bk-code">{{ $b->booking_code }}</span></td>

                        <td>
                            <div class="bk-visitor">
                                <div class="bk-visitor-avatar">{{ strtoupper(substr($b->visitor_name,0,1)) }}</div>
                                <div>
                                    <p style="font-size:14px;font-weight:700;color:#1a2b4a;margin:0;">{{ $b->visitor_name }}</p>
                                    <p style="font-size:11px;color:#8a95a8;margin:0;font-weight:500;">{{ $b->visitor_phone }}</p>
                                </div>
                            </div>
                        </td>

                        <td>
                            <div class="bk-prop-cell">
                                <div class="bk-prop-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/><path d="M9 21V12h6v9"/></svg>
                                </div>
                                <div>
                                    <p style="font-size:13px;font-weight:600;color:#1a2b4a;margin:0;">{{ $b->housingProject->name ?? '-' }}</p>
                                    <p style="font-size:11px;color:#8a95a8;margin:0;font-weight:500;">Tipe: {{ $b->houseType->name ?? '-' }}</p>
                                </div>
                            </div>
                        </td>

                        <td>
                            <p style="font-size:13px;font-weight:700;color:#1a2b4a;margin:0;">{{ \Carbon\Carbon::parse($b->schedule_date)->format('d M Y') }}</p>
                            <p style="font-size:11px;color:#8a95a8;margin:0;font-weight:500;">{{ \Carbon\Carbon::parse($b->schedule_time)->format('H:i') }} WIB</p>
                        </td>

                        <td>
                            @if($b->status=='confirmed')
                                <span class="bk-status bk-status-confirmed"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Confirmed</span>
                            @elseif($b->status=='cancelled')
                                <span class="bk-status bk-status-cancelled"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>Cancelled</span>
                            @else
                                <span class="bk-status bk-status-pending"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>Pending</span>
                            @endif
                        </td>

                        <td style="text-align:center;">
                            <a href="/admin/booking/{{ $b->id }}" class="btn-bk-detail">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding:0;border:none;">
                            <div class="bk-empty">
                                <div class="bk-empty-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
                                <p class="bk-empty-title">Belum ada data booking</p>
                                <p class="bk-empty-sub">Booking dari tamu akan muncul di sini secara otomatis.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bookings->hasPages())
        <div class="bk-pagination">{{ $bookings->links() }}</div>
        @endif
    </div>

</div>
</div>

<script>
const bkSearch = document.getElementById('bkSearch');
const bkRows   = document.querySelectorAll('.bk-tr');
if (bkSearch) {
    bkSearch.addEventListener('input', function () {
        const q = this.value.toLowerCase();
        bkRows.forEach(r => { r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none'; });
    });
}
</script>

@endsection