<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Driver</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container bg-white p-4 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Daftar Driver</h2>
                <small class="text-muted">
                    Login sebagai:
                    <b>{{ ucfirst(auth()->user()->role) }}</b>
                    ({{ auth()->user()->username }})
                </small>
            </div>
            <div>
                <a href="{{ route('drivers.create') }}" class="btn btn-primary me-2">
                    + Tambah Driver
                </a>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger"
                        onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                        Exit / Logout
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mb-4">
            <div class="card-body py-3">
                <div class="fw-semibold mb-2">Rekap Paket Rental (Jumlah Driver Terhubung)</div>
                <div class="d-flex flex-wrap gap-2">
                    @forelse($paketCounts as $paket)
                        <span class="badge {{ $paket->drivers_count === 0 ? 'bg-danger' : 'bg-secondary' }} fs-6 fw-normal">
                            {{ $paket->nama_paket }}: <b>{{ $paket->drivers_count }}</b>
                        </span>
                    @empty
                        <span class="text-muted small">Belum ada data paket rental.</span>
                    @endforelse
                </div>
            </div>
        </div>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Nomor SIM</th>
                    <th>Status</th>
                    <th>No Telepon</th>
                    <th>Paket Dilayani</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($drivers as $driver)
                    <tr>
                        <td>{{ $driver->id }}</td>
                        <td>{{ $driver->nama }}</td>
                        <td>{{ $driver->nomor_sim }}</td>
                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $driver->status }}
                            </span>
                        </td>
                        <td>{{ $driver->no_telepon }}</td>
                        <td>
                            @forelse($driver->paketRentals as $paket)
                                <span class="badge bg-primary me-1 mb-1">{{ $paket->nama_paket }}</span>
                            @empty
                                <span class="text-muted small">Belum ada paket</span>
                            @endforelse
                        </td>
                        <td>
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('drivers.edit', $driver->id) }}"
                                    class="btn btn-warning btn-sm me-1">
                                    Edit
                                </a>

                                <form action="{{ route('drivers.destroy', $driver->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">
                                    Akses terbatas (Tidak bisa edit/hapus)
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data driver.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
