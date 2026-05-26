@extends('layouts.admin')
@section('title', 'Version History — ' . $content->label)

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.page-editor.index', ['section' => $content->section]) }}" class="sa-btn sa-btn-ghost sa-btn-icon" style="width:36px;height:36px;"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h1 class="mb-0" style="font-size:1.25rem;">{{ $content->label }}</h1>
        <span style="font-size:0.75rem;color:var(--sa-text-muted);font-family:monospace;">{{ $content->key }}</span>
    </div>
</div>

<div class="sa-card sa-card-body mb-3">
    <h3 class="mb-2" style="font-size:0.9375rem;">Current Value</h3>
    @if($content->type === 'image' && $content->value)
        <img src="{{ $content->value }}" alt="" style="max-height:80px;border-radius:8px;">
    @else
        <div style="font-size:0.8125rem;background:var(--sa-bg);padding:0.75rem;border-radius:var(--sa-radius);word-break:break-word;white-space:pre-wrap;">{{ $content->value ?: '(empty)' }}</div>
    @endif

    @if($content->hasDraft())
        <div class="mt-2">
            <span class="sa-badge sa-badge-warning">Pending Draft</span>
            <div style="font-size:0.8125rem;background:#FFF8ED;padding:0.75rem;border-radius:var(--sa-radius);margin-top:0.25rem;word-break:break-word;white-space:pre-wrap;">{{ $content->draft_value }}</div>
        </div>
    @endif
</div>

<h2 class="mb-3" style="font-size:1rem;">Version History ({{ $versions->count() }})</h2>

@if($versions->isEmpty())
    <div class="sa-empty">
        <i class="bi bi-clock-history"></i>
        <h3>No versions yet</h3>
        <p>Versions are created each time a value is published or rolled back.</p>
    </div>
@else
    @foreach($versions as $v)
        <div class="sa-card sa-card-body mb-2">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span style="font-size:0.75rem;font-weight:600;">v{{ $v->id }}</span>
                        <span style="font-size:0.6875rem;color:var(--sa-text-muted);">{{ $v->created_at->format('M d, Y H:i') }}</span>
                        @if($v->changedByUser)
                            <span style="font-size:0.6875rem;color:var(--sa-text-secondary);">by {{ $v->changedByUser->name }}</span>
                        @endif
                    </div>
                    @if($v->note)
                        <div style="font-size:0.6875rem;color:var(--sa-text-muted);margin-bottom:0.25rem;">{{ $v->note }}</div>
                    @endif
                    <div style="font-size:0.8125rem;background:var(--sa-bg);padding:0.5rem;border-radius:var(--sa-radius-sm);word-break:break-word;white-space:pre-wrap;max-height:120px;overflow:auto;">{{ Str::limit($v->value, 300) }}</div>
                </div>
                <form action="{{ route('admin.page-editor.rollback', $content) }}" method="POST" onsubmit="return confirm('Rollback to this version?');">
                    @csrf
                    <input type="hidden" name="version_id" value="{{ $v->id }}">
                    <button class="sa-btn sa-btn-outline sa-btn-sm" style="white-space:nowrap;">
                        <i class="bi bi-arrow-counterclockwise"></i> Rollback
                    </button>
                </form>
            </div>
        </div>
    @endforeach
@endif
@endsection
