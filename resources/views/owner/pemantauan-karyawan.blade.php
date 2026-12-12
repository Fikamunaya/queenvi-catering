<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemantauan Karyawan | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f8f6f0;
            color: #263c30;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            min-width: 255px;
            background: linear-gradient(180deg, #153c2c, #102f24);
            color: white;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            text-align: center;
            padding: 5px 0 30px;
            border-bottom: 1px solid rgba(222,195,126,.2);
        }

        .crown {
            color: #d8b76e;
            font-size: 43px;
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            color: #e2c47e;
            font-weight: 500;
        }

        .brand p {
            font-family: 'Playfair Display', serif;
            color: #e8d6a9;
            font-size: 18px;
            font-style: italic;
        }

        .nav-label {
            color: #d7bd7d;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 25px 12px 12px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 12px;
            color: #f1eee3;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: linear-gradient(100deg, #796b3e, #5b603c);
            color: white;
        }

        .nav-icon {
            width: 23px;
            text-align: center;
            font-size: 17px;
            color: #e0c47e;
        }

        .nav-divider {
            height: 1px;
            background: rgba(222,195,126,.2);
            margin: 17px 12px 0;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 35px 10px 5px;
        }

        .flower-decoration {
            color: #c8a75d;
            font-size: 55px;
            text-align: center;
        }

        .sidebar-motto {
            text-align: center;
            color: #e3cf9c;
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 10px;
        }

        /* KONTEN */
        .main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            background: #fffdf8;
            border-bottom: 1px solid #eee8da;
        }

        .topbar-title {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            color: #244331;
        }

        .owner-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-circle {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #1b4934;
            color: #e7ce91;
            font-family: 'Playfair Display', serif;
            font-size: 19px;
        }

        .content {
            padding: 32px;
            width: 100%;
            flex: 1;
        }

        /* HEADER HALAMAN */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 27px;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: #1c3c2b;
            margin-bottom: 7px;
        }

        .page-header p {
            color: #85877d;
            font-size: 13px;
        }

        .header-decoration {
            color: #bd9b51;
            font-size: 38px;
        }

        /* RINGKASAN */
        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: #fffdf8;
            border: 1px solid #eae1cf;
            border-radius: 16px;
            padding: 20px 23px;
            box-shadow: 0 5px 18px rgba(40,55,42,.035);
        }

        .summary-card p {
            color: #85877d;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .summary-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #244331;
        }

        .summary-card .gold {
            color: #b18b42;
        }

        /* PANEL TABEL */
        .panel {
            width: 100%;
            background: #fffdf8;
            border: 1px solid #eae1cf;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(40,55,42,.035);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
            padding-bottom: 17px;
            border-bottom: 1px solid #eee8dc;
        }

        .panel-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            color: #203c2b;
        }

        .panel-header p {
            font-size: 11px;
            color: #a2874d;
            margin-top: 5px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        thead {
            background: #f3f0e6;
        }

        th {
            padding: 16px 15px;
            text-align: left;
            color: #6e705f;
            font-size: 11px;
            letter-spacing: .5px;
            text-transform: uppercase;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 17px 15px;
            border-bottom: 1px solid #f0ece4;
            font-size: 12px;
            color: #535e51;
        }

        tbody tr:hover {
            background: #faf8f0;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .employee {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 180px;
        }

        .employee-avatar {
            width: 39px;
            height: 39px;
            min-width: 39px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e9efe5;
            color: #315e40;
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            font-weight: 700;
        }

        .employee-name {
            color: #263c30;
            font-weight: 700;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .employee-email {
            color: #96968c;
            font-size: 10px;
        }

        .position {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 8px;
            background: #f5efdf;
            color: #94753b;
            font-size: 10px;
            font-weight: 600;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .aktif {
            background: #e8f2e7;
            color: #347248;
        }

        .nonaktif {
            background: #fae7e3;
            color: #bd4d42;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #99978c;
        }

        .empty-icon {
            font-size: 35px;
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #989487;
            font-size: 11px;
        }

        @media(max-width: 1100px) {
            .sidebar {
                width: 220px;
                min-width: 220px;
            }

            .content {
                padding: 25px 20px;
            }
        }

        @media(max-width: 700px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                padding: 18px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .brand h1 {
                font-size: 28px;
            }

            .nav-label,
            .nav-divider,
            .sidebar-bottom {
                display: none;
            }

            .nav-menu {
                flex-direction: row;
                flex-wrap: wrap;
                margin-top: 15px;
            }

            .nav-menu a {
                padding: 10px;
                font-size: 11px;
            }

            .nav-icon {
                display: none;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 22px 14px;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .panel {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="crown">♛</div>
            <h1>Queenvi</h1>
            <p>Catering</p>
        </div>

        <p class="nav-label">MENU UTAMA</p>

        <nav class="nav-menu">
            <a href="{{ url('/owner/dashboard') }}">
                <span class="nav-icon">⌂</span> Dashboard
            </a>
            <a href="{{ url('/admin/pesanan') }}">
                <span class="nav-icon">▤</span> Pesanan
            </a>
            <a href="{{ url('/admin/pembayaran') }}">
                <span class="nav-icon">▣</span> Pembayaran
            </a>
            <a href="{{ url('/admin/laporan') }}">
                <span class="nav-icon">▦</span> Laporan Operasional
            </a>
        </nav>

        <div class="nav-divider"></div>

        <p class="nav-label">MANAJEMEN</p>

        <nav class="nav-menu">
            <a href="{{ url('/admin/menu') }}">
                <span class="nav-icon">♧</span> Menu
            </a>
            <a href="{{ url('/admin/paket') }}">
                <span class="nav-icon">▤</span> Paket
            </a>
            <a href="{{ url('/admin/kategori') }}">
                <span class="nav-icon">☷</span> Kategori
            </a>
            <a href="{{ url('/admin/pelanggan') }}">
                <span class="nav-icon">♙</span> Pelanggan
            </a>
            <a href="{{ route('owner.pemantauan-karyawan') }}" class="active">
                <span class="nav-icon">♙</span> Pemantauan Karyawan
            </a>
            <a href="{{ route('owner.penggajian') }}">
                <span class="nav-icon">◆</span> Riwayat Penggajian
            </a>
        </nav>

        <div class="nav-divider"></div>

        <p class="nav-label">PENGATURAN</p>

        <nav class="nav-menu">
            <a href="{{ url('/owner/pengaturan') }}">
                <span class="nav-icon">⚙</span> Pengaturan Akun
            </a>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <span class="nav-icon">↪</span> Logout
            </a>
        </nav>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>

        <div class="sidebar-bottom">
            <div class="flower-decoration">❀ ✿ ❀</div>
            <p class="sidebar-motto">
                Serving Happiness<br>
                in Every Occasion ♡
            </p>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <div class="topbar">
            <div class="topbar-title">Queenvi Catering</div>

            <div class="owner-profile">
                <div class="profile-circle">O</div>
                <span>Owner</span>
                <span>⌄</span>
            </div>
        </div>

        <div class="content">

            <!-- JUDUL HALAMAN -->
            <div class="page-header">
                <div>
                    <h1>Pemantauan Karyawan</h1>
                    <p>Pantau informasi, jabatan, dan status seluruh karyawan Queenvi Catering.</p>
                </div>
                <div class="header-decoration">✧</div>
            </div>

            <!-- RINGKASAN -->
            <section class="summary">

                <div class="summary-card">
                    <p>Total Karyawan</p>
                    <h2>{{ $daftarKaryawan->count() }}</h2>
                </div>

                <div class="summary-card">
                    <p>Karyawan Aktif</p>
                    <h2>
                        {{ $daftarKaryawan->where('status_kerja', 'aktif')->count() }}
                    </h2>
                </div>

                <div class="summary-card">
                    <p>Karyawan Nonaktif</p>
                    <h2 class="gold">
                        {{ $daftarKaryawan->where('status_kerja', '!=', 'aktif')->count() }}
                    </h2>
                </div>

            </section>

            <!-- DAFTAR KARYAWAN -->
            <section class="panel">

                <div class="panel-header">
                    <div>
                        <h3>Daftar Karyawan</h3>
                        <p>INFORMASI SELURUH KARYAWAN TERDAFTAR</p>
                    </div>
                    <span class="header-decoration">♙</span>
                </div>

                <div class="table-wrapper">
                    <table>

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Karyawan</th>
                                <th>Jabatan</th>
                                <th>Tanggal Masuk</th>
                                <th>Status Kerja</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($daftarKaryawan as $index => $karyawan)

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <div class="employee">
                                            <div class="employee-avatar">
                                                {{ strtoupper(substr($karyawan->user?->nama ?? 'K', 0, 1)) }}
                                            </div>

                                            <div>
                                                <div class="employee-name">
                                                    {{ $karyawan->user?->nama ?? 'Nama belum tersedia' }}
                                                </div>
                                                <div class="employee-email">
                                                    {{ $karyawan->user?->email ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="position">
                                            {{ $karyawan->jabatan?->nama_jabatan ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $karyawan->tanggal_masuk
                                            ? \Carbon\Carbon::parse($karyawan->tanggal_masuk)->format('d M Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        @if ($karyawan->status_kerja == 'aktif')
                                            <span class="status aktif">● Aktif</span>
                                        @else
                                            <span class="status nonaktif">
                                                ● {{ ucfirst($karyawan->status_kerja ?? 'Nonaktif') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5">
                                        <div class="empty">
                                            <div class="empty-icon">♙</div>
                                            <strong>Belum Ada Data Karyawan</strong>
                                            <p>Data karyawan akan muncul di halaman ini.</p>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse
                        </tbody>

                    </table>
                </div>

            </section>

        </div>

        <footer class="footer">
            © {{ date('Y') }} Queenvi Catering · Panel Owner
        </footer>

    </main>

</div>

</body>
</html>
