<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama (Welcome)
Route::get('/', function () {
    return view('welcome');
});

// Route Resource (Otomatis mencakup index, create, store, show, edit, update, destroy)
Route::resource('products', ProductController::class);
Route::resource('mahasiswas', MahasiswaController::class);

// Route Manual untuk Formulir Kontak
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');