<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Plant;
use Illuminate\Database\Seeder;

class PlantSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = Category::pluck('id', 'slug');   // ['readymix' => 1, 'precast' => 2]

        // [nama, jenis (pusat|plant|precast), latitude, longitude, alamat]
        $titik = [
            ['HK-SIS Bangkinang 1', 'plant', 0.40307768063843924, 101.24597843058378, 'Jl. Raya Bangkinang PTP V KM. 01 Ds. Sungai Pinang Kec. Tambang, Kampar – Riau'],
            ['PT HK-SIS Pusat', 'pusat', -6.245413703374144, 106.87337131332713, null],
            ['HK-SIS Plant Bangkinang', 'plant', 0.4501920486309161, 101.14913488437548, null],
            ['HK-SIS Plant Jambi II', 'plant', -1.8307880456142425, 103.62390916573675, null],
            ['HK-SIS Plant Jambi I', 'plant', -1.7326138987304642, 103.56782225581918, null],
            ['HK-SIS Asembakor Ready Mix', 'plant', -7.740127, 113.458058, null],
            ['HK-SIS Plant Mendis Jaya', 'plant', -2.0420274747231035, 103.73368669999999, null],
            ['HK-SIS Plant Tenggaro', 'plant', -2.6146724115135775, 104.02240258650848, null],
            ['HK-SIS Plant Air Hitam', 'plant', 0.5353973079539599, 101.39974488760117, null],
            ['HK-SIS Plant Lubuk Lancang', 'plant', -2.844930828563378, 104.29889849453076, null],
            ['HK-SIS Plant Simpang Tungkal', 'plant', -2.341487379226271, 103.9232345249002, null],
            ['HK-SIS Plant Tanjung Kerang', 'plant', -2.810064306672456, 104.15126133988775, null],
            ['HK-SIS Plant Simpang Ness Readymix', 'plant', -1.6184256861314508, 103.48821926097945, null],
            ['HK-SIS Plant Peninggalan Precast', 'precast', -2.4256152892981686, 103.9336278535198, null],
            ['HK-SIS Plant Gajah Mati Precast', 'precast', -2.8104100554267335, 104.15929402431593, null],
            ['HK-SIS Plant Jambi II Precast', 'precast', -1.6183143914011466, 103.48796693902013, null],
            ['HK-SIS Plant Betujam III Supat Timur', 'plant', -2.7373966174481192, 104.04019579913108, null],
            ['HK-SIS Plant Dusun Empat', 'plant', -2.856102835236172, 104.3204334680145, null],
            ['HK-SIS Plant Garuda Sakti', 'plant', 0.5186765231041233, 101.32263742645279, null],
            ['HK-SIS Plant Gajah Mati Readymix', 'plant', -2.8106252955060675, 104.15921763584805, null],
        ];

        foreach ($titik as $i => [$nama, $jenis, $lat, $lng, $alamat]) {
            Plant::updateOrCreate(
                ['name' => $nama],
                [
                    'category_id'    => match ($jenis) {
                        'plant'   => $kategori['readymix'],
                        'precast' => $kategori['precast'],
                        default   => null,            // kantor pusat tidak punya kategori
                    },
                    'is_head_office' => $jenis === 'pusat',
                    'address'        => $alamat,
                    'latitude'       => $lat,
                    'longitude'      => $lng,
                    'sort_order'     => $i,
                ]
            );
        }
    }
}
