<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Rental Mobil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 40px 0;
            background:
                linear-gradient(rgba(12, 25, 42, 0.65), rgba(12, 25, 42, 0.65)),
                url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1920')
                center/cover fixed no-repeat;
        }

        .account-panel {
            position: absolute;
            top: 25px;
            right: 35px;
            background: white;
            padding: 18px 22px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            z-index: 10;
        }

        .main-container {
            width: 90%;
            max-width: 1450px;
            margin: 65px auto 0;
            padding: 55px 25px;
            background: rgba(255,255,255,0.96);
            border-radius: 25px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.2);
        }

        .page-title {
            color: #2861cc;
            font-size: 42px;
            font-weight: 700;
        }

        .page-description {
            color: #667085;
            font-size: 17px;
        }

        .btn-booking {
            background: #2861dc;
            color: white;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin-top: 25px;
            transition: 0.2s;
        }

        .btn-booking:hover {
            background: #1749b5;
            color: white;
        }

        .package-card {
            height: 100%;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 8px rgba(0,0,0,0.08);
        }

        .package-card::before {
            content: "";
            display: block;
            height: 6px;
            background: linear-gradient(to right, #2861dc, #e9a323);
        }

        .package-card .card-content {
            padding: 30px 35px;
        }

        .package-card h5 {
            font-size: 23px;
            font-weight: 700;
            color: #202938;
            margin-bottom: 15px;
        }

        .package-card p {
            color: #626b78;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .section-title {
            font-weight: 700;
            color: #202938;
            margin-bottom: 22px;
        }

        .table-container {
            overflow-x: auto;
        }

        footer {
            margin-top: 35px;
            color: #667085;
            font-size: 13px;
            text-align: center;
        }

        @media (max-width: 768px) {
            body {
                padding-top: 100px;
            }

            .account-panel {
                top: 12px;
                right: 12px;
                padding: 12px;
                gap: 10px;
            }

            .main-container {
                width: 95%;
                margin-top: 20px;
                padding: 30px 15px;
            }

            .page-title {
                font-size: 30px;
            }

            .package-card .card-content {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <!-- Panel akun -->
    <div class="account-panel">
        <div>
            <strong>{{ Auth::user()->username }}</strong>
            <span class="badge bg-primary">
                {{ strtoupper(Auth::user()->role) }}
            </span>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary fw-semibold">
                ↪ Logout
            </button>
        </form>
    </div>

    <main class="main-container">

        <!-- Judul halaman -->
        <div class="text-center mb-5">
            <h1 class="page-title">Paket Rental Mobil</h1>
            <p class="page-description">
                Silakan pilih paket rental dan lakukan pemesanan.
            </p>

            <a href="{{ route('rental.create') }}" class="btn-booking">
                📝 Form Pilih Paket & Pesan
            </a>
        </div>

        <!-- Daftar paket -->
        <div class="row g-4 mb-5">

            @forelse ($paket_rental as $paket)
                <div class="col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="card-content">

                            <h5>{{ $paket->nama_paket }}</h5>

                            <p>{{ $paket->deskripsi }}</p>

                            <p>
                                <strong>Harga/Hari:</strong>
                                Rp {{ number_format($paket->harga_per_hari, 0, ',', '.') }}
                            </p>

                            <p>
                                <strong>Biaya Driver:</strong>
                                Rp {{ number_format($paket->biaya_driver, 0, ',', '.') }} /hari
                            </p>

                            <p>
                                <strong>Ketentuan:</strong>
                                {{ $paket->ketentuan }}
                            </p>

                            <p class="mb-0">
                                <strong>Driver Utama:</strong>
                                {{ $paket->driver?->nama ?? 'Belum ditentukan' }}
                            </p>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="alert alert-warning">
                        Belum ada data paket rental.
                    </div>
                </div>
            @endforelse

        </div>

        <!-- Rekap Tantangan C: Hitung -->
        <div class="card border-0 shadow-sm mb-5">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Rekap Driver Utama per Paket</h5>
                <ul class="mb-0">
                    @forelse ($drivers ?? [] as $driver)
                        <li>
                            <strong>{{ $driver->nama }}</strong>:
                            {{ $driver->paket_rentals_count ?? 0 }} paket
                            @if (($driver->paket_rentals_count ?? 0) === 0)
                                <span class="text-muted">(belum menjadi driver utama)</span>
                            @endif
                        </li>
                    @empty
                        <li class="text-muted">Belum ada data driver.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <hr class="my-5">

        <!-- Daftar pemesanan -->
        <h3 class="section-title">Daftar Pemesan Rental Mobil</h3>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-container">
            <table class="table table-bordered table-striped bg-white align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Pemesan</th>
                        <th>Pilihan Paket</th>
                        <th>Durasi</th>
                        <th>Opsi Driver</th>
                        <th>Total Harga</th>
                        <th>Waktu Pesan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pemesanan_rental as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->nama_pemesan }}</td>
                            <td>{{ $row->nama_paket }}</td>
                            <td>{{ $row->jumlah_hari }} Hari</td>
                            <td>{{ $row->opsi_driver }}</td>
                            <td>
                                Rp {{ number_format($row->total_harga, 0, ',', '.') }}
                            </td>
                            <td>{{ $row->tanggal_pesan ?? $row->created_at ?? '-' }}</td>
                            <td>
                                <a href="{{ route('rental.edit', $row->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                @if (Auth::user()->role === 'admin')
                                    <form action="{{ route('rental.destroy', $row->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data pemesan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <footer>
            <p class="mb-1">Nama: Siti Meyyisa</p>
            <p class="mb-1">NIM: 102022530036</p>
            <p class="mb-1">Kelas: S1 Sistem Informasi</p>
            <p class="mb-1">Kelompok: Kelompok 5</p>
            <p class="mb-0">Modul: Paket Rental</p>
        </footer>

    </main>

</body>
</html>