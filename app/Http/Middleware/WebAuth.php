<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class WebAuth
{
    public function handle(Request $request, Closure $next)
    {
        // cookie orqali userni olish
        $userId = $request->cookie('user_id');

        if (!$userId) {
            return redirect('/login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect('/login');
        }

        // Laravel auth ga login qildiramiz
        auth()->login($user);

        return $next($request);
    }
}
