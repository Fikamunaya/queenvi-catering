<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran | Queenvi Catering</title>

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
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 28px;
        }

        .alert {
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .success {
            background: #dff3e4;
            color: #245b36;
        }

        .error {
            background: #fbe3df;
            color: #8b3026;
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
            border-bottom: 1px solid #eee;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #203d2c;
            color: white;
        }

        .status {
            font-weight: bold;
            color: #a16b16;
        }

        .verified {
            color: #287545;
        }

        .button {
            display: inline-block;
            border: none;
            border-radius: 6px;
            padding: 9px 12px;
            background: #203d2c;
            color: white;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .button:hover {
            background: #31583f;
        }

        .proof {
            color: #31583f;
            text-decoration: underline;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #31583f;
            text-decoration: none;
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

    <h1>Verifikasi Pembayaran</h1>
    <p class="subtitle">
        Kelola dan periksa pembayaran pelanggan Queenvi Catering.
    </p>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pelanggan</th>
                    <th>Jenis Pembayaran</th>
                    <th>Metode</th>
                    <th>Jumlah Bayar</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $payment->order?->user?->nama ?? '-' }}
                        </td>

                        <td>
                            {{ ucfirst($payment->jenis_pembayaran) }}
                        </td>

                        <td>
                            {{ $payment->metode_bayar }}
                        </td>

                        <td>
                            Rp {{ number_format((float) $payment->jumlah_bayar, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($payment->bukti_pembayaran)
                                <a class="proof"
                                   href="{{ asset('storage/' . $payment->bukti_pembayaran) }}"
                                   target="_blank">
                                    Lihat Bukti
                                </a>
                            @else
                                Belum ada bukti
                            @endif
                        </td>

                        <td>
                            @if($payment->status_pembayaran === 'terverifikasi')
                                <span class="status verified">
                                    Terverifikasi
                                </span>
                            @else
                                <span class="status">
                                    {{ ucfirst($payment->status_pembayaran) }}
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($payment->status_pembayaran === 'menunggu')

                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">

                                    <form
                                    action="{{ url('/admin/pembayaran/' . $payment->id . '/verifikasi') }}"
                                    method="POST"
                                    onsubmit="return confirm('Verifikasi pembayaran ini?')">

                            @csrf

                                <button type="submit" class="button">
                                Verifikasi
                                </button>
                                    </form>

                                    <form
                                        action="{{ url('/admin/pembayaran/' . $payment->id . '/tolak') }}"
                                        method="POST"
                                        onsubmit="return confirm('Tolak pembayaran ini?')">

                            @csrf

                                <button type="submit"
                                        class="button"
                                        style="background: #a33b32;">
                                        Tolak
                                </button>
                                </form>

                                 </div>

                            @else
                                Selesai diproses
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
