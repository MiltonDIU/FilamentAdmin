<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('X-API-KEY');
        $secret = $request->header('X-API-SECRET');

        if (
            $key !== config('app.api_key') ||
            $secret !== config('app.api_secret')
        ) {
            return response()->json(['error' => 'Unauthorized: Invalid API credentials'], 401);
        }

        return $next($request);
    }
}
