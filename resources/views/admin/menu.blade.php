<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu | Queenvi Catering</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f7f4ec;
            color: #203d2c;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #31583f;
            text-decoration: none;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .table-wrapper {
            overflow-x: auto;
            background: white;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 4px 15px #0000000d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #203d2c;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        .price {
            white-space: nowrap;
        }
    </style>
</head>
<body>
<div class="container">

    <a href="{{ auth()->user()->role === 'admin'
        ? url('/admin/dashboard')
        : url('/owner/dashboard') }}" class="back">
        ← Kembali ke Dashboard
    </a>

    <h1>Kelola Menu</h1>
    <p class="subtitle">
        Daftar hidangan Queenvi Catering.
    </p>
        @if (session('success'))
    <div style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
        </div>
    @endif

        <a href="{{ url('/admin/menu/tambah') }}"
        style="display: inline-block; background: #14532d; color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none; margin-bottom: 20px;">
        + Tambah Menu
        </a>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Menu</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($menus as $menu)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $menu->nama_menu }}</td>
                        <td class="price">
                            Rp {{ number_format((float) $menu->harga, 0, ',', '.') }}
                        </td>
                        <td>{{ $menu->deskripsi ?? '-' }}</td>

                        <td>
                            <a href="{{ url('/admin/menu/' . $menu->id . '/edit') }}"
                               style="background:#d4a72c;color:#173f35;padding:7px 12px;border-radius:6px;text-decoration:none;">
                               Edit
                            </a>

                        <form action="{{ url('/admin/menu/' . $menu->id) }}"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                @csrf
                    @method('DELETE')

                        <button type="submit"
                                style="background:#991b1b;color:white;padding:7px 12px;border:0;border-radius:6px;cursor:pointer;">
                                Hapus
                        </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada data menu.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
