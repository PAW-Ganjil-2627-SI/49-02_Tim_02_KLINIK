<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganApiController extends Controller
{
    // get: menampilkan semua ruangan beserta inventarisnya
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data ruangan berhasil ditampilkan',
            'data' => Ruangan::with('inventaris')->orderBy('id')->get()
        ], 200);
    }

    // get: detail satu ruangan
    public function show($id)
    {
        $ruangan = Ruangan::with('inventaris')->find($id);

        if (!$ruangan) {
            return response()->json([
                'success' => false,
                'message' => 'Data ruangan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $ruangan
        ], 200);
    }

    // post: tambah ruangan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruangan'  => 'required|string|max:100',
            'jenis_poli'    => 'required|in:Poli Gigi,Poli Umum,Poli Anak,Poli Penyakit Dalam',
            'lokasi_gedung' => 'required|string|max:100',
            'lantai'        => 'required|string|max:50',
            'status'        => 'required|in:Aktif,Perawatan,Tidak Aktif',
        ]);

        $ruangan = Ruangan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil ditambahkan',
            'data' => $ruangan
        ], 201);
    }

    // put: ubah ruangan
    public function update(Request $request, $id)
    {
        $ruangan = Ruangan::find($id);

        if (!$ruangan) {
            return response()->json([
                'success' => false,
                'message' => 'Data ruangan tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama_ruangan'  => 'required|string|max:100',
            'jenis_poli'    => 'required|in:Poli Gigi,Poli Umum,Poli Anak,Poli Penyakit Dalam',
            'lokasi_gedung' => 'required|string|max:100',
            'lantai'        => 'required|string|max:50',
            'status'        => 'required|in:Aktif,Perawatan,Tidak Aktif',
        ]);

        $ruangan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil diperbarui',
            'data' => $ruangan
        ], 200);
    }

    // delete: hapus ruangan
    public function destroy($id)
    {
        $ruangan = Ruangan::find($id);

        if (!$ruangan) {
            return response()->json([
                'success' => false,
                'message' => 'Data ruangan tidak ditemukan'
            ], 404);
        }

        $ruangan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil dihapus'
        ], 200);
    }
}
