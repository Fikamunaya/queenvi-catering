<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan | Queenvi Catering</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f7f4eb;
            color: #193c2d;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            background: #204b38;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .panel {
            overflow-x: auto;
            padding: 20px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 5px 20px #193c2d12;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #edf2ec;
        }

        /* Harga tidak boleh terpisah baris */
        .price {
            white-space: nowrap;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fff0c7;
            color: #805d00;
            font-size: 12px;
        }

        .success {
            background: #dff5e5;
            color: #206b39;
        }

        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: #e2f5e7;
            color: #206b39;
        }

        .error {
            background: #fde8e8;
            color: #9b2525;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #777;
        }

        .action-form {
            margin-top: 10px;
        }

        .confirm-btn {
            background: #b18a36;
            color: #fff;
            font-weight: bold;
        }

        /* Jendela Detail Pesanan */
        .detail-modal {
            position: fixed;
            inset: 0;
            z-index: 999;
            background: rgba(0, 0, 0, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-y: auto;
        }

        .detail-content {
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 25px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px #0002;
        }

        .detail-content h3 {
            margin-top: 0;
            color: #204b38;
        }

        .detail-content p {
            line-height: 1.6;
            color: #555;
        }

        .detail-content hr {
            border: none;
            border-top: 1px solid #eee;
            margin: 20px 0;
        }

        .detail-content h4 {
            color: #204b38;
        }

        .item-detail {
            padding: 12px;
            margin-bottom: 12px;
            background: #f7f4eb;
            border-radius: 8px;
        }

        .item-detail p {
            margin-bottom: 0;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .panel {
                padding: 12px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Kelola Pesanan</h1>
            <div class="subtitle">
                Queenvi Catering · Daftar pesanan pelanggan
            </div>
        </div>

        <a href="{{ auth()->user()->role === 'admin'
            ? url('/admin/dashboard')
            : url('/owner/dashboard') }}" class="btn">
            Kembali ke Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    <div class="panel">

        @if ($orders->isEmpty())

            <div class="empty">
                <h3>Belum Ada Pesanan</h3>
                <p>Pesanan pelanggan akan muncul di halaman ini.</p>
            </div>

        @else

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pelanggan</th>
                        <th>Acara</th>
                        <th>Detail Pesanan</th>
                        <th>Tanggal Acara</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($orders as $order)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $order->user->nama ?? 'Pelanggan' }}
                                <br>
                                <small>
                                    {{ $order->user->email ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $order->nama_acara ?? '-' }}
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="btn"
                                    onclick="document.getElementById('detail-{{ $order->id }}').style.display='flex'"
                                >
                                    Lihat Detail
                                </button>
                            </td>

                            <td>
                                {{ $order->tanggal_acara ?? '-' }}
                            </td>

                            <td class="price">
                                Rp&nbsp;{{ number_format($order->total_harga ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status {{ $order->status === 'dikonfirmasi' ? 'success' : '' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                @if ($order->status === 'menunggu')

                                    <form
                                        class="action-form"
                                        action="{{ url('/admin/pesanan/' . $order->id . '/konfirmasi') }}"
                                        method="POST"
                                        onsubmit="return confirm('Konfirmasi pesanan ini?')"
                                    >
                                        @csrf
                                        <button type="submit" class="btn confirm-btn">
                                            Konfirmasi
                                        </button>
                                    </form>

                                @elseif ($order->status === 'dikonfirmasi')

                                    @php
                                        $totalDibayar = $order->payments
                                            ->where('status_pembayaran', 'terverifikasi')
                                            ->sum('jumlah_bayar');
                                    @endphp

                                    @if ($totalDibayar >= $order->total_harga)

                                        <form
                                            class="action-form"
                                            action="{{ url('/admin/pesanan/' . $order->id . '/selesai') }}"
                                            method="POST"
                                            onsubmit="return confirm('Selesaikan pesanan ini?')"
                                        >
                                            @csrf
                                            <button type="submit" class="btn confirm-btn">
                                                Selesaikan Pesanan
                                            </button>
                                        </form>

                                    @else
                                        <span>Menunggu pelunasan</span>
                                    @endif

                                @else
                                    <span>-</span>
                                @endif
                            </td>
                        </tr>

                    @endforeach

                </tbody>
            </table>

            <!-- Modal Detail Pesanan dipindahkan ke luar tabel -->
            @foreach ($orders as $order)

                <div
                    id="detail-{{ $order->id }}"
                    class="detail-modal"
                    onclick="if(event.target === this) this.style.display='none'"
                >

                    <div class="detail-content">

                        <h3>
                            Detail Pesanan #{{ $order->id }}
                        </h3>

                        <p>
                            <strong>Nama Acara:</strong>
                            {{ $order->nama_acara ?? '-' }}
                        </p>

                        <p>
                            <strong>Tanggal:</strong>
                            {{ $order->tanggal_acara ?? '-' }}
                        </p>

                        <p>
                            <strong>Jam:</strong>
                            {{ $order->jam_acara ?? '-' }}
                        </p>

                        <p>
                            <strong>Jumlah Porsi:</strong>
                            {{ $order->jumlah_porsi ?? '-' }}
                        </p>

                        <p>
                            <strong>Alamat:</strong>
                            {{ $order->alamat_pengantaran ?? '-' }}
                        </p>

                        <p>
                            <strong>Catatan:</strong>
                            {{ $order->catatan ?? '-' }}
                        </p>

                        <hr>

                        <h4>Menu dan Paket</h4>

                        @forelse ($order->orderDetails as $detail)

                            <div class="item-detail">

                                <strong>
                                    {{ $detail->menu->nama_menu ?? $detail->package->nama_paket ?? 'Item' }}
                                </strong>

                                <p>
                                    Jumlah: {{ $detail->quantity }}
                                    <br>

                                    Harga:
                                    <span class="price">
                                        Rp&nbsp;{{ number_format($detail->price, 0, ',', '.') }}
                                    </span>

                                    <br>

                                    Subtotal:
                                    <span class="price">
                                        Rp&nbsp;{{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </span>
                                </p>

                            </div>

                        @empty

                            <p>Belum ada detail menu atau paket.</p>

                        @endforelse

                        <button
                            type="button"
                            class="btn"
                            onclick="document.getElementById('detail-{{ $order->id }}').style.display='none'"
                        >
                            Tutup
                        </button>

                    </div>
                </div>

            @endforeach

        @endif

    </div>

</div>
</body>
</html>
