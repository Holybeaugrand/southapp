@extends('layouts.app')

@section('content')
    <section class="premium-panel p-4">
        <x-section-heading title="Inquiries and messages" subtitle="Track received and sent listing inquiries." />

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="surface-card p-4 h-100">
                    <h3>Received inquiries</h3>
                    <div class="d-grid gap-3 mt-3">
                        @forelse($receivedInquiries as $inquiry)
                            <article class="surface-card p-3">
                                <strong>{{ $inquiry->listing->title }}</strong>
                                <p class="meta-copy mt-2">{{ $inquiry->message }}</p>
                                <div class="detail-meta mt-3 text-muted">
                                    <span><i class="bi bi-person"></i>{{ $inquiry->name }}</span>
                                    <span><i class="bi bi-envelope"></i>{{ $inquiry->email }}</span>
                                </div>
                            </article>
                        @empty
                            <x-empty-state title="No received inquiries" message="When buyers contact you, the messages will appear here." icon="chat-dots" />
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="surface-card p-4 h-100">
                    <h3>Sent inquiries</h3>
                    <div class="d-grid gap-3 mt-3">
                        @forelse($sentInquiries as $inquiry)
                            <article class="surface-card p-3">
                                <strong>{{ $inquiry->listing->title }}</strong>
                                <p class="meta-copy mt-2">{{ $inquiry->message }}</p>
                                <div class="detail-meta mt-3 text-muted">
                                    <span><i class="bi bi-shop"></i>{{ $inquiry->seller->name }}</span>
                                    <span><i class="bi bi-clock-history"></i>{{ $inquiry->created_at->diffForHumans() }}</span>
                                </div>
                            </article>
                        @empty
                            <x-empty-state title="No sent inquiries" message="Your outgoing listing questions will appear here." icon="send" />
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
