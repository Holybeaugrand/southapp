<?php

namespace App\Http\Middleware;

use App\Models\OnboardingQuestion;
use App\Models\SignupSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboardingComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        // Admins always bypass
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Skip if onboarding feature is disabled
        if (!SignupSetting::isOnboardingEnabled()) {
            return $next($request);
        }

        // Skip if no questions configured
        if (!OnboardingQuestion::active()->exists()) {
            return $next($request);
        }

        // Skip if user has already completed onboarding
        if (!$user->needsOnboarding()) {
            return $next($request);
        }

        // Allow: onboarding routes, OTP routes, logout, API tracking
        $allowedRoutes = ['onboarding.culture', 'onboarding.verify', 'logout', 'otp.show', 'otp.verify', 'otp.resend'];
        if ($request->routeIs(...$allowedRoutes)) {
            return $next($request);
        }

        // Allow: API endpoints called by onboarding JS
        if ($request->is('api/*')) {
            return $next($request);
        }

        return redirect()->route('onboarding.culture');
    }
}
