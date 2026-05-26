@extends('layouts.admin')
@section('title', 'Mail Logs')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <a href="{{ route('admin.smtp.index') }}" class="sa-btn sa-btn-ghost sa-btn-sm" style="margin-bottom:0.25rem;">
            <i class="bi bi-arrow-left"></i> Back to SMTP
        </a>
        <h1 class="mb-1">Mail Activity Logs</h1>
        <p class="text-secondary mb-0" style="font-size:0.875rem;">
            Audit trail of every email dispatched by the platform.
        </p>
    </div>
    <form method="POST" action="{{ route('admin.smtp.clear-logs') }}"
          onsubmit="return confirm('Delete log entries older than 30 days?');"
          class="d-flex gap-2 align-items-center">
        @csrf
        <input type="number" name="days" value="30" min="1" max="365" class="sa-input" style="width:80px;">
        <span style="font-size:0.8125rem;color:var(--sa-text-muted);">days</span>
        <button class="sa-btn sa-btn-outline sa-btn-sm" style="border-color:var(--sa-danger);color:var(--sa-danger);">
            <i class="bi bi-trash3"></i> Clear Old
        </button>
    </form>
</div>

{{-- KPI strip --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="sa-card sa-card-body" style="padding:0.875rem;">
            <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;font-weight:700;">Today Sent</div>
            <div style="font-size:1.5rem;font-weight:800;color:var(--sa-success);">{{ $stats['today_sent'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sa-card sa-card-body" style="padding:0.875rem;">
            <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;font-weight:700;">Today Failed</div>
            <div style="font-size:1.5rem;font-weight:800;color:{{ $stats['today_failed'] > 0 ? 'var(--sa-danger)' : 'var(--sa-text-muted)' }};">{{ $stats['today_failed'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sa-card sa-card-body" style="padding:0.875rem;">
            <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;font-weight:700;">Success Rate</div>
            <div style="font-size:1.5rem;font-weight:800;color:var(--sa-text);">{{ $stats['success_rate'] !== null ? $stats['success_rate'] . '%' : '—' }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sa-card sa-card-body" style="padding:0.875rem;">
            <div style="font-size:0.6875rem;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;font-weight:700;">All-Time</div>
            <div style="font-size:1.5rem;font-weight:800;color:var(--sa-text);">{{ $stats['all_time_total'] }}</div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="sa-card sa-card-body mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="sa-label" style="font-size:0.75rem;">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="sa-input"
                   placeholder="Recipient email or subject…">
        </div>
        <div class="col-md-3">
            <label class="sa-label" style="font-size:0.75rem;">Status</label>
            <select name="status" class="sa-input">
                <option value="">All statuses</option>
                <option value="sent"   {{ request('status') === 'sent'   ? 'selected' : '' }}>Sent</option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                <option value="queued" {{ request('status') === 'queued' ? 'selected' : '' }}>Queued</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="sa-btn sa-btn-red w-100"><i class="bi bi-funnel"></i> Filter</button>
        </div>
    </form>
</div>

{{-- Logs table --}}
<div class="sa-card">
    <div class="table-responsive">
        <table class="table mb-0" style="font-size:0.8125rem;">
            <thead style="background:var(--sa-bg);">
                <tr>
                    <th style="padding:0.75rem;font-size:0.6875rem;text-transform:uppercase;font-weight:700;color:var(--sa-text-muted);">Sent</th>
                    <th style="padding:0.75rem;font-size:0.6875rem;text-transform:uppercase;font-weight:700;color:var(--sa-text-muted);">Recipient</th>
                    <th style="padding:0.75rem;font-size:0.6875rem;text-transform:uppercase;font-weight:700;color:var(--sa-text-muted);">Subject</th>
                    <th style="padding:0.75rem;font-size:0.6875rem;text-transform:uppercase;font-weight:700;color:var(--sa-text-muted);">Mailer</th>
                    <th style="padding:0.75rem;font-size:0.6875rem;text-transform:uppercase;font-weight:700;color:var(--sa-text-muted);">Status</th>
                    <th style="padding:0.75rem;font-size:0.6875rem;text-transform:uppercase;font-weight:700;color:var(--sa-text-muted);">Detail</th>
                    <th style="padding:0.75rem;font-size:0.6875rem;text-transform:uppercase;font-weight:700;color:var(--sa-text-muted);">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="padding:0.75rem;color:var(--sa-text-muted);white-space:nowrap;">
                        <div style="font-weight:600;color:var(--sa-text);">{{ $log->created_at->format('M d, H:i') }}</div>
                        <div style="font-size:0.6875rem;">{{ $log->created_at->diffForHumans(short: true) }}</div>
                    </td>
                    <td style="padding:0.75rem;">
                        <div style="font-weight:600;">{{ $log->to_address }}</div>
                        @if($log->to_name)<div style="font-size:0.6875rem;color:var(--sa-text-muted);">{{ $log->to_name }}</div>@endif
                    </td>
                    <td style="padding:0.75rem;color:var(--sa-text-secondary);">{{ Str::limit($log->subject ?? '—', 60) }}</td>
                    <td style="padding:0.75rem;color:var(--sa-text-muted);font-family:monospace;font-size:0.7rem;">{{ $log->mailer }}</td>
                    <td style="padding:0.75rem;">
                        @if($log->status === 'sent')
                        <span class="sa-badge sa-badge-success" style="font-size:0.6875rem;"><i class="bi bi-check"></i> Sent</span>
                        @elseif($log->status === 'failed')
                        <span class="sa-badge sa-badge-danger" style="font-size:0.6875rem;"><i class="bi bi-x"></i> Failed</span>
                        @else
                        <span class="sa-badge sa-badge-muted" style="font-size:0.6875rem;"><i class="bi bi-clock"></i> {{ ucfirst($log->status) }}</span>
                        @endif
                    </td>
                    <td style="padding:0.75rem;color:var(--sa-text-secondary);font-size:0.75rem;max-width:280px;">
                        @if($log->error)
                        <span style="color:var(--sa-danger);" title="{{ $log->error }}">{{ Str::limit($log->error, 80) }}</span>
                        @elseif($log->sent_at)
                        <span style="color:var(--sa-text-muted);">{{ $log->sent_at->diffForHumans(short: true) }}</span>
                        @else
                        —
                        @endif
                    </td>
                    <td style="padding:0.75rem;">
                        @if(in_array($log->status, ['failed', 'queued']))
                        <form method="POST" action="{{ route('admin.smtp.retry-log', $log) }}"
                              onsubmit="return confirm('Re-send this email to {{ $log->to_address }}?');">
                            @csrf
                            <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm" style="font-size:0.6875rem;padding:3px 10px;">
                                <i class="bi bi-arrow-repeat"></i> Retry
                            </button>
                        </form>
                        @else
                        <span style="color:var(--sa-text-muted);font-size:0.75rem;">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding:3rem 1rem;text-align:center;color:var(--sa-text-muted);">
                        <i class="bi bi-inbox" style="font-size:2.5rem;display:block;margin-bottom:0.5rem;"></i>
                        No mail activity yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
    <div class="p-3 border-top">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
