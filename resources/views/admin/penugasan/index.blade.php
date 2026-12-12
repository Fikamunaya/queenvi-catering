<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Penugasan | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f7f5ef;
            color: #263b31;
            font-family: 'DM Sans', sans-serif;
            padding: 35px;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .eyebrow {
            color: #ad8b4c;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            color: #174b37;
            margin: 8px 0;
        }

        .subtitle {
            color: #85877e;
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-back {
            background: #eae6dc;
            color: #174b37;
        }

        .btn-add {
            background: #174b37;
            color: white;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 15px;
            border: 1px solid #eee9df;
            box-shadow: 0 5px 18px rgba(30, 50, 35, .04);
        }

        .stat-card p {
            color: #85877e;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .stat-card h2 {
            color: #174b37;
            font-family: 'Playfair Display', serif;
            font-size: 30px;
        }

        .alert {
            background: #e8f3eb;
            color: #23613d;
            border: 1px solid #cfe5d4;
            border-radius: 9px;
            padding: 13px 16px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .order-card {
            background: white;
            border: 1px solid #eee9df;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 5px 20px rgba(30, 50, 35, .04);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            padding-bottom: 18px;
            border-bottom: 1px solid #eeeae1;
            margin-bottom: 20px;
        }

        .order-label {
            color: #ad8b4c;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .order-title {
            color: #174b37;
            font-family: 'Playfair Display', serif;
            font-size: 21px;
        }

        .order-number {
            color: #929187;
            font-size: 12px;
            margin-top: 5px;
        }

        .group-card {
            background: #fcfbf8;
            border: 1px solid #eee9df;
            border-radius: 12px;
            margin-bottom: 15px;
            overflow: hidden;
        }

        .group-header {
            padding: 16px 19px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            background: #f5f3ec;
        }

        .group-title {
            color: #174b37;
            font-size: 14px;
            font-weight: 700;
        }

        .group-count {
            color: #898779;
            font-size: 11px;
            margin-top: 4px;
        }

        .employee-list {
            padding: 5px 18px;
        }

        .employee-row {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr auto;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #efede6;
        }

        .employee-row:last-child {
            border-bottom: none;
        }

        .employee-name {
            color: #174b37;
            font-size: 13px;
            font-weight: 700;
        }

        .muted {
            color: #96968c;
            font-size: 11px;
            margin-top: 4px;
        }

        .info-label {
            color: #99978d;
            font-size: 10px;
            margin-bottom: 5px;
        }

        .info-value {
            color: #46554b;
            font-size: 12px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .menunggu {
            background: #fde8e7;
            color: #b84a45;
        }

        .berlangsung, .dikerjakan {
            background: #fff2d5;
            color: #a9791d;
        }

        .selesai {
            background: #e2f2e5;
            color: #367c49;
        }

        .dibatalkan {
            background: #ecebea;
            color: #77746e;
        }

        .btn-edit {
            display: inline-block;
            padding: 8px 12px;
            background: #eae6dc;
            color: #174b37;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            padding: 55px 20px;
            color: #96968c;
            background: white;
            border-radius: 15px;
            border: 1px solid #eee9df;
        }

        .empty-icon {
            font-size: 35px;
            margin-bottom: 12px;
            color: #ad8b4c;
        }

        .empty h3 {
            color: #174b37;
            font-family: 'Playfair Display', serif;
            margin-bottom: 7px;
        }

        @media(max-width: 850px) {
            body {
                padding: 18px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .employee-row {
                grid-template-columns: 1fr 1fr;
            }

            .employee-row > div:first-child {
                grid-column: 1 / -1;
            }

            h1 {
                font-size: 28px;
            }
        }

        @media(max-width: 480px) {
            .employee-row {
                grid-template-columns: 1fr;
            }

            .employee-row > div:first-child {
                grid-column: auto;
            }
        }

        .assignment-note {
            margin-top: 9px;
            padding: 9px 11px;
            background: #f5f1e7;
            border-left: 3px solid #ad8b4c;
            border-radius: 6px;
        }

        .assignment-note strong {
            display: block;
            color: #ad8b4c;
            font-size: 10px;
            margin-bottom: 4px;
        }

        .assignment-note p {
            color: #596257;
            font-size: 11px;
            line-height: 1.5;
        }

    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <div class="eyebrow">Queenvi Catering Management</div>
            <h1>Kelola Penugasan</h1>
            <div class="subtitle">
                Pantau pembagian pekerjaan karyawan berdasarkan kebutuhan pesanan.
            </div>
        </div>

        <div class="header-actions">
            <a href="{{ url('/admin/dashboard') }}" class="btn btn-back">
                ← Dashboard Admin
            </a>

            <a href="{{ url('/admin/penugasan/tambah') }}" class="btn btn-add">
                + Tambah Penugasan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="stats">
        <div class="stat-card">
            <p>Total Penugasan Karyawan</p>
            <h2>{{ $totalPenugasan }}</h2>
        </div>

        <div class="stat-card">
            <p>Menunggu</p>
            <h2>{{ $totalMenunggu }}</h2>
        </div>

        <div class="stat-card">
            <p>Selesai</p>
            <h2>{{ $totalSelesai }}</h2>
        </div>
    </div>

    @forelse($penugasan as $orderId => $kelompokTugas)

        @php
            $pesanan = $kelompokTugas->first()->first()->order;
        @endphp

        <div class="order-card">

            <div class="order-header">
                <div>
                    <div class="order-label">Informasi Pesanan</div>

                    <div class="order-title">
                        {{ $pesanan->nama_acara ?? 'Pesanan #' . $orderId }}
                    </div>

                    <div class="order-number">
                        Pesanan #{{ $orderId }}
                    </div>
                </div>
            </div>

            @foreach($kelompokTugas as $kelompok)

                @php
                    $dataKelompok = $kelompok->first();
                @endphp

                <div class="group-card">

                    <<div class="group-header">
                        <div>
                            <div class="group-title">
                                ✦ {{ $dataKelompok->karyawan->jabatan->nama_jabatan ?? 'Tanpa Jabatan' }}
                            </div>

                            <div class="group-count">
                                {{ $kelompok->count() }} karyawan dalam kelompok ini
                            </div>
                        </div>
                    </div>

                    <div class="employee-list">

                        @foreach($kelompok as $item)

                            <div class="employee-row">

                                <div>
                                    <div class="employee-name">
                                        {{ $item->karyawan->user->nama ?? 'Tidak tersedia' }}
                                    </div>

                                    <div class="muted">
                                        Tugas: {{ $item->tugas }}
                                    </div>

                                    @if(!empty($item->catatan))
                                        <div class="assignment-note">
                                            <strong>Catatan Khusus</strong>
                                            <p>{{ $item->catatan }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <div class="info-label">Tanggal Mulai</div>
                                    <div class="info-value">
                                        {{ $item->tanggal_mulai
                                            ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y H:i')
                                            : '-' }}
                                    </div>
                                </div>

                                <div>
                                    <div class="info-label">Tanggal Selesai</div>
                                    <div class="info-value">
                                        {{ $item->tanggal_selesai
                                            ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y H:i')
                                            : '-' }}
                                    </div>
                                </div>

                                <div>
                                    <div class="info-label">Status</div>

                                    <span class="status {{ $item->status }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </div>

                                <div>
                                    <a href="{{ url('/admin/penugasan/' . $item->id . '/edit') }}"
                                       class="btn-edit">
                                        Edit
                                    </a>
                                </div>

                            </div>

                        @endforeach

                    </div>
                </div>

            @endforeach

        </div>

    @empty

        <div class="empty">
            <div class="empty-icon">✦</div>
            <h3>Belum Ada Penugasan</h3>
            <p>Penugasan karyawan yang dibuat akan muncul di sini.</p>
        </div>

    @endforelse

</div>

</body>
</html>
