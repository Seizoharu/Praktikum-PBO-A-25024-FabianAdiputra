<?php

namespace Database\Seeders;

use App\Enums\StatusBuku;
use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        Buku::firstOrCreate(
            ['isbn' => '978-602-03-2478-4'],
            [
                'title' => 'Laskar Pelangi',
                'nama_penulis' => 'Andrea Hirata',
                'jumlah_eksamplar' => 10,
                'bahasa' => 'id',
                'status' => StatusBuku::TERSEDIA,
            ]
        );

        Buku::firstOrCreate(
            ['isbn' => '978-0-13-235088-4'],
            [
                'title' => 'Clean Code',
                'nama_penulis' => 'Robert C. Martin',
                'jumlah_eksamplar' => 5,
                'bahasa' => 'en',
                'status' => StatusBuku::TERSEDIA,
            ]
        );

        Buku::factory(20)->create();
    }
}
