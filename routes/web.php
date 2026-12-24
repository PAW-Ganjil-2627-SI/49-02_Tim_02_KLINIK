
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::redirect('/', '/dokter');

// Login dan register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Modul Ruangan Poliklinik
Route::resource('ruangan', RuanganController::class)
    ->except('show')
    ->parameters(['ruangan' => 'ruangan']);

// Modul Dokter dan Katalog Farmasi
Route::middleware('auth')->group(function () {
    Route::resource('dokter', DokterController::class)->only('index');

    Route::resource('obat', ObatController::class)->except('show');
});

// Khusus admin untuk mengelola data dokter
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('dokter', DokterController::class)
        ->except(['index', 'show']);
});
