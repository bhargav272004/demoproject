<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role_slug)
    {
        $user = $request->user();

        if (!$user || $user->role->slug !== $role_slug) {
            return response()->json([
                'status' => false,
                'message' => 'You do not have permission to access this resource.'
            ], 403);
        }

        return $next($request);
    }
}
