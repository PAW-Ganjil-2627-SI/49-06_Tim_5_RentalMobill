<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Driver</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container bg-white p-4 rounded shadow-sm" style="max-width: 600px;">
        <h3 class="mb-4">Tambah Driver Baru</h3>

        <form action="{{ route('drivers.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Driver</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nomor SIM</label>
                <input type="text" name="nomor_sim" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Sedang Bertugas">Sedang Bertugas</option>
                    <option value="Non-aktif">Non-aktif</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">No Telepon</label>
                <input type="text" name="no_telepon" class="form-control" required>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('drivers.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Simpan Data</button>
            </div>
        </form>
    </div>
</body>
</html>
