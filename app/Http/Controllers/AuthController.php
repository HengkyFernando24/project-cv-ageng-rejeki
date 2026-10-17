<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validasi input menggunakan 'name'
        $request->validate([
            'name' => 'required|string',
            'password' => 'required'
        ]);

        // Cek kredensial menggunakan 'name' dan 'password'
        if (!Auth::attempt($request->only('name', 'password'))) {
            return response()->json([
                'message' => 'Nama atau password salah.'
            ], 401);
        }

        // Ambil data user berdasarkan 'name'
        $user = User::where('name', $request->name)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout berhasil']);
    }
}