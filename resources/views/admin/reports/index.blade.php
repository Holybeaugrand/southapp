@extends('layouts.admin')
@section('title', 'Manage Reports')

@section('content')
<h1 class="mb-4">Manage Reports</h1>

<div class="sa-scroll-row mb-3" style="gap:0.5rem;">
    <a href="{{ route('admin.reports.index') }}" class="sa-chip {{ !request('status') ? 'active' : '' }}">All</a>
    <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="sa-chip {{ request('status') == 'pending' ? 'active' : '' }}">Pending</a>
    <a href="{{ route('admin.reports.index', ['status' => 'resolved']) }}" class="sa-chip {{ request('status') == 'resolved' ? 'active' : '' }}">Resolved</a>
    <a href="{{ route('admin.reports.index', ['status' => 'dismissed']) }}" class="sa-chip {{ request('status') == 'dismissed' ? 'active' : '' }}">Dismissed</a>
</div>

<div class="sa-card">
    <div class="table-responsive">
        <table class="sa-table">
            <thead>
                <tr><th>Reason</th><th>Listing</th><th>Reporter</th><th>Details</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td><strong style="font-size:0.8125rem;">{{ $report->reason }}</strong></td>
                        <td style="font-size:0.8125rem;">{{ Str::limit($report->listing->title ?? 'Deleted', 25) }}</td>
                        <td style="font-size:0.8125rem;">{{ $report->user->name }}</td>
                        <td style="font-size:0.75rem;color:var(--sa-text-secondary);max-width:200px;">{{ Str::limit($report->details, 50) }}</td>
                        <td><span class="sa-badge {{ $report->status === 'pending' ? 'sa-badge-warning' : ($report->status === 'resolved' ? 'sa-badge-success' : 'sa-badge-muted') }}">{{ ucfirst($report->status) }}</span></td>
                        <td>
                            @if($report->status === 'pending')
                                <div class="d-flex gap-1">
                                    <form action="{{ route('admin.reports.resolve', $report) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="sa-btn sa-btn-success sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;">Resolve</button>
                                    </form>
                                    <form action="{{ route('admin.reports.dismiss', $report) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;">Dismiss</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">No reports found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 d-flex justify-content-center sa-pagination">
        {{ $reports->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>
@endsection
