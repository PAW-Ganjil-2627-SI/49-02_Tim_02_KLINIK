<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ObatApiController;
use App\Http\Controllers\Api\RuanganApiController;
use App\Http\Controllers\Api\DokterApiController;

// API utk katalog farmasi(nasywa)
Route::get('/obat', [ObatApiController::class, 'index']);
Route::get('/obat/{id}', [ObatApiController::class, 'show']);
Route::post('/obat', [ObatApiController::class, 'store']);
Route::put('/obat/{id}', [ObatApiController::class, 'update']);
Route::delete('/obat/{id}', [ObatApiController::class, 'destroy']);

// API utk modul ruangan(balin)
Route::get('/ruangan', [RuanganApiController::class, 'index']);
Route::get('/ruangan/{id}', [RuanganApiController::class, 'show']);
Route::post('/ruangan', [RuanganApiController::class, 'store']);
Route::put('/ruangan/{id}', [RuanganApiController::class, 'update']);
Route::delete('/ruangan/{id}', [RuanganApiController::class, 'destroy']);

// API utk modul dokter dan medis(moza)
Route::get('/dokter', [DokterApiController::class, 'index']);
Route::get('/dokter/{dokter}', [DokterApiController::class, 'show']);
Route::post('/dokter', [DokterApiController::class, 'store']);
Route::put('/dokter/{dokter}', [DokterApiController::class, 'update']);
Route::delete('/dokter/{dokter}', [DokterApiController::class, 'destroy']);