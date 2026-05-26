@extends('layouts.admin')
@section('title', 'Maintenance Mode')

@section('content')

{{-- ── Header ── --}}
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h1 class="mb-1">Maintenance Mode</h1>
        <p class="text-secondary mb-0" style="font-size:0.875rem;">
            Show a branded maintenance page to visitors while you work behind the scenes. Admins always bypass.
        </p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="{{ route('admin.maintenance.preview') }}" target="_blank" class="sa-btn sa-btn-outline sa-btn-sm">
            <i class="bi bi-eye"></i> Preview Page
        </a>
        <form method="POST" action="{{ route('admin.maintenance.toggle') }}">
            @csrf
            <button type="submit"
                class="sa-btn sa-btn-sm {{ $settings->is_enabled ? 'sa-btn-red' : '' }}"
                style="{{ $settings->is_enabled ? '' : 'background:var(--sa-success);color:#fff;border-color:var(--sa-success);' }}"
                onclick="return confirm('{{ $settings->is_enabled ? 'Turn maintenance mode OFF? Site will go live.' : 'Turn maintenance mode ON? Visitors will see the maintenance page.' }}')">
                <i class="bi bi-{{ $settings->is_enabled ? 'toggle2-on' : 'toggle2-off' }}"></i>
                {{ $settings->is_enabled ? 'Mode: ON — Click to Disable' : 'Mode: OFF — Click to Enable' }}
            </button>
        </form>
    </div>
</div>

{{-- ── Status Banner ── --}}
@if($settings->is_enabled)
    <div class="sa-card sa-card-body mb-4" style="background:linear-gradient(135deg,#FBEAEA,#fff8f8);border-color:#E7BDBD;">
        <div class="d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;border-radius:14px;background:#A62C2C;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-exclamation-triangle-fill" style="color:#fff;font-size:1.25rem;"></i>
            </div>
            <div>
                <div style="font-weight:700;color:#A62C2C;font-size:0.9375rem;">Maintenance Mode is ACTIVE</div>
                <div style="font-size:0.8125rem;color:#6B6B6B;">Visitors are seeing the maintenance page. Admin users bypass automatically.</div>
            </div>
            <div class="ms-auto">
                <span style="display:inline-flex;align-items:center;gap:0.375rem;background:#A62C2C;color:#fff;border-radius:100px;padding:0.25rem 0.875rem;font-size:0.6875rem;font-weight:700;letter-spacing:0.06em;">
                    <span style="width:6px;height:6px;border-radius:50%;background:#fff;animation:pulse 1.2s ease-in-out infinite;"></span>
                    LIVE
                </span>
            </div>
        </div>
    </div>
@else
    <div class="sa-card sa-card-body mb-4" style="background:linear-gradient(135deg,var(--sa-success-light),#f0fdf4);border-color:#bbf7d0;">
        <div class="d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;border-radius:14px;background:var(--sa-success);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-check-circle-fill" style="color:#fff;font-size:1.25rem;"></i>
            </div>
            <div>
                <div style="font-weight:700;color:var(--sa-success);font-size:0.9375rem;">Site is Live</div>
                <div style="font-size:0.8125rem;color:#6B6B6B;">Maintenance mode is off. Your site is fully accessible to all visitors.</div>
            </div>
        </div>
    </div>
@endif

<form method="POST" action="{{ route('admin.maintenance.update') }}" enctype="multipart/form-data" id="maintenanceForm">
    @csrf @method('PUT')

    <div class="row g-4">

        {{-- ── Left Column ── --}}
        <div class="col-lg-7">

            {{-- Template Picker --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-1" style="font-size:0.9375rem;"><i class="bi bi-palette" style="color:var(--sa-red);"></i> Page Template</h3>
                <p class="text-secondary mb-3" style="font-size:0.8125rem;">Choose a visual style for your maintenance page.</p>

                <div class="row g-3">
                    @foreach($templates as $key => $tpl)
                    <div class="col-sm-4">
                        <label class="mt-template-card {{ $settings->template === $key ? 'selected' : '' }}" for="tpl_{{ $key }}">
                            <input type="radio" name="template" id="tpl_{{ $key }}" value="{{ $key }}"
                                {{ $settings->template === $key ? 'checked' : '' }} hidden>

                            {{-- Mini preview --}}
                            <div class="mt-tpl-preview mt-tpl-{{ $key }}">
                                <div class="mt-tpl-icon"><i class="bi {{ $tpl['icon'] }}"></i></div>
                                <div class="mt-tpl-lines">
                                    <div class="mt-tpl-line mt-tpl-line-title"></div>
                                    <div class="mt-tpl-line mt-tpl-line-sub"></div>
                                    <div class="mt-tpl-dots">
                                        <div class="mt-tpl-dot"></div>
                                        <div class="mt-tpl-dot"></div>
                                        <div class="mt-tpl-dot"></div>
                                        <div class="mt-tpl-dot"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-tpl-info">
                                <div class="mt-tpl-label">{{ $tpl['label'] }}</div>
                                <div class="mt-tpl-desc">{{ $tpl['desc'] }}</div>
                            </div>
                            <div class="mt-tpl-check"><i class="bi bi-check2"></i></div>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Content --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3" style="font-size:0.9375rem;"><i class="bi bi-pencil-square" style="color:var(--sa-red);"></i> Page Content</h3>

                <div class="mb-3">
                    <label class="sa-label">Headline *</label>
                    <input type="text" name="title" class="sa-input @error('title') is-invalid @enderror"
                           value="{{ old('title', $settings->title) }}"
                           placeholder="We'll Be Back Soon" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-0">
                    <label class="sa-label">Message</label>
                    <textarea name="message" class="sa-input @error('message') is-invalid @enderror"
                              rows="4"
                              placeholder="We're performing scheduled maintenance to improve your experience. We'll be back online shortly.">{{ old('message', $settings->message) }}</textarea>
                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Countdown & Schedule --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3" style="font-size:0.9375rem;"><i class="bi bi-clock" style="color:var(--sa-red);"></i> Countdown Timer</h3>

                <div class="d-flex align-items-center gap-3 mb-3 p-3" style="background:var(--sa-bg);border-radius:12px;">
                    <div class="flex-grow-1">
                        <div style="font-size:0.875rem;font-weight:600;">Show Countdown Timer</div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);">Display a live countdown to the expected return time</div>
                    </div>
                    <label class="mt-toggle">
                        <input type="checkbox" name="show_countdown" value="1" {{ $settings->show_countdown ? 'checked' : '' }}>
                        <span class="mt-toggle-track"></span>
                    </label>
                </div>

                <div>
                    <label class="sa-label">Expected Back At <span style="color:var(--sa-text-muted);font-weight:400;">(optional)</span></label>
                    <input type="datetime-local" name="expected_back_at" class="sa-input @error('expected_back_at') is-invalid @enderror"
                           value="{{ old('expected_back_at', $settings->expected_back_at?->format('Y-m-d\TH:i')) }}">
                    <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.35rem;">Leave blank to show a static message instead of a countdown</div>
                    @error('expected_back_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

        </div>

        {{-- ── Right Column ── --}}
        <div class="col-lg-5">

            {{-- Enable Toggle Card --}}
            <div class="sa-card sa-card-body mb-4" style="{{ $settings->is_enabled ? 'border-color:#E7BDBD;background:linear-gradient(135deg,#FBEAEA,#fff);' : '' }}">
                <h3 class="mb-3" style="font-size:0.9375rem;"><i class="bi bi-power" style="color:var(--sa-red);"></i> Enable Maintenance</h3>

                <div class="d-flex align-items-center gap-3 p-3" style="background:var(--sa-bg);border-radius:12px;">
                    <div class="flex-grow-1">
                        <div style="font-size:0.875rem;font-weight:600;">Maintenance Mode</div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);">Toggle visibility for all non-admin visitors</div>
                    </div>
                    <label class="mt-toggle">
                        <input type="checkbox" name="is_enabled" value="1" {{ $settings->is_enabled ? 'checked' : '' }}>
                        <span class="mt-toggle-track mt-toggle-track-red"></span>
                    </label>
                </div>
            </div>

            {{-- Contact --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3" style="font-size:0.9375rem;"><i class="bi bi-envelope" style="color:var(--sa-red);"></i> Contact Email</h3>
                <input type="email" name="contact_email" class="sa-input @error('contact_email') is-invalid @enderror"
                       value="{{ old('contact_email', $settings->contact_email) }}"
                       placeholder="support@yourapp.com">
                <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.35rem;">Shown as a "Need help?" link on the maintenance page</div>
                @error('contact_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- IP Whitelist --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-1" style="font-size:0.9375rem;"><i class="bi bi-shield-lock" style="color:var(--sa-red);"></i> IP Whitelist</h3>
                <p class="text-secondary mb-3" style="font-size:0.8125rem;">One IP per line. These visitors bypass the maintenance page.</p>
                <textarea name="allowed_ips" class="sa-input" rows="4"
                          style="font-family:monospace;font-size:0.8125rem;"
                          placeholder="127.0.0.1&#10;192.168.1.100">{{ old('allowed_ips', $settings->allowed_ips) }}</textarea>
                <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.35rem;">
                    Your current IP: <code style="font-size:0.75rem;background:var(--sa-bg);padding:0.1rem 0.4rem;border-radius:4px;">{{ request()->ip() }}</code>
                </div>
            </div>

            {{-- Save --}}
            <div class="sa-card sa-card-body">
                <button type="submit" class="sa-btn sa-btn-red sa-btn-block">
                    <i class="bi bi-check-circle"></i> Save Settings
                </button>
                <a href="{{ route('admin.maintenance.preview') }}" target="_blank"
                   class="sa-btn sa-btn-outline sa-btn-block mt-2">
                    <i class="bi bi-box-arrow-up-right"></i> Open Preview
                </a>
            </div>

        </div>
    </div>
</form>

@push('styles')
<style>
/* Template Cards */
.mt-template-card {
    display: block; cursor: pointer; position: relative;
    border: 2px solid var(--sa-border); border-radius: 16px;
    overflow: hidden; transition: all 0.2s ease;
    background: var(--sa-card);
}
.mt-template-card:hover { border-color: var(--sa-red); transform: translateY(-2px); box-shadow: var(--sa-shadow-md); }
.mt-template-card.selected { border-color: var(--sa-red); box-shadow: 0 0 0 3px rgba(166,44,44,0.12); }

.mt-tpl-preview {
    height: 120px; display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: 0.5rem;
    padding: 1rem; position: relative;
}
.mt-tpl-countdown { background: linear-gradient(135deg, #0A0A0F 0%, #1a0a0a 100%); }
.mt-tpl-minimal   { background: linear-gradient(135deg, #FAFAFA 0%, #F0EDEA 100%); }
.mt-tpl-branded   { background: linear-gradient(135deg, #FAF8F6 0%, #FFF0F0 100%); }

.mt-tpl-icon {
    width: 32px; height: 32px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
}
.mt-tpl-countdown .mt-tpl-icon { background: rgba(166,44,44,0.3); color: #f87171; }
.mt-tpl-minimal   .mt-tpl-icon { background: #fff; color: #A62C2C; border: 1px solid #E7BDBD; }
.mt-tpl-branded   .mt-tpl-icon { background: #A62C2C; color: #fff; }

.mt-tpl-lines { display: flex; flex-direction: column; align-items: center; gap: 5px; width: 100%; }
.mt-tpl-line { height: 5px; border-radius: 3px; }
.mt-tpl-line-title { width: 70%; }
.mt-tpl-line-sub   { width: 50%; opacity: 0.6; }
.mt-tpl-countdown .mt-tpl-line { background: rgba(255,255,255,0.2); }
.mt-tpl-minimal   .mt-tpl-line { background: #1a1a1a; }
.mt-tpl-branded   .mt-tpl-line { background: #1F1F1F; }

.mt-tpl-dots { display: flex; gap: 5px; margin-top: 4px; }
.mt-tpl-dot  { height: 16px; width: 22px; border-radius: 6px; }
.mt-tpl-countdown .mt-tpl-dot { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); }
.mt-tpl-minimal   .mt-tpl-dot { background: #fff; border: 1px solid #e0dbd7; }
.mt-tpl-branded   .mt-tpl-dot { background: #FBEAEA; border: 1px solid #E7BDBD; }

.mt-tpl-info { padding: 0.75rem 1rem 0.5rem; }
.mt-tpl-label { font-size: 0.8125rem; font-weight: 700; }
.mt-tpl-desc  { font-size: 0.6875rem; color: var(--sa-text-muted); margin-top: 0.15rem; }

.mt-tpl-check {
    position: absolute; top: 0.5rem; right: 0.5rem;
    width: 22px; height: 22px; border-radius: 50%;
    background: var(--sa-red); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.75rem; opacity: 0; transition: opacity 0.2s;
}
.mt-template-card.selected .mt-tpl-check { opacity: 1; }

/* Toggle */
.mt-toggle { display: inline-flex; cursor: pointer; flex-shrink: 0; }
.mt-toggle input { display: none; }
.mt-toggle-track {
    width: 44px; height: 26px; border-radius: 100px;
    background: #d0cbc7; position: relative;
    transition: background 0.2s ease;
}
.mt-toggle-track::after {
    content: ''; position: absolute;
    top: 3px; left: 3px;
    width: 20px; height: 20px; border-radius: 50%;
    background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,0.2);
    transition: transform 0.2s ease;
}
.mt-toggle input:checked + .mt-toggle-track { background: var(--sa-success); }
.mt-toggle input:checked + .mt-toggle-track-red { background: var(--sa-red); }
.mt-toggle input:checked + .mt-toggle-track::after { transform: translateX(18px); }

/* Pulse animation for live badge */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.4; }
}
</style>
@endpush

@push('scripts')
<script>
// Template card selection
document.querySelectorAll('.mt-template-card').forEach(function (card) {
    card.addEventListener('click', function () {
        document.querySelectorAll('.mt-template-card').forEach(function (c) { c.classList.remove('selected'); });
        card.classList.add('selected');
        card.querySelector('input[type=radio]').checked = true;
    });
});
</script>
@endpush
@endsection
