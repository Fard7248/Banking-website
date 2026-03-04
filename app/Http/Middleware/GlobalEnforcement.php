<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Auth;

class GlobalEnforcement
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. Maintenance Mode Enforcement
        $isMaintenance = SystemSetting::get('gen_maintenance_mode', false);
        if ($isMaintenance && !$request->is('admin*') && !Auth::guard('web')->user()?->role === 'admin') {
            return response()->view('errors.maintenance', [], 503);
        }

        // 2. Session Timeout Enforcement
        if (Auth::check()) {
            $timeout = SystemSetting::get('auth_session_timeout', 120); // Minutes
            config(['session.lifetime' => $timeout]);
        }

        return $next($request);
    }
}
