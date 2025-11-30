<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LogActivity
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $role = $user?->roles?->pluck('name')->join(', ') ?? '-';

        Log::info('Activity', [
            'user_id' => $user->id ?? null,
            'email'   => $user->email ?? '-',
            'role'    => $role,
            'method'  => $request->method(),
            'url'     => $request->fullUrl(),
            'ip'      => $request->ip(),
            'agent'   => $request->header('User-Agent'),
            'time'    => now(),
        ]);

        return $next($request);
    }
}
