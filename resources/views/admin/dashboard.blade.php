<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Queenvi Catering</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --green: #173f35;
            --green-light: #245648;
            --cream: #f7f5ef;
            --gold: #c5a15b;
            --gold-light: #f3e8cd;
            --text: #26382f;
            --muted: #829087;
            --white: #ffffff;
            --border: #e9e5da;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font: inherit;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            flex-shrink: 0;
            background: var(--green);
            color: #fff8e9;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
            border-bottom: 1px solid rgba(255,255,255,.14);
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            background: var(--gold-light);
            color: var(--green);
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 24px;
        }

        .brand h2 {
            font-size: 19px;
            letter-spacing: .2px;
        }

        .brand p {
            font-size: 10px;
            color: #d8c69d;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        .nav-label {
            margin: 28px 12px 12px;
            color: #a9c0b4;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.8px;
        }

        .nav-menu {
            display: grid;
            gap: 7px;
        }

        .nav-menu a {
            padding: 13px 14px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: #dbe6df;
            transition: .2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: var(--green-light);
            color: #fff8e9;
        }

        .nav-menu a.active {
            border-left: 3px solid var(--gold);
        }

        .nav-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .sidebar-note {
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .sidebar-note strong {
            font-size: 12px;
            color: #f3dfae;
        }

        .sidebar-note p {
            color: #d4dfd7;
            font-size: 11px;
            line-height: 1.7;
            margin-top: 8px;
        }

        .logout {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 9px;
            background: transparent;
            color: #fff8e9;
            cursor: pointer;
            text-align: left;
        }

        .logout:hover {
            background: rgba(255,255,255,.1);
        }

        /* KONTEN UTAMA */
        .main {
            flex: 1;
            min-width: 0;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--gold-light);
            color: var(--green);
            display: grid;
            place-items: center;
            font-weight: bold;
            font-size: 17px;
        }

        .admin-profile strong {
            font-size: 13px;
            display: block;
        }

        .admin-profile span {
            font-size: 11px;
            color: var(--muted);
            display: block;
            margin-top: 4px;
        }

        .content {
            max-width: 1500px;
            margin: auto;
            padding: 30px 34px 40px;
        }

        /* SAPAAN */
        .hero {
            position: relative;
            overflow: hidden;
            padding: 30px;
            border-radius: 18px;
            color: #fff8e9;
            background: linear-gradient(115deg, #173f35, #285c49);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .hero::after {
            content: "✦";
            position: absolute;
            right: 35px;
            top: -45px;
            font-size: 190px;
            color: rgba(255,255,255,.06);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-label {
            color: #e5cf9c;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: clamp(24px, 3vw, 34px);
            margin-bottom: 12px;
        }

        .hero p {
            font-size: 13px;
            line-height: 1.8;
            color: #e1e9e2;
            max-width: 520px;
        }

        .hero-badge {
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 14px;
            padding: 17px 20px;
            min-width: 155px;
        }

        .hero-badge span {
            display: block;
            font-size: 10px;
            color: #e5cf9c;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .hero-badge strong {
            font-size: 14px;
        }

        /* JUDUL BAGIAN */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 15px;
            margin-bottom: 18px;
        }

        .section-heading h2 {
            font-size: 19px;
            color: var(--green);
            margin-bottom: 7px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .section-label {
            color: #a47d2d !important;
            font-size: 10px !important;
            font-weight: bold;
            letter-spacing: 1.7px;
            margin-bottom: 7px;
        }

        /* STATISTIK */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 21px;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(23,63,53,.06);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: #edf3ee;
            color: var(--green);
            border-radius: 12px;
            font-size: 21px;
        }

        .stat-icon.gold {
            background: #f8f0df;
            color: #a47d2d;
        }

        .stat-tag {
            background: #f5f2e9;
            color: #92743b;
            padding: 5px 8px;
            border-radius: 20px;
            font-size: 9px;
            white-space: nowrap;
        }

        .stat-card h3 {
            color: var(--muted);
            font-size: 12px;
            font-weight: normal;
            margin-bottom: 10px;
        }

        .stat-number {
            color: var(--green);
            font-size: 29px;
            font-weight: bold;
        }

        .stat-description {
            color: #9aa39c;
            font-size: 10px;
            margin-top: 9px;
            line-height: 1.5;
        }

        /* MENU PENGELOLAAN */
        .management-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .management-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            transition: .2s;
        }

        .management-card:hover {
            border-color: #c8b37f;
            box-shadow: 0 8px 22px rgba(23,63,53,.05);
        }

        .management-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: #edf3ee;
            color: var(--green);
            font-size: 23px;
            margin-bottom: 18px;
        }

        .management-icon.gold {
            background: #f8f0df;
            color: #a47d2d;
        }

        .management-card h3 {
            font-size: 14px;
            margin-bottom: 9px;
            color: var(--green);
        }

        .management-card p {
            font-size: 11px;
            line-height: 1.8;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .management-footer {
            border-top: 1px solid #f0ede5;
            padding-top: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .coming-soon {
            color: #9b7a39;
            background: #f8f0df;
            border-radius: 20px;
            padding: 8px 12px;
            font-size: 10px;
            cursor: pointer;
            display: inline-block;
            position: relative;
            z-index: 10;
        }

        .arrow {
            color: var(--green);
            font-size: 20px;
        }

        
        /* AKTIVITAS */
        .activity-panel {
            background: #fff;
            border: 1px solid #eee8dc;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 6px 22px rgba(44, 57, 45, .04);
        }

        .activity-header {
            padding: 23px 26px;
            border-bottom: 1px solid #f0ece4;
            background: linear-gradient(135deg, #fff 0%, #fbfaf6 100%);
        }

        .activity-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 600;
            color: #193c2d;
            margin-bottom: 7px;
        }

        .activity-header p {
            color: #92988f;
            font-size: 12px;
        }

        .activity-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            padding: 22px 25px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px;
            background: #fdfcf9;
            border: 1px solid #f0ece4;
            border-radius: 15px;
            transition: .2s ease;
            min-width: 0;
        }

        .activity-item:hover {
            border-color: #d9c69f;
            background: #faf8f1;
            transform: translateY(-2px);
        }

        .activity-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: #edf3ee;
            color: #315b43;
            font-size: 19px;
        }

        .activity-info {
            flex: 1;
            min-width: 0;
        }

        .activity-info h4 {
            color: #263d30;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .activity-info p {
            color: #969b93;
            font-size: 10px;
        }

      .activity-status {
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
            text-transform: capitalize;
        }

        /* HIJAU */
        .status-success {
            background: #e7f3e9;
            color: #287344;
        }

        /* ORANYE */
        .status-pending {
            background: #fff1dc;
            color: #b7791f;
        }

        /* MERAH */
        .status-danger {
            background: #fbe8e8;
            color: #bd4141;
        }

        /* NETRAL */
        .status-neutral {
            background: #f0f0ed;
            color: #777970;
        }

        .activity-empty {
            text-align: center;
            padding: 40px 20px;
            grid-column: 1 / -1;
        }

        .empty-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #f1f5ef;
            color: #315b43;
            font-size: 25px;
            margin: 0 auto 14px;
        }

        .activity-empty h4 {
            font-size: 13px;
            color: #263d30;
            margin-bottom: 8px;
        }

        .activity-empty p {
            font-size: 11px;
            color: #92988f;
            line-height: 1.8;
        }


        @media (max-width: 1100px) {
            .sidebar {
                width: 220px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .management-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                padding-bottom: 18px;
            }

            .nav-label,
            .sidebar-bottom {
                display: none;
            }

            .nav-menu {
                display: flex;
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
                padding: 17px 20px;
            }

            .content {
                padding: 22px 16px;
            }

            .hero {
                padding: 23px;
            }

            .hero-badge {
                display: none;
            }

            .stats-grid,
            .management-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 18px;
            }

            .activity-list {
                grid-template-columns: 1fr;
                padding: 15px;
            }
        }

        /* PEMANTAUAN PENUGASAN */
        .assignment-panel {
            background: #fff;
            border: 1px solid #e9e6dc;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 30px;
            box-shadow: 0 4px 16px rgba(24, 55, 43, 0.04);
        }

        .assignment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .assignment-header h2 {
            color: #174b38;
            font-size: 19px;
            margin: 0 0 6px;
            font-family: 'Playfair Display', serif;
        }

        .assignment-header p {
            color: #858b83;
            font-size: 13px;
            margin: 0;
        }

        .assignment-filter {
            display: flex;
            gap: 9px;
        }

        .assignment-filter select {
            border: 1px solid #deded2;
            background: #fafaf6;
            color: #28533f;
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 13px;
            outline: none;
            cursor: pointer;
        }

        .assignment-summary {
            color: #8b8065;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .assignment-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .assignment-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .assignment-table th {
            background: #f5f6f0;
            color: #54705d;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            text-align: left;
            padding: 14px 12px;
            font-weight: 700;
        }

        .assignment-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #f0f0e9;
            color: #59635b;
            font-size: 13px;
        }

        .assignment-table td strong {
            color: #244b38;
        }

        .assignment-status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .assignment-status.status-menunggu {
            background: #fff4dc;
            color: #a77922;
        }

        .assignment-status.status-berlangsung {
            background: #e5f1e9;
            color: #28734a;
        }

        .assignment-status.status-selesai {
            background: #e8edf8;
            color: #526b9b;
        }

        .assignment-empty {
            text-align: center;
            padding: 30px !important;
            color: #999 !important;
        }

        @media (max-width: 700px) {
            .assignment-panel {
                padding: 17px;
            }

            .assignment-filter {
                width: 100%;
            }

            .assignment-filter select {
                flex: 1;
            }
        }

        /* HERO ADMIN PREMIUM */
        .hero {
            align-items: flex-start;
            min-height: 205px;
            padding: 25px 35px;
        }

        .hero-content {
            padding-top: 42px;
            max-width: 620px;
        }

        .hero-profile {
            position: absolute;
            top: 70px;
            right: 28px;
            z-index: 3;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 15px;
            border-radius: 12px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
        }

        .hero-profile .avatar {
            width: 39px;
            height: 39px;
            background: #f3e8cd;
            color: #173f35;
        }

        .hero-profile strong {
            display: block;
            color: #fff8e9;
            font-size: 12px;
        }

        .hero-profile span {
            display: block;
            color: #e5cf9c;
            font-size: 10px;
            margin-top: 4px;
        }

        .hero-tagline {
            margin-top: 20px;
            color: #e5cf9c;
            font-size: 10px;
            letter-spacing: 1px;
        }

        .hero-tagline span {
            margin: 0 5px;
        }

        .hero-flower {
            position: absolute;
            color: rgba(229, 207, 156, .23);
            pointer-events: none;
        }

        .flower-one {
            right: 35px;
            bottom: 12px;
            font-size: 75px;
        }

        .flower-two {
            right: 130px;
            bottom: 65px;
            font-size: 35px;
        }

        @media (max-width: 700px) {
            .hero {
                padding: 25px;
                padding-top: 95px;
            }

            .hero-content {
                padding-top: 5px;
            }

            .hero-profile {
                top: 18px;
                left: 22px;
                right: auto;
            }
        }

    </style>
</head>

<body>
<div class="layout">

    <!-- SIDEBAR -->
            <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">✦</div>
                <div>
                    <h2>Queenvi Catering</h2>
                    <p>ADMINISTRATION</p>
                </div>
            </div>

                <p class="nav-label">MENU UTAMA</p>

            <nav class="nav-menu">
                <a href="{{ url('/admin/dashboard') }}"
                class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">⌂</span>
                    Dashboard
                </a>

                <a href="{{ url('/admin/pesanan') }}">
                    <span class="nav-icon">▤</span>
                    Pesanan Pelanggan
                </a>

                <a href="{{ url('/admin/pembayaran') }}">
                    <span class="nav-icon">▣</span>
                    Pembayaran
                </a>

                <a href="{{ url('/admin/kalender') }}"
                class="{{ request()->is('admin/kalender') ? 'active' : '' }}">
                    <span class="nav-icon">▦</span>
                    Jadwal Kalender
                </a>

                <a href="{{ url('/admin/dashboard#aktivitas') }}">
                    <span class="nav-icon">◷</span>
                    Aktivitas Terbaru
                </a>
            </nav>

            <p class="nav-label">MANAJEMEN</p>

                <nav class="nav-menu">
                    <a href="{{ url('/admin/menu') }}">
                        <span class="nav-icon">♧</span>
                        Kelola Menu
                    </a>

                    <a href="{{ url('/admin/paket') }}">
                        <span class="nav-icon">♙</span>
                        Kelola Paket
                    </a>

                    <a href="{{ url('/admin/kategori') }}">
                        <span class="nav-icon">▦</span>
                        Kategori Menu
                    </a>

                    <a href="{{ url('/admin/pelanggan') }}">
                        <span class="nav-icon">♙</span>
                        Kelola Pelanggan
                    </a>

                    <a href="{{ url('/admin/karyawan') }}">
                        <span class="nav-icon">♙</span>
                        Kelola Karyawan
                    </a>

                    <a href="{{ url('/admin/penugasan') }}">
                        <span class="nav-icon">✦</span>
                        Kelola Penugasan
                    </a>
                </nav>

            <p class="nav-label">LAPORAN</p>

            <nav class="nav-menu">
                <a href="{{ url('/admin/laporan') }}">
                    <span class="nav-icon">▤</span>
                    Laporan Operasional
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="sidebar-note">
                    <strong>Queenvi Catering</strong>
                    <p>
                        Kelola pesanan dan layanan catering
                        dengan mudah melalui satu dashboard.
                    </p>
                </div>

                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout">
                        ↪ &nbsp; Keluar dari Akun
                    </button>
                </form>
            </div>
        </aside>
    <!-- KONTEN -->
    <div class="main">
        
        <main class="content" id="ringkasan">

        <!-- SAPAAN ADMIN -->
        <section class="hero">

            <div class="hero-profile">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->nama ?? 'A', 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->nama ?? 'Admin Queenvi' }}</strong>
                    <span>Administrator</span>
                </div>
            </div>

            <div class="hero-content">
                <p class="hero-label">SELAMAT DATANG KEMBALI</p>

                <h1>Halo, {{ auth()->user()->nama ?? 'Admin' }}! ✨</h1>

                <p>
                    Selamat datang di pusat pengelolaan Queenvi Catering.
                    Pantau pesanan, kelola layanan, dan siapkan pengalaman
                    catering terbaik bagi setiap pelanggan.
                </p>

                <div class="hero-tagline">
                    ✦ &nbsp; ADMINISTRATION PANEL
                    <span>·</span>
                    Kelola dengan mudah
                </div>
            </div>

            <div class="hero-flower flower-one">✿</div>
            <div class="hero-flower flower-two">❀</div>

        </section>

            <!-- STATISTIK DASHBOARD -->
            <section>
                <div class="section-heading">
                    <div>
                        <p class="section-label">RINGKASAN OPERASIONAL</p>
                        <h2>Statistik Dashboard</h2>
                        <p>Ringkasan informasi utama Queenvi Catering.</p>
                    </div>
                </div>
                
                <div class="stats-grid">

                    <!-- TOTAL PESANAN -->
                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon">▤</div>
                            <span class="stat-tag">Pesanan</span>
                        </div>
                        <h3>Total Pesanan</h3>
                        <div class="stat-number">{{ $totalPesanan }}</div>
                        <p class="stat-description">Jumlah seluruh pesanan pelanggan</p>
                    </article>

                    <!-- MENUNGGU KONFIRMASI -->
                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon gold">◷</div>
                            <span class="stat-tag">Perlu ditinjau</span>
                        </div>
                        <h3>Menunggu Konfirmasi</h3>
                        <div class="stat-number">{{ $menungguKonfirmasi }}</div>
                        <p class="stat-description">Pesanan yang menunggu keputusan admin</p>
                    </article>

                    <!-- PERLU VERIFIKASI -->
                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon">▣</div>
                            <span class="stat-tag">Pembayaran</span>
                        </div>
                        <h3>Perlu Verifikasi</h3>
                        <div class="stat-number">{{ $perluVerifikasi }}</div>
                        <p class="stat-description">Pembayaran yang belum diperiksa</p>
                    </article>

                    <!-- PENDAPATAN -->
                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon gold">Rp</div>
                            <span class="stat-tag">Pendapatan</span>
                        </div>
                        <h3>Pendapatan Terverifikasi</h3>
                        <div class="stat-number" style="font-size:24px;">
                            Rp {{ number_format($pendapatanTerverifikasi, 0, ',', '.') }}
                        </div>
                        <p class="stat-description">Total pembayaran yang telah diverifikasi</p>
                    </article>

                    <!-- PESANAN DIBATALKAN -->
                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon gold">✕</div>
                            <span class="stat-tag">Pembatalan</span>
                        </div>
                        <h3>Pesanan Dibatalkan</h3>
                        <div class="stat-number">{{ $pesananDibatalkan }}</div>
                        <p class="stat-description">Jumlah pesanan yang dibatalkan</p>
                    </article>

                    <!-- PENUGASAN MENUNGGU -->
                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon gold">◷</div>
                            <span class="stat-tag">Penugasan</span>
                        </div>
                        <h3>Penugasan Menunggu</h3>
                        <div class="stat-number">{{ $penugasanMenunggu }}</div>
                        <p class="stat-description">Penugasan yang belum dikerjakan</p>
                    </article>

                    <!-- PENUGASAN BERLANGSUNG -->
                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon">⚙</div>
                            <span class="stat-tag">Berlangsung</span>
                        </div>
                        <h3>Sedang Dikerjakan</h3>
                        <div class="stat-number">{{ $penugasanBerlangsung }}</div>
                        <p class="stat-description">Penugasan yang sedang dikerjakan karyawan</p>
                    </article>

                    <!-- PENUGASAN SELESAI -->
                    <article class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon">✓</div>
                            <span class="stat-tag">Selesai</span>
                        </div>
                        <h3>Penugasan Selesai</h3>
                        <div class="stat-number">{{ $penugasanSelesai }}</div>
                        <p class="stat-description">Penugasan yang telah diselesaikan</p>
                    </article>

                </div>

            </section>

            <!-- PEMANTAUAN PENUGASAN KARYAWAN -->
            <section class="assignment-panel">

                <div class="assignment-header">
                    <div>
                        <h2>Pemantauan Penugasan Karyawan</h2>
                        <p>Pantau perkembangan pekerjaan karyawan setiap bulan.</p>
                    </div>

                    <form method="GET" action="{{ url('/admin/dashboard') }}" class="assignment-filter">
                        <select name="bulan" onchange="this.form.submit()">
                            @foreach (range(1, 12) as $bulan)
                                <option value="{{ $bulan }}"
                                    {{ (int) $bulanPemantauan === $bulan ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                                </option>
                            @endforeach
                        </select>

                        <select name="tahun" onchange="this.form.submit()">
                            @foreach (range(now()->year - 2, now()->year + 1) as $tahun)
                                <option value="{{ $tahun }}"
                                    {{ (int) $tahunPemantauan === $tahun ? 'selected' : '' }}>
                                    {{ $tahun }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="assignment-summary">
                    {{ $pemantauanPenugasan->count() }} penugasan pada
                    {{ \Carbon\Carbon::create()->month((int) $bulanPemantauan)->translatedFormat('F') }}
                    {{ $tahunPemantauan }}
                </div>

                <div class="assignment-table-wrapper">
                    <table class="assignment-table">
                        <thead>
                            <tr>
                                <th>Karyawan</th>
                                <th>Pesanan</th>
                                <th>Tugas</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pemantauanPenugasan as $item)
                                <tr>
                                    <td>
                                        <strong>
                                            {{ $item->karyawan->user->nama ?? 'Nama tidak tersedia' }}
                                        </strong>
                                    </td>

                                    <td>
                                        Pesanan #{{ $item->order_id }}
                                    </td>

                                    <td>{{ $item->tugas ?? '-' }}</td>

                                    <td>
                                        {{ $item->tanggal_mulai
                                            ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        {{ $item->tanggal_selesai
                                            ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        <span class="assignment-status status-{{ $item->status }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="assignment-empty">
                                        Belum ada penugasan karyawan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </section>

            <!-- AKTIVITAS TERBARU -->
            <section id="aktivitas">

                <div class="section-heading">
                    <div>
                        <p class="section-label">PEMANTAUAN</p>
                        <h2>Aktivitas Terbaru</h2>
                        <p>Ringkasan aktivitas pesanan dan pembayaran.</p>
                    </div>
                </div>

                <div class="activity-panel">

                    <div class="activity-list">
                        @forelse ($aktivitas as $item)
                            <div class="activity-item">

                                <div class="activity-icon">
                                    {{ $item['jenis'] === 'Pesanan' ? '▤' : '◆' }}
                                </div>

                                <div class="activity-info">
                                    <h4>{{ $item['judul'] }}</h4>
                                    <p>
                                        {{ $item['jenis'] }}
                                        ·
                                        {{ $item['waktu']->format('d M Y, H:i') }}
                                    </p>
                                </div>

                                @php
                                $status = strtolower($item['status'] ?? '');

                                $statusClass = match ($status) {
                                    'selesai', 'terverifikasi', 'lunas', 'dikonfirmasi' => 'status-success',
                                    'menunggu', 'diproses', 'proses' => 'status-pending',
                                    'dibatalkan', 'batal', 'ditolak' => 'status-danger',
                                    default => 'status-neutral',
                                };
                            @endphp

                            <span class="activity-status {{ $statusClass }}">
                                {{ ucfirst(str_replace('_', ' ', $item['status'] ?? '-')) }}
                            </span>
                            </div>
                        @empty
                            <div class="activity-empty">
                                <div class="empty-icon">◷</div>
                                <h4>Belum ada aktivitas untuk ditampilkan</h4>
                                <p>Aktivitas pesanan dan pembayaran akan muncul di sini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </section>

            <footer class="footer">
                © {{ date('Y') }} Queenvi Catering · Panel Administrasi
            </footer>

        </main>

        </main>
    </div>
</div>
</body>
</html>
