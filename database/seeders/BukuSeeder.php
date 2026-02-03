<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample buku records based on kategori_id
        $bukus = [
            // Fiksi (kategori_id: 1)
            [
                'kategori_id' => 1,
                'judul' => 'Laskar Pelangi',
                'pengarang' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => '2005',
                'jml_buku' => 5,
                'jml_tersedia' => 5,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Novel tentang perjuangan anak-anak Belitung dalam mengejar mimpi.',
            ],
            [
                'kategori_id' => 1,
                'judul' => 'Sang Pemimpi',
                'pengarang' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => '2006',
                'jml_buku' => 3,
                'jml_tersedia' => 3,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Kelanjutan dari Laskar Pelangi tentang mimpi dan harapan.',
            ],
            
            // Non-Fiksi (kategori_id: 2)
            [
                'kategori_id' => 2,
                'judul' => 'Atomic Habits',
                'pengarang' => 'James Clear',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => '2018',
                'jml_buku' => 4,
                'jml_tersedia' => 4,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Panduan praktis untuk membangun kebiasaan baik dan menghilangkan kebiasaan buruk.',
            ],
            
            // Teknologi (kategori_id: 3)
            [
                'kategori_id' => 3,
                'judul' => 'Clean Code',
                'pengarang' => 'Robert C. Martin',
                'penerbit' => 'Prentice Hall',
                'tahun_terbit' => '2008',
                'jml_buku' => 2,
                'jml_tersedia' => 2,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Panduan menulis kode yang bersih dan mudah dipelihara.',
            ],
            [
                'kategori_id' => 3,
                'judul' => 'The Pragmatic Programmer',
                'pengarang' => 'David Thomas, Andrew Hunt',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => '1999',
                'jml_buku' => 3,
                'jml_tersedia' => 3,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Perjalanan dari pemula ke ahli dalam pemrograman.',
            ],
            
            // Sains (kategori_id: 4)
            [
                'kategori_id' => 4,
                'judul' => 'A Brief History of Time',
                'pengarang' => 'Stephen Hawking',
                'penerbit' => 'Bantam Books',
                'tahun_terbit' => '1988',
                'jml_buku' => 2,
                'jml_tersedia' => 2,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Penjelasan tentang kosmos dan alam semesta untuk pembaca umum.',
            ],
            
            // Sejarah (kategori_id: 5)
            [
                'kategori_id' => 5,
                'judul' => 'Sejarah Indonesia Modern',
                'pengarang' => 'M.C. Ricklefs',
                'penerbit' => 'Serambi',
                'tahun_terbit' => '2008',
                'jml_buku' => 3,
                'jml_tersedia' => 3,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Sejarah Indonesia dari masa kolonial hingga modern.',
            ],
            
            // Agama (kategori_id: 6)
            [
                'kategori_id' => 6,
                'judul' => 'Rahasia Makna Sholat',
                'pengarang' => 'Aam Amiruddin',
                'penerbit' => 'Mizan',
                'tahun_terbit' => '2015',
                'jml_buku' => 4,
                'jml_tersedia' => 4,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Penjelasan mendalam tentang makna dan rahasia sholat.',
            ],
            
            // Bahasa (kategori_id: 7)
            [
                'kategori_id' => 7,
                'judul' => 'Grammar Bahasa Indonesia',
                'pengarang' => 'J.S. Badudu',
                'penerbit' => 'Pustaka Sinar Harapan',
                'tahun_terbit' => '2010',
                'jml_buku' => 2,
                'jml_tersedia' => 2,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Panduan lengkap tata bahasa Indonesia yang baik dan benar.',
            ],
            
            // Seni (kategori_id: 8)
            [
                'kategori_id' => 8,
                'judul' => 'Seni Lukis Indonesia',
                'pengarang' => 'Agus Dermawan T.',
                'penerbit' => 'Kepustakaan Populer Gramedia',
                'tahun_terbit' => '2012',
                'jml_buku' => 1,
                'jml_tersedia' => 1,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Sejarah perkembangan seni lukis di Indonesia.',
            ],
            
            // Olahraga (kategori_id: 9)
            [
                'kategori_id' => 9,
                'judul' => 'Panduan Bulutangkis',
                'pengarang' => 'Taufik Hidayat',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => '2018',
                'jml_buku' => 3,
                'jml_tersedia' => 3,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Teknik dan strategi bermain bulutangkis untuk pemula hingga profesional.',
            ],
            
            // Bisnis (kategori_id: 10)
            [
                'kategori_id' => 10,
                'judul' => 'The Lean Startup',
                'pengarang' => 'Eric Ries',
                'penerbit' => 'Crown Business',
                'tahun_terbit' => '2011',
                'jml_buku' => 2,
                'jml_tersedia' => 2,
                'jml_dipinjam' => 0,
                'deskripsi' => 'Metodologi pengembangan bisnis yang efisien dan inovatif.',
            ],
        ];

        foreach ($bukus as $buku) {
            Buku::create($buku);
        }
    }
}
