<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paket | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px;
            background: #f5f2e9;
            font-family: 'DM Sans', sans-serif;
            color: #173f35;
        }

        .container {
            max-width: 1150px;
            margin: auto;
        }

        .header {
            background: #173f35;
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 28px;
        }

        .back {
            color: #e2c77e;
            text-decoration: none;
            font-size: 13px;
        }

        .header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            margin: 22px 0 8px;
        }

        .header p {
            color: #d5dfd7;
            font-size: 13px;
            margin: 0;
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
        }

        .btn-add {
            background: #c9a64d;
            color: #173f35;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .package-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .package-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #e8e1d2;
            box-shadow: 0 5px 18px rgba(23,63,53,.04);
        }

        .package-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: #edf3ee;
        }

        .no-image {
            height: 190px;
            display: grid;
            place-items: center;
            color: #8b998e;
            background: #edf3ee;
            font-size: 13px;
        }

        .package-content {
            padding: 20px;
        }

        .package-content h3 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            margin: 0 0 10px;
        }

        .description {
            color: #78847c;
            font-size: 12px;
            line-height: 1.7;
            min-height: 42px;
        }

        .price {
            color: #a47d2d;
            font-size: 18px;
            font-weight: 700;
            margin: 18px 0;
        }

        .actions {
            display: flex;
            gap: 9px;
            border-top: 1px solid #eeeae0;
            padding-top: 15px;
        }

        .btn-edit, .btn-delete {
            border: 0;
            padding: 9px 13px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-edit {
            background: #f8f0df;
            color: #8c6926;
        }

        .btn-delete {
            background: #fbe9e7;
            color: #a52a2a;
        }

        .empty {
            background: white;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            color: #78847c;
            grid-column: 1 / -1;
        }

        .message {
            background: #e8f3e9;
            color: #22633b;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media(max-width: 800px) {
            .package-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 550px) {
            body { padding: 18px; }
            .package-grid {
                grid-template-columns: 1fr;
            }
            .section-title {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <a href="{{ auth()->user()->role === 'admin'
            ? url('/admin/dashboard')
            : url('/owner/dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

        <h1>Kelola Paket Catering</h1>
        <p>Kelola pilihan paket terbaik untuk pelanggan Queenvi Catering.</p>
    </div>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    <div class="section-title">
        <div>
            <h2>Daftar Paket</h2>
            <p>Kelola informasi dan harga paket catering.</p>
        </div>

        <a href="{{ url('/admin/paket/tambah') }}" class="btn-add">
            + Tambah Paket
        </a>
    </div>

    <div class="package-grid">

        @forelse($packages as $package)

            <div class="package-card">

                @if($package->gambar)
                    <img src="{{ str_starts_with($package->gambar, 'paket/')
                        ? asset('storage/' . $package->gambar)
                        : asset('images/' . basename($package->gambar)) }}"
                        class="package-image"
                        alt="{{ $package->nama_paket }}">
                @else
                    <div class="no-image">Belum ada gambar paket</div>
                @endif

                <div class="package-content">

                    <h3>{{ $package->nama_paket }}</h3>

                    <div class="description">
                        {{ $package->deskripsi ?? 'Belum ada deskripsi paket.' }}
                    </div>

                    <div class="price">
                        Rp {{ number_format((float)$package->harga, 0, ',', '.') }}
                    </div>

                    <div class="actions">
                        <a href="{{ url('/admin/paket/' . $package->id . '/edit') }}"
                           class="btn-edit">
                            Edit
                        </a>

                        <form action="{{ url('/admin/paket/' . $package->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        @empty

            <div class="empty">
                Belum ada paket catering yang tersedia.
            </div>

        @endforelse

    </div>

</div>
</body>
</html>
