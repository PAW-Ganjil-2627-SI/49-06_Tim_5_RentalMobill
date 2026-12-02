
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mobil</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .menu-modul {
            margin: 30px 0;
            text-align: center;
        }

        .menu-modul h2 {
            margin-bottom: 20px;
        }

        .daftar-menu {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .daftar-menu a {
            display: inline-block;
            padding: 14px 24px;
            background-color: #242323;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .daftar-menu a:hover {
            background-color: #555;
        }
    </style>
</head>

<body>

    <header>
        <h1>Sistem Informasi Rental Mobil</h1>
    </header>

    <main>

        <div class="user-menu">
            <span>
                Login sebagai:
                <strong>{{ Auth::user()->username }}</strong>
                ({{ ucfirst(Auth::user()->role) }})
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>

        <section>

            <article>
                <img src="{{ asset('assets/McLarren.jpg') }}" alt="McLarren">
                <h2>McLarren</h2>
                <p>Nomor Plat: D 1234 PQW</p>
                <p>Tahun: 2020</p>
                <p>Transmisi: Automatic</p>
                <a href="{{ route('mobil.detail') }}">Lihat Detail</a>
            </article>

            <article>
                <img src="{{ asset('assets/Ferrari.jpg') }}" alt="Ferrari">
                <h2>Ferrari</h2>
                <p>Nomor Plat: D 5678 ZZZ</p>
                <p>Tahun: 2021</p>
                <p>Transmisi: Automatic</p>
                <a href="{{ route('mobil.detail') }}">Lihat Detail</a>
            </article>

            <article>
                <img src="{{ asset('assets/Civic.jpg') }}" alt="Civic">
                <h2>Civic</h2>
                <p>Nomor Plat: D 1234 XYZ</p>
                <p>Tahun: 2021</p>
                <p>Transmisi: Manual</p>
                <a href="{{ route('mobil.detail') }}">Lihat Detail</a>
            </article>

        </section>

        <div class="menu-modul">
            <h2>Menu Pengelolaan Sistem</h2>

            <div class="daftar-menu">
                <a href="{{ route('pelanggan.index') }}">Data Pelanggan</a>
                <a href="{{ route('rental.index') }}">Paket Rental</a>
                <a href="{{ route('drivers.index') }}">Data Driver</a>
                <a href="{{ route('bengkel.index') }}">Layanan Bengkel</a>
            </div>
        </div>

    </main>

    <footer>
        <span>Muhammad Dzulkarnain</span>
        <span>102022530047</span>
        <span>SI4906</span>
        <span>Kelompok 05</span>
        <span>Modul Armada Kendaraan</span>
    </footer>

</body>

</html>
