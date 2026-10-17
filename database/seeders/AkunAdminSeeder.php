<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AkunAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['name' => 'admincvagengrejeki'], // Cari user dengan nama ini
            [
                'email' => 'admin@cvageng.com', // Isi email bebas
                'password' => 'admincvagengrejeki123' // Ganti dengan password yang Anda siapkan
            ]
        );
    }
}