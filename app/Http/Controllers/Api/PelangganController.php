<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PelangganResource;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    private function aturan()
    {
        return [
            'nama_lengkap' => 'required|max:100',
            'nik' => 'required|max:16',
            'no_hp' => 'required|max:20',
            'email' => 'nullable|email|max:100',
            'alamat' => 'required',
            'no_sim' => 'required|max:30',
        ];
    }

    public function index()
    {
        return response()->json([
            'status' => 'ok',
            'endpoint' => '/api/pelanggan',
            'data' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        return new PelangganResource(Pelanggan::create($data));
    }

    public function show(Pelanggan $pelanggan)
    {
        return new PelangganResource($pelanggan);
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $data = $request->validate($this->aturan());

        $pelanggan->update($data);

        return new PelangganResource($pelanggan);
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return response()->noContent();
    }
}