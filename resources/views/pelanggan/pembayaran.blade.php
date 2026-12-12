<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Queenvi Catering</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --green: #173f35;
            --green-light: #285b4b;
            --cream: #f7f5ed;
            --gold: #e6c878;
            --text: #29443d;
            --muted: #77857d;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        .navbar {
            background: var(--green);
            padding: 18px 7%;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            color: var(--gold);
            font-family: Georgia, serif;
            font-size: 26px;
            font-weight: bold;
        }

        .brand small {
            display: block;
            color: white;
            font-family: Arial, sans-serif;
            font-size: 9px;
            letter-spacing: 4px;
            text-align: center;
        }

        .back-link {
            color: white;
            font-size: 13px;
            text-decoration: none;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .heading {
            text-align: center;
            margin-bottom: 28px;
        }

        .heading span {
            color: #9b7c32;
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: bold;
        }

        .heading h1 {
            color: var(--green);
            font-family: Georgia, serif;
            font-size: 36px;
            margin: 10px 0;
        }

        .heading p {
            color: var(--muted);
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 18px;
            border: 1px solid #ece7db;
            box-shadow: 0 8px 25px #203d2e0a;
            margin-bottom: 20px;
        }

        .card h3 {
            color: var(--green);
            font-family: Georgia, serif;
            margin-top: 0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            border-bottom: 1px solid #eee9de;
            font-size: 14px;
        }

        .summary-row strong {
            color: var(--green);
            text-align: right;
        }

        .summary-row:last-child {
            border-bottom: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: var(--green);
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dcded4;
            border-radius: 9px;
            font-size: 14px;
            background: #fffefa;
        }

        .form-group input[type="file"] {
            background: #f8f6ef;
        }

        .note {
            background: #f8f3df;
            border-left: 4px solid var(--gold);
            padding: 14px;
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.7;
            color: #75602b;
            margin-bottom: 20px;
        }

        .error {
            color: #b33b32;
            font-size: 12px;
            margin-top: 6px;
        }

        .btn {
            width: 100%;
            border: 0;
            background: var(--green);
            color: white;
            padding: 15px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--green-light);
        }

        .alert {
            background: #f9dfdc;
            color: #963b34;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 16px 5%;
            }

            .container {
                margin-top: 25px;
            }

            .card {
                padding: 20px;
            }

            .heading h1 {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="brand">
        Queenvi
        <small>CATERING</small>
    </div>

    <a href="{{ url('/pelanggan/pesanan-saya') }}"
       class="back-link">
        Kembali
    </a>
</nav>

<main class="container">

    <div class="heading">
        <span>QUEENVI CATERING</span>
        <h1>Pembayaran Pesanan</h1>
        <p>Selesaikan pembayaran pesanan Anda dengan mudah.</p>
    </div>

    @if (session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    <section class="card">
        <h3>Ringkasan Pesanan</h3>

        <div class="summary-row">
            <span>Nomor Pesanan</span>
            <strong>#{{ $order->id }}</strong>
        </div>

        <div class="summary-row">
            <span>Total Pesanan</span>
            <strong>
                Rp{{ number_format($order->total_harga, 0, ',', '.') }}
            </strong>
        </div>

        <div class="summary-row">
            <span>Sudah Dibayar</span>
            <strong>
                Rp{{ number_format($totalDibayar, 0, ',', '.') }}
            </strong>
        </div>

        <div class="summary-row">
            <span>Sisa Pembayaran</span>
            <strong>
                Rp{{ number_format($sisaPembayaran, 0, ',', '.') }}
            </strong>
        </div>
    </section>

    <section class="card">
        <h3>Formulir Pembayaran</h3>

        <div class="note">
            Silakan pilih jenis dan metode pembayaran.
            Pembayaran akan diperiksa oleh admin sebelum dinyatakan terverifikasi.
        </div>

        <form action="{{ url('/pelanggan/pembayaran/' . $order->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Jenis Pembayaran</label>

                <select name="jenis_pembayaran" required>
                    @if ($totalDibayar <= 0)
                        <option value="dp">DP 50%</option>
                        <option value="lunas">Bayar Lunas 100%</option>
                    @else
                        <option value="pelunasan">Pelunasan Sisa Tagihan</option>
                    @endif
                </select>

                @error('jenis_pembayaran')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>

                <select name="metode_bayar" required>
                    <option value="">-- Pilih Metode --</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="QRIS">QRIS</option>
                    <option value="Tunai">Tunai</option>
                </select>

                @error('metode_bayar')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Bukti Pembayaran</label>

                <input type="file"
                       name="bukti_pembayaran"
                       accept=".jpg,.jpeg,.png"
                       required>

                <small>Format JPG, JPEG, atau PNG. Maksimal 2 MB.</small>

                @error('bukti_pembayaran')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">
                Kirim Pembayaran
            </button>

        </form>
    </section>

</main>

</body>
</html>
