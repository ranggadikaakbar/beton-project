<?php

namespace App\Support;

/**
 * Helper aset situs resmi semenindogreen.co.id.
 *
 * Aturan: kalau file-nya sudah ada di public/images/site/ (hasil menjalankan
 * scripts/ambil-aset-semenindogreen.ps1), pakai yang lokal. Kalau belum ada,
 * otomatis pakai alamat aslinya, jadi halaman tidak pernah punya gambar rusak.
 */
class Site
{
    public const REMOTE = 'https://semenindogreen.co.id/storage/';
    public const WA = '6281541314515';

    public static function asset(string $file): string
    {
        if (is_file(public_path('images/site/' . $file))) {
            return asset('images/site/' . implode('/', array_map('rawurlencode', explode('/', $file))));
        }

        return self::REMOTE . implode('/', array_map('rawurlencode', explode('/', $file)));
    }

    public static function wa(string $text): string
    {
        return 'https://wa.me/' . self::WA . '?text=' . rawurlencode($text);
    }

    /** Video hero beranda. Letakkan file di public/videos/hero.mp4 */
    public static function heroVideo(): ?string
    {
        return is_file(public_path('videos/hero.mp4')) ? asset('videos/hero.mp4') : null;
    }
}
