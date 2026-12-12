<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penugasan | Queenvi Catering</title>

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
            max-width: 850px;
            margin: auto;
        }

        .header {
            margin-bottom: 28px;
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

        .panel {
            background: white;
            border: 1px solid #eee9df;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(30, 50, 35, .04);
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            color: #354b3d;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e5e2d9;
            border-radius: 9px;
            background: #fdfcf9;
            color: #354b3d;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #174b37;
            box-shadow: 0 0 0 3px rgba(23, 75, 55, .08);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .error {
            color: #b84a45;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            background: #fde8e7;
            color: #b84a45;
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 13px 20px;
            border-radius: 9px;
            border: none;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-back {
            background: #eae6dc;
            color: #174b37;
        }

        .btn-save {
            background: #174b37;
            color: white;
        }

        @media(max-width: 600px) {
            body {
                padding: 18px;
            }

            .panel {
                padding: 20px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="eyebrow">Queenvi Catering Management</div>
        <h1>Edit Penugasan</h1>
        <div class="subtitle">
            Perbarui informasi tugas dan jadwal kerja karyawan.
        </div>
    </div>

    <div class="panel">

        @if($errors->any())
            <div class="alert">
                <strong>Periksa kembali data berikut:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/admin/penugasan/' . $penugasan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Pesanan Catering</label>
                <select name="order_id" required>
                    <option value="">-- Pilih Pesanan --</option>

                    @foreach($pesanan as $pesananItem)
                        <option value="{{ $pesananItem->id }}"
                            {{ old('order_id', $penugasan->order_id) == $pesananItem->id ? 'selected' : '' }}>
                            Pesanan #{{ $pesananItem->id }} -
                            {{ $pesananItem->nama_acara ?? 'Acara Catering' }}
                        </option>
                    @endforeach
                </select>

                @error('order_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Karyawan yang Bertugas</label>
                <select name="karyawan_id" required>
                    <option value="">-- Pilih Karyawan --</option>

                    @foreach($karyawan as $karyawanItem)
                        <option value="{{ $karyawanItem->id }}"
                            {{ old('karyawan_id', $penugasan->karyawan_id) == $karyawanItem->id ? 'selected' : '' }}>
                            {{ $karyawanItem->user->nama ?? 'Nama tidak tersedia' }}
                            - {{ $karyawanItem->jabatan->nama_jabatan ?? 'Tanpa Jabatan' }}
                        </option>
                    @endforeach
                </select>

                @error('karyawan_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Tugas yang Diberikan</label>
                <input
                    type="text"
                    name="tugas"
                    value="{{ old('tugas', $penugasan->tugas) }}"
                    placeholder="Contoh: Menyiapkan hidangan"
                    required
                >

                @error('tugas')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="form-group">
                    <label>Tanggal dan Waktu Mulai</label>
                    <input
                        type="datetime-local"
                        name="tanggal_mulai"
                        value="{{ old('tanggal_mulai', $penugasan->tanggal_mulai ? \Carbon\Carbon::parse($penugasan->tanggal_mulai)->format('Y-m-d\TH:i') : '') }}"
                    >

                    @error('tanggal_mulai')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal dan Waktu Selesai</label>
                    <input
                        type="datetime-local"
                        name="tanggal_selesai"
                        value="{{ old('tanggal_selesai', $penugasan->tanggal_selesai ? \Carbon\Carbon::parse($penugasan->tanggal_selesai)->format('Y-m-d\TH:i') : '') }}"
                    >

                    @error('tanggal_selesai')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Catatan Tambahan</label>
                <textarea name="catatan" placeholder="Tambahkan catatan jika diperlukan...">{{ old('catatan', $penugasan->catatan) }}</textarea>

                @error('catatan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <a href="{{ url('/admin/penugasan') }}" class="btn btn-back">
                    Batal
                </a>

                <button type="submit" class="btn btn-save">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>
