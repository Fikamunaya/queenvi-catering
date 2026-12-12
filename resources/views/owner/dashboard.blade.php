<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner | Queenvi Catering</title>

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
            color: #fff;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .brand {
            text-align: center;
            padding: 5px 0 30px;
            border-bottom: 1px solid rgba(222, 195, 126, .2);
        }

        .crown {
            color: #d8b76e;
            font-size: 43px;
            line-height: 1.2;
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            color: #e2c47e;
            font-weight: 500;
            letter-spacing: -1px;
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
            color: #fff;
        }

        .nav-icon {
            width: 23px;
            text-align: center;
            font-size: 17px;
            color: #e0c47e;
        }

        .nav-divider {
            height: 1px;
            background: rgba(222, 195, 126, .2);
            margin: 17px 12px 0;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 35px 10px 5px;
            position: relative;
            z-index: 1;
        }

        .flower-decoration {
            color: #c8a75d;
            font-size: 68px;
            line-height: 1;
            opacity: .85;
            text-align: center;
            letter-spacing: 5px;
        }

        .sidebar-motto {
            text-align: center;
            color: #e3cf9c;
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 15px;
        }

        /* MAIN */
        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 32px;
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
            padding: 27px 30px;
        }

        /* HERO */
        .hero {
            min-height: 180px;
            border-radius: 19px;
            padding: 32px 38px;
            background:
                linear-gradient(90deg, rgba(18, 57, 39, .97), rgba(18, 57, 39, .78)),
                url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=1400') center/cover;
            display: flex;
            align-items: center;
            color: #fff;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: '✧';
            position: absolute;
            right: 35%;
            top: -35px;
            color: rgba(219, 190, 120, .35);
            font-size: 170px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-content .welcome {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-style: italic;
            color: #f4e8c8;
            margin-bottom: 5px;
        }

        .hero h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            color: #e8ca83;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .hero p {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            color: #f3eee0;
            font-size: 14px;
        }

        /* STATISTIK */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 23px;
        }

        .stat-card {
            background: #fffdf8;
            border: 1px solid #eae1cf;
            border-radius: 17px;
            padding: 21px;
            min-width: 0;
            box-shadow: 0 5px 18px rgba(40, 55, 42, .035);
        }

        .stat-top {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #eaf1e9;
            color: #315c42;
            font-size: 19px;
        }

        .stat-icon.gold {
            background: #f5edda;
            color: #ad873a;
        }

        .stat-icon.red {
            background: #faeae6;
            color: #c65b4d;
        }

        .stat-card h3 {
            font-size: 12px;
            color: #777b70;
            font-weight: 500;
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            color: #1c3527;
            overflow-wrap: anywhere;
        }

        .stat-note {
            color: #43845a;
            font-size: 11px;
            margin-top: 8px;
        }

        /* PANEL */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.45fr 1fr;
            gap: 18px;
            margin-bottom: 20px;
        }

        .panel {
            background: #fffdf8;
            border: 1px solid #eae1cf;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 5px 18px rgba(40, 55, 42, .035);
            min-width: 0;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-bottom: 17px;
            border-bottom: 1px solid #eee8dc;
            margin-bottom: 18px;
        }

        .panel-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            color: #203c2b;
        }

        .panel-header span {
            color: #a2874d;
            font-size: 11px;
        }

        /* GRAFIK */
        .chart-legend {
            display: flex;
            justify-content: flex-end;
            gap: 18px;
            margin-bottom: 20px;
            font-size: 11px;
            color: #626b60;
        }

        .legend-dot {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            margin-right: 5px;
        }

        
        .chart-wrapper {
            display: grid;
            grid-template-columns: 75px minmax(0, 1fr) 25px;
            gap: 8px;
            height: 250px;
            padding: 12px 0 0;
        }

        .chart-axis {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding-bottom: 30px;
            font-size: 10px;
            color: #8b887f;
            white-space: nowrap;
        }

        .chart-axis-left {
            text-align: right;
        }

        .chart-axis-right {
            text-align: left;
        }

        .chart-main {
            position: relative;
            min-width: 0;
            height: 100%;
        }

        .chart-gridlines {
            position: absolute;
            inset: 0 0 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .chart-gridlines div {
            width: 100%;
            border-top: 1px dashed #e8e2d6;
        }

        .chart-columns {
            position: relative;
            z-index: 1;
            height: 100%;
            display: flex;
            justify-content: space-around;
            gap: 8px;
        }

        .chart-column {
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .chart-bars {
            height: calc(100% - 30px);
            width: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 5px;
        }

        .chart-bar {
            width: 16px;
            max-width: 35px;
            min-height: 2px;
            background: linear-gradient(180deg, #789c75, #28543b);
            border-radius: 6px 6px 0 0;
        }

        .chart-bar-orders {
            background: linear-gradient(180deg, #dfc477, #b58b35);
        }

        .chart-column > span {
            height: 22px;
            font-size: 11px;
            color: #817d72;
            text-align: center;
        }

        /* PESANAN */
        .order-list,
        .activity-list {
            display: flex;
            flex-direction: column;
        }

        .order-item,
        .activity-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f0ece4;
        }

        .order-item:last-child,
        .activity-item:last-child {
            border-bottom: none;
        }

        .order-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 50%;
            background: #f0f0e5;
            color: #31573b;
            display: grid;
            place-items: center;
            font-size: 17px;
        }

        .order-info,
        .activity-info {
            flex: 1;
            min-width: 0;
        }

        .order-info h4,
        .activity-info h4 {
            font-size: 12px;
            color: #273d2f;
            margin-bottom: 5px;
        }

        .order-info p,
        .activity-info p {
            font-size: 10px;
            color: #92958b;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .success {
            background: #e8f2e7;
            color: #347248;
        }

        .pending {
            background: #fff0d9;
            color: #b57c28;
        }

        .danger {
            background: #fae7e3;
            color: #bd4d42;
        }

        /* LAPORAN BULANAN */
        .report-total {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: #1b3e2b;
            margin: 14px 0 7px;
        }

        .report-note {
            font-size: 12px;
            color: #4a8658;
        }

       .mini-chart {
            display: grid;
            grid-template-columns: 42px 1fr;
            gap: 8px;
            height: 130px;
            margin-top: 20px;
        }

        .mini-chart-scale {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding-bottom: 20px;
            font-size: 9px;
            color: #8b9188;
        }

        .mini-bars {
            height: 100%;
            display: flex;
            align-items: flex-end;
            gap: 8px;
            position: relative;
            padding: 0 2px 20px;
            box-sizing: border-box;
            border-bottom: 1px solid #deded5;
            background: repeating-linear-gradient(
                to top,
                transparent 0,
                transparent 24%,
                #e9e9e1 25%,
                transparent 26%
            );
        }

        .mini-bars span {
            flex: 1;
            min-width: 0;
            min-height: 2px;
            background: linear-gradient(180deg, #c5d6a8, #376b49);
            border-radius: 4px 4px 0 0;
            transition: height .3s ease;
        }

        .mini-chart-content {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .mini-chart-labels {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            padding-top: 6px;
            font-size: 9px;
            color: #8b9188;
            text-align: center;
        }

        .mini-chart-labels span {
            flex: 1;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 20px;
            color: #989487;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .sidebar {
                width: 220px;
                min-width: 220px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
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
                padding: 18px 14px;
            }

            .hero {
                padding: 25px;
            }

            .hero h2 {
                font-size: 25px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 18px;
            }

            .panel {
                padding: 17px;
            }

            .status {
                font-size: 8px;
            }
        }

        /* AKTIVITAS KARYAWAN BULANAN FULL WIDTH */
        .employee-activity {
            display: block;
            width: 100%;
            margin-bottom: 20px;
        }

        .employee-activity .panel {
            width: 100%;
            min-width: 0;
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
                <div class="owner-profile">
                    <div class="profile-circle">O</div>
                    <span>Owner</span>
                    <span>⌄</span>
                </div>
            </div>

            <div class="content">
                
            <!-- HERO -->
            <section class="hero">
                <div class="hero-content">
                    <p class="welcome">Selamat Datang,</p>
                    <h2>Owner Queenvi Catering ✦</h2>
                    <p>Kelola bisnis catering dengan lebih mudah dan efisien.</p>
                </div>
            </section>

            
            <!-- STATISTIK -->
            <section class="stats-grid">

                <!-- TOTAL PESANAN BULAN INI -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">▣</div>
                        <h3>Total Pesanan</h3>
                    </div>
                    <div class="stat-number">{{ $totalPesanan }}</div>
                    <p class="stat-note">Pesanan pada bulan ini</p>
                </div>

                <!-- PENDAPATAN BULAN INI -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon gold">▰</div>
                        <h3>Pendapatan</h3>
                    </div>
                    <div class="stat-number">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </div>
                    <p class="stat-note">Pembayaran terverifikasi bulan ini</p>
                </div>

                <!-- PESANAN BERJALAN -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">◷</div>
                        <h3>Pesanan Berjalan</h3>
                    </div>
                    <div class="stat-number">{{ $pesananBerjalan }}</div>
                    <p class="stat-note">Pesanan yang masih berlangsung</p>
                </div>

                <!-- TOTAL PELANGGAN -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">♙</div>
                        <h3>Total Pelanggan</h3>
                    </div>
                    <div class="stat-number">{{ $totalPelanggan }}</div>
                    <p class="stat-note">Seluruh pelanggan terdaftar</p>
                </div>

                <!-- TOTAL KARYAWAN -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">♙</div>
                        <h3>Total Karyawan</h3>
                    </div>
                    <div class="stat-number">{{ $totalKaryawan }}</div>
                    <p class="stat-note">Seluruh karyawan terdaftar</p>
                </div>

                <!-- KARYAWAN AKTIF -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon gold">✦</div>
                        <h3>Karyawan Aktif</h3>
                    </div>
                    <div class="stat-number">{{ $karyawanAktif }}</div>
                    <p class="stat-note">Karyawan dengan status aktif</p>
                </div>

                <!-- GAJI SUDAH DIBAYAR -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon">✓</div>
                        <h3>Gaji Sudah Dibayar</h3>
                    </div>
                    <div class="stat-number">
                        Rp {{ number_format($gajiSudahDibayar, 0, ',', '.') }}
                    </div>
                    <p class="stat-note">Total penggajian berstatus dibayar</p>
                </div>

                <!-- GAJI BELUM DIBAYAR -->
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon gold">◷</div>
                        <h3>Gaji Belum Dibayar</h3>
                    </div>
                    <div class="stat-number">
                        Rp {{ number_format($gajiBelumDibayar, 0, ',', '.') }}
                    </div>
                    <p class="stat-note">Total penggajian yang belum dibayar</p>
                </div>

            </section>

            <!-- GRAFIK DAN PESANAN -->
            <section class="dashboard-grid">

                <div class="panel">
                    <div class="panel-header">
                        <h3>Ringkasan Penjualan</h3>
                        <span>7 Hari Terakhir</span>
                    </div>

                    <div class="chart-legend">
                        <span><i class="legend-dot" style="background:#315e40"></i>Pendapatan</span>
                        <span><i class="legend-dot" style="background:#c69d45"></i>Pesanan</span>
                    </div>

                    
                    
                    @php
                        $maksPendapatan = max((float) $grafikPenjualan->max('pendapatan'), 1);
                        $maksPesanan = max((int) $grafikPenjualan->max('pesanan'), 1);

                        $formatRupiah = function ($nilai) {
                            if ($nilai >= 1000000) {
                                return 'Rp ' . number_format($nilai / 1000000, 1, ',', '.') . ' jt';
                            }

                            if ($nilai >= 1000) {
                                return 'Rp ' . number_format($nilai / 1000, 0, ',', '.') . ' rb';
                            }

                            return 'Rp ' . number_format($nilai, 0, ',', '.');
                        };
                    @endphp

                    <div class="chart-wrapper">

                        <div class="chart-axis chart-axis-left">
                            @foreach ([1, 0.75, 0.5, 0.25, 0] as $skala)
                                <span>{{ $formatRupiah($maksPendapatan * $skala) }}</span>
                            @endforeach
                        </div>

                        <div class="chart-main">
                            <div class="chart-gridlines">
                                @foreach (range(0, 4) as $garis)
                                    <div></div>
                                @endforeach
                            </div>

                            <div class="chart-columns">
                                @foreach ($grafikPenjualan as $item)
                                    <div class="chart-column">
                                        <div class="chart-bars">

                                            <div
                                                class="chart-bar"
                                                title="Pendapatan: Rp {{ number_format($item['pendapatan'], 0, ',', '.') }}"
                                                style="height: {{ ($item['pendapatan'] / $maksPendapatan) * 100 }}%">
                                            </div>

                                            <div
                                                class="chart-bar chart-bar-orders"
                                                title="Pesanan: {{ $item['pesanan'] }}"
                                                style="height: {{ ($item['pesanan'] / $maksPesanan) * 100 }}%">
                                            </div>

                                        </div>

                                        <span>{{ $item['label'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        
                        <div class="chart-axis chart-axis-right">
                            @foreach ([1, 0.75, 0.5, 0.25, 0] as $skala)
                                <span>
                                    @if ($loop->first || $loop->last || $maksPesanan >= 4)
                                        {{ (int) round($maksPesanan * $skala) }}
                                    @endif
                                </span>
                            @endforeach
                        </div>

                    </div>


                </div>

                <div class="panel">
                    <div class="panel-header">
                        <h3>Pesanan Terbaru</h3>
                        <span>Lihat Semua →</span>
                    </div>

                  <div class="order-list">
                        @forelse ($pesananTerbaru as $pesanan)
                            @php
                                $statusClass = match ($pesanan->status) {
                                    'selesai' => 'success',
                                    'dibatalkan' => 'danger',
                                    default => 'pending',
                                };
                            @endphp

                            <div class="order-item">
                                <div class="order-icon">▣</div>

                                <div class="order-info">
                                    <h4>{{ $pesanan->nama_acara }}</h4>
                                    <p>
                                        Pesanan #{{ $pesanan->id }}
                                        · {{ $pesanan->user?->nama ?? 'Pelanggan' }}
                                    </p>
                                </div>

                                <span class="status {{ $statusClass }}">
                                    {{ ucfirst($pesanan->status) }}
                                </span>
                            </div>
                        @empty
                            <p>Belum ada pesanan terbaru.</p>
                        @endforelse
                    </div>
                </div>

            </section>

            <!-- LAPORAN DAN AKTIVITAS -->
            <section class="dashboard-grid">

                <div class="panel">
                    <div class="panel-header">
                        <h3>Laporan Bulanan</h3>
                        <span>{{ now()->translatedFormat('F Y') }}</span>
                    </div>

                   <div class="report-total">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </div>
                    <p class="report-note">Ringkasan pendapatan bulanan</p>

                    <div class="mini-chart">
                        <div class="mini-chart-scale">
                            <span>Rp {{ number_format($maksPendapatanBulanan, 0, ',', '.') }}</span>
                            <span>Rp {{ number_format($maksPendapatanBulanan * 0.5, 0, ',', '.') }}</span>
                            <span>Rp 0</span>
                        </div>

                        <div class="mini-chart-content">
                            <div class="mini-bars">
                                @foreach ($grafikBulanan as $item)
                                    <span
                                        title="{{ $item['label'] }}: Rp {{ number_format($item['pendapatan'], 0, ',', '.') }}"
                                        style="height: {{ $item['tinggi'] }}%;">
                                    </span>
                                @endforeach
                            </div>

                            <div class="mini-chart-labels">
                                @foreach ($grafikBulanan as $item)
                                    <span>{{ $item['label'] }}</span>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <h3>Aktivitas Sistem</h3>
                        <span>Terbaru</span>
                    </div>

                   <div class="activity-list">

                        {{-- Aktivitas Pesanan --}}
                        <div class="activity-item">
                            <div class="order-icon">▣</div>

                            <div class="activity-info">
                                <h4>
                                    {{ $aktivitasPesanan
                                        ? 'Pesanan #' . $aktivitasPesanan->id . ' dibuat'
                                        : 'Belum Ada Pesanan' }}
                                </h4>

                                <p>
                                    {{ $aktivitasPesanan
                                        ? $aktivitasPesanan->nama_acara . ' · ' . $aktivitasPesanan->created_at->diffForHumans()
                                        : 'Belum ada aktivitas pesanan' }}
                                </p>
                            </div>

                            <span class="status success">
                                {{ $aktivitasPesanan ? ucfirst($aktivitasPesanan->status) : 'Kosong' }}
                            </span>
                        </div>

                        {{-- Aktivitas Pembayaran --}}
                        <div class="activity-item">
                            <div class="order-icon">◆</div>

                            <div class="activity-info">
                                <h4>
                                    {{ $aktivitasPembayaran
                                        ? 'Pembayaran #' . $aktivitasPembayaran->id
                                        : 'Belum Ada Pembayaran' }}
                                </h4>

                                <p>
                                    {{ $aktivitasPembayaran
                                        ? 'Rp ' . number_format($aktivitasPembayaran->jumlah_bayar, 0, ',', '.') . ' · ' . $aktivitasPembayaran->created_at->diffForHumans()
                                        : 'Belum ada aktivitas pembayaran' }}
                                </p>
                            </div>

                            <span class="status {{ $aktivitasPembayaran && $aktivitasPembayaran->status_pembayaran === 'terverifikasi' ? 'success' : 'pending' }}">
                                {{ $aktivitasPembayaran ? ucfirst($aktivitasPembayaran->status_pembayaran) : 'Kosong' }}
                            </span>
                        </div>

                    </div>
                </div>

            </section>
            
        <!-- AKTIVITAS KARYAWAN BULANAN -->
        <section class="employee-activity">

            <div class="panel">

                <div class="panel-header">
                    <h3>Aktivitas Karyawan Bulanan</h3>
                    <span>Pemantauan Penugasan</span>
                </div>

                <!-- FILTER BULAN DAN TAHUN -->
                <form action="{{ route('owner.dashboard') }}" method="GET"
                    style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:25px;">

                    <select name="bulan" style="padding:11px 14px; border:1px solid #ddd; border-radius:8px;">
                        @foreach (range(1, 12) as $bulan)
                            <option value="{{ sprintf('%02d', $bulan) }}"
                                {{ $bulanAktivitas == sprintf('%02d', $bulan) ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>

                    <select name="tahun" style="padding:11px 14px; border:1px solid #ddd; border-radius:8px;">
                        @foreach (range(now()->year - 2, now()->year + 1) as $tahun)
                            <option value="{{ $tahun }}"
                                {{ $tahunAktivitas == $tahun ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit"
                            style="padding:11px 20px; background:#315e40; color:white; border:0; border-radius:8px; cursor:pointer;">
                        Tampilkan
                    </button>
                </form>

                <!-- TABEL AKTIVITAS -->
                <div style="overflow-x:auto;">

                    <table style="width:100%; border-collapse:collapse; min-width:650px;">

                        <thead>
                            <tr style="background:#f5f2e9; text-align:left;">
                                <th style="padding:14px;">Karyawan</th>
                                <th style="padding:14px;">Total Tugas</th>
                                <th style="padding:14px;">Menunggu</th>
                                <th style="padding:14px;">Berlangsung</th>
                                <th style="padding:14px;">Selesai</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($aktivitasKaryawanBulanan as $aktivitas)

                                <tr style="border-bottom:1px solid #eee;">

                                    <td style="padding:14px;">
                                        <strong>
                                            {{ $aktivitas['karyawan']?->user?->nama ?? 'Karyawan' }}
                                        </strong>

                                        <br>

                                        <small>
                                            {{ $aktivitas['karyawan']?->jabatan?->nama_jabatan ?? '-' }}
                                        </small>
                                    </td>

                                    <td style="padding:14px;">
                                        {{ $aktivitas['total_tugas'] }}
                                    </td>

                                    <td style="padding:14px;">
                                        {{ $aktivitas['tugas_menunggu'] }}
                                    </td>

                                    <td style="padding:14px;">
                                        {{ $aktivitas['tugas_berlangsung'] }}
                                    </td>

                                    <td style="padding:14px;">
                                        {{ $aktivitas['tugas_selesai'] }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" style="padding:25px; text-align:center;">
                                        Belum ada aktivitas karyawan pada periode ini.
                                    </td>
                                </tr>

                            @endforelse
                        </tbody>

                    </table>

                </div>

            </div>

                </section>

        </div> {{-- Penutup content --}}

        <footer class="footer">
            © {{ date('Y') }} Queenvi Catering · Panel Owner
        </footer>

    </main>

</div>
