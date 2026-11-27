<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Service::insert([
            [
                'badge' => '01 / METALWORKS',
                'judul' => 'Pemrosesan logam',
                'deskripsi' => 'Dukungan pengembangan komponen dan proses fabrikasi dengan perhatian pada geometri, toleransi, pemilihan material, dan kemudahan produksi.',
            ],
            [
                'badge' => '02 / SPECIALTY PACKAGING',
                'judul' => 'Kemasan produk khusus',
                'deskripsi' => 'Konsep dan rekayasa kemasan premium—termasuk kotak cerutu—dengan struktur, material, detail, dan kebutuhan perlindungan produk yang dipertimbangkan sejak awal.',
            ],
            [
                'badge' => '03 / ENGINEERING',
                'judul' => 'Prototipe & pengembangan',
                'deskripsi' => 'Eksplorasi konsep, evaluasi bentuk dan fungsi, serta penyusunan spesifikasi awal untuk membantu ide bergerak menuju sampel dan produksi.',
            ],
        ]);

        Achievement::insert([
            ['kuartal' => 'Kuartal 1', 'jumlah' => 7],
            ['kuartal' => 'Kuartal 2', 'jumlah' => 12],
            ['kuartal' => 'Kuartal 3', 'jumlah' => 8],
            ['kuartal' => 'Kuartal 4', 'jumlah' => 8],
        ]);
    }
}