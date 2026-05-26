@extends('layouts.admin')
@section('title', 'Manage Cities')

@section('content')
<h1 class="mb-4">Manage Cities</h1>

<div class="sa-card sa-card-body mb-4">
    <h3 class="mb-3">Add New City</h3>
    <form action="{{ route('admin.cities.store') }}" method="POST" class="d-flex gap-2 align-items-end">
        @csrf
        <div class="flex-grow-1">
            <label class="sa-label">City Name</label>
            <input type="text" name="name" class="sa-input" placeholder="City name" required>
        </div>
        <div style="width:200px;">
            <label class="sa-label">Province</label>
            <input type="text" name="province" class="sa-input" placeholder="Province">
        </div>
        <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Add</button>
    </form>
</div>

<div class="sa-card">
    <div class="table-responsive">
        <table class="sa-table">
            <thead>
                <tr><th>Name</th><th>Province</th><th>Listings</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($cities as $city)
                    <tr>
                        <td><strong style="font-size:0.875rem;">{{ $city->name }}</strong></td>
                        <td style="font-size:0.8125rem;color:var(--sa-text-secondary);">{{ $city->province }}</td>
                        <td style="font-size:0.8125rem;">{{ $city->listings_count }}</td>
                        <td><span class="sa-badge {{ $city->is_active ? 'sa-badge-success' : 'sa-badge-muted' }}">{{ $city->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <form action="{{ route('admin.cities.toggle', $city) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;">{{ $city->is_active ? 'Hide' : 'Show' }}</button>
                                </form>
                                <form action="{{ route('admin.cities.destroy', $city) }}" method="POST" onsubmit="return confirm('Delete this city?')">
                                    @csrf @method('DELETE')
                                    <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;color:var(--sa-danger);"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
