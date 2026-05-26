@extends('layouts.admin')
@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="mb-1">Onboarding Questions</h1>
        <p class="text-secondary mb-0" style="font-size:0.875rem;">Cultural verification questions presented to new users after OTP</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.signup-settings.index') }}" class="sa-btn sa-btn-outline sa-btn-sm">
            <i class="bi bi-gear"></i> Settings
        </a>
        <a href="{{ route('admin.onboarding-questions.create') }}" class="sa-btn sa-btn-red">
            <i class="bi bi-plus-circle"></i> Add Question
        </a>
    </div>
</div>

<div class="sa-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background:var(--sa-bg);border-bottom:2px solid var(--sa-border);">
                <tr>
                    <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;font-weight:700;">#</th>
                    <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;font-weight:700;">Question</th>
                    <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;font-weight:700;">Category</th>
                    <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;font-weight:700;">Difficulty</th>
                    <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;font-weight:700;">Answers</th>
                    <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;font-weight:700;">Status</th>
                    <th style="padding:1rem;font-size:0.75rem;text-transform:uppercase;font-weight:700;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($questions as $q)
                <tr>
                    <td style="padding:1rem;color:var(--sa-text-muted);font-size:0.875rem;">{{ $q->sort_order }}</td>
                    <td style="padding:1rem;max-width:340px;">
                        <div style="font-weight:600;font-size:0.875rem;line-height:1.4;">{{ Str::limit($q->question, 80) }}</div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">
                            Weight: {{ $q->weight }}
                        </div>
                    </td>
                    <td style="padding:1rem;">
                        <span class="sa-badge sa-badge-muted" style="font-size:0.6875rem;text-transform:capitalize;">{{ $q->category }}</span>
                    </td>
                    <td style="padding:1rem;">
                        @php
                            $diffColors = ['easy' => 'sa-badge-success', 'medium' => 'sa-badge-warning', 'hard' => 'sa-badge-red'];
                        @endphp
                        <span class="sa-badge {{ $diffColors[$q->difficulty] ?? 'sa-badge-muted' }}" style="font-size:0.6875rem;">
                            {{ ucfirst($q->difficulty) }}
                        </span>
                    </td>
                    <td style="padding:1rem;font-size:0.8125rem;">
                        <div>{{ $q->answers->count() }} options</div>
                        <div style="font-size:0.75rem;color:var(--sa-success);">
                            ✓ {{ $q->answers->where('is_correct', true)->count() }} correct
                        </div>
                    </td>
                    <td style="padding:1rem;">
                        <span class="badge bg-{{ $q->is_active ? 'success' : 'secondary' }}">
                            {{ $q->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td style="padding:1rem;">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.onboarding-questions.edit', $q) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.onboarding-questions.destroy', $q) }}"
                                  onsubmit="return confirm('Delete this question?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="bi bi-question-circle" style="font-size:3rem;color:var(--sa-text-muted);"></i>
                        <p class="text-secondary mt-2">No questions yet</p>
                        <a href="{{ route('admin.onboarding-questions.create') }}" class="sa-btn sa-btn-red">Add First Question</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
