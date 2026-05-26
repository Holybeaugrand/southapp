@extends('layouts.app')
@section('title', $listing->title)

@push('styles')
<style>
/* =====================================================
   LISTING DETAIL — Premium Redesign  (scoped: .sl-*)
   ===================================================== */

/* ── Mobile top-action bar ────────────────────────── */
.sl-topbar {
    position: sticky;
    top: 56px;
    z-index: 40;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.5rem 1rem;
    background: rgba(250,248,246,0.95);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--sa-border-light);
}
.sl-topbar-right { display: flex; gap: 0.375rem; }
.sl-icon-btn {
    width: 36px; height: 36px;
    border-radius: 10px;
    border: 1.5px solid var(--sa-border);
    background: var(--sa-card);
    color: var(--sa-text-secondary);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9375rem;
    cursor: pointer;
    transition: var(--sa-transition);
    text-decoration: none;
    line-height: 1;
}
.sl-icon-btn:hover { border-color: var(--sa-red-border); color: var(--sa-red); background: var(--sa-red-light); }
.sl-icon-btn.sl-saved { background: var(--sa-red); border-color: var(--sa-red); color: #fff; }

/* ── Gallery ──────────────────────────────────────── */
.sl-gallery {
    position: relative;
    background: #111;
    overflow: hidden;
}
.sl-gallery-scroll {
    display: flex;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
}
.sl-gallery-scroll::-webkit-scrollbar { display: none; }
.sl-gallery-slide { flex-shrink: 0; width: 100%; scroll-snap-align: start; }
.sl-gallery-slide img {
    width: 100%;
    aspect-ratio: 4/3;
    object-fit: cover;
    display: block;
}
.sl-gallery-foot {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    padding: 1.25rem 1rem 0.875rem;
    background: linear-gradient(to top, rgba(0,0,0,0.55) 0%, transparent 100%);
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    pointer-events: none;
}
.sl-gallery-dots { display: flex; gap: 5px; }
.sl-gallery-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: rgba(255,255,255,0.45);
    transition: var(--sa-transition);
}
.sl-gallery-dot.active { background: #fff; width: 18px; border-radius: 3px; }
.sl-gallery-counter {
    font-size: 0.6875rem;
    font-weight: 700;
    color: rgba(255,255,255,0.9);
    background: rgba(0,0,0,0.4);
    border-radius: 100px;
    padding: 0.2rem 0.55rem;
    backdrop-filter: blur(6px);
}

/* ── Thumbnail strip (desktop) ────────────────────── */
.sl-thumbs {
    display: none;
}

/* ── Two-column layout ────────────────────────────── */
.sl-layout {
    display: block;
    padding: 0;
}

/* ── Main body ────────────────────────────────────── */
.sl-body { padding: 1rem; }

/* ── Badges row ───────────────────────────────────── */
.sl-badges { display: flex; flex-wrap: wrap; gap: 0.375rem; margin-bottom: 0.625rem; }

/* ── Price + Title ────────────────────────────────── */
.sl-price {
    font-size: 2rem;
    font-weight: 900;
    letter-spacing: -0.04em;
    color: var(--sa-text);
    line-height: 1;
    margin-bottom: 0.3rem;
}
.sl-title {
    font-size: 1rem;
    font-weight: 500;
    color: var(--sa-text-secondary);
    line-height: 1.45;
    margin: 0 0 1rem;
}

/* ── Meta strip ───────────────────────────────────── */
.sl-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.625rem;
    font-size: 0.8125rem;
    color: var(--sa-text-muted);
    padding: 0.875rem 0;
    border-top: 1px solid var(--sa-border-light);
    border-bottom: 1px solid var(--sa-border-light);
    margin-bottom: 1.125rem;
}
.sl-meta-item { display: flex; align-items: center; gap: 0.3rem; }
.sl-meta-item i { color: var(--sa-red); }

/* ── Description ──────────────────────────────────── */
.sl-label {
    display: block;
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--sa-text-muted);
    margin-bottom: 0.5rem;
}
.sl-description {
    font-size: 0.9375rem;
    color: var(--sa-text-secondary);
    line-height: 1.75;
    white-space: pre-line;
    margin-bottom: 1.125rem;
}

/* ── Category tags ────────────────────────────────── */
.sl-tags { display: flex; flex-wrap: wrap; gap: 0.375rem; margin-bottom: 1.125rem; }
.sl-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--sa-text-secondary);
    background: var(--sa-border-light);
    border-radius: var(--sa-radius-sm);
    padding: 0.3rem 0.625rem;
}

/* ── Inline action strip ──────────────────────────── */
.sl-actions {
    display: flex;
    gap: 0.375rem;
    padding: 0.75rem 0 0;
    border-top: 1px solid var(--sa-border-light);
}

/* ── Sidebar ──────────────────────────────────────── */
.sl-sidebar { padding: 0 1rem 1.5rem; }

/* ── Seller card ──────────────────────────────────── */
.sl-seller {
    display: flex;
    align-items: center;
    gap: 0.875rem;
    background: var(--sa-card);
    border: 1px solid var(--sa-border-light);
    border-radius: var(--sa-radius-lg);
    padding: 1rem 1.125rem;
    text-decoration: none;
    color: var(--sa-text);
    transition: var(--sa-transition);
    margin-bottom: 0.875rem;
}
.sl-seller:hover { border-color: var(--sa-red-border); box-shadow: var(--sa-shadow-sm); color: var(--sa-text); }
.sl-seller-avatar {
    width: 46px; height: 46px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    border: 2px solid var(--sa-border-light);
}
.sl-seller-info { flex: 1; min-width: 0; }
.sl-seller-name {
    font-size: 0.9375rem;
    font-weight: 700;
    margin: 0 0 0.125rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.sl-seller-since { font-size: 0.75rem; color: var(--sa-text-muted); margin: 0; }

/* ── Contact buttons ──────────────────────────────── */
.sl-contact-stack {
    display: flex;
    flex-direction: column;
    gap: 0.625rem;
    margin-bottom: 0.875rem;
}
.sl-wa-btn {
    display: flex; align-items: center; justify-content: center; gap: 0.5rem;
    width: 100%;
    font-size: 0.9375rem; font-weight: 700;
    color: #fff; background: #25D366;
    border: none; border-radius: var(--sa-radius-sm);
    padding: 0.9rem; min-height: 52px;
    text-decoration: none; transition: var(--sa-transition);
}
.sl-wa-btn:hover { background: #1EBE5A; color: #fff; }
.sl-call-btn {
    display: flex; align-items: center; justify-content: center; gap: 0.5rem;
    width: 100%;
    font-size: 0.9375rem; font-weight: 600;
    color: var(--sa-text); background: var(--sa-card);
    border: 1.5px solid var(--sa-border); border-radius: var(--sa-radius-sm);
    padding: 0.9rem; min-height: 52px;
    text-decoration: none; transition: var(--sa-transition);
}
.sl-call-btn:hover { border-color: var(--sa-red); color: var(--sa-red); }
.sl-save-btn {
    display: flex; align-items: center; justify-content: center; gap: 0.5rem;
    width: 100%;
    font-size: 0.875rem; font-weight: 600;
    color: var(--sa-text-secondary); background: transparent;
    border: 1.5px solid var(--sa-border); border-radius: var(--sa-radius-sm);
    padding: 0.7rem; min-height: 44px;
    cursor: pointer; transition: var(--sa-transition);
}
.sl-save-btn:hover { border-color: var(--sa-red-border); color: var(--sa-red); background: var(--sa-red-light); }
.sl-save-btn.sl-saved { background: var(--sa-red-light); border-color: var(--sa-red-border); color: var(--sa-red); }

/* ── Inquiry card ─────────────────────────────────── */
.sl-inquiry {
    background: var(--sa-card);
    border: 1px solid var(--sa-border-light);
    border-radius: var(--sa-radius-lg);
    padding: 1rem 1.125rem;
    margin-bottom: 0.875rem;
}
.sl-inquiry-head {
    font-size: 0.875rem;
    font-weight: 700;
    margin: 0 0 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.375rem;
}
.sl-inquiry-head i { color: var(--sa-red); }

/* ── Safety tip ───────────────────────────────────── */
.sl-safety {
    display: flex;
    gap: 0.75rem;
    align-items: flex-start;
    background: var(--sa-warning-light);
    border: 1px solid rgba(199,138,44,0.2);
    border-radius: var(--sa-radius);
    padding: 0.875rem;
}
.sl-safety i { color: var(--sa-warning); flex-shrink: 0; margin-top: 1px; }
.sl-safety p { font-size: 0.75rem; color: var(--sa-warning); margin: 0; line-height: 1.5; }
.sl-safety strong { display: block; margin-bottom: 0.125rem; }

/* ── Related section ──────────────────────────────── */
.sl-related {
    padding: 1.25rem 1rem;
    border-top: 8px solid var(--sa-border-light);
}
.sl-related-title {
    font-size: 1rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    margin-bottom: 1rem;
}

/* ── Animations ───────────────────────────────────── */
@keyframes sl-in {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}
.sl-anim-1 { animation: sl-in 0.35s ease both; }
.sl-anim-2 { animation: sl-in 0.35s 0.07s ease both; }
.sl-anim-3 { animation: sl-in 0.35s 0.14s ease both; }
@media (prefers-reduced-motion: reduce) {
    .sl-anim-1, .sl-anim-2, .sl-anim-3 { animation: none; }
}

/* ── Desktop layout ≥ 992px ───────────────────────── */
@media (min-width: 992px) {
    .sl-topbar { display: none; }
    .sl-layout {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 2.5rem;
        align-items: start;
        padding: 1.5rem 0 0;
    }
    .sl-gallery { border-radius: var(--sa-radius-lg); overflow: hidden; }
    .sl-gallery-slide img { aspect-ratio: 16/9; }
    .sl-thumbs {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.625rem;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .sl-thumbs::-webkit-scrollbar { display: none; }
    .sl-thumb {
        flex-shrink: 0;
        width: 68px; height: 50px;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid transparent;
        cursor: pointer;
        opacity: 0.6;
        transition: var(--sa-transition);
    }
    .sl-thumb.active { border-color: var(--sa-red); opacity: 1; }
    .sl-thumb:hover { opacity: 0.9; }
    .sl-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .sl-body { padding: 1rem 0 0; }
    .sl-sidebar {
        position: sticky;
        top: 80px;
        padding: 1.5rem 0 0;
    }
    .sl-related {
        padding: 2rem 0 0;
        border-top: 1px solid var(--sa-border-light);
        margin-top: 0.5rem;
    }
    .sl-related-title { font-size: 1.125rem; }
}
@media (min-width: 1200px) {
    .sl-layout { grid-template-columns: 1fr 430px; }
}
</style>
@endpush

@section('content')

{{-- ── Mobile top bar ──────────────────────────────── --}}
<div class="sl-topbar">
    <a href="javascript:history.back()" class="sl-icon-btn" aria-label="Back">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div class="sl-topbar-right">
        <button class="sl-icon-btn" onclick="slShare()" aria-label="Share">
            <i class="bi bi-share"></i>
        </button>
        @auth
            <form action="{{ route('favorites.toggle', $listing) }}" method="POST" style="margin:0;display:contents;">
                @csrf
                <button type="submit" class="sl-icon-btn {{ $isFavorited ? 'sl-saved' : '' }}" aria-label="{{ $isFavorited ? 'Saved' : 'Save' }}">
                    <i class="bi {{ $isFavorited ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                </button>
            </form>
        @endauth
    </div>
</div>

<div class="sa-page sa-page-wide py-0">

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="sa-alert sa-alert-success mt-3" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif

    <div class="sl-layout">

        {{-- ── LEFT: Gallery + details ────────────────── --}}
        <div class="sl-anim-1">

            {{-- Gallery --}}
            <div class="sl-gallery">
                <div class="sl-gallery-scroll" id="slGallery">
                    @forelse($listing->images as $image)
                        <div class="sl-gallery-slide">
                            <img src="{{ asset('storage/' . $image->path) }}"
                                 alt="{{ $listing->title }}"
                                 loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                        </div>
                    @empty
                        <div class="sl-gallery-slide">
                            <img src="https://placehold.co/800x600/FAF8F6/9A9A9A?text=No+Photo" alt="No photo">
                        </div>
                    @endforelse
                </div>

                @php $imgCount = $listing->images->count(); @endphp
                @if($imgCount > 1)
                    <div class="sl-gallery-foot">
                        <div class="sl-gallery-dots" id="slDots">
                            @foreach($listing->images as $i => $img)
                                <div class="sl-gallery-dot {{ $i === 0 ? 'active' : '' }}"></div>
                            @endforeach
                        </div>
                        <span class="sl-gallery-counter" id="slCounter">1 / {{ $imgCount }}</span>
                    </div>
                @endif
            </div>

            {{-- Thumbnail strip (desktop only) --}}
            @if($imgCount > 1)
                <div class="sl-thumbs" id="slThumbs">
                    @foreach($listing->images as $i => $img)
                        <div class="sl-thumb {{ $i === 0 ? 'active' : '' }}" data-idx="{{ $i }}"
                             onclick="slScrollTo({{ $i }})">
                            <img src="{{ asset('storage/' . $img->path) }}" alt="">
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Body --}}
            <div class="sl-body">

                {{-- Status badges --}}
                <div class="sl-badges">
                    @if($listing->isServiceListing())
                        <span class="sa-badge" style="background:var(--sa-red-light);color:var(--sa-red);border:1px solid var(--sa-red-border);">
                            <i class="bi bi-briefcase-fill"></i> Service
                        </span>
                    @else
                        <span class="sa-badge condition-{{ $listing->condition }}">{{ $listing->condition_label }}</span>
                    @endif
                    @if($listing->status === 'sold')
                        <span class="sa-badge sa-badge-muted"><i class="bi bi-check2-circle"></i> Sold</span>
                    @endif
                    @if($listing->is_featured)
                        <span class="sa-badge sa-badge-red"><i class="bi bi-star-fill"></i> Featured</span>
                    @endif
                </div>

                {{-- Price & title --}}
                <div class="sl-price">{{ $listing->formatted_price }}</div>
                <h1 class="sl-title">{{ $listing->title }}</h1>

                {{-- Meta strip --}}
                <div class="sl-meta">
                    @if($listing->city)
                        <span class="sl-meta-item">
                            <i class="bi bi-geo-alt-fill"></i>
                            {{ $listing->city->name }}{{ $listing->location_detail ? ', '.$listing->location_detail : '' }}
                        </span>
                    @endif
                    <span class="sl-meta-item">
                        <i class="bi bi-clock"></i>
                        {{ $listing->created_at->diffForHumans() }}
                    </span>
                    <span class="sl-meta-item">
                        <i class="bi bi-eye"></i>
                        {{ number_format($listing->views_count) }} views
                    </span>
                </div>

                {{-- Description --}}
                <span class="sl-label">Description</span>
                <p class="sl-description">{{ $listing->description }}</p>

                {{-- ── Service Details Panel ────────────────────────── --}}
                @if($listing->isServiceListing() && !empty($listing->service_meta))
                @php $sm = $listing->service_meta; @endphp
                <div style="background:var(--sa-bg);border:1px solid var(--sa-border-light);border-radius:var(--sa-radius-lg);padding:1rem 1.125rem;margin-bottom:1rem;">
                    <div style="font-size:0.8125rem;font-weight:700;color:var(--sa-red);margin-bottom:0.75rem;display:flex;align-items:center;gap:0.375rem;">
                        <i class="bi bi-briefcase-fill"></i> Service Information
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.625rem 1rem;">
                        @if(!empty($sm['pricing_model']))
                        <div>
                            <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.125rem;">Pricing</div>
                            <div style="font-size:0.8125rem;font-weight:600;">
                                @php $pmLabels=['hourly'=>'Per Hour','fixed'=>'Fixed Price','quote'=>'Quote-based','per_project'=>'Per Project','negotiable'=>'Negotiable']; @endphp
                                {{ $pmLabels[$sm['pricing_model']] ?? $sm['pricing_model'] }}
                            </div>
                            @if(!empty($sm['pricing_note']))
                                <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $sm['pricing_note'] }}</div>
                            @endif
                        </div>
                        @endif
                        @if(!empty($sm['remote_options']))
                        <div>
                            <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.125rem;">Delivery</div>
                            <div style="font-size:0.8125rem;font-weight:600;">
                                @php $roLabels=['remote'=>'Remote / Online','in_person'=>'In-Person','both'=>'Remote & In-Person']; @endphp
                                {{ $roLabels[$sm['remote_options']] ?? $sm['remote_options'] }}
                            </div>
                        </div>
                        @endif
                        @if(!empty($sm['response_time']))
                        <div>
                            <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.125rem;">Response Time</div>
                            <div style="font-size:0.8125rem;font-weight:600;">{{ $sm['response_time'] }}</div>
                        </div>
                        @endif
                        @if(!empty($sm['experience_level']))
                        <div>
                            <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.125rem;">Experience</div>
                            <div style="font-size:0.8125rem;font-weight:600;">
                                @php $expLabels=['entry'=>'Entry Level','intermediate'=>'Intermediate','expert'=>'Expert / Senior']; @endphp
                                {{ $expLabels[$sm['experience_level']] ?? $sm['experience_level'] }}
                            </div>
                        </div>
                        @endif
                        @if(!empty($sm['booking_preference']))
                        <div>
                            <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.125rem;">Book via</div>
                            <div style="font-size:0.8125rem;font-weight:600;">
                                @php $bkLabels=['whatsapp'=>'WhatsApp','call'=>'Phone Call','email'=>'Email','in_person'=>'Walk-in','online'=>'Online Form']; @endphp
                                {{ $bkLabels[$sm['booking_preference']] ?? $sm['booking_preference'] }}
                            </div>
                        </div>
                        @endif
                        @if(!empty($sm['availability']))
                        <div>
                            <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.125rem;">Availability</div>
                            <div style="font-size:0.8125rem;font-weight:600;">{{ $sm['availability'] }}</div>
                        </div>
                        @endif
                    </div>
                    @if(!empty($sm['service_areas']))
                    <div style="margin-top:0.625rem;padding-top:0.625rem;border-top:1px solid var(--sa-border-light);">
                        <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.25rem;">Service Areas</div>
                        <div style="font-size:0.8125rem;font-weight:500;">{{ $sm['service_areas'] }}</div>
                    </div>
                    @endif
                    @if(!empty($sm['certifications']))
                    <div style="margin-top:0.625rem;padding-top:0.625rem;border-top:1px solid var(--sa-border-light);">
                        <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.25rem;">Certifications / Licences</div>
                        <div style="font-size:0.8125rem;font-weight:500;">{{ $sm['certifications'] }}</div>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Category tags --}}
                <div class="sl-tags">
                    <span class="sl-tag"><i class="bi bi-tag"></i> {{ $listing->category->name }}</span>
                    @if($listing->subcategory)
                        <span class="sl-tag">{{ $listing->subcategory->name }}</span>
                    @endif
                </div>

                {{-- Ad slot --}}
                @include('components.ad-slot', ['position' => 'listing_detail_mid'])

                {{-- Actions --}}
                <div class="sl-actions">
                    <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm" onclick="slShare()">
                        <i class="bi bi-share"></i> Share
                    </button>
                    @auth
                        <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm"
                                data-bs-toggle="modal" data-bs-target="#reportModal">
                            <i class="bi bi-flag"></i> Report
                        </button>
                        @if(auth()->id() === $listing->user_id)
                            <a href="{{ route('listings.edit', $listing) }}"
                               class="sa-btn sa-btn-ghost sa-btn-sm ms-auto">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        @endif
                    @endauth
                </div>

            </div>
        </div>

        {{-- ── RIGHT: Sidebar ──────────────────────────── --}}
        <div class="sl-sidebar sl-anim-2">

            {{-- Seller card --}}
            <a href="{{ route('seller.show', $listing->user) }}" class="sl-seller">
                <img src="{{ $listing->user->avatar_url }}"
                     alt="{{ $listing->user->name }}"
                     class="sl-seller-avatar">
                <div class="sl-seller-info">
                    <p class="sl-seller-name">
                        {{ $listing->user->sellerProfile->business_name ?? $listing->user->name }}
                    </p>
                    <p class="sl-seller-since">Member since {{ $listing->user->created_at->format('M Y') }}</p>
                    @include('components.user-badges', ['user' => $listing->user, 'context' => 'listing'])
                </div>
                <i class="bi bi-chevron-right" style="color:var(--sa-text-muted);flex-shrink:0;"></i>
            </a>

            {{-- Contact (desktop only) --}}
            <div class="sl-contact-stack sa-desktop-only">
                @if($listing->whatsapp_link)
                    <a href="{{ $listing->whatsapp_link }}" target="_blank" class="sl-wa-btn">
                        <i class="bi bi-whatsapp"></i> Chat on WhatsApp
                    </a>
                @endif
                @if($listing->contact_phone)
                    <a href="tel:{{ $listing->contact_phone }}" class="sl-call-btn">
                        <i class="bi bi-telephone"></i> Call Seller
                    </a>
                @endif
                @auth
                    <form action="{{ route('favorites.toggle', $listing) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="sl-save-btn {{ $isFavorited ? 'sl-saved' : '' }}">
                            <i class="bi {{ $isFavorited ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                            {{ $isFavorited ? 'Saved to Favourites' : 'Save Listing' }}
                        </button>
                    </form>
                @endauth
            </div>

            {{-- Inquiry (desktop, not own listing) --}}
            @auth
                @if(auth()->id() !== $listing->user_id)
                    <div class="sl-inquiry">
                        <p class="sl-inquiry-head">
                            <i class="bi bi-chat-dots"></i> Message Seller
                        </p>
                        <form action="{{ route('inquiries.store', $listing) }}" method="POST">
                            @csrf
                            <div class="sa-form-group" style="margin-bottom:0.75rem;">
                                <textarea name="message" class="sa-input" rows="3"
                                          style="font-size:0.875rem;"
                                          placeholder="Hi, I'm interested in this listing…">{{ old('message') }}</textarea>
                            </div>
                            <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm sa-btn-block">
                                <i class="bi bi-send"></i> Send Message
                            </button>
                        </form>
                    </div>
                @endif
            @endauth

            {{-- Safety tip --}}
            <div class="sl-safety">
                <i class="bi bi-shield-fill-check"></i>
                <p><strong>Safety tip</strong>Meet in a public place. Never send payment before inspecting the item.</p>
            </div>

        </div>
    </div>

    {{-- Ad slot (bottom) --}}
    @include('components.ad-slot', ['position' => 'listing_detail_bottom'])

    {{-- Similar listings --}}
    @if($similar->count())
        <div class="sl-related sl-anim-3">
            <p class="sl-related-title">Similar Listings</p>
            <div class="sa-listing-grid">
                @foreach($similar as $sim)
                    @include('components.listing-card', ['listing' => $sim])
                @endforeach
            </div>
        </div>
    @endif

</div>

{{-- ═══════════════════════════════════════════════
     MOBILE STICKY CONTACT BAR — DO NOT REMOVE
     ═══════════════════════════════════════════════ --}}
<div class="sa-sticky-bar sa-mobile-only">
    @if($listing->whatsapp_link)
        <a href="{{ $listing->whatsapp_link }}" target="_blank" class="sa-btn sa-btn-whatsapp">
            <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
    @endif
    @if($listing->contact_phone)
        <a href="tel:{{ $listing->contact_phone }}" class="sa-btn sa-btn-outline">
            <i class="bi bi-telephone"></i> Call
        </a>
    @endif
    @auth
        <form action="{{ route('favorites.toggle', $listing) }}" method="POST">
            @csrf
            <button type="submit"
                    class="sa-btn sa-btn-icon {{ $isFavorited ? '' : 'sa-btn-outline' }}"
                    style="{{ $isFavorited ? 'background:var(--sa-red);color:#fff;border-color:var(--sa-red);' : '' }}">
                <i class="bi {{ $isFavorited ? 'bi-heart-fill' : 'bi-heart' }}"></i>
            </button>
        </form>
    @endauth
</div>

{{-- ── Report Modal ──────────────────────────────── --}}
@auth
<div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:var(--sa-radius-lg);">
            <div class="modal-body p-4">
                <h3 class="mb-3">Report Listing</h3>
                <form action="{{ route('reports.store', $listing) }}" method="POST">
                    @csrf
                    <div class="sa-form-group">
                        <label class="sa-label">Reason</label>
                        <select name="reason" class="sa-input" required>
                            <option value="">Select a reason</option>
                            <option value="spam">Spam or misleading</option>
                            <option value="prohibited">Prohibited item</option>
                            <option value="fraud">Suspected fraud</option>
                            <option value="duplicate">Duplicate listing</option>
                            <option value="offensive">Offensive content</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="sa-form-group">
                        <label class="sa-label">Details (optional)</label>
                        <textarea name="details" class="sa-input" rows="3"
                                  placeholder="Add more context…"></textarea>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button type="button" class="sa-btn sa-btn-outline flex-fill"
                                data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="sa-btn sa-btn-danger flex-fill">
                            Submit Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endauth

@push('scripts')
<script>
(function () {
    const gallery   = document.getElementById('slGallery');
    const dots      = document.querySelectorAll('.sl-gallery-dot');
    const counter   = document.getElementById('slCounter');
    const thumbEls  = document.querySelectorAll('.sl-thumb');
    const total     = dots.length;

    function onSlide(idx) {
        dots.forEach((d, i)     => d.classList.toggle('active', i === idx));
        thumbEls.forEach((t, i) => t.classList.toggle('active', i === idx));
        if (counter) counter.textContent = (idx + 1) + ' / ' + total;
    }

    if (gallery && total > 0) {
        gallery.addEventListener('scroll', function () {
            const idx = Math.round(this.scrollLeft / this.offsetWidth);
            onSlide(idx);
        }, { passive: true });
    }

    window.slScrollTo = function (idx) {
        if (gallery) gallery.scrollTo({ left: idx * gallery.offsetWidth, behavior: 'smooth' });
    };

    window.slShare = function () {
        if (navigator.share) {
            navigator.share({ title: '{{ addslashes($listing->title) }}', url: window.location.href });
        } else {
            navigator.clipboard.writeText(window.location.href).catch(() => {});
        }
    };
})();
</script>
@endpush

@endsection
