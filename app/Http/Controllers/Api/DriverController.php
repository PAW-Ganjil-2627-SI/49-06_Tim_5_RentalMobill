<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DriverResource;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        return DriverResource::collection(Driver::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|max:100',
            'nomor_sim' => 'required|max:50',
            'status' => 'required|max:50',
            'no_telepon' => 'required|max:20',
        ]);

        return new DriverResource(Driver::create($data));
    }

    public function show(Driver $driver)
    {
        return new DriverResource($driver);
    }

    public function update(Request $request, Driver $driver)
    {
        $data = $request->validate([
            'nama' => 'required|max:100',
            'nomor_sim' => 'required|max:50',
            'status' => 'required|max:50',
            'no_telepon' => 'required|max:20',
        ]);

        $driver->update($data);
        return new DriverResource($driver);
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();
        return response()->noContent();
    }
}