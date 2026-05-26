<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SouthApp') }} Mail Test</title>
</head>
<body style="margin:0;padding:0;background:#f6f3f1;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
        Your mail configuration is working correctly.
    </div>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f6f3f1;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;background:#ffffff;border-radius:18px;overflow:hidden;border:1px solid #eadfdb;">
                    <tr>
                        <td style="background:#a62c2c;padding:26px 28px;color:#ffffff;">
                            <div style="font-size:12px;letter-spacing:.14em;text-transform:uppercase;font-weight:700;opacity:.85;">{{ config('app.name', 'SouthApp') }}</div>
                            <h1 style="margin:8px 0 0;font-size:24px;line-height:1.2;">Mail delivery test</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <div style="background:#ecfdf3;border:1px solid #bbf7d0;color:#166534;border-radius:14px;padding:18px;margin-bottom:24px;text-align:center;">
                                <div style="font-size:32px;line-height:1;margin-bottom:8px;">&#10003;</div>
                                <div style="font-size:18px;font-weight:800;">Delivery confirmed</div>
                                <p style="margin:8px 0 0;font-size:14px;line-height:1.6;">If you received this email, your selected mail transport is working.</p>
                            </div>

                            <h2 style="margin:0 0 12px;font-size:15px;color:#111827;">Configuration snapshot</h2>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;border:1px solid #eee4df;border-radius:12px;overflow:hidden;">
                                @foreach($rows as $label => $value)
                                    <tr>
                                        <td style="padding:12px 14px;background:#faf7f5;border-bottom:1px solid #eee4df;color:#6b7280;font-size:12px;text-transform:uppercase;letter-spacing:.06em;font-weight:700;width:38%;">{{ $label }}</td>
                                        <td style="padding:12px 14px;border-bottom:1px solid #eee4df;color:#111827;font-size:14px;font-weight:700;">{{ $value ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </table>

                            <p style="margin:22px 0 0;color:#6b7280;font-size:13px;line-height:1.6;">
                                Sent to <strong style="color:#111827;">{{ $recipient }}</strong> at <strong style="color:#111827;">{{ $sentAt }}</strong>.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 28px;background:#faf7f5;border-top:1px solid #eee4df;color:#9ca3af;font-size:12px;line-height:1.6;">
                            This automatic test email was sent by {{ config('app.name', 'SouthApp') }}.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
