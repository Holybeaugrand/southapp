@extends('layouts.admin')
@section('title', 'Static Pages')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h1 class="sa-admin-page-title mb-0">Static Pages</h1>
        <p class="text-secondary" style="font-size:0.8125rem;margin:0;">Manage public content pages (About, Privacy, Terms, Help, FAQ, etc.)</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        {{-- Template quick-create buttons --}}
        @foreach(['privacy'=>['icon'=>'bi-shield-lock-fill','label'=>'Privacy'],'terms'=>['icon'=>'bi-file-text-fill','label'=>'Terms'],'help'=>['icon'=>'bi-question-circle-fill','label'=>'Help'],'faq'=>['icon'=>'bi-chat-left-text-fill','label'=>'FAQ']] as $key => $info)
            @if(!$pages->where('page_type', $key)->count())
                <a href="{{ route('admin.pages.create', ['template' => $key]) }}"
                   class="sa-btn sa-btn-outline sa-btn-sm" title="Create {{ $info['label'] }} page from template">
                    <i class="bi {{ $info['icon'] }}"></i> {{ $info['label'] }}
                </a>
            @endif
        @endforeach
        <a href="{{ route('admin.pages.create') }}" class="sa-btn sa-btn-primary sa-btn-sm">
            <i class="bi bi-plus-lg"></i> New Page
        </a>
    </div>
</div>

@if(session('success'))
    <div class="sa-alert sa-alert-success mb-4"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
@endif

@if($pages->isEmpty())
    <div class="sa-empty">
        <i class="bi bi-file-earmark-text"></i>
        <h3>No pages yet</h3>
        <p>Create your first static page — use a template to get started quickly.</p>
        <div class="d-flex gap-2 justify-content-center flex-wrap mt-3">
            @foreach(['privacy'=>'Privacy Policy','terms'=>'Terms & Conditions','help'=>'Help Center','faq'=>'FAQ'] as $key => $label)
                <a href="{{ route('admin.pages.create', ['template' => $key]) }}" class="sa-btn sa-btn-outline sa-btn-sm">
                    <i class="bi bi-lightning-fill" style="color:var(--sa-red);"></i> {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
@else
    <div class="sa-card" style="overflow:hidden;">
        <table class="sa-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Slug / URL</th>
                    <th>Status</th>
                    <th>Nav</th>
                    <th>Updated</th>
                    <th style="width:120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pages as $page)
                    <tr>
                        <td>
                            <div style="font-weight:600;font-size:0.875rem;">{{ $page->title }}</div>
                            @if($page->excerpt)
                                <div class="text-secondary" style="font-size:0.75rem;">{{ Str::limit($page->excerpt, 60) }}</div>
                            @endif
                        </td>
                        <td>
                            @php
                                $typeIcons = ['privacy'=>'bi-shield-lock-fill','terms'=>'bi-file-text-fill','help'=>'bi-question-circle-fill','faq'=>'bi-chat-left-text-fill','general'=>'bi-file-earmark'];
                                $typeColors = ['privacy'=>'var(--sa-info)','terms'=>'var(--sa-warning)','help'=>'var(--sa-success)','faq'=>'var(--sa-red)','general'=>'var(--sa-text-muted)'];
                                $pt = $page->page_type ?? 'general';
                            @endphp
                            <span style="display:inline-flex;align-items:center;gap:0.25rem;font-size:0.75rem;font-weight:600;color:{{ $typeColors[$pt] ?? 'var(--sa-text-muted)' }};">
                                <i class="bi {{ $typeIcons[$pt] ?? 'bi-file-earmark' }}"></i>
                                {{ \App\Models\Page::TYPES[$pt] ?? ucfirst($pt) }}
                            </span>
                        </td>
                        <td>
                            <code style="font-size:0.75rem;">/page/{{ $page->slug }}</code>
                        </td>
                        <td>
                            <span class="sa-badge {{ $page->status === 'published' ? 'sa-badge-green' : 'sa-badge-muted' }}">
                                {{ ucfirst($page->status) }}
                            </span>
                        </td>
                        <td>
                            @if($page->show_in_nav)
                                <span class="sa-badge sa-badge-green"><i class="bi bi-check"></i> Yes</span>
                            @else
                                <span class="text-secondary" style="font-size:0.8125rem;">—</span>
                            @endif
                        </td>
                        <td style="font-size:0.8125rem;color:var(--sa-text-muted);">
                            {{ $page->updated_at->diffForHumans() }}
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('page.show', $page->slug) }}" target="_blank"
                                   class="sa-btn sa-btn-ghost sa-btn-sm" title="Preview">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.pages.edit', $page) }}"
                                   class="sa-btn sa-btn-ghost sa-btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.pages.destroy', $page) }}" method="POST"
                                      onsubmit="return confirm('Delete this page?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="sa-btn sa-btn-ghost sa-btn-sm text-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
