<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApisPassword
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $apiPassword = config('app.api_password');
        if (empty($request->header('X_API_Password')) || $request->header('X_API_Password') !== $apiPassword) {
            abort(403);
        }
        return $next($request);
    }
}
