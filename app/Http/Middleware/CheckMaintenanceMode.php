<?php

namespace App\Http\Middleware;

use App\Models\MaintenanceSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    private const BYPASS_PATHS = [
        'admin',
        'login',
        'logout',
        'up',
        'api/pin/verify',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldBypass($request)) {
            return $next($request);
        }

        try {
            $settings = MaintenanceSetting::current();
        } catch (\Throwable) {
            return $next($request);
        }

        if (!$settings->is_enabled) {
            return $next($request);
        }

        // Let authenticated admins through
        if (auth()->check() && auth()->user()->isAdmin()) {
            return $next($request);
        }

        // Check whitelisted IPs
        $ip = $request->ip();
        $allowed = $settings->getAllowedIpsArray();
        if (!empty($allowed) && in_array($ip, $allowed)) {
            return $next($request);
        }

        return response()
            ->view('maintenance', compact('settings'), 503)
            ->header('Retry-After', '3600');
    }

    private function shouldBypass(Request $request): bool
    {
        $path = ltrim($request->path(), '/');

        foreach (self::BYPASS_PATHS as $bypass) {
            if ($path === $bypass || str_starts_with($path, $bypass . '/')) {
                return true;
            }
        }

        return false;
    }
}
