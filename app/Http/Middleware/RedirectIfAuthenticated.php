<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {

                // Jika request API, beri respons JSON
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Already authenticated.'
                    ], 403);
                }

                // Jika Web redirect ke dashboard
                return redirect('/home');
            }
        }

        return $next($request);
    }
}
