<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DokterRequest;
use App\Models\Dokter;
use Illuminate\Database\QueryException;

class DokterApiController extends Controller
{
    public function index()
    {
        return response()->json(Dokter::orderBy('id_dokter')->get());
    }

    public function show(Dokter $dokter)
    {
        return response()->json($dokter);
    }

    public function store(DokterRequest $request)
    {
        $dokter = Dokter::create($request->validated());

        return response()->json($dokter, 201);
    }

    public function update(DokterRequest $request, Dokter $dokter)
    {
        $dokter->update($request->validated());

        return response()->json($dokter);
    }

    public function destroy(Dokter $dokter)
    {
        try {
            $dokter->delete();
        } catch (QueryException $e) {
            return response()->json(['message' => 'Data gagal dihapus.'], 409);
        }

        return response()->json(['message' => 'Data dokter berhasil dihapus.']);
    }
}