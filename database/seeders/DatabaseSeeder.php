<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Membuat satu user admin untuk login
        User::create([
            'name' => 'admincvagengrejeki',
            'email' => 'admin@cvageng.com', // Tetap butuh email karena default tabel users Laravel
            'password' => Hash::make('admincvagengrejeki123'), // Password yang di-hash
        ]);
    }
}