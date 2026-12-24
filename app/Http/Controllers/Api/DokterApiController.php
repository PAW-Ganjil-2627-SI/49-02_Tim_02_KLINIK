<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dokter;

class DokterApiController extends Controller
{
    public function index()
    {
        return response()->json(Dokter::all());
    }

    public function show($id)
    {
        return response()->json(Dokter::findOrFail($id));
    }
}