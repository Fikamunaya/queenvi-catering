<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karyawan | Queenvi Catering</title>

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
            max-width: 950px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 24px;
            color: #174b37;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .eyebrow {
            color: #ad8b4b;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        h1 {
            font: 600 34px 'Playfair Display', serif;
            color: #174b37;
            margin: 8px 0;
        }

        .subtitle {
            font-size: 13px;
            color: #92978f;
        }

        .form-card {
            margin-top: 25px;
            padding: 30px;
            background: white;
            border: 1px solid #eee9dc;
            border-radius: 14px;
            box-shadow: 0 6px 25px rgba(30,55,40,.04);
        }

        .section-title {
            font: 600 20px 'Playfair Display', serif;
            color: #174b37;
            margin: 0 0 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee9dc;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .full { grid-column: 1 / -1; }

        label {
            font-size: 12px;
            font-weight: 700;
            color: #526356;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e5e5dc;
            border-radius: 8px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #304337;
            background: #fdfdfb;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #ad8b4b;
            box-shadow: 0 0 0 3px rgba(173,139,75,.10);
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .error {
            color: #c14f48;
            font-size: 11px;
        }

        .alert {
            padding: 14px 18px;
            background: #fcebea;
            color: #b44c45;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #eee9dc;
            padding-top: 22px;
        }

        .btn {
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-cancel {
            background: #f0eee7;
            color: #687269;
        }

        .btn-save {
            background: #174b37;
            color: white;
        }

        .btn-save:hover { background: #236548; }

        @media(max-width:650px) {
            body { padding: 20px 12px; }
            .form-card { padding: 20px; }
            .form-grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }
            h1 { font-size: 28px; }
        }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ url('/admin/karyawan/'.$item->id) }}" class="back">
        ← Kembali ke Detail Karyawan
    </a>

    <div>
        <div class="eyebrow">QUEENVI CATERING MANAGEMENT</div>
        <h1>Edit Karyawan</h1>
        <div class="subtitle">
            Perbarui informasi karyawan Queenvi Catering.
        </div>
    </div>

    @if($errors->any())
        <div class="alert" style="margin-top:20px;">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/admin/karyawan/'.$item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-card">

            <h3 class="section-title">Informasi Pribadi</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama"
                        value="{{ old('nama', $item->user->nama) }}" required>
                    @error('nama') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email"
                        value="{{ old('email', $item->user->email) }}" required>
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" name="no_hp"
                        value="{{ old('no_hp', $item->user->no_hp) }}">
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required>
                        <option value="L" {{ old('jenis_kelamin', $item->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $item->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Alamat Lengkap *</label>
                    <textarea name="alamat" required>{{ old('alamat', $item->alamat) }}</textarea>
                    @error('alamat') <span class="error">{{ $message }}</span> @enderror
                </div>

            </div>

            <h3 class="section-title">Informasi Pekerjaan</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Jabatan *</label>
                    <select name="jabatan_id" required>
                        @foreach($jabatan as $jabatanItem)
                            <option value="{{ $jabatanItem->id }}"
                                {{ old('jabatan_id', $item->jabatan_id) == $jabatanItem->id ? 'selected' : '' }}>
                                {{ $jabatanItem->nama_jabatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Masuk *</label>
                    <input type="date" name="tanggal_masuk"
                        value="{{ old('tanggal_masuk', $item->tanggal_masuk ? \Carbon\Carbon::parse($item->tanggal_masuk)->format('Y-m-d') : '') }}" required>
                </div>

                <div class="form-group">
                    <label>Gaji Pokok (Rp) *</label>
                    <input type="number" name="gaji_pokok"
                        value="{{ old('gaji_pokok', $item->gaji_pokok) }}" min="0" required>
                </div>

                <div class="form-group">
                    <label>Nomor Rekening *</label>
                    <input type="text" name="no_rekening"
                        value="{{ old('no_rekening', $item->no_rekening) }}" required>
                </div>

                <div class="form-group">
                    <label>Status Kerja *</label>
                    <select name="status_kerja" required>
                        <option value="aktif" {{ old('status_kerja', $item->status_kerja) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status_kerja', $item->status_kerja) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

            </div>

            <div class="actions">
                <a href="{{ url('/admin/karyawan/'.$item->id) }}" class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn btn-save">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

        @if($item->status_kerja === 'aktif')
        <form action="{{ url('/admin/karyawan/'.$item->id.'/nonaktifkan') }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menonaktifkan karyawan ini?')"
            style="margin-top: 15px;">
            @csrf
            @method('PATCH')

            <button type="submit"
                    style="background:#a94442; color:white; border:none;
                        padding:12px 20px; border-radius:8px;
                        cursor:pointer; font-weight:600;">
                Nonaktifkan Karyawan
            </button>
        </form>
    @endif

</div>

</body>
</html>
