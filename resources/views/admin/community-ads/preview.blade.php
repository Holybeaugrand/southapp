@extends('layouts.admin')

@section('content')
@php
    $slot    = $communityAd->slots->first();
    $slotType = $slot ? $slot->type : 'banner';
    $asset   = $communityAd->getPrimaryAsset();
    $assetUrl = $asset ? asset('storage/' . $asset->image_path) : null;
@endphp

<div class="mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('admin.community-ads.index') }}" class="sa-btn sa-btn-ghost sa-btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1 class="mb-0">Preview: {{ $communityAd->title }}</h1>
            <p class="text-secondary mb-0" style="font-size:0.875rem;">
                How this ad renders on the frontend
            </p>
        </div>
        <div class="ms-auto d-flex gap-2">
            <a href="{{ route('admin.community-ads.edit', $communityAd) }}" class="sa-btn sa-btn-red sa-btn-sm">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>
</div>

<div class="row g-4">

    {{-- ── Preview Panel ── --}}
    <div class="col-lg-8">
        <div class="sa-card sa-card-body">

            {{-- Device switcher --}}
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                <h3 class="mb-0" style="font-size:0.875rem;font-weight:700;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;">
                    <i class="bi bi-eye"></i> Live Preview
                </h3>
                <div style="display:flex;gap:0;border:1px solid var(--sa-border);border-radius:var(--sa-radius-sm);overflow:hidden;">
                    @foreach(['desktop' => ['bi-display','Desktop','1200px'], 'tablet' => ['bi-tablet','Tablet','768px'], 'mobile' => ['bi-phone','Mobile','390px']] as $dev => [$icon, $label, $w])
                    <button type="button"
                            onclick="setPreviewDevice('{{$dev}}','{{$w}}')"
                            id="pvBtn{{$dev}}"
                            style="padding:0.5rem 0.875rem;border:none;background:{{ $dev==='desktop' ? 'var(--sa-red)':'var(--sa-card)' }};color:{{ $dev==='desktop' ? '#fff':'var(--sa-text-muted)' }};font-size:0.8125rem;font-weight:600;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;gap:0.375rem;">
                        <i class="bi {{ $icon }}"></i> {{ $label }}
                    </button>
                    @endforeach
                </div>
            </div>

            {{-- Device frame --}}
            <div id="previewViewport"
                 style="background:#F0EDE9;border-radius:16px;padding:2rem 1.5rem;min-height:300px;transition:all 0.3s ease;display:flex;justify-content:center;align-items:flex-start;overflow:hidden;">
                <div id="previewFrame" style="width:100%;max-width:1200px;transition:max-width 0.3s ease;">

                    {{-- Simulated page context bars --}}
                    <div style="display:flex;gap:0.5rem;margin-bottom:1.25rem;opacity:0.35;">
                        <div style="height:12px;border-radius:6px;background:#9A9A9A;flex:3;"></div>
                        <div style="height:12px;border-radius:6px;background:#9A9A9A;flex:2;"></div>
                        <div style="height:12px;border-radius:6px;background:#9A9A9A;flex:1;"></div>
                    </div>

                    {{-- ── Ad Render ── --}}
                    <div class="sa-preview-ad-wrap">

                        @if($slotType === 'banner' || $slotType === 'hero')
                        <div class="sa-ad-banner" style="border-radius:16px;">
                            @if($assetUrl)
                            <a class="sa-ad-link" href="#" onclick="return false;" style="cursor:default;">
                                <img src="{{ $assetUrl }}"
                                     alt="{{ $communityAd->headline }}"
                                     class="sa-ad-img"
                                     style="height:var(--preview-img-h, 220px);">
                                @if($communityAd->headline || $communityAd->cta_text)
                                <div class="sa-ad-overlay">
                                    <div class="sa-ad-overlay-inner">
                                        @if($communityAd->headline)
                                            <p class="sa-ad-headline">{{ $communityAd->headline }}</p>
                                        @endif
                                        @if($communityAd->description)
                                            <p class="sa-ad-desc">{{ Str::limit($communityAd->description,120) }}</p>
                                        @endif
                                        @if($communityAd->cta_text)
                                            <span class="sa-ad-cta-pill">{{ $communityAd->cta_text }}</span>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </a>
                            @else
                            <div style="height:var(--preview-img-h,220px);background:linear-gradient(135deg,#A62C2C,#c94040);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);font-size:0.875rem;gap:0.5rem;">
                                <i class="bi bi-image"></i> No banner image
                            </div>
                            @endif
                            <span class="sa-ad-badge">Sponsored</span>
                        </div>

                        @elseif($slotType === 'card')
                        <div class="sa-ad-card" style="max-width:360px;margin:0 auto;border-radius:16px;">
                            @if($assetUrl)
                            <div class="sa-ad-card-media" style="height:var(--preview-img-h,200px);">
                                <img src="{{ $assetUrl }}" alt="{{ $communityAd->headline }}">
                                <span class="sa-ad-badge">Sponsored</span>
                            </div>
                            @endif
                            <div class="sa-ad-card-body">
                                @if($communityAd->headline)
                                    <h4 class="sa-ad-card-title">{{ $communityAd->headline }}</h4>
                                @endif
                                @if($communityAd->description)
                                    <p class="sa-ad-card-text">{{ Str::limit($communityAd->description,110) }}</p>
                                @endif
                                <div class="sa-ad-card-foot">
                                    <span class="sa-ad-byline">
                                        <i class="bi bi-building"></i>
                                        {{ $communityAd->advertiser->business_name }}
                                    </span>
                                    @if($communityAd->cta_text)
                                        <span class="sa-ad-card-cta">
                                            {{ $communityAd->cta_text }}
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @elseif($slotType === 'sponsored')
                        <div class="sa-ad-sponsored" style="border-radius:16px;">
                            <div class="sa-ad-sponsored-row">
                                @if($assetUrl)
                                <div class="sa-ad-sponsored-thumb">
                                    <img src="{{ $assetUrl }}" alt="{{ $communityAd->headline }}">
                                </div>
                                @endif
                                <div class="sa-ad-sponsored-body">
                                    <span class="sa-ad-badge--inline sa-ad-badge">Sponsored</span>
                                    <h4 class="sa-ad-sponsored-title">
                                        {{ $communityAd->headline ?: $communityAd->advertiser->business_name }}
                                    </h4>
                                    @if($communityAd->description)
                                        <p class="sa-ad-sponsored-text">{{ Str::limit($communityAd->description,130) }}</p>
                                    @endif
                                    <div class="sa-ad-sponsored-foot">
                                        <span class="sa-ad-byline">
                                            <i class="bi bi-building"></i>
                                            {{ $communityAd->advertiser->business_name }}
                                        </span>
                                        @if($communityAd->cta_text)
                                            <span class="sa-ad-sponsored-cta">{{ $communityAd->cta_text }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @else
                        {{-- Inline / Sidebar --}}
                        <div class="sa-ad-inline" style="border-radius:16px;max-width:300px;margin:0 auto;">
                            @if($assetUrl)
                            <a class="sa-ad-inline-link" href="#" onclick="return false;">
                                <img src="{{ $assetUrl }}" alt="{{ $communityAd->headline }}"
                                     class="sa-ad-inline-img" style="height:var(--preview-img-h,180px);">
                            </a>
                            @else
                            <div style="height:var(--preview-img-h,180px);background:var(--sa-bg);display:flex;align-items:center;justify-content:center;color:var(--sa-text-muted);">
                                <i class="bi bi-image"></i>
                            </div>
                            @endif
                            <span class="sa-ad-badge">Sponsored</span>
                        </div>
                        @endif

                    </div>{{-- /.sa-preview-ad-wrap --}}

                    {{-- Simulated page context bars after --}}
                    <div style="display:flex;gap:0.5rem;margin-top:1.25rem;opacity:0.25;">
                        <div style="height:10px;border-radius:5px;background:#9A9A9A;flex:2;"></div>
                        <div style="height:10px;border-radius:5px;background:#9A9A9A;flex:3;"></div>
                    </div>
                </div>
            </div>

            {{-- Device label --}}
            <div style="text-align:center;margin-top:0.75rem;">
                <span id="pvDeviceLabel" style="font-size:0.75rem;color:var(--sa-text-muted);">
                    <i class="bi bi-display"></i> Desktop view (1200px)
                </span>
            </div>
        </div>
    </div>

    {{-- ── Info Sidebar ── --}}
    <div class="col-lg-4">

        {{-- Ad Details --}}
        <div class="sa-card sa-card-body mb-4">
            <h3 class="mb-3">Ad Details</h3>
            <dl class="mb-0">
                <dt style="font-size:0.75rem;color:var(--sa-text-muted);margin-bottom:0.2rem;">Advertiser</dt>
                <dd style="margin-bottom:0.875rem;font-weight:600;">{{ $communityAd->advertiser->business_name }}</dd>

                <dt style="font-size:0.75rem;color:var(--sa-text-muted);margin-bottom:0.2rem;">Status</dt>
                <dd style="margin-bottom:0.875rem;">
                    @php
                        $statusColors = ['draft'=>'secondary','active'=>'success','paused'=>'warning','scheduled'=>'info','expired'=>'danger','archived'=>'dark'];
                    @endphp
                    <span class="badge bg-{{ $statusColors[$communityAd->status] ?? 'secondary' }}">
                        {{ ucfirst($communityAd->status) }}
                    </span>
                </dd>

                <dt style="font-size:0.75rem;color:var(--sa-text-muted);margin-bottom:0.2rem;">Ad Type</dt>
                <dd style="margin-bottom:0.875rem;">{{ ucfirst(str_replace('_',' ',$communityAd->type)) }}</dd>

                <dt style="font-size:0.75rem;color:var(--sa-text-muted);margin-bottom:0.2rem;">Slot Type</dt>
                <dd style="margin-bottom:0.875rem;">{{ ucfirst($slotType) }}</dd>

                <dt style="font-size:0.75rem;color:var(--sa-text-muted);margin-bottom:0.2rem;">Priority</dt>
                <dd style="margin-bottom:0.875rem;">{{ $communityAd->priority }}</dd>

                @if($communityAd->starts_at)
                <dt style="font-size:0.75rem;color:var(--sa-text-muted);margin-bottom:0.2rem;">Starts</dt>
                <dd style="margin-bottom:0.875rem;">{{ $communityAd->starts_at->format('M d, Y H:i') }}</dd>
                @endif
                @if($communityAd->ends_at)
                <dt style="font-size:0.75rem;color:var(--sa-text-muted);margin-bottom:0.2rem;">Expires</dt>
                <dd style="margin-bottom:0;">{{ $communityAd->ends_at->format('M d, Y H:i') }}</dd>
                @endif
            </dl>
        </div>

        {{-- Performance --}}
        <div class="sa-card sa-card-body mb-4">
            <h3 class="mb-3"><i class="bi bi-bar-chart"></i> Performance</h3>
            <div class="row g-2">
                <div class="col-4">
                    <div style="background:var(--sa-bg);border-radius:var(--sa-radius-sm);padding:0.75rem;text-align:center;">
                        <div style="font-size:1.25rem;font-weight:700;color:var(--sa-text);">{{ number_format($communityAd->impressions) }}</div>
                        <div style="font-size:0.625rem;color:var(--sa-text-muted);text-transform:uppercase;font-weight:600;margin-top:0.15rem;">Views</div>
                    </div>
                </div>
                <div class="col-4">
                    <div style="background:var(--sa-bg);border-radius:var(--sa-radius-sm);padding:0.75rem;text-align:center;">
                        <div style="font-size:1.25rem;font-weight:700;color:var(--sa-text);">{{ number_format($communityAd->clicks) }}</div>
                        <div style="font-size:0.625rem;color:var(--sa-text-muted);text-transform:uppercase;font-weight:600;margin-top:0.15rem;">Clicks</div>
                    </div>
                </div>
                <div class="col-4">
                    <div style="background:var(--sa-bg);border-radius:var(--sa-radius-sm);padding:0.75rem;text-align:center;">
                        <div style="font-size:1.25rem;font-weight:700;color:var(--sa-success);">{{ $communityAd->ctr }}%</div>
                        <div style="font-size:0.625rem;color:var(--sa-text-muted);text-transform:uppercase;font-weight:600;margin-top:0.15rem;">CTR</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Placements --}}
        <div class="sa-card sa-card-body mb-4">
            <h3 class="mb-3"><i class="bi bi-grid-3x3"></i> Placements</h3>
            @if($communityAd->slots->count() > 0)
                <ul class="list-unstyled mb-0">
                    @foreach($communityAd->slots as $s)
                    <li class="mb-2 d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1" style="font-size:0.875rem;flex-shrink:0;"></i>
                        <div>
                            <div style="font-weight:600;font-size:0.8125rem;">{{ $s->name }}</div>
                            <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $s->page }} — {{ $s->position }}</div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            @else
                <p class="text-secondary mb-0" style="font-size:0.8125rem;">No placements assigned</p>
            @endif
        </div>

        {{-- Assets --}}
        @if($communityAd->assets->count() > 0)
        <div class="sa-card sa-card-body mb-4">
            <h3 class="mb-3"><i class="bi bi-images"></i> Assets</h3>
            <div class="d-flex flex-column gap-2">
                @foreach($communityAd->assets as $a)
                <div style="display:flex;align-items:center;gap:0.625rem;">
                    <img src="{{ asset('storage/'.$a->image_path) }}"
                         style="width:56px;height:36px;object-fit:cover;border-radius:6px;border:1px solid var(--sa-border-light);"
                         alt="">
                    <div>
                        <div style="font-size:0.75rem;font-weight:600;text-transform:capitalize;">{{ $a->device_type }}</div>
                        @if($a->width && $a->height)
                            <div style="font-size:0.6875rem;color:var(--sa-text-muted);">{{ $a->width }}×{{ $a->height }}px</div>
                        @endif
                    </div>
                    @if($a->is_primary)
                        <span class="ms-auto" style="font-size:0.625rem;color:var(--sa-red);font-weight:700;">PRIMARY</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="d-grid gap-2">
            <a href="{{ route('admin.community-ads.edit', $communityAd) }}" class="sa-btn sa-btn-red">
                <i class="bi bi-pencil"></i> Edit Ad
            </a>
            <a href="{{ route('admin.community-ads.index') }}" class="sa-btn sa-btn-muted">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
const deviceMap = {
    desktop: { label: 'Desktop view (1200px)', icon: 'bi-display', maxW: '1200px', imgH: '220px' },
    tablet:  { label: 'Tablet view (768px)',   icon: 'bi-tablet',  maxW: '768px',  imgH: '180px' },
    mobile:  { label: 'Mobile view (390px)',   icon: 'bi-phone',   maxW: '390px',  imgH: '140px' },
};

function setPreviewDevice(dev, width) {
    const frame   = document.getElementById('previewFrame');
    const label   = document.getElementById('pvDeviceLabel');
    const cfg     = deviceMap[dev] || deviceMap.desktop;

    if (frame) frame.style.maxWidth = cfg.maxW;

    // Update CSS var for image height
    const viewport = document.getElementById('previewViewport');
    if (viewport) viewport.style.setProperty('--preview-img-h', cfg.imgH);

    if (label) label.innerHTML = `<i class="bi ${cfg.icon}"></i> ${cfg.label}`;

    // Update button states
    Object.keys(deviceMap).forEach(d => {
        const btn = document.getElementById('pvBtn' + d);
        if (!btn) return;
        if (d === dev) {
            btn.style.background = 'var(--sa-red)';
            btn.style.color = '#fff';
        } else {
            btn.style.background = 'var(--sa-card)';
            btn.style.color = 'var(--sa-text-muted)';
        }
    });
}
</script>
@endpush
@endsection
