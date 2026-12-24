<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\Request;

class ObatApiController extends Controller
{
    // get: utk menampilkan semua obat
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data obat berhasil ditampilkan',
            'data' => Obat::all()
        ], 200);
    }

    // get: utk menampilkan detail obat
    public function show($id)
    {
        $obat = Obat::find($id);

        if (!$obat) {
            return response()->json([
                'success' => false,
                'message' => 'Data obat tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $obat
        ], 200);
    }

    // post: utk nambah obat
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'sediaan' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'pabrikan' => 'required|string|max:255'
        ]);

        $obat = Obat::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Obat berhasil ditambahkan',
            'data' => $obat
        ], 201);
    }

    // put: utk ubah data obat
    public function update(Request $request, $id)
    {
        $obat = Obat::find($id);

        if (!$obat) {
            return response()->json([
                'success' => false,
                'message' => 'Data obat tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'sediaan' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'pabrikan' => 'required|string|max:255'
        ]);

        $obat->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Obat berhasil diperbarui',
            'data' => $obat
        ], 200);
    }

    // delete: hapus obat
    public function destroy($id)
    {
        $obat = Obat::find($id);

        if (!$obat) {
            return response()->json([
                'success' => false,
                'message' => 'Data obat tidak ditemukan'
            ], 404);
        }

        $obat->delete();

        return response()->json([
            'success' => true,
            'message' => 'Obat berhasil dihapus'
        ], 200);
    }
}
