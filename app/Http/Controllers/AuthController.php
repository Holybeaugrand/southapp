<?php

namespace App\Http\Controllers;

use App\Models\OtpSetting;
use App\Models\SignupSetting;
use App\Models\User;
use App\Services\Otp\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegister()
    {
        $signupConfig = [
            'eligibility_enabled'  => SignupSetting::isEligibilityEnabled(),
            'eligibility_question' => SignupSetting::eligibilityQuestion(),
            'eligibility_yes'      => SignupSetting::eligibilityYesLabel(),
            'eligibility_no'       => SignupSetting::eligibilityNoLabel(),
            'phone_required'       => SignupSetting::isPhoneRequired(),
            'whatsapp_required'    => SignupSetting::isWhatsappRequired(),
            'allowed_countries'    => static::sortCountriesZAFirst(SignupSetting::allowedCountries()),
        ];
        return view('auth.register', compact('signupConfig'));
    }

    public function register(Request $request, OtpService $otp)
    {
        $phoneRequired    = SignupSetting::isPhoneRequired()    ? 'required' : 'nullable';
        $whatsappRequired = SignupSetting::isWhatsappRequired() ? 'required' : 'nullable';

        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email',
            'password'         => 'required|string|min:8|confirmed',
            'phone'            => "{$phoneRequired}|string|max:30",
            'whatsapp_number'  => "{$whatsappRequired}|string|max:30",
            'eligibility'      => 'sometimes|string|in:yes,no',
        ]);

        // ── Eligibility gate (server-side, must pass even if JS blocked) ──
        if (SignupSetting::isEligibilityEnabled()) {
            if ($request->input('eligibility') !== 'yes') {
                throw ValidationException::withMessages([
                    'eligibility' => [SignupSetting::eligibilityRejectMessage()],
                ]);
            }
        }

        // ── Phone country validation ──────────────────────────────────────
        $errors = [];

        if ($request->filled('phone')) {
            $phone = SignupSetting::normalizePhone($request->input('phone'));
            if (!SignupSetting::isValidPhoneForAllowedCountries($phone)) {
                $errors['phone'] = ['This phone number is not supported in your region.'];
            }
        }

        if ($request->filled('whatsapp_number')) {
            $wa = SignupSetting::normalizePhone($request->input('whatsapp_number'));
            if (!SignupSetting::isValidPhoneForAllowedCountries($wa)) {
                $errors['whatsapp_number'] = ['This WhatsApp number is not supported in your region.'];
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        $user = User::create([
            'name'             => $request->name,
            'email'            => $request->email,
            'password'         => Hash::make($request->password),
            'phone'            => $request->filled('phone') ? SignupSetting::normalizePhone($request->input('phone')) : null,
            'whatsapp_number'  => $request->filled('whatsapp_number') ? SignupSetting::normalizePhone($request->input('whatsapp_number')) : null,
            'email_verified_at' => null,
            'phone_verified_at' => null,
            // onboarding_verified_at deliberately left null for new users
        ]);

        if (! OtpSetting::isEnabled()) {
            Auth::login($user);
            $request->session()->regenerate();
            $request->session()->regenerateToken();

            return redirect()->route('home')->with('success', 'Welcome to SouthApp!');
        }

        $result = $otp->issue($user, 'registration', [
            'next_url' => $user->isAdmin() ? route('admin.dashboard') : route('home'),
            'fallback_url' => route('register'),
            'fallback_label' => 'Back to registration',
            'message' => 'We sent a verification code to your email address.',
        ]);

        if (! $result['delivered']) {
            return redirect()->route('otp.show')->with('error', 'Your account was created, but the verification code could not be delivered. You can resend it from the verification screen.');
        }

        return redirect()->route('otp.show')->with('success', 'We sent a verification code to your email address.');
    }

    private static function sortCountriesZAFirst(array $countries): array
    {
        uksort($countries, fn($a, $b) => ($a === 'ZA' ? -1 : 1));
        return $countries;
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request, OtpService $otp)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->string('email')->toString())->first();

        if (! $user || ! Hash::check($request->string('password')->toString(), $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
        }

        if (! OtpSetting::isEnabled()) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();
            $request->session()->regenerateToken();

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('home'));
        }

        $result = $otp->issue($user, 'login', [
            'next_url'       => $user->isAdmin() ? route('admin.dashboard') : route('home'),
            'fallback_url'   => route('login'),
            'fallback_label' => 'Back to login',
            'remember'       => $request->boolean('remember'),
            'message'        => 'We sent a verification code to your email address.',
        ]);

        if (! $result['delivered']) {
            return redirect()->route('otp.show')->with('error', 'Your verification code could not be delivered. Please try resending it from the verification screen.');
        }

        return redirect()->route('otp.show');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function forgotPassword(Request $request, OtpService $otp)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->string('email')->toString())->first();

        if (! $user) {
            return back()->with('success', 'If an account exists for that email, a verification code has been sent.');
        }

        if (! OtpSetting::isEnabled()) {
            $status = Password::sendResetLink($request->only('email'));

            return $status === Password::RESET_LINK_SENT
                ? back()->with('success', 'Password reset link sent!')
                : back()->withErrors(['email' => __($status)]);
        }

        $result = $otp->issue($user, 'password_reset', [
            'email' => $user->email,
            'next_url' => route('password.reset'),
            'fallback_url' => route('password.request'),
            'fallback_label' => 'Back to reset request',
            'message' => 'We sent a password reset code to your email address.',
        ]);

        if (! $result['delivered']) {
            return redirect()->route('otp.show')->with('error', 'Your password reset code could not be delivered right now. You can resend it on the verification screen.');
        }

        return redirect()->route('otp.show')->with('success', 'We sent a password reset code to your email address.');
    }

    public function showResetPassword(Request $request, ?string $token = null)
    {
        if ($token) {
            return view('auth.reset-password', [
                'token' => $token,
                'email' => $request->query('email'),
                'otpVerified' => false,
            ]);
        }

        if (! $request->session()->get('otp.password_reset_verified')) {
            return redirect()->route('password.request')->with('error', 'Please request a verification code first.');
        }

        return view('auth.reset-password', [
            'token' => null,
            'email' => $request->session()->get('otp.password_reset_email', $request->query('email')),
            'otpVerified' => true,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'nullable',
            'email' => 'nullable|email',
            'password' => 'required|min:8|confirmed',
        ]);

        if ($request->filled('token')) {
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function (User $user, string $password) {
                    $user->forceFill(['password' => Hash::make($password)])->setRememberToken(Str::random(60));
                    $user->save();
                }
            );

            return $status === Password::PASSWORD_RESET
                ? redirect()->route('login')->with('success', 'Password reset successfully!')
                : back()->withErrors(['email' => [__($status)]]);
        }

        if (! $request->session()->get('otp.password_reset_verified')) {
            return redirect()->route('password.request')->with('error', 'Please request and verify a reset code first.');
        }

        $user = User::find($request->session()->get('otp.password_reset_user_id'));

        if (! $user) {
            return redirect()->route('password.request')->with('error', 'Your verification session expired. Please request a new code.');
        }

        $user->forceFill([
            'password' => Hash::make($request->password),
            'remember_token' => Str::random(60),
        ])->save();

        $request->session()->forget([
            'otp.password_reset_verified',
            'otp.password_reset_user_id',
        ]);
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Password reset successfully!');
    }
}
