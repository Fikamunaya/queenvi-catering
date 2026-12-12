<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penggajian | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f5ef;
            color: #263b32;
        }

        .container {
            max-width: 1250px;
            margin: auto;
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #173f32;
        }

        .header p {
            color: #879188;
            margin-top: 7px;
            font-size: 14px;
        }

        .back-link {
            text-decoration: none;
            color: #fff;
            background: #174b39;
            padding: 11px 19px;
            border-radius: 9px;
            font-size: 13px;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #e4f4e9;
            color: #21613b;
        }

        .error {
            background: #fde8e5;
            color: #a13d32;
        }

        .panel {
            background: #fff;
            padding: 27px;
            border-radius: 17px;
            border: 1px solid #eee9dd;
            margin-bottom: 27px;
            box-shadow: 0 5px 20px rgba(31, 54, 42, .04);
        }

        .panel h2 {
            font-family: 'Playfair Display', serif;
            color: #174b39;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #526157;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e5e4dc;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            background: #fff;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #b99a55;
        }

        textarea {
            resize: vertical;
            min-height: 85px;
        }

        .btn {
            border: none;
            padding: 12px 20px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #174b39;
            color: #fff;
        }

        .btn-gold {
            background: #b99a55;
            color: #fff;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #f7f5ef;
            color: #657267;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 15px 12px;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #f0eee7;
            font-size: 13px;
            color: #48574d;
        }

        .employee-name {
            font-weight: 700;
            color: #244536;
        }

        .sub-text {
            display: block;
            color: #9a9f98;
            font-size: 11px;
            margin-top: 4px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .paid {
            background: #e2f3e7;
            color: #267044;
        }

        .unpaid {
            background: #fff0d8;
            color: #a16a1c;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #9a9f98;
        }

        .validation-error {
            color: #b43e32;
            font-size: 11px;
        }

        .table-action form {
            display: inline;
        }

        @media(max-width: 700px) {
            .container {
                padding: 22px 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header h1 {
                font-size: 27px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .panel {
                padding: 19px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    @php
        $isOwner = in_array(auth()->user()->role, ['owner', 'pemilik_catering']);
        $isAdmin = auth()->user()->role === 'admin';
    @endphp

    <div class="header">
        <div>
            <h1>Penggajian Karyawan</h1>
            <p>Kelola dan pantau informasi gaji karyawan Queenvi Catering.</p>
        </div>

        @if($isOwner)
            <a href="{{ route('owner.dashboard') }}" class="back-link">Kembali ke Dashboard</a>
        @else
            <a href="{{ url('/admin/dashboard') }}" class="back-link">Kembali ke Dashboard</a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if($isOwner)
        <div class="panel">
            <h2>Tambah Data Penggajian</h2>

            <form action="{{ route('owner.penggajian.store') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Karyawan</label>
                        <select name="karyawan_id" id="karyawan_id" required>
                            <option value="">Pilih Karyawan</option>

                            @foreach($karyawan as $item)
                                <option value="{{ $item->id }}"
                                    data-gaji="{{ $item->gaji_pokok }}"
                                    {{ old('karyawan_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->user->nama ?? $item->user->name ?? 'Karyawan' }}
                                    - {{ $item->jabatan->nama_jabatan ?? 'Tanpa Jabatan' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Periode Gaji</label>
                        <input type="date" name="periode" value="{{ old('periode') }}" required>
                        @error('periode')
                            <span class="validation-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Gaji Pokok (Rp)</label>
                        <input
                            type="text"
                            id="gaji_pokok"
                            placeholder="Otomatis dari data karyawan"
                            readonly
                        >
                    </div>

                    <div class="form-group">
                        <label>Tunjangan (Rp)</label>
                        <input type="number" name="tunjangan" min="0" value="{{ old('tunjangan', 0) }}">
                        @error('tunjangan')
                            <span class="validation-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Potongan (Rp)</label>
                        <input type="number" name="potongan" min="0" value="{{ old('potongan', 0) }}">
                        @error('potongan')
                            <span class="validation-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label>Catatan</label>
                        <textarea name="catatan" placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                    </div>
                </div>

                <br>
                <button type="submit" class="btn btn-primary">+ Simpan Penggajian</button>
            </form>
        </div>
    @endif

    <div class="panel">
        <h2>Riwayat Penggajian</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Karyawan</th>
                        <th>Jabatan</th>
                        <th>Periode</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Potongan</th>
                        <th>Total Gaji</th>
                        <th>Status</th>
                        @if($isOwner)
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($penggajian as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <span class="employee-name">
                                    {{ $item->karyawan->user->nama ?? $item->karyawan->user->name ?? 'Karyawan' }}
                                </span>
                            </td>

                            <td>{{ $item->karyawan->jabatan->nama_jabatan ?? '-' }}</td>

                            <td>{{ $item->periode ? \Carbon\Carbon::parse($item->periode)->translatedFormat('F Y') : '-' }}</td>

                            <td>Rp{{ number_format($item->gaji_pokok, 0, ',', '.') }}</td>

                            <td>Rp{{ number_format($item->tunjangan, 0, ',', '.') }}</td>

                            <td>Rp{{ number_format($item->potongan, 0, ',', '.') }}</td>

                            <td>
                                <strong>Rp{{ number_format($item->total_gaji, 0, ',', '.') }}</strong>
                            </td>

                            <td>
                                @if($item->status === 'dibayar')
                                    <span class="status paid">Sudah Dibayar</span>
                                    @if($item->tanggal_bayar)
                                        <span class="sub-text">
                                            {{ \Carbon\Carbon::parse($item->tanggal_bayar)->translatedFormat('d M Y') }}
                                        </span>
                                    @endif
                                @else
                                    <span class="status unpaid">Belum Dibayar</span>
                                @endif
                            </td>

                            @if($isOwner)
                                <td class="table-action">

                                    @if($item->status === 'belum_dibayar')

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('owner.penggajian.edit', $item->id) }}"
                                        class="btn btn-primary">
                                            Edit
                                        </a>

                                        {{-- Tombol Catat Bayar --}}
                                        <form
                                            action="{{ route('owner.penggajian.bayar', $item->id) }}"
                                            method="POST">
                                            @csrf

                                            <button type="submit" class="btn btn-gold">
                                                Catat Bayar
                                            </button>
                                        </form>

                                        {{-- Tombol Batalkan --}}
                                        <form
                                            action="{{ route('owner.penggajian.batalkan', $item->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn"
                                                    style="background:#fde8e5;color:#a13d32;">
                                                Batalkan
                                            </button>
                                        </form>

                                    @else
                                        <span class="sub-text">Selesai</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isOwner ? 10 : 9 }}" class="empty">
                                Belum ada data penggajian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

    <script>
        const pilihanKaryawan = document.getElementById('karyawan_id');
        const inputGajiPokok = document.getElementById('gaji_pokok');

        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID').format(angka);
        }

        function tampilkanGaji() {
            const opsi = pilihanKaryawan.options[pilihanKaryawan.selectedIndex];
            const gaji = opsi.dataset.gaji;

            inputGajiPokok.value = gaji
                ? 'Rp ' + formatRupiah(gaji)
                : '';
        }

        pilihanKaryawan.addEventListener('change', tampilkanGaji);

        tampilkanGaji();
    </script>

</body>
</html>
