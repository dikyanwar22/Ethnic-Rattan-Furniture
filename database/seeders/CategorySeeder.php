<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama' => 'Kursi', 'slug' => 'kursi', 'deskripsi' => 'Santai & ruang makan', 'gambar' => 'template/assets/img/kursi-rattan-2.jpg', 'urutan' => 1],
            ['nama' => 'Meja', 'slug' => 'meja', 'deskripsi' => 'Makan, kerja & kopi', 'gambar' => 'template/assets/img/meja-rattan-1.jpg', 'urutan' => 2],
            ['nama' => 'Lemari', 'slug' => 'lemari', 'deskripsi' => 'Rapi & bernuansa alami', 'gambar' => 'template/assets/img/lemari-rattan-1.jpg', 'urutan' => 3],
            ['nama' => 'Lainnya', 'slug' => 'lainnya', 'deskripsi' => 'Sofa, daybed & dekorasi', 'gambar' => 'template/assets/img/lainnya-1.jpg', 'urutan' => 4],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                array_merge($category, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
