<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Karyawan | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #123b2d;
            --green-light: #245a43;
            --gold: #c5a56a;
            --cream: #f8f5ed;
            --white: #fffefa;
            --text: #263a30;
            --muted: #89938a;
            --border: #e9e4d8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            overflow-x: hidden;
        }

        /* DEKORASI BUNGA */

        .flower {
            position: fixed;
            z-index: 0;
            pointer-events: none;
            color: rgba(197,165,106,.16);
            animation: floatFlower 8s ease-in-out infinite;
        }

        .flower.one {
            top: 100px;
            right: 25px;
            font-size: 75px;
        }

        .flower.two {
            bottom: 70px;
            left: 15px;
            font-size: 85px;
            animation-delay: 2s;
        }

        .flower.three {
            top: 55%;
            right: 8%;
            font-size: 40px;
            animation-delay: 4s;
        }

        @keyframes floatFlower {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-18px) rotate(15deg);
            }
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 255px;
            height: 100vh;
            background: var(--green);
            padding: 30px 22px;
            color: white;
            z-index: 10;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            color: #e4c991;
            letter-spacing: 1px;
        }

        .brand-sub {
            font-size: 10px;
            letter-spacing: 3px;
            color: #d6d0bd;
            margin-top: 5px;
        }

        .side-line {
            height: 1px;
            background: rgba(255,255,255,.15);
            margin: 30px 0;
        }

        .menu-label {
            font-size: 10px;
            letter-spacing: 2px;
            color: #b8c7b9;
            margin-bottom: 13px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .menu a {
            display: block;
            color: #d9e1d9;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 13px;
            transition: .3s;
            border-left: 3px solid transparent;
        }

        .menu a:hover {
            padding-left: 22px;
            background: rgba(255,255,255,.10);
            color: #e8cb91;
        }

        .menu a.active {
            background: rgba(197,165,106,.17);
            color: #e8cb91;
            border-left-color: var(--gold);
        }

        .side-bottom {
            margin-top: auto;
        }

        .logout {
            width: 100%;
            border: 1px solid rgba(255,255,255,.25);
            background: transparent;
            color: white;
            padding: 13px;
            border-radius: 10px;
            cursor: pointer;
            font-family: inherit;
            transition: .3s;
        }

        .logout:hover {
            background: #a64c45;
            border-color: #a64c45;
        }

        /* KONTEN UTAMA */

        .main {
            margin-left: 255px;
            padding: 35px 42px 50px;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        .page-view {
            display: none;
            animation: fadeIn .35s ease;
        }

        .page-view.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* HERO SELAMAT DATANG */

       .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #123b2d, #245a43);
            border-radius: 22px;
            padding: 38px 32px;
            color: white;
            margin-bottom: 28px;
            min-height: 230px;
            display: flex;
            align-items: center;
            box-shadow: 0 12px 30px rgba(18,59,45,.15);
        }

        .hero::before {
            content: "✿";
            position: absolute;
            right: 28%;
            top: -55px;
            font-size: 230px;
            color: rgba(225,201,145,.08);
            transform: rotate(20deg);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 570px;
            padding-right: 20px;
        }

        .hero small {
            color: #dfc994;
            letter-spacing: 2px;
            font-size: 10px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 600;
            line-height: 1.35;
            margin: 13px 0;
        }

        .hero p {
            color: #d9e5dc;
            font-size: 13px;
            line-height: 1.8;
        }

        .hero-decoration {
            color: #e2c58e;
            font-size: 11px;
            margin-top: 20px;
            letter-spacing: .5px;
        }

        /* PROFIL DI KANAN HERO */

        .hero-profile {
            position: absolute;
            z-index: 3;
            top: 25px;
            right: 27px;
            display: flex;
            align-items: center;
            gap: 11px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.20);
            padding: 9px 15px 9px 9px;
            border-radius: 40px;
            backdrop-filter: blur(8px);
        }

        .hero-avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #e8cb91;
            color: var(--green);
            display: grid;
            place-items: center;
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            border: 2px solid rgba(255,255,255,.65);
        }

        .hero-profile strong {
            display: block;
            color: white;
            font-size: 12px;
        }

        .hero-profile span {
            display: block;
            color: #e6d7b7;
            font-size: 10px;
            margin-top: 3px;
        }

        /* PANEL */

        .panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 18px rgba(40,50,35,.035);
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .panel-heading h2,
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            color: var(--green);
        }

        .panel-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        /* KALENDER */

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .calendar-header h3 {
            font-family: 'Playfair Display', serif;
            color: var(--green);
            font-size: 20px;
        }

        .calendar-buttons button {
            background: var(--green);
            border: none;
            color: white;
            padding: 9px 14px;
            border-radius: 8px;
            cursor: pointer;
            margin-left: 5px;
            transition: .2s;
        }

        .calendar-buttons button:hover {
            background: var(--gold);
            color: var(--green);
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
        }

        .day-name {
            text-align: center;
            color: var(--gold);
            font-size: 11px;
            font-weight: 700;
            padding: 10px 0;
        }

        .calendar-day {
            min-height: 72px;
            border: 1px solid #eee9df;
            border-radius: 10px;
            padding: 11px;
            font-size: 13px;
            cursor: pointer;
            background: #fffefa;
            transition: .2s;
            position: relative;
        }

        .calendar-day:hover:not(.empty) {
            border-color: var(--gold);
            transform: translateY(-2px);
        }

        .calendar-day.today {
            border: 2px solid var(--green);
            font-weight: 700;
        }

        /* KOTAK PENUH UNTUK TANGGAL BERTUGAS */

        .calendar-day.has-task {
            background: #e8d9b8;
            border: 1px solid #c5a56a;
            color: #123b2d;
            font-weight: 700;
        }

        .calendar-day.has-task:hover {
            background: #d8c397;
        }

        .calendar-day.selected {
            background: #123b2d;
            border: 1px solid #c5a56a;
            color: white;
            font-weight: 700;
        }

        .calendar-day.empty {
            border: none;
            background: transparent;
            cursor: default;
        }

        .calendar-note {
            display: flex;
            flex-wrap: wrap;
            gap: 17px;
            margin-top: 17px;
            font-size: 11px;
            color: var(--muted);
        }

        .legend {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .legend-box {
            width: 12px;
            height: 12px;
            border-radius: 3px;
        }

        .task-detail {
            margin-top: 22px;
            padding: 18px;
            background: #f8f5ed;
            border-radius: 12px;
            border-left: 3px solid var(--gold);
        }

        .task-detail h4 {
            color: var(--green);
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            margin-bottom: 10px;
        }

        /* DAFTAR TUGAS */

        .task-item {
            padding: 18px 0;
            border-bottom: 1px solid var(--border);
        }

        .task-item:last-child {
            border-bottom: none;
        }

        .task-top {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: flex-start;
        }

        .task-item h4 {
            color: var(--green);
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .task-item p {
            color: #68766d;
            font-size: 13px;
            line-height: 1.9;
        }

        .task-item p strong {
            color: #344b3d;
            font-weight: 600;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            white-space: nowrap;
            background: #f4ead3;
            color: #94723a;
        }

        .status.berlangsung {
            background: #e4eee8;
            color: #286447;
        }

        .status.selesai {
            background: #e8e8e8;
            color: #555;
        }

        /* PILIHAN STATUS PENUGASAN */
        .task-status {
            min-width: 165px;
        }

        .task-status label {
            display: block;
            color: #947b4e;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .task-status select {
            width: 100%;
            padding: 11px 32px 11px 13px;
            border: 1px solid #dfd2b5;
            border-radius: 12px;
            background: #faf8f1;
            color: #244b38;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            outline: none;
            cursor: pointer;
            transition: .25s ease;
        }

        .task-status select:hover {
            border-color: #b99a61;
            background: #f5f0e4;
        }

        .task-status select:focus {
            border-color: #245a43;
            box-shadow: 0 0 0 3px rgba(36,90,67,.10);
        }

        .task-status select option {
            background: #faf8f1;
            color: #244b38;
            padding: 10px;
        }

        /* TABEL GAJI */

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            text-align: left;
            color: #a58a57;
            font-size: 11px;
            padding: 14px;
            background: #f8f5ed;
            font-weight: 600;
        }

        td {
            padding: 15px 14px;
            font-size: 12px;
            border-bottom: 1px solid var(--border);
        }

        .salary-total {
            color: var(--green);
            font-weight: 700;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: var(--muted);
            font-size: 12px;
        }

        /* PROFIL */

        .profile-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .info-box {
            padding: 17px;
            background: #f8f5ed;
            border-radius: 11px;
        }

        .info-box small {
            color: var(--muted);
            font-size: 10px;
        }

        .info-box p {
            color: var(--green);
            font-weight: 600;
            font-size: 13px;
            margin-top: 7px;
        }

        .footer {
            text-align: center;
            color: #9b9e94;
            font-size: 10px;
            padding: 20px;
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 25px;
            }

            .hero h1 {
                font-size: 30px;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .side-line,
            .menu-label,
            .side-bottom {
                display: none;
            }

            .menu {
                flex-direction: row;
                flex-wrap: wrap;
                margin-top: 15px;
            }

            .menu a {
                padding: 9px;
                font-size: 11px;
            }

            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .hero {
                padding: 110px 23px 28px;
                min-height: 290px;
            }

            .hero-profile {
                top: 17px;
                right: 17px;
            }

            .hero h1 {
                font-size: 27px;
            }

            .calendar-day {
                min-height: 48px;
                padding: 7px;
                font-size: 11px;
            }

            .profile-info {
                grid-template-columns: 1fr;
            }
        }

        .brand-area {
            text-align: center;
        }

        .crown {
            color: #e4c991;
            font-size: 27px;
            margin-bottom: 2px;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: #e4c991;
            letter-spacing: 1px;
        }

        .brand-sub {
            font-size: 10px;
            letter-spacing: 3px;
            color: #d6d0bd;
            margin-top: 5px;
        }

    </style>
</head>

<body>

    <div class="flower one">✿</div>
    <div class="flower two">❀</div>
    <div class="flower three">✾</div>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand-area">
            <div class="crown">♛</div>
            <div class="brand">Queenvi</div>
            <div class="brand-sub">CATERING & EVENTS</div>
        </div>

        <div class="side-line"></div>

        <div class="menu-label">MENU KARYAWAN</div>

        <nav class="menu">

            <a href="#" class="active" data-view="dashboard">
                ✦ Dashboard
            </a>

            <a href="#" data-view="penugasan">
                ❖ Penugasan Saya
            </a>

            <a href="#" data-view="gaji">
                ♛ Riwayat Gaji
            </a>

            <a href="#" data-view="profil">
                ♙ Profil Saya
            </a>

        </nav>

        <div class="side-bottom">
            <div class="side-line"></div>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">
                    ↪ Keluar dari Akun
                </button>
            </form>
        </div>

    </aside>

    <main class="main">

        <!-- HALAMAN UTAMA -->
        <section class="page-view active" id="view-dashboard">

            <!-- KOTAK SELAMAT DATANG -->
            <section class="hero">

                <div class="hero-content">

                    <small>WELCOME TO QUEENVI CATERING</small>

                    <h1>
                        Selamat Datang,<br>
                        {{ $karyawan->user->nama ?? 'Karyawan' }} ✿
                    </h1>

                    <p>
                        Selamat bekerja dan berkarya bersama Queenvi Catering.
                        Pantau jadwal, selesaikan penugasan, dan lihat informasi
                        penggajianmu melalui halaman ini.
                    </p>

                    <div class="hero-decoration">
                        ✦ Elegance in Every Service · Excellence in Every Detail ✦
                    </div>

                </div>

                <!-- PROFIL BULAT DI KANAN ATAS -->
                <div class="hero-profile">

                    <div class="hero-avatar">
                        {{ strtoupper(substr($karyawan->user->nama ?? 'K', 0, 1)) }}
                    </div>

                    <div>
                        <strong>{{ $karyawan->user->nama ?? 'Karyawan' }}</strong>
                        <span>{{ $karyawan->jabatan->nama_jabatan ?? 'Karyawan' }}</span>
                    </div>

                </div>

            </section>

            <!-- KALENDER DI HALAMAN UTAMA -->
            <section class="panel">

                <div class="panel-heading">
                    <div>
                        <h2>✿ Kalender Jadwal Kerja</h2>
                        <p>Lihat jadwal penugasanmu setiap bulan.</p>
                    </div>
                </div>

                <div class="calendar-header">

                    <h3 id="monthYear"></h3>

                    <div class="calendar-buttons">
                        <button type="button" onclick="changeMonth(-1)">‹</button>
                        <button type="button" onclick="changeMonth(1)">›</button>
                    </div>

                </div>

                <div class="calendar-grid" id="calendar">

                    <div class="day-name">Min</div>
                    <div class="day-name">Sen</div>
                    <div class="day-name">Sel</div>
                    <div class="day-name">Rab</div>
                    <div class="day-name">Kam</div>
                    <div class="day-name">Jum</div>
                    <div class="day-name">Sab</div>

                </div>

                <div class="calendar-note">

                    <div class="legend">
                        <div class="legend-box" style="background:#e8d9b8;"></div>
                        Ada penugasan
                    </div>

                    <div class="legend">
                        <div class="legend-box" style="background:#123b2d;"></div>
                        Tanggal dipilih
                    </div>

                    <div class="legend">
                        <div class="legend-box" style="border:2px solid #123b2d;"></div>
                        Hari ini
                    </div>

                </div>

                <div class="task-detail" id="dayDetails">

                    <h4>Pilih tanggal kalender</h4>

                    <p style="font-size:12px;color:#89938a;">
                        Klik salah satu tanggal untuk melihat jadwal penugasan.
                    </p>

                </div>

            </section>

        </section>


        <!-- HALAMAN PENUGASAN -->
        <section class="page-view" id="view-penugasan">

            <div class="panel">

                <div class="panel-heading">
                    <div>
                        <h2>❖ Penugasan Saya</h2>
                        <p>Daftar pekerjaan yang diberikan kepadamu.</p>
                    </div>
                </div>

                @forelse($penugasan as $item)

                    <div class="task-item">

                        <div class="task-top">

                            <div>

                                <h4>
                                    {{ $item->order->nama_acara ?? 'Pesanan #' . $item->order_id }}
                                </h4>

                                <p>
                                    <strong>Tugas:</strong> {{ $item->tugas }}
                                </p>

                                @if($item->catatan)
                                    <p>
                                        <strong>Catatan:</strong> {{ $item->catatan }}
                                    </p>
                                @endif

                                <p>
                                    <strong>Mulai:</strong>
                                    {{ $item->tanggal_mulai ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y, H:i') : '-' }}
                                </p>

                                <p>
                                    <strong>Selesai:</strong>
                                    {{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y, H:i') : '-' }}
                                </p>

                            </div>

                            <div class="task-status">

                                <form action="{{ url('/karyawan/penugasan/' . $item->id . '/status') }}"
                                    method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <label>Status Penugasan</label>

                                    <select name="status" onchange="this.form.submit()">

                                        <option value="menunggu"
                                            {{ $item->status == 'menunggu' ? 'selected' : '' }}>
                                            Menunggu
                                        </option>

                                        <option value="berlangsung"
                                            {{ $item->status == 'berlangsung' ? 'selected' : '' }}>
                                            Berlangsung
                                        </option>

                                        <option value="selesai"
                                            {{ $item->status == 'selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>

                                    </select>

                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="empty">
                        Belum ada penugasan untuk saat ini. ✿
                    </div>

                @endforelse

            </div>

        </section>


        <!-- HALAMAN RIWAYAT GAJI -->
        <section class="page-view" id="view-gaji">

            <div class="panel">

                <div class="panel-heading">
                    <div>
                        <h2>♛ Riwayat Penggajian</h2>
                        <p>Informasi gaji berdasarkan periode pembayaran.</p>
                    </div>
                </div>

                <div class="table-wrap">

                    <table>

                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Gaji Pokok</th>
                                <th>Tunjangan</th>
                                <th>Potongan</th>
                                <th>Total Gaji</th>
                                <th>Status</th>
                                <th>Tanggal Bayar</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($riwayatGaji as $gaji)

                                <tr>

                                    <td>
                                        {{ $gaji->periode ? \Carbon\Carbon::parse($gaji->periode)->translatedFormat('F Y') : '-' }}
                                    </td>

                                    <td>
                                        Rp{{ number_format((float)$gaji->gaji_pokok, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        Rp{{ number_format((float)$gaji->tunjangan, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        Rp{{ number_format((float)$gaji->potongan, 0, ',', '.') }}
                                    </td>

                                    <td class="salary-total">
                                        Rp{{ number_format((float)$gaji->total_gaji, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="status {{ strtolower($gaji->status) === 'dibayar' ? 'selesai' : '' }}">
                                            {{ ucfirst($gaji->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $gaji->tanggal_bayar ? \Carbon\Carbon::parse($gaji->tanggal_bayar)->format('d M Y') : '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="empty">
                                        Belum ada riwayat penggajian. ✿
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </section>


        <!-- HALAMAN PROFIL -->
        <section class="page-view" id="view-profil">

            <div class="panel">

                <div class="panel-heading">
                    <div>
                        <h2>♙ Profil Saya</h2>
                        <p>Informasi data pribadi dan pekerjaanmu.</p>
                    </div>
                </div>

                <div class="profile-info">

                    <div class="info-box">
                        <small>Nama Karyawan</small>
                        <p>{{ $karyawan->user->nama ?? '-' }}</p>
                    </div>

                    <div class="info-box">
                        <small>Jabatan</small>
                        <p>{{ $karyawan->jabatan->nama_jabatan ?? '-' }}</p>
                    </div>

                    <div class="info-box">
                        <small>Jenis Kelamin</small>
                        <p>{{ $karyawan->jenis_kelamin ?? '-' }}</p>
                    </div>

                    <div class="info-box">
                        <small>Tanggal Masuk</small>
                        <p>
                            {{ $karyawan->tanggal_masuk ? \Carbon\Carbon::parse($karyawan->tanggal_masuk)->format('d M Y') : '-' }}
                        </p>
                    </div>

                    <div class="info-box">
                        <small>Alamat</small>
                        <p>{{ $karyawan->alamat ?? '-' }}</p>
                    </div>

                    <div class="info-box">
                        <small>Status Kerja</small>
                        <p>{{ ucfirst($karyawan->status_kerja ?? '-') }}</p>
                    </div>

                </div>

            </div>

        </section>


        <div class="footer">
            © {{ date('Y') }} Queenvi Catering · Employee Portal
            <br><br>
            ✿ Made with elegance and care ✿
        </div>

    </main>


    <script>
        // DATA PENUGASAN KARYAWAN
        const assignments = {{ Illuminate\Support\Js::from(
            $penugasan->map(function ($item) {
                return [
                    'event' => $item->order->nama_acara ?? ('Pesanan #' . $item->order_id),
                    'task' => $item->tugas,
                    'status' => $item->status,
                    'note' => $item->catatan,
                    'start' => $item->tanggal_mulai
                        ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('Y-m-d')
                        : null,
                    'end' => $item->tanggal_selesai
                        ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('Y-m-d')
                        : null,
                    'startTime' => $item->tanggal_mulai
                        ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('H:i')
                        : '-',
                    'endTime' => $item->tanggal_selesai
                        ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('H:i')
                        : '-',
                ];
            })
        ) }};


        // NAVIGASI HALAMAN
        const navLinks = document.querySelectorAll('.menu a');
        const pageViews = document.querySelectorAll('.page-view');

        navLinks.forEach(link => {

            link.addEventListener('click', function(event) {

                event.preventDefault();

                const target = this.dataset.view;

                navLinks.forEach(item => {
                    item.classList.remove('active');
                });

                this.classList.add('active');

                pageViews.forEach(page => {
                    page.classList.remove('active');
                });

                const selectedPage = document.getElementById('view-' + target);

                if (selectedPage) {
                    selectedPage.classList.add('active');
                }

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

            });

        });


        // KALENDER
        let currentDate = new Date();
        let selectedDate = null;

        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April',
            'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember'
        ];

        function dateKey(year, month, day) {
            return year + '-' +
                String(month + 1).padStart(2, '0') + '-' +
                String(day).padStart(2, '0');
        }

        function tasksOnDate(date) {
            return assignments.filter(task =>
                task.start &&
                task.end &&
                task.start <= date &&
                task.end >= date
            );
        }

        function renderCalendar() {

            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();

            document.getElementById('monthYear').textContent =
                monthNames[month] + ' ' + year;

            const calendar = document.getElementById('calendar');

            calendar.innerHTML = `
                <div class="day-name">Min</div>
                <div class="day-name">Sen</div>
                <div class="day-name">Sel</div>
                <div class="day-name">Rab</div>
                <div class="day-name">Kam</div>
                <div class="day-name">Jum</div>
                <div class="day-name">Sab</div>
            `;

            const firstDay = new Date(year, month, 1).getDay();
            const lastDate = new Date(year, month + 1, 0).getDate();

            for (let i = 0; i < firstDay; i++) {

                const empty = document.createElement('div');
                empty.className = 'calendar-day empty';

                calendar.appendChild(empty);
            }

            const today = new Date();

            const todayKey = dateKey(
                today.getFullYear(),
                today.getMonth(),
                today.getDate()
            );

            for (let day = 1; day <= lastDate; day++) {

                const key = dateKey(year, month, day);
                const tasks = tasksOnDate(key);

                const cell = document.createElement('div');

                cell.className = 'calendar-day';

                if (key === todayKey) {
                    cell.classList.add('today');
                }

                if (tasks.length > 0) {
                    cell.classList.add('has-task');
                }

                if (key === selectedDate) {
                    cell.classList.add('selected');
                }

                cell.textContent = day;

                cell.addEventListener('click', () => {

                    selectedDate = key;

                    renderCalendar();
                    showDayDetails(key);

                });

                calendar.appendChild(cell);
            }

        }


        // DETAIL JADWAL HARIAN
        function showDayDetails(date) {

            const details = document.getElementById('dayDetails');
            const tasks = tasksOnDate(date);

            const [year, month, day] = date.split('-').map(Number);

            const readableDate =
                day + ' ' + monthNames[month - 1] + ' ' + year;

            details.replaceChildren();

            const heading = document.createElement('h4');
            heading.textContent = 'Jadwal ' + readableDate;

            details.appendChild(heading);

            if (tasks.length === 0) {

                const message = document.createElement('p');

                message.style.cssText =
                    'font-size:12px;color:#89938a;';

                message.textContent =
                    'Tidak ada penugasan pada tanggal ini.';

                details.appendChild(message);

                return;
            }

            tasks.forEach(task => {

                const item = document.createElement('div');

                item.style.cssText =
                    'padding:12px 0;border-top:1px solid #e9e4d8;';

                const event = document.createElement('strong');

                event.style.cssText =
                    'display:block;color:#123b2d;font-size:13px;';

                event.textContent = task.event;

                const taskText = document.createElement('p');

                taskText.style.cssText =
                    'font-size:12px;color:#59675e;margin-top:6px;';

                taskText.textContent = 'Tugas: ' + task.task;

                const time = document.createElement('p');

                time.style.cssText =
                    'font-size:11px;color:#89938a;margin-top:5px;';

                time.textContent =
                    'Waktu: ' + task.startTime + ' - ' + task.endTime;

                const status = document.createElement('p');

                status.style.cssText =
                    'font-size:11px;color:#94723a;margin-top:5px;';

                status.textContent = 'Status: ' + task.status;

                item.append(event, taskText, time, status);

                if (task.note) {

                    const note = document.createElement('p');

                    note.style.cssText =
                        'font-size:11px;color:#89938a;margin-top:5px;';

                    note.textContent = 'Catatan: ' + task.note;

                    item.appendChild(note);

                }

                details.appendChild(item);

            });

        }


        // PINDAH BULAN
        function changeMonth(amount) {

            currentDate.setMonth(currentDate.getMonth() + amount);

            selectedDate = null;

            renderCalendar();

            const details = document.getElementById('dayDetails');

            details.innerHTML = `
                <h4>Pilih tanggal kalender</h4>
                <p style="font-size:12px;color:#89938a;">
                    Klik salah satu tanggal untuk melihat jadwal penugasan.
                </p>
            `;

        }

        renderCalendar();

    </script>

</body>
</html>
