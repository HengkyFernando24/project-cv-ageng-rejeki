<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string'],
            'password' => ['required'],
        ], [
            'name.required'     => 'Nama pengguna wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('name', $request->name)->first();

        // Pesan sengaja sama agar tidak membocorkan apakah nama terdaftar atau tidak
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Nama atau password salah.',
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message'      => 'Login berhasil',
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->user()?->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->json(['message' => 'Logout berhasil']);
    }
}