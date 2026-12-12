<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelanggan | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --green: #183d2c;
            --green-light: #28543e;
            --cream: #f7f5ee;
            --gold: #c4a15a;
            --gold-light: #eee2c5;
            --text: #263b2e;
            --muted: #899087;
            --white: #ffffff;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            width: 255px;
            height: 100vh;
            background: var(--green);
            padding: 35px 23px;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            padding: 0 10px 35px;
            border-bottom: 1px solid rgba(255,255,255,.13);
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            letter-spacing: 1px;
            color: #e7d3a3;
        }

        .brand-subtitle {
            font-size: 10px;
            letter-spacing: 3px;
            color: #d4d0bd;
            margin-top: 6px;
        }

        .menu-label {
            margin: 35px 10px 15px;
            color: #b9c2b8;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 15px;
            margin-bottom: 8px;
            text-decoration: none;
            color: #e3e9df;
            border-radius: 10px;
            font-size: 13px;
            transition: .25s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255,255,255,.12);
            color: #e9d29b;
        }

        .nav-icon {
            font-size: 18px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 20px 10px 0;
            border-top: 1px solid rgba(255,255,255,.13);
            color: #c8d0c5;
            font-size: 11px;
            line-height: 1.8;
        }

       .main {
            width: 100%;
            max-width: 1700px;
            margin: 0 auto;
            padding: 38px 45px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 32px;
        }

        .breadcrumb {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .breadcrumb span {
            color: var(--gold);
            margin: 0 7px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            font-weight: 600;
            color: var(--green);
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-top: 8px;
        }

        .back-btn {
            text-decoration: none;
            background: var(--green);
            color: white;
            padding: 13px 20px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            transition: .25s;
        }

        .back-btn:hover {
            background: var(--green-light);
            transform: translateY(-2px);
        }

        .welcome-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, #183d2c, #315a40);
            border-radius: 17px;
            padding: 30px 34px;
            color: white;
            margin-bottom: 27px;
            box-shadow: 0 10px 25px rgba(24,61,44,.12);
        }

        .welcome-banner::after {
            content: "Q";
            position: absolute;
            right: 35px;
            top: -45px;
            font-family: 'Playfair Display', serif;
            font-size: 190px;
            color: rgba(255,255,255,.055);
        }

        .banner-label {
            color: #e3c987;
            font-size: 10px;
            letter-spacing: 3px;
            margin-bottom: 12px;
        }

        .welcome-banner h2 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .welcome-banner p {
            color: #dce5d9;
            font-size: 12px;
            line-height: 1.7;
            max-width: 550px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid #eee9dc;
            border-radius: 14px;
            padding: 23px;
            display: flex;
            align-items: center;
            gap: 17px;
            box-shadow: 0 5px 18px rgba(30,50,35,.035);
        }

        .stat-icon {
            width: 49px;
            height: 49px;
            border-radius: 13px;
            background: #edf2e9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green);
            font-size: 22px;
        }

        .stat-icon.gold {
            background: #f7f0df;
            color: #a88745;
        }

        .stat-info span {
            display: block;
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .stat-info h3 {
            font-size: 25px;
            color: var(--green);
        }

        .content-card {
            background: white;
            border: 1px solid #eee9dc;
            border-radius: 16px;
            padding: 27px;
            box-shadow: 0 5px 20px rgba(30,50,35,.035);
        }

        .content-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 17px;
            margin-bottom: 25px;
        }

        .content-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            color: var(--green);
        }

        .content-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 6px;
        }

        .search-box {
            position: relative;
            width: 270px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 15px 12px 39px;
            border: 1px solid #e9e5da;
            background: #fbfaf6;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: 11px;
        }

        .search-box input:focus {
            border-color: var(--gold);
        }

        .search-icon {
            position: absolute;
            left: 14px;
            top: 10px;
            color: #9a9d91;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        thead th {
            background: #f5f3eb;
            color: #657064;
            font-size: 10px;
            text-align: left;
            letter-spacing: .6px;
            padding: 16px 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        thead th:first-child {
            border-radius: 9px 0 0 9px;
        }

        thead th:last-child {
            border-radius: 0 9px 9px 0;
        }

        tbody td {
            padding: 17px 13px;
            border-bottom: 1px solid #f0eee7;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fcfbf7;
        }

        .number {
            color: var(--gold);
            font-weight: 700;
        }

        .customer-name {
            color: var(--green);
            font-weight: 700;
            font-size: 12px;
        }

        .email {
            color: #81877e;
        }

        .phone {
            white-space: nowrap;
        }

        .gender {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #edf2e9;
            color: #315a40;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .gender.female {
            background: #f6edf0;
            color: #966477;
        }

        .address {
            max-width: 220px;
            line-height: 1.7;
            color: #72796f;
        }

        .empty {
            text-align: center;
            padding: 45px 20px;
            color: var(--muted);
            line-height: 1.8;
        }

        .empty-icon {
            font-size: 32px;
            margin-bottom: 12px;
            color: var(--gold);
        }

        .table-footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
            padding-top: 17px;
            border-top: 1px solid #f0eee7;
            color: var(--muted);
            font-size: 10px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #a0a397;
            font-size: 10px;
            letter-spacing: .5px;
        }

       @media (max-width: 1050px) {
            .main {
                padding: 30px 25px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .main {
                padding: 25px 17px;
            }

            h1 {
                font-size: 28px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .search-box {
                width: 100%;
            }

            .content-card {
                padding: 18px;
            }

            .welcome-banner {
                padding: 25px;
            }
        }

    </style>
</head>

<body>

<main class="main">

    <header class="topbar">
        <div>
            <div class="breadcrumb">
                Dashboard <span>/</span> Manajemen <span>/</span> Pelanggan
            </div>

            <h1>Kelola Pelanggan</h1>

            <p class="subtitle">
                Kelola dan pantau informasi pelanggan Queenvi Catering.
            </p>
        </div>

       <a href="{{ auth()->user()->role === 'admin'
            ? url('/admin/dashboard')
            : url('/owner/dashboard') }}" class="back-btn">
            ← Kembali ke Dashboard
        </a>
    </header>

    <section class="welcome-banner">
        <div class="banner-label">CUSTOMER MANAGEMENT</div>
        <h2>Informasi Pelanggan</h2>
        <p>
            Selamat datang di halaman pengelolaan pelanggan.
            Pantau informasi dan data pelanggan Queenvi Catering
            dalam satu tempat dengan lebih mudah.
        </p>
    </section>

    <section class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon">♧</div>
            <div class="stat-info">
                <span>Total Pelanggan</span>
                <h3>{{ $pelanggan->count() }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon gold">✧</div>
            <div class="stat-info">
                <span>Pelanggan Terdaftar</span>
                <h3>{{ $pelanggan->count() }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">◎</div>
            <div class="stat-info">
                <span>Data Kontak</span>
                <h3>{{ $pelanggan->whereNotNull('no_hp')->count() }}</h3>
            </div>
        </div>

    </section>

    <section class="content-card">

        <div class="content-heading">
            <div>
                <h2>Daftar Pelanggan</h2>
                <p>Informasi akun pelanggan yang terdaftar di sistem.</p>
            </div>

            <div class="search-box">
                <span class="search-icon">⌕</span>
                <input
                    type="text"
                    id="searchCustomer"
                    placeholder="Cari nama, email, atau nomor HP..."
                    onkeyup="searchTable()">
            </div>
        </div>

        <div class="table-wrapper">
            <table id="customerTable">

                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NAMA PELANGGAN</th>
                        <th>EMAIL</th>
                        <th>NO. HP</th>
                        <th>JENIS KELAMIN</th>
                        <th>ALAMAT</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pelanggan as $index => $item)

                        <tr>
                            <td class="number">{{ $index + 1 }}</td>

                            <td>
                                <div class="customer-name">
                                    {{ $item->nama }}
                                </div>
                            </td>

                            <td class="email">
                                {{ $item->email }}
                            </td>

                            <td class="phone">
                                {{ $item->no_hp ?: '-' }}
                            </td>

                            <td>
                                @if ($item->jenis_kelamin === 'P')
                                    <span class="gender female">Perempuan</span>
                                @elseif ($item->jenis_kelamin === 'L')
                                    <span class="gender">Laki-laki</span>
                                @else
                                    <span class="gender">Belum diisi</span>
                                @endif
                            </td>

                            <td class="address">
                                {{ $item->alamat ?: 'Belum diisi' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                <div class="empty-icon">♧</div>
                                <strong>Belum Ada Pelanggan</strong><br>
                                Data pelanggan akan muncul setelah pengguna melakukan registrasi.
                            </td>
                        </tr>

                    @endforelse

                    <tr id="noSearchResult" style="display:none;">
                        <td colspan="6" class="empty">
                            Tidak ada pelanggan yang cocok dengan pencarian.
                        </td>
                    </tr>

                </tbody>

            </table>
        </div>

        <div class="table-footer">
            <span>Queenvi Catering · Customer Database</span>
            <span>Total {{ $pelanggan->count() }} pelanggan</span>
        </div>

    </section>

    <footer class="footer">
        © {{ date('Y') }} Queenvi Catering · Elegant Taste, Special Moments.
    </footer>

</main>

<script>
    function searchTable() {
        const input = document.getElementById('searchCustomer');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('customerTable');
        const rows = table.querySelectorAll('tbody tr:not(#noSearchResult)');
        const noResult = document.getElementById('noSearchResult');

        let visibleCount = 0;

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const match = text.includes(filter);

            row.style.display = match ? '' : 'none';

            if (match) {
                visibleCount++;
            }
        });

        noResult.style.display =
            visibleCount === 0 ? '' : 'none';
    }
</script>

</body>
</html>
