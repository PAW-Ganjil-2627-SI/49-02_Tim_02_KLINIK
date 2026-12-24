<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ObatApiController;

// API utk katalog farmasi(nasywa)
Route::get('/obat', [ObatApiController::class, 'index']);
Route::get('/obat/{id}', [ObatApiController::class, 'show']);
Route::post('/obat', [ObatApiController::class, 'store']);
Route::put('/obat/{id}', [ObatApiController::class, 'update']);
Route::delete('/obat/{id}', [ObatApiController::class, 'destroy']);