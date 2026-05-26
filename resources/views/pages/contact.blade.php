@extends('layouts.app')
@section('title', 'Contact')

@section('content')
<div class="sa-page py-3">
    <h1 class="mb-3">Contact Us</h1>

    <div class="sa-card sa-card-body mb-3">
        <p style="font-size:0.875rem;color:var(--sa-text-secondary);margin-bottom:1.5rem;">
            Have a question, suggestion, or need help? Get in touch with us.
        </p>
        <div class="d-flex flex-column gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="sa-cat-icon"><i class="bi bi-envelope"></i></div>
                <div>
                    <strong style="font-size:0.875rem;">Email</strong>
                    <p style="font-size:0.8125rem;color:var(--sa-text-secondary);margin-bottom:0;">{{ site_content('contact.email', 'hello@southapp.co.za') }}</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="sa-cat-icon"><i class="bi bi-whatsapp"></i></div>
                <div>
                    <strong style="font-size:0.875rem;">WhatsApp</strong>
                    <p style="font-size:0.8125rem;color:var(--sa-text-secondary);margin-bottom:0;">{{ site_content('contact.whatsapp', '+27 81 234 5678') }}</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="sa-cat-icon"><i class="bi bi-geo-alt"></i></div>
                <div>
                    <strong style="font-size:0.875rem;">Location</strong>
                    <p style="font-size:0.8125rem;color:var(--sa-text-secondary);margin-bottom:0;">Johannesburg, South Africa</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
