<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== 'admin') {
            return redirect()->route('dashboard')->withErrors([
                'authorization' => 'Administrator access is required for that page.',
            ]);
        }

        return $next($request);
    }
}