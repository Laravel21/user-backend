<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();

        if (!$user) {
             return response()->json([
                'message' => 'Unauthenticated'
            ], Response::HTTP_UNAUTHORIZED);
        }

        if (!in_array($user->role, $roles, true)) {
           return response()->json([
                'message' => 'Forbidden - insufficient permissions'
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
