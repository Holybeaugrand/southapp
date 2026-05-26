@php
    use App\Models\AdSlot;
    use App\Models\Ad;

    $slotCode = $slot ?? null;
    if (!$slotCode) return;

    $adSlot = AdSlot::byCode($slotCode)->active()->first();
    if (!$adSlot) return;

    $ads = Ad::eligible()
        ->bySlot($adSlot->id)
        ->byPriority('desc')
        ->with(['advertiser', 'assets'])
        ->limit($adSlot->max_ads)
        ->get();

    if ($ads->isEmpty()) return;

    // Server-side device detection (UA fallback — JS handles precise breakpoints)
    $ua = request()->header('User-Agent', '');
    $deviceType = 'desktop';
    if (preg_match('/mobile/i', $ua) && !preg_match('/tablet|ipad/i', $ua)) {
        $deviceType = 'mobile';
    } elseif (preg_match('/tablet|ipad/i', $ua)) {
        $deviceType = 'tablet';
    }

    $displayAd = $adSlot->allow_rotation ? $ads->random() : $ads->first();

    // Build device-scoped CSS custom properties
    $ds      = $adSlot->getFullDisplaySettings();
    $slotAttr = e($slotCode);

    $buildVars = function (array $cfg): string {
        $safe = fn($v, $fb) => ($v !== '' && $v !== null) ? $v : $fb;
        return implode(';', [
            '--ad-max-w:'    . $safe($cfg['max_width'],     '100%'),
            '--ad-img-h:'    . $safe($cfg['image_height'],  '220px'),
            '--ad-max-h:'    . $safe($cfg['max_height'],    'none'),
            '--ad-ratio:'    . $safe($cfg['aspect_ratio'],  ''),
            '--ad-mt:'       . $safe($cfg['margin_top'],    '1.5rem'),
            '--ad-mb:'       . $safe($cfg['margin_bottom'], '1.5rem'),
            '--ad-radius:'   . $safe($cfg['border_radius'], '20px'),
        ]);
    };

    $desktopVars = $buildVars($ds['desktop']);
    $tabletVars  = $buildVars($ds['tablet']);
    $mobileVars  = $buildVars($ds['mobile']);

    $hideDesktop = !($ds['desktop']['visible'] ?? true);
    $hideTablet  = !($ds['tablet']['visible']  ?? true);
    $hideMobile  = !($ds['mobile']['visible']  ?? true);
@endphp

{{-- Scoped slot CSS —— one tiny <style> per ad slot instance --}}
<style>
.sa-community-ad[data-slot="{{ $slotAttr }}"] { {{ $desktopVars }} }
@media (max-width: 991.98px) {
    .sa-community-ad[data-slot="{{ $slotAttr }}"] { {{ $tabletVars }} }
}
@media (max-width: 575.98px) {
    .sa-community-ad[data-slot="{{ $slotAttr }}"] { {{ $mobileVars }} }
}
@if($hideDesktop)
@media (min-width: 992px) { .sa-community-ad[data-slot="{{ $slotAttr }}"] { display:none !important; } }
@endif
@if($hideTablet)
@media (min-width: 576px) and (max-width: 991.98px) { .sa-community-ad[data-slot="{{ $slotAttr }}"] { display:none !important; } }
@endif
@if($hideMobile)
@media (max-width: 575.98px) { .sa-community-ad[data-slot="{{ $slotAttr }}"] { display:none !important; } }
@endif
</style>

@if($displayAd)
<div class="sa-community-ad sa-community-ad--{{ $adSlot->type }}"
     data-ad-id="{{ $displayAd->id }}"
     data-slot="{{ $slotAttr }}"
     role="region"
     aria-label="Sponsored content">

    @if($adSlot->type === 'banner' || $adSlot->type === 'hero')
        {{-- ── Banner / Hero ─────────────────────────────────── --}}
        @php $asset = $displayAd->getPrimaryAsset($deviceType); @endphp
        @if($asset)
        <div class="sa-ad-banner">
            <a href="{{ $displayAd->cta_url ?: ($displayAd->internal_link ?: '#') }}"
               class="sa-ad-link"
               data-ad-click="{{ $displayAd->id }}"
               @if($displayAd->cta_url) target="_blank" rel="noopener noreferrer" @endif
               aria-label="{{ $displayAd->headline ?: $displayAd->advertiser->business_name }}">
                <img src="{{ asset('storage/' . $asset->image_path) }}"
                     alt="{{ $asset->alt_text ?: $displayAd->headline }}"
                     class="sa-ad-img"
                     loading="lazy"
                     decoding="async">
                @if($displayAd->headline || $displayAd->cta_text)
                <div class="sa-ad-overlay">
                    <div class="sa-ad-overlay-inner">
                        @if($displayAd->headline)
                            <p class="sa-ad-headline">{{ $displayAd->headline }}</p>
                        @endif
                        @if($displayAd->description)
                            <p class="sa-ad-desc">{{ $displayAd->description }}</p>
                        @endif
                        @if($displayAd->cta_text)
                            <span class="sa-ad-cta-pill">{{ $displayAd->cta_text }}</span>
                        @endif
                    </div>
                </div>
                @endif
            </a>
            <span class="sa-ad-badge">Sponsored</span>
        </div>
        @endif

    @elseif($adSlot->type === 'card')
        {{-- ── Card ────────────────────────────────────────────── --}}
        @php $asset = $displayAd->getPrimaryAsset($deviceType); @endphp
        <div class="sa-ad-card">
            @if($asset)
            <div class="sa-ad-card-media">
                <img src="{{ asset('storage/' . $asset->image_path) }}"
                     alt="{{ $asset->alt_text ?: $displayAd->headline }}"
                     loading="lazy" decoding="async">
                <span class="sa-ad-badge">Sponsored</span>
            </div>
            @endif
            <div class="sa-ad-card-body">
                @if($displayAd->headline)
                    <h4 class="sa-ad-card-title">{{ $displayAd->headline }}</h4>
                @endif
                @if($displayAd->description)
                    <p class="sa-ad-card-text">{{ Str::limit($displayAd->description, 110) }}</p>
                @endif
                <div class="sa-ad-card-foot">
                    <div class="sa-ad-byline">
                        <i class="bi bi-building" aria-hidden="true"></i>
                        <span>{{ $displayAd->advertiser->business_name }}</span>
                    </div>
                    @if($displayAd->cta_text && $displayAd->cta_url)
                        <a href="{{ $displayAd->cta_url }}"
                           class="sa-ad-card-cta"
                           data-ad-click="{{ $displayAd->id }}"
                           target="_blank" rel="noopener noreferrer">
                            {{ $displayAd->cta_text }}
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    @elseif($displayAd->whatsapp_number)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $displayAd->whatsapp_number) }}"
                           class="sa-ad-card-cta sa-ad-card-cta--wa"
                           data-ad-click="{{ $displayAd->id }}"
                           target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp
                        </a>
                    @endif
                </div>
            </div>
        </div>

    @elseif($adSlot->type === 'sponsored')
        {{-- ── Sponsored Listing ────────────────────────────────── --}}
        @php $asset = $displayAd->getPrimaryAsset($deviceType); @endphp
        <div class="sa-ad-sponsored">
            <div class="sa-ad-sponsored-row">
                @if($asset)
                <div class="sa-ad-sponsored-thumb">
                    <img src="{{ asset('storage/' . $asset->image_path) }}"
                         alt="{{ $asset->alt_text ?: $displayAd->headline }}"
                         loading="lazy" decoding="async">
                </div>
                @endif
                <div class="sa-ad-sponsored-body">
                    <span class="sa-ad-badge sa-ad-badge--inline">Sponsored</span>
                    <h4 class="sa-ad-sponsored-title">
                        {{ $displayAd->headline ?: $displayAd->advertiser->business_name }}
                    </h4>
                    @if($displayAd->description)
                        <p class="sa-ad-sponsored-text">{{ Str::limit($displayAd->description, 130) }}</p>
                    @endif
                    <div class="sa-ad-sponsored-foot">
                        <span class="sa-ad-byline">
                            <i class="bi bi-building" aria-hidden="true"></i>
                            {{ $displayAd->advertiser->business_name }}
                        </span>
                        @if($displayAd->cta_text && $displayAd->cta_url)
                            <a href="{{ $displayAd->cta_url }}"
                               class="sa-ad-sponsored-cta"
                               data-ad-click="{{ $displayAd->id }}"
                               target="_blank" rel="noopener noreferrer">
                                {{ $displayAd->cta_text }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    @else
        {{-- ── Inline / Sidebar / Footer ───────────────────────── --}}
        @php $asset = $displayAd->getPrimaryAsset($deviceType); @endphp
        @if($asset)
        <div class="sa-ad-inline">
            <a href="{{ $displayAd->cta_url ?: ($displayAd->internal_link ?: '#') }}"
               class="sa-ad-inline-link"
               data-ad-click="{{ $displayAd->id }}"
               @if($displayAd->cta_url) target="_blank" rel="noopener noreferrer" @endif>
                <img src="{{ asset('storage/' . $asset->image_path) }}"
                     alt="{{ $asset->alt_text ?: $displayAd->headline }}"
                     class="sa-ad-inline-img"
                     loading="lazy" decoding="async">
            </a>
            <span class="sa-ad-badge">Sponsored</span>
        </div>
        @endif
    @endif

</div>

<script>
(function () {
    'use strict';
    const adId   = {{ $displayAd->id }};
    const csrfToken = '{{ csrf_token() }}';

    function trackEvent(endpoint) {
        fetch('/api/ads/' + adId + '/' + endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        }).catch(function () {});
    }

    // ── Impression via IntersectionObserver (50% visible, once per page load) ──
    if (typeof window.__saAdSeen === 'undefined') window.__saAdSeen = new Set();

    if (!window.__saAdSeen.has(adId)) {
        const el = document.querySelector('.sa-community-ad[data-ad-id="{{ $displayAd->id }}"]');
        if (el) {
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver(function (entries, observer) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting && !window.__saAdSeen.has(adId)) {
                            window.__saAdSeen.add(adId);
                            trackEvent('impression');
                            observer.disconnect();
                        }
                    });
                }, { threshold: 0.5 });
                io.observe(el);
            } else {
                // Fallback for browsers without IntersectionObserver
                if (!window.__saAdSeen.has(adId)) {
                    window.__saAdSeen.add(adId);
                    trackEvent('impression');
                }
            }
        }
    }

    // ── Click tracking ──
    document.querySelectorAll('[data-ad-click="{{ $displayAd->id }}"]').forEach(function (el) {
        el.addEventListener('click', function () {
            trackEvent('click');
        }, { once: true });
    });
})();
</script>
@endif
