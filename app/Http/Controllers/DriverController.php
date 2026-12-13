<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    // Menampilkan daftar driver
    public function index()
    {
        $drivers = Driver::all();
        return view('drivers.index', compact('drivers'));
    }

    // Menampilkan form tambah driver
    public function create()
    {
        return view('drivers.create');
    }

    // Menyimpan data driver baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nomor_sim' => 'required',
            'status' => 'required',
            'no_telepon' => 'required',
        ]);

        Driver::create($request->all());

        return redirect()->route('drivers.index')->with('success', 'Data driver berhasil ditambahkan!');
    }

    // Menampilkan form edit driver
    public function edit($id)
    {
        $driver = Driver::findOrFail($id);
        return view('drivers.edit', compact('driver'));
    }

    // Memperbarui data driver
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nomor_sim' => 'required',
            'status' => 'required',
            'no_telepon' => 'required',
        ]);

        $driver = Driver::findOrFail($id);
        $driver->update($request->all());

        return redirect()->route('drivers.index')->with('success', 'Data driver berhasil diperbarui!');
    }

    // Menghapus data driver
    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->delete();

        return redirect()->route('drivers.index')->with('success', 'Data driver berhasil dihapus!');
    }
}