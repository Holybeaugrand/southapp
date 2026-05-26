@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Advertisers</h1>
        <p class="text-secondary mb-0" style="font-size:0.875rem;">Manage local business advertisers</p>
    </div>
    <a href="{{ route('admin.advertisers.create') }}" class="sa-btn sa-btn-red">
        <i class="bi bi-plus-circle"></i> Add Advertiser
    </a>
</div>

<div class="sa-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background:var(--sa-bg);border-bottom:2px solid var(--sa-border);">
                <tr>
                    <th style="padding:1rem;">Business Name</th>
                    <th style="padding:1rem;">Contact</th>
                    <th style="padding:1rem;">Phone</th>
                    <th style="padding:1rem;">Active Ads</th>
                    <th style="padding:1rem;">Status</th>
                    <th style="padding:1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($advertisers as $advertiser)
                    <tr>
                        <td style="padding:1rem;">
                            <strong>{{ $advertiser->business_name }}</strong>
                        </td>
                        <td style="padding:1rem;">
                            {{ $advertiser->contact_name }}<br>
                            <small class="text-muted">{{ $advertiser->email }}</small>
                        </td>
                        <td style="padding:1rem;">{{ $advertiser->phone }}</td>
                        <td style="padding:1rem;">
                            <span class="badge bg-primary">{{ $advertiser->ads_count }}</span>
                        </td>
                        <td style="padding:1rem;">
                            <span class="badge bg-{{ $advertiser->status === 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($advertiser->status) }}
                            </span>
                        </td>
                        <td style="padding:1rem;">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.advertisers.edit', $advertiser) }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.advertisers.destroy', $advertiser) }}" class="d-inline" onsubmit="return confirm('Delete this advertiser?')">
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
                        <td colspan="6" class="text-center py-5">
                            <p class="text-secondary">No advertisers found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($advertisers->hasPages())
        <div class="p-3 border-top">
            {{ $advertisers->links() }}
        </div>
    @endif
</div>
@endsection
