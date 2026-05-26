@extends('layouts.app')
@section('body-class', 'no-bottom-pad sa-onboarding-body')
@section('title', 'Profile Verification')

@section('custom-header')
@endsection

@section('content')
<div class="sa-onboarding-page">

    {{-- ── BLOCKED state ──────────────────────────────────────────────── --}}
    @if($state === 'blocked')
    <div class="sa-onboarding-card sa-onboarding-card--blocked">
        <div class="sa-ob-icon sa-ob-icon--soft">
            <i class="bi bi-shield-lock"></i>
        </div>
        <h2 class="sa-ob-title">Verification Unavailable</h2>
        <p class="sa-ob-subtitle">{{ $message }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sa-btn sa-btn-muted sa-btn-sm" style="margin-top:1rem;">
                Sign Out
            </button>
        </form>
    </div>

    {{-- ── QUIZ state ──────────────────────────────────────────────────── --}}
    @elseif($state === 'quiz')
    <div class="sa-onboarding-wrap">

        {{-- Header --}}
        <div class="sa-ob-header">
            <div class="sa-ob-badge">Community Verification</div>
            <h1 class="sa-ob-heading">A few quick questions</h1>
            <p class="sa-ob-subheading">Help us confirm your familiarity with the community.</p>
        </div>

        {{-- Progress bar --}}
        <div class="sa-ob-progress-wrap">
            <div class="sa-ob-progress-bar" id="obProgressBar" style="width:0%;"></div>
        </div>
        <div class="sa-ob-progress-label">
            <span id="obStepLabel">Question 1 of {{ count($questions) }}</span>
            <span id="obStepDots">
                @foreach($questions as $i => $q)
                <span class="sa-ob-dot {{ $i === 0 ? 'active' : '' }}" data-step="{{ $i }}"></span>
                @endforeach
            </span>
        </div>

        {{-- Question cards --}}
        <div class="sa-ob-questions" id="obQuestions">
            @foreach($questions as $i => $question)
            <div class="sa-ob-question-card {{ $i === 0 ? 'active' : ($i > 0 ? 'next' : 'prev') }}"
                 data-step="{{ $i }}"
                 id="obCard{{ $i }}">

                <div class="sa-ob-q-number">{{ $i + 1 }}/{{ count($questions) }}</div>
                <div class="sa-ob-q-text">{{ $question->question }}</div>

                <div class="sa-ob-answers" data-question="{{ $question->id }}">
                    @foreach($question->answers as $answer)
                    <button type="button"
                            class="sa-ob-answer"
                            data-answer="{{ $answer->id }}"
                            data-question="{{ $question->id }}"
                            onclick="selectAnswer(this)">
                        <span class="sa-ob-answer-indicator"></span>
                        <span class="sa-ob-answer-text">{{ $answer->text }}</span>
                    </button>
                    @endforeach
                </div>

                <div class="sa-ob-nav">
                    @if($i > 0)
                    <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm" onclick="goToStep({{ $i - 1 }})">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                    @else
                    <span></span>
                    @endif

                    @if($i < count($questions) - 1)
                    <button type="button" class="sa-btn sa-btn-primary sa-btn-sm" id="nextBtn{{ $i }}"
                            onclick="goToStep({{ $i + 1 }})" disabled>
                        Continue <i class="bi bi-arrow-right"></i>
                    </button>
                    @else
                    <button type="button" class="sa-btn sa-btn-primary sa-btn-sm" id="nextBtn{{ $i }}"
                            onclick="submitAnswers()" disabled>
                        <span id="submitBtnText">Submit</span>
                        <i class="bi bi-check-circle" id="submitBtnIcon"></i>
                    </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- Result overlay --}}
        <div class="sa-ob-result" id="obResult" style="display:none;">
            <div class="sa-onboarding-card" id="obResultCard">
                <div class="sa-ob-icon" id="obResultIcon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <h2 class="sa-ob-title" id="obResultTitle">Processing…</h2>
                <p class="sa-ob-subtitle" id="obResultMsg"></p>
                <div id="obResultActions" style="display:none;margin-top:1.5rem;"></div>
            </div>
        </div>

    </div>
    @endif

</div>

@push('scripts')
<script>
(function () {
    'use strict';

    const TOTAL     = {{ count($questions ?? []) }};
    const SESSION   = {{ $session->id ?? 'null' }};
    const CSRF      = '{{ csrf_token() }}';
    const VERIFY_URL = '{{ route("onboarding.verify") }}';
    const HOME_URL   = '{{ route("home") }}';

    let currentStep = 0;
    const answers   = {};  // { questionId: answerId }

    // ── Step navigation ──────────────────────────────────────────────────────
    window.goToStep = function (step) {
        if (step < 0 || step >= TOTAL) return;

        const cards = document.querySelectorAll('.sa-ob-question-card');
        cards.forEach(function (card, idx) {
            card.classList.remove('active', 'prev', 'next');
            if (idx === step)      card.classList.add('active');
            else if (idx < step)   card.classList.add('prev');
            else                   card.classList.add('next');
        });

        currentStep = step;
        updateProgress();
    };

    function updateProgress() {
        const pct = TOTAL > 0 ? Math.round((currentStep / TOTAL) * 100) : 0;
        const bar = document.getElementById('obProgressBar');
        if (bar) bar.style.width = pct + '%';

        const label = document.getElementById('obStepLabel');
        if (label) label.textContent = 'Question ' + (currentStep + 1) + ' of ' + TOTAL;

        document.querySelectorAll('.sa-ob-dot').forEach(function (dot) {
            const s = parseInt(dot.dataset.step);
            dot.classList.toggle('active',   s === currentStep);
            dot.classList.toggle('answered', s in answers && s < currentStep);
        });
    }

    // ── Answer selection ─────────────────────────────────────────────────────
    window.selectAnswer = function (btn) {
        const qId  = btn.dataset.question;
        const aId  = btn.dataset.answer;
        const wrap = btn.closest('.sa-ob-answers');

        // Deselect others in same group
        wrap.querySelectorAll('.sa-ob-answer').forEach(function (b) {
            b.classList.remove('selected');
        });
        btn.classList.add('selected');
        answers[qId] = aId;

        // Enable next/submit button for current card
        const nextBtn = document.getElementById('nextBtn' + currentStep);
        if (nextBtn) nextBtn.disabled = false;

        // Subtle auto-advance on last answer if not last question
        if (currentStep < TOTAL - 1) {
            setTimeout(function () { goToStep(currentStep + 1); }, 340);
        }
    };

    // ── Submit ───────────────────────────────────────────────────────────────
    window.submitAnswers = function () {
        if (Object.keys(answers).length < TOTAL) return;

        showResult('loading', 'Verifying…', '');

        const body = { answers: answers, _token: CSRF };

        fetch(VERIFY_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(body),
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                showResult('success', 'Verification complete', 'Welcome to SouthApp!');
                setTimeout(function () { window.location.href = data.redirect || HOME_URL; }, 1400);
            } else if (data.retry) {
                showResult('retry',
                    'Let\'s try once more',
                    data.attemptsLeft + ' attempt' + (data.attemptsLeft > 1 ? 's' : '') + ' remaining.',
                    '<a href="' + window.location.href + '" class="sa-btn sa-btn-primary sa-btn-sm">Try Again</a>'
                );
            } else {
                showResult('blocked',
                    'Verification Unavailable',
                    data.message || 'Please contact support.',
                    '<form method="POST" action="{{ route("logout") }}"><input type="hidden" name="_token" value="' + CSRF + '"><button class="sa-btn sa-btn-muted sa-btn-sm">Sign Out</button></form>'
                );
            }
        })
        .catch(function () {
            showResult('error', 'Something went wrong', 'Please refresh and try again.');
        });
    };

    function showResult(type, title, msg, actionsHtml) {
        const overlay   = document.getElementById('obResult');
        const icon      = document.getElementById('obResultIcon');
        const titleEl   = document.getElementById('obResultTitle');
        const msgEl     = document.getElementById('obResultMsg');
        const actionsEl = document.getElementById('obResultActions');
        const card      = document.getElementById('obResultCard');

        const iconMap = {
            loading: 'bi-hourglass-split sa-ob-spin',
            success: 'bi-check-circle-fill sa-ob-icon--success',
            retry:   'bi-arrow-counterclockwise sa-ob-icon--warn',
            blocked: 'bi-shield-lock sa-ob-icon--soft',
            error:   'bi-exclamation-circle sa-ob-icon--warn',
        };

        if (icon) {
            const i = icon.querySelector('i');
            if (i) {
                i.className = 'bi ' + (iconMap[type] || 'bi-hourglass-split');
            }
        }
        if (titleEl) titleEl.textContent = title;
        if (msgEl)   msgEl.textContent   = msg;
        if (actionsEl) {
            actionsEl.innerHTML = actionsHtml || '';
            actionsEl.style.display = actionsHtml ? '' : 'none';
        }

        if (overlay) overlay.style.display = '';
        if (card) card.classList.add('sa-ob-result-animate');
    }

    // Initialise
    updateProgress();
})();
</script>
@endpush
@endsection
