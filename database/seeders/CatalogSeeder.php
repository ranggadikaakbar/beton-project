<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\Standard;
use Illuminate\Database\Seeder;

/**
 * Mengisi tabel relasional dari data yang SUDAH ADA di products (kolom category, group, detail JSON).
 * Tidak perlu mengetik ulang isi seeder lama. Aman dijalankan berulang.
 *
 * Jalankan:  php artisan db:seed --class=CatalogSeeder
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [];
        foreach ([['readymix', 'Ready Mix'], ['precast', 'Precast']] as $i => [$slug, $nama]) {
            $kategori[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $nama, 'sort_order' => $i]
            );
        }

        // Kelompok aplikasi hanya ada di precast
        $kelompok = [];
        $daftarKelompok = [
            ['fondasi', 'Fondasi'], ['jembatan', 'Jembatan'], ['jalan', 'Jalan'],
            ['drainase', 'Drainase'], ['lantai', 'Pelat Lantai'], ['pantai', 'Pelindung Pantai'],
        ];
        foreach ($daftarKelompok as $i => [$slug, $nama]) {
            $kelompok[$slug] = ProductGroup::updateOrCreate(
                ['category_id' => $kategori['precast']->id, 'slug' => $slug],
                ['name' => $nama, 'sort_order' => $i]
            );
        }

        foreach (Product::all() as $product) {
            $d = $product->detail ?? [];

            $product->category_id = $kategori[$product->category]->id;
            $product->product_group_id = $product->group ? ($kelompok[$product->group]->id ?? null) : null;
            $product->tagline = $d['tagline'] ?? null;
            $product->intro = $d['intro'] ?? null;
            $product->save();

            // Hapus lalu isi ulang, supaya seeder bisa dijalankan berkali-kali tanpa dobel
            $product->benefits()->delete();
            foreach ($d['benefits'] ?? [] as $i => $b) {
                $product->benefits()->create(['title' => $b['title'], 'text' => $b['text'], 'sort_order' => $i]);
            }

            $product->applications()->delete();
            foreach ($d['applications'] ?? [] as $i => $nama) {
                $product->applications()->create(['name' => $nama, 'sort_order' => $i]);
            }

            $product->highlights()->delete();
            foreach ($d['highlights'] ?? [] as $i => $teks) {
                $product->highlights()->create(['text' => $teks, 'sort_order' => $i]);
            }

            $standarIds = [];
            foreach ($d['standards'] ?? [] as $kode) {
                $standarIds[] = Standard::firstOrCreate(['code' => $kode])->id;
            }
            $product->standards()->sync($standarIds);

            $this->command->info("{$product->slug} ok");
        }
    }
}
