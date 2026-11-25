<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $precast = Product::where('category', 'precast')->orderBy('sort_order')->get();
        $readymix = Product::where('category', 'readymix')->orderBy('sort_order')->get();

        return view('home', compact('precast', 'readymix'));
    }
}
