<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['nama' => 'Fiksi'],
            ['nama' => 'Non-Fiksi'],
            ['nama' => 'Novel'],
            ['nama' => 'Komik'],
            ['nama' => 'Biografi'],
            ['nama' => 'Sejarah'],
            ['nama' => 'Pendidikan'],
            ['nama' => 'Agama'],
            ['nama' => 'Teknologi'],
            ['nama' => 'Bisnis'],
            ['nama' => 'Sains'],
            ['nama' => 'Kesehatan'],
            ['nama' => 'Seni'],
            ['nama' => 'Musik'],
            ['nama' => 'Olahraga'],
            ['nama' => 'Kuliner'],
            ['nama' => 'Travel'],
            ['nama' => 'Psikologi'],
            ['nama' => 'Motivasi'],
            ['nama' => 'Anak-anak'],
        ];

        foreach ($categories as $category) {
            Kategori::create($category);
        }
    }
}
