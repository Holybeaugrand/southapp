@extends('layouts.app')
@section('title', $settings['button_label'])

@push('styles')
<style>
/* =====================================================
   DONATE PAGE — Premium Redesign (scoped: .dn-*)
   ===================================================== */

/* Page wrapper */
.dn-wrap {
    width: 100%;
    padding-bottom: 2.5rem;
}

/* ── Hero ─────────────────────────────────────────── */
.dn-hero {
    position: relative;
    overflow: hidden;
    background:
        radial-gradient(ellipse at 110% 0%, rgba(166,44,44,0.13) 0%, transparent 55%),
        radial-gradient(ellipse at -10% 100%, rgba(166,44,44,0.07) 0%, transparent 50%),
        linear-gradient(160deg, #fff8f5 0%, #ffffff 60%);
    border: 1px solid rgba(166,44,44,0.11);
    border-radius: var(--sa-radius-lg);
    padding: 2rem 1.5rem 1.75rem;
    margin-bottom: 1.5rem;
}
.dn-hero::before {
    content: '';
    position: absolute;
    top: -40px;
    right: -40px;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(166,44,44,0.08) 0%, transparent 70%);
    pointer-events: none;
}
.dn-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--sa-red);
    background: var(--sa-red-light);
    border: 1px solid var(--sa-red-border);
    padding: 0.3rem 0.75rem;
    border-radius: 100px;
    margin-bottom: 1rem;
}
.dn-hero-title {
    font-size: clamp(1.625rem, 4vw, 2.25rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.15;
    color: var(--sa-text);
    margin: 0 0 0.75rem;
    max-width: 560px;
}
.dn-hero-sub {
    font-size: 0.9375rem;
    color: var(--sa-text-secondary);
    line-height: 1.65;
    max-width: 540px;
    margin: 0 0 1.25rem;
}
.dn-hero-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
}
.dn-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.8rem;
    font-weight: 500;
    color: var(--sa-text-secondary);
    background: rgba(255,255,255,0.85);
    border: 1px solid var(--sa-border-light);
    border-radius: 100px;
    padding: 0.35rem 0.75rem;
    backdrop-filter: blur(4px);
}
.dn-pill i { color: var(--sa-red); font-size: 0.875rem; }

/* ── Steps ────────────────────────────────────────── */
.dn-steps {
    display: grid;
    grid-template-columns: 1fr;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}
.dn-step {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    background: var(--sa-card);
    border: 1px solid var(--sa-border-light);
    border-radius: var(--sa-radius);
    padding: 1rem 1.125rem;
    transition: var(--sa-transition);
}
.dn-step:hover {
    border-color: var(--sa-red-border);
    box-shadow: var(--sa-shadow-sm);
}
.dn-step-num {
    flex-shrink: 0;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: var(--sa-red);
    color: #fff;
    font-size: 0.75rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 1px;
}
.dn-step-body h3 {
    font-size: 0.9rem;
    font-weight: 700;
    margin: 0 0 0.2rem;
    color: var(--sa-text);
}
.dn-step-body p {
    font-size: 0.8125rem;
    color: var(--sa-text-secondary);
    margin: 0;
    line-height: 1.5;
}

/* ── Main layout ──────────────────────────────────── */
.dn-layout {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
    align-items: start;
}

/* ── Payment card ─────────────────────────────────── */
.dn-card {
    background: var(--sa-card);
    border: 1px solid var(--sa-border-light);
    border-radius: var(--sa-radius-lg);
    overflow: hidden;
    margin-bottom: 1rem;
}
.dn-card:last-child { margin-bottom: 0; }
.dn-card-head {
    padding: 1.125rem 1.25rem 0.875rem;
    border-bottom: 1px solid var(--sa-border-light);
}
.dn-card-head h2 {
    font-size: 1rem;
    font-weight: 700;
    margin: 0 0 0.2rem;
    letter-spacing: -0.01em;
}
.dn-card-head p {
    font-size: 0.75rem;
    color: var(--sa-text-muted);
    margin: 0;
}
.dn-card-body {
    padding: 1.125rem 1.25rem;
}

/* Phone number — hero detail */
.dn-phone-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    background: var(--sa-bg);
    border: 1.5px solid var(--sa-border);
    border-radius: var(--sa-radius);
    padding: 1rem 1.125rem;
    margin-bottom: 0.75rem;
    transition: var(--sa-transition);
}
.dn-phone-row:hover {
    border-color: var(--sa-red-border);
}
.dn-phone-row.dn-phone-hero {
    border-color: rgba(166,44,44,0.2);
    background: linear-gradient(135deg, #fff9f9 0%, var(--sa-bg) 100%);
}
.dn-detail-label {
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: var(--sa-text-muted);
    margin-bottom: 0.25rem;
    display: block;
}
.dn-detail-value {
    font-size: 1.1875rem;
    font-weight: 800;
    color: var(--sa-text);
    letter-spacing: -0.01em;
    font-variant-numeric: tabular-nums;
    word-break: break-all;
    line-height: 1.2;
}
.dn-detail-value.dn-mono {
    font-family: 'SF Mono', 'Fira Code', 'Fira Mono', 'Roboto Mono', ui-monospace, monospace;
    font-size: 1.3125rem;
    letter-spacing: 0.02em;
    color: var(--sa-red);
}
.dn-detail-value.dn-regular {
    font-size: 0.9375rem;
    font-weight: 600;
    color: var(--sa-text);
}
.dn-copy-btn {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--sa-text-secondary);
    background: var(--sa-card);
    border: 1.5px solid var(--sa-border);
    border-radius: 8px;
    padding: 0.5rem 0.75rem;
    cursor: pointer;
    transition: var(--sa-transition);
    white-space: nowrap;
    line-height: 1;
}
.dn-copy-btn:hover {
    color: var(--sa-red);
    border-color: var(--sa-red-border);
    background: var(--sa-red-light);
}
.dn-copy-btn.copied {
    color: var(--sa-success);
    border-color: #C3E6D1;
    background: var(--sa-success-light);
}
.dn-dial-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--sa-success);
    background: var(--sa-success-light);
    border: 1.5px solid #C3E6D1;
    border-radius: 8px;
    padding: 0.5rem 0.875rem;
    text-decoration: none;
    transition: var(--sa-transition);
    flex-shrink: 0;
}
.dn-dial-btn:hover {
    background: #D4EEE1;
    color: var(--sa-success);
    border-color: var(--sa-success);
}

/* ── Instructions ─────────────────────────────────── */
.dn-instructions-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 0;
}
.dn-instr-item {
    display: flex;
    gap: 0.875rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--sa-border-light);
}
.dn-instr-item:last-child { border-bottom: none; padding-bottom: 0; }
.dn-instr-item:first-child { padding-top: 0; }
.dn-instr-dot {
    flex-shrink: 0;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: var(--sa-red-light);
    border: 1.5px solid var(--sa-red-border);
    color: var(--sa-red);
    font-size: 0.625rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 1px;
}
.dn-instr-text {
    font-size: 0.875rem;
    color: var(--sa-text-secondary);
    line-height: 1.6;
    margin: 0;
    flex: 1;
}

/* ── Security ─────────────────────────────────────── */
.dn-security {
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
    background: #fffaf0;
    border: 1px solid rgba(199,138,44,0.2);
    border-radius: var(--sa-radius);
    padding: 1rem 1.125rem;
}
.dn-security-icon {
    flex-shrink: 0;
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: var(--sa-warning-light);
    border: 1px solid rgba(199,138,44,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    color: var(--sa-warning);
}
.dn-security-body strong {
    font-size: 0.8125rem;
    font-weight: 700;
    color: var(--sa-text);
    display: block;
    margin-bottom: 0.25rem;
}
.dn-security-body p {
    font-size: 0.8125rem;
    color: var(--sa-text-secondary);
    margin: 0;
    line-height: 1.55;
}

/* ── Confirm card ─────────────────────────────────── */
.dn-confirm {
    position: sticky;
    top: 76px;
    background: var(--sa-card);
    border: 1px solid var(--sa-border-light);
    border-radius: var(--sa-radius-lg);
    overflow: hidden;
    box-shadow: var(--sa-shadow-sm);
}
.dn-confirm-accent {
    height: 4px;
    background: linear-gradient(90deg, var(--sa-red) 0%, #c0392b 100%);
}
.dn-confirm-body {
    padding: 1.5rem 1.375rem;
}
.dn-confirm-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: var(--sa-red-light);
    border: 1px solid var(--sa-red-border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.375rem;
    color: var(--sa-red);
    margin-bottom: 1rem;
}
.dn-confirm-body h2 {
    font-size: 1.0625rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin: 0 0 0.5rem;
}
.dn-confirm-body > p {
    font-size: 0.875rem;
    color: var(--sa-text-secondary);
    margin: 0 0 1.25rem;
    line-height: 1.6;
}
.dn-confirm-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
    font-size: 0.9375rem;
    font-weight: 700;
    color: #fff;
    background: var(--sa-red);
    border: none;
    border-radius: var(--sa-radius-sm);
    padding: 0.875rem 1.5rem;
    min-height: 52px;
    cursor: pointer;
    transition: var(--sa-transition);
    letter-spacing: -0.01em;
}
.dn-confirm-btn:hover {
    background: var(--sa-red-hover);
    transform: translateY(-1px);
    box-shadow: 0 4px 16px rgba(166,44,44,0.25);
}
.dn-confirm-btn:active {
    transform: translateY(0);
    box-shadow: none;
}
.dn-confirm-footer {
    padding: 1rem 1.375rem;
    border-top: 1px solid var(--sa-border-light);
    background: var(--sa-bg);
}
.dn-confirm-footer p {
    font-size: 0.8125rem;
    color: var(--sa-text-muted);
    margin: 0;
    text-align: center;
}
.dn-confirm-footer a {
    color: var(--sa-red);
    font-weight: 500;
}

/* ── Responsive breakpoints ───────────────────────── */
@media (min-width: 640px) {
    .dn-steps {
        grid-template-columns: repeat(3, 1fr);
    }
    .dn-step {
        flex-direction: column;
        gap: 0.75rem;
        padding: 1.25rem;
    }
}
@media (min-width: 960px) {
    .dn-layout {
        grid-template-columns: 1fr 380px;
        gap: 1.25rem;
    }
    .dn-hero {
        padding: 2.5rem 2rem 2.25rem;
    }
    .dn-hero-title {
        font-size: 2.25rem;
    }
}

/* ── Fade-in animation on load ────────────────────── */
@keyframes dn-fadein {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}
.dn-anim { animation: dn-fadein 0.4s ease both; }
.dn-anim-2 { animation: dn-fadein 0.4s 0.07s ease both; }
.dn-anim-3 { animation: dn-fadein 0.4s 0.14s ease both; }
.dn-anim-4 { animation: dn-fadein 0.4s 0.21s ease both; }

@media (prefers-reduced-motion: reduce) {
    .dn-anim, .dn-anim-2, .dn-anim-3, .dn-anim-4 { animation: none; }
}
</style>
@endpush

@section('content')
<div class="sa-page py-3 dn-wrap">

    {{-- Flash --}}
    @if(session('success'))
        <div class="sa-alert sa-alert-success mb-3 dn-anim" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif

    {{-- ── Hero ───────────────────────────────────── --}}
    <div class="dn-hero dn-anim">
        <div class="dn-hero-eyebrow">
            <i class="bi bi-heart-fill"></i> Support SouthApp
        </div>
        <h1 class="dn-hero-title">{{ $settings['headline'] }}</h1>
        <p class="dn-hero-sub">{{ $settings['intro_text'] }}</p>
        <div class="dn-hero-pills">
            <span class="dn-pill"><i class="bi bi-wallet2"></i> {{ $settings['provider_name'] }}</span>
            @if(! empty($settings['reference']))
                <span class="dn-pill"><i class="bi bi-hash"></i> Ref: {{ $settings['reference'] }}</span>
            @endif
            <span class="dn-pill"><i class="bi bi-shield-check"></i> Secure &amp; Private</span>
        </div>
    </div>

    {{-- ── How it works ────────────────────────────── --}}
    <div class="dn-steps dn-anim-2">
        <div class="dn-step">
            <div class="dn-step-num">1</div>
            <div class="dn-step-body">
                <h3>Open your e-wallet</h3>
                <p>Launch your preferred mobile wallet or payment app.</p>
            </div>
        </div>
        <div class="dn-step">
            <div class="dn-step-num">2</div>
            <div class="dn-step-body">
                <h3>Send to the details below</h3>
                <p>Use the phone number and include the reference if asked.</p>
            </div>
        </div>
        <div class="dn-step">
            <div class="dn-step-num">3</div>
            <div class="dn-step-body">
                <h3>Tap confirm below</h3>
                <p>After sending, tap the confirmation button so we can thank you.</p>
            </div>
        </div>
    </div>

    {{-- ── Two-column layout ───────────────────────── --}}
    <div class="dn-layout">

        {{-- Left column --}}
        <div class="dn-anim-3">

            {{-- Payment Details --}}
            <div class="dn-card">
                <div class="dn-card-head">
                    <h2>Payment Details</h2>
                    <p>No card or wallet credentials needed. Only the details below.</p>
                </div>
                <div class="dn-card-body">

                    {{-- Phone number — most prominent --}}
                    <div class="dn-phone-row dn-phone-hero">
                        <div style="min-width:0;flex:1;">
                            <span class="dn-detail-label">Phone Number</span>
                            <div class="dn-detail-value dn-mono">{{ $settings['phone_number'] }}</div>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:0.375rem;align-items:flex-end;flex-shrink:0;">
                            <button type="button" class="dn-copy-btn" data-copy-value="{{ $settings['phone_number'] }}" data-copy-label="Phone number">
                                <i class="bi bi-copy"></i> Copy
                            </button>
                            @if(! empty($settings['phone_href']))
                                <a href="{{ $settings['phone_href'] }}" class="dn-dial-btn">
                                    <i class="bi bi-telephone-fill"></i> Dial
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Provider --}}
                    <div class="dn-phone-row">
                        <div style="min-width:0;flex:1;">
                            <span class="dn-detail-label">Provider</span>
                            <div class="dn-detail-value dn-regular">{{ $settings['provider_name'] }}</div>
                        </div>
                        <button type="button" class="dn-copy-btn" data-copy-value="{{ $settings['provider_name'] }}" data-copy-label="Provider">
                            <i class="bi bi-copy"></i> Copy
                        </button>
                    </div>

                    {{-- Reference (optional) --}}
                    @if(! empty($settings['reference']))
                        <div class="dn-phone-row" style="margin-bottom:0;">
                            <div style="min-width:0;flex:1;">
                                <span class="dn-detail-label">Reference</span>
                                <div class="dn-detail-value dn-regular">{{ $settings['reference'] }}</div>
                            </div>
                            <button type="button" class="dn-copy-btn" data-copy-value="{{ $settings['reference'] }}" data-copy-label="Reference">
                                <i class="bi bi-copy"></i> Copy
                            </button>
                        </div>
                    @endif

                </div>
            </div>

            {{-- Instructions --}}
            <div class="dn-card">
                <div class="dn-card-head">
                    <h2>How to Send</h2>
                    <p>Follow these steps in your payment app.</p>
                </div>
                <div class="dn-card-body">
                    @php
                        $lines = array_values(array_filter(
                            explode("\n", $settings['instructions']),
                            fn($l) => trim($l) !== ''
                        ));
                    @endphp
                    <ol class="dn-instructions-list">
                        @foreach($lines as $i => $line)
                            <li class="dn-instr-item">
                                <span class="dn-instr-dot">{{ $i + 1 }}</span>
                                <p class="dn-instr-text">{{ trim($line) }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            {{-- Security notice --}}
            <div class="dn-security">
                <div class="dn-security-icon">
                    <i class="bi bi-shield-fill-check"></i>
                </div>
                <div class="dn-security-body">
                    <strong>Privacy &amp; Security</strong>
                    <p>{{ $settings['privacy_note'] }}</p>
                </div>
            </div>

        </div>

        {{-- Right column — confirmation --}}
        <div class="dn-anim-4">
            <div class="dn-confirm">
                <div class="dn-confirm-accent"></div>
                <div class="dn-confirm-body">
                    <div class="dn-confirm-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <h2>{{ $settings['thank_you_title'] }}</h2>
                    <p>{{ $settings['thank_you_message'] }}</p>
                    <form action="{{ route('donations.confirm') }}" method="POST">
                        @csrf
                        <button type="submit" class="dn-confirm-btn">
                            <i class="bi bi-check2-circle"></i>
                            I've sent my support
                        </button>
                    </form>
                </div>
                <div class="dn-confirm-footer">
                    <p>Questions? <a href="{{ route('contact') }}">Contact us</a> before donating.</p>
                </div>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
document.querySelectorAll('.dn-copy-btn[data-copy-value]').forEach(function (btn) {
    btn.addEventListener('click', async function () {
        var value = this.getAttribute('data-copy-value') || '';
        var label = this.getAttribute('data-copy-label') || 'Value';
        var original = this.innerHTML;

        try {
            await navigator.clipboard.writeText(value);
            this.classList.add('copied');
            this.innerHTML = '<i class="bi bi-check2"></i> Copied';
            var self = this;
            window.setTimeout(function () {
                self.classList.remove('copied');
                self.innerHTML = original;
            }, 1800);
        } catch (e) {
            alert(label + ': ' + value);
        }
    });
});
</script>
@endpush
@endsection
