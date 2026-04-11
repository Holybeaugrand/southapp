@extends('layouts.app')

@section('content')
    <section class="premium-panel p-4">
        <x-section-heading title="Contact SouthApp" subtitle="Questions, support, partnerships, or moderation concerns." />

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="surface-card p-4 h-100">
                    <h3>Need help?</h3>
                    <p class="meta-copy mt-3">Use this form to reach the SouthApp team. Messages can relate to support, community trust, or feature feedback.</p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="surface-card p-4">
                    <form method="POST" action="{{ route('pages.contact.send') }}" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control" placeholder="Your name">
                        </div>
                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control" placeholder="Your email">
                        </div>
                        <div class="col-12">
                            <textarea name="message" rows="6" class="form-control" placeholder="How can we help?"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-premium">Send message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
