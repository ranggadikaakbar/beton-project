<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function precast()
    {
        $products = Product::where('category', 'precast')->orderBy('sort_order')->get();
        return view('index', compact('products'));
    }

    public function precastPilih()
    {
        $products = Product::where('category', 'precast')->orderBy('sort_order')->get();
        return view('precast-pilih', compact('products'));
    }

    public function readymix()
    {
        $products = Product::where('category', 'readymix')->orderBy('sort_order')->get();
        return view('readymix', compact('products'));
    }

    public function showPrecast($slug)
    {
        return $this->detailPage('precast', $slug);
    }

    public function showReadymix($slug)
    {
        return $this->detailPage('readymix', $slug);
    }

    // Satu fungsi dipakai dua kategori, supaya tidak menulis kode yang sama dua kali.
    private function detailPage(string $category, string $slug)
    {
        $product = Product::where('category', $category)
            ->where('slug', $slug)
            ->firstOrFail();

        // Produk lain dari kelompok yang sama; kalau kurang dari 3, dilengkapi produk lain sekategori.
        $related = Product::where('category', $category)
            ->where('id', '!=', $product->id)
            ->where('group', $product->group)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        if ($related->count() < 3) {
            $more = Product::where('category', $category)
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->orderBy('sort_order')
                ->limit(3 - $related->count())
                ->get();

            $related = $related->concat($more);
        }

        return view('product-detail', compact('product', 'related'));
    }
}