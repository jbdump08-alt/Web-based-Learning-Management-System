<?php

namespace App\Http\Middleware;

use Closure;
use App\Support\InputSanitizer;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInput
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->merge(InputSanitizer::clean($request->all()));

        return $next($request);
    }
}