<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Anggota;
use App\Models\User;

class AnggotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample anggota records
        $anggotas = [
            [
                'user_id' => 1,
                'nama' => 'Ahmad Fauzi',
                'jk' => 'Laki-laki',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta',
                'no_hp' => '08123456789',
                'email' => 'ahmad.fauzi@example.com',
                'status' => 'Aktif',
            ],
            [
                'user_id' => 2,
                'nama' => 'Siti Nurhaliza',
                'jk' => 'Perempuan',
                'alamat' => 'Jl. Sudirman No. 456, Bandung',
                'no_hp' => '08234567890',
                'email' => 'siti.nurhaliza@example.com',
                'status' => 'Aktif',
            ],
            [
                'user_id' => 3,
                'nama' => 'Budi Santoso',
                'jk' => 'Laki-laki',
                'alamat' => 'Jl. Gatot Subroto No. 789, Surabaya',
                'no_hp' => '08345678901',
                'email' => 'budi.santoso@example.com',
                'status' => 'Aktif',
            ],
            [
                'user_id' => 4,
                'nama' => 'Dewi Kartika',
                'jk' => 'Perempuan',
                'alamat' => null,
                'no_hp' => '08456789012',
                'email' => 'dewi.kartika@example.com',
                'status' => 'Tidak Aktif',
            ],
            [
                'user_id' => 5,
                'nama' => 'Eko Prasetyo',
                'jk' => 'Laki-laki',
                'alamat' => 'Jl. Pahlawan No. 321, Yogyakarta',
                'no_hp' => '08567890123',
                'email' => 'eko.prasetyo@example.com',
                'status' => 'Aktif',
            ],
        ];

        foreach ($anggotas as $anggota) {
            Anggota::create($anggota);
        }
    }
}
