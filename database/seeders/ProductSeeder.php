<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // [kategori, nama, slug, file gambar, link gdrive]
        $products = [
            // ---- READY MIX ----
            ['readymix', 'Ready Mix',           'readymix', 'Readymix.png',            'https://drive.google.com/file/d/18sPHfXJHXzmS6alG3r_HhkjJbGXvNb-X/view?usp=sharing'],
            ['readymix', 'Fast Track SISCepat', 'siscepat', 'Fast Track SIScepat.png', 'https://drive.google.com/file/d/1ao78Dzx7eaeJu7GdCpYz_M6n7KPJt-h3/view?usp=sharing'],

            // ---- PRECAST ----
            ['precast', 'PC Square Pile',                 'square',      'PC Squarepile.png',  'https://drive.google.com/file/d/1OH61HvMQqXCiQodWSXpdfH8y3cximAxN/view?usp=sharing'],
            ['precast', 'PC Spun Pile',                   'spun',        'PC-Spunpile.png',    'https://drive.google.com/file/d/1Ae0x-tV2OryaIFVMvuuVsTPkM2Akw6MS/view?usp=sharing'],
            ['precast', 'PCI Girder',                     'girder',      'PCI Girder.png',     'https://drive.google.com/file/d/1UKi97eVXvFFz90rCkF2oiiRTBi-E_vjV/view?usp=sharing'],
            ['precast', 'PC Box Girder',                  'boxgirder',   'PC-Box Girder.png',  'https://drive.google.com/file/d/1Lld1Y1uuy-4-RCPBUKip_7Ykm7ViuYNo/view?usp=sharing'],
            ['precast', 'Box Culvert',                    'boxculvert',  'Box-Culvert.png',    'https://drive.google.com/file/d/1wnlZf22a-Vs3GKehzxE996bBFbyE1WQC/view?usp=sharing'],
            ['precast', 'Corrugated Concrete Sheet Pile', 'ccsp',        'Brosur CCSP.png',    'https://drive.google.com/file/d/1k6O_wfF6TqB2teCGL66rU8TOP-C-ALQg/view?usp=sharing'],
            ['precast', 'Half Slab',                      'halfslab',    'Half Slab 1.png',    'https://drive.google.com/file/d/1_9QN5TIkBYtvuCXXrhY9VIhE3BKOyYxu/view?usp=sharing'],
            ['precast', 'Kanstin',                        'kanstin',     'Brosur-Kanstin.png', 'https://drive.google.com/file/d/1jCkx_WO-DZwud4pDbyjR73B8v1PeSuuS/view?usp=sharing'],
            ['precast', 'Full Slab',                      'fullslab',    'Full Slab 1.png',    'https://drive.google.com/file/d/1e2lheb_RSI23dE4CJn6Jp6HJkrmf_t4n/view?usp=sharing'],
            ['precast', 'Median Concrete Barrier',        'mcb',         'MCB.png',            'https://drive.google.com/file/d/1OX5ABoNRJVBDIGptkUMbQH3YKNZV1liz/view?usp=sharing'],
            ['precast', 'Paving Block',                   'pavingblock', 'Paving Block.png',   'https://drive.google.com/file/d/1xRMctkddb0K2mNxdVjQmtWWyrEGmFPvv/view?usp=sharing'],
            ['precast', 'PC U Girder',                    'ugirder',     'PCU Girder.png',     'https://drive.google.com/file/d/1U_gZ2kLXgnULwSVFnoH_CGa_U7IiDikm/view?usp=sharing'],
            ['precast', 'PC Voided Slab',                 'voidedslab',  'PC-Voided Slab.png', 'https://drive.google.com/file/d/1y9UewF2taIofYrUdPOyv5J9tcvoGJjwJ/view?usp=sharing'],
            ['precast', 'Tetrapod',                       'tetrapod',    'Tetrapod.png',       'https://drive.google.com/file/d/183hDt3wNSvBOUkdt903bSFtWmH16Toci/view?usp=sharing'],
            ['precast', 'U-Ditch',                        'uditch',      'U-Ditch.png',        'https://drive.google.com/file/d/1gky_3xyhDn_ibs4MrYHNbQHqs5pwMi9x/view?usp=sharing'],
        ];

        foreach ($products as $i => [$category, $name, $slug, $image, $driveUrl]) {
            Product::updateOrCreate(
                ['slug' => $slug],            // kunci pencarian: kalau slug sudah ada, di-update, bukan dobel
                [
                    'category'   => $category,
                    'name'       => $name,
                    'image'      => $image,
                    'drive_url'  => $driveUrl,
                    'sort_order' => $i,
                ]
            );
        }
    }
}