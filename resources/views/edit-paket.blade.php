<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemesanan Rental Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Edit Data Pemesanan Rental</h4>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('rental.update', $pemesanan->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="nama_pemesan" class="form-label">Nama Pemesan</label>
                                <input type="text" class="form-control" id="nama_pemesan" name="nama_pemesan" value="{{ old('nama_pemesan', $pemesanan->nama_pemesan) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="paket_rental_id" class="form-label">Pilihan Paket Rental</label>
                                <select class="form-select" id="paket_rental_id" name="paket_rental_id" required>
                                    <option value="">-- Pilih Paket Rental --</option>
                                    @foreach($paket_rental as $paket)
                                        <option value="{{ $paket->id }}" {{ old('paket_rental_id', $pemesanan->paket_rental_id ?? null) == $paket->id || $pemesanan->nama_paket == $paket->nama_paket ? 'selected' : '' }}>
                                            {{ $paket->nama_paket }} (Rp {{ number_format($paket->harga_per_hari, 0, ',', '.') }}/hari)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="durasi" class="form-label">Durasi (Hari)</label>
                                <input type="number" class="form-control" id="durasi" name="durasi" value="{{ old('durasi', $pemesanan->jumlah_hari) }}" min="1" required>
                            </div>

                            <div class="mb-3">
                                <label for="opsi_driver" class="form-label">Opsi Driver</label>
                                <select class="form-select" id="opsi_driver" name="opsi_driver" required>
                                    <option value="Dengan Driver" {{ old('opsi_driver', $pemesanan->opsi_driver) == 'Dengan Driver' ? 'selected' : '' }}>Dengan Driver</option>
                                    <option value="Tanpa Driver" {{ old('opsi_driver', $pemesanan->opsi_driver) == 'Tanpa Driver' ? 'selected' : '' }}>Tanpa Driver (Lepas Kunci)</option>
                                </select>
                                <div class="form-text text-muted">Catatan: Jika memilih "Paket Lepas Kunci", sistem otomatis mengaturnya tanpa driver.</div>
                            </div>

                            <div class="mb-3">
                                <label for="driver_id" class="form-label">Driver Utama</label>
                                <select class="form-select" id="driver_id" name="driver_id">
                                    <option value="">-- Belum ditentukan --</option>
                                    @foreach($drivers ?? [] as $driver)
                                        <option value="{{ $driver->id }}" @selected(old('driver_id', $pemesanan->driver_id ?? null) == $driver->id)>
                                            {{ $driver->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('rental.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Perbarui Pemesanan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>