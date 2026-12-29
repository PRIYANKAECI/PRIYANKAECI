<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class VerifySessionOwnership
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        $currentSessionId = $request->session()->getId();
        $storedDeviceToken = (string) $request->session()->get('session_device_token');
        $cookieDeviceToken = (string) $request->cookie('iawc_device');
        $storedAgentHash = (string) $request->session()->get('session_user_agent_hash');
        $currentAgentHash = hash('sha256', (string) $request->userAgent());

        $hasValidBinding =
            !empty($user->session_id)
            && hash_equals((string) $user->session_id, $currentSessionId)
            && !empty($storedDeviceToken)
            && !empty($cookieDeviceToken)
            && hash_equals($storedDeviceToken, $cookieDeviceToken)
            && !empty($storedAgentHash)
            && hash_equals($storedAgentHash, $currentAgentHash);

        if ($hasValidBinding) {
            return $next($request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Cookie::queue(Cookie::forget('iawc_device'));

        return redirect('admin/log_on')->with('error_mes', 'Invalid session!! Please try log in again.');
    }
}
