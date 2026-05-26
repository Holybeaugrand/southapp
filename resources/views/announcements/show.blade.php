@extends('layouts.app')
@section('title', $announcement->title)

@section('content')
<div class="sa-page py-3">

    {{-- Back Button --}}
    <a href="{{ route('announcements.index') }}" class="sa-btn sa-btn-outline sa-btn-sm mb-3">
        <i class="bi bi-arrow-left"></i> Back to News
    </a>

    {{-- Announcement Card --}}
    <div class="sa-card sa-card-body">
        {{-- Header with Icon --}}
        <div class="d-flex gap-3 mb-3">
            <div style="flex-shrink:0;">
                <div style="width:56px;height:56px;border-radius:14px;background:var(--bs-{{ $announcement->color }});display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.5rem;">
                    <i class="bi {{ $announcement->typeIcon() }}"></i>
                </div>
            </div>
            <div style="flex:1;min-width:0;">
                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                    @if($announcement->is_pinned)
                        <span class="sa-badge sa-badge-warning"><i class="bi bi-pin-angle-fill"></i> Pinned</span>
                    @endif
                    <span class="sa-badge sa-badge-{{ $announcement->colorClass() }}">{{ $announcement->typeLabel() }}</span>
                </div>
                <h1 style="font-size:1.375rem;margin-bottom:0.25rem;">{{ $announcement->title }}</h1>
                <small class="text-muted">
                    <i class="bi bi-calendar"></i> {{ $announcement->published_at?->format('F d, Y') ?? 'Just now' }}
                    @if($announcement->user)
                        <span class="mx-1">·</span> <i class="bi bi-person"></i> {{ $announcement->user->name }}
                    @endif
                </small>
            </div>
        </div>

        {{-- Featured Image --}}
        @if($announcement->image)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $announcement->image) }}" alt="" class="img-fluid rounded" style="width:100%;max-height:300px;object-fit:cover;">
            </div>
        @endif

        {{-- Content --}}
        <div class="announcement-content" style="font-size:0.9375rem;line-height:1.7;">
            {!! nl2br(e($announcement->content)) !!}
        </div>

        {{-- Action Button --}}
        @if($announcement->action_url && $announcement->action_text)
            <div class="mt-4 pt-3" style="border-top:1px solid var(--sa-border-light);">
                <a href="{{ $announcement->action_url }}" class="sa-btn sa-btn-red">
                    {{ $announcement->action_text }} <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endif
    </div>

    {{-- Expiry Notice --}}
    @if($announcement->expires_at)
        <div class="alert alert-warning mt-3 d-flex align-items-center gap-2" style="font-size:0.8125rem;">
            <i class="bi bi-clock"></i>
            <span>This announcement expires on {{ $announcement->expires_at->format('F d, Y') }}</span>
        </div>
    @endif

</div>
@endsection
