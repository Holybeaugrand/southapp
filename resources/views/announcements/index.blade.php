@extends('layouts.app')
@section('title', 'Community News & Announcements')

@section('content')
<div class="sa-page py-3">

    {{-- Header --}}
    <div class="sa-card sa-card-body mb-3">
        <div class="text-center">
            <div style="width:60px;height:60px;border-radius:16px;background:linear-gradient(135deg,var(--sa-red),#8F2323);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;color:#fff;font-size:1.5rem;">
                <i class="bi bi-megaphone-fill"></i>
            </div>
            <h1 class="mb-2" style="font-size:1.5rem;">Community News</h1>
            <p class="text-secondary mb-0" style="font-size:0.875rem;">
                Stay updated with the latest announcements, news, and important updates from SouthApp.
            </p>
        </div>
    </div>

    {{-- Announcements List --}}
    @forelse($announcements as $announcement)
        <div class="sa-card sa-card-body mb-3 {{ $announcement->is_pinned ? 'border-warning' : '' }}" style="{{ $announcement->is_pinned ? 'border-left:4px solid var(--sa-warning) !important;' : '' }}">
            <div class="d-flex gap-3">
                {{-- Icon --}}
                <div style="flex-shrink:0;">
                    <div style="width:48px;height:48px;border-radius:12px;background:var(--bs-{{ $announcement->color }});display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.25rem;">
                        <i class="bi {{ $announcement->typeIcon() }}"></i>
                    </div>
                </div>

                {{-- Content --}}
                <div style="flex:1;min-width:0;">
                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                        @if($announcement->is_pinned)
                            <span class="sa-badge sa-badge-warning"><i class="bi bi-pin-angle-fill"></i> Pinned</span>
                        @endif
                        <span class="sa-badge sa-badge-{{ $announcement->colorClass() }}">{{ $announcement->typeLabel() }}</span>
                        <small class="text-muted">{{ $announcement->published_at?->diffForHumans() ?? 'Just now' }}</small>
                    </div>

                    <h3 style="font-size:1.0625rem;margin-bottom:0.5rem;">{{ $announcement->title }}</h3>
                    <p class="text-secondary mb-2" style="font-size:0.875rem;">{{ Str::limit(strip_tags($announcement->content), 150) }}</p>

                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('announcements.show', $announcement) }}" class="sa-btn sa-btn-red sa-btn-sm">
                            Read More <i class="bi bi-arrow-right"></i>
                        </a>
                        @if($announcement->action_url && $announcement->action_text)
                            <a href="{{ $announcement->action_url }}" class="sa-btn sa-btn-outline sa-btn-sm">
                                {{ $announcement->action_text }} <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            @if($announcement->image)
                <div class="mt-3">
                    <img src="{{ asset('storage/' . $announcement->image) }}" alt="" class="img-fluid rounded" style="max-height:200px;width:100%;object-fit:cover;">
                </div>
            @endif
        </div>
    @empty
        <div class="sa-card sa-card-body text-center py-5">
            <i class="bi bi-megaphone text-muted" style="font-size:3rem;"></i>
            <p class="text-muted mt-3 mb-0">No announcements yet</p>
            <small class="text-muted">Check back later for community news and updates</small>
        </div>
    @endforelse

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $announcements->links('vendor.pagination.bootstrap-5') }}
    </div>

</div>
@endsection
