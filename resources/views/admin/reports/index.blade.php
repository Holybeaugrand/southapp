@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <section class="admin-table-card">
        <x-section-heading title="Manage reports" subtitle="Review user-submitted moderation flags." />
        <table class="admin-table">
            <thead><tr><th>Listing</th><th>Reporter</th><th>Reason</th><th>Status</th><th>Review</th></tr></thead>
            <tbody>
                @foreach($reports as $report)
                    <tr>
                        <td>{{ $report->listing->title }}</td>
                        <td>{{ $report->reporter->name ?? 'Guest' }}</td>
                        <td>{{ $report->reason }}</td>
                        <td><span class="status-pill status-pill--{{ $report->status }}">{{ ucfirst($report->status) }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.reports.update', $report) }}" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm">
                                    @foreach(['pending', 'resolved', 'dismissed'] as $status)
                                        <option value="{{ $status }}" @selected($report->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-premium-soft btn-sm">Save</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $reports->links() }}</div>
    </section>
@endsection
