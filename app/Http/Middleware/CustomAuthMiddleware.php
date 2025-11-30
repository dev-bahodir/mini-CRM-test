<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;

class CustomAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('X-USER-ID');

        if (!$token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = User::find($token);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 401);
        }

        auth()->login($user);

        return $next($request);
    }
}
