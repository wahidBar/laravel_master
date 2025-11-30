<?php
namespace App\Http\Middleware\API;

use Closure;
use Tymon\JWTAuth\Facades\JWTAuth;

class ApiRole
{
    /**
     * Usage: ->middleware('api.role:admin')
     */
    public function handle($request, Closure $next, $role)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
        } catch (\Exception $e) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if (!$user->hasRole($role)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $next($request);
    }
}
