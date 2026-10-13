<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat (atau memperbarui) akun login.
 *
 * Jalankan:  php artisan db:seed --class=AdminSeeder
 * Username dan password ditanyakan saat dijalankan, jadi tidak tersimpan di dalam kode.
 * Jalankan lagi dengan username yang sama untuk mengganti password.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = trim((string) $this->command->ask('Username untuk login', 'admin'));
        $password = (string) $this->command->secret('Password (minimal 8 karakter)');

        if ($username === '' || strlen($password) < 8) {
            $this->command->error('Username tidak boleh kosong dan password minimal 8 karakter. Tidak ada yang disimpan.');

            return;
        }

        $user = User::where('username', $username)->first() ?? new User();

        $user->forceFill([
            'name' => $user->name ?: 'Admin CV Ageng Rejeki',
            'username' => $username,
            // Kolom email bawaan Laravel wajib terisi dan unik, jadi dibuatkan otomatis
            'email' => $user->email ?: $username.'@agengrejeki.local',
            'password' => Hash::make($password),
        ])->save();

        // Password baru berarti semua perangkat yang sedang login ikut dikeluarkan.
        // Berguna kalau username/password bocor atau ada orang yang tidak boleh lagi mengakses.
        $user->tokens()->delete();

        $this->command->info("Akun \"{$username}\" siap dipakai untuk login. Semua perangkat yang tadinya login diminta masuk ulang.");
    }
}