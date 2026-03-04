<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SecurityGuard
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        // 1. Device Binding Check
        if ($user->device_lock_enabled && $user->device_id) {
            $currentDeviceId = $request->header('X-Device-ID') ?? $request->cookie('device_id');
            if ($currentDeviceId !== $user->device_id) {
                // Return security alert
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized device access. This account is bound to another device.',
                    'code' => 'DEVICE_RESTRICED'
                ], 403);
            }
        }

        // 2. Admin IP Whitelisting
        if ($user->role === 'admin') {
            $whitelist = \App\Models\SystemSetting::get('admin_ip_whitelist', '');
            if (!empty($whitelist)) {
                $allowedIps = array_map('trim', explode(',', $whitelist));
                if (!in_array($request->ip(), $allowedIps)) {
                    Auth::logout();
                    return redirect('/login')->with('error', 'Access denied: Admin IP is not whitelisted.');
                }
            }
        }

        // 3. Geo-Fencing (Basic IP check or Mock)
        if ($user->geo_restriction_enabled) {
            $isGeoBlocked = \App\Models\SystemSetting::get('admin_geo_blocking', 'false') === 'true';
            if ($isGeoBlocked && $user->role === 'admin') {
                 // Basic geo-blocking logic (could be integrated with a geo-service)
            }
        }

        // 4. Time-Based Restriction (System-wide or User-specific)
        $timeAccess = \App\Models\SystemSetting::get('admin_time_access', '09:00-21:00');
        if ($user->role === 'admin' && !empty($timeAccess)) {
            list($start, $end) = explode('-', $timeAccess);
            $now = now()->format('H:i');
            if ($now < $start || $now > $end) {
                Auth::logout();
                return redirect('/login')->with('error', 'Admin access is restricted to: ' . $timeAccess);
            }
        }

        // 5. Status Check
        if ($user->status === 'aml_hold' || $user->status === 'legal_hold') {
            return response()->json(['message' => 'Account is under compliance hold. Please contact support.'], 403);
        }

        if ($user->status === 'blacklist') {
            Auth::logout();
            return redirect('/login')->with('error', 'Account permanently blacklisted.');
        }

        return $next($request);
    }
}
