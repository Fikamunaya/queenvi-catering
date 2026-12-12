
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Queenvi Catering | Sajian Istimewa untuk Momen Berharga</title>

    <meta name="description"
          content="Queenvi Catering menyediakan paket catering untuk acara keluarga, pernikahan, dan berbagai acara spesial.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <style>
        /* 1. WARNA DAN PENGATURAN DASAR */
        :root {
            --green: #173d32;
            --green-light: #244f40;
            --cream: #f7f3eb;
            --gold: #c5a15b;
            --text: #282e28;
            --muted: #77796f;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            line-height: 1.7;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            display: block;
            width: 100%;
            object-fit: cover;
        }

        .container {
            width: min(1120px, 90%);
            margin: auto;
        }

        .section {
            padding: 90px 0;
        }

        .section-label {
            color: #a7833e;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 44px);
            line-height: 1.25;
            font-weight: 600;
        }

        .section-description {
            color: var(--muted);
            max-width: 560px;
            margin-top: 14px;
        }

        /* 2. NAVIGASI */
        .navbar {
            background: var(--green);
            color: var(--white);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(197, 161, 91, 0.3);
        }

        .nav-inner {
            min-height: 78px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .brand span {
            color: var(--gold);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            font-size: 13px;
        }

        .nav-links a:hover {
            color: var(--gold);
        }

        .nav-login {
            border: 1px solid var(--gold);
            padding: 9px 18px;
            border-radius: 4px;
        }

        /* 3. HERO / HALAMAN PEMBUKA */
        .hero {
            background: var(--green);
            color: var(--white);
            overflow: hidden;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 0.9fr;
            align-items: center;
            gap: 55px;
            padding-top: 70px;
            padding-bottom: 80px;
        }

        .hero-label {
            color: #e1c78e;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(40px, 5vw, 64px);
            line-height: 1.15;
            font-weight: 500;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #dfc184;
            font-style: italic;
        }

        .hero-description {
            color: #d4dfd8;
            max-width: 480px;
            margin-bottom: 32px;
            font-size: 15px;
        }

        .button {
            display: inline-block;
            padding: 13px 23px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            transition: 0.25s;
        }

        .button-gold {
            background: var(--gold);
            color: #172b22;
        }

        .button-gold:hover {
            background: #dfc184;
            transform: translateY(-2px);
        }

        .button-outline {
            border: 1px solid rgba(255,255,255,0.55);
            color: var(--white);
            margin-left: 10px;
        }

        .button-outline:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .hero-image {
            height: 480px;
            position: relative;
        }

        .hero-image img {
            height: 100%;
            border-radius: 180px 180px 5px 5px;
            border: 1px solid rgba(197, 161, 91, 0.6);
        }

        .image-caption {
            position: absolute;
            bottom: 22px;
            left: -24px;
            background: var(--cream);
            color: var(--green);
            padding: 17px 22px;
            border-left: 3px solid var(--gold);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        .image-caption strong {
            display: block;
            font-family: 'Playfair Display', serif;
            font-size: 18px;
        }

        .image-caption small {
            color: var(--muted);
            font-size: 11px;
        }

        /* 4. KEUNGGULAN */
        .features {
            background: #fffdf8;
            border-bottom: 1px solid #e8e0d2;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 35px;
        }

        .feature {
            padding: 12px 5px;
        }

        .feature-number {
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            margin-bottom: 12px;
        }

        .feature h3 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            margin-bottom: 8px;
        }

        .feature p {
            font-size: 13px;
            color: var(--muted);
        }

        /* 5. PILIHAN PAKET */
        .packages-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 38px;
        }

        .package-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .package-card {
            background: #fffdf8;
            border: 1px solid #e9e1d4;
            overflow: hidden;
            transition: 0.25s;
        }

        .package-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(23, 61, 50, 0.09);
        }

        .package-image {
            height: 225px;
        }

        .package-content {
            padding: 23px;
        }

        .package-tag {
            color: #9c793a;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .package-content h3 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            margin: 8px 0;
        }

        .package-content p {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .package-link {
            display: inline-block;
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
            border-bottom: 1px solid var(--gold);
            padding-bottom: 4px;
        }

        /* 6. AJAKAN PEMESANAN */
        .cta {
            background: var(--green);
            color: var(--white);
            text-align: center;
        }

        .cta .section-title {
            max-width: 650px;
            margin: 0 auto;
        }

        .cta p {
            color: #d4dfd8;
            max-width: 560px;
            margin: 18px auto 28px;
        }

        /* 7. FOOTER */
        .footer {
            background: #102d24;
            color: var(--white);
            padding: 32px 0;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .footer p {
            font-size: 12px;
            color: #c4d0c8;
        }

        .footer .brand {
            font-size: 23px;
        }

        /* 8. RESPONSIVE UNTUK HP DAN TABLET */
        @media (max-width: 800px) {
            .nav-inner {
                padding: 16px 0;
                flex-direction: column;
                gap: 14px;
            }

            .nav-links {
                justify-content: center;
                flex-wrap: wrap;
                gap: 15px;
            }

            .hero-grid {
                grid-template-columns: 1fr;
                gap: 38px;
                padding-top: 55px;
            }

            .hero-image {
                height: 390px;
                max-width: 500px;
                width: 100%;
                margin: auto;
            }

            .feature-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .package-grid {
                grid-template-columns: 1fr;
            }

            .package-image {
                height: 270px;
            }

            .packages-heading {
                align-items: start;
                flex-direction: column;
            }

            .section {
                padding: 65px 0;
            }
        }

        @media (max-width: 480px) {
            .nav-links {
                gap: 11px;
                font-size: 12px;
            }

            .brand {
                font-size: 25px;
            }

            .hero h1 {
                font-size: 41px;
            }

            .hero-image {
                height: 320px;
            }

            .image-caption {
                left: -5px;
                bottom: 12px;
            }

            .button {
                padding: 12px 15px;
                font-size: 12px;
            }

            .button-outline {
                margin-left: 4px;
            }

            .footer-inner {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGASI WEBSITE -->
    <header class="navbar">
        <div class="container nav-inner">
            <a href="#beranda" class="brand">
                Queenvi<span>.</span>
            </a>

            
            <nav class="nav-links">
                <a href="#beranda">Beranda</a>
                <a href="#keunggulan">Keunggulan</a>
                <a href="#paket">Paket Catering</a>
                <a href="#kontak">Kontak</a>
                <a href="{{ url('/login') }}" class="nav-login">Masuk</a>
            </nav>

        </div>
    </header>

    <main>

        <!-- HERO / BERANDA -->
        <section class="hero" id="beranda">
            <div class="container hero-grid">

                <div class="hero-content">
                    <p class="hero-label">
                        Sajian istimewa, pelayanan berkelas
                    </p>

                    <h1>
                        Setiap Momen,
                        <span>Lebih Berkesan.</span>
                    </h1>

                    <p class="hero-description">
                        Hadirkan pengalaman bersantap istimewa dengan
                        pilihan hidangan berkualitas untuk setiap
                        perayaan dan momen berharga Anda.
                    </p>

                    <div>
                        <a href="#paket" class="button button-gold">
                            Jelajahi Paket
                        </a>

                        <a href="#keunggulan" class="button button-outline">
                            Tentang Kami
                        </a>
                    </div>
                </div>

                <div class="hero-image">
                    <img
                        src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1000&q=85"
                        alt="Hidangan catering yang disajikan dengan elegan"
                    >

                    <div class="image-caption">
                        <strong>Dibuat dengan Sepenuh Hati</strong>
                        <small>Kualitas dalam setiap sajian</small>
                    </div>
                </div>

            </div>
        </section>

        <!-- KEUNGGULAN -->
        <section class="section features" id="keunggulan">
            <div class="container">

                <p class="section-label">Mengapa Queenvi?</p>

                <div class="feature-grid">

                    <article class="feature">
                        <div class="feature-number">01</div>
                        <h3>Bahan Berkualitas</h3>
                        <p>
                            Pilihan bahan makanan yang diperhatikan
                            kualitasnya untuk menghadirkan sajian terbaik.
                        </p>
                    </article>

                    <article class="feature">
                        <div class="feature-number">02</div>
                        <h3>Menu Beragam</h3>
                        <p>
                            Pilihan hidangan untuk acara keluarga,
                            pernikahan, pertemuan, dan berbagai perayaan.
                        </p>
                    </article>

                    <article class="feature">
                        <div class="feature-number">03</div>
                        <h3>Pelayanan Profesional</h3>
                        <p>
                            Perencanaan sajian yang membantu acara Anda
                            terasa lebih teratur dan berkesan.
                        </p>
                    </article>

                </div>
            </div>
        </section>

        <!-- PILIHAN PAKET -->
        <section class="section" id="paket">
            <div class="container">

                <div class="packages-heading">
                    <div>
                        <p class="section-label">Pilihan untuk Anda</p>
                        <h2 class="section-title">
                            Sajian untuk Setiap Perayaan
                        </h2>
                        <p class="section-description">
                            Temukan inspirasi paket catering untuk
                            melengkapi acara istimewa Anda.
                        </p>
                    </div>
                </div>

                <div class="package-grid">

                    <article class="package-card">
                        <img
                            class="package-image"
                            src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=800&q=85"
                            alt="Dekorasi meja untuk acara perayaan"
                            loading="lazy"
                        >

                        <div class="package-content">
                            <span class="package-tag">Paket 01</span>
                            <h3>Paket Pernikahan</h3>
                            <p>
                                Pilihan sajian untuk merayakan hari
                                istimewa bersama keluarga dan tamu.
                            </p>
                           
                            <a href="{{ url('/register') }}">Daftar untuk Memulai →</a>

                        </div>
                    </article>

                    <article class="package-card">
                        <img
                            class="package-image"
                            src="https://images.unsplash.com/photo-1547573854-74d2a71d0826?auto=format&fit=crop&w=800&q=85"
                            alt="Aneka hidangan yang ditata di meja"
                            loading="lazy"
                        >

                        <div class="package-content">
                            <span class="package-tag">Paket 02</span>
                            <h3>Paket Prasmanan</h3>
                            <p>
                                Pilihan hidangan untuk pertemuan,
                                acara keluarga, dan berbagai kegiatan.
                            </p>
                            
                            <a href="{{ url('/register') }}">Daftar untuk Memulai →</a>

                        </div>
                    </article>

                    <article class="package-card">
                        <img
                            class="package-image"
                            src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=800&q=85"
                            alt="Sajian makanan untuk acara bersama"
                            loading="lazy"
                        >

                        <div class="package-content">
                            <span class="package-tag">Paket 03</span>
                            <h3>Paket Keluarga</h3>
                            <p>
                                Sajian untuk berkumpul dan berbagi
                                kebersamaan dengan orang terdekat.
                            </p>
                            
                            <a href="{{ url('/register') }}">Daftar untuk Memulai →</a>

                        </div>
                    </article>

                </div>
            </div>
        </section>

        <!-- AJAKAN -->
        <section class="section cta" id="kontak">
            <div class="container">

                <p class="section-label">Momen Anda, Prioritas Kami</p>

                <h2 class="section-title">
                    Mari Wujudkan Acara yang Berkesan
                </h2>

                <p>
                    Jelajahi pilihan catering dan temukan sajian
                    yang sesuai dengan kebutuhan acara Anda.
                </p>

                <a href="{{ url('/register') }}" class="button button-gold">
                 Mulai Sekarang
                </a>

            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container footer-inner">

            <a href="#beranda" class="brand">
                Queenvi<span>.</span>
            </a>

            <p>
                
                © {{ date('Y') }} Queenvi Catering. All rights reserved.

            </p>

        </div>
    </footer>

</body>
</html>
