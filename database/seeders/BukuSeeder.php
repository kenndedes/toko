<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Buku;
use App\Models\Kategori;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada kategori terlebih dahulu
        $kategoriFiksi = Kategori::firstOrCreate(['nama' => 'Fiksi']);
        $kategoriNonFiksi = Kategori::firstOrCreate(['nama' => 'Non-Fiksi']);
        $kategoriPendidikan = Kategori::firstOrCreate(['nama' => 'Pendidikan']);
        $kategoriKomik = Kategori::firstOrCreate(['nama' => 'Komik']);
        $kategoriRomansa = Kategori::firstOrCreate(['nama' => 'Romansa']);

        $books = [
            [
                'isbn' => '978-979-22-2994-9',
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun' => 2005,
                'kategori_id' => $kategoriFiksi->id,
                'harga' => 85000,
                'stok' => 25,
                'deskripsi' => 'Novel yang menceritakan kisah inspiratif 10 anak dari keluarga miskin yang bersekolah di SD Muhammadiyah di Belitung. Penuh dengan nilai-nilai perjuangan, persahabatan, dan mimpi.',
                'gambar' => null,
            ],
            [
                'isbn' => '978-979-461-226-5',
                'judul' => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Hasta Mitra',
                'tahun' => 1980,
                'kategori_id' => $kategoriFiksi->id,
                'harga' => 95000,
                'stok' => 18,
                'deskripsi' => 'Novel pertama dari Tetralogi Buru yang menceritakan perjalanan Minke, seorang pribumi pemuda cerdas yang hidup di era kolonial Belanda.',
                'gambar' => null,
            ],
            [
                'isbn' => '978-602-03-5018-5',
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun' => 2018,
                'kategori_id' => $kategoriNonFiksi->id,
                'harga' => 120000,
                'stok' => 30,
                'deskripsi' => 'Buku pengembangan diri yang membahas tentang bagaimana kebiasaan kecil dapat memberikan hasil yang luar biasa. Panduan praktis untuk membangun kebiasaan baik dan menghilangkan kebiasaan buruk.',
                'gambar' => null,
            ],
            [
                'isbn' => '978-979-1227-78-2',
                'judul' => 'Sapiens: Riwayat Singkat Umat Manusia',
                'penulis' => 'Yuval Noah Harari',
                'penerbit' => 'Pustaka Alvabet',
                'tahun' => 2014,
                'kategori_id' => $kategoriNonFiksi->id,
                'harga' => 135000,
                'stok' => 20,
                'deskripsi' => 'Buku yang mengeksplorasi sejarah manusia dari Zaman Batu hingga era modern, menjelaskan bagaimana Homo sapiens menjadi spesies dominan di planet ini.',
                'gambar' => null,
            ],
            [
                'isbn' => '978-602-291-123-4',
                'judul' => 'The Art of War',
                'penulis' => 'Sun Tzu',
                'penerbit' => 'Bentang Pustaka',
                'tahun' => 2015,
                'kategori_id' => $kategoriNonFiksi->id,
                'harga' => 75000,
                'stok' => 35,
                'deskripsi' => 'Kitab strategi militer kuno dari Tiongkok yang berisi filosofi dan taktik perang. Masih relevan untuk strategi bisnis dan kehidupan modern.',
                'gambar' => null,
            ],
            [
                'isbn' => '978-602-8519-67-8',
                'judul' => 'Matematika SMA Kelas 12',
                'penulis' => 'Tim Ganesha Operation',
                'penerbit' => 'Ganesha Operation',
                'tahun' => 2023,
                'kategori_id' => $kategoriPendidikan->id,
                'harga' => 98000,
                'stok' => 40,
                'deskripsi' => 'Buku panduan lengkap matematika untuk siswa SMA kelas 12. Dilengkapi dengan pembahasan soal-soal UN dan SBMPTN.',
                'gambar' => null,
            ],
            [
                'isbn' => '978-979-22-1234-5',
                'judul' => 'Naruto Vol. 1',
                'penulis' => 'Masashi Kishimoto',
                'penerbit' => 'Elex Media Komputindo',
                'tahun' => 2002,
                'kategori_id' => $kategoriKomik->id,
                'harga' => 45000,
                'stok' => 50,
                'deskripsi' => 'Manga legendaris tentang Naruto Uzumaki, seorang ninja muda yang bercita-cita menjadi Hokage. Penuh aksi, persahabatan, dan petualangan.',
                'gambar' => null,
            ],
            [
                'isbn' => '978-602-03-2346-2',
                'judul' => 'Hujan',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun' => 2016,
                'kategori_id' => $kategoriRomansa->id,
                'harga' => 89000,
                'stok' => 28,
                'deskripsi' => 'Novel yang menceritakan kisah cinta Lail dan Esok dengan latar belakang konflik dan tragedi. Mengharukan dan penuh makna tentang kehidupan.',
                'gambar' => null,
            ],
            [
                'isbn' => '978-602-03-1789-8',
                'judul' => 'Pulang',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun' => 2015,
                'kategori_id' => $kategoriFiksi->id,
                'harga' => 92000,
                'stok' => 22,
                'deskripsi' => 'Novel tentang perjalanan hidup Bujang yang mencari jati diri dan makna pulang yang sebenarnya. Penuh dengan filosofi kehidupan yang mendalam.',
                'gambar' => null,
            ],
        ];

        foreach ($books as $book) {
            Buku::create($book);
        }
    }
}
