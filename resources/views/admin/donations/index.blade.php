@extends('layouts.admin')
@section('title', 'Donations')

@section('content')
<h1 class="mb-1">Donations</h1>
<p class="text-secondary mb-4" style="font-size:0.875rem;">Manage the public Donate experience, e-wallet details, and the message users see when they support SouthApp.</p>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="sa-card p-3 h-100">
            <div class="text-secondary" style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.04em;">Feature Status</div>
            <div class="d-flex align-items-center justify-content-between mt-2">
                <strong style="font-size:1rem;">{{ $summary['status'] }}</strong>
                <span class="sa-badge {{ $summary['status_class'] }}">{{ $summary['status'] }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="sa-card p-3 h-100">
            <div class="text-secondary" style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.04em;">Provider</div>
            <div class="mt-2">
                <strong style="font-size:0.9375rem;">{{ $settings['provider_name'] }}</strong>
                <div class="text-secondary" style="font-size:0.8125rem;">{{ $settings['phone_number'] ?: 'No phone number saved yet' }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="sa-card p-3 h-100">
            <div class="text-secondary" style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.04em;">Reference</div>
            <div class="mt-2">
                <strong style="font-size:0.9375rem;">{{ $summary['reference'] }}</strong>
                <div class="text-secondary" style="font-size:0.8125rem;">Button label: {{ $settings['button_label'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-7">
        <div class="sa-card sa-card-body mb-3">
            <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                <div>
                    <h3 class="mb-1">Donate Configuration</h3>
                    <p class="text-secondary mb-0" style="font-size:0.8125rem;">The feature only appears in the app header and settings page when it is enabled and a phone number is provided.</p>
                </div>
                <form action="{{ route('admin.donations.reset') }}" method="POST" onsubmit="return confirm('Reset donation settings to defaults?');">
                    @csrf
                    <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Defaults
                    </button>
                </form>
            </div>

            <form action="{{ route('admin.donations.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="sa-label">Feature Status</label>
                        <select name="enabled" class="sa-input">
                            <option value="1" {{ old('enabled', $settings['enabled']) === '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ old('enabled', $settings['enabled']) === '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                        <div class="sa-error">@error('enabled'){{ $message }}@enderror</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Button Label</label>
                        <input type="text" name="button_label" class="sa-input" value="{{ old('button_label', $settings['button_label']) }}" maxlength="24">
                        <div class="sa-error">@error('button_label'){{ $message }}@enderror</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Provider Name</label>
                        <input type="text" name="provider_name" class="sa-input" value="{{ old('provider_name', $settings['provider_name']) }}" placeholder="M-Pesa, Airtel Money, E-wallet">
                        <div class="sa-error">@error('provider_name'){{ $message }}@enderror</div>
                    </div>

                    <div class="col-md-8">
                        <label class="sa-label">Phone Number</label>
                        <input type="text" name="phone_number" class="sa-input" value="{{ old('phone_number', $settings['phone_number']) }}" placeholder="+27 70 123 4567">
                        <div class="sa-error">@error('phone_number'){{ $message }}@enderror</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Reference</label>
                        <input type="text" name="reference" class="sa-input" value="{{ old('reference', $settings['reference']) }}" placeholder="Optional payment ref">
                        <div class="sa-error">@error('reference'){{ $message }}@enderror</div>
                    </div>

                    <div class="col-12">
                        <label class="sa-label">Headline</label>
                        <input type="text" name="headline" class="sa-input" value="{{ old('headline', $settings['headline']) }}" maxlength="80">
                        <div class="sa-error">@error('headline'){{ $message }}@enderror</div>
                    </div>
                    <div class="col-12">
                        <label class="sa-label">Intro Text</label>
                        <textarea name="intro_text" class="sa-input" rows="3" maxlength="300">{{ old('intro_text', $settings['intro_text']) }}</textarea>
                        <div class="sa-error">@error('intro_text'){{ $message }}@enderror</div>
                    </div>
                    <div class="col-12">
                        <label class="sa-label">Instructions</label>
                        <textarea name="instructions" class="sa-input" rows="5" maxlength="1000">{{ old('instructions', $settings['instructions']) }}</textarea>
                        <div class="sa-error">@error('instructions'){{ $message }}@enderror</div>
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Thank You Title</label>
                        <input type="text" name="thank_you_title" class="sa-input" value="{{ old('thank_you_title', $settings['thank_you_title']) }}" maxlength="80">
                        <div class="sa-error">@error('thank_you_title'){{ $message }}@enderror</div>
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Thank You Message</label>
                        <input type="text" name="thank_you_message" class="sa-input" value="{{ old('thank_you_message', $settings['thank_you_message']) }}" maxlength="200">
                        <div class="sa-error">@error('thank_you_message'){{ $message }}@enderror</div>
                    </div>
                    <div class="col-12">
                        <label class="sa-label">Privacy Note</label>
                        <textarea name="privacy_note" class="sa-input" rows="3" maxlength="220">{{ old('privacy_note', $settings['privacy_note']) }}</textarea>
                        <div class="sa-error">@error('privacy_note'){{ $message }}@enderror</div>
                    </div>
                </div>

                <div class="sa-alert mt-3" style="background:var(--sa-bg);border:1px solid var(--sa-border);color:var(--sa-text-secondary);font-size:0.8125rem;">
                    <i class="bi bi-shield-check"></i>
                    Only publish donation details you are comfortable showing publicly. The Donate screen should never ask users for a PIN, password, or OTP.
                </div>

                <div class="mt-3">
                    <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">
                        <i class="bi bi-save2"></i> Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="sa-card sa-card-body mb-3">
            <span class="sa-badge sa-badge-red mb-2">Live Preview</span>
            <h3 class="mb-2">{{ $settings['headline'] }}</h3>
            <p class="text-secondary mb-3" style="font-size:0.8125rem;">{{ $settings['intro_text'] }}</p>
            <a href="javascript:void(0)" class="sa-btn sa-btn-outline sa-btn-sm sa-donate-link sa-donate-preview-btn">
                <i class="bi bi-heart-fill"></i> {{ $settings['button_label'] }}
            </a>

            <div class="sa-divider my-3"></div>

            <div class="sa-donate-detail-grid">
                <div class="sa-donate-detail">
                    <span class="sa-donate-detail-label">Provider</span>
                    <div class="sa-donate-detail-value">
                        <span>{{ $settings['provider_name'] }}</span>
                    </div>
                </div>
                <div class="sa-donate-detail">
                    <span class="sa-donate-detail-label">Phone Number</span>
                    <div class="sa-donate-detail-value">
                        <span>{{ $settings['phone_number'] ?: 'Not configured' }}</span>
                    </div>
                </div>
                <div class="sa-donate-detail">
                    <span class="sa-donate-detail-label">Reference</span>
                    <div class="sa-donate-detail-value">
                        <span>{{ $summary['reference'] }}</span>
                    </div>
                </div>
                <div class="sa-donate-detail">
                    <span class="sa-donate-detail-label">Thank You</span>
                    <div class="sa-donate-detail-value">
                        <span>{{ $settings['thank_you_title'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="sa-card sa-card-body">
            <h3 class="mb-2">User Flow</h3>
            <div class="d-flex flex-column gap-3">
                <div>
                    <strong style="font-size:0.875rem;">1. Discover</strong>
                    <p class="mb-0 text-secondary" style="font-size:0.8125rem;">Users see the Donate button in the app header and from account settings.</p>
                </div>
                <div>
                    <strong style="font-size:0.875rem;">2. Review details</strong>
                    <p class="mb-0 text-secondary" style="font-size:0.8125rem;">The Donate page shows the provider, phone number, reference, and safety instructions.</p>
                </div>
                <div>
                    <strong style="font-size:0.875rem;">3. Confirm</strong>
                    <p class="mb-0 text-secondary" style="font-size:0.8125rem;">After sending support, the user receives a confirmation message without sharing sensitive wallet data.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
