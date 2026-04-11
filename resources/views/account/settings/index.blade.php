@extends('layouts.app')

@section('content')
    <section class="settings-card">
        <x-section-heading title="Settings" subtitle="Adjust privacy and contact preferences." />

        <form method="POST" action="{{ route('account.settings.update') }}" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-md-6">
                <label class="form-label">Phone number</label>
                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $user->phone_number) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">WhatsApp number</label>
                <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', $user->whatsapp_number) }}">
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="is_public" name="is_public" value="1" @checked(old('is_public', $user->is_public))>
                    <label class="form-check-label" for="is_public">Show my profile publicly in the marketplace</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-premium">Save settings</button>
            </div>
        </form>
    </section>

    <section class="premium-panel p-4">
        <x-section-heading title="Saved searches" subtitle="Quick access to your favorite filters." />

        <div class="d-grid gap-3">
            @forelse($savedSearches as $savedSearch)
                <article class="surface-card p-4 d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center">
                    <div>
                        <strong>{{ $savedSearch->name }}</strong>
                        <p class="meta-copy mt-2">{{ $savedSearch->keyword ?: 'Saved marketplace filters' }}</p>
                    </div>
                    <form method="POST" action="{{ route('saved-searches.destroy', $savedSearch) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-premium-outline btn-sm">Remove</button>
                    </form>
                </article>
            @empty
                <x-empty-state title="No saved searches yet" message="Save a search from the marketplace results page to access it here." icon="bookmark" />
            @endforelse
        </div>
    </section>
@endsection
