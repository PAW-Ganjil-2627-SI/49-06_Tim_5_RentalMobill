<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Driver</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container bg-white p-4 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0">Edit Driver</h2>
                <small class="text-muted">Perbarui data pengemudi (ID: {{ $driver->id }})</small>
            </div>
            <a href="{{ route('drivers.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('drivers.update', $driver->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" name="nama" id="nama" class="form-control"
                    value="{{ old('nama', $driver->nama) }}" required>
            </div>

            <div class="mb-3">
                <label for="nomor_sim" class="form-label">Nomor SIM</label>
                <input type="text" name="nomor_sim" id="nomor_sim" class="form-control"
                    value="{{ old('nomor_sim', $driver->nomor_sim) }}" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="Tersedia" {{ old('status', $driver->status) === 'Tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>
                    <option value="Sedang Bertugas" {{ old('status', $driver->status) === 'Sedang Bertugas' ? 'selected' : '' }}>
                        Sedang Bertugas
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label for="no_telepon" class="form-label">No Telepon</label>
                <input type="text" name="no_telepon" id="no_telepon" class="form-control"
                    value="{{ old('no_telepon', $driver->no_telepon) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('drivers.index') }}" class="btn btn-outline-secondary ms-1">Batal</a>
        </form>
    </div>
</body>
</html>