@extends('layouts.app')

@php
    $whatsAppNumber = preg_replace('/\D+/', '', $listing->whatsapp_number ?? '');
@endphp

@section('content')
    <section class="listing-detail-card">
        <div class="gallery-strip mb-4">
            @forelse($listing->images as $image)
                <div class="gallery-strip__item">
                    <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->alt_text ?: $listing->title }}" class="skeleton-media" loading="lazy">
                </div>
            @empty
                <div class="gallery-strip__item d-grid place-items-center">
                    <div class="listing-card__placeholder"><span>{{ strtoupper(substr($listing->title, 0, 1)) }}</span></div>
                </div>
            @endforelse
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-3 align-items-start">
            <div>
                <div class="detail-chip mb-3">{{ $listing->presentPrice() }}</div>
                <h1 class="mb-2">{{ $listing->title }}</h1>
                <div class="detail-meta text-muted">
                    <span><i class="bi bi-geo-alt"></i>{{ $listing->city?->name ?? 'South Africa' }}</span>
                    <span><i class="bi bi-patch-check"></i>{{ $listing->condition }}</span>
                    <span><i class="bi bi-clock-history"></i>{{ optional($listing->published_at ?? $listing->updated_at)->diffForHumans() }}</span>
                </div>
            </div>

            <div class="detail-actions">
                <button type="button" class="btn btn-premium-soft" data-share-url="{{ route('listings.show', $listing) }}" data-share-title="{{ $listing->title }}">
                    <i class="bi bi-share me-2"></i>Share
                </button>
                @auth
                    <form method="POST" action="{{ route('favorites.toggle', $listing) }}" class="favorite-form" data-async>
                        @csrf
                        <button type="submit" class="btn btn-premium-outline">
                            <i class="bi bi-heart{{ $listing->isFavoritedBy(auth()->user()) ? '-fill' : '' }} me-2"></i>Save
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-premium-outline"><i class="bi bi-heart me-2"></i>Save</a>
                @endauth
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-8">
                <div class="surface-card p-4">
                    <h3>Description</h3>
                    <p class="meta-copy mt-3">{{ $listing->description }}</p>
                </div>

                @if($listing->allow_inquiry)
                    <div class="surface-card p-4 mt-4" id="inquiry-form">
                        <h3>Contact seller</h3>
                        <p class="meta-copy">Send an inquiry directly from SouthApp.</p>

                        <form method="POST" action="{{ route('inquiries.store', $listing) }}" class="row g-3 mt-2">
                            @csrf
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" placeholder="Your name" value="{{ auth()->user()->name ?? old('name') }}">
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control" placeholder="Email address" value="{{ auth()->user()->email ?? old('email') }}">
                            </div>
                            <div class="col-12">
                                <input type="text" name="phone_number" class="form-control" placeholder="Phone number" value="{{ auth()->user()->phone_number ?? old('phone_number') }}">
                            </div>
                            <div class="col-12">
                                <textarea name="message" rows="4" class="form-control" placeholder="Hi, is this still available?">{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-premium">Send inquiry</button>
                            </div>
                        </form>
                    </div>
                @endif

                <div class="surface-card p-4 mt-4">
                    <h3>Report listing</h3>
                    <p class="meta-copy">Flag suspicious, fake, or abusive listings for moderation review.</p>

                    <form method="POST" action="{{ route('reports.store', $listing) }}" class="row g-3 mt-2">
                        @csrf
                        <div class="col-md-4">
                            <select name="reason" class="form-select">
                                <option value="">Select reason</option>
                                <option value="spam">Spam</option>
                                <option value="fake">Fake or misleading</option>
                                <option value="already-sold">Already sold</option>
                                <option value="abuse">Abusive content</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <input type="text" name="details" class="form-control" placeholder="Short optional note">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-premium-outline">Submit report</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="surface-card p-4">
                    <h3>Seller</h3>
                    <div class="seller-card mt-3">
                        <div class="seller-card__avatar">
                            {{ strtoupper(substr($listing->user->sellerProfile?->display_name ?? $listing->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <strong>{{ $listing->user->sellerProfile?->display_name ?? $listing->user->name }}</strong>
                            <div class="seller-card__meta mt-2 text-muted">
                                <span><i class="bi bi-geo"></i>{{ $listing->user->city?->name ?? 'South Africa' }}</span>
                                <span><i class="bi bi-clock"></i>{{ $listing->user->sellerProfile?->response_time_label ?? 'Responsive seller' }}</span>
                            </div>
                            @if($listing->user->sellerProfile)
                                <a href="{{ route('sellers.show', $listing->user->sellerProfile) }}" class="btn btn-premium-soft btn-sm mt-3">View seller profile</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="premium-panel p-4">
        <x-section-heading title="Similar listings" subtitle="More relevant offers from the same category." />

        <div class="listing-grid">
            @forelse($similarListings as $similar)
                <x-listing-card :listing="$similar" />
            @empty
                <x-empty-state title="No similar listings yet" message="This area will fill as more related listings are published." icon="collection" />
            @endforelse
        </div>
    </section>

    <div class="sticky-contact-bar">
        <div class="sticky-contact-bar__inner">
            @if($listing->allow_whatsapp && $whatsAppNumber)
                <a href="https://wa.me/{{ $whatsAppNumber }}" target="_blank" rel="noopener" class="btn btn-premium">
                    <i class="bi bi-whatsapp me-2"></i>WhatsApp
                </a>
            @else
                <a href="#inquiry-form" class="btn btn-premium">
                    <i class="bi bi-chat-dots me-2"></i>Message
                </a>
            @endif

            @if($listing->allow_call && $listing->phone_number)
                <a href="tel:{{ $listing->phone_number }}" class="btn btn-premium-soft">
                    <i class="bi bi-telephone me-2"></i>Call
                </a>
            @else
                <a href="#inquiry-form" class="btn btn-premium-soft">
                    <i class="bi bi-chat-left-dots me-2"></i>Inquiry
                </a>
            @endif

            @auth
                <form method="POST" action="{{ route('favorites.toggle', $listing) }}" class="favorite-form" data-async>
                    @csrf
                    <button type="submit" class="btn btn-premium-outline w-100">
                        <i class="bi bi-heart{{ $listing->isFavoritedBy(auth()->user()) ? '-fill' : '' }} me-2"></i>Save
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-premium-outline"><i class="bi bi-heart me-2"></i>Save</a>
            @endauth
        </div>
    </div>
@endsection
