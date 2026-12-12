<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Karyawan | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 35px;
            background: #f7f5ef;
            font-family: 'DM Sans', sans-serif;
            color: #304337;
        }

        .container {
            max-width: 1050px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: #174b37;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .heading { margin-bottom: 25px; }

        .eyebrow {
            color: #ad8b4b;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        h1 {
            margin: 8px 0;
            font: 600 34px 'Playfair Display', serif;
            color: #174b37;
        }

        .subtitle {
            font-size: 13px;
            color: #92978f;
        }

        .profile-card, .detail-card {
            background: white;
            border: 1px solid #eee9dc;
            border-radius: 14px;
            padding: 27px;
            margin-bottom: 22px;
            box-shadow: 0 6px 25px rgba(30,55,40,.04);
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .profile img, .avatar {
            width: 95px;
            height: 95px;
            border-radius: 50%;
            object-fit: cover;
            background: #e9eee7;
        }

        .avatar {
            display: flex;
            justify-content: center;
            align-items: center;
            color: #174b37;
            font-size: 32px;
            font-weight: 700;
        }

        .profile h2 {
            font: 600 25px 'Playfair Display', serif;
            color: #174b37;
            margin: 0 0 7px;
        }

        .profile p {
            margin: 4px 0;
            color: #92978f;
            font-size: 12px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 8px;
        }

        .aktif { background: #e8f4e9; color: #39804b; }
        .nonaktif { background: #fcebea; color: #b85c53; }

        .section-title {
            font: 600 20px 'Playfair Display', serif;
            color: #174b37;
            margin: 0 0 22px;
            padding-bottom: 13px;
            border-bottom: 1px solid #eee9dc;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .detail-item span {
            display: block;
            color: #999e95;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .detail-item strong {
            font-size: 13px;
            color: #304337;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .empty {
            color: #999;
            font-size: 12px;
            padding: 15px 0;
        }

        .task {
            padding: 15px 0;
            border-bottom: 1px solid #f0eee8;
        }

        .task:last-child { border: none; }

        .task strong {
            display: block;
            color: #304337;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .task small {
            color: #92978f;
            font-size: 11px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            background: #174b37;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn:hover { background: #236548; }

        @media(max-width: 650px) {
            body { padding: 20px 12px; }
            .details { grid-template-columns: 1fr; }
            .profile { align-items: flex-start; flex-direction: column; }
            h1 { font-size: 28px; }
        }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ url('/admin/karyawan') }}" class="back">
        ← Kembali ke Daftar Karyawan
    </a>

    <div class="heading">
        <div class="eyebrow">QUEENVI CATERING MANAGEMENT</div>
        <h1>Detail Karyawan</h1>
        <div class="subtitle">Informasi lengkap profil dan pekerjaan karyawan.</div>
    </div>

    <div class="profile-card">
        <div class="profile">

            @if($item->foto_profil)
                <img src="{{ asset('storage/'.$item->foto_profil) }}" alt="Foto Karyawan">
            @else
                <div class="avatar">
                    {{ strtoupper(substr($item->user->nama ?? 'K', 0, 1)) }}
                </div>
            @endif

            <div>
                <h2>{{ $item->user->nama ?? '-' }}</h2>
                <p>{{ $item->jabatan->nama_jabatan ?? 'Belum ada jabatan' }}</p>
                <p>{{ $item->user->email ?? '-' }}</p>

                <span class="status {{ $item->status_kerja === 'aktif' ? 'aktif' : 'nonaktif' }}">
                    {{ ucfirst($item->status_kerja) }}
                </span>
            </div>

        </div>
    </div>

    <div class="detail-card">
        <h3 class="section-title">Informasi Pribadi</h3>

        <div class="details">
            <div class="detail-item">
                <span>Nama Lengkap</span>
                <strong>{{ $item->user->nama ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Email</span>
                <strong>{{ $item->user->email ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Nomor HP</span>
                <strong>{{ $item->user->no_hp ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Jenis Kelamin</span>
                <strong>{{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</strong>
            </div>

            <div class="detail-item" style="grid-column:1/-1">
                <span>Alamat</span>
                <strong>{{ $item->alamat ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="detail-card">
        <h3 class="section-title">Informasi Pekerjaan</h3>

        <div class="details">
            <div class="detail-item">
                <span>Jabatan</span>
                <strong>{{ $item->jabatan->nama_jabatan ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Tanggal Masuk</span>
                <strong>
                    {{ $item->tanggal_masuk ? \Carbon\Carbon::parse($item->tanggal_masuk)->format('d F Y') : '-' }}
                </strong>
            </div>

            <div class="detail-item">
                <span>Gaji Pokok</span>
                <strong>Rp {{ number_format($item->gaji_pokok, 0, ',', '.') }}</strong>
            </div>

            <div class="detail-item">
                <span>Nomor Rekening</span>
                <strong>{{ $item->no_rekening }}</strong>
            </div>

            <div class="detail-item">
                <span>Status Kerja</span>
                <strong>{{ ucfirst($item->status_kerja) }}</strong>
            </div>
        </div>
    </div>

    <div class="detail-card">
        <h3 class="section-title">Riwayat Penugasan</h3>

        @forelse($item->penugasan as $tugas)
            <div class="task">
                <strong>{{ $tugas->tugas }}</strong>
                <small>
                    Status: {{ ucfirst($tugas->status) }}
                    @if($tugas->tanggal_mulai)
                        · Mulai: {{ \Carbon\Carbon::parse($tugas->tanggal_mulai)->format('d M Y H:i') }}
                    @endif
                </small>
            </div>
        @empty
            <div class="empty">Belum ada riwayat penugasan untuk karyawan ini.</div>
        @endforelse
    </div>

    <div class="detail-card">
        <h3 class="section-title">Riwayat Penggajian</h3>

        @forelse($item->penggajian as $gaji)
            <div class="task">
                <strong>
                    Periode {{ \Carbon\Carbon::parse($gaji->periode)->format('F Y') }}
                </strong>
                <small>
                    Total gaji: Rp {{ number_format($gaji->total_gaji, 0, ',', '.') }}
                    · Status: {{ ucfirst(str_replace('_', ' ', $gaji->status)) }}
                </small>
            </div>
        @empty
            <div class="empty">Belum ada riwayat penggajian untuk karyawan ini.</div>
        @endforelse
    </div>

    @if(auth()->user()->role === 'admin')
        <div class="actions">
            <a href="{{ url('/admin/karyawan/'.$item->id.'/edit') }}" class="btn">
                Edit Data Karyawan
            </a>
        </div>
    @endif

</div>

</body>
</html>
