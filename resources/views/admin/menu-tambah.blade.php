<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu | Queenvi Catering</title>
    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f7f4ec;
            color: #203d2c;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 14px;
        }
        label {
            display: block;
            margin: 16px 0 7px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 7px;
            box-sizing: border-box;
        }
        button {
            margin-top: 22px;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            background: #203d2c;
            color: white;
            cursor: pointer;
        }
        a {
            color: #31583f;
            text-decoration: none;
        }
        .error {
            color: #b42318;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="container">
    <a href="{{ url('/admin/menu') }}">← Kembali ke Kelola Menu</a>
    <h1>Tambah Menu</h1>

    @if ($errors->any())
        <div class="error">
            <p>Periksa kembali data yang kamu isi:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/admin/menu') }}" method="POST"
          enctype="multipart/form-data">
        @csrf

        <label for="nama_menu">Nama Menu</label>
        <input id="nama_menu" name="nama_menu" type="text"
               value="{{ old('nama_menu') }}" required>

        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id') == $category->id)>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>

        <label for="harga">Harga (Rp)</label>
        <input id="harga" name="harga" type="number" min="0"
               step="100" value="{{ old('harga') }}" required>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi"
                  rows="4">{{ old('deskripsi') }}</textarea>

        <label for="gambar">Foto Menu (opsional)</label>
        <input id="gambar" name="gambar" type="file"
               accept=".jpg,.jpeg,.png,.webp">

        <button type="submit">Simpan Menu</button>
    </form>
</div>
</body>
</html>
