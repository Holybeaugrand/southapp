@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <section class="admin-table-card">
        <x-section-heading title="Manage listings" subtitle="Moderate, feature, and promote marketplace listings." />

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Listing</th>
                    <th>Seller</th>
                    <th>Status</th>
                    <th>Flags</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($listings as $listing)
                    <tr>
                        <td>
                            <strong>{{ $listing->title }}</strong>
                            <div class="text-muted small">{{ $listing->city?->name ?? 'N/A' }}</div>
                        </td>
                        <td>{{ $listing->user->name }}</td>
                        <td><span class="status-pill status-pill--{{ $listing->status }}">{{ ucfirst($listing->status) }}</span></td>
                        <td class="text-muted small">
                            {{ $listing->is_featured ? 'Featured' : 'Standard' }} /
                            {{ $listing->is_promoted ? 'Promoted' : 'Organic' }}
                        </td>
                        <td>
                            <div class="table-actions">
                                @foreach([
                                    'approve' => 'Approve',
                                    'reject' => 'Reject',
                                    $listing->is_featured ? 'unfeature' : 'feature' => $listing->is_featured ? 'Unfeature' : 'Feature',
                                    $listing->is_promoted ? 'unpromote' : 'promote' => $listing->is_promoted ? 'Unpromote' : 'Promote',
                                ] as $value => $label)
                                    <form method="POST" action="{{ route('admin.listings.update', $listing) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="{{ $value }}">
                                        <button type="submit" class="btn btn-premium-outline btn-sm">{{ $label }}</button>
                                    </form>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $listings->links() }}</div>
    </section>
@endsection
