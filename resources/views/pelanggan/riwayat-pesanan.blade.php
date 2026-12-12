<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | Queenvi Catering</title>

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
            --white: #ffffff;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        .navbar {
            background: var(--green);
            color: white;
            padding: 17px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .brand {
            color: var(--gold);
            font-family: Georgia, serif;
            font-size: 27px;
            font-weight: bold;
        }

        .brand small {
            display: block;
            color: #f8f4e7;
            font-family: Arial, sans-serif;
            font-size: 9px;
            letter-spacing: 4px;
            text-align: center;
        }

        .nav-links {
            display: flex;
            gap: 24px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #fff;
            font-size: 14px;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--gold);
        }

        .hero {
            background: linear-gradient(115deg, #f0ecdc, #fffdf7);
            padding: 48px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 28px;
            border-bottom: 1px solid #e7e0cd;
        }

        .eyebrow {
            color: #9b7c32;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 11px;
            font-weight: bold;
        }

        .hero h1 {
            color: var(--green);
            font-family: Georgia, serif;
            font-size: clamp(30px, 4vw, 43px);
            margin: 12px 0;
        }

        .hero p {
            color: #64766e;
            line-height: 1.7;
            margin-bottom: 0;
        }

        .hero-note {
            background: #e9ead8;
            padding: 22px;
            border-radius: 18px;
            max-width: 270px;
            text-align: center;
            line-height: 1.7;
            color: var(--green);
            font-size: 13px;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .section-heading h2 {
            font-family: Georgia, serif;
            color: var(--green);
            margin: 0 0 6px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        .button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .button-primary {
            background: var(--green);
            color: white;
        }

        .button-primary:hover {
            background: var(--green-light);
            transform: translateY(-1px);
        }

        .button-outline {
            border: 1px solid #b7c5be;
            color: var(--green);
            background: white;
        }

        .button-cancel {
            background: #fff5f2;
            color: #a64d43;
            border: 1px solid #e8c5bd;
            cursor: pointer;
        }

        .button-cancel:hover {
            background: #f8e5df;
            border-color: #c98779;
        }

        .order-card {
            display: grid;
            grid-template-columns: 190px minmax(0, 1fr) 255px;
            gap: 24px;
            align-items: stretch;
            padding: 20px;
            background: white;
            border: 1px solid #ece7db;
            border-radius: 18px;
            margin-bottom: 20px;
            box-shadow: 0 7px 24px #203d2e0a;
        }

        .food-image {
            width: 100%;
            height: 205px;
            object-fit: cover;
            border-radius: 12px;
            background: #eeeadc;
        }

        .food-placeholder {
            width: 100%;
            height: 205px;
            border-radius: 12px;
            background: linear-gradient(145deg, #e9ead8, #f8edcf);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 54px;
        }

        .order-number {
            color: #8c7131;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .order-info h3 {
            color: var(--green);
            font-family: Georgia, serif;
            font-size: 23px;
            margin: 8px 0 16px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            font-size: 13px;
            color: #526b61;
        }

        .info-item strong {
            display: block;
            color: var(--green);
            font-size: 11px;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .items {
            background: #f8f6ef;
            border-radius: 12px;
            padding: 14px;
            margin-top: 18px;
        }

        .items h4 {
            margin: 0 0 12px;
            color: var(--green);
            font-size: 13px;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #e8e4d8;
            font-size: 12px;
        }

        .item-row:last-child {
            border-bottom: 0;
        }

        .item-name {
            font-weight: 600;
        }

        .item-sub {
            color: var(--muted);
            margin-top: 4px;
        }

        .order-summary {
            border-left: 1px solid #eee9de;
            padding-left: 22px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 23px;
        }

        .status-menunggu {
            background: #fff0c9;
            color: #95620b;
        }

        .status-proses {
            background: #dcefe0;
            color: #276744;
        }

        .status-selesai {
            background: #d9eee4;
            color: #176446;
        }

        .status-batal {
            background: #f9dfdc;
            color: #a33f38;
        }

        .status-lain {
            background: #e7e9e5;
            color: #56645c;
        }

        .total-label {
            color: var(--muted);
            font-size: 13px;
        }

        .total-price {
            color: var(--green);
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: bold;
            margin: 7px 0 24px;
            overflow-wrap: anywhere;
        }

        .payment-info {
            width: 100%;
            background: #f8f6ef;
            border: 1px solid #ece7db;
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 20px;
        }

        .payment-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            font-size: 12px;
            color: var(--muted);
            border-bottom: 1px solid #e8e4d8;
        }

        .payment-row strong {
            color: var(--green);
            text-align: right;
        }

        .payment-info p {
            color: #95620b;
            font-size: 12px;
            line-height: 1.6;
            margin: 12px 0 0;
        }

        .payment-info .button {
            width: 100%;
            margin-top: 12px;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: auto;
        }

        .empty-state {
            background: white;
            border: 1px solid #ece7db;
            border-radius: 18px;
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            color: var(--green);
            font-family: Georgia, serif;
            font-size: 25px;
        }

        .empty-state p {
            color: var(--muted);
            line-height: 1.7;
        }

        .footer-note {
            margin: 38px auto 20px;
            text-align: center;
            color: #78886e;
            font-size: 12px;
        }

        .footer-note span {
            color: #ad8b3d;
        }

        @media (max-width: 900px) {
            .order-card {
                grid-template-columns: 145px minmax(0, 1fr);
            }

            .food-image,
            .food-placeholder {
                height: 175px;
            }

            .order-summary {
                grid-column: 1 / -1;
                border-left: 0;
                border-top: 1px solid #eee9de;
                padding: 18px 0 0;
            }

            .status {
                margin-bottom: 12px;
            }

            .total-price {
                margin-bottom: 15px;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px 5%;
            }

            .nav-links {
                gap: 15px;
            }

            .hero {
                padding: 32px 6%;
            }

            .hero-note {
                display: none;
            }

            .container {
                padding: 0 14px;
                margin-top: 25px;
            }

            .order-card {
                grid-template-columns: 1fr;
                padding: 15px;
                gap: 16px;
            }

            .food-image,
            .food-placeholder {
                height: 190px;
            }

            .info-grid {
                grid-template-columns: 1fr 1fr;
            }

            .order-summary {
                grid-column: auto;
            }

            .total-price {
                font-size: 23px;
            }
        }

        .alert-success {
            background: #e8f3e9;
            border: 1px solid #b8d5bd;
            color: #245b36;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 22px;
        }

        .alert-success strong {
            display: block;
            margin-bottom: 5px;
        }

        .alert-success p {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-error {
            background: #fbe9e6;
            border: 1px solid #e8c0b9;
            color: #8b3026;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 22px;
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="{{ url('/pelanggan/dashboard') }}" class="brand">
        ♕ Queenvi
        <small>C A T E R I N G</small>
    </a>

    <nav class="nav-links">
        <a href="{{ url('/pelanggan/dashboard') }}">⌂ Dashboard</a>
        <a href="{{ url('/pelanggan/pesanan/buat') }}">♧ Buat Pesanan</a>
        <a href="{{ url('/pelanggan/riwayat-pesanan') }}" class="active">
            ▤ Pesanan Saya
        </a>
    </nav>
</header>

<section class="hero">
    <div>
        <div class="eyebrow">Queenvi Catering · Your Special Moments</div>
        <h1>{{ ($halaman ?? 'riwayat') === 'aktif' ? 'Pesanan Saya' : 'Riwayat Pesanan Saya' }}</h1>
        <p>Lihat semua perjalanan pesanan catering spesialmu<br>
            bersama Queenvi Catering.</p>
    </div>

    <div class="hero-note">
        <div style="font-size:28px; color:#a48742;">♕</div>
        Terima kasih telah mempercayakan momen spesialmu
        bersama Queenvi Catering. <span style="color:#a48742;">♥</span>
    </div>
</section>

<main class="container">

    <div class="section-heading">
        <div>
            <h2>Pesanan Kamu</h2>
            <p>Periksa rincian dan status pesananmu di sini.</p>
        </div>

        <a href="{{ url('/pelanggan/pesanan/buat') }}"
           class="button button-primary">
            + Buat Pesanan Baru
        </a>
    </div>
    
        @if (session('success'))
            <div class="alert-success">
                <strong>✓ Berhasil!</strong>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

    @forelse ($orders as $order)
        @php
            $statusValue = strtolower($order->status ?? 'menunggu');

            if (str_contains($statusValue, 'batal')) {
                $statusClass = 'status-batal';
            } elseif (str_contains($statusValue, 'selesai')
                || str_contains($statusValue, 'lunas')) {
                $statusClass = 'status-selesai';
            } elseif (str_contains($statusValue, 'proses')) {
                $statusClass = 'status-proses';
            } elseif (str_contains($statusValue, 'menunggu')) {
                $statusClass = 'status-menunggu';
            } else {
                $statusClass = 'status-lain';
            }

            $totalDibayar = $order->payments
                ->where('status_pembayaran', 'terverifikasi')
                ->sum('jumlah_bayar');

            $sisaPembayaran = $order->total_harga - $totalDibayar;

            $adaPembayaranMenunggu = $order->payments
                ->contains('status_pembayaran', 'menunggu');

            $sudahMulaiBekerja = $order->orderAssignments
                ->contains(function ($assignment) {
                    return in_array($assignment->status, ['berlangsung', 'selesai']);
                });
        @endphp

        <article class="order-card">

            <div>
                @if ($order->orderDetails->isNotEmpty())
                    @php
                        $firstDetail = $order->orderDetails->first();
                    @endphp

                    @if ($firstDetail->menu && $firstDetail->menu->gambar)
                        <img
                            class="food-image"
                            src="{{ asset('images/' . basename($firstDetail->menu->gambar)) }}"
                            alt="Menu pesanan"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <div class="food-placeholder" style="display:none;">♧</div>
                    @elseif ($firstDetail->package && $firstDetail->package->gambar)
                        <img
                            class="food-image"
                            src="{{ asset('images/' . basename($firstDetail->package->gambar)) }}"
                            alt="Paket catering"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <div class="food-placeholder" style="display:none;">♧</div>
                    @else
                        <div class="food-placeholder">♧</div>
                    @endif
                @else
                    <div class="food-placeholder">♧</div>
                @endif
            </div>

            <div class="order-info">
                <div class="order-number">
                    NO. PESANAN #{{ $order->id }}
                </div>

                <h3>{{ $order->nama_acara }}</h3>

                <div class="info-grid">
                    <div class="info-item">
                        <strong>Jenis Acara</strong>
                        {{ $order->eventType->nama_event
                            ?? $order->eventType->nama
                            ?? 'Acara' }}
                    </div>

                    <div class="info-item">
                        <strong>Tanggal Acara</strong>
                        {{ \Carbon\Carbon::parse($order->tanggal_acara)->format('d M Y') }}
                    </div>

                    <div class="info-item">
                        <strong>Waktu</strong>
                        {{ \Carbon\Carbon::parse($order->jam_acara)->format('H:i') }} WIB
                    </div>

                    <div class="info-item">
                        <strong>Jumlah Porsi</strong>
                        {{ $order->jumlah_porsi }} porsi
                    </div>
                </div>

                <div class="items">
                    <h4>♧ Rincian Menu dan Paket</h4>

                    @forelse ($order->orderDetails as $detail)
                        <div class="item-row">
                            <div>
                                <div class="item-name">
                                    {{ $detail->package->nama_paket
                                        ?? $detail->menu->nama_menu
                                        ?? 'Item pesanan' }}
                                </div>
                                <div class="item-sub">
                                    {{ $detail->quantity }} ×
                                    Rp{{ number_format($detail->price, 0, ',', '.') }}
                                </div>
                            </div>

                            <strong>
                                Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                            </strong>
                        </div>
                    @empty
                        <p>Belum ada rincian item.</p>
                    @endforelse
                </div>

                @if ($order->catatan)
                    <p style="font-size:12px; color:#77857d; line-height:1.6;">
                        <strong>Catatan:</strong> {{ $order->catatan }}
                    </p>
                @endif
            </div>

            <aside class="order-summary">
                <span class="status {{ $statusClass }}">
                    ● {{ ucfirst($order->status ?? 'menunggu') }}
                </span>

                <div class="total-label">Total Pesanan</div>

                <div class="total-price">
                    Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                </div>

                <div class="payment-info">
                    <div class="payment-row">
                        <span>Sudah Dibayar</span>
                        <strong>
                            Rp{{ number_format($totalDibayar, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="payment-row">
                        <span>Sisa Pembayaran</span>
                        <strong>
                            Rp{{ number_format(max(0, $sisaPembayaran), 0, ',', '.') }}
                        </strong>
                    </div>

                    @if ($sisaPembayaran <= 0)
                        <p>Pembayaran sudah lunas.</p>
                    @elseif ($adaPembayaranMenunggu)
                        <p>Pembayaran sedang menunggu verifikasi admin.</p>
                    @elseif ($order->status === 'dikonfirmasi')
                        <a href="{{ url('/pelanggan/pembayaran/' . $order->id) }}"
                        class="button button-primary">
                            Bayar Sekarang
                        </a>
                    @endif
                </div>

                <div class="actions">
                    <a href="#pesanan-{{ $order->id }}"
                       class="button button-primary"
                       onclick="event.preventDefault(); document.getElementById('detail-{{ $order->id }}').hidden = !document.getElementById('detail-{{ $order->id }}').hidden;">
                        Lihat Detail
                    </a>

                    <a href="{{ url('/pelanggan/pesanan/buat') }}"
                       class="button button-outline">
                        Pesan Lagi
                    </a>
                </div>

                @if (!$sudahMulaiBekerja && !in_array($statusValue, ['selesai', 'dibatalkan', 'batal']))

                <form action="{{ url('/pelanggan/pesanan/' . $order->id . '/batalkan') }}"
                        method="POST"
                        onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pesanan ini?')">

                        @csrf
                        @method('PATCH')

                        <button type="submit" class="button button-cancel">
                            Batalkan Pesanan
                        </button>

                    </form>

                @endif

                <div id="detail-{{ $order->id }}" hidden
                     style="margin-top:15px; font-size:12px; line-height:1.7;">
                    <strong>Alamat Pengantaran</strong>
                    <p>{{ $order->alamat_pengantaran }}</p>
                    <strong>Nomor Pesanan</strong>
                    <p>#{{ $order->id }}</p>
                </div>
            </aside>

        </article>

    @empty
        <section class="empty-state">
            <div class="empty-icon">♧</div>
            <h3>Belum Ada Pesanan</h3>
            <p>
                Perjalanan kuliner spesialmu dimulai di sini.<br>
                Yuk, pilih menu favorit dan buat pesanan pertamamu!
            </p>

            <a href="{{ url('/pelanggan/pesanan/buat') }}"
               class="button button-primary">
                Mulai Buat Pesanan
            </a>
        </section>
    @endforelse

    <div class="footer-note">
        ♧ Pesanan kamu akan selalu kami proses dengan sepenuh hati
        <span>♥</span>
    </div>

</main>

</body>
</html>
