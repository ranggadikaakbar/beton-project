<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/precast', [ProductController::class, 'precast'])->name('precast');
Route::get('/precast/pilih', [ProductController::class, 'precastPilih'])->name('precast.pilih');
Route::get('/precast/{slug}', [ProductController::class, 'showPrecast'])->name('precast.show');

Route::get('/readymix', [ProductController::class, 'readymix'])->name('readymix');
Route::get('/readymix/{slug}', [ProductController::class, 'showReadymix'])->name('readymix.show');
