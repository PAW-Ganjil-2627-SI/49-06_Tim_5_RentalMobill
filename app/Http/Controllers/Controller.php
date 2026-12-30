<?php

namespace App\Http\Controllers;

abstract class Controller
{
 public function index()
{
    $pakets = PaketRental::with('driver')->latest('id')->get();
    $drivers = Driver::withCount('paketRentals')->orderBy('nama')->get();

    return view('...', compact('pakets', 'drivers')); 
}

public function create()
{
    $drivers = Driver::orderBy('nama')->get();
    return view('...', compact('drivers'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'driver_id' => ['nullable', 'exists:driver,id'],
    ]);

    PaketRental::create($validated);

    return redirect()->route('rental.index')->with('success', 'Paket berhasil disimpan.');
}

public function edit(PaketRental $paket) 
{
    $drivers = Driver::orderBy('nama')->get();
    return view('...', compact('paket', 'drivers'));
}

public function update(Request $request, PaketRental $paket)
{
    $validated = $request->validate([
        'driver_id' => ['nullable', 'exists:driver,id'],
    ]);

    $paket->update($validated);

    return redirect()->route('rental.index')->with('success', 'Paket berhasil diperbarui.');
}
}
