<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Operasional | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f5ef;
            color: #263c32;
        }

        .main {
            width: 100%;
            max-width: 1700px;
            margin: auto;
            padding: 42px 48px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: #173d30;
            color: #e4c98b;
            display: grid;
            place-items: center;
            border-radius: 15px;
            font-size: 25px;
        }

        .brand h2 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            color: #173d30;
        }

        .brand p {
            color: #a18b5e;
            font-size: 10px;
            letter-spacing: 3px;
            margin-top: 3px;
        }

        .back-link {
            text-decoration: none;
            color: #315744;
            font-weight: 600;
            font-size: 13px;
            padding: 12px 18px;
            border: 1px solid #d9d2c1;
            border-radius: 12px;
            background: #fff;
        }

        .hero {
            background: linear-gradient(120deg, #143b2d, #285b43);
            padding: 38px 42px;
            border-radius: 23px;
            color: #fff;
            position: relative;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 12px 30px rgba(25, 62, 46, .13);
        }

        .hero::after {
            content: "✦";
            position: absolute;
            right: 55px;
            top: 5px;
            font-size: 145px;
            color: rgba(230, 203, 143, .13);
        }

        .hero-label {
            color: #e4ca91;
            font-size: 11px;
            letter-spacing: 3px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #d9e4dc;
            font-size: 14px;
            line-height: 1.8;
            max-width: 650px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 18px;
            border: 1px solid #eee8dc;
            box-shadow: 0 5px 18px rgba(44, 57, 45, .035);
            min-width: 0;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: #edf3ed;
            color: #28583e;
            border-radius: 13px;
            font-size: 20px;
        }

        .stat-card:nth-child(2) .stat-icon {
            background: #f7f0df;
            color: #a07c37;
        }

        .stat-card:nth-child(3) .stat-icon {
            background: #f8eee5;
            color: #b07843;
        }

        .stat-card:nth-child(4) .stat-icon {
            background: #e9f0ed;
            color: #35634d;
        }

        .stat-label {
            color: #89928a;
            font-size: 12px;
            font-weight: 600;
        }

       .stat-value {
            color: #193c2d;
            font-family: 'Nunito Sans', sans-serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 0;
            margin-top: 7px;
            line-height: 1.2;
        }


        .stat-card:last-child .stat-value {
            font-size: 24px;
        }

        .section-card {
            background: #fff;
            padding: 28px;
            border-radius: 20px;
            border: 1px solid #eee8dc;
            box-shadow: 0 5px 20px rgba(44, 57, 45, .035);
            margin-bottom: 25px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 23px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            color: #1d4331;
            font-size: 23px;
        }

        .section-heading p {
            color: #929990;
            font-size: 12px;
            margin-top: 5px;
        }

        .filter-form {
            display: flex;
            align-items: end;
            gap: 13px;
            flex-wrap: wrap;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            min-width: 170px;
        }

        .form-group label {
            font-size: 12px;
            color: #58685e;
            font-weight: 600;
        }

        .form-group input {
            padding: 12px 14px;
            border: 1px solid #e3e5dc;
            background: #fcfcf9;
            border-radius: 10px;
            font-family: inherit;
            color: #344c3c;
            outline: none;
        }

        .form-group input:focus {
            border-color: #a88c52;
        }

        .btn {
            border: none;
            padding: 13px 19px;
            border-radius: 10px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .btn-primary {
            background: #1d4835;
            color: #fff;
        }

        .btn-light {
            background: #f1eee5;
            color: #53634f;
        }

        .btn-gold {
            background: #c5a66a;
            color: #fff;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        thead {
            background: #f3f5ef;
        }

        th {
            text-align: left;
            padding: 15px 13px;
            font-size: 11px;
            color: #526b59;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        td {
            padding: 16px 13px;
            border-bottom: 1px solid #f0eee7;
            font-size: 12px;
            color: #526157;
        }

        tbody tr:hover {
            background: #fbfaf6;
        }

        .customer-name {
            font-weight: 700;
            color: #264735;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            background: #f3eee0;
            color: #9b783b;
            white-space: nowrap;
        }

        .status.selesai {
            background: #e6f2e9;
            color: #347249;
        }

        .status.ditolak,
        .status.dibatalkan {
            background: #f8e9e7;
            color: #ad5149;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #929990;
        }

        .empty span {
            display: block;
            font-size: 35px;
            margin-bottom: 12px;
        }

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #9a9c91;
            font-size: 11px;
        }

        .footer strong {
            color: #42624d;
        }

       @media (max-width: 1050px) {
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .main {
                padding: 30px 25px;
            }
        }

        @media (max-width: 650px) {
            .main {
                padding: 23px 15px;
            }

            .hero {
                padding: 27px 23px;
            }

            .hero h1 {
                font-size: 28px;
            }

            .hero::after {
                right: 10px;
                font-size: 90px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .section-card {
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
            }
        }

        @media print {

            @page {
                size: A4 landscape;
                margin: 12mm;
            }

            body {
                background: #fff !important;
            }

            /* Sembunyikan sidebar */
            .sidebar {
                display: none !important;
            }

            /* Hilangkan jarak bekas sidebar */
            .main {
                margin-left: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 10px !important;
            }

            /* Sembunyikan tombol dan elemen navigasi */
            .no-print,
            button {
                display: none !important;
            }

            .hero {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .stat-card,
            .section-card,
            .calendar-card,
            .analytics-card {
                box-shadow: none !important;
                break-inside: avoid;
            }

            table {
                min-width: 0 !important;
                width: 100% !important;
            }

            th, td {
                font-size: 9px;
                padding: 9px 6px;
            }

            * {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }

        /* FILTER DAN KALENDER */
        .report-tools-grid {
            display: grid;
            grid-template-columns: 0.85fr 1.35fr;
            gap: 20px;
            align-items: stretch;
        }

        .filter-card {
            height: 100%;
        }

        .calendar-card {
            min-width: 0;
            height: 100%;
        }

        @media (max-width: 850px) {
            .report-tools-grid {
                grid-template-columns: 1fr;
            }

            .filter-card,
            .calendar-card {
                height: auto;
            }
        }

        /* KALENDER OPERASIONAL */
        .calendar-card {
            background: #fff;
            padding: 20px;
            border-radius: 20px;
            border: 1px solid #eee8dc;
            box-shadow: 0 5px 20px rgba(44, 57, 45, .035);
            margin-bottom: 25px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .calendar-header h2 {
            font-family: 'Playfair Display', serif;
            color: #1d4331;
            font-size: 23px;
        }

        .calendar-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .calendar-controls button {
            border: 1px solid #e5e0d4;
            background: #f8f6f0;
            color: #28583e;
            border-radius: 9px;
            padding: 9px 13px;
            cursor: pointer;
            font-size: 14px;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 5px;
        }

        .calendar-day-name {
            text-align: center;
            color: #9a875e;
            font-size: 11px;
            font-weight: 700;
            padding: 12px 2px;
        }

        .calendar-date {
            min-height: 52px;
            border: 1px solid #eeeae1;
            border-radius: 10px;
            padding: 7px;
            background: #fdfcf9;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
            transition: .2s ease;
        }

        .calendar-date:hover {
            border-color: #c5a66a;
            background: #faf8f1;
        }

        .calendar-date.today {
            border: 2px solid #c5a66a;
        }

        .calendar-date.selected {
            background: #edf3ed;
            border: 2px solid #315d43;
        }

        .calendar-date.muted {
            opacity: .35;
            cursor: default;
        }

        .date-number {
            font-size: 12px;
            font-weight: 700;
            color: #344c3c;
        }

        .event-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            padding: 0;
            border-radius: 50%;
            margin-top: 4px;
            font-size: 0;
        }

        .event-dot.selesai {
            background: #25834B;
            color: #ffffff;
        }

        .event-dot.proses {
            background: #E69A32;
            color: #ffffff;
        }

       .event-dot.dibatalkan {
            background: #D94B45;
            color: #ffffff;
        }

        .calendar-legend {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            color: #68766b;
        }

        .legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
        }

        .selected-date-panel {
            margin-top: 22px;
            padding: 18px;
            background: #f8f7f1;
            border-radius: 13px;
        }

        @media (max-width: 650px) {
            .calendar-card {
                padding: 18px 12px;
            }

            .calendar-grid {
                gap: 3px;
            }

            .calendar-date {
                min-height: 50px;
                padding: 5px;
            }

            .event-dot {
                font-size: 7px;
                padding: 3px;
            }

            .calendar-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        /* ANALYTICS DAN GRAFIK */
        .analytics-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 22px;
            margin: 28px 0;
        }

        .analytics-card {
            background: linear-gradient(145deg, #ffffff, #fcfbf7);
            border: 1px solid #e9e3d7;
            border-radius: 20px;
            padding: 26px;
            box-shadow: 0 8px 28px rgba(31, 59, 42, .045);
        }

        .analytics-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 22px;
        }

        .analytics-label {
            color: #b09259;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .analytics-heading h2 {
            font-family: 'Playfair Display', serif;
            color: #1d4331;
            font-size: 22px;
            margin: 8px 0 5px;
        }

        .analytics-heading p {
            color: #929187;
            font-size: 12px;
            margin: 0;
        }

        .analytics-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #edf3ed;
            color: #315d43;
            font-size: 22px;
        }

        .chart-container {
            position: relative;
            height: 280px;
            width: 100%;
        }

        .donut-container {
            position: relative;
            height: 230px;
            width: 100%;
        }

        .chart-legend {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-top: 18px;
        }

        .chart-legend div {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: #77796f;
        }

        .legend-color {
            width: 9px;
            height: 9px;
            border-radius: 50%;
        }

        .selesai-color {
            background: #315d43;
        }

        .proses-color {
            background: #d99a45;
        }

        .batal-color {
            background: #bd5b51;
        }

        @media (max-width: 850px) {
            .analytics-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 500px) {
            .analytics-card {
                padding: 19px 15px;
            }

            .chart-container {
                height: 230px;
            }
        }
        .form-group select {
            padding: 12px 14px;
            border: 1px solid #e3e5dc;
            background: #fcfcf9;
            border-radius: 10px;
            font-family: inherit;
            color: #344c3c;
            outline: none;
        }

        .form-group select:focus {
            border-color: #a88c52;
        }

    </style>
</head>

<body>
<div class="main">

    <div class="topbar">
        <div class="brand">
            <div class="brand-icon">✦</div>
            <div>
                <h2>Queenvi Catering</h2>
                <p>ADMINISTRATION</p>
            </div>
        </div>

       <a href="{{ auth()->user()->role === 'admin'
            ? url('/admin/dashboard')
            : url('/owner/dashboard') }}" class="back-link no-print">
            ← Kembali ke Dashboard
        </a>
    </div>

    <section class="hero">
        <div class="hero-label">QUEENVI CATERING · BUSINESS REPORT</div>
        <h1>Laporan Operasional</h1>
        <p>
            Pantau perkembangan pesanan, aktivitas pelanggan,
            dan pendapatan Queenvi Catering melalui laporan
            operasional yang tersusun secara sistematis.
        </p>
    </section>

    
    <section class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Pesanan</span>
                <div class="stat-icon">▤</div>
            </div>
            <div class="stat-value">
                {{ number_format($totalPesanan, 0, ',', '.') }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Pesanan Selesai</span>
                <div class="stat-icon">✓</div>
            </div>
            <div class="stat-value">
                {{ number_format($pesananSelesai, 0, ',', '.') }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Menunggu Konfirmasi</span>
                <div class="stat-icon">◷</div>
            </div>
            <div class="stat-value">
                {{ number_format($pesananMenunggu, 0, ',', '.') }}
            </div>
        </div>

        <div class="stat-card canceled-stat-card">
            <div class="stat-top">
                <span class="stat-label">Pesanan Dibatalkan</span>
                <div class="stat-icon">✕</div>
            </div>
            <div class="stat-value">
                {{ number_format($pesananDibatalkan, 0, ',', '.') }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Pendapatan</span>
                <div class="stat-icon">◆</div>
            </div>
            <div class="stat-value" style="font-size:22px;">
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </div>
        </div>

    </section>


    <!-- GRAFIK STATISTIK -->
    <section class="analytics-grid">

        <div class="analytics-card">
            <div class="analytics-heading">
                <div>
                    <span class="analytics-label">PERFORMA KEUANGAN</span>
                    <h2>Grafik Pendapatan</h2>
                    <p>Ringkasan pendapatan berdasarkan bulan</p>
                </div>
                <span class="analytics-icon">↗</span>
            </div>

            <div class="chart-container">
                <canvas id="pendapatanChart"></canvas>
            </div>
        </div>

        <div class="analytics-card">
            <div class="analytics-heading">
                <div>
                    <span class="analytics-label">RINGKASAN PESANAN</span>
                    <h2>Status Pesanan</h2>
                    <p>Perbandingan status seluruh pesanan</p>
                </div>
                <span class="analytics-icon">◉</span>
            </div>

            <div class="donut-container">
                <canvas id="statusChart"></canvas>
            </div>

            <div class="chart-legend">
                <div><span class="legend-color selesai-color"></span> Selesai</div>
                <div><span class="legend-color proses-color"></span> Dalam Proses</div>
                <div><span class="legend-color batal-color"></span> Dibatalkan</div>
            </div>
        </div>

    </section>

    
    <div class="report-tools-grid">

        <!-- FILTER LAPORAN -->
        <section class="section-card no-print filter-card">
            <div class="section-heading">
                <div>
                    <h2>Filter Laporan</h2>
                    <p>Tentukan periode laporan.</p>
                </div>
            </div>

            <form action="{{ url('/admin/laporan') }}"
                method="GET"
                class="filter-form">

                <div class="form-group">
                    <label>Bulan Laporan</label>
                    <select name="bulan">
                        <option value="">Semua Bulan</option>
                        @foreach ([
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember'
                        ] as $nomor => $nama)
                            <option value="{{ $nomor }}"
                                {{ (string) $bulan === (string) $nomor ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tahun Laporan</label>
                    <select name="tahun">
                        <option value="">Semua Tahun</option>
                        @for ($t = now()->year; $t >= now()->year - 5; $t--)
                            <option value="{{ $t }}"
                                {{ (string) $tahun === (string) $t ? 'selected' : '' }}>
                                {{ $t }}
                            </option>
                        @endfor
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Terapkan Filter
                </button>

                <a href="{{ url('/admin/laporan') }}"
                    class="btn btn-light">
                    Reset
                </a>
            </form>

        </section>

        <!-- KALENDER PESANAN -->
        <section class="calendar-card no-print">
            <!-- KALENDER OPERASIONAL -->
        <div class="calendar-header">
            <div>
                <span class="section-subtitle">JADWAL OPERASIONAL</span>
                <h2>Kalender Pesanan</h2>
                <p>Pantau seluruh jadwal acara pelanggan.</p>
            </div>

            <div class="calendar-controls">
                <button type="button" id="prevMonth">&lt;</button>
                <span id="currentMonth"></span>
                <button type="button" id="nextMonth">&gt;</button>
            </div>
        </div>

        <div class="calendar-grid" id="calendarGrid"></div>

        <div class="calendar-legend">
            <span><i class="legend-dot selesai"></i> Selesai</span>
            <span><i class="legend-dot proses"></i> Dalam Proses</span>
            <span><i class="legend-dot dibatalkan"></i> Dibatalkan</span>
        </div>

        <div class="selected-date-panel" id="selectedDatePanel">
            <h3>Pilih tanggal pada kalender</h3>
            <p>Detail pesanan akan muncul di sini.</p>
        </div>

    </section>

    </div>

    <section class="section-card">
        <div class="section-heading">
            <div>
                <h2>Rincian Pesanan</h2>
                <p>Daftar transaksi pesanan berdasarkan periode yang dipilih.</p>
            </div>

            <button onclick="window.print()" class="btn btn-gold no-print">
                ⎙ Cetak / PDF
            </button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>PELANGGAN</th>
                        <th>NAMA ACARA</th>
                        <th>TANGGAL ACARA</th>
                        <th>PORSI</th>
                        <th>TOTAL HARGA</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($daftarPesanan as $pesanan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="customer-name">
                                {{ $pesanan->user->nama ?? 'Pelanggan' }}
                            </td>

                            <td>
                                {{ $pesanan->nama_acara ?? '-' }}
                            </td>

                            <td>
                                {{ $pesanan->tanggal_acara
                                    ? \Carbon\Carbon::parse($pesanan->tanggal_acara)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ number_format($pesanan->jumlah_porsi ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($pesanan->total_harga ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status {{ strtolower($pesanan->status) }}">
                                    {{ ucfirst($pesanan->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                <span>▤</span>
                                Belum ada data pesanan pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

        <!-- LAPORAN PENGGAJIAN -->
        <section class="section-card payroll-section">
            <div class="section-heading">
                <div>
                    <span class="section-subtitle">LAPORAN SUMBER DAYA MANUSIA</span>
                    <h2>Rincian Penggajian Karyawan</h2>
                    <p>Rekapitulasi penggajian periode {{ $namaPeriode }}.</p>
                </div>
            </div>

            <!-- RINGKASAN GAJI -->
            <div class="stats-grid">
                <div class="stat-card">
                    <span>Total Penggajian</span>
                    <h3>Rp {{ number_format($totalGaji, 0, ',', '.') }}</h3>
                </div>

                <div class="stat-card">
                    <span>Gaji Sudah Dibayar</span>
                    <h3>Rp {{ number_format($gajiDibayar, 0, ',', '.') }}</h3>
                </div>

                <div class="stat-card">
                    <span>Gaji Belum Dibayar</span>
                    <h3>Rp {{ number_format($gajiBelumDibayar, 0, ',', '.') }}</h3>
                </div>

                <div class="stat-card">
                    <span>Karyawan Digaji</span>
                    <h3>{{ $jumlahKaryawanDigaji }}</h3>
                </div>
            </div>

            <!-- TABEL PENGGAJIAN -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA KARYAWAN</th>
                            <th>JABATAN</th>
                            <th>PERIODE</th>
                            <th>GAJI POKOK</th>
                            <th>TUNJANGAN</th>
                            <th>POTONGAN</th>
                            <th>TOTAL GAJI</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($daftarPenggajian as $gaji)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="customer-name">
                                    {{ $gaji->karyawan->user->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $gaji->karyawan->jabatan->nama_jabatan ?? '-' }}
                                </td>

                                <td>
                                    {{ $gaji->periode
                                        ? \Carbon\Carbon::parse($gaji->periode)->translatedFormat('F Y')
                                        : '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($gaji->gaji_pokok, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($gaji->tunjangan, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($gaji->potongan, 0, ',', '.') }}
                                </td>

                                <td>
                                    <strong>
                                        Rp {{ number_format($gaji->total_gaji, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="status {{ $gaji->status === 'dibayar' ? 'selesai' : 'menunggu' }}">
                                        {{ $gaji->status === 'dibayar' ? 'Dibayar' : 'Belum Dibayar' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="empty">
                                    Belum ada data penggajian pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    <div class="footer">
        <strong>QUEENVI CATERING</strong>
        <p>Laporan Operasional · Sistem Informasi Manajemen Catering</p>
    </div>

</div>

<!-- LIBRARY CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // DATA GRAFIK DARI DATABASE
    const labelBulan = @json($labelBulan);
    const dataPendapatan = @json($grafikPendapatan);

    const dataStatus = @json([
        $grafikStatus['selesai'],
        $grafikStatus['proses'],
        $grafikStatus['dibatalkan']
    ]);

    // GRAFIK GARIS PENDAPATAN
    const pendapatanCanvas = document.getElementById('pendapatanChart');

    if (pendapatanCanvas) {
        new Chart(pendapatanCanvas, {
            type: 'line',

            data: {
                labels: labelBulan,
                datasets: [{
                    label: 'Pendapatan',
                    data: dataPendapatan,

                    borderColor: '#315d43',
                    backgroundColor: 'rgba(49, 93, 67, 0.12)',
                    borderWidth: 3,

                    fill: true,
                    tension: 0.4,

                    pointBackgroundColor: '#c5a66a',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#173d2d',
                        titleColor: '#ffffff',
                        bodyColor: '#f4e9d2',
                        padding: 12,

                        callbacks: {
                            label: function(context) {
                                return ' Rp ' +
                                    new Intl.NumberFormat('id-ID')
                                    .format(context.raw);
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            color: '#88877e',

                            callback: function(value) {
                                return 'Rp ' +
                                    new Intl.NumberFormat('id-ID', {
                                        notation: 'compact'
                                    }).format(value);
                            }
                        },

                        grid: {
                            color: '#eeeae1'
                        }
                    },

                    x: {
                        ticks: {
                            color: '#88877e'
                        },

                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // DIAGRAM DONAT STATUS PESANAN
    const statusCanvas = document.getElementById('statusChart');

    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',

            data: {
                labels: [
                    'Selesai',
                    'Dalam Proses',
                    'Dibatalkan'
                ],

                datasets: [{
                    data: dataStatus,

                    backgroundColor: [
                        '#315d43',
                        '#d99a45',
                        '#bd5b51'
                    ],

                    borderColor: '#ffffff',
                    borderWidth: 4,
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                cutout: '72%',

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#173d2d',
                        padding: 12
                    }
                }
            }
        });
    }

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // DATA PESANAN DARI DATABASE
    const pesananKalender = {{ Illuminate\Support\Js::from(
    $daftarPesanan->map(function ($pesanan) {
        return [
            'tanggal' => $pesanan->tanggal_acara
                ? \Carbon\Carbon::parse($pesanan->tanggal_acara)->format('Y-m-d')
                : null,
            'nama' => $pesanan->user->name ?? 'Pelanggan',
            'acara' => $pesanan->nama_acara ?? '-',
            'porsi' => $pesanan->jumlah_porsi ?? 0,
            'status' => strtolower($pesanan->status ?? ''),
        ];
    })->filter(fn ($item) => $item['tanggal'])->values()
) }};

    const calendarGrid = document.getElementById('calendarGrid');
    const currentMonth = document.getElementById('currentMonth');
    const selectedDatePanel = document.getElementById('selectedDatePanel');

    if (!calendarGrid || !currentMonth || !selectedDatePanel) return;

    let tanggalSekarang = new Date();
    let bulanAktif = tanggalSekarang.getMonth();
    let tahunAktif = tanggalSekarang.getFullYear();

    const namaHari = [
        'Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'
    ];

    function formatTanggal(tanggal) {
        const tahun = tanggal.getFullYear();
        const bulan = String(tanggal.getMonth() + 1).padStart(2, '0');
        const hari = String(tanggal.getDate()).padStart(2, '0');

        return `${tahun}-${bulan}-${hari}`;
    }

    function statusPesanan(status) {
        if (status === 'selesai') return 'selesai';

        if (['dibatalkan', 'batal', 'cancelled', 'canceled'].includes(status)) {
            return 'dibatalkan';
        }

        return 'proses';
    }

    function tampilkanDetail(tanggal) {
        const daftar = pesananKalender.filter(p => p.tanggal === tanggal);

        if (daftar.length === 0) {
            selectedDatePanel.innerHTML = `
                <h3>${tanggal}</h3>
                <p>Tidak ada pesanan pada tanggal ini.</p>
            `;
            return;
        }

        selectedDatePanel.innerHTML = `
            <h3>Pesanan tanggal ${tanggal}</h3>
            ${daftar.map(p => `
                <div class="calendar-event">
                    <strong>${p.acara}</strong>
                    <p>Pelanggan: ${p.nama}</p>
                    <p>Jumlah porsi: ${p.porsi}</p>
                    <span class="event-dot ${statusPesanan(p.status)}"></span>
                    ${statusPesanan(p.status)}
                </div>
            `).join('')}
        `;
    }

    function renderKalender() {
        calendarGrid.innerHTML = '';

        currentMonth.textContent = new Date(
            tahunAktif,
            bulanAktif
        ).toLocaleDateString('id-ID', {
            month: 'long',
            year: 'numeric'
        });

        namaHari.forEach(hari => {
            const elemen = document.createElement('div');
            elemen.className = 'calendar-day-name';
            elemen.textContent = hari;
            calendarGrid.appendChild(elemen);
        });

        const hariPertama = new Date(
            tahunAktif,
            bulanAktif,
            1
        ).getDay();

        const jumlahHari = new Date(
            tahunAktif,
            bulanAktif + 1,
            0
        ).getDate();

        for (let i = 0; i < hariPertama; i++) {
            const kosong = document.createElement('div');
            kosong.className = 'calendar-date empty';
            calendarGrid.appendChild(kosong);
        }

        for (let hari = 1; hari <= jumlahHari; hari++) {
            const tanggal = new Date(
                tahunAktif,
                bulanAktif,
                hari
            );

            const tanggalString = formatTanggal(tanggal);

            const daftar = pesananKalender.filter(
                p => p.tanggal === tanggalString
            );

            const elemen = document.createElement('button');
            elemen.type = 'button';
            elemen.className = 'calendar-date';

            elemen.innerHTML = `
                <span class="date-number">${hari}</span>
                <div class="event-dots">
                    ${daftar.slice(0, 3).map(p => `
                        <span class="event-dot ${statusPesanan(p.status)}"></span>
                    `).join('')}
                </div>
                ${daftar.length > 3
                    ? `<small>+${daftar.length - 3}</small>`
                    : ''}
            `;

            elemen.addEventListener('click', function () {
                document.querySelectorAll('.calendar-date.selected')
                    .forEach(item => item.classList.remove('selected'));

                elemen.classList.add('selected');
                tampilkanDetail(tanggalString);
            });

            calendarGrid.appendChild(elemen);
        }
    }

    document.getElementById('prevMonth').addEventListener('click', function () {
        bulanAktif--;

        if (bulanAktif < 0) {
            bulanAktif = 11;
            tahunAktif--;
        }

        renderKalender();
    });

    document.getElementById('nextMonth').addEventListener('click', function () {
        bulanAktif++;

        if (bulanAktif > 11) {
            bulanAktif = 0;
            tahunAktif++;
        }

        renderKalender();
    });

    renderKalender();

});
</script>

</body>
</html>
