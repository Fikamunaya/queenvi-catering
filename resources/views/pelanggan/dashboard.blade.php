<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan | Queenvi Catering</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #173f32;
            --green-dark: #102e25;
            --green-light: #e8eee6;
            --cream: #faf8f1;
            --white: #ffffff;
            --gold: #c6a568;
            --text: #24372e;
            --muted: #788078;
            --border: #e8e5db;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--cream);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        .navbar {
            min-height: 76px;
            padding: 16px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            color: var(--green);
            white-space: nowrap;
        }

        .brand span {
            color: var(--gold);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-links a {
            transition: color .2s;
        }

        .nav-links a:hover {
            color: #a17c3d;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .customer-name {
            color: var(--green);
            font-size: 13px;
            font-weight: 600;
        }

        .logout {
            padding: 9px 15px;
            border: 1px solid var(--green);
            border-radius: 5px;
            background: transparent;
            color: var(--green);
            cursor: pointer;
            transition: .2s;
        }

        .logout:hover {
            background: var(--green);
            color: white;
        }

        .container {
            width: 100%;
            max-width: 1250px;
            margin: auto;
            padding: 42px 7% 65px;
        }

        /* SAPAAN PELANGGAN */
        .welcome-panel {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            padding: 36px;
            margin-bottom: 28px;
            border: 1px solid #e5dfce;
            border-radius: 12px;
            background: linear-gradient(120deg, #ffffff, #f0f2e9);
        }

        .welcome-panel::after {
            content: "Q";
            position: absolute;
            right: 25px;
            bottom: -75px;
            font-family: 'Playfair Display', serif;
            font-size: 230px;
            line-height: 1;
            color: rgba(23, 63, 50, .045);
            pointer-events: none;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            margin: 0 0 12px;
            color: #a17c3d;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
        }

        .welcome-panel h1 {
            margin: 0;
            color: var(--green);
            font-family: 'Playfair Display', serif;
            font-size: clamp(29px, 4vw, 43px);
            line-height: 1.25;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .welcome-panel h1 span {
            color: #a17c3d;
        }

        .welcome-description {
            max-width: 570px;
            margin: 14px 0 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .welcome-mark {
            position: relative;
            z-index: 1;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 78px;
            height: 78px;
            border: 1px solid #d9c69d;
            border-radius: 50%;
            color: #a17c3d;
            font-size: 30px;
        }

        /* AKSES CEPAT */
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 45px;
        }

        .quick-card {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 23px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 9px;
            transition: .2s;
        }

        .quick-card:hover {
            border-color: var(--gold);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(23, 63, 50, .06);
        }

        .quick-icon {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 8px;
            background: var(--green-light);
            color: var(--green);
            font-size: 23px;
        }

        .quick-card h3 {
            margin: 0 0 6px;
            color: var(--green);
            font-size: 15px;
        }

        .quick-card p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .quick-arrow {
            margin-left: auto;
            color: #a17c3d;
            font-size: 21px;
        }

        /* KATEGORI MENU */
        .section {
            margin-top: 45px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 25px;
        }

        .section-label {
            margin: 0 0 9px;
            color: #a17c3d;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-title {
            margin: 0;
            color: var(--green);
            font-family: 'Playfair Display', serif;
            font-size: clamp(27px, 3vw, 35px);
            font-weight: 600;
        }

        .section-description {
            max-width: 570px;
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .category-link {
            display: block;
            min-width: 0;
        }

        .category-card {
            height: 100%;
            overflow: hidden;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 9px;
            transition: transform .25s, box-shadow .25s;
        }

        .category-link:hover .category-card {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(23, 63, 50, .1);
        }

        .category-image-wrap {
            position: relative;
            overflow: hidden;
            background: #e8eee6;
        }

        .category-image {
            display: block;
            width: 100%;
            height: 210px;
            object-fit: cover;
            transition: transform .35s;
        }

        .category-link:hover .category-image {
            transform: scale(1.04);
        }

        .category-content {
            padding: 20px;
        }

        .category-content h3 {
            margin: 0 0 9px;
            color: var(--green);
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 600;
        }

        .category-content p {
            min-height: 42px;
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .category-action {
            display: inline-block;
            margin-top: 16px;
            color: #9a7538;
            font-size: 12px;
            font-weight: 700;
        }

        .empty-message {
            grid-column: 1 / -1;
            padding: 25px;
            border: 1px dashed var(--border);
            border-radius: 8px;
            color: var(--muted);
            text-align: center;
        }

        /* PESANAN SAYA */
        .orders-panel {
            padding: 28px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .orders-inner {
            display: flex;
            align-items: flex-start;
            gap: 17px;
        }

        .orders-icon {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 8px;
            background: #f5eedf;
            color: #9a7538;
            font-size: 23px;
        }

        .orders-panel h3 {
            margin: 2px 0 8px;
            color: var(--green);
            font-family: 'Playfair Display', serif;
            font-size: 22px;
        }

        .orders-panel p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .orders-status {
            display: inline-block;
            margin-top: 14px;
            padding: 7px 11px;
            border-radius: 4px;
            background: #f5eedf;
            color: #86652f;
            font-size: 11px;
            font-weight: 700;
        }

        /* PAKET CATERING */
        .package-panel {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 27px;
            border-radius: 10px;
            background: var(--green);
            color: white;
        }

        .package-panel h3 {
            margin: 0 0 8px;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 600;
        }

        .package-panel p {
            max-width: 600px;
            margin: 0;
            color: #dbe4dc;
            font-size: 13px;
            line-height: 1.8;
        }

        .package-link {
            flex-shrink: 0;
            padding: 12px 16px;
            border: 1px solid var(--gold);
            border-radius: 5px;
            color: #f0d7a0;
            font-size: 12px;
            font-weight: 700;
        }

        .package-link:hover {
            background: rgba(255, 255, 255, .08);
        }

        .footer {
            padding: 25px 7%;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            background: var(--green-dark);
            color: #dbe4dc;
            font-size: 12px;
        }

        .footer strong {
            color: #e2c88e;
            font-family: 'Playfair Display', serif;
            font-size: 16px;
        }

        @media (max-width: 950px) {
            .navbar {
                flex-wrap: wrap;
            }

            .nav-links {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }

            .category-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 16px 5%;
                gap: 14px;
            }

            .brand {
                font-size: 21px;
            }

            .customer-name {
                display: none;
            }

            .nav-links {
                justify-content: flex-start;
                gap: 17px;
                font-size: 12px;
            }

            .container {
                padding: 28px 5% 45px;
            }

            .welcome-panel {
                padding: 25px 21px;
            }

            .welcome-mark {
                display: none;
            }

            .welcome-panel h1 {
                font-size: 32px;
            }

            .quick-grid {
                grid-template-columns: 1fr;
                gap: 12px;
                margin-bottom: 35px;
            }

            .quick-card {
                padding: 18px;
            }

            .section {
                margin-top: 36px;
            }

            .section-heading {
                align-items: flex-start;
            }

            .category-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .category-image {
                height: 225px;
            }

            .orders-panel {
                padding: 21px;
            }

            .package-panel {
                align-items: flex-start;
                flex-direction: column;
                padding: 23px;
            }

            .footer {
                flex-direction: column;
                padding: 23px 5%;
            }
        }

        
/* KARTU PAKET CATERING */
.package-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 24px;
    margin-top: 28px;
}

.package-card {
    overflow: hidden;
    background: #fffdf7;
    border: 1px solid #e8dfca;
    border-radius: 18px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.package-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.12);
}

.package-image {
    display: block;
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.package-image-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 200px;
    background: #f3eddd;
    font-size: 54px;
}

.package-content {
    padding: 20px;
}

.package-content h3 {
    margin: 0 0 10px;
    color: #214b35;
    font-size: 21px;
}

.package-content p {
    min-height: 48px;
    margin-bottom: 16px;
    color: #716b5e;
    line-height: 1.6;
}

.package-price {
    margin-bottom: 18px;
    color: #a77b25;
    font-size: 20px;
    font-weight: 700;
}

.package-content .package-link {
    display: inline-block;
    padding: 11px 18px;
    border-radius: 10px;
    background: #214b35;
    color: white;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.2s ease;
}

.package-content .package-link:hover {
    background: #326849;
}

@media (max-width: 600px) {
    .package-grid {
        grid-template-columns: 1fr;
    }

    .package-image,
    .package-image-placeholder {
        height: 180px;
    }
}

    </style>
</head>

<body>

    <!-- NAVIGASI -->
    <header class="navbar">
        <a href="{{ url('/pelanggan/dashboard') }}" class="brand">
            Queenvi <span>Catering.</span>
        </a>

        <nav class="nav-links">
            <a href="{{ url('/pelanggan/dashboard') }}">Beranda</a>
            <a href="#kategori">Menu</a>
            <a href="#paket">Paket Catering</a>
            <a href="{{ url('/pelanggan/pesanan/buat') }}"
                    style="display:inline-block; padding:12px 24px;
                    background:#173f35; color:#fff;
                    text-decoration:none; border-radius:8px;">Buat Pesanan</a>

        <div class="nav-actions">
            <span class="customer-name">
                {{ auth()->user()->nama }}
            </span>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">Keluar</button>
            </form>
        </div>
    </header>

    <main class="container">

        {{-- NOTIFIKASI PESANAN --}}
    @if (session('success'))
        <div style="
            background: #d1fae5;
            color: #065f46;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 20px 0;
            border: 1px solid #6ee7b7;
        ">
            {{ session('success') }}
        </div>
    @endif

        <!-- SAPAAN PELANGGAN -->
        <section class="welcome-panel">
            <div class="welcome-content">
                <p class="eyebrow">Dashboard Pelanggan</p>

                <h1>
                    Selamat Datang,<br>
                    <span>{{ auth()->user()->nama }}!</span>
                </h1>

                <p class="welcome-description">
                    Senang menyambutmu kembali di Queenvi Catering.
                    Temukan hidangan favoritmu dan kelola kebutuhan
                    catering untuk momen istimewamu dari sini.
                </p>
            </div>

            <div class="welcome-mark" aria-hidden="true">✦</div>
        </section>

        <!-- AKSES CEPAT -->
        <section class="quick-grid">
            <a href="#kategori" class="quick-card">
                <div class="quick-icon" aria-hidden="true">♧</div>
                <div>
                    <h3>Jelajahi Menu</h3>
                    <p>Lihat kategori dan pilihan hidangan yang tersedia.</p>
                </div>
                <span class="quick-arrow" aria-hidden="true">→</span>
            </a>

            <a href="{{ url('/pelanggan/pesanan-saya') }}" class="quick-card">
                <div class="quick-icon" aria-hidden="true">▤</div>
                <div>
                    <h3>Pesanan Saya</h3>
                    <p>Pantau status pesanan dan lakukan pembayaran setelah dikonfirmasi.</p>
                </div>
                <span class="quick-arrow" aria-hidden="true">→</span>
            </a>
        </section>

        <!-- KATEGORI MENU -->
        <section class="section" id="kategori">
            <div class="section-heading">
                <div>
                    <p class="section-label">Pilihan untukmu</p>
                    <h2 class="section-title">Kategori Menu</h2>
                    <p class="section-description">
                        Pilih kategori untuk melihat daftar hidangan,
                        deskripsi, dan harga yang tersedia.
                    </p>
                </div>
            </div>

            <div class="category-grid">
                @forelse ($categories as $category)
                    <a
                        href="{{ url('/pelanggan/kategori/' . $category->id) }}"
                        class="category-link"
                    >
                        <article class="category-card">
                            <div class="category-image-wrap">
                                @if ($category->gambar)
                                    <img
                                        class="category-image"
                                        src="{{ asset('images/' . $category->gambar) }}"
                                        alt="{{ $category->nama_kategori }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div
                                        class="category-image"
                                        style="display:flex;align-items:center;justify-content:center;"
                                    >
                                        {{ $category->nama_kategori }}
                                    </div>
                                @endif
                            </div>

                            <div class="category-content">
                                <h3>{{ $category->nama_kategori }}</h3>

                                <p>
                                    {{ $category->deskripsi
                                        ?? 'Temukan pilihan hidangan istimewa dari Queenvi Catering.' }}
                                </p>

                                <span class="category-action">
                                    Lihat Pilihan Menu →
                                </span>
                            </div>
                        </article>
                    </a>
                @empty
                    <p class="empty-message">
                        Belum ada kategori menu yang tersedia.
                    </p>
                @endforelse
            </div>
        </section>

        <!-- PAKET CATERING -->
        <section class="section" id="paket">
            <div class="section-heading">
                <span class="eyebrow">PILIHAN SPESIAL</span>
                <h2>Paket Catering</h2>
                <p>Pilihan sajian istimewa untuk momen berharga kamu.</p>
            </div>

            <div class="package-grid">
                @forelse ($packages as $package)
            <div class="package-card">
                @if (!empty($package->gambar))
                    <img
                        src="{{ asset('images/' . basename($package->gambar)) }}"
                        alt="{{ $package->nama_paket }}"
                        class="package-image"
                    >
                @else
                    <div class="package-image-placeholder">
                        <span>🍱</span>
                    </div>
                @endif

                <div class="package-content">
                    <h3>{{ $package->nama_paket }}</h3>

                    <p>
                        {{ $package->deskripsi ?? 'Paket catering pilihan untuk momen spesial.' }}
                    </p>

                    <div class="package-price">
                        Rp {{ number_format($package->harga, 0, ',', '.') }}
                    </div>

                    <a href="{{ url('/pelanggan/pesanan/buat') }}"
                       class="package-link">
                        Pesan Sekarang →
                    </a>
                </div>
            </div>
            @empty
            <div class="package-panel">
                <div>
                    <h3>Paket Catering</h3>
                    <p>Belum ada paket catering yang tersedia.</p>
                </div>
                    <a href="#kategori" class="package-link">
                        Jelajahi Menu →
                    </a>
                </div>
                @endforelse
            </div>
        </section>

        
            <!-- RIWAYAT PESANAN -->
        <section class="section" id="pesanan">
            <div class="section-heading">
            <div>
                <p class="section-label">Aktivitas Akun</p>
                    <h2 class="section-title">Riwayat Pesanan</h2>
                <p class="section-description">
                Lihat daftar pesanan catering yang telah selesai atau dibatalkan.
                </p>
            </div>
            </div>

            <div class="orders-panel">
                <div class="orders-inner">
                <div class="orders-icon" aria-hidden="true">▤</div>

            <div>
                <h3>Riwayat Pesanan</h3>
                <p>
                    Pesanan yang sudah selesai atau dibatalkan
                    akan ditampilkan di bagian ini.
                </p>

                <a href="{{ url('/pelanggan/riwayat-pesanan') }}"
                   class="package-link">
                    Lihat Riwayat Pesanan →
                </a>
                    </div>
                </div>
            </div>
        </section>



