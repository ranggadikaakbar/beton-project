<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // [external_id, nama, kota, tipe, gambar]
        $proyek = [
            [2, 'East Cross Bandara Soekarno–Hatta',     'Jakarta',  'Jalan',     'east cross/east-cross-1.jpg'],
            [3, 'Jalan Tol Simpang Susun Romokalisari',  'Surabaya', 'Jalan',     'rimokalisari/rimokalisari-1.jpg'],
            [4, 'Pelebaran Tol Surabaya–Mojokerto',      'Surabaya', 'Jalan',     'sumo/sumo-1.jpg'],
            [5, 'Bendungan Way Apu',                     null,       'Bendungan', 'way apu/way apu 1.jpg'],
        ];

        foreach ($proyek as $i => [$id, $nama, $kota, $tipe, $gambar]) {
            Project::updateOrCreate(
                ['external_id' => $id],
                ['name' => $nama, 'city' => $kota, 'type' => $tipe, 'image' => $gambar, 'sort_order' => $i]
            );
        }
    }
}
