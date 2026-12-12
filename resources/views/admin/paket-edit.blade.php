<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 35px;
            background: #f5f2e9;
            font-family: 'DM Sans', sans-serif;
            color: #173f35;
        }

        .container { max-width: 750px; margin: auto; }

        .header {
            background: #173f35;
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .back {
            color: #e2c77e;
            text-decoration: none;
            font-size: 13px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            margin: 20px 0 8px;
        }

        .header p { color: #d5dfd7; font-size: 13px; margin: 0; }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            border: 1px solid #e8e1d2;
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd9ce;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
        }

        textarea { min-height: 110px; resize: vertical; }

        input:focus, textarea:focus {
            outline: none;
            border-color: #c9a64d;
        }

        .current-image {
            width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            margin-bottom: 12px;
        }

        .error { color: #b42318; font-size: 12px; margin-top: 6px; }

        .buttons { display: flex; gap: 10px; margin-top: 25px; }

        button, .btn-back {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        button { background: #c9a64d; color: #173f35; }

        .btn-back { background: #edf0eb; color: #173f35; }

        @media(max-width: 550px) {
            body { padding: 18px; }
            .form-card { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <a href="{{ url('/admin/paket') }}" class="back">← Kembali ke Kelola Paket</a>
        <h1>Edit Paket Catering</h1>
        <p>Perbarui informasi paket catering Queenvi Catering.</p>
    </div>

    <div class="form-card">
        <form action="{{ url('/admin/paket/' . $package->id) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Paket</label>
                <input type="text" name="nama_paket"
                       value="{{ old('nama_paket', $package->nama_paket) }}">
                @error('nama_paket')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi Paket</label>
                <textarea name="deskripsi">{{ old('deskripsi', $package->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga Paket (Rp)</label>
                <input type="number" name="harga"
                       value="{{ old('harga', $package->harga) }}" min="0">
                @error('harga')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Gambar Saat Ini</label>

                @if($package->gambar)
                    <img
                        src="{{ str_starts_with($package->gambar, 'paket/')
                            ? asset('storage/' . $package->gambar)
                            : asset('images/' . basename($package->gambar)) }}"
                        class="current-image"
                        alt="Gambar paket">
                @else
                    <p>Belum ada gambar.</p>
                @endif

                <label>Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                @error('gambar')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <a href="{{ url('/admin/paket') }}" class="btn-back">Batal</a>
                <button type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</div>

</body>
</html>
