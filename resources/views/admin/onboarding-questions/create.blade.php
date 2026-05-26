@extends('layouts.admin')
@section('content')

<div class="mb-4 d-flex align-items-center gap-3">
    <a href="{{ route('admin.onboarding-questions.index') }}" class="sa-btn sa-btn-ghost sa-btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h1 class="mb-0">Add Question</h1>
        <p class="text-secondary mb-0" style="font-size:0.875rem;">Create a new cultural verification question</p>
    </div>
</div>

@include('admin.onboarding-questions._form', ['question' => null, 'action' => route('admin.onboarding-questions.store'), 'method' => 'POST'])
@endsection
