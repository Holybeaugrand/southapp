<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appName }} Verification Code</title>
</head>
<body style="margin:0;padding:0;background:#f6f3f1;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
        Your {{ $appName }} verification code is {{ $code }}.
    </div>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f6f3f1;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;background:#ffffff;border-radius:18px;overflow:hidden;border:1px solid #eadfdb;">
                    <tr>
                        <td style="background:#a62c2c;padding:26px 28px;color:#ffffff;">
                            <div style="font-size:12px;letter-spacing:.14em;text-transform:uppercase;font-weight:700;opacity:.85;">{{ $appName }}</div>
                            <h1 style="margin:8px 0 0;font-size:24px;line-height:1.2;">Your verification code</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 20px;color:#4b5563;font-size:15px;line-height:1.7;">
                                Use this code to complete <strong style="color:#111827;">{{ $purposeLabel }}</strong>. It expires in about <strong style="color:#111827;">{{ $expiresMinutes }} minute{{ $expiresMinutes === 1 ? '' : 's' }}</strong>.
                            </p>

                            <div style="text-align:center;margin:24px 0;">
                                <div style="display:inline-block;background:#fbeaea;color:#a62c2c;border:2px dashed #e8b4b4;border-radius:16px;padding:20px 28px;font-family:'Courier New',monospace;font-size:36px;font-weight:900;letter-spacing:.22em;line-height:1;">
                                    {{ $code }}
                                </div>
                            </div>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#faf7f5;border:1px solid #eee4df;border-radius:12px;margin:0 0 20px;">
                                <tr>
                                    <td style="padding:14px 16px;color:#6b7280;font-size:12px;text-transform:uppercase;letter-spacing:.06em;font-weight:700;">Destination</td>
                                    <td style="padding:14px 16px;text-align:right;color:#111827;font-size:14px;font-weight:700;">{{ $destination }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:0 16px 14px;color:#6b7280;font-size:12px;text-transform:uppercase;letter-spacing:.06em;font-weight:700;">Expires</td>
                                    <td style="padding:0 16px 14px;text-align:right;color:#111827;font-size:14px;font-weight:700;">{{ $expiresAt }}</td>
                                </tr>
                            </table>

                            <div style="border-left:4px solid #eab308;background:#fffbea;border-radius:0 10px 10px 0;padding:14px 16px;color:#854d0e;font-size:13px;line-height:1.6;">
                                <strong>Security tip:</strong> {{ $appName }} will never ask you to share this code by phone or chat. Do not share it with anyone.
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 28px;background:#faf7f5;border-top:1px solid #eee4df;color:#9ca3af;font-size:12px;line-height:1.6;">
                            If you did not request this code, you can safely ignore this email.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
