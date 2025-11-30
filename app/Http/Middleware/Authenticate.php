<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Redirect users to login page if not authenticated.
     */
    protected function redirectTo($request)
    {
        // Untuk API harus mengembalikan JSON
        if ($request->expectsJson()) {
            abort(401, 'Unauthenticated.');
        }

        // Untuk Web redirect ke halaman login
        return route('login');
    }
}
