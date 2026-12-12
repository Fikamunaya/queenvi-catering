<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f5f1e8;
            color: #263c30;
            min-height: 100vh;
            padding: 45px 20px;
        }

        .container {
            max-width: 760px;
            margin: auto;
        }

        .header {
            background: linear-gradient(135deg, #102d22, #1d4935);
            color: #fffaf0;
            padding: 35px 40px;
            border-radius: 18px 18px 0 0;
            border-bottom: 3px solid #c5a45e;
        }

        .brand {
            color: #d9bd7c;
            font-size: 12px;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .header p {
            color: #e1e5dc;
            font-size: 14px;
        }

        .form-card {
            background: #fffdf8;
            padding: 38px 40px;
            border-radius: 0 0 18px 18px;
            box-shadow: 0 12px 35px rgba(25, 48, 35, 0.09);
        }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .form-description {
            color: #85877e;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #304b39;
        }

        .required {
            color: #b58b42;
        }

        input, textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e2ddcf;
            border-radius: 9px;
            background: #fffefa;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #263c30;
            outline: none;
            transition: 0.3s;
        }

        input:focus, textarea:focus {
            border-color: #b99a5a;
            box-shadow: 0 0 0 3px rgba(185, 154, 90, 0.12);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input[type="file"] {
            padding: 12px;
            background: #f8f5ed;
        }

        .current-image {
            margin-top: 12px;
        }

        .current-image img {
            width: 150px;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #c5a45e;
        }

        .hint {
            color: #99988e;
            font-size: 11px;
            margin-top: 7px;
        }

        .error {
            color: #b33b32;
            font-size: 12px;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .btn {
            padding: 13px 23px;
            border-radius: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: 0.3s;
            border: none;
        }

        .btn-submit {
            background: #173c2b;
            color: #fffaf0;
            border: 1px solid #c5a45e;
        }

        .btn-submit:hover {
            background: #24563d;
            transform: translateY(-2px);
        }

        .btn-back {
            background: #eee9dc;
            color: #405343;
        }

        .btn-back:hover {
            background: #e3dccb;
        }

        @media (max-width: 600px) {
            .header, .form-card {
                padding: 27px 22px;
            }

            .header h1 {
                font-size: 26px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <div class="brand">Queenvi Catering</div>
            <h1>Edit Kategori</h1>
            <p>Perbarui informasi kategori hidangan Anda.</p>
        </div>

        <div class="form-card">
            <h2 class="form-title">Informasi Kategori</h2>
            <p class="form-description">
                Ubah informasi kategori sesuai kebutuhan.
            </p>

            <form action="{{ url('/admin/kategori/' . $category->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Kategori <span class="required">*</span></label>
                    <input type="text" name="nama_kategori"
                           value="{{ old('nama_kategori', $category->nama_kategori) }}"
                           required>

                    @error('nama_kategori')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Deskripsi Kategori</label>
                    <textarea name="deskripsi"
                              placeholder="Tuliskan deskripsi kategori...">{{ old('deskripsi', $category->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Gambar Kategori Saat Ini</label>

                    @if($category->gambar)
                        <div class="current-image">
                            <img src="{{ str_starts_with($category->gambar, 'kategori/')
                                ? asset('storage/' . $category->gambar)
                                : asset('images/' . basename($category->gambar)) }}"
                                alt="{{ $category->nama_kategori }}">
                        </div>
                    @else
                        <p class="hint">Belum ada gambar kategori.</p>
                    @endif
                </div>

                <div class="form-group">
                    <label>Ganti Gambar Kategori</label>
                    <input type="file" name="gambar"
                           accept=".jpg,.jpeg,.png,.webp">
                    <p class="hint">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.</p>

                    @error('gambar')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ url('/admin/kategori') }}" class="btn btn-back">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-submit">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>
</body>
</html>
```