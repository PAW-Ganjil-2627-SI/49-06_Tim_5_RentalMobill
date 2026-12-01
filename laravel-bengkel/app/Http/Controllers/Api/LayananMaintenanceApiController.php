<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LayananMaintenance;
use Illuminate\Http\Request;

class LayananMaintenanceApiController extends Controller
{
    // 1. GET - Menampilkan semua data
    public function index()
    {
        $data = LayananMaintenance::latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar data layanan maintenance',
            'data' => $data
        ], 200);
    }

    // 2. GET by ID - Menampilkan detail satu data
    public function show($id)
    {
        $item = LayananMaintenance::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail data layanan maintenance',
            'data' => $item
        ], 200);
    }

    // 3. POST - Menambah data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bengkel' => 'required|string|max:255',
            'jenis_layanan' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        $item = LayananMaintenance::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil ditambahkan',
            'data' => $item
        ], 201);
    }

    // 4. PUT - Mengubah data
    public function update(Request $request, $id)
    {
        $item = LayananMaintenance::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama_bengkel' => 'required|string|max:255',
            'jenis_layanan' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        $item->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diperbarui',
            'data' => $item
        ], 200);
    }

    // 5. DELETE - Menghapus data
    public function destroy($id)
    {
        $item = LayananMaintenance::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $item->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ], 200);
    }
}