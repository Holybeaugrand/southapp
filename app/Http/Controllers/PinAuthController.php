<?php

namespace App\Http\Controllers;

use App\Models\UserPin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class PinAuthController extends Controller
{
    public function show(Request $request)
    {
        return view('account.security');
    }

    public function setup(Request $request)
    {
        $request->validate([
            'pin'              => 'required|string|min:4|max:8|confirmed',
            'pin_confirmation' => 'required|string',
        ]);

        $pin = $request->input('pin');

        if (!ctype_digit($pin)) {
            return back()->withErrors(['pin' => 'PIN must contain digits only.']);
        }

        $length = strlen($pin);
        if (!in_array($length, [4, 6])) {
            return back()->withErrors(['pin' => 'PIN must be 4 or 6 digits.']);
        }

        UserPin::setForUser($request->user(), $pin, $length);

        return back()->with('success', 'PIN set up successfully. Your app is now protected.');
    }

    public function disable(Request $request)
    {
        $request->validate(['pin' => 'required|string']);

        $userPin = $request->user()->pin;

        if (!$userPin || !$userPin->verify($request->input('pin'))) {
            return back()->withErrors(['pin' => 'Incorrect PIN.']);
        }

        $userPin->update(['is_enabled' => false]);

        return back()->with('success', 'PIN authentication disabled.');
    }

    public function verify(Request $request)
    {
        $request->validate(['pin' => 'required|string|digits_between:4,8']);

        $user    = $request->user();
        $userPin = $user?->pin;

        if (!$user || !$userPin || !$userPin->is_enabled) {
            return response()->json(['success' => false, 'message' => 'PIN not configured.'], 422);
        }

        // Rate-limit: 5 attempts per minute per user
        $key = 'pin-verify:' . $user->id;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'success' => false,
                'locked'  => true,
                'message' => "Too many attempts. Try again in {$seconds}s.",
            ], 429);
        }

        if ($userPin->isLocked()) {
            return response()->json([
                'success' => false,
                'locked'  => true,
                'message' => 'PIN is temporarily locked. Try again later.',
            ], 429);
        }

        if (!$userPin->verify($request->input('pin'))) {
            RateLimiter::hit($key, 60);
            $userPin->recordFailure();
            return response()->json(['success' => false, 'message' => 'Incorrect PIN.'], 401);
        }

        RateLimiter::clear($key);
        $userPin->recordSuccess();

        return response()->json(['success' => true]);
    }
}
