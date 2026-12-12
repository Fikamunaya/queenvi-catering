
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu {{ $category->nama_kategori }} | Queenvi Catering</title>

    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f7f5ed;
            color: #174536;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #174536;
            text-decoration: none;
            font-weight: bold;
        }

        h1 {
            margin-bottom: 8px;
        }

        .description {
            color: #666;
            margin-bottom: 30px;
        }

       .menu-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

@media (max-width: 768px) {
    .menu-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 480px) {
    .menu-grid {
        grid-template-columns: 1fr;
    }
}
        .menu-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

       .menu-card img {
            width: 100%;
            height: 220px;
            object-fit: contain;
            background: #f7f5ed;
            display: block;
        }

        .menu-content {
            padding: 18px;
        }

        .menu-content h2 {
            margin-top: 0;
            font-size: 20px;
        }

        .menu-content p {
            color: #666;
            line-height: 1.5;
        }

        .price {
            color: #174536;
            font-size: 18px;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px;
            }
        }
    </style>
</head>
<body>
    <main class="container">
        <a href="{{ url('/pelanggan/dashboard') }}" class="back-link">
            &larr; Kembali ke Dashboard
        </a>

        <h1>{{ $category->nama_kategori }}</h1>

        <p class="description">
            {{ $category->deskripsi ?? 'Pilihan menu Queenvi Catering untukmu.' }}
        </p>

        <div class="menu-grid">
            @forelse ($category->menus as $menu)
                <article class="menu-card">
                    @if ($menu->gambar)
                        <img
                            src="{{ str_starts_with($menu->gambar, 'menu/') ? asset('storage/' . $menu->gambar) : asset('images/' . $menu->gambar) }}"
                            alt="{{ $menu->nama_menu }}"
                        >
                    @else
                        <div style="height: 190px; display: flex; align-items: center; justify-content: center; background: #e8eddf;">
                            <span>{{ $menu->nama_menu }}</span>
                        </div>
                    @endif

                    <div class="menu-content">
                        <h2>{{ $menu->nama_menu }}</h2>

                        <p>
                            {{ $menu->deskripsi ?? 'Menu pilihan dari Queenvi Catering.' }}
                        </p>

                        <div class="price">
                            Rp{{ number_format($menu->harga, 0, ',', '.') }}
                        </div>
                    </div>
                </article>
            @empty
                <p>Belum ada menu untuk kategori ini.</p>
            @endforelse
        </div>
    </main>
</body>
</html>
