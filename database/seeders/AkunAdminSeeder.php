<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash; // Wajib tambahkan ini

class AkunAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['name' => 'admincvagengrejeki'], // Username untuk login
            [
                'email' => 'admin@cvageng.com', 
                'password' => Hash::make('admincvagengrejeki123') // Password sekarang di-hash
            ]
        );
    }
}