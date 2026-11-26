<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        $forwardedProtocol = strtolower((string) $request->header('X-Forwarded-Proto'));
        $isHttps = $request->isSecure() || $forwardedProtocol === 'https';

        if (config('app.force_https') && ! $isHttps) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        return $next($request);
    }
}