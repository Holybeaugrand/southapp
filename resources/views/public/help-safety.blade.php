@extends('layouts.app')

@section('content')
    <section class="premium-panel p-4">
        <x-section-heading title="Help and safety" subtitle="A simple trust guide for buyers and sellers." />

        <div class="trust-grid">
            <article class="surface-card p-4">
                <h3>Meet in safe public places</h3>
                <p class="meta-copy">Choose busy public locations for in-person exchanges and avoid carrying unnecessary cash.</p>
            </article>
            <article class="surface-card p-4">
                <h3>Verify before paying</h3>
                <p class="meta-copy">Inspect the item, confirm the seller, and use the report button if anything feels suspicious.</p>
            </article>
            <article class="surface-card p-4">
                <h3>Keep conversations clear</h3>
                <p class="meta-copy">Use WhatsApp, calls, or inquiry messages to confirm availability, condition, and pickup details.</p>
            </article>
        </div>
    </section>
@endsection
