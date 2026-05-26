@extends('layouts.admin')
@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="mb-1">Signup & Onboarding Settings</h1>
        <p class="text-secondary mb-0" style="font-size:0.875rem;">Control eligibility questions, cultural verification, and phone validation</p>
    </div>
    <a href="{{ route('admin.onboarding-questions.index') }}" class="sa-btn sa-btn-outline sa-btn-sm">
        <i class="bi bi-question-circle"></i> Manage Questions
    </a>
</div>

<form method="POST" action="{{ route('admin.signup-settings.update') }}">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- ── Task 1: Nationality Question ──────────────────────────── --}}
            <div class="sa-card sa-card-body mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 class="mb-0"><i class="bi bi-person-check"></i> Eligibility Question</h3>
                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;font-size:0.875rem;">
                        <input type="hidden" name="eligibility_enabled" value="0">
                        <input type="checkbox" name="eligibility_enabled" value="1"
                               style="width:16px;height:16px;accent-color:var(--sa-red);"
                               {{ ($settings['eligibility_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                        Enabled
                    </label>
                </div>

                <div class="mb-3">
                    <label class="sa-label">Question Text</label>
                    <input type="text" name="eligibility_question" class="sa-input"
                           value="{{ $settings['eligibility_question'] ?? 'Ngue ke Congolais 242 ?' }}" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="sa-label">Yes Label</label>
                        <input type="text" name="eligibility_yes_label" class="sa-input"
                               value="{{ $settings['eligibility_yes_label'] ?? 'Oui' }}" required>
                    </div>
                    <div class="col-6">
                        <label class="sa-label">No Label</label>
                        <input type="text" name="eligibility_no_label" class="sa-input"
                               value="{{ $settings['eligibility_no_label'] ?? 'Non' }}" required>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="sa-label">Rejection Message <small class="text-muted">(shown when No is selected)</small></label>
                    <textarea name="eligibility_reject_message" class="sa-input" rows="2" required>{{ $settings['eligibility_reject_message'] ?? '' }}</textarea>
                </div>
            </div>

            {{-- ── Task 2: Cultural Onboarding ───────────────────────────── --}}
            <div class="sa-card sa-card-body mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 class="mb-0"><i class="bi bi-shield-check"></i> Cultural Verification</h3>
                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;font-size:0.875rem;">
                        <input type="hidden" name="onboarding_enabled" value="0">
                        <input type="checkbox" name="onboarding_enabled" value="1"
                               style="width:16px;height:16px;accent-color:var(--sa-red);"
                               {{ ($settings['onboarding_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                        Enabled
                    </label>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="sa-label">Questions per Session</label>
                        <input type="number" name="onboarding_questions_count" class="sa-input"
                               value="{{ $settings['onboarding_questions_count'] ?? 3 }}" min="1" max="10" required>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Random questions shown</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Passing Score</label>
                        <input type="number" name="onboarding_passing_score" class="sa-input"
                               value="{{ $settings['onboarding_passing_score'] ?? 2 }}" min="1" max="10" required>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Correct answers needed</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Max Attempts</label>
                        <input type="number" name="onboarding_max_attempts" class="sa-input"
                               value="{{ $settings['onboarding_max_attempts'] ?? 2 }}" min="1" max="5" required>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Before blocking</div>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="sa-label">Failure Message</label>
                    <textarea name="onboarding_fail_message" class="sa-input" rows="2" required>{{ $settings['onboarding_fail_message'] ?? '' }}</textarea>
                </div>
            </div>

            {{-- ── Task 3: Phone Validation ───────────────────────────────── --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-phone"></i> Phone & WhatsApp Validation</h3>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;margin-bottom:0;">
                            <input type="hidden" name="phone_required" value="0">
                            <input type="checkbox" name="phone_required" value="1"
                                   style="width:16px;height:16px;accent-color:var(--sa-red);"
                                   {{ ($settings['phone_required'] ?? '1') === '1' ? 'checked' : '' }}>
                            <span class="sa-label mb-0">Phone number required</span>
                        </label>
                    </div>
                    <div class="col-md-6">
                        <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;margin-bottom:0;">
                            <input type="hidden" name="whatsapp_required" value="0">
                            <input type="checkbox" name="whatsapp_required" value="1"
                                   style="width:16px;height:16px;accent-color:var(--sa-red);"
                                   {{ ($settings['whatsapp_required'] ?? '1') === '1' ? 'checked' : '' }}>
                            <span class="sa-label mb-0">WhatsApp number required</span>
                        </label>
                    </div>
                </div>

                <div class="mb-0">
                    <label class="sa-label">Allowed Countries</label>
                    <div class="d-flex flex-column gap-2 mt-1">
                        @foreach($countries as $code => $cfg)
                        <label style="display:flex;align-items:center;gap:0.625rem;cursor:pointer;padding:0.625rem;border:1px solid var(--sa-border-light);border-radius:var(--sa-radius-sm);">
                            <input type="checkbox" name="allowed_countries[]" value="{{ $code }}"
                                   style="width:16px;height:16px;accent-color:var(--sa-red);"
                                   {{ in_array($code, $allowedCodes) ? 'checked' : '' }}>
                            <span style="font-size:1.25rem;">{{ $cfg['flag'] }}</span>
                            <div>
                                <div style="font-weight:600;font-size:0.875rem;">{{ $cfg['name'] }}</div>
                                <div style="font-size:0.75rem;color:var(--sa-text-muted);">+{{ $cfg['dial'] }} — {{ $cfg['pattern'] }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

        <div class="col-lg-4">
            <div class="sa-card sa-card-body" style="position:sticky;top:80px;">
                <h3 class="mb-3"><i class="bi bi-info-circle"></i> How it works</h3>
                <div class="d-flex flex-column gap-3" style="font-size:0.8125rem;color:var(--sa-text-secondary);">
                    <div>
                        <strong style="color:var(--sa-text);">1. Eligibility Question</strong>
                        <p class="mb-0 mt-1">Shown at the bottom of the signup form. If user selects No, registration is blocked silently.</p>
                    </div>
                    <div>
                        <strong style="color:var(--sa-text);">2. Phone Validation</strong>
                        <p class="mb-0 mt-1">Numbers from non-allowed countries are rejected during registration without exposing the reason.</p>
                    </div>
                    <div>
                        <strong style="color:var(--sa-text);">3. Cultural Verification</strong>
                        <p class="mb-0 mt-1">After OTP login, new users answer random cultural questions before accessing the platform.</p>
                    </div>
                </div>
                <hr style="border-color:var(--sa-border-light);">
                <div class="d-grid gap-2">
                    <button type="submit" class="sa-btn sa-btn-red">
                        <i class="bi bi-check-circle"></i> Save Settings
                    </button>
                    <a href="{{ route('admin.onboarding-questions.index') }}" class="sa-btn sa-btn-outline sa-btn-sm">
                        <i class="bi bi-question-circle"></i> Manage Questions ({{ \App\Models\OnboardingQuestion::count() }})
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
