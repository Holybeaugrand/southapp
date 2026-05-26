@extends('layouts.app')
@section('title', $group->title)

@push('styles')
<style>
    .sa-group-show-page {
        padding-bottom: clamp(1.75rem, 4vw, 3rem);
    }
    .sa-group-show-page .sa-group-detail-hero {
        margin: 0 0 clamp(1rem, 2vw, 1.5rem);
        padding: 0;
    }
    .sa-group-show-page .sa-group-detail-cover {
        width: 100%;
        min-height: clamp(220px, 42vw, 420px);
        max-height: 460px;
        border-radius: var(--sa-radius-lg);
        box-shadow: var(--sa-shadow-xs);
    }
    .sa-group-show-page__layout {
        display: grid;
        gap: clamp(1rem, 2vw, 1.5rem);
        align-items: start;
    }
    .sa-group-show-page__main,
    .sa-group-show-page__sidebar {
        min-width: 0;
    }
    .sa-group-show-page__summary {
        padding: clamp(1rem, 2vw, 1.5rem);
        margin-bottom: 0;
    }
    .sa-group-show-page__eyebrow {
        margin-bottom: 0.75rem;
    }
    .sa-group-show-page__title {
        margin: 0;
        font-size: clamp(1.625rem, 1.4vw + 1.25rem, 2.5rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.02em;
    }
    .sa-group-show-page__meta {
        margin-top: 0.875rem;
        gap: 0.625rem 1rem;
        font-size: 0.875rem;
    }
    .sa-group-show-page__tagline {
        margin: 1rem 0 0;
        color: var(--sa-text);
        font-size: clamp(0.95rem, 0.45vw + 0.84rem, 1.05rem);
        font-weight: 500;
        line-height: 1.7;
    }
    .sa-group-show-page__description {
        margin-top: 1rem;
        color: var(--sa-text-secondary);
        font-size: clamp(0.9375rem, 0.35vw + 0.85rem, 1.05rem);
        line-height: 1.85;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }
    .sa-group-show-page__cta {
        padding: clamp(1rem, 2vw, 1.35rem);
    }
    .sa-group-show-page__cta .sa-whatsapp-cta {
        display: grid;
        gap: 1rem;
        align-items: start;
    }
    .sa-group-show-page__cta .sa-whatsapp-cta > div:first-child {
        display: flex;
        justify-content: flex-start;
    }
    .sa-group-show-page__cta .sa-whatsapp-cta > a:last-child {
        width: 100%;
    }
    .sa-group-show-page__related {
        margin-top: clamp(1rem, 2vw, 1.5rem);
    }
    .sa-group-show-page__related .sa-group-grid {
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 15.5rem), 1fr));
        gap: clamp(0.875rem, 1.5vw, 1.25rem);
    }
    .sa-group-show-page .sa-group-card-cover {
        padding-top: 56%;
    }
    .sa-group-show-page .sa-group-card-body {
        padding: 0.95rem;
    }
    .sa-group-show-page .sa-group-card-footer {
        flex-wrap: wrap;
        row-gap: 0.5rem;
    }
    .sa-group-show-page__back {
        margin-top: clamp(1rem, 2vw, 1.5rem);
    }
    .sa-group-show-page__back .sa-btn {
        min-width: min(100%, 13rem);
    }

    @media (min-width: 768px) and (max-width: 991.98px) {
        .sa-group-show-page__layout--with-sidebar {
            grid-template-columns: minmax(0, 1.25fr) minmax(16rem, 18rem);
        }
    }

    @media (min-width: 992px) {
        .sa-group-show-page__layout--with-sidebar {
            grid-template-columns: minmax(0, 1.65fr) minmax(18rem, 22rem);
        }
        .sa-group-show-page__sidebar {
            position: sticky;
            top: 5rem;
        }
    }

    @media (min-width: 1200px) {
        .sa-group-show-page {
            max-width: 1200px;
            margin: 0 auto;
        }
        .sa-group-show-page .sa-group-detail-cover {
            min-height: 460px;
            max-height: 520px;
            border-radius: var(--sa-radius-xl);
        }
        .sa-group-show-page__title {
            font-size: 2.5rem;
        }
        .sa-group-show-page__layout--with-sidebar {
            grid-template-columns: minmax(0, 1fr) minmax(20rem, 24rem);
        }
        .sa-group-show-page__related .sa-group-grid {
            grid-template-columns: repeat(4, 1fr);
        }
        .sa-group-show-page__summary {
            padding: 1.5rem;
        }
        .sa-group-show-page__cta {
            padding: 1.5rem;
        }
    }

    @media (min-width: 1400px) {
        .sa-group-show-page {
            max-width: 1400px;
        }
        .sa-group-show-page__layout--with-sidebar {
            grid-template-columns: minmax(0, 1fr) minmax(22rem, 26rem);
        }
        .sa-group-show-page__related .sa-group-grid {
            grid-template-columns: repeat(5, 1fr);
        }
        .sa-group-show-page .sa-group-detail-cover {
            min-height: 500px;
            max-height: 560px;
        }
    }

    @media (max-width: 767.98px) {
        .sa-group-show-page .sa-group-detail-cover {
            border-radius: var(--sa-radius);
        }
        .sa-group-show-page__meta > span {
            padding: 0.5rem 0.75rem;
            background: var(--sa-bg);
            border-radius: 999px;
        }
    }
</style>
@endpush

@section('content')
<div class="sa-section sa-group-show-page">
    {{-- Cover Image --}}
    <div class="sa-group-detail-hero">
        @if($group->cover_url)
            <img src="{{ $group->cover_url }}" alt="{{ $group->title }}" class="sa-group-detail-cover">
        @else
            <div class="sa-group-detail-cover" style="background:linear-gradient(135deg,var(--sa-border-light),var(--sa-bg));">
                <i class="bi bi-people" style="font-size:4rem;color:var(--sa-text-muted);opacity:0.3;"></i>
            </div>
        @endif
    </div>

    <div class="sa-group-show-page__layout {{ $group->whatsapp ? 'sa-group-show-page__layout--with-sidebar' : '' }}">
        <div class="sa-group-show-page__main">
            {{-- Group Header Info --}}
            <div class="sa-card sa-card-body sa-group-show-page__summary">
                <div class="sa-group-header">
                    <div class="flex-grow-1 min-w-0">
                        <span class="sa-group-card-cat sa-group-show-page__eyebrow">
                            <i class="bi {{ $group->category->icon ?? 'bi-people' }}"></i>
                            {{ $group->category->name ?? 'General' }}
                        </span>
                        <h1 class="sa-group-show-page__title">{{ $group->title }}</h1>
                        <div class="sa-group-meta sa-group-show-page__meta">
                            @if($group->location)
                                <span><i class="bi bi-geo-alt"></i> {{ $group->location }}</span>
                            @endif
                            @if($group->members_count > 0)
                                <span><i class="bi bi-people"></i> {{ number_format($group->members_count) }} members</span>
                            @endif
                            <span><i class="bi bi-eye"></i> {{ number_format($group->views_count) }} views</span>
                        </div>
                    </div>
                </div>

                @if($group->short_description)
                    <p class="sa-group-show-page__tagline">{{ $group->short_description }}</p>
                @endif

                <div class="sa-group-show-page__description">{{ $group->description }}</div>
            </div>

            {{-- Related Groups --}}
            @if($related->count())
                <div class="sa-group-show-page__related">
                    <div class="sa-section-header">
                        <h2>Similar Groups</h2>
                        <a href="{{ route('groups.index', ['category' => $group->group_category_id]) }}" class="sa-view-all">See All</a>
                    </div>
                    <div class="sa-group-grid">
                        @foreach($related as $g)
                            @include('groups._card', ['group' => $g])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Contact / Join CTA --}}
        @if($group->whatsapp)
            <aside class="sa-group-show-page__sidebar">
                <div class="sa-card sa-card-body sa-group-cta-card sa-group-show-page__cta">
                    <div class="sa-whatsapp-cta">
                        <div>
                            <div class="sa-cat-icon" style="background:#25D366;color:#fff;width:48px;height:48px;flex-shrink:0;">
                                <i class="bi bi-whatsapp" style="font-size:1.25rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h3 class="mb-1" style="font-size:1rem;font-weight:700;">Join this Group</h3>
                            <p class="mb-0 text-secondary" style="font-size:0.8125rem;line-height:1.5;">
                                @if($group->contact_name)
                                    Contact {{ $group->contact_name }} via WhatsApp
                                @else
                                    Connect with the group admin on WhatsApp
                                @endif
                            </p>
                        </div>
                        <a href="{{ $group->whatsapp_link }}" target="_blank" rel="noopener" class="sa-btn sa-btn-primary">
                            <i class="bi bi-chat-dots"></i> Message
                        </a>
                    </div>
                </div>
            </aside>
        @endif
    </div>

    {{-- Back --}}
    <div class="text-center sa-group-show-page__back">
        <a href="{{ route('groups.index') }}" class="sa-btn sa-btn-ghost"><i class="bi bi-arrow-left"></i> All Groups</a>
    </div>
</div>
@endsection
