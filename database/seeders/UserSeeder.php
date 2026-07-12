<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat satu akun Administrator bawaan
        User::create([
            'name' => 'Administrator Toko',
            'email' => 'admin@tokokita.com',
            // Hash::make() digunakan untuk mengenkripsi password
            // Jangan pernah menyimpan password dalam bentuk teks asli (plaintext)!
            'password' => Hash::make('rahasia123'),
        ]);

        User::create([
            'name' => 'Yuni',
            'email' => 'yuni@gmail.com',
            'password' => Hash::make('yuni1'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Angga',
            'email' => 'angga@gmail.com',
            'password' => Hash::make('angga1'),
            'role' => 'customer',
        ]);
    }
}
