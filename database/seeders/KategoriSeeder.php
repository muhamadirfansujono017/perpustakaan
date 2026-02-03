<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KategoriBuku;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample kategori records
        $kategoris = [
            ['nama_kategori' => 'Fiksi'],
            ['nama_kategori' => 'Non-Fiksi'],
            ['nama_kategori' => 'Teknologi'],
            ['nama_kategori' => 'Sains'],
            ['nama_kategori' => 'Sejarah'],
            ['nama_kategori' => 'Agama'],
            ['nama_kategori' => 'Bahasa'],
            ['nama_kategori' => 'Seni'],
            ['nama_kategori' => 'Olahraga'],
            ['nama_kategori' => 'Bisnis'],
        ];

        foreach ($kategoris as $kategori) {
            KategoriBuku::create($kategori);
        }
    }
}
