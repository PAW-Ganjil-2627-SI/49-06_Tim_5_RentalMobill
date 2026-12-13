
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\LayananMaintenanceController;


// Jika mengakses path /, arahkan ke /register
Route::get('/', function () {
    return redirect()->route('register');
});

// Register
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Tes koneksi database
Route::get('/tes-koneksi', function () {
    try {
        DB::connection()->getPdo();
        return "DB berhasil connect!";
    } catch (\Exception $e) {
        return "DB gagal connect: " . $e->getMessage();
    }
})->withoutMiddleware('web');

// Route yang hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {

    // Halaman Home
    Route::get('/home', function () {
        return view('welcome');
    })->name('home');

    // Detail mobil
    Route::get('/detail-mobil', function () {
        return view('detailMobil');
    })->name('mobil.detail');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ==========================================
    // MODUL PELANGGAN
    // ==========================================

    Route::middleware(['role:admin,petugas'])->group(function () {

        Route::get('/pelanggan', [PelangganController::class, 'index'])
            ->name('pelanggan.index');

        Route::get('/pelanggan/create', [PelangganController::class, 'create'])
            ->name('pelanggan.create');

        Route::post('/pelanggan', [PelangganController::class, 'store'])
            ->name('pelanggan.store');

        Route::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'])
            ->name('pelanggan.edit');

        Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])
            ->name('pelanggan.update');
    });

    Route::middleware(['role:admin'])->group(function () {

        Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])
            ->name('pelanggan.destroy');
    });


    // ==========================================
    // MODUL PAKET RENTAL
    // ==========================================

    Route::middleware(['role:admin,petugas'])->group(function () {

        Route::get('/rental', [RentalController::class, 'index'])
            ->name('rental.index');

        Route::get('/rental/create', [RentalController::class, 'create'])
            ->name('rental.create');

        Route::post('/rental', [RentalController::class, 'store'])
            ->name('rental.store');

        Route::get('/rental/{id}/edit', [RentalController::class, 'edit'])
            ->name('rental.edit');

        Route::put('/rental/{id}', [RentalController::class, 'update'])
            ->name('rental.update');
    });

    Route::middleware(['role:admin'])->group(function () {

        Route::delete('/rental/{id}', [RentalController::class, 'destroy'])
            ->name('rental.destroy');
    });


    // ==========================================
    // MODUL DRIVER
    // ==========================================

    Route::middleware(['role:admin,petugas'])->group(function () {

        Route::get('/drivers', [DriverController::class, 'index'])
            ->name('drivers.index');

        Route::get('/drivers/create', [DriverController::class, 'create'])
            ->name('drivers.create');

        Route::post('/drivers', [DriverController::class, 'store'])
            ->name('drivers.store');

        Route::get('/drivers/{id}/edit', [DriverController::class, 'edit'])
            ->name('drivers.edit');

        Route::put('/drivers/{id}', [DriverController::class, 'update'])
            ->name('drivers.update');
    });

    Route::middleware(['role:admin'])->group(function () {

        Route::delete('/drivers/{id}', [DriverController::class, 'destroy'])
            ->name('drivers.destroy');
    });


    // ==========================================
    // MODUL BENGKEL
    // ==========================================

    // Admin dan Petugas: hanya melihat daftar layanan
    Route::middleware(['role:admin,petugas'])->group(function () {

        Route::get('/bengkel', [LayananMaintenanceController::class, 'index'])
            ->name('bengkel.index');
    });

    // Khusus Admin: tambah, edit, update, hapus
    Route::middleware(['role:admin'])->group(function () {

        Route::post('/bengkel', [LayananMaintenanceController::class, 'store'])
            ->name('bengkel.store');

        Route::get('/bengkel/{id}/edit', [LayananMaintenanceController::class, 'edit'])
            ->name('bengkel.edit');

        Route::put('/bengkel/{id}', [LayananMaintenanceController::class, 'update'])
            ->name('bengkel.update');

        Route::delete('/bengkel/{id}', [LayananMaintenanceController::class, 'destroy'])
            ->name('bengkel.destroy');
    });

});

// Endpoint API untuk praktikum deployment (di luar auth agar bisa diakses tanpa login)
Route::get('/api/drivers', function () {
    return \App\Models\Driver::all();
});