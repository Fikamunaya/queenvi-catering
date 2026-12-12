<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Karyawan | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px;
            font-family: 'DM Sans', sans-serif;
            background: #f7f5ef;
            color: #26382e;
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
            margin-bottom: 30px;
        }

        .eyebrow {
            color: #ad8b4b;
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
            color: #8b918a;
            font-size: 13px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            background: #174b37;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .btn:hover {
            background: #236548;
            transform: translateY(-2px);
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #eee9dc;
            box-shadow: 0 5px 18px rgba(30, 55, 40, .04);
        }

        .summary-card span {
            color: #92978f;
            font-size: 12px;
        }

        .summary-card h2 {
            margin: 10px 0 0;
            color: #174b37;
            font-size: 27px;
        }

        .table-card {
            background: white;
            border-radius: 14px;
            border: 1px solid #eee9dc;
            overflow: hidden;
            box-shadow: 0 6px 25px rgba(30, 55, 40, .04);
        }

        .table-header {
            padding: 23px 25px;
            border-bottom: 1px solid #eee9dc;
        }

        .table-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: #174b37;
            margin: 0 0 5px;
        }

        .table-header p {
            margin: 0;
            font-size: 12px;
            color: #92978f;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #faf9f5;
            padding: 15px 18px;
            text-align: left;
            color: #8a8e83;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .7px;
        }

        td {
            padding: 17px 18px;
            border-bottom: 1px solid #f0eee8;
            font-size: 12px;
            color: #566158;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .employee {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .employee img,
        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            background: #e9eee7;
        }

        .avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #174b37;
            font-weight: 700;
            font-size: 15px;
        }

        .employee strong {
            display: block;
            color: #304337;
            font-size: 12px;
        }

        .employee small {
            color: #9a9e96;
            font-size: 10px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .aktif {
            background: #e8f4e9;
            color: #39804b;
        }

        .nonaktif {
            background: #fcebea;
            color: #b85c53;
        }

        .empty {
            padding: 45px 20px;
            text-align: center;
            color: #999;
        }

        .empty strong {
            display: block;
            color: #174b37;
            margin-bottom: 7px;
        }

        .alert {
            padding: 14px 18px;
            background: #e8f4e9;
            color: #287343;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media(max-width: 700px) {
            body {
                padding: 20px 12px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            h1 {
                font-size: 28px;
            }

            .summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <div>
            <div class="eyebrow">Queenvi Catering Management</div>
            <h1>Kelola Karyawan</h1>
            <div class="subtitle">
                Informasi dan data seluruh karyawan Queenvi Catering.
            </div>
        </div>

        <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">

            <a href="{{ url('/admin/dashboard') }}"
            class="btn"
            style="background:#eee9df; color:#174b37;">
                ← Dashboard Admin
            </a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ url('/admin/karyawan/tambah') }}" class="btn">
                    + Tambah Karyawan
                </a>
            @endif

        </div>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="summary">
        <div class="summary-card">
            <span>Total Karyawan</span>
            <h2>{{ $karyawan->count() }}</h2>
        </div>

        <div class="summary-card">
            <span>Karyawan Aktif</span>
            <h2>{{ $karyawan->where('status_kerja', 'aktif')->count() }}</h2>
        </div>

        <div class="summary-card">
            <span>Karyawan Nonaktif</span>
            <h2>{{ $karyawan->where('status_kerja', '!=', 'aktif')->count() }}</h2>
        </div>
    </div>

    <div class="table-card">

        <div class="table-header">
            <h3>Daftar Karyawan</h3>
            <p>Data identitas dan jabatan karyawan Queenvi Catering.</p>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>No. HP</th>
                        <th>Tanggal Masuk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($karyawan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="employee">
                                    @if($item->foto_profil)
                                        <img src="{{ asset('storage/'.$item->foto_profil) }}" alt="Foto Karyawan">
                                    @else
                                        <div class="avatar">
                                            {{ strtoupper(substr($item->user->nama ?? 'K', 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <strong>{{ $item->user->nama ?? '-' }}</strong>
                                        <small>{{ $item->user->email ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $item->jabatan->nama_jabatan ?? '-' }}</td>

                            <td>{{ $item->user->no_hp ?? '-' }}</td>

                            <td>
                                {{ $item->tanggal_masuk ? \Carbon\Carbon::parse($item->tanggal_masuk)->format('d M Y') : '-' }}
                            </td>

                            <td>
                                <span class="status {{ $item->status_kerja === 'aktif' ? 'aktif' : 'nonaktif' }}">
                                    {{ ucfirst($item->status_kerja) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ url('/admin/karyawan/'.$item->id) }}"
                                style="color:#174b37; font-weight:700; text-decoration:none;">
                                    Detail →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <strong>Belum Ada Data Karyawan</strong>
                                    Data karyawan yang ditambahkan akan muncul di sini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>
