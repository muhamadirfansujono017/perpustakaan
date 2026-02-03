<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample user records corresponding to AnggotaSeeder user_id values
        $users = [
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'Anggota',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'Anggota',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'Anggota',
            ],
            [
                'name' => 'Dewi Kartika',
                'email' => 'dewi.kartika@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'Anggota',
            ],
            [
                'name' => 'Eko Prasetyo',
                'email' => 'eko.prasetyo@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'Anggota',
            ],
            [
                'name' => 'Admin Perpustakaan',
                'email' => 'admin@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => 'Admin',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
