<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Lama login berlaku sebelum diminta masuk lagi (ubah sesuai kebutuhan)
    private const MASA_LOGIN_HARI = 7;

    // Batas percobaan SALAH per menit, per username dan alamat IP
    private const BATAS_SALAH = 5;

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        // Hanya percobaan yang gagal yang dihitung, jadi banyak orang yang memasukkan
        // password benar secara bersamaan (misalnya dari satu WiFi kantor) tidak terblokir.
        $kunci = Str::lower($data['username']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, self::BATAS_SALAH)) {
            $detik = RateLimiter::availableIn($kunci);

            throw ValidationException::withMessages([
                'username' => "Terlalu banyak percobaan yang salah. Coba lagi dalam {$detik} detik.",
            ]);
        }

        $user = User::where('username', $data['username'])->first();

        // Pesan sengaja sama untuk username salah maupun password salah
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($kunci, 60);

            throw ValidationException::withMessages([
                'username' => 'Username atau password salah. Periksa lagi lalu coba kembali.',
            ]);
        }

        RateLimiter::clear($kunci);

        // Setiap login membuat token baru, tanpa menghapus token perangkat lain.
        // Itulah yang membuat banyak orang bisa login bersamaan dengan akun yang sama.
        $token = $user->createToken('web', ['*'], now()->addDays(self::MASA_LOGIN_HARI));

        return response()->json([
            'token' => $token->plainTextToken,
            'user' => $this->dataUser($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        // Hanya mengeluarkan perangkat ini, perangkat lain tetap login
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Berhasil keluar.']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json($this->dataUser($request->user()));
    }

    private function dataUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
        ];
    }
}