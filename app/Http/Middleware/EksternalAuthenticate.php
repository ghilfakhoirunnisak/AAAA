<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EksternalAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('eksternal')->check()) {
            return redirect()->route('eksternal.signin');
        }

        Auth::shouldUse('eksternal');

        return $next($request);
    }
}
