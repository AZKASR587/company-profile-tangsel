<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tpu;
use App\Http\Controllers\TpuController;

// Menu 1: Beranda
Route::get('/', function () {
    return view('home');
});

// Menu 2: Profil Dinas
Route::get('/profil', function () {
    return view('profil');
});

// Menu 3: Data TPU (Object Utama) - Menggunakan Controller
Route::get('/tpu', [TpuController::class, 'index']);

// Menu Tambahan: Detail TPU berdasarkan ID
Route::get('/tpu/{id}', [TpuController::class, 'show'])->name('tpu.show');

// Menu 4: Kontak
Route::get('/kontak', function () {
    return view('kontak');
});