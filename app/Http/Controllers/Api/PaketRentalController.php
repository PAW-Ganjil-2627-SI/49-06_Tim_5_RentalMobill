<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaketRentalResource;
use App\Models\PaketRental;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class PaketRentalController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        return PaketRentalResource::collection(PaketRental::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|max:100',
            'deskripsi' => 'nullable|max:255',
            'harga_per_hari' => 'required|numeric',
            'biaya_driver' => 'nullable|numeric',
            'ketentuan' => 'nullable|max:255',
        ]);

        $paket = PaketRental::create($validated);
        return new PaketRentalResource($paket);
    }

    public function show(PaketRental $paketRental)
    {
        return new PaketRentalResource($paketRental);
    }

    public function update(Request $request, PaketRental $paketRental)
    {
        $this->authorize('update', $paketRental);

        $validated = $request->validate([
            'nama_paket' => 'required|max:100',
            'deskripsi' => 'nullable|max:255',
            'harga_per_hari' => 'required|numeric',
            'biaya_driver' => 'nullable|numeric',
            'ketentuan' => 'nullable|max:255',
        ]);

        $paketRental->update($validated);
        return new PaketRentalResource($paketRental);
    }

    public function destroy(PaketRental $paketRental)
    {
        $this->authorize('delete', $paketRental);

        $paketRental->delete();
        return response()->noContent();
    }
}