<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $settings->title ?? 'Under Maintenance' }}</title>
    <link rel="icon" href="/favicon.ico">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @php $tpl = $settings->template ?? 'countdown'; @endphp

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* ─────────────────────────────────────────
           TEMPLATE: COUNTDOWN (dark, dramatic)
        ───────────────────────────────────────── */
        @if($tpl === 'countdown')
        body {
            background: #0A0A0F;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Animated gradient orbs */
        .mt-bg { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
        .mt-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.35;
            animation: orbFloat 12s ease-in-out infinite alternate;
        }
        .mt-orb-1 {
            width: 600px; height: 600px;
            background: radial-gradient(circle, #A62C2C 0%, transparent 70%);
            top: -200px; left: -100px;
            animation-delay: 0s;
        }
        .mt-orb-2 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, #2C3A6B 0%, transparent 70%);
            bottom: -150px; right: -100px;
            animation-delay: -5s;
        }
        .mt-orb-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, #8B2252 0%, transparent 70%);
            top: 40%; left: 55%;
            animation-delay: -3s;
        }
        @keyframes orbFloat {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(30px, -30px) scale(1.08); }
        }

        /* Grid pattern */
        .mt-grid {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image: linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        .mt-shell {
            position: relative; z-index: 1;
            display: flex; flex-direction: column; align-items: center;
            text-align: center;
            padding: 2rem 1.5rem;
            max-width: 680px;
            width: 100%;
        }

        .mt-badge {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: rgba(166,44,44,0.15);
            border: 1px solid rgba(166,44,44,0.35);
            color: #f87171;
            font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.375rem 1rem;
            border-radius: 100px;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            animation: fadeInDown 0.6s ease;
        }
        .mt-badge i { font-size: 0.75rem; }

        .mt-icon-wrap {
            width: 88px; height: 88px;
            border-radius: 28px;
            background: linear-gradient(135deg, rgba(166,44,44,0.25) 0%, rgba(166,44,44,0.1) 100%);
            border: 1px solid rgba(166,44,44,0.3);
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; color: #f87171;
            margin-bottom: 1.75rem;
            backdrop-filter: blur(10px);
            animation: fadeInDown 0.6s 0.1s both ease;
            box-shadow: 0 0 40px rgba(166,44,44,0.2);
        }

        .mt-title {
            font-size: clamp(2rem, 5vw, 3.25rem);
            font-weight: 800; line-height: 1.1;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #fff 30%, rgba(255,255,255,0.6) 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.25rem;
            animation: fadeInDown 0.6s 0.2s both ease;
        }

        .mt-message {
            font-size: 1.0625rem; line-height: 1.7;
            color: rgba(255,255,255,0.55);
            max-width: 480px;
            margin-bottom: 2.5rem;
            animation: fadeInDown 0.6s 0.3s both ease;
        }

        /* Countdown */
        .mt-countdown {
            display: flex; gap: 1rem; align-items: center;
            margin-bottom: 2.5rem;
            animation: fadeInDown 0.6s 0.4s both ease;
        }
        .mt-cd-unit {
            display: flex; flex-direction: column; align-items: center;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
            min-width: 80px;
            backdrop-filter: blur(10px);
        }
        .mt-cd-value {
            font-size: 2.5rem; font-weight: 800; line-height: 1;
            letter-spacing: -0.02em;
            color: #fff;
            font-variant-numeric: tabular-nums;
        }
        .mt-cd-label {
            font-size: 0.625rem; font-weight: 600; letter-spacing: 0.1em;
            text-transform: uppercase; color: rgba(255,255,255,0.35);
            margin-top: 0.375rem;
        }
        .mt-cd-sep {
            font-size: 2rem; font-weight: 300; color: rgba(255,255,255,0.2);
            margin-top: -0.5rem;
        }

        .mt-contact {
            font-size: 0.875rem; color: rgba(255,255,255,0.4);
            animation: fadeInDown 0.6s 0.5s both ease;
        }
        .mt-contact a { color: #f87171; text-decoration: none; }
        .mt-contact a:hover { color: #fca5a5; text-decoration: underline; }

        @endif

        /* ─────────────────────────────────────────
           TEMPLATE: MINIMAL (clean white)
        ───────────────────────────────────────── */
        @if($tpl === 'minimal')
        body {
            background: #FAFAFA;
            color: #1a1a1a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .mt-bg { position: fixed; inset: 0; z-index: 0; pointer-events: none; }
        .mt-bg::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(166,44,44,0.06) 0%, transparent 70%);
        }
        .mt-grid { display: none; }

        .mt-shell {
            position: relative; z-index: 1;
            display: flex; flex-direction: column; align-items: center;
            text-align: center;
            padding: 3rem 2rem;
            max-width: 560px; width: 100%;
        }

        .mt-logo-wrap {
            margin-bottom: 3rem;
            animation: fadeInDown 0.5s ease;
        }
        .mt-logo-text {
            font-size: 1.75rem; font-weight: 800; letter-spacing: -0.04em;
            color: #A62C2C;
        }
        .mt-logo-dot { color: #1a1a1a; }

        .mt-divider {
            width: 48px; height: 3px;
            background: linear-gradient(90deg, #A62C2C, transparent);
            border-radius: 2px;
            margin: 2rem auto;
            animation: fadeInDown 0.5s 0.2s both ease;
        }

        .mt-icon-wrap {
            width: 72px; height: 72px;
            border-radius: 24px;
            background: #fff;
            border: 1.5px solid #ede9e6;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: #A62C2C;
            margin-bottom: 2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            animation: fadeInDown 0.5s 0.1s both ease;
        }

        .mt-badge {
            display: inline-flex; align-items: center; gap: 0.4rem;
            background: #FBEAEA; border: 1px solid #E7BDBD;
            color: #A62C2C;
            font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.3rem 0.875rem;
            border-radius: 100px;
            margin-bottom: 1.5rem;
            animation: fadeInDown 0.5s ease;
        }

        .mt-title {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 800; line-height: 1.15; letter-spacing: -0.03em;
            color: #1a1a1a;
            margin-bottom: 1rem;
            animation: fadeInDown 0.5s 0.2s both ease;
        }

        .mt-message {
            font-size: 1rem; line-height: 1.75;
            color: #6b6b6b;
            margin-bottom: 2.5rem;
            animation: fadeInDown 0.5s 0.3s both ease;
        }

        .mt-countdown {
            display: flex; gap: 0.75rem; align-items: center;
            margin-bottom: 2.5rem;
            animation: fadeInDown 0.5s 0.35s both ease;
        }
        .mt-cd-unit {
            display: flex; flex-direction: column; align-items: center;
            background: #fff;
            border: 1.5px solid #ede9e6;
            border-radius: 14px; padding: 1rem 1.25rem;
            min-width: 72px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .mt-cd-value {
            font-size: 2rem; font-weight: 800; line-height: 1;
            letter-spacing: -0.02em; color: #1a1a1a;
            font-variant-numeric: tabular-nums;
        }
        .mt-cd-label {
            font-size: 0.5625rem; font-weight: 600; letter-spacing: 0.1em;
            text-transform: uppercase; color: #9a9a9a;
            margin-top: 0.25rem;
        }
        .mt-cd-sep {
            font-size: 1.75rem; font-weight: 300; color: #d0cbc7;
            margin-top: -0.5rem;
        }

        .mt-contact {
            font-size: 0.875rem; color: #9a9a9a;
            animation: fadeInDown 0.5s 0.45s both ease;
        }
        .mt-contact a { color: #A62C2C; text-decoration: none; }
        .mt-contact a:hover { text-decoration: underline; }

        @endif

        /* ─────────────────────────────────────────
           TEMPLATE: BRANDED (warm, premium)
        ───────────────────────────────────────── */
        @if($tpl === 'branded')
        body {
            background: #FAF8F6;
            color: #1F1F1F;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .mt-bg {
            position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none;
        }
        .mt-bg::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(166,44,44,0.08) 0%, transparent 50%, rgba(166,44,44,0.04) 100%);
        }
        .mt-bg::after {
            content: '';
            position: absolute;
            top: -40%; right: -20%;
            width: 800px; height: 800px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(166,44,44,0.12) 0%, transparent 65%);
            animation: orbFloat 14s ease-in-out infinite alternate;
        }
        .mt-grid {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(166,44,44,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(166,44,44,0.04) 1px, transparent 1px);
            background-size: 48px 48px;
        }
        @keyframes orbFloat {
            from { transform: translate(0, 0); }
            to   { transform: translate(-30px, 30px); }
        }

        .mt-shell {
            position: relative; z-index: 1;
            display: flex; flex-direction: column; align-items: center;
            text-align: center;
            padding: 2.5rem 1.5rem;
            max-width: 640px; width: 100%;
        }

        .mt-card {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(166,44,44,0.12);
            border-radius: 32px;
            padding: 3rem 2.5rem;
            box-shadow: 0 20px 60px rgba(166,44,44,0.08), 0 4px 16px rgba(0,0,0,0.05);
            width: 100%;
            animation: cardIn 0.6s ease;
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .mt-badge {
            display: inline-flex; align-items: center; gap: 0.45rem;
            background: #FBEAEA; border: 1px solid #E7BDBD;
            color: #A62C2C;
            font-size: 0.6875rem; font-weight: 700; letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.375rem 1rem;
            border-radius: 100px;
            margin-bottom: 1.75rem;
        }

        .mt-icon-wrap {
            width: 80px; height: 80px;
            border-radius: 28px;
            background: linear-gradient(135deg, #A62C2C 0%, #C0392B 100%);
            display: flex; align-items: center; justify-content: center;
            font-size: 2.25rem; color: #fff;
            margin: 0 auto 1.75rem;
            box-shadow: 0 8px 32px rgba(166,44,44,0.35);
            animation: iconPulse 3s ease-in-out infinite;
        }
        @keyframes iconPulse {
            0%, 100% { box-shadow: 0 8px 32px rgba(166,44,44,0.35); transform: scale(1); }
            50%       { box-shadow: 0 12px 48px rgba(166,44,44,0.5); transform: scale(1.03); }
        }

        .mt-title {
            font-size: clamp(1.75rem, 4vw, 2.75rem);
            font-weight: 800; line-height: 1.1; letter-spacing: -0.03em;
            color: #1F1F1F;
            margin-bottom: 1.125rem;
        }
        .mt-title span { color: #A62C2C; }

        .mt-message {
            font-size: 1.0625rem; line-height: 1.7;
            color: #6B6B6B;
            margin-bottom: 2rem;
        }

        .mt-countdown {
            display: flex; gap: 0.875rem; align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
        }
        .mt-cd-unit {
            display: flex; flex-direction: column; align-items: center;
            background: linear-gradient(135deg, #FBEAEA 0%, #FFF0F0 100%);
            border: 1.5px solid #E7BDBD;
            border-radius: 16px; padding: 1rem 1.25rem;
            min-width: 74px;
        }
        .mt-cd-value {
            font-size: 2.25rem; font-weight: 800; line-height: 1;
            letter-spacing: -0.02em; color: #A62C2C;
            font-variant-numeric: tabular-nums;
        }
        .mt-cd-label {
            font-size: 0.5625rem; font-weight: 700; letter-spacing: 0.1em;
            text-transform: uppercase; color: #C07070;
            margin-top: 0.3rem;
        }
        .mt-cd-sep {
            font-size: 1.75rem; font-weight: 700; color: #E7BDBD;
            margin-top: -0.5rem;
        }

        .mt-contact {
            font-size: 0.875rem; color: #9A9A9A;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(166,44,44,0.1);
        }
        .mt-contact a { color: #A62C2C; text-decoration: none; font-weight: 500; }
        .mt-contact a:hover { text-decoration: underline; }

        @endif

        /* ─── Shared ─── */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .mt-icon-spin { animation: spin 12s linear infinite; display: inline-block; }

        /* Mobile */
        @media (max-width: 480px) {
            .mt-countdown { gap: 0.5rem; flex-wrap: wrap; justify-content: center; }
            .mt-cd-unit { min-width: 60px; padding: 0.75rem 0.875rem; }
            .mt-cd-value { font-size: 1.75rem; }
            .mt-cd-sep { display: none; }
            @if($tpl === 'branded')
            .mt-card { padding: 2rem 1.25rem; border-radius: 24px; }
            @endif
        }
    </style>
</head>
<body>

@if($tpl === 'countdown')
    <div class="mt-bg">
        <div class="mt-orb mt-orb-1"></div>
        <div class="mt-orb mt-orb-2"></div>
        <div class="mt-orb mt-orb-3"></div>
    </div>
    <div class="mt-grid"></div>
    <div class="mt-shell">

        <div class="mt-badge">
            <i class="bi bi-tools"></i> Scheduled Maintenance
        </div>

        <div class="mt-icon-wrap">
            <i class="bi bi-gear-wide-connected mt-icon-spin"></i>
        </div>

        <h1 class="mt-title">{{ $settings->title ?? "We'll Be Back Soon" }}</h1>
        <p class="mt-message">{{ $settings->message ?? "We're performing scheduled maintenance to improve your experience." }}</p>

        @if($settings->show_countdown && $settings->expected_back_at && $settings->expected_back_at->isFuture())
            <div class="mt-countdown" id="mtCountdown"
                 data-target="{{ $settings->expected_back_at->toISOString() }}">
                <div class="mt-cd-unit"><div class="mt-cd-value" id="cdDays">--</div><div class="mt-cd-label">Days</div></div>
                <div class="mt-cd-sep">:</div>
                <div class="mt-cd-unit"><div class="mt-cd-value" id="cdHours">--</div><div class="mt-cd-label">Hours</div></div>
                <div class="mt-cd-sep">:</div>
                <div class="mt-cd-unit"><div class="mt-cd-value" id="cdMins">--</div><div class="mt-cd-label">Mins</div></div>
                <div class="mt-cd-sep">:</div>
                <div class="mt-cd-unit"><div class="mt-cd-value" id="cdSecs">--</div><div class="mt-cd-label">Secs</div></div>
            </div>
        @elseif($settings->expected_back_at && $settings->expected_back_at->isFuture())
            <p style="color:rgba(255,255,255,0.4);font-size:0.875rem;margin-bottom:2.5rem;">
                Expected back by {{ $settings->expected_back_at->format('D, d M Y \a\t H:i') }}
            </p>
        @endif

        @if($settings->contact_email)
            <p class="mt-contact">
                Need help? <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
            </p>
        @endif
    </div>

@elseif($tpl === 'minimal')
    <div class="mt-bg"></div>
    <div class="mt-shell">

        <div class="mt-logo-wrap">
            <div class="mt-logo-text">South<span class="mt-logo-dot">App</span></div>
        </div>

        <div class="mt-badge">
            <i class="bi bi-wrench"></i> Maintenance
        </div>

        <div class="mt-icon-wrap">
            <i class="bi bi-hourglass-split"></i>
        </div>

        <h1 class="mt-title">{{ $settings->title ?? "We'll Be Back Soon" }}</h1>
        <div class="mt-divider"></div>
        <p class="mt-message">{{ $settings->message ?? "We're performing scheduled maintenance to improve your experience." }}</p>

        @if($settings->show_countdown && $settings->expected_back_at && $settings->expected_back_at->isFuture())
            <div class="mt-countdown" id="mtCountdown"
                 data-target="{{ $settings->expected_back_at->toISOString() }}">
                <div class="mt-cd-unit"><div class="mt-cd-value" id="cdDays">--</div><div class="mt-cd-label">Days</div></div>
                <div class="mt-cd-sep">:</div>
                <div class="mt-cd-unit"><div class="mt-cd-value" id="cdHours">--</div><div class="mt-cd-label">Hours</div></div>
                <div class="mt-cd-sep">:</div>
                <div class="mt-cd-unit"><div class="mt-cd-value" id="cdMins">--</div><div class="mt-cd-label">Mins</div></div>
                <div class="mt-cd-sep">:</div>
                <div class="mt-cd-unit"><div class="mt-cd-value" id="cdSecs">--</div><div class="mt-cd-label">Secs</div></div>
            </div>
        @elseif($settings->expected_back_at && $settings->expected_back_at->isFuture())
            <p style="color:#9a9a9a;font-size:0.875rem;margin-bottom:2.5rem;">
                Expected back by {{ $settings->expected_back_at->format('D, d M Y \a\t H:i') }}
            </p>
        @endif

        @if($settings->contact_email)
            <p class="mt-contact">
                Questions? <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
            </p>
        @endif
    </div>

@else {{-- branded --}}
    <div class="mt-bg"></div>
    <div class="mt-grid"></div>
    <div class="mt-shell">
        <div class="mt-card">

            <div class="mt-badge">
                <i class="bi bi-tools"></i> Under Maintenance
            </div>

            <div class="mt-icon-wrap">
                <i class="bi bi-gear-wide-connected mt-icon-spin"></i>
            </div>

            <h1 class="mt-title">{{ $settings->title ?? "We'll Be <span>Back Soon</span>" }}</h1>
            <p class="mt-message">{{ $settings->message ?? "We're performing scheduled maintenance to improve your experience." }}</p>

            @if($settings->show_countdown && $settings->expected_back_at && $settings->expected_back_at->isFuture())
                <div class="mt-countdown" id="mtCountdown"
                     data-target="{{ $settings->expected_back_at->toISOString() }}">
                    <div class="mt-cd-unit"><div class="mt-cd-value" id="cdDays">--</div><div class="mt-cd-label">Days</div></div>
                    <div class="mt-cd-sep">:</div>
                    <div class="mt-cd-unit"><div class="mt-cd-value" id="cdHours">--</div><div class="mt-cd-label">Hours</div></div>
                    <div class="mt-cd-sep">:</div>
                    <div class="mt-cd-unit"><div class="mt-cd-value" id="cdMins">--</div><div class="mt-cd-label">Mins</div></div>
                    <div class="mt-cd-sep">:</div>
                    <div class="mt-cd-unit"><div class="mt-cd-value" id="cdSecs">--</div><div class="mt-cd-label">Secs</div></div>
                </div>
            @elseif($settings->expected_back_at && $settings->expected_back_at->isFuture())
                <p style="color:#9A9A9A;font-size:0.875rem;margin-bottom:2rem;">
                    Expected back by {{ $settings->expected_back_at->format('D, d M Y \a\t H:i') }}
                </p>
            @endif

            @if($settings->contact_email)
                <p class="mt-contact">
                    Need help? <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
                </p>
            @endif
        </div>
    </div>
@endif

<script>
(function () {
    var el = document.getElementById('mtCountdown');
    if (!el) return;
    var target = new Date(el.dataset.target).getTime();

    function pad(n) { return String(n).padStart(2, '0'); }

    function tick() {
        var now  = Date.now();
        var diff = target - now;
        if (diff <= 0) { el.style.display = 'none'; return; }
        var d = Math.floor(diff / 86400000);
        var h = Math.floor((diff % 86400000) / 3600000);
        var m = Math.floor((diff % 3600000) / 60000);
        var s = Math.floor((diff % 60000) / 1000);
        document.getElementById('cdDays').textContent  = pad(d);
        document.getElementById('cdHours').textContent = pad(h);
        document.getElementById('cdMins').textContent  = pad(m);
        document.getElementById('cdSecs').textContent  = pad(s);
    }

    tick();
    setInterval(tick, 1000);
})();
</script>
</body>
</html>
