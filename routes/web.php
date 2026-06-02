<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;

// Halaman Utama (Welcome)
Route::get('/', function () {
    return view('welcome');
});

// Route Resource untuk Produk (Menghasilkan nama rute: products.index, products.create, dll)
Route::resource('products', ProductController::class);

// Route Resource untuk Mahasiswa (Menghasilkan nama rute: mahasiswas.index, mahasiswas.create, dll)
Route::resource('mahasiswas', MahasiswaController::class);