<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);

        return response()->json([
            'message' => 'Login muvaffaqiyatli',
            'instruction' => 'Keyingi barcha so‘rovlar uchun X-USER-ID header orqali shu user_id ni yuboring.',
            'user_id' => $request->user_id
        ]);
    }
}
