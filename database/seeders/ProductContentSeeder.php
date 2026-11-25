<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Isi halaman detail produk versi "branding".
 *
 * Sengaja TIDAK memuat tabel teknis (momen retak, momen ultimit, kapasitas tekan/tarik, dst).
 * Angka teknis lengkap hanya ada di brosur / datasheet yang diminta lewat tim sales.
 *
 * Jalankan:  php artisan db:seed --class=ProductContentSeeder
 */
class ProductContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->data() as $slug => $content) {
            $product = Product::where('slug', $slug)->first();

            if (! $product) {
                $this->command->warn("Slug tidak ditemukan: {$slug}");
                continue;
            }

            $product->group = $content['group'] ?? null;
            unset($content['group']);
            $product->detail = $content;      // menimpa isi lama (tabel & statistik tidak dipakai lagi)
            $product->save();

            $this->command->info("{$slug} ok");
        }
    }

    private function b(string $title, string $text): array
    {
        return ['title' => $title, 'text' => $text];
    }

    private function bridge(): array
    {
        return ['SNI 6880', 'SNI T-12', 'SNI 1725', 'PCI 7th Edition', 'AASHTO-LRFD'];
    }

    private function data(): array
    {
        return [

            'square' => [
                'group' => 'fondasi',
                'tagline' => 'Fondasi kokoh, dibuat dengan presisi.',
                'intro' => 'Minipile / Square Pile pracetak yang diproduksi dengan teknologi modern dan kontrol mutu yang ketat, untuk kekuatan, presisi, dan daya tahan yang bisa Anda andalkan di setiap titik fondasi.',
                'benefits' => [
                    $this->b('Presisi dari pabrik', 'Dicetak dengan kontrol mutu ketat sehingga bentuk dan kualitasnya konsisten dari tiang ke tiang.'),
                    $this->b('Pilihan kelas fleksibel', 'Tersedia beberapa kelas untuk menyesuaikan kebutuhan beban dan kondisi tanah proyek Anda.'),
                    $this->b('Siap dipancang', 'Produk pracetak membuat pekerjaan di lapangan lebih ringkas dan terjadwal.'),
                ],
                'applications' => ['Bangunan bertingkat', 'Jembatan dan overpass', 'Pondasi mesin berat', 'Struktur industri', 'Dermaga dan pelabuhan'],
                'highlights' => ['Berbagai ukuran penampang', 'Kelas A sampai D', 'Panjang menyesuaikan proyek'],
                'standards' => [],
            ],

            'spun' => [
                'group' => 'fondasi',
                'tagline' => 'Fondasi prategang untuk beban yang menuntut.',
                'intro' => 'Tiang pancang beton prategang berpenampang bulat berongga untuk fondasi proyek, dengan pilihan kelas yang lengkap dan mengacu pada standar nasional terbaru.',
                'benefits' => [
                    $this->b('Prategang berkualitas', 'Beton mutu tinggi dengan sistem prategang untuk fondasi yang andal.'),
                    $this->b('Kelas yang lengkap', 'Pilihan kelas dan konfigurasi tiang untuk berbagai kebutuhan desain.'),
                    $this->b('Mengacu standar terbaru', 'Spesifikasi mengacu pada SNI 9156:2023.'),
                ],
                'applications' => ['Gedung bertingkat', 'Jembatan dan jalan layang', 'Pelabuhan dan dermaga', 'Kawasan industri'],
                'highlights' => ['Beberapa pilihan diameter', 'Kelas A1 sampai C'],
                'standards' => ['SNI 6880', 'SNI 2847', 'SNI 9156', 'ACI 543R'],
            ],

            'girder' => [
                'group' => 'jembatan',
                'tagline' => 'Bentang panjang, pemasangan lebih cepat.',
                'intro' => 'Struktur beton pracetak prategang untuk jembatan dan infrastruktur modern. Kualitas yang kuat, presisi, dan tahan lama untuk pembangunan yang lebih cepat, efisien, dan berkelanjutan.',
                'benefits' => [
                    $this->b('Konstruksi lebih cepat', 'Dibuat di pabrik sehingga pekerjaan di lokasi jadi lebih singkat dan terkontrol.'),
                    $this->b('Presisi dan tahan lama', 'Mutu beton prategang yang terjaga untuk umur layan panjang.'),
                    $this->b('Pilihan profil dan bentang', 'Disesuaikan dengan kebutuhan desain jembatan Anda.'),
                ],
                'applications' => ['Jembatan', 'Flyover dan overpass', 'Jalan tol', 'Infrastruktur transportasi'],
                'highlights' => ['Beberapa pilihan profil', 'Bentang menyesuaikan desain'],
                'standards' => $this->bridge(),
            ],

            'boxgirder' => [
                'group' => 'jembatan',
                'tagline' => 'Segmental, ringan, tahan puntir.',
                'intro' => 'Solusi beton pracetak segmental untuk jembatan bentang panjang. Balok berbentuk kotak berongga yang dibuat dari segmen pracetak, lalu dirakit di lokasi proyek.',
                'benefits' => [
                    $this->b('Lebih ringan', 'Rongga di dalam penampang mengurangi berat struktur.'),
                    $this->b('Tahan puntir', 'Kekuatan torsi yang cocok untuk jembatan melengkung.'),
                    $this->b('Mudah dirakit', 'Sistem segmental memudahkan pengiriman dan pemasangan di lokasi.'),
                ],
                'applications' => ['Jembatan bentang panjang', 'Jembatan melengkung', 'Jalan layang'],
                'highlights' => ['Sistem segmental'],
                'standards' => $this->bridge(),
            ],

            'boxculvert' => [
                'group' => 'drainase',
                'tagline' => 'Saluran kuat yang tahan beban kendaraan.',
                'intro' => 'Box Culvert digunakan sebagai saluran perlintasan di jalan, terowongan air, serta saluran drainase tepi jalan. Mampu menerima beban vertikal seperti beban kendaraan.',
                'benefits' => [
                    $this->b('Tahan beban lalu lintas', 'Dirancang untuk menerima beban vertikal kendaraan di atasnya.'),
                    $this->b('Banyak pilihan tipe', 'Dari saluran kecil hingga kebutuhan debit besar.'),
                    $this->b('Pasang lebih cepat', 'Komponen pracetak yang siap dirangkai di lokasi.'),
                ],
                'applications' => ['Perlintasan jalan', 'Terowongan air', 'Drainase tepi jalan'],
                'highlights' => ['Belasan pilihan tipe'],
                'standards' => ['AASHTO-LRFD', 'SNI 2847:2019'],
            ],

            'ccsp' => [
                'group' => 'pantai',
                'tagline' => 'Dinding penahan tanah dan air yang kokoh.',
                'intro' => 'CCSP (Corrugated Concrete Sheet Pile) adalah dinding pracetak vertikal bergelombang dari beton pratekan untuk menahan tekanan tanah dan air.',
                'benefits' => [
                    $this->b('Profil bergelombang', 'Bentuk bergelombang membantu kinerja menahan tekanan tanah dan air.'),
                    $this->b('Beton pratekan', 'Kekuatan terjaga untuk struktur permanen.'),
                    $this->b('Pilihan tipe dan kelas', 'Disesuaikan dengan kedalaman dan kebutuhan proyek.'),
                ],
                'applications' => ['Dinding dermaga', 'Tanggul dan revetment', 'Penahan tanah', 'Kawasan pesisir'],
                'highlights' => ['Beberapa tipe profil', 'Kelas A dan B'],
                'standards' => ['SNI 6880', 'ACI 543R', 'JIS A 5325-1981', 'SNI 2847', 'SNI 9175'],
            ],

            'halfslab' => [
                'group' => 'lantai',
                'tagline' => 'Pelat lantai setengah pracetak, kerja lapangan lebih ringkas.',
                'intro' => 'Sistem pelat lantai beton setengah pracetak: bagian bawah dicetak lebih dulu di pabrik, sedangkan bagian atas dicor langsung di lokasi proyek.',
                'benefits' => [
                    $this->b('Bekisting lebih sedikit', 'Bagian bawah pracetak berfungsi sebagai alas pengecoran.'),
                    $this->b('Pekerjaan lebih cepat', 'Pemasangan di lokasi lebih singkat dibanding cor penuh.'),
                    $this->b('Menyatu dengan struktur', 'Lapisan cor di atas membuat pelat bekerja sebagai satu kesatuan.'),
                ],
                'applications' => ['Pelat lantai gedung', 'Pelat jembatan', 'Struktur infrastruktur'],
                'highlights' => ['Beberapa tipe pelat'],
                'standards' => $this->bridge(),
            ],

            'fullslab' => [
                'group' => 'lantai',
                'tagline' => 'Pelat beton utuh, langsung pasang.',
                'intro' => 'Pelat lantai atau jembatan dari beton pracetak yang dicetak di pabrik dengan ketebalan utuh sesuai perencanaan, lalu dipasang langsung di lokasi proyek.',
                'benefits' => [
                    $this->b('Tanpa pengecoran ulang', 'Ketebalan sudah utuh sejak dari pabrik.'),
                    $this->b('Waktu pasang singkat', 'Mempercepat jadwal pekerjaan lantai dan jembatan.'),
                    $this->b('Kualitas terkontrol', 'Diproduksi di lingkungan pabrik dengan mutu terjaga.'),
                ],
                'applications' => ['Lantai jembatan', 'Pelat infrastruktur', 'Bangunan modern'],
                'highlights' => ['Beberapa tipe pelat'],
                'standards' => $this->bridge(),
            ],

            'kanstin' => [
                'group' => 'jalan',
                'tagline' => 'Tepi jalan yang rapi dan tertata.',
                'intro' => 'Kanstin (kereb) adalah beton pracetak yang berfungsi sebagai pembatas, pengunci, sekaligus peninggi tepi jalan terhadap area lain seperti trotoar, taman, atau median.',
                'benefits' => [
                    $this->b('Tampilan rapi', 'Bentuk seragam menghasilkan garis tepi jalan yang tertata.'),
                    $this->b('Beberapa jenis', 'Pilihan jenis untuk kebutuhan jalan, trotoar, dan median.'),
                    $this->b('Awet', 'Beton mutu terkontrol untuk penggunaan jangka panjang.'),
                ],
                'applications' => ['Tepi jalan raya', 'Trotoar', 'Taman dan median', 'Kawasan perumahan'],
                'highlights' => ['Empat jenis kanstin'],
                'standards' => ['SNI 2442:2020'],
            ],

            'mcb' => [
                'group' => 'jalan',
                'tagline' => 'Pembatas jalan untuk lalu lintas yang lebih aman.',
                'intro' => 'Median Concrete Barrier (MCB) adalah balok pembatas jalan dari beton pracetak yang dirancang untuk mengatur lalu lintas dan meningkatkan keamanan jalan raya.',
                'benefits' => [
                    $this->b('Mencegah tabrakan', 'Memisahkan arus lawan arah dengan tegas.'),
                    $this->b('Melindungi area kerja', 'Memproteksi area konstruksi di tepi lalu lintas.'),
                    $this->b('Kokoh menahan benturan', 'Dirancang untuk menahan benturan ekstrem.'),
                ],
                'applications' => ['Jalan tol', 'Area proyek jalan', 'Jalur khusus', 'Daerah rawan longsor'],
                'highlights' => ['Mudah dipindahkan'],
                'standards' => ['SNI 2847', 'SNI 1725'],
            ],

            'pavingblock' => [
                'group' => 'jalan',
                'tagline' => 'Permukaan keras yang rapi dan estetis.',
                'intro' => 'Paving block adalah beton pracetak berbentuk balok kecil yang disusun untuk membentuk lapisan jalan atau lantai keras non-aspal yang rapi dan menarik.',
                'benefits' => [
                    $this->b('Estetis', 'Pola susunan membuat area tampak tertata.'),
                    $this->b('Resapan air', 'Membantu air meresap ke dalam tanah.'),
                    $this->b('Kuat menahan beban', 'Pilihan mutu untuk pejalan kaki hingga kendaraan.'),
                ],
                'applications' => ['Halaman dan taman', 'Jalan lingkungan', 'Area parkir', 'Kawasan industri'],
                'highlights' => ['Berbagai bentuk dan mutu'],
                'standards' => ['SNI 03-0691-1996', 'SNI 9365:2025'],
            ],

            'ugirder' => [
                'group' => 'jembatan',
                'tagline' => 'Profil U untuk jembatan modern.',
                'intro' => 'PCU Girder menghadirkan kualitas beton pracetak yang kuat, presisi, dan tahan lama untuk mendukung pembangunan infrastruktur yang cepat, efisien, dan berkelanjutan.',
                'benefits' => [
                    $this->b('Profil U efisien', 'Penampang U yang efisien untuk struktur jembatan dan layang.'),
                    $this->b('Presisi pabrik', 'Mutu beton terkontrol dan seragam.'),
                    $this->b('Pilihan tinggi profil', 'Disesuaikan dengan kebutuhan bentang.'),
                ],
                'applications' => ['Jembatan', 'Jalan layang', 'Jalur transportasi perkotaan'],
                'highlights' => ['Empat pilihan profil'],
                'standards' => $this->bridge(),
            ],

            'voidedslab' => [
                'group' => 'jembatan',
                'tagline' => 'Lebih ringan tanpa mengurangi kekuatan.',
                'intro' => 'Voided slab adalah pelat beton pracetak dengan rongga di bagian dalam untuk mengurangi berat sendiri struktur tanpa mengurangi kekuatan atau kinerjanya.',
                'benefits' => [
                    $this->b('Berat lebih ringan', 'Rongga mengurangi beban struktur.'),
                    $this->b('Kinerja tetap terjaga', 'Kekuatan struktur tidak dikorbankan.'),
                    $this->b('Pilihan tipe dan bentang', 'Disesuaikan dengan kebutuhan jembatan.'),
                ],
                'applications' => ['Jembatan bentang pendek hingga menengah', 'Jalan layang', 'Struktur infrastruktur'],
                'highlights' => ['Empat pilihan tipe'],
                'standards' => $this->bridge(),
            ],

            'tetrapod' => [
                'group' => 'pantai',
                'tagline' => 'Empat kaki yang saling mengunci, pantai terlindungi.',
                'intro' => 'Tetrapod adalah pemecah ombak beton yang melindungi garis pantai dari erosi dan abrasi. Bentuk empat kaki yang saling mengunci menjaganya tetap stabil meski diterjang cuaca ekstrem.',
                'benefits' => [
                    $this->b('Saling mengunci', 'Susunan yang rapat membuat struktur tetap stabil.'),
                    $this->b('Tahan gelombang besar', 'Dirancang menghadapi ombak dan cuaca ekstrem.'),
                    $this->b('Banyak ukuran', 'Dari ukuran kecil hingga besar sesuai kebutuhan pantai.'),
                ],
                'applications' => ['Pemecah gelombang', 'Perlindungan garis pantai', 'Jetty dan pelabuhan'],
                'highlights' => ['Enam pilihan tipe'],
                'standards' => ['SNI 2847:2019'],
            ],

            'uditch' => [
                'group' => 'drainase',
                'tagline' => 'Saluran drainase siap pasang.',
                'intro' => 'U-ditch adalah saluran air beton pracetak berpenampang U yang banyak dipakai untuk sistem drainase, saluran tepi jalan, perumahan, dan kawasan industri.',
                'benefits' => [
                    $this->b('Cepat dipasang', 'Komponen siap pakai, tanpa menunggu pengecoran.'),
                    $this->b('Banyak pilihan ukuran', 'Dari saluran kecil hingga besar.'),
                    $this->b('Hasil rapi', 'Ukuran seragam membuat saluran lurus dan tertata.'),
                ],
                'applications' => ['Saluran tepi jalan', 'Perumahan', 'Kawasan industri', 'Sistem drainase kota'],
                'highlights' => ['Puluhan pilihan ukuran'],
                'standards' => ['AASHTO-LRFD', 'SNI 2847:2019'],
            ],

            'readymix' => [
                'group' => null,
                'tagline' => 'Beton siap pakai, tiba segar di proyek Anda.',
                'intro' => 'Adukan beton siap pakai yang dicampur di batching plant dengan takaran komputerisasi yang akurat, lalu dikirim ke lokasi proyek menggunakan truk pengaduk.',
                'benefits' => [
                    $this->b('Takaran akurat', 'Campuran dikontrol komputer untuk hasil yang konsisten.'),
                    $this->b('Mutu terkontrol', 'Pilihan kelas beton untuk berbagai kebutuhan konstruksi.'),
                    $this->b('Dikirim ke lokasi', 'Beton tiba dalam kondisi segar, siap dicor.'),
                ],
                'applications' => ['Gedung dan struktur', 'Rigid pavement', 'Cement treated base', 'Beton prategang'],
                'highlights' => ['Pilihan kelas beton lengkap'],
                'standards' => ['SNI 2847:2019', 'SNI 7656:2012'],
            ],

            'siscepat' => [
                'group' => null,
                'tagline' => 'Cepat mengeras, jalur cepat dibuka.',
                'intro' => 'Solusi beton cepat mengeras untuk proyek dengan tenggat ketat dan kebutuhan pembukaan jalur segera. Beton readymix fast-setting.',
                'benefits' => [
                    $this->b('Kuat dalam hitungan jam', 'Mencapai kuat tekan rencana jauh lebih cepat.'),
                    $this->b('Area segera dibuka', 'Aktivitas atau lalu lintas dapat segera kembali berjalan.'),
                    $this->b('Cocok untuk tenggat ketat', 'Menghemat waktu pada proyek yang dikejar jadwal.'),
                ],
                'applications' => ['Jalan tol dan jalan raya', 'Apron dan landasan bandara', 'Lantai pabrik dan gudang', 'Dudukan mesin berat', 'Perbaikan struktur darurat'],
                'highlights' => ['Beton fast-setting'],
                'standards' => [],
            ],
        ];
    }
}
