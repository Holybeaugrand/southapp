<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OtpChallenge;
use App\Models\OtpSetting;
use Illuminate\Http\Request;

class AdminOtpController extends Controller
{
    public function index()
    {
        $settings = OtpSetting::effective();

        $summary = [
            'enabled' => OtpSetting::isEnabled(),
            'total_today' => OtpChallenge::query()->whereDate('created_at', today())->count(),
            'pending_open' => OtpChallenge::query()->open()->whereNull('verified_at')->count(),
            'verified_today' => OtpChallenge::query()->whereDate('verified_at', today())->count(),
            'consumed_today' => OtpChallenge::query()->whereDate('consumed_at', today())->count(),
            'failed_deliveries' => OtpChallenge::query()->where('delivery_status', 'failed')->count(),
            'locked_open' => OtpChallenge::query()->whereNotNull('locked_until')->where('locked_until', '>', now())->count(),
        ];

        return view('admin.otp.index', compact('settings', 'summary'));
    }

    public function update(Request $request)
    {
        // Platform is email-only. SMS fields are no longer accepted from the admin form.
        $data = $request->validate([
            'enabled'                    => ['required', 'in:0,1'],
            'code_length'                => ['required', 'integer', 'min:4', 'max:8'],
            'expires_minutes'            => ['required', 'integer', 'min:1', 'max:120'],
            'resend_cooldown_seconds'    => ['required', 'integer', 'min:10', 'max:3600'],
            'max_attempts'               => ['required', 'integer', 'min:1', 'max:20'],
            'max_resends'                => ['required', 'integer', 'min:0', 'max:20'],
            'lockout_minutes'            => ['required', 'integer', 'min:1', 'max:240'],
            'registration_channel'       => ['required', 'in:auto,email'],
            'login_channel'              => ['required', 'in:auto,email'],
            'password_reset_channel'     => ['required', 'in:auto,email'],
            'email_verification_channel' => ['required', 'in:auto,email'],
            'phone_verification_channel' => ['required', 'in:auto,email'],
            'sensitive_action_channel'   => ['required', 'in:auto,email'],
            'email_sender_name'          => ['required', 'string', 'max:255'],
            'email_subject_prefix'       => ['required', 'string', 'max:255'],
        ]);

        OtpSetting::setMany($data);

        return redirect()->route('admin.otp.index')->with('success', 'OTP settings saved.');
    }

    public function reset()
    {
        OtpSetting::clearAll();

        return redirect()->route('admin.otp.index')->with('success', 'OTP settings reset to defaults.');
    }
}
