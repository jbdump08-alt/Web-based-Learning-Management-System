<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventDashboardCaching
{
    public function handle(Request $request, Closure $next): Response
    {
        $browserFingerprint = hash('sha256', (string) $request->userAgent());
        $storedFingerprint = $request->session()->get('dashboard_browser_fingerprint');

        if ($storedFingerprint && ! hash_equals($storedFingerprint, $browserFingerprint)) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Your dashboard session is valid only in the browser where you logged in.',
            ]);
        }

        $request->session()->put('dashboard_browser_fingerprint', $browserFingerprint);
        $response = $next($request);

        return $response->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}