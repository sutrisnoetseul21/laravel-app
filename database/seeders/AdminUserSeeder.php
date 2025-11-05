<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Import model User
use Illuminate\Support\Facades\Hash; // Untuk hash password

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
           // 'full_name' => 'Admin Excellent', // Ubah ini jika ingin nama lain
            'name' => 'Admin Excellent', // Ubah ini jika ingin nama lain
           'email' => 'bimbelexcellent@gmail.com',
            'password' => Hash::make('Bismillah'), // Pastikan passwordnya sama
            'role' => 'admin', // Ini yang paling penting: set role ke 'admin'
            'email_verified_at' => now(),
        ]);
    }
}