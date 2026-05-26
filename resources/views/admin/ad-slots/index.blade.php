@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Ad Slots</h1>
        <p class="text-secondary mb-0" style="font-size:0.875rem;">Manage ad placement locations across the platform</p>
    </div>
    <a href="{{ route('admin.ad-slots.create') }}" class="sa-btn sa-btn-red">
        <i class="bi bi-plus-circle"></i> Create Slot
    </a>
</div>

<div class="sa-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background:var(--sa-bg);border-bottom:2px solid var(--sa-border);">
                <tr>
                    <th style="padding:1rem;">Slot Name</th>
                    <th style="padding:1rem;">Code</th>
                    <th style="padding:1rem;">Page / Position</th>
                    <th style="padding:1rem;">Type</th>
                    <th style="padding:1rem;">Max Ads</th>
                    <th style="padding:1rem;">Assigned Ads</th>
                    <th style="padding:1rem;">Status</th>
                    <th style="padding:1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($slots as $slot)
                    <tr>
                        <td style="padding:1rem;">
                            <strong>{{ $slot->name }}</strong>
                            @if($slot->description)
                                <br><small class="text-muted">{{ Str::limit($slot->description, 50) }}</small>
                            @endif
                        </td>
                        <td style="padding:1rem;">
                            <code style="background:var(--sa-bg);padding:0.25rem 0.5rem;border-radius:4px;font-size:0.75rem;">{{ $slot->code }}</code>
                        </td>
                        <td style="padding:1rem;">
                            <div style="font-size:0.875rem;">{{ $slot->page ?: 'N/A' }}</div>
                            <small class="text-muted">{{ $slot->position ?: 'N/A' }}</small>
                        </td>
                        <td style="padding:1rem;">
                            <span class="sa-badge sa-badge-muted" style="font-size:0.75rem;">{{ ucfirst($slot->type) }}</span>
                        </td>
                        <td style="padding:1rem;">{{ $slot->max_ads }}</td>
                        <td style="padding:1rem;">
                            <span class="badge bg-primary">{{ $slot->assignments_count }}</span>
                        </td>
                        <td style="padding:1rem;">
                            <span class="badge bg-{{ $slot->status === 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($slot->status) }}
                            </span>
                        </td>
                        <td style="padding:1rem;">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.ad-slots.edit', $slot) }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.ad-slots.destroy', $slot) }}" class="d-inline" onsubmit="return confirm('Delete this slot?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <p class="text-secondary">No ad slots found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="sa-card sa-card-body mt-4">
    <h3 class="mb-3"><i class="bi bi-info-circle"></i> How to Use Ad Slots</h3>
    <p style="font-size:0.875rem;color:var(--sa-text-secondary);">
        To display ads in your views, use the community-ad component with the slot code:
    </p>
    <pre style="background:var(--sa-bg);padding:1rem;border-radius:var(--sa-radius);font-size:0.8125rem;"><code>@include('components.community-ad', ['slot' => 'slot-code-here'])</code></pre>
    <p style="font-size:0.875rem;color:var(--sa-text-secondary);margin-top:1rem;">
        Example: <code style="background:var(--sa-bg);padding:0.25rem 0.5rem;border-radius:4px;">@include('components.community-ad', ['slot' => 'home-hero'])</code>
    </p>
</div>
@endsection
