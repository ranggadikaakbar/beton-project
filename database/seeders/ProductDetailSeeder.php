<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductDetailSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->data() as $slug => $detail) {
            $product = Product::where('slug', $slug)->first();

            if (! $product) {
                $this->command->warn("Slug tidak ditemukan: {$slug}");
                continue;
            }

            $product->detail = $detail;
            $product->save();
            $this->command->info("{$slug} ok");
        }
    }

    // ---------- helper ----------

    private function stat(string $value, string $unit, string $label): array
    {
        return ['value' => $value, 'unit' => $unit, 'label' => $label];
    }

    // Gabungkan kolom yang berulang (mis. ukuran) ke tiap baris kelas.
    private function grp(array $lead, array $rows): array
    {
        return array_map(fn ($row) => array_merge($lead, $row), $rows);
    }

    private function refs(array $items): array
    {
        $list = [];
        foreach ($items as $code => $name) {
            $list[] = ['code' => (string) $code, 'name' => $name];
        }

        return [
            'kicker' => 'Acuan pada brosur',
            'title' => 'Referensi desain yang tercantum',
            'intro' => 'Daftar ini disalin dari bagian referensi desain pada brosur.',
            'items' => $list,
        ];
    }

    private function bridgeRefs(): array
    {
        return $this->refs([
            'SNI 6880' => 'Structural Concrete Specification',
            'SNI T-12' => 'Indonesian Concrete Code: Bridge Concrete Design',
            'SNI 1725' => 'Indonesian Concrete Code: Design Load for Bridge',
            'PCI 7th Edition' => 'Precast and Prestressed Concrete',
            'AASHTO-LRFD' => 'Bridge Design Specifications',
        ]);
    }

    // ---------- data 15 produk ----------

    private function data(): array
    {
        return [

            // 1. PC SQUARE PILE
            'square' => [
                'intro' => 'Minipile/Square Pile pracetak berkualitas tinggi, diproduksi dengan teknologi modern dan kontrol mutu ketat untuk menjamin kekuatan, presisi, dan daya tahan maksimal.',
                'stats_title' => 'Pondasi kuat, konstruksi tahan lama',
                'stats_text' => 'Tersedia pilihan kelas A sampai D, dengan konfigurasi middle/upper pile dan bottom/single pile. Aplikasi: bangunan bertingkat, jembatan dan overpass, pondasi mesin berat, struktur industri, dermaga dan pelabuhan, serta proyek infrastruktur lainnya.',
                'stats' => [
                    $this->stat('07', '', 'Ukuran penampang'),
                    $this->stat('42', 'MPa', 'Mutu beton f’c'),
                    $this->stat('6–14', 'm', 'Kisaran panjang tiang'),
                ],
                'tables' => [[
                    'kicker' => 'Spesifikasi',
                    'title' => 'Spesifikasi PC Square Pile',
                    'intro' => 'Mutu beton f’c = 42 MPa. Angka ditulis sesuai tabel pada brosur.',
                    'columns' => ['Ukuran (mm)', 'Luas (cm²)', 'Berat (kg/m)', 'Kelas', 'Momen retak (kN.m)', 'Momen ultimit (kN.m)', 'Tekan izin (kN)', 'Tarik dekompresi (kN)', 'Panjang (m)'],
                    'rows' => array_merge(
                        $this->grp(['200 × 200', '400', '100'], [
                            ['A', '11,0', '20,0', '514', '147', '6 – 9'],
                            ['B', '15,2', '26,0', '479', '279', '6 – 10'],
                        ]),
                        $this->grp(['250 × 250', '625', '156'], [
                            ['A', '18,1', '27,3', '824', '150', '6 – 9'],
                            ['B', '21,1', '33,9', '805', '222', '6 – 10'],
                            ['C', '24,2', '42,5', '766', '291', '6 – 10'],
                            ['D', '27,2', '50,9', '768', '358', '6 – 11'],
                        ]),
                        $this->grp(['300 × 300', '900', '225'], [
                            ['A', '35,7', '50,9', '1.164', '300', '6 – 11'],
                            ['B', '39,0', '61,1', '1.126', '440', '6 – 11'],
                            ['C', '43,9', '73,3', '1.108', '508', '6 – 11'],
                            ['D', '48,2', '91,6', '1.091', '573', '6 – 12'],
                        ]),
                        $this->grp(['350 × 350', '1.225', '306'], [
                            ['A', '52,3', '64,4', '1.593', '377', '6 – 11'],
                            ['B', '59,5', '85,5', '1.573', '449', '6 – 11'],
                            ['C', '65,0', '106,9', '1.554', '519', '6 – 12'],
                            ['D', '71,6', '128,3', '1.536', '569', '6 – 12'],
                        ]),
                        $this->grp(['400 × 400', '1.600', '400'], [
                            ['A', '77,4', '97,7', '2.091', '454', '6 – 11'],
                            ['B', '85,4', '122,1', '2.071', '527', '6 – 12'],
                            ['C', '93,3', '146,6', '2.052', '599', '6 – 12'],
                            ['D', '115,9', '219,9', '1.962', '932', '6 – 13'],
                        ]),
                        $this->grp(['450 × 450', '2.025', '506'], [
                            ['A', '109,5', '137,4', '2.638', '606', '6 – 12'],
                            ['B', '118,7', '164,8', '2.618', '678', '6 – 12'],
                            ['C', '127,6', '192,4', '2.590', '750', '6 – 13'],
                            ['D', '144,9', '247,3', '2.545', '950', '6 – 13'],
                        ]),
                        $this->grp(['500 × 500', '2.500', '625'], [
                            ['A', '148,7', '183,2', '3.294', '611', '6 – 12'],
                            ['B', '158,8', '213,6', '3.254', '758', '6 – 12'],
                            ['C', '168,8', '244,3', '3.229', '848', '6 – 13'],
                            ['D', '178,7', '274,8', '3.198', '963', '6 – 14'],
                        ]),
                    ),
                    'note' => 'Panjang tiang dapat disesuaikan dengan kebutuhan proyek.',
                ]],
            ],

            // 2. PC SPUNPILE
            'spun' => [
                'intro' => 'Tiang pancang beton prategang berpenampang bulat berongga untuk fondasi proyek. Diameter 300–600 mm, mutu beton f’c = 52 MPa.',
                'stats_title' => 'Fondasi prategang dengan pilihan kelas lengkap',
                'stats_text' => 'Tersedia kelas A1, A2, A3, B, dan C, dengan konfigurasi middle/upper pile serta bottom/single pile. Spesifikasi mengacu pada SNI 9156:2023.',
                'stats' => [
                    $this->stat('06', '', 'Pilihan diameter'),
                    $this->stat('52', 'MPa', 'Mutu beton f’c'),
                    $this->stat('6–21', 'm', 'Kisaran panjang tiang'),
                ],
                'tables' => [[
                    'kicker' => 'Spesifikasi',
                    'title' => 'Spesifikasi PC Spunpile',
                    'intro' => 'Mutu beton f’c = 52 MPa. Angka ditulis sesuai tabel pada brosur.',
                    'columns' => ['Diameter (mm)', 'Tebal dinding (mm)', 'Luas (cm²)', 'Berat (kg/m)', 'Kelas', 'Prategang efektif (MPa)', 'Momen retak (kN.m)', 'Momen nominal (kN.m)', 'Tekan izin PC-52 (kN)', 'Panjang (m)'],
                    'rows' => array_merge(
                        $this->grp(['300', '60', '452', '113'], [
                            ['A1', '4,89', '24,5', '39,9', '717', '6 – 13'],
                            ['A2', '6,37', '26,9', '50,6', '698', '6 – 13'],
                            ['A3', '7,75', '29,4', '60,4', '681', '6 – 13'],
                            ['B', '9,06', '34,3', '69,3', '665', '6 – 15'],
                            ['C', '11,45', '39,2', '83,8', '636', '6 – 15'],
                        ]),
                        $this->grp(['350', '65', '582', '145'], [
                            ['A1', '3,87', '34,3', '48,8', '937', '6 – 13'],
                            ['A2', '5,06', '39,2', '62,2', '919', '6 – 13'],
                            ['A3', '7,3', '44,1', '86,8', '884', '6 – 13'],
                            ['B', '8,34', '49,0', '97,8', '867', '6 – 17'],
                            ['C', '10,84', '58,9', '121,7', '828', '6 – 16'],
                        ]),
                        $this->grp(['400', '75', '766', '191'], [
                            ['A1', '3,92', '44,1', '73,8', '1233', '6 – 13'],
                            ['A2', '4,82', '54,0', '89,4', '1214', '6 – 13'],
                            ['A3', '6,56', '63,8', '118,2', '1178', '6 – 13'],
                            ['B', '8,95', '73,6', '155,7', '1128', '6 – 17'],
                            ['C', '10,96', '88,3', '183,8', '1087', '6 – 17'],
                        ]),
                        $this->grp(['450', '80', '930', '232'], [
                            ['A1', '4,02', '73,6', '110,9', '1494', '6 – 15'],
                            ['A2', '5,5', '83,4', '139,1', '1457', '6 – 15'],
                            ['A3', '7,58', '98,1', '186,3', '1405', '6 – 15'],
                            ['B', '8,87', '107,9', '214,1', '1373', '6 – 18'],
                            ['C', '11,22', '122,6', '260,0', '1314', '6 – 18'],
                        ]),
                        $this->grp(['500', '90', '1.159', '290'], [
                            ['A1', '4,49', '103,0', '159,9', '1848', '6 – 16'],
                            ['A2', '6,23', '122,6', '216,2', '1794', '6 – 16'],
                            ['A3', '7,33', '137,3', '250,9', '1759', '6 – 16'],
                            ['B', '8,38', '147,2', '283,0', '1726', '6 – 19'],
                            ['C', '10,89', '166,8', '353,5', '1648', '6 – 19'],
                        ]),
                        $this->grp(['600', '100', '1.571', '393'], [
                            ['A1', '4,28', '166,8', '251,4', '2514', '6 – 17'],
                            ['A2', '5,15', '184,6', '289,2', '2476', '6 – 17'],
                            ['A3', '7,23', '215,8', '409,7', '2388', '6 – 17'],
                            ['B', '8,47', '245,2', '473,2', '2336', '6 – 21'],
                            ['C', '10,76', '284,5', '581,4', '2239', '6 – 21'],
                        ]),
                    ),
                    'note' => 'Data dimensi, kapasitas, dan panjang mengikuti materi spesifikasi produk yang diberikan.',
                ]],
                'references' => $this->refs([
                    'SNI 6880' => 'Structural Concrete Specification',
                    'SNI 2847' => 'Indonesian Concrete Code for Concrete',
                    'SNI 9156' => 'Specification for Prestressed Concrete Spun Piles',
                    'ACI 543R' => 'Design, Manufactured and Installation of Concrete Piles',
                ]),
            ],

            // 3. PCI GIRDER
            'girder' => [
                'eyebrow' => 'Produk Beton Pracetak',
                'intro' => 'Solusi struktur beton pracetak prategang untuk jembatan dan infrastruktur modern, dengan pilihan profil dan bentang yang tercantum dalam brosur produk.',
                'stats_title' => 'Konstruksi lebih presisi dan efisien',
                'stats_text' => 'PCI Girder dari PT Semen Indogreen Sentosa menghadirkan kualitas beton precast yang kuat, presisi, dan tahan lama untuk mendukung pembangunan infrastruktur yang lebih cepat, efisien, dan berkelanjutan.',
                'stats' => [
                    $this->stat('05', '', 'Pilihan profil'),
                    $this->stat('90–210', 'cm', 'Tinggi profil pada brosur'),
                    $this->stat('12–45', 'm', 'Kisaran bentang yang tercantum'),
                ],
                'tables' => [
                    [
                        'kicker' => 'Bentuk dan properti penampang',
                        'title' => 'Pilihan profil PCI Girder',
                        'intro' => 'Luas penampang dan momen inersia ditulis sesuai angka yang tercantum pada brosur.',
                        'columns' => ['Profil', 'Tinggi', 'Luas penampang', 'Momen inersia'],
                        'rows' => [
                            ['PCI H-90', '90 cm', '2.574 cm²', '22.566.607 cm⁴'],
                            ['PCI H-125', '125 cm', '3.167 cm²', '15.486.255 cm⁴'],
                            ['PCI H-160', '160 cm', '4.773 cm²', '14.671.104 cm⁴'],
                            ['PCI H-170', '170 cm', '6.495 cm²', '23.641.085 cm⁴'],
                            ['PCI H-210', '210 cm', '7.495 cm²', '41.867.033 cm⁴'],
                        ],
                    ],
                    [
                        'kicker' => 'Rentang bentang',
                        'title' => 'Tanda pilihan bentang pada brosur',
                        'intro' => 'Tanda centang pada brosur dibagi menjadi dua panel menurut panjang bentang.',
                        'panels' => [
                            ['title' => 'Panel 12–29 m', 'columns' => ['Profil', 'Bentang bertanda'], 'rows' => [
                                ['H-90', '12–17 m'], ['H-125', '15–22 m'], ['H-160', '21–29 m'], ['H-170', '—'], ['H-210', '—'],
                            ]],
                            ['title' => 'Panel 28–45 m', 'columns' => ['Profil', 'Bentang bertanda'], 'rows' => [
                                ['H-90', '28 m'], ['H-125', '28–31 m'], ['H-160', '30–39 m'], ['H-170', '34–45 m'], ['H-210', '35–39 m'],
                            ]],
                        ],
                        'note' => 'Tanda pilihan ini dibaca dari brosur dan bukan hasil perhitungan desain. Bentang akhir tetap mengikuti perhitungan struktur proyek.',
                    ],
                ],
                'references' => $this->bridgeRefs(),
            ],

            // 4. PC BOX GIRDER
            'boxgirder' => [
                'intro' => 'Solusi beton pracetak segmental untuk jembatan bentang panjang. Balok jembatan berbentuk kotak berongga yang dibuat dari segmen beton pracetak, kemudian dirakit di lokasi proyek.',
                'stats_title' => 'Lebih ringan, kuat menahan puntir, bentang panjang',
                'stats_text' => 'Rongga mengurangi berat struktur, dan ketahanan torsinya cocok untuk jembatan melengkung.',
                'stats' => [
                    $this->stat('02', '', 'Tipe penampang'),
                    $this->stat('40–100+', 'm', 'Kisaran bentang pada brosur'),
                    $this->stat('Segmental', '', 'Dirakit di lokasi proyek'),
                ],
                'tables' => [[
                    'kicker' => 'Bentuk dan dimensi',
                    'title' => 'Dimensi penampang PC Box Girder',
                    'intro' => 'Dimensi dalam milimeter, dibaca dari gambar penampang pada brosur.',
                    'columns' => ['Dimensi (mm)', 'Type 1', 'Type 2'],
                    'rows' => [
                        ['Lebar atas', '9000', '13100'],
                        ['Tinggi', '2400', '2600'],
                        ['Lebar bawah', '3930', '6000'],
                        ['Panjang sayap luar', '1700', '3000'],
                        ['Tebal pelat atas / ujung sayap', '250', '225'],
                        ['Tebal dinding', '400', '400'],
                        ['Tebal pelat bawah', '250–400', '200'],
                    ],
                    'note' => 'Untuk gambar penampang lengkap, buka brosur asli.',
                ]],
                'references' => $this->bridgeRefs(),
            ],

            // 5. BOX CULVERT
            'boxculvert' => [
                'intro' => 'Box Culvert digunakan sebagai saluran perlintasan di jalan, terowongan air, serta saluran drainase di tepi jalan. Produk mampu menerima beban vertikal seperti beban kendaraan.',
                'stats_title' => 'Solusi beton pracetak untuk saluran dan drainase',
                'stats_text' => 'Tersedia dalam belasan tipe, dari BC 400 sampai BC 2000 E, dengan panjang standar 1200 mm.',
                'stats' => [
                    $this->stat('14', '', 'Tipe tersedia'),
                    $this->stat('400–2000', 'mm', 'Kisaran lebar dalam (A1)'),
                    $this->stat('1200', 'mm', 'Panjang standar (L)'),
                ],
                'tables' => [[
                    'kicker' => 'Spesifikasi',
                    'title' => 'Spesifikasi Box Culvert',
                    'intro' => 'Dimensi A1 sampai X dalam milimeter.',
                    'columns' => ['Ukuran (mm)', 'Tipe', 'A1', 'A', 'T1', 'T2', 'C', 'L', 'X', 'Berat ± (kg)'],
                    'rows' => [
                        ['400 × 400 × 1200', 'BC 400', '400', '400', '85', '85', '570', '1200', '80', '515'],
                        ['500 × 600 × 1200', 'BC 500', '500', '500', '90', '90', '680', '1200', '85', '665'],
                        ['600 × 600 × 1200', 'BC 600', '600', '600', '95', '95', '790', '1200', '90', '860'],
                        ['800 × 800 × 1200', 'BC 800', '800', '800', '110', '110', '1020', '1200', '105', '1285'],
                        ['1000 × 1000 × 1200', 'BC 1000 A', '1000', '1000', '125', '125', '1250', '1200', '120', '1760'],
                        ['1000 × 1500 × 1200', 'BC 1000 B', '1000', '1500', '170', '170', '1340', '1200', '150', '2558'],
                        ['1000 × 2000 × 1200', 'BC 1000 C', '1000', '2000', '180', '180', '1360', '1200', '170', '3185'],
                        ['1200 × 1200 × 1200', 'BC 1200', '1200', '1200', '142', '142', '1484', '1200', '140', '2430'],
                        ['1500 × 1500 × 1200', 'BC 1500', '1500', '1500', '165', '165', '1784', '1200', '160', '3600'],
                        ['2000 × 1000 × 1200', 'BC 2000 A', '2000', '1000', '180', '180', '2360', '1200', '170', '4025'],
                        ['2000 × 1500 × 1200', 'BC 2000 B', '2000', '1500', '200', '200', '2400', '1200', '190', '4818'],
                        ['2000 × 2000 × 1200', 'BC 2000 C', '2000', '2000', '210', '210', '2420', '1200', '200', '5775'],
                        ['2000 × 2500 × 1200', 'BC 2000 D', '2000', '2500', '230', '230', '2460', '1200', '210', '6865'],
                        ['2000 × 3000 × 1200', 'BC 2000 E', '2000', '1390', '250', '250', '2500', '1200', '230', '8175'],
                    ],
                    'note' => 'Data mengikuti sumber brosur. Perlu konfirmasi: ukuran BC 500, nilai C pada BC 1500, dan nilai A pada BC 2000 E.',
                ]],
                'references' => $this->refs([
                    'AASHTO-LRFD' => 'Design Code for Box Culvert',
                    'SNI 2847:2019' => 'Indonesian Standard Code for Concrete',
                ]),
            ],

            // 6. CCSP
            'ccsp' => [
                'intro' => 'CCSP (Corrugated Concrete Sheet Pile) adalah dinding pracetak vertikal bergelombang dari beton pratekan untuk menahan tekanan tanah dan air.',
                'stats_title' => 'Solusi dinding penahan tanah dan air',
                'stats_text' => 'Enam tipe profil dengan lebar efektif 996 mm, masing-masing tersedia dalam kelas A dan B.',
                'stats' => [
                    $this->stat('06', '', 'Tipe profil (W-325 sampai W-600)'),
                    $this->stat('62,5', 'MPa', 'Mutu beton f’c'),
                    $this->stat('8–27', 'm', 'Kisaran panjang'),
                ],
                'tables' => [[
                    'kicker' => 'Spesifikasi',
                    'title' => 'Spesifikasi CCSP',
                    'intro' => 'Mutu beton f’c = 62,5 MPa. Angka ditulis sesuai tabel pada brosur.',
                    'columns' => ['Tipe', 'Tebal (mm)', 'Lebar (mm)', 'Luas (cm²)', 'Inersia (cm⁴)', 'Berat (kg/m)', 'Kelas', 'Momen retak (kN.m)', 'Momen patah (kN.m)', 'Panjang (m)'],
                    'rows' => array_merge(
                        $this->grp(['W-325', '110', '996', '1.315', '134.264', '329'], [
                            ['A', '120', '240', '8 – 15'], ['B', '130', '260', '8 – 16'],
                        ]),
                        $this->grp(['W-350', '120', '996', '1.468', '169.432', '368'], [
                            ['A', '160', '320', '9 – 17'], ['B', '170', '340', '10 – 18'],
                        ]),
                        $this->grp(['W-400', '120', '996', '1.598', '248.691', '400'], [
                            ['A', '200', '400', '10 – 18'], ['B', '230', '460', '11 – 20'],
                        ]),
                        $this->grp(['W-450', '120', '996', '1.825', '353.363', '459'], [
                            ['A', '270', '540', '11 – 20'], ['B', '310', '620', '12 – 21'],
                        ]),
                        $this->grp(['W-500', '120', '996', '1.818', '462.373', '455'], [
                            ['A', '350', '700', '12 – 22'], ['B', '400', '800', '13 – 24'],
                        ]),
                        $this->grp(['W-600', '120', '996', '2.078', '765.907', '520'], [
                            ['A', '500', '1000', '14 – 25'], ['B', '590', '1.180', '15 – 27'],
                        ]),
                    ),
                ]],
                'references' => $this->refs([
                    'SNI 6880' => 'Structural Concrete Specification',
                    'ACI 543R' => 'Design, Manufacture and Installation of Prestressed Concrete Sheet Piles',
                    'JIS A 5325-1981' => 'Reinforced Concrete Sheet Piles',
                    'SNI 2847' => 'Indonesian Standard Code for Concrete',
                    'SNI 9175' => 'Specification for Prestressed Concrete Corrugated Sheet Pile',
                ]),
            ],

            // 7. HALF SLAB
            'halfslab' => [
                'intro' => 'Half Slab adalah sistem pelat lantai beton setengah pracetak: bagian bawahnya dicetak lebih dulu di pabrik, sedangkan bagian atasnya dicor langsung di lokasi proyek.',
                'stats_title' => 'Pelat lantai setengah pracetak',
                'stats_text' => 'Brosur memuat empat tipe dengan dimensi panjang dan lebar pelat.',
                'stats' => [
                    $this->stat('04', '', 'Tipe (1A, 1B, 2A, 2B)'),
                    $this->stat('30', 'MPa', 'Mutu beton f’c'),
                    $this->stat('2250', 'mm', 'Lebar pelat'),
                ],
                'tables' => [[
                    'kicker' => 'Bentuk dan dimensi',
                    'title' => 'Dimensi Half Slab',
                    'intro' => 'Mutu beton f’c = 30 MPa. Dimensi dalam milimeter.',
                    'columns' => ['Tipe', 'Panjang (mm)', 'Lebar (mm)'],
                    'rows' => [
                        ['Type 1A', '7100', '2250'],
                        ['Type 1B', '7100', '2250'],
                        ['Type 2A', '6800', '2250'],
                        ['Type 2B', '6800', '2250'],
                    ],
                    'note' => 'Untuk denah tulangan dan detail tiap tipe, buka brosur asli.',
                ]],
                'references' => $this->bridgeRefs(),
            ],

            // 8. FULL SLAB
            'fullslab' => [
                'intro' => 'Full slab precast adalah sistem pelat lantai atau jembatan dari beton pracetak (dicetak di pabrik) dengan ketebalan utuh sesuai perencanaan, lalu dipasang langsung di lokasi proyek.',
                'stats_title' => 'Pelat beton pracetak untuk infrastruktur modern',
                'stats_text' => 'Brosur memuat empat tipe dengan dimensi panjang dan lebar pelat.',
                'stats' => [
                    $this->stat('04', '', 'Tipe (A1, A2, B1, B2)'),
                    $this->stat('2250', 'mm', 'Lebar pelat'),
                    $this->stat('6500–6975', 'mm', 'Kisaran panjang pelat'),
                ],
                'tables' => [[
                    'kicker' => 'Bentuk dan dimensi',
                    'title' => 'Dimensi Full Slab',
                    'intro' => 'Dimensi dalam milimeter.',
                    'columns' => ['Tipe', 'Panjang (mm)', 'Lebar (mm)'],
                    'rows' => [
                        ['Type A1', '6975', '2250'],
                        ['Type A2', '6975', '2250'],
                        ['Type B1', '6500', '2250'],
                        ['Type B2', '6500', '2250'],
                    ],
                    'note' => 'Untuk denah tulangan dan detail tiap tipe, buka brosur asli.',
                ]],
                'references' => $this->bridgeRefs(),
            ],

            // 9. KANSTIN
            'kanstin' => [
                'intro' => 'Kanstin (kereb) adalah produk beton pracetak yang berfungsi sebagai pembatas, pengunci, sekaligus peninggi tepi jalan terhadap area lain, seperti trotoar, taman, atau median jalan.',
                'stats_title' => 'Pembatas dan penataan jalan',
                'stats_text' => 'Empat jenis kanstin dengan dimensi, berat, dan mutu beton yang berbeda sesuai kegunaannya.',
                'stats' => [
                    $this->stat('04', '', 'Jenis kanstin'),
                    $this->stat('K-250–K-400', '', 'Rentang mutu beton'),
                    $this->stat('18–120', 'kg', 'Berat estimasi per pcs'),
                ],
                'tables' => [
                    [
                        'kicker' => 'Spesifikasi produk',
                        'title' => 'Jenis dan spesifikasi kanstin',
                        'columns' => ['Jenis kanstin', 'Dimensi (P × L × T)', 'Berat est./pcs', 'Mutu beton', 'Kegunaan khusus'],
                        'rows' => [
                            ['Kanstin DKI (Kereb Peninggi)', '60 × 18 × 25 cm atau 60 × 15 × 30 cm', '± 60 kg', 'K-350 s.d. K-400', 'Digunakan pada jalan nasional/provinsi, jalan arteri perkotaan, dan area dengan volume lalu lintas padat.'],
                            ['Kanstin Barrier (Jumbo)', '60 × 20 × 30 cm atau 50 × 20 × 50 cm', '± 80 – 120 kg', 'K-400', 'Ditempatkan sebagai median jalan (pembatas tengah), area tol, jalur busway, kawasan industri, dan pelabuhan.'],
                            ['Kanstin Trotoar (Tipe S)', '40 × 15 × 28 cm', '± 38 kg', 'K-300 s.d. K-350', 'Dipasang khusus pada tepi trotoar komersial atau pedestrian terintegrasi saluran drainase kota.'],
                            ['Kanstin Jepit (Taman)', '40 × 10 × 20 cm', '± 18 kg', 'K-250 s.d. K-300', 'Sebagai pengunci struktural sisi terluar paving block jalan lingkungan/perumahan agar tidak melar/bergeser.'],
                        ],
                    ],
                    [
                        'kicker' => 'Fungsi utama',
                        'title' => 'Fungsi utama kanstin',
                        'columns' => ['Fungsi', 'Penjelasan'],
                        'rows' => [
                            ['Pengunci struktur jalan', 'Menjepit susunan paving block atau aspal agar tidak bergeser, renggang, atau amblas.'],
                            ['Pembatas area (zonasi)', 'Memisahkan jalur lalu lintas kendaraan secara fisik dengan jalur pejalan kaki (trotoar) demi keselamatan.'],
                            ['Membantu drainase', 'Mengarahkan aliran air hujan di permukaan jalan menuju saluran pembuangan atau selokan.'],
                            ['Estetika lingkungan', 'Memberikan batas yang rapi, bersih, dan tertata pada tepi jalan, taman, maupun area parkir.'],
                        ],
                    ],
                ],
                'references' => $this->refs([
                    'SNI 2442:2020' => 'Spesifikasi kereb beton untuk jalan',
                ]),
            ],

            // 10. MEDIAN CONCRETE BARRIER
            'mcb' => [
                'intro' => 'Median Concrete Barrier (MCB) atau Movable Concrete Barrier adalah balok pembatas jalan komersial berbahan beton pracetak yang dirancang khusus untuk mengatur lalu lintas dan meningkatkan keamanan jalan raya.',
                'stats_title' => 'Pembatas jalan pracetak untuk lalu lintas yang lebih aman',
                'stats_text' => 'Berfungsi mencegah tabrakan lawan arah, melokalisir jalur khusus, memproteksi area konstruksi, menahan benturan ekstrem, dan menjaga keamanan daerah rawan longsor.',
                'stats' => [
                    $this->stat('02', '', 'Tipe MCB (A dan B)'),
                    $this->stat('2.500', 'mm', 'Panjang unit'),
                    $this->stat('1.220', 'mm', 'Tinggi unit'),
                ],
                'tables' => [[
                    'kicker' => 'Tipe dan dimensi produk',
                    'title' => 'Dimensi MCB',
                    'columns' => ['Dimensi', 'MCB Type A', 'MCB Type B'],
                    'rows' => [
                        ['Panjang', '2.500 mm', '2.500 mm'],
                        ['Tinggi', '1.220 mm', '1.220 mm'],
                        ['Lebar bawah', '500 mm', '800 mm'],
                        ['Lebar atas', '250 mm', '250 mm'],
                    ],
                ]],
                'references' => $this->refs([
                    'SNI 2847' => 'Standar Nasional Indonesia mengenai persyaratan beton struktural untuk bangunan gedung',
                    'SNI 1725' => 'Pembebanan untuk jembatan',
                ]),
            ],

            // 11. PAVING BLOCK
            'pavingblock' => [
                'intro' => 'Paving block adalah produk beton pracetak berbentuk balok-balok kecil yang disusun di atas permukaan tanah untuk membentuk lapisan jalan atau lantai keras non-aspal yang rapi dan estetis.',
                'stats_title' => 'Lantai keras yang estetis',
                'stats_text' => 'Fungsinya mencakup pengerasan permukaan tanah, area resapan air, menahan beban kendaraan, serta zonasi dan penataan estetika.',
                'stats' => [
                    $this->stat('05', '', 'Model paving block'),
                    $this->stat('04', '', 'Pilihan mutu (A sampai D)'),
                    $this->stat('6–10', 'cm', 'Pilihan tebal'),
                ],
                'tables' => [
                    [
                        'kicker' => 'Variasi produk',
                        'title' => 'Variasi produk paving block',
                        'columns' => ['Model / tipe', 'Dimensi standar (P × L)', 'Pilihan tebal', 'Kebutuhan per m²', 'Keunggulan utama'],
                        'rows' => [
                            ['Tipe Bata (Rectangular)', '20 × 10 cm', '6 cm / 8 cm / 10 cm', '± 50 pcs', 'Paling populer, sangat mudah dipasang, dan memiliki variasi pola susunan terbanyak (pola tulang ikan, anyaman tikar, dll).'],
                            ['Tipe Cacing (Uni Pave)', '22,5 × 11,2 cm', '6 cm / 8 cm', '± 39 pcs', 'Kemampuan saling mengunci (interlocking) sangat kuat, tidak mudah bergeser saat dilewati kendaraan yang mengerem mendadak.'],
                            ['Tipe Segienam (Hexagon)', '20 × 20 cm', '6 cm / 8 cm', '± 27 pcs', 'Sangat stabil dalam menyalurkan beban radial dan memberikan nilai estetika geometris yang rapi.'],
                            ['Tipe Trihex', '19,7 × 9,6 cm', '6 cm / 8 cm', '± 39 pcs', 'Memberikan tampilan anyaman yang unik dan memiliki ikatan antarpaving yang rapat.'],
                            ['Tipe Ubin (Square)', '20 × 20 cm atau 10 × 10 cm', '6 cm / 8 cm', '± 25 pcs / 100 pcs', 'Ideal untuk area luasan pedestrian minimalis atau digunakan sebagai aksen kombinasi warna (pola papan catur).'],
                        ],
                    ],
                    [
                        'kicker' => 'Spesifikasi mutu',
                        'title' => 'Pilihan mutu paving block',
                        'columns' => ['Mutu', 'Kekuatan', 'Penggunaan'],
                        'rows' => [
                            ['Mutu A', 'K-400 / 40 MPa', 'Perkerasan jalan dengan lalu lintas berat (pelabuhan, terminal kontainer, gudang logistik, kawasan industri).'],
                            ['Mutu B', 'K-350 / 35 MPa', 'Jalan lingkungan, jalan perumahan, kawasan kompleks pertokoan, dan area parkir mobil/truk ringan.'],
                            ['Mutu C', 'K-200 s.d. K-250', 'Jalur pedestrian, trotoar, taman kota, dan area rekreasi terbuka.'],
                            ['Mutu D', 'K-125 s.d. K-150', 'Khusus untuk taman non-lalu lintas atau area resapan yang hanya dilewati pejalan kaki secara terbatas.'],
                        ],
                    ],
                ],
                'references' => $this->refs([
                    'SNI 03-0691-1996' => 'Bata beton (Paving)',
                    'SNI 9365:2025' => 'Paving Blok Untuk Beban Berat',
                ]),
            ],

            // 12. PCU GIRDER
            'ugirder' => [
                'intro' => 'PCU Girder dari PT Semen Indogreen Sentosa menghadirkan kualitas beton pracetak yang kuat, presisi, dan tahan lama, mendukung pembangunan infrastruktur yang cepat, efisien, dan berkelanjutan.',
                'stats_title' => 'Struktur beton pracetak untuk infrastruktur modern',
                'stats_text' => 'Empat pilihan profil berpenampang U dengan tinggi 140 sampai 210 cm.',
                'stats' => [
                    $this->stat('04', '', 'Pilihan profil'),
                    $this->stat('140–210', 'cm', 'Tinggi profil pada brosur'),
                    $this->stat('12–45', 'm', 'Kisaran bentang yang tercantum'),
                ],
                'tables' => [
                    [
                        'kicker' => 'Bentuk dan properti penampang',
                        'title' => 'Pilihan profil PCU Girder',
                        'intro' => 'Luas penampang dan momen inersia ditulis sesuai angka yang tercantum pada brosur.',
                        'columns' => ['Profil', 'Tinggi', 'Lebar atas', 'Luas penampang', 'Momen inersia'],
                        'rows' => [
                            ['PC U H-140', '140 cm', '172 cm', '9.346 cm²', '18.131.757 cm⁴'],
                            ['PC U H-165', '165 cm', '190 cm', '10.651 cm²', '28.857.755 cm⁴'],
                            ['PC U H-185', '185 cm', '190 cm', '11.641 cm²', '39.745.591 cm⁴'],
                            ['PC U H-210', '210 cm', '190 cm', '12.878 cm²', '56.635.556 cm⁴'],
                        ],
                    ],
                    [
                        'kicker' => 'Rentang bentang',
                        'title' => 'Tanda pilihan bentang pada brosur',
                        'intro' => 'Tanda centang pada brosur dibagi menjadi dua panel menurut panjang bentang.',
                        'panels' => [
                            ['title' => 'Panel 12–29 m', 'columns' => ['Profil', 'Bentang bertanda'], 'rows' => [
                                ['H-140', '12–26 m'], ['H-165', '22–29 m'], ['H-185', '—'], ['H-210', '—'],
                            ]],
                            ['title' => 'Panel 28–45 m', 'columns' => ['Profil', 'Bentang bertanda'], 'rows' => [
                                ['H-140', '—'], ['H-165', '28–32 m'], ['H-185', '30–40 m'], ['H-210', '38–45 m'],
                            ]],
                        ],
                        'note' => 'Tanda pilihan ini dibaca dari brosur dan bukan hasil perhitungan desain. Bentang akhir tetap mengikuti perhitungan struktur proyek.',
                    ],
                ],
                'references' => $this->bridgeRefs(),
            ],

            // 13. PC VOIDED SLAB
            'voidedslab' => [
                'intro' => 'Voided slab adalah sistem pelat beton bertulang atau beton pracetak yang memiliki rongga di bagian dalam untuk mengurangi berat sendiri struktur tanpa mengurangi kekuatan atau kinerjanya.',
                'stats_title' => 'Struktur beton pracetak untuk infrastruktur modern',
                'stats_text' => 'Empat pilihan tipe dengan lebar 97 cm dan tinggi 57 sampai 74 cm.',
                'stats' => [
                    $this->stat('04', '', 'Pilihan tipe'),
                    $this->stat('57–74', 'cm', 'Tinggi penampang'),
                    $this->stat('6–20', 'm', 'Kisaran bentang yang tercantum'),
                ],
                'tables' => [
                    [
                        'kicker' => 'Bentuk dan properti penampang',
                        'title' => 'Pilihan tipe PC Voided Slab',
                        'intro' => 'Luas penampang dan momen inersia ditulis sesuai angka yang tercantum pada brosur.',
                        'columns' => ['Tipe', 'Lebar', 'Tinggi', 'Luas penampang', 'Momen inersia'],
                        'rows' => [
                            ['PC VS-57/97', '97 cm', '57 cm', '4.397 cm²', '1.411.372 cm⁴'],
                            ['PC VS-62/97', '97 cm', '62 cm', '4.420 cm²', '1.785.520 cm⁴'],
                            ['PC VS-66/97', '97 cm', '66 cm', '4.784 cm²', '2.170.299 cm⁴'],
                            ['PC VS-74/97', '97 cm', '74 cm', '5.032 cm²', '2.977.551 cm⁴'],
                        ],
                    ],
                    [
                        'kicker' => 'Rentang bentang',
                        'title' => 'Tanda pilihan bentang pada brosur',
                        'intro' => 'Bentang yang bertanda centang pada brosur untuk tiap tipe.',
                        'columns' => ['Tipe', 'Bentang bertanda'],
                        'rows' => [
                            ['PC VS 57/97', '6–12 m'],
                            ['PC VS 62/97', '6–15 m'],
                            ['PC VS 66/97', '6–18 m'],
                            ['PC VS 74/97', '6–20 m'],
                        ],
                        'note' => 'Tanda pilihan ini dibaca dari brosur dan bukan hasil perhitungan desain. Bentang akhir tetap mengikuti perhitungan struktur proyek.',
                    ],
                ],
                'references' => $this->bridgeRefs(),
            ],

            // 14. TETRAPOD
            'tetrapod' => [
                'intro' => 'Tetrapod adalah pemecah ombak beton yang dirancang untuk melindungi garis pantai dari erosi dan abrasi, dengan bentuk empat kaki yang saling mengunci sehingga tetap stabil meski diterjang cuaca ekstrem atau ombak besar.',
                'stats_title' => 'Pemecah ombak beton untuk perlindungan pantai',
                'stats_text' => 'Enam tipe, dari Tetra 0.25 sampai Tetra 8, dengan berat 0.25 sampai 8 ton.',
                'stats' => [
                    $this->stat('06', '', 'Tipe tetrapod'),
                    $this->stat('710–2.260', 'mm', 'Kisaran tinggi (H)'),
                    $this->stat('0.25–8', 'ton', 'Kisaran berat'),
                ],
                'tables' => [
                    [
                        'kicker' => 'Bentuk dan dimensi',
                        'title' => 'Dimensi tetrapod',
                        'intro' => 'Angka ditulis dengan format seperti pada brosur.',
                        'columns' => ['Tipe', 'Volume (m³)', 'Tinggi H (mm)', 'Berat (ton)'],
                        'rows' => [
                            ['Tetra 0.25', '0.1', '710', '0.25'],
                            ['Tetra 0.5', '0.2', '900', '0.5'],
                            ['Tetra 1', '0.4', '1,130', '1'],
                            ['Tetra 2', '0.8', '1,420', '2'],
                            ['Tetra 4', '1.6', '1,790', '4'],
                            ['Tetra 8', '3.2', '2,260', '8'],
                        ],
                    ],
                    [
                        'kicker' => 'Fungsi utama',
                        'title' => 'Fungsi utama tetrapod',
                        'columns' => ['Fungsi', 'Penjelasan'],
                        'rows' => [
                            ['Mencegah abrasi', 'Menjaga pasir dan daratan pantai agar tidak terkikis oleh hantaman ombak yang terus-menerus.'],
                            ['Melindungi pelabuhan', 'Membantu menenangkan kondisi air di area dermaga agar aktivitas bongkar muat kapal berjalan aman.'],
                            ['Saling mengunci (interlocking)', 'Desain uniknya membuat struktur ini bisa saling mengunci satu sama lain, sehingga tetap stabil dan tidak mudah bergeser meskipun diterjang cuaca ekstrem atau ombak besar.'],
                        ],
                    ],
                ],
                'references' => $this->refs([
                    'SNI 2847:2019' => 'Persyaratan beton struktural untuk bangunan gedung',
                ]),
            ],

            // 15. U-DITCH
            'uditch' => [
                'intro' => 'U-ditch adalah saluran air dari beton pracetak (siap pakai) yang penampangnya menyerupai huruf U, sering dipakai untuk sistem drainase, saluran tepi jalan, perumahan, dan kawasan industri.',
                'stats_title' => 'Saluran beton pracetak untuk sistem drainase',
                'stats_text' => 'Puluhan pilihan ukuran, dari 300 × 200 mm sampai 1.600 × 2.000 mm, dengan panjang standar 1.200 mm.',
                'stats' => [
                    $this->stat('39', '', 'Pilihan ukuran'),
                    $this->stat('28', 'MPa', 'Mutu beton f’c'),
                    $this->stat('1.200', 'mm', 'Panjang standar (L)'),
                ],
                'tables' => [[
                    'kicker' => 'Spesifikasi',
                    'title' => 'Spesifikasi U-Ditch',
                    'intro' => 'Mutu beton f’c = 28 MPa. Dimensi dalam milimeter, berat dalam kg/pcs untuk L = 1.200.',
                    'panels' => [
                        [
                            'title' => 'Tipe 300–800 mm',
                            'columns' => ['Tipe (W × H × L)', 'W', 'H', 'W1', 't1', 't2', 'Berat (kg)'],
                            'rows' => [
                                ['300 × 200 × 1.200', '300', '200', '294', '45', '60', '131'],
                                ['300 × 300 × 1.200', '300', '300', '294', '45', '60', '159'],
                                ['300 × 400 × 1.200', '300', '400', '294', '45', '60', '187'],
                                ['300 × 500 × 1.200', '300', '500', '294', '45', '60', '215'],
                                ['400 × 300 × 1.200', '397', '300', '390', '52', '70', '216'],
                                ['400 × 400 × 1.200', '400', '400', '390', '50', '70', '247'],
                                ['400 × 500 × 1.200', '400', '500', '390', '50', '70', '278'],
                                ['400 × 600 × 1.200', '400', '600', '390', '50', '70', '310'],
                                ['500 × 300 × 1.200', '494', '300', '488', '73', '70', '284'],
                                ['500 × 400 × 1.200', '497', '400', '488', '72', '70', '327'],
                                ['500 × 500 × 1.200', '500', '500', '488', '70', '70', '369'],
                                ['500 × 600 × 1.200', '500', '600', '488', '70', '70', '413'],
                                ['500 × 700 × 1.200', '500', '700', '488', '70', '70', '457'],
                                ['600 × 400 × 1.200', '594', '400', '584', '73', '70', '352'],
                                ['600 × 500 × 1.200', '597', '500', '584', '72', '70', '396'],
                                ['600 × 600 × 1.200', '600', '600', '584', '70', '70', '438'],
                                ['600 × 700 × 1.200', '600', '700', '584', '70', '70', '483'],
                                ['600 × 800 × 1.200', '600', '800', '584', '70', '70', '527'],
                                ['800 × 600 × 1.200', '795', '600', '780', '73', '70', '488'],
                                ['800 × 700 × 1.200', '797', '700', '780', '72', '70', '532'],
                            ],
                        ],
                        [
                            'title' => 'Tipe 800–1.600 mm',
                            'columns' => ['Tipe (W × H × L)', 'W', 'H', 'W1', 't1', 't2', 'Berat (kg)'],
                            'rows' => [
                                ['800 × 800 × 1.200', '800', '800', '780', '70', '70', '574'],
                                ['800 × 1.000 × 1.200', '800', '1.000', '780', '70', '70', '664'],
                                ['800 × 1.200 × 1.200', '800', '1.200', '780', '70', '70', '754'],
                                ['1.000 × 800 × 1.200', '978', '800', '900', '101', '100', '974'],
                                ['1.000 × 1.000 × 1.200', '1.000', '1.000', '900', '90', '100', '1.089'],
                                ['1.000 × 1.200 × 1.200', '1.000', '1.200', '900', '90', '100', '1.227'],
                                ['1.000 × 1.400 × 1.200', '1.000', '1.400', '900', '90', '100', '1.365'],
                                ['1.200 × 1.000 × 1.200', '1.178', '1.000', '1.080', '106', '105', '1.266'],
                                ['1.200 × 1.200 × 1.200', '1.200', '1.200', '1.080', '95', '105', '1.386'],
                                ['1.200 × 1.400 × 1.200', '1.200', '1.400', '1.080', '95', '105', '1.536'],
                                ['1.200 × 1.600 × 1.200', '1.200', '1.600', '1.080', '95', '105', '1.686'],
                                ['1.400 × 1.200 × 1.200', '1.378', '1.200', '1.260', '121', '150', '1.877'],
                                ['1.400 × 1.400 × 1.200', '1.400', '1.400', '1.260', '110', '150', '2.015'],
                                ['1.400 × 1.600 × 1.200', '1.422', '1.600', '1.260', '99', '150', '2.141'],
                                ['1.400 × 1.800 × 1.200', '1.444', '1.800', '1.260', '88', '150', '2.253'],
                                ['1.600 × 1.400 × 1.200', '1.576', '1.400', '1.440', '132', '170', '2.431'],
                                ['1.600 × 1.600 × 1.200', '1.600', '1.600', '1.440', '120', '170', '2.578'],
                                ['1.600 × 1.800 × 1.200', '1.620', '1.800', '1.440', '110', '170', '2.720'],
                                ['1.600 × 2.000 × 1.200', '1.642', '2.000', '1.440', '99', '170', '2.845'],
                            ],
                        ],
                    ],
                ]],
                'references' => $this->refs([
                    'AASHTO-LRFD' => 'Design Code for Box Culvert',
                    'SNI 2847:2019' => 'Indonesian Standard Code for Concrete',
                ]),
            ],

                        // 16. READY MIX
            'readymix' => [
                'eyebrow' => 'Produk Beton Siap Pakai',
                'intro' => 'Ready mix adalah adukan beton siap pakai yang dicampur di batching plant menggunakan takaran komputerisasi yang akurat, lalu dikirim ke lokasi proyek menggunakan truk pengaduk. PT Semen Indogreen Sentosa (HKSIS) bergerak di industri beton siap pakai sejak 2012.',
                'stats_title' => 'Beton siap pakai untuk berbagai kebutuhan konstruksi',
                'stats_text' => 'Takaran akurat, mutu terkontrol, pengiriman ke proyek, dan beragam kebutuhan, dari beton prategang sampai perkerasan kaku.',
                'stats' => [
                    $this->stat('08', '', 'Kelas beton (A, A2, B, B2, C, D, E, P)'),
                    $this->stat('10–40', 'MPa', 'Kuat tekan silinder (fc’)'),
                    $this->stat('FS-45', '', 'Kuat lentur kelas P'),
                ],
                'tables' => [[
                    'kicker' => 'Spesifikasi produk',
                    'title' => 'Kelas dan spesifikasi beton',
                    'intro' => 'Nilai silinder, kubus, dan lentur ditulis sesuai tabel pada brosur.',
                    'columns' => ['Kelas beton', 'Silinder', 'Kubus', 'Lentur', 'Penggunaan'],
                    'rows' => [
                        ['A', 'FC’ 40', 'K-500', '–', 'Beton prategang, tiang pancang, struktur pier head'],
                        ['A2', 'FC’ 35', 'K-400', '–', 'Beton prategang, tiang pancang, struktur pier head'],
                        ['B', 'FC’ 30 (slump 12 ± 2)', 'K-350', '–', 'Kolom, balok, diafragma, borepile'],
                        ['B2', 'FC’ 30 (slump 16 ± 2)', 'K-350', '–', 'Kolom, balok, diafragma, borepile'],
                        ['C', 'FC’ 20', 'K-250', '–', 'Beton tanpa tulangan, siklop, trotoar, perumahan'],
                        ['D', 'FC’ 15', 'K-175', '–', 'Beton tanpa tulangan, siklop, trotoar, perumahan'],
                        ['E', 'FC’ 10', 'K-125', '–', 'Lantai kerja (workshop), lean concrete'],
                        ['P', '–', '–', 'FS-45', 'Perkerasan kaku (rigid pavement)'],
                    ],
                ]],
                'references' => $this->refs([
                    'SNI 2847:2019' => 'Persyaratan beton struktural untuk bangunan gedung',
                    'SNI 7656:2012' => 'Tata cara pemilihan campuran untuk beton normal, berat, dan massa',
                    'SNI 03-2847-2002 / SNI 03-6815-2002' => 'Standar acuan kuat tekan karakteristik berbasis fc’ (MPa) dengan benda uji silinder',
                ]),
            ],

            // 17. FAST TRACK SISCEPAT
            'siscepat' => [
                'eyebrow' => 'Produk Beton Siap Pakai',
                'intro' => 'Solusi beton cepat mengeras untuk proyek dengan tenggat ketat dan kebutuhan pembukaan jalur segera. Beton readymix fast-setting.',
                'stats_title' => 'Beton cepat mengeras untuk proyek dengan tenggat ketat',
                'stats_text' => 'Mencapai kuat tekan rencana dalam hitungan jam, bukan minggu, sehingga area dapat segera dibuka kembali untuk aktivitas atau lalu lintas. Aplikasi: jalan tol dan jalan raya, apron dan landasan bandara, lantai pabrik dan gudang, dudukan mesin berat, serta precast dan perbaikan struktur darurat.',
                'stats' => [
                    $this->stat('04', '', 'Varian SISCepat'),
                    $this->stat('3–72', 'jam', 'Waktu setting / open traffic'),
                    $this->stat('Sesuai desain', '', 'Target kuat tekan akhir'),
                ],
                'tables' => [
                    [
                        'kicker' => '4 varian untuk kebutuhan proyek',
                        'title' => 'Varian dan rekomendasi penggunaan',
                        'columns' => ['Tipe produk', 'Waktu setting / open traffic', 'Target kuat tekan akhir', 'Rekomendasi penggunaan'],
                        'rows' => [
                            ['SISCepat 3 Jam', '3 jam setelah pengecoran', 'Sesuai spesifikasi desain', 'Perbaikan darurat jalan tol, apron bandara, dan jalan utama kota.'],
                            ['SISCepat 8 Jam', '8 jam (cor malam, pagi siap pakai)', 'Sesuai spesifikasi desain', 'Fasilitas industri/pabrik dan area loading dock.'],
                            ['SISCepat 1 Hari', '24 jam (1 hari)', 'Sesuai spesifikasi desain', 'Jalan lingkungan, parkir komersial, dan perbaikan struktural kilat.'],
                            ['SISCepat 3 Hari', '72 jam (3 hari)', 'Sesuai spesifikasi desain', 'Gedung bertingkat (slab dan beam) untuk percepatan pembongkaran bekisting.'],
                        ],
                        'note' => 'Waktu mengacu pada data produk. Pembukaan lalu lintas mengikuti spesifikasi proyek dan hasil pengujian.',
                    ],
                    [
                        'kicker' => 'Panduan singkat pelaksanaan',
                        'title' => 'Tiga tahap pelaksanaan',
                        'columns' => ['Tahap', 'Keterangan'],
                        'rows' => [
                            ['1. Persiapan', 'Area bersih, lembap tanpa genangan, dan bekisting kokoh.'],
                            ['2. Pengecoran', 'Pengecoran dan pemadatan sesuai metode kerja.'],
                            ['3. Finishing dan curing', 'Perataan permukaan dan perawatan beton sesuai prosedur.'],
                        ],
                    ],
                ],
            ],

        ];
    }
}