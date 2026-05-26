@extends('layouts.admin')
@section('content')

<div class="mb-4 d-flex align-items-center gap-3">
    <a href="{{ route('admin.onboarding-questions.index') }}" class="sa-btn sa-btn-ghost sa-btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h1 class="mb-0">Edit Question</h1>
        <p class="text-secondary mb-0" style="font-size:0.875rem;">{{ Str::limit($question->question, 60) }}</p>
    </div>
</div>

@include('admin.onboarding-questions._form', ['action' => route('admin.onboarding-questions.update', $question), 'method' => 'PUT'])
@endsection
