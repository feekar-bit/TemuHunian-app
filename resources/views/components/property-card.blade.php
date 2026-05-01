@push('styles')
    <style>
/* ── Property Card ── */
    .prop-card {
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        border: 1.5px solid #eaeff4;
        box-shadow: 0 4px 20px rgba(10,18,45,0.06);
        transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .prop-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 48px rgba(10,18,45,0.13);
        border-color: #c7d2fe;
    }

    .prop-card-img-wrap {
        position: relative;
        overflow: hidden;
        height: 220px;
        flex-shrink: 0;
    }

    .prop-card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .prop-card:hover .prop-card-img {
        transform: scale(1.05);
    }

    /* Status badge di atas foto */
    .prop-status-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        font-size: 11px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 999px;
        letter-spacing: 0.3px;
        backdrop-filter: blur(4px);
    }

    .prop-status-available {
        background: rgba(22, 163, 74, 0.90);
        color: #ffffff;
    }

    .prop-status-sold {
        background: rgba(220, 38, 38, 0.90);
        color: #ffffff;
    }

    .prop-status-preorder {
        background: rgba(234, 88, 12, 0.90);
        color: #ffffff;
    }

    .prop-card-body {
        padding: 20px 22px 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .prop-card-name {
        font-size: 17px;
        font-weight: 800;
        color: #1a2b4a;
        letter-spacing: -0.3px;
        margin-bottom: 6px;
        line-height: 1.3;
    }

    .prop-card-location {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 13px;
        color: #6b7a94;
        font-weight: 500;
        margin-bottom: 16px;
    }

    .prop-card-location svg {
        width: 13px;
        height: 13px;
        color: #8a95a8;
        flex-shrink: 0;
    }

    .prop-card-price {
        font-size: 15px;
        font-weight: 800;
        color: #1a3a7a;
        letter-spacing: -0.2px;
        margin-bottom: 18px;
    }

    .prop-card-price small {
        font-size: 11px;
        font-weight: 600;
        color: #8a95a8;
        margin-right: 2px;
        letter-spacing: 0;
    }

    .prop-card-footer {
        margin-top: auto;
    }

    .btn-prop-detail {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        height: 44px;
        background: #1a3a7a;
        color: #ffffff;
        border: none;
        border-radius: 11px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.2s, transform 0.15s;
    }

    .btn-prop-detail:hover {
        background: #142d61;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-prop-detail svg { width: 15px; height: 15px; }

    /* ── Animasi card masuk ── */
    .prop-card-wrap {
        animation: propFadeUp 0.4s ease both;
    }

</style>
@endpush

@push('scripts')
<script>
/* ── Live search perumahan ── */
const propSearch = document.getElementById('propSearch');
const propCards  = document.querySelectorAll('#propGrid [data-name]');

if (propSearch) {
    propSearch.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        propCards.forEach(function (card) {
            const name = card.dataset.name || '';
            const city = card.dataset.city || '';
            card.style.display = (name.includes(q) || city.includes(q)) ? '' : 'none';
        });
    });
}
</script>
@endpush

<div class="col-12 col-md-6 col-lg-4 prop-card-wrap"
                     style="animation-delay: {{ $index * 0.06 }}s"
                     data-name="{{ strtolower($project->name) }}"
                     data-city="{{ strtolower($project->city) }}">
                    <div class="prop-card">

                        {{-- Gambar --}}
                        <div class="prop-card-img-wrap">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}"
                                     alt="{{ $project->name }}" class="prop-card-img">
                            @else
                                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&q=80"
                                     alt="{{ $project->name }}" class="prop-card-img">
                            @endif

                            {{-- Status badge --}}
                            <span class="prop-status-badge
                                @if($project->status == 'available') prop-status-available
                                @elseif($project->status == 'sold') prop-status-sold
                                @else prop-status-preorder
                                @endif">
                                {{ ucfirst($project->status) }}
                            </span>
                        </div>

                        {{-- Body --}}
                        <div class="prop-card-body">
                            <h3 class="prop-card-name">{{ $project->name }}</h3>

                            <div class="prop-card-location">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
                                {{ $project->district }}, {{ $project->city }}
                            </div>

                            <div class="prop-card-price">
                                <small>Rp</small>{{ number_format($project->price_start) }}
                                <small style="font-size:12px;color:#8a95a8;font-weight:400;"> – Rp</small>{{ number_format($project->price_end) }}
                            </div>

                            <div class="prop-card-footer">
                                <a href="{{ route('perumahan.show', $project->id) }}" class="btn-prop-detail">
                                    Lihat Detail
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="prop-empty">
                        <div class="prop-empty-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/><path d="M9 21V12h6v9"/></svg>
                        </div>
                        <p class="prop-empty-title">Belum ada data perumahan</p>
                        <p class="prop-empty-sub">Perumahan akan tampil disini setelah ditambahkan oleh admin.</p>
                    </div>
                </div>