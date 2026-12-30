<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\PaketRental;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::with('paketRentals')->orderBy('id')->get();
        $paketCounts = PaketRental::withCount('drivers')
            ->orderBy('drivers_count', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('drivers.index', compact('drivers', 'paketCounts'));
    }

    public function create()
    {
        $pakets = PaketRental::orderBy('id')->get();

        return view('drivers.create', compact('pakets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_sim' => 'required|string|max:100',
            'status' => 'required|string|max:50',
            'no_telepon' => 'required|string|max:30',
            'paket_ids' => 'nullable|array',
            'paket_ids.*' => 'exists:paket_rental,id',
        ]);

        $driverData = collect($validated)->except('paket_ids')->all();
        $driver = Driver::create($driverData);
        $driver->paketRentals()->sync($request->input('paket_ids', []));

        return redirect()->route('drivers.index')
            ->with('success', 'Data driver berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $driver = Driver::with('paketRentals')->findOrFail($id);
        $pakets = PaketRental::orderBy('id')->get();
        $selectedPaketIds = $driver->paketRentals->pluck('id')->all();

        return view('drivers.edit', compact('driver', 'pakets', 'selectedPaketIds'));
    }

    public function update(Request $request, $id)
    {
        $driver = Driver::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_sim' => 'required|string|max:100',
            'status' => 'required|string|max:50',
            'no_telepon' => 'required|string|max:30',
            'paket_ids' => 'nullable|array',
            'paket_ids.*' => 'exists:paket_rental,id',
        ]);

        $driverData = collect($validated)->except('paket_ids')->all();
        $driver->update($driverData);
        $driver->paketRentals()->sync($request->input('paket_ids', []));

        return redirect()->route('drivers.index')
            ->with('success', 'Data driver berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->paketRentals()->detach();
        $driver->delete();

        return redirect()->route('drivers.index')
            ->with('success', 'Data driver berhasil dihapus.');
    }
}