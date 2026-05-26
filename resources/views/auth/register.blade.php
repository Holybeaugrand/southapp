@extends('layouts.app')
@section('body-class', 'no-bottom-pad')
@section('title', 'Sign Up')

@section('custom-header')
@endsection

@section('content')
<div class="sa-auth-page">
    <div class="sa-auth-header">
        <a href="{{ route('home') }}" class="sa-logo" style="font-size:1.75rem;">South<span>App</span></a>
        <h1 class="mt-3">Create Account</h1>
        <p>Join the community marketplace. We'll verify your account with a secure code.</p>
    </div>

    @php
        // allowed_countries is already keyed by ISO code (CG, ZA …) and ZA-first sorted
        $countries = $signupConfig['allowed_countries'] ?? [];
        $firstDial = collect($countries)->first()['dial'] ?? '27';
    @endphp

    <form method="POST" action="{{ route('register') }}" id="registerForm" novalidate>
        @csrf

        {{-- Name --}}
        <div class="sa-form-group">
            <label class="sa-label">Full Name</label>
            <input type="text" name="name" class="sa-input @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" placeholder="Your full name" required autofocus>
            @error('name')<div class="sa-error">{{ $message }}</div>@enderror
        </div>

        {{-- Email --}}
        <div class="sa-form-group">
            <label class="sa-label">Email</label>
            <input type="email" name="email" class="sa-input @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="your@email.com" required>
            @error('email')<div class="sa-error">{{ $message }}</div>@enderror
        </div>

        {{-- Phone --}}
        <div class="sa-form-group">
            <label class="sa-label">
                Phone Number
                @if($signupConfig['phone_required'] ?? false)
                    <span class="text-danger">*</span>
                @else
                    <span style="font-size:0.75rem;color:var(--sa-text-muted);font-weight:400;">(optional)</span>
                @endif
            </label>
            <div class="sa-phone-input-wrap">
                <select class="sa-phone-country" id="phoneCountry" onchange="updateDial('phone','phoneCountry','phoneLocal')">
                    @foreach($countries as $code => $cfg)
                    <option value="{{ $cfg['dial'] }}"
                            data-flag="{{ $cfg['flag'] }}"
                            data-placeholder="{{ $code === 'ZA' ? '082 123 4567' : '06 123 4567' }}">
                        {{ $cfg['flag'] }} +{{ $cfg['dial'] }}
                    </option>
                    @endforeach
                </select>
                <input type="tel" id="phoneLocal" class="sa-input @error('phone') is-invalid @enderror"
                       placeholder="{{ collect($countries)->first()['dial'] === '27' ? '082 123 4567' : '06 123 4567' }}"
                       oninput="syncPhone('phone','phoneLocal','phoneCountry')">
                <input type="hidden" name="phone" id="phone" value="{{ old('phone') }}">
            </div>
            @error('phone')<div class="sa-error">{{ $message }}</div>@enderror
        </div>

        {{-- WhatsApp --}}
        <div class="sa-form-group">
            <label class="sa-label">
                WhatsApp Number
                @if($signupConfig['whatsapp_required'] ?? false)
                    <span class="text-danger">*</span>
                @else
                    <span style="font-size:0.75rem;color:var(--sa-text-muted);font-weight:400;">(optional)</span>
                @endif
            </label>
            <div class="sa-phone-input-wrap">
                <select class="sa-phone-country" id="waCountry" onchange="updateDial('whatsapp_number','waCountry','waLocal')">
                    @foreach($countries as $code => $cfg)
                    <option value="{{ $cfg['dial'] }}"
                            data-flag="{{ $cfg['flag'] }}"
                            data-placeholder="{{ $code === 'ZA' ? '082 123 4567' : '06 123 4567' }}">
                        {{ $cfg['flag'] }} +{{ $cfg['dial'] }}
                    </option>
                    @endforeach
                </select>
                <input type="tel" id="waLocal" class="sa-input @error('whatsapp_number') is-invalid @enderror"
                       placeholder="{{ collect($countries)->first()['dial'] === '27' ? '082 123 4567' : '06 123 4567' }}"
                       oninput="syncPhone('whatsapp_number','waLocal','waCountry')">
                <input type="hidden" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number') }}">
            </div>
            <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;display:flex;align-items:center;gap:0.3rem;">
                <i class="bi bi-whatsapp" style="color:#25D366;"></i>
                Both numbers may be the same
            </div>
            @error('whatsapp_number')<div class="sa-error">{{ $message }}</div>@enderror
        </div>

        {{-- Password --}}
        <div class="sa-form-group">
            <label class="sa-label">Password</label>
            <input type="password" name="password" class="sa-input @error('password') is-invalid @enderror"
                   placeholder="Minimum 8 characters" required>
            @error('password')<div class="sa-error">{{ $message }}</div>@enderror
        </div>
        <div class="sa-form-group">
            <label class="sa-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="sa-input" placeholder="Repeat password" required>
        </div>

        {{-- ── Nationality eligibility question ───────────────────────────── --}}
        @if($signupConfig['eligibility_enabled'] ?? false)
        <div class="sa-eligibility-block" id="eligibilityBlock">
            <div class="sa-eligibility-question">
                {{ $signupConfig['eligibility_question'] }}
            </div>
            <div class="sa-eligibility-options" role="radiogroup">
                <label class="sa-eligibility-option" id="elOpt_yes">
                    <input type="radio" name="eligibility" value="yes"
                           class="sa-eligibility-radio"
                           onchange="handleEligibility('yes')"
                           {{ old('eligibility') === 'yes' ? 'checked' : '' }}>
                    <span class="sa-eligibility-label">
                        <span class="sa-eligibility-indicator"></span>
                        {{ $signupConfig['eligibility_yes'] }}
                    </span>
                </label>
                <label class="sa-eligibility-option" id="elOpt_no">
                    <input type="radio" name="eligibility" value="no"
                           class="sa-eligibility-radio"
                           onchange="handleEligibility('no')"
                           {{ old('eligibility') === 'no' ? 'checked' : '' }}>
                    <span class="sa-eligibility-label">
                        <span class="sa-eligibility-indicator"></span>
                        {{ $signupConfig['eligibility_no'] }}
                    </span>
                </label>
            </div>
            @error('eligibility')
            <div class="sa-eligibility-reject" id="eligibilityReject">
                <i class="bi bi-info-circle"></i> {{ $message }}
            </div>
            @enderror
            <div class="sa-eligibility-reject" id="eligibilityRejectMsg" style="display:none;">
                <i class="bi bi-info-circle"></i>
                {{ $signupConfig['eligibility_no'] === old('eligibility') ? '' : '' }}
            </div>
        </div>
        @endif

        <button type="submit" class="sa-btn sa-btn-primary sa-btn-lg sa-btn-block" id="registerBtn">
            Create Account
        </button>
    </form>

    <div class="sa-auth-footer">
        Already have an account? <a href="{{ route('login') }}">Log In</a>
    </div>
</div>

@push('scripts')
<script>
// ── Phone input helpers ──────────────────────────────────────────────────────

/**
 * Strip the national trunk prefix (leading 0) for countries that use one.
 * South Africa: 0821234567 → 821234567 (trunk 0 is not part of subscriber number)
 * Congo:        local numbers may also begin with 0 — same rule applies.
 */
function stripTrunkPrefix(digits, dial) {
    // Only strip a single leading 0 when the digits don't already start with the dial code
    if (digits.startsWith('0') && !digits.startsWith(dial)) {
        return digits.slice(1);
    }
    return digits;
}

// Build the E.164-style hidden value whenever the local input or country changes
function syncPhone(hiddenId, localId, countryId) {
    const dialEl = document.getElementById(countryId);
    const dial   = dialEl ? dialEl.value : '';
    let   raw    = (document.getElementById(localId)?.value || '').replace(/\D/g, '');

    // Strip trunk prefix (e.g. the leading 0 in SA local numbers)
    raw = stripTrunkPrefix(raw, dial);

    document.getElementById(hiddenId).value = raw ? '+' + dial + raw : '';
}

// Called when the country dropdown changes — update placeholder then re-sync
function updateDial(hiddenId, countryId, localId) {
    const sel = document.getElementById(countryId);
    if (sel) {
        const opt = sel.options[sel.selectedIndex];
        const ph  = opt?.dataset?.placeholder || '';
        const inp = document.getElementById(localId);
        if (inp && ph) inp.placeholder = ph;
    }
    syncPhone(hiddenId, localId, countryId);
}

// Live validation hint shown below the field
function showPhoneHint(localId, dial, valid) {
    const inp  = document.getElementById(localId);
    if (!inp) return;
    inp.style.borderColor = (valid === null) ? '' : (valid ? '' : 'var(--sa-danger)');
}

// Attach real-time format feedback to a phone input pair
function attachPhoneValidation(localId, countryId, hiddenId) {
    const localEl   = document.getElementById(localId);
    const countryEl = document.getElementById(countryId);
    if (!localEl) return;

    localEl.addEventListener('input', function () {
        syncPhone(hiddenId, localId, countryId);
    });
}

attachPhoneValidation('phoneLocal', 'phoneCountry', 'phone');
attachPhoneValidation('waLocal',    'waCountry',    'whatsapp_number');

// Restore local display values after a failed validation round-trip
(function () {
    var pairs = [
        { hidden: 'phone',           local: 'phoneLocal', country: 'phoneCountry' },
        { hidden: 'whatsapp_number', local: 'waLocal',    country: 'waCountry'    },
    ];
    pairs.forEach(function (p) {
        var hiddenEl  = document.getElementById(p.hidden);
        var localEl   = document.getElementById(p.local);
        var countryEl = document.getElementById(p.country);
        if (!hiddenEl || !hiddenEl.value || !localEl) return;

        // Strip everything except digits, then remove the dial prefix
        var raw  = hiddenEl.value.replace(/\D/g, '');
        var dial = countryEl ? countryEl.value : '';
        var localDigits = raw.startsWith(dial) ? raw.slice(dial.length) : raw;
        localEl.value = localDigits;

        // Select the matching country option and update placeholder
        if (countryEl) {
            for (var i = 0; i < countryEl.options.length; i++) {
                if (countryEl.options[i].value === dial) {
                    countryEl.selectedIndex = i;
                    var ph = countryEl.options[i].dataset.placeholder;
                    if (ph) localEl.placeholder = ph;
                    break;
                }
            }
        }
    });
})();

// ── Eligibility logic ─────────────────────────────────────────────────────────
const REJECT_MSG = @json(\App\Models\SignupSetting::eligibilityRejectMessage());

function handleEligibility(choice) {
    const btn     = document.getElementById('registerBtn');
    const reject  = document.getElementById('eligibilityRejectMsg');
    const optYes  = document.getElementById('elOpt_yes');
    const optNo   = document.getElementById('elOpt_no');

    if (choice === 'yes') {
        if (btn) btn.disabled = false;
        if (reject) reject.style.display = 'none';
        if (optYes) optYes.classList.add('selected');
        if (optNo)  optNo.classList.remove('selected');
    } else {
        if (btn) btn.disabled = true;
        if (reject) { reject.style.display = ''; reject.textContent = REJECT_MSG; }
        if (optNo)  optNo.classList.add('selected');
        if (optYes) optYes.classList.remove('selected');
    }
}

// Apply on page load if old value exists
(function () {
    const checked = document.querySelector('[name="eligibility"]:checked');
    if (checked) handleEligibility(checked.value);

    // Style selected option
    document.querySelectorAll('.sa-eligibility-option').forEach(function(label) {
        label.addEventListener('click', function() {
            document.querySelectorAll('.sa-eligibility-option').forEach(l => l.classList.remove('selected'));
            this.classList.add('selected');
        });
    });
})();
</script>
@endpush
@endsection
