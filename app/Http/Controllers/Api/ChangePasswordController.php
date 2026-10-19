<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Laravel\Sanctum\PersonalAccessToken;

class ChangePasswordController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => [
                'required',
                'confirmed', // butuh field password_confirmation
                'different:current_password',
                Password::min(8)->letters()->numbers(),
            ],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.confirmed'        => 'Konfirmasi password tidak cocok.',
            'password.different'        => 'Password baru tidak boleh sama dengan password lama.',
            'password.min'              => 'Password baru minimal 8 karakter.',
        ]);

        $user = $request->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'Password lama tidak sesuai.',
                'errors'  => ['current_password' => ['Password lama tidak sesuai.']],
            ], 422);
        }

        // Query langsung: aman baik User.php memakai cast 'hashed' maupun tidak
        // (mencegah password ter-hash dua kali)
        $user->newQuery()
            ->whereKey($user->getKey())
            ->update(['password' => Hash::make($request->password)]);

        // Logout dari perangkat lain, token saat ini tetap aktif
        $tokenSekarang = $user->currentAccessToken();
        if ($tokenSekarang instanceof PersonalAccessToken) {
            $user->tokens()->where('id', '!=', $tokenSekarang->id)->delete();
        }

        return response()->json(['message' => 'Password berhasil diubah.']);
    }
}