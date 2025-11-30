<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectByRole
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        if ($user->roles()->where('name', 'user')->exists()) {
            return redirect('/home');
        }

        if ($user->roles()->where('name', 'admin')->exists()) {
            return redirect('/admin/dashboard');
        }

        if ($user->roles()->where('name', 'master')->exists()) {
            return redirect('/master/dashboard');
        }

        return abort(403);
    }
}
