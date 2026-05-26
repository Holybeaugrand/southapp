@extends('layouts.app')
@section('title', 'Help & Safety')

@section('content')
<div class="sa-page py-3">
    <h1 class="mb-3">Help & Safety</h1>

    <div class="sa-card sa-card-body mb-3">
        <h3 class="mb-2">How to Buy</h3>
        <ol style="font-size:0.875rem;color:var(--sa-text-secondary);line-height:2;padding-left:1.25rem;">
            <li>Browse or search for items you need</li>
            <li>View listing details and photos carefully</li>
            <li>Contact the seller via WhatsApp, call, or message</li>
            <li>Agree on price and meeting location</li>
            <li>Meet in a safe, public place to complete the deal</li>
        </ol>
    </div>

    <div class="sa-card sa-card-body mb-3">
        <h3 class="mb-2">How to Sell</h3>
        <ol style="font-size:0.875rem;color:var(--sa-text-secondary);line-height:2;padding-left:1.25rem;">
            <li>Create an account and set up your seller profile</li>
            <li>Tap the "Sell" button to create a new listing</li>
            <li>Add clear photos, description, and fair price</li>
            <li>Respond quickly to buyer inquiries</li>
            <li>Mark your listing as sold when the deal is done</li>
        </ol>
    </div>

    <div class="sa-card sa-card-body mb-3">
        <h3 class="mb-2">Safety Tips</h3>
        <ul style="font-size:0.875rem;color:var(--sa-text-secondary);line-height:2;padding-left:1.25rem;">
            <li>Always meet in public, well-lit places</li>
            <li>Never share personal financial information</li>
            <li>Inspect items before paying</li>
            <li>Be wary of deals that seem too good to be true</li>
            <li>Report suspicious listings or users immediately</li>
            <li>Trust your instincts — if something feels off, walk away</li>
        </ul>
    </div>

    <div class="sa-card sa-card-body mb-3">
        <h3 class="mb-2">Report a Problem</h3>
        <p style="font-size:0.875rem;color:var(--sa-text-secondary);">
            If you encounter a fraudulent listing or suspicious user, use the report button on the listing page or contact us directly.
        </p>
        <a href="{{ route('contact') }}" class="sa-btn sa-btn-outline sa-btn-sm">Contact Support</a>
    </div>
</div>
@endsection
