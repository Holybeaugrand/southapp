@extends('layouts.app')
@section('title', 'Messages')

@section('content')
<div class="sa-page py-3">
    <h1 class="mb-3">Messages</h1>

    @forelse($received as $inquiry)
        <div class="sa-card p-3 mb-2 {{ !$inquiry->is_read ? 'border-start border-3' : '' }}" style="{{ !$inquiry->is_read ? 'border-left-color:var(--sa-red) !important;' : '' }}">
            <div class="d-flex align-items-start gap-3">
                <img src="{{ $inquiry->sender->avatar_url }}" alt="" class="sa-seller-avatar" style="width:40px;height:40px;">
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <strong style="font-size:0.875rem;">{{ $inquiry->sender->name }}</strong>
                        <span style="font-size:0.6875rem;color:var(--sa-text-muted);">{{ $inquiry->created_at->diffForHumans(short:true) }}</span>
                    </div>
                    @if($inquiry->listing)
                        <a href="{{ route('listings.show', $inquiry->listing) }}" style="font-size:0.75rem;color:var(--sa-red);text-decoration:none;">
                            Re: {{ Str::limit($inquiry->listing->title, 40) }}
                        </a>
                    @endif
                    <p style="font-size:0.8125rem;color:var(--sa-text-secondary);margin-bottom:0.5rem;margin-top:0.25rem;">{{ $inquiry->message }}</p>
                    <div class="d-flex gap-2">
                        @if(!$inquiry->is_read)
                            <form action="{{ route('inquiries.read', $inquiry) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;">Mark as Read</button>
                            </form>
                        @endif
                        @if($inquiry->sender->sellerProfile?->whatsapp ?? $inquiry->sender->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $inquiry->sender->phone) }}" target="_blank" class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;color:#25D366;">
                                <i class="bi bi-whatsapp"></i> Reply
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="sa-empty">
            <i class="bi bi-chat-dots"></i>
            <h3>No messages yet</h3>
            <p>When buyers contact you about your listings, messages will appear here</p>
        </div>
    @endforelse

    <div class="d-flex justify-content-center mt-3 sa-pagination">
        {{ $received->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>
@endsection
