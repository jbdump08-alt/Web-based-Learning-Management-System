<?php

namespace App\Http\Middleware;

use App\Models\SystemSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventMaintenanceAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->role === 'admin' || $request->routeIs('logout')) {
            return $next($request);
        }

        if (SystemSetting::maintenanceMode()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'The LMS is temporarily unavailable for maintenance.',
                ], 503);
            }

            return response()
                ->view('maintenance', ['isMaintenancePage' => true], 503)
                ->withHeaders([
                    'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                    'Pragma' => 'no-cache',
                    'Expires' => '0',
                ]);
        }

        return $next($request);
    }
}
