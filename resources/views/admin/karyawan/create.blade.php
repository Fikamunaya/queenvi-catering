<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Karyawan | Queenvi Catering</title>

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
            color: #304337;
        }

        .container {
            max-width: 950px;
            margin: auto;
        }

        .back {
            display: inline-block;
            color: #174b37;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .back:hover {
            color: #ad8b4b;
        }

        .heading {
            margin-bottom: 25px;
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
            font-size: 13px;
            color: #92978f;
        }

        .form-card {
            background: white;
            border: 1px solid #eee9dc;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 6px 25px rgba(30, 55, 40, .04);
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: #174b37;
            font-size: 20px;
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

        .full {
            grid-column: 1 / -1;
        }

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
            transition: .2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #ad8b4b;
            box-shadow: 0 0 0 3px rgba(173, 139, 75, .10);
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .error {
            color: #c14f48;
            font-size: 11px;
        }

        .hint {
            color: #999;
            font-size: 10px;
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
            transition: .2s;
        }

        .btn-cancel {
            background: #f0eee7;
            color: #687269;
        }

        .btn-save {
            background: #174b37;
            color: white;
        }

        .btn-save:hover {
            background: #236548;
        }

        .alert {
            background: #fcebea;
            color: #b44c45;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        @media(max-width: 650px) {
            body {
                padding: 20px 12px;
            }

            .form-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ url('/admin/karyawan') }}" class="back">
        ← Kembali ke Daftar Karyawan
    </a>

    <div class="heading">
        <div class="eyebrow">Queenvi Catering Management</div>
        <h1>Tambah Karyawan</h1>
        <div class="subtitle">
            Lengkapi informasi untuk mendaftarkan karyawan baru.
        </div>
    </div>

    @if($errors->any())
        <div class="alert">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/admin/karyawan') }}" method="POST">
        @csrf

        <div class="form-card">

            <h3 class="section-title">Informasi Pribadi</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                    @error('nama') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full">
                    <label>Alamat Lengkap *</label>
                    <textarea name="alamat" placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
                    @error('alamat') <span class="error">{{ $message }}</span> @enderror
                </div>

            </div>

            <h3 class="section-title">Informasi Pekerjaan</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Jabatan *</label>
                    <select name="jabatan_id" required>
                        <option value="">Pilih jabatan</option>
                        @foreach($jabatan as $item)
                            <option value="{{ $item->id }}" {{ old('jabatan_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_jabatan }}
                            </option>
                        @endforeach
                    </select>
                    @error('jabatan_id') <span class="error">{{ $message }}</span> @enderror
                    <span class="hint">Jabatan harus sudah tersedia di data Jabatan.</span>
                </div>

                <div class="form-group">
                    <label>Tanggal Masuk *</label>
                    <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk') }}" required>
                    @error('tanggal_masuk') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Gaji Pokok (Rp) *</label>
                    <input type="number" name="gaji_pokok" value="{{ old('gaji_pokok') }}" min="0" placeholder="Contoh: 3000000" required>
                    @error('gaji_pokok') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Nomor Rekening *</label>
                    <input type="text" name="no_rekening" value="{{ old('no_rekening') }}" placeholder="Masukkan nomor rekening" required>
                    @error('no_rekening') <span class="error">{{ $message }}</span> @enderror
                </div>

            </div>

            <h3 class="section-title">Akun Login Karyawan</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" required>
                    @error('password') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password *</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
                </div>

            </div>

            <div class="actions">
                <a href="{{ url('/admin/karyawan') }}" class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn btn-save">
                    Simpan Karyawan
                </button>
            </div>

        </div>
    </form>

</div>

</body>
</html>
