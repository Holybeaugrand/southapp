<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SmtpTestMail;
use App\Models\MailLog;
use App\Models\SmtpSetting;
use App\Services\Mail\MailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AdminSmtpController extends Controller
{
    public function index()
    {
        $settings = SmtpSetting::effective();
        $settings['password_set'] = filled(SmtpSetting::get('password', ''));
        $settings['password'] = '';

        $status = [
            'label' => 'Environment Defaults',
            'class' => 'sa-badge-muted',
            'icon' => 'bi-sliders',
        ];

        if (SmtpSetting::hasCustomConfig()) {
            if (SmtpSetting::isConfigured()) {
                $status = [
                    'label' => 'Live SMTP',
                    'class' => 'sa-badge-success',
                    'icon' => 'bi-check-circle-fill',
                ];
            } elseif (SmtpSetting::isEnabled()) {
                $status = [
                    'label' => 'Needs Attention',
                    'class' => 'sa-badge-warning',
                    'icon' => 'bi-exclamation-triangle-fill',
                ];
            } else {
                $status = [
                    'label' => 'Saved, Disabled',
                    'class' => 'sa-badge-muted',
                    'icon' => 'bi-pause-circle',
                ];
            }
        }

        $summary = [
            'mailer' => config('mail.default'),
            'host' => $settings['host'],
            'port' => $settings['port'],
            'from' => sprintf('%s <%s>', $settings['from_name'], $settings['from_address']),
            'last_tested_at' => $settings['last_tested_at'],
            'last_test_status' => $settings['last_test_status'],
            'last_test_recipient' => $settings['last_test_recipient'],
            'last_test_message' => $settings['last_test_message'],
        ];

        // Mail logs preview + stats
        $stats        = MailLog::stats();
        $recentLogs   = MailLog::latest()->limit(10)->get();
        $presets      = SmtpSetting::providerPresets();
        $health       = SmtpSetting::healthSummary();

        return view('admin.smtp.index', compact(
            'settings', 'status', 'summary', 'stats', 'recentLogs', 'presets', 'health'
        ));
    }

    public function applyPreset(Request $request)
    {
        $key = $request->validate(['preset' => 'required|string|max:50'])['preset'];

        $result = SmtpSetting::applyPreset($key);
        SmtpSetting::applyToConfig();

        return $result['ok']
            ? redirect()->route('admin.smtp.index')->with('success', $result['message'])
            : redirect()->route('admin.smtp.index')->with('error', $result['message']);
    }

    public function logs(Request $request)
    {
        $query = MailLog::query();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('to_address', 'like', "%{$search}%")
                  ->orWhere('subject',  'like', "%{$search}%");
            });
        }

        $logs = $query->latest()->paginate(40)->withQueryString();
        $stats = MailLog::stats();

        return view('admin.smtp.logs', compact('logs', 'stats'));
    }

    public function clearLogs(Request $request)
    {
        $days = (int) $request->input('days', 30);
        $count = MailLog::where('created_at', '<', now()->subDays($days))->delete();

        return back()->with('success', "Removed {$count} log entries older than {$days} days.");
    }

    public function update(Request $request)
    {
        $request->validate([
            'enabled'   => ['required', 'in:0,1'],
            'transport' => ['required', 'in:smtp,mail,sendmail'],
            'host'      => ['nullable', 'string', 'max:255'],
            'port'      => ['nullable', 'integer', 'min:1', 'max:65535'],
            'encryption' => ['required', 'in:tls,ssl,none'],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
            'timeout' => ['nullable', 'integer', 'min:1', 'max:120'],
            'local_domain' => ['nullable', 'string', 'max:255'],
            'from_name' => ['required', 'string', 'max:255'],
            'from_address' => ['required', 'email', 'max:255'],
            'reply_to_name' => ['nullable', 'string', 'max:255'],
            'reply_to_address' => ['nullable', 'email', 'max:255'],
        ]);

        $values = [
            'enabled'   => $request->input('enabled'),
            'transport' => $request->input('transport', 'smtp'),
            'host'      => $request->input('host'),
            'port'      => (string) $request->input('port'),
            'encryption' => $request->input('encryption'),
            'username' => $request->input('username'),
            'timeout' => $request->filled('timeout') ? (string) $request->input('timeout') : null,
            'local_domain' => $request->input('local_domain'),
            'from_name' => $request->input('from_name'),
            'from_address' => $request->input('from_address'),
            'reply_to_name' => $request->input('reply_to_name'),
            'reply_to_address' => $request->input('reply_to_address'),
        ];

        if ($request->filled('password')) {
            $values['password'] = $request->input('password');
        }

        SmtpSetting::setMany($values);
        SmtpSetting::applyToConfig();

        return redirect()->route('admin.smtp.index')->with('success', 'SMTP settings saved and applied.');
    }

    public function sendTest(Request $request, MailService $mailer)
    {
        $request->validate([
            'test_email' => ['nullable', 'email', 'max:255'],
        ]);

        $recipient = $request->input('test_email') ?: $request->user()?->email;

        if (! $recipient) {
            return redirect()->route('admin.smtp.index')
                ->with('error', 'Please enter a test email address.');
        }

        $transport = SmtpSetting::get('transport', 'smtp');

        $snapshot = [
            'Transport'    => strtoupper($transport),
            'Host'         => SmtpSetting::get('host', '—'),
            'Port'         => SmtpSetting::get('port', '—'),
            'Encryption'   => strtoupper((string) SmtpSetting::get('encryption', 'tls')),
            'From address' => SmtpSetting::get('from_address', '—'),
        ];

        $mailable = new SmtpTestMail($snapshot, $recipient);
        $result   = $mailer->sendNow($recipient, $mailable);

        SmtpSetting::setMany([
            'last_tested_at'      => now()->toDateTimeString(),
            'last_test_status'    => $result['sent'] ? 'sent' : 'failed',
            'last_test_recipient' => $recipient,
            'last_test_message'   => $result['sent']
                ? 'Test email delivered successfully via ' . strtoupper($transport) . '.'
                : str($result['error'] ?? 'Unknown error')->limit(500)->toString(),
        ]);

        if ($result['sent']) {
            return redirect()->route('admin.smtp.index')
                ->with('success', "Test email sent to {$recipient} via " . strtoupper($transport) . '.');
        }

        $friendly = $result['error'] ?? 'Unknown error';
        if (str_contains($friendly, 'Connection timed out') || str_contains($friendly, 'Unable to connect')) {
            $friendly = 'Connection timed out — your host blocks outbound SMTP (ports 465/587). '
                . 'Switch Mail Transport to "PHP mail()" in the Configuration tab.';
        } elseif (str_contains($friendly, 'scheme is not supported')) {
            $friendly = 'Invalid encryption scheme — re-save your SMTP settings and try again.';
        } elseif (str_contains($friendly, 'Rate limit')) {
            $friendly = 'Rate limit exceeded for this recipient — wait an hour and try again.';
        }

        return redirect()->route('admin.smtp.index')
            ->with('error', 'Test email failed: ' . $friendly);
    }

    public function retryLog(Request $request, MailLog $log, MailService $mailer)
    {
        if (! in_array($log->status, [MailLog::STATUS_FAILED, MailLog::STATUS_QUEUED], true)) {
            return back()->with('error', 'Only failed or stuck-queued emails can be retried.');
        }

        $transport = SmtpSetting::get('transport', 'smtp');
        $snapshot  = [
            'Transport'    => strtoupper($transport),
            'Host'         => SmtpSetting::get('host', '—'),
            'Port'         => SmtpSetting::get('port', '—'),
            'Encryption'   => strtoupper((string) SmtpSetting::get('encryption', 'tls')),
            'From address' => SmtpSetting::get('from_address', '—'),
        ];

        $mailable = new SmtpTestMail($snapshot, $log->to_address);
        $result   = $mailer->retryLog($log, $mailable);

        return back()->with(
            $result['sent'] ? 'success' : 'error',
            $result['sent'] ? "Re-sent to {$log->to_address}." : 'Retry failed: ' . $result['error']
        );
    }

    public function reset()
    {
        SmtpSetting::clearAll();
        SmtpSetting::applyToConfig();

        return redirect()->route('admin.smtp.index')->with('success', 'SMTP settings reset to your environment defaults.');
    }
}
