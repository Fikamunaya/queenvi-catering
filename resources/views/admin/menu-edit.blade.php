<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Queenvi Catering</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f2e9;
            color: #173f35;
            margin: 0;
            padding: 30px;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
        }
        h1 { margin-top: 0; }
        label {
            display: block;
            margin-top: 16px;
            font-weight: bold;
        }
        input, textarea, select {
            box-sizing: border-box;
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 7px;
        }
        button {
            margin-top: 22px;
            padding: 12px 20px;
            background: #173f35;
            color: white;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
        }
        .back { color: #173f35; }
        .error { color: #b91c1c; margin-top: 5px; }
        img { width: 150px; margin-top: 10px; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container">
    <a href="{{ url('/admin/menu') }}" class="back">
        ← Kembali ke Kelola Menu
    </a>

    <h1>Edit Menu</h1>
    <p>Perbarui informasi hidangan Queenvi Catering.</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ url('/admin/menu/' . $menu->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Menu</label>
        <input type="text" name="nama_menu"
               value="{{ old('nama_menu', $menu->nama_menu) }}" required>

        <label>Kategori</label>
        <select name="category_id" required>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>

        <label>Harga (Rp)</label>
        <input type="number" name="harga" min="0" step="1"
               value="{{ old('harga', $menu->harga) }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi', $menu->deskripsi) }}</textarea>

        <label>Gambar Saat Ini</label>
        @if ($menu->gambar)
            <div>
                <img src="{{ str_starts_with($menu->gambar, 'menu/') ? asset('storage/' . $menu->gambar) : asset('images/' . $menu->gambar) }}"
                     alt="{{ $menu->nama_menu }}">
            </div>
        @else
            <p>Belum ada gambar.</p>
        @endif

        <label>Ganti Gambar (opsional)</label>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">

        <button type="submit">Simpan Perubahan</button>
    </form>
</div>
</body>
</html>
