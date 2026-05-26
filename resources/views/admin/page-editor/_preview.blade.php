@php
    $vals = [];
    foreach ($contents as $c) {
        $vals[$c->key] = $c->draft_value ?? $c->value;
    }
@endphp

@if($activeSection === 'hero')
    <div style="background:linear-gradient(135deg,#1a1a1a,#333);border-radius:10px;padding:1.25rem;color:#fff;text-align:center;">
        <h3 style="font-size:0.9375rem;font-weight:800;line-height:1.3;margin-bottom:0.5rem;" data-preview="hero.title">{!! $vals['hero.title'] ?? 'Hero Title' !!}</h3>
        <p style="font-size:0.6875rem;color:#ccc;margin-bottom:0.75rem;" data-preview="hero.subtitle">{{ $vals['hero.subtitle'] ?? 'Subtitle' }}</p>
        <div style="background:#fff;border-radius:20px;padding:0.35rem 0.75rem;font-size:0.625rem;color:#999;display:inline-block;" data-preview="hero.search_placeholder">{{ $vals['hero.search_placeholder'] ?? 'Search...' }}</div>
        <div style="margin-top:0.75rem;">
            <span style="background:var(--sa-red);color:#fff;padding:0.25rem 0.75rem;border-radius:16px;font-size:0.625rem;font-weight:600;">
                <i class="bi {{ $vals['hero.cta_primary_icon'] ?? 'bi-plus-circle' }}"></i>
                <span data-preview="hero.cta_primary_text">{{ $vals['hero.cta_primary_text'] ?? 'Sell Now' }}</span>
            </span>
        </div>
    </div>

@elseif($activeSection === 'branding')
    <div class="text-center">
        @if($vals['branding.logo'] ?? '')
            <img src="{{ $vals['branding.logo'] }}" alt="Logo" style="max-height:40px;margin-bottom:0.5rem;" data-preview="branding.logo">
        @else
            <div style="font-size:1.125rem;font-weight:800;color:var(--sa-red);margin-bottom:0.25rem;">
                <span data-preview="branding.site_name">{{ $vals['branding.site_name'] ?? 'SouthApp' }}</span>
            </div>
        @endif
        <div style="font-size:0.6875rem;color:var(--sa-text-secondary);" data-preview="branding.tagline">{{ $vals['branding.tagline'] ?? '' }}</div>
        <div style="margin-top:0.5rem;">
            <span style="display:inline-block;width:24px;height:24px;border-radius:6px;background:{{ $vals['branding.primary_color'] ?? '#A62C2C' }};" data-preview="branding.primary_color" data-preview-style="background"></span>
        </div>
        <div style="font-size:0.5625rem;color:var(--sa-text-muted);margin-top:0.5rem;border-top:1px solid var(--sa-border-light);padding-top:0.5rem;" data-preview="branding.footer_text">{{ $vals['branding.footer_text'] ?? '' }}</div>
    </div>

@elseif($activeSection === 'cta')
    <div style="background:linear-gradient(135deg,var(--sa-red),#8F2323);border-radius:10px;padding:1.25rem;color:#fff;text-align:center;">
        <h4 style="font-size:0.875rem;font-weight:700;margin-bottom:0.35rem;" data-preview="cta.title">{{ $vals['cta.title'] ?? 'CTA Title' }}</h4>
        <p style="font-size:0.6875rem;opacity:0.9;margin-bottom:0.75rem;" data-preview="cta.subtitle">{{ $vals['cta.subtitle'] ?? 'Subtitle' }}</p>
        <span style="background:#fff;color:var(--sa-red);padding:0.3rem 0.75rem;border-radius:16px;font-size:0.625rem;font-weight:600;">
            <i class="bi {{ $vals['cta.button_icon'] ?? 'bi-plus-circle' }}"></i>
            <span data-preview="cta.button_text">{{ $vals['cta.button_text'] ?? 'Button' }}</span>
        </span>
    </div>

@elseif($activeSection === 'trust')
    <div class="d-flex gap-2 justify-content-center text-center">
        @for($i = 1; $i <= 3; $i++)
            <div style="flex:1;padding:0.5rem;background:var(--sa-bg);border-radius:8px;">
                <i class="bi {{ $vals["trust.item{$i}_icon"] ?? 'bi-check' }}" style="font-size:1rem;color:var(--sa-red);"></i>
                <div style="font-size:0.625rem;font-weight:700;margin-top:0.25rem;" data-preview="trust.item{{ $i }}_title">{{ $vals["trust.item{$i}_title"] ?? 'Title' }}</div>
                <div style="font-size:0.5625rem;color:var(--sa-text-muted);" data-preview="trust.item{{ $i }}_text">{{ $vals["trust.item{$i}_text"] ?? 'Text' }}</div>
            </div>
        @endfor
    </div>

@elseif($activeSection === 'pages')
    <div style="font-size:0.75rem;line-height:1.6;">
        <div class="mb-2">
            <strong style="font-size:0.6875rem;color:var(--sa-red);">About — Mission</strong>
            <p style="font-size:0.625rem;color:var(--sa-text-secondary);" data-preview="about.mission">{{ Str::limit($vals['about.mission'] ?? '', 120) }}</p>
        </div>
        <div>
            <strong style="font-size:0.6875rem;color:var(--sa-red);">Contact</strong>
            <div style="font-size:0.625rem;color:var(--sa-text-secondary);" data-preview="contact.email">{{ $vals['contact.email'] ?? 'Email' }}</div>
        </div>
    </div>

@else
    <div class="text-center py-3" style="font-size:0.8125rem;color:var(--sa-text-muted);">
        <i class="bi bi-eye" style="font-size:1.5rem;display:block;margin-bottom:0.5rem;"></i>
        Preview available after content is saved.
    </div>
@endif
