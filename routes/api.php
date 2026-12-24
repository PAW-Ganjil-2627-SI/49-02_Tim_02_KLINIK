<?php

use App\Http\Controllers\Api\DokterApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/dokter', [DokterApiController::class, 'index']);
Route::get('/dokter/{id}', [DokterApiController::class, 'show']);