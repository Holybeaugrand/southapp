@extends('layouts.app')
@section('title', 'App Security')

@section('content')
<div class="sa-page py-3">
    @php
        $user        = auth()->user();
        $userPin     = $user->pin;
        $hasPinOn    = $userPin && $userPin->is_enabled;
        $credentials = $user->webAuthnCredentials()->active()->get();
        $hasWebAuthn = $credentials->isNotEmpty();
        $pinLength   = $userPin?->pin_length ?? 6;
    @endphp

    {{-- Header --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('account.settings') }}" class="sa-btn sa-btn-ghost sa-btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1 class="mb-0" style="font-size:1.375rem;">App Security</h1>
            <p class="text-secondary mb-0" style="font-size:0.8125rem;">Protect your account with PIN and biometric authentication</p>
        </div>
    </div>

    {{-- ── PIN Section ───────────────────────────────────────────────────── --}}
    <div class="sa-card sa-card-body mb-3">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div style="width:44px;height:44px;border-radius:12px;background:var(--sa-red-light);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-grid-3x3" style="color:var(--sa-red);font-size:1.1rem;"></i>
            </div>
            <div>
                <h3 class="mb-0" style="font-size:1rem;">PIN Authentication</h3>
                <p class="text-secondary mb-0" style="font-size:0.8125rem;">Lock the app with a {{ $hasPinOn ? $pinLength : '4 or 6' }}-digit PIN</p>
            </div>
            @if($hasPinOn)
            <span class="sa-badge sa-badge-success ms-auto">Enabled</span>
            @endif
        </div>

        @if(!$hasPinOn)
        {{-- Set up PIN --}}
        <form method="POST" action="{{ route('account.pin.setup') }}" id="pinSetupForm">
            @csrf
            <div class="mb-3">
                <label class="sa-label">Choose PIN Length</label>
                <div class="d-flex gap-2">
                    <label class="sa-pin-length-option">
                        <input type="radio" name="pin_length_choice" value="4" class="sa-pin-len-radio" onchange="setPinLength(4)">
                        <span class="sa-pin-length-label">4 digits</span>
                    </label>
                    <label class="sa-pin-length-option">
                        <input type="radio" name="pin_length_choice" value="6" checked class="sa-pin-len-radio" onchange="setPinLength(6)">
                        <span class="sa-pin-length-label">6 digits <span class="sa-badge sa-badge-muted" style="font-size:0.6rem;">Recommended</span></span>
                    </label>
                </div>
            </div>

            <div class="mb-3">
                <label class="sa-label">Create PIN</label>
                <div class="sa-pin-entry-wrap">
                    <div class="sa-pin-setup-dots" id="setupDots"></div>
                </div>
                <input type="hidden" name="pin" id="pinInput">
                @error('pin')<div class="sa-error">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="confirmSection" style="display:none;">
                <label class="sa-label">Confirm PIN</label>
                <div class="sa-pin-entry-wrap">
                    <div class="sa-pin-setup-dots" id="confirmDots"></div>
                </div>
                <input type="hidden" name="pin_confirmation" id="pinConfirmInput">
                <div class="sa-error" id="pinMismatch" style="display:none;">PINs do not match. Start over.</div>
            </div>

            {{-- Mini numpad --}}
            <div class="sa-pin-numpad-mini" id="setupNumpad">
                @foreach([['1','2','3'],['4','5','6'],['7','8','9'],['','0','del']] as $row)
                <div class="sa-pin-numpad-row">
                    @foreach($row as $k)
                    @if($k === 'del')
                        <button type="button" class="sa-pin-key-mini sa-pin-key-mini--del" onclick="setupPin('del')">
                            <i class="bi bi-backspace"></i>
                        </button>
                    @elseif($k === '')
                        <span class="sa-pin-key-mini sa-pin-key-mini--empty"></span>
                    @else
                        <button type="button" class="sa-pin-key-mini" onclick="setupPin('{{ $k }}')">{{ $k }}</button>
                    @endif
                    @endforeach
                </div>
                @endforeach
            </div>
        </form>

        @else
        {{-- Manage existing PIN --}}
        <div class="d-flex flex-column gap-2 mt-2">
            <button class="sa-btn sa-btn-outline sa-btn-sm" onclick="document.getElementById('changePinSection').style.display='block';document.getElementById('changePinBtn').style.display='none';" id="changePinBtn">
                <i class="bi bi-pencil"></i> Change PIN
            </button>

            <div id="changePinSection" style="display:none;">
                <form method="POST" action="{{ route('account.pin.setup') }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-12">
                            <input type="password" name="pin" class="sa-input" placeholder="New PIN (4 or 6 digits)" inputmode="numeric" pattern="[0-9]*" maxlength="6" required>
                        </div>
                        <div class="col-12">
                            <input type="password" name="pin_confirmation" class="sa-input" placeholder="Confirm new PIN" inputmode="numeric" pattern="[0-9]*" maxlength="6" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="sa-btn sa-btn-red sa-btn-sm">Update PIN</button>
                            <button type="button" onclick="document.getElementById('changePinSection').style.display='none';document.getElementById('changePinBtn').style.display='';" class="sa-btn sa-btn-muted sa-btn-sm">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>

            <form method="POST" action="{{ route('account.pin.disable') }}" onsubmit="return confirm('Disable PIN authentication?')">
                @csrf
                <div class="d-flex gap-2 align-items-center">
                    <input type="password" name="pin" class="sa-input" placeholder="Enter current PIN to disable" inputmode="numeric" pattern="[0-9]*" maxlength="6" required style="flex:1;">
                    <button type="submit" class="sa-btn sa-btn-sm" style="border:1px solid var(--sa-danger);color:var(--sa-danger);background:transparent;white-space:nowrap;">
                        Disable
                    </button>
                </div>
                @error('pin')<div class="sa-error mt-1">{{ $message }}</div>@enderror
            </form>
        </div>
        @endif
    </div>

    {{-- ── Biometric Section ─────────────────────────────────────────────── --}}
    <div class="sa-card sa-card-body mb-3" id="biometricCard">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div style="width:44px;height:44px;border-radius:12px;background:var(--sa-bg);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-fingerprint" style="color:var(--sa-text-muted);font-size:1.3rem;"></i>
            </div>
            <div>
                <h3 class="mb-0" style="font-size:1rem;">Biometric Authentication</h3>
                <p class="text-secondary mb-0" style="font-size:0.8125rem;">
                    Use fingerprint or Face ID to unlock the app
                </p>
            </div>
            @if($hasWebAuthn)
            <span class="sa-badge sa-badge-success ms-auto">{{ $credentials->count() }} device{{ $credentials->count() > 1 ? 's' : '' }}</span>
            @endif
        </div>

        <div id="biometricNotSupported" style="display:none;">
            <p style="font-size:0.8125rem;color:var(--sa-text-muted);">Your device or browser does not support biometric authentication.</p>
        </div>

        <div id="biometricSupported">
            @if(!$hasWebAuthn)
            <p style="font-size:0.8125rem;color:var(--sa-text-secondary);margin-bottom:1rem;">
                Register your fingerprint or Face ID to unlock the app without a PIN.
            </p>
            <button class="sa-btn sa-btn-outline sa-btn-sm" id="enrollBioBtn" onclick="enrollBiometric()">
                <i class="bi bi-fingerprint"></i> Register Biometric
            </button>
            @else
            <div class="d-flex flex-column gap-2">
                @foreach($credentials as $cred)
                <div style="display:flex;align-items:center;gap:0.625rem;padding:0.625rem;background:var(--sa-bg);border-radius:var(--sa-radius-sm);">
                    <i class="bi bi-phone" style="color:var(--sa-text-muted);flex-shrink:0;"></i>
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:600;font-size:0.8125rem;">{{ $cred->device_name ?? 'Device' }}</div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);">Last used: {{ $cred->last_used_at?->diffForHumans() ?? 'Never' }}</div>
                    </div>
                    <form method="POST" action="{{ route('webauthn.remove', $cred) }}" onsubmit="return confirm('Remove this device?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="border:none;background:none;color:var(--sa-danger);font-size:0.8125rem;cursor:pointer;">Remove</button>
                    </form>
                </div>
                @endforeach
                <button class="sa-btn sa-btn-outline sa-btn-sm" onclick="enrollBiometric()">
                    <i class="bi bi-plus-circle"></i> Add Another Device
                </button>
            </div>
            @endif
        </div>
    </div>

    {{-- Security info --}}
    <div style="padding:1rem;background:var(--sa-bg);border-radius:var(--sa-radius);font-size:0.8125rem;color:var(--sa-text-secondary);">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-info-circle" style="color:var(--sa-text-muted);margin-top:1px;flex-shrink:0;"></i>
            <div>
                PIN and biometric authentication lock the app on your device. Your account password remains separate and is not affected.
                After <strong>5 minutes</strong> of inactivity, you'll need to re-authenticate.
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// ── PIN setup flow ────────────────────────────────────────────────────────
var PIN_LEN  = 6;
var pinEntered = '';
var confirming = false;
var confirmEntered = '';

function setPinLength(len) {
    PIN_LEN = len;
    pinEntered = '';
    confirmEntered = '';
    confirming = false;
    document.getElementById('pinInput').value = '';
    document.getElementById('pinConfirmInput').value = '';
    document.getElementById('confirmSection').style.display = 'none';
    document.getElementById('pinMismatch').style.display = 'none';
    renderSetupDots('setupDots', pinEntered, PIN_LEN);
}

function renderSetupDots(id, val, len) {
    var el = document.getElementById(id);
    if (!el) return;
    el.innerHTML = '';
    for (var i = 0; i < len; i++) {
        var dot = document.createElement('span');
        dot.className = 'sa-setup-dot' + (i < val.length ? ' filled' : '');
        el.appendChild(dot);
    }
}

function setupPin(key) {
    if (key === 'del') {
        if (!confirming) {
            pinEntered = pinEntered.slice(0, -1);
            renderSetupDots('setupDots', pinEntered, PIN_LEN);
        } else {
            confirmEntered = confirmEntered.slice(0, -1);
            renderSetupDots('confirmDots', confirmEntered, PIN_LEN);
            document.getElementById('pinMismatch').style.display = 'none';
        }
        return;
    }

    if (!confirming) {
        if (pinEntered.length >= PIN_LEN) return;
        pinEntered += key;
        renderSetupDots('setupDots', pinEntered, PIN_LEN);
        if (pinEntered.length === PIN_LEN) {
            document.getElementById('pinInput').value = pinEntered;
            setTimeout(function () {
                confirming = true;
                document.getElementById('confirmSection').style.display = '';
                renderSetupDots('confirmDots', '', PIN_LEN);
            }, 250);
        }
    } else {
        if (confirmEntered.length >= PIN_LEN) return;
        confirmEntered += key;
        renderSetupDots('confirmDots', confirmEntered, PIN_LEN);
        if (confirmEntered.length === PIN_LEN) {
            document.getElementById('pinConfirmInput').value = confirmEntered;
            if (confirmEntered !== pinEntered) {
                document.getElementById('pinMismatch').style.display = '';
                setTimeout(function () {
                    confirmEntered = '';
                    pinEntered = '';
                    confirming = false;
                    document.getElementById('confirmSection').style.display = 'none';
                    document.getElementById('pinMismatch').style.display = 'none';
                    renderSetupDots('setupDots', '', PIN_LEN);
                }, 1200);
            } else {
                document.getElementById('pinSetupForm').submit();
            }
        }
    }
}

// Init dots
renderSetupDots('setupDots', '', PIN_LEN);

// ── Biometric enrollment ─────────────────────────────────────────────────
var WEBAUTHN_CHALLENGE_URL = '{{ route("webauthn.register-challenge") }}';
var WEBAUTHN_REGISTER_URL  = '{{ route("webauthn.register") }}';
var CSRF = '{{ csrf_token() }}';

function checkBioSupport() {
    if (!window.PublicKeyCredential) {
        document.getElementById('biometricNotSupported').style.display = '';
        document.getElementById('biometricSupported').style.display = 'none';
        return;
    }
    PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable().then(function (supported) {
        if (!supported) {
            document.getElementById('biometricNotSupported').style.display = '';
            document.getElementById('biometricSupported').style.display = 'none';
        }
    }).catch(function () {});
}

function enrollBiometric() {
    var btn = document.getElementById('enrollBioBtn');
    if (btn) btn.disabled = true;

    fetch(WEBAUTHN_CHALLENGE_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
    })
    .then(function (r) { return r.json(); })
    .then(function (opts) {
        if (opts.error) throw new Error(opts.error);
        return createCredential(opts);
    })
    .then(function (cred) {
        return fetch(WEBAUTHN_REGISTER_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(credentialToJSON(cred)),
        });
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.error || 'Registration failed.');
            if (btn) btn.disabled = false;
        }
    })
    .catch(function (err) {
        if (btn) btn.disabled = false;
        if (err.name !== 'NotAllowedError') alert('Biometric registration failed: ' + err.message);
    });
}

function createCredential(options) {
    var publicKey = {
        challenge: b64urlToBuffer(options.challenge),
        rp:        options.rp,
        user: {
            id:          b64urlToBuffer(options.user.id),
            name:        options.user.name,
            displayName: options.user.displayName,
        },
        pubKeyCredParams:         options.pubKeyCredParams,
        authenticatorSelection:   options.authenticatorSelection,
        timeout:                  options.timeout,
    };
    return navigator.credentials.create({ publicKey: publicKey });
}

function credentialToJSON(cred) {
    return {
        id:   cred.id,
        rawId: bufToB64url(cred.rawId),
        type: cred.type,
        response: {
            clientDataJSON:    bufToB64url(cred.response.clientDataJSON),
            attestationObject: bufToB64url(cred.response.attestationObject),
        },
    };
}

function b64urlToBuffer(str) {
    var b64 = str.replace(/-/g,'+').replace(/_/g,'/').padEnd(str.length + (4-str.length%4)%4,'=');
    var bin = atob(b64), buf = new Uint8Array(bin.length);
    for (var i = 0; i < bin.length; i++) buf[i] = bin.charCodeAt(i);
    return buf.buffer;
}
function bufToB64url(buf) {
    var bytes = new Uint8Array(buf), bin = '';
    bytes.forEach(function (b) { bin += String.fromCharCode(b); });
    return btoa(bin).replace(/\+/g,'-').replace(/\//g,'_').replace(/=/g,'');
}

checkBioSupport();
</script>
@endpush
@endsection
