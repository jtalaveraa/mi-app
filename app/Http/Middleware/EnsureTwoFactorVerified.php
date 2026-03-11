<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->routeIs('password.*') ||
            $request->routeIs('verify.*')
        ) {
            return $next($request);
        }

        if (auth()->check() && !session('2fa_verified')) {
            return redirect()->route('verify.index');
        }

        return $next($request);
    }
}
