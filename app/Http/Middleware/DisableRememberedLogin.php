<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class DisableRememberedLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $name = Auth::guard('web')->getRecallerName();

        if ($request->cookies->has($name)) {
            $request->cookies->remove($name);
            Cookie::queue(Cookie::forget($name, config('session.path'), config('session.domain')));
        }

        return $next($request);
    }
}
