<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f8f6f0;
            color: #263c30;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            min-width: 255px;
            background: linear-gradient(180deg, #153c2c, #102f24);
            color: white;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            text-align: center;
            padding: 5px 0 30px;
            border-bottom: 1px solid rgba(222,195,126,.2);
        }

        .crown {
            color: #d8b76e;
            font-size: 43px;
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            color: #e2c47e;
            font-weight: 500;
        }

        .brand p {
            font-family: 'Playfair Display', serif;
            color: #e8d6a9;
            font-size: 18px;
            font-style: italic;
        }

        .nav-label {
            color: #d7bd7d;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 25px 12px 12px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 12px;
            color: #f1eee3;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: linear-gradient(100deg, #796b3e, #5b603c);
            color: white;
        }

        .nav-icon {
            width: 23px;
            text-align: center;
            font-size: 17px;
            color: #e0c47e;
        }

        .nav-divider {
            height: 1px;
            background: rgba(222,195,126,.2);
            margin: 17px 12px 0;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 35px 10px 5px;
        }

        .flower-decoration {
            color: #c8a75d;
            font-size: 55px;
            text-align: center;
            letter-spacing: 5px;
        }

        .sidebar-motto {
            text-align: center;
            color: #e3cf9c;
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 12px;
        }

        /* MAIN */
        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 32px;
            background: #fffdf8;
            border-bottom: 1px solid #eee8da;
        }

        .owner-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-circle {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #1b4934;
            color: #e7ce91;
            font-family: 'Playfair Display', serif;
            font-size: 19px;
        }

        .content {
            padding: 30px;
            max-width: 1150px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading .eyebrow {
            color: #a2874d;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .page-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 31px;
            color: #1b3e2b;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #85877d;
            font-size: 13px;
        }

        /* PROFILE BANNER */
        .profile-banner {
            background:
                linear-gradient(100deg, rgba(18,57,39,.97), rgba(18,57,39,.83)),
                url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=1200') center/cover;
            border-radius: 19px;
            padding: 27px 30px;
            display: flex;
            align-items: center;
            gap: 20px;
            color: white;
            margin-bottom: 24px;
        }

        .large-avatar {
            width: 67px;
            height: 67px;
            min-width: 67px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e0c47e;
            color: #173c2b;
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            border: 3px solid rgba(255,255,255,.45);
        }

        .profile-banner h3 {
            font-family: 'Playfair Display', serif;
            color: #f0d99e;
            font-size: 22px;
            margin-bottom: 5px;
        }

        .profile-banner p {
            color: #eee9d9;
            font-size: 12px;
        }

        .owner-tag {
            margin-left: auto;
            padding: 8px 15px;
            border: 1px solid rgba(226,196,126,.6);
            border-radius: 30px;
            color: #f0d99e;
            font-size: 11px;
            white-space: nowrap;
        }

        /* SETTINGS CARDS */
        .settings-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 20px;
        }

        .settings-card {
            background: #fffdf8;
            border: 1px solid #eae1cf;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(40,55,42,.035);
            min-width: 0;
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 18px;
            border-bottom: 1px solid #eee8dc;
            margin-bottom: 22px;
        }

        .card-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #edf2e9;
            color: #315c42;
            font-size: 19px;
        }

        .card-icon.gold {
            background: #f5edda;
            color: #ad873a;
        }

        .card-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #203c2b;
        }

        .card-heading p {
            color: #96968b;
            font-size: 11px;
            margin-top: 4px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            color: #48574a;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e6e1d5;
            border-radius: 10px;
            background: #fcfbf7;
            font-family: inherit;
            font-size: 13px;
            color: #263c30;
            outline: none;
        }

        .form-group input:focus {
            border-color: #b99a59;
            box-shadow: 0 0 0 3px rgba(185,154,89,.1);
        }

        .form-hint {
            color: #99998e;
            font-size: 10px;
            margin-top: 7px;
            line-height: 1.6;
        }

        .save-button {
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            background: linear-gradient(100deg, #b18b43, #d5b66f);
            color: #fff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .save-button:hover {
            filter: brightness(.96);
        }

        .security-note {
            background: #f7f3e8;
            border-left: 3px solid #c5a45f;
            border-radius: 8px;
            padding: 12px;
            color: #777568;
            font-size: 11px;
            line-height: 1.7;
            margin-top: 18px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #989487;
            font-size: 11px;
        }

        @media (max-width: 1000px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                padding: 18px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .brand h1 {
                font-size: 28px;
            }

            .nav-label,
            .nav-divider,
            .sidebar-bottom {
                display: none;
            }

            .nav-menu {
                flex-direction: row;
                flex-wrap: wrap;
                margin-top: 15px;
            }

            .nav-menu a {
                padding: 10px;
                font-size: 11px;
            }

            .nav-icon {
                display: none;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 20px 14px;
            }

            .profile-banner {
                padding: 20px;
                flex-wrap: wrap;
            }

            .owner-tag {
                margin-left: 0;
            }

            .page-heading h2 {
                font-size: 26px;
            }

            .settings-card {
                padding: 19px;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="crown">♛</div>
            <h1>Queenvi</h1>
            <p>Catering</p>
        </div>

        <p class="nav-label">MENU UTAMA</p>

        <nav class="nav-menu">
            <a href="{{ url('/owner/dashboard') }}">
                <span class="nav-icon">⌂</span> Dashboard
            </a>
            <a href="{{ url('/admin/pesanan') }}">
                <span class="nav-icon">▤</span> Pesanan
            </a>
            <a href="{{ url('/admin/pembayaran') }}">
                <span class="nav-icon">▣</span> Pembayaran
            </a>
            <a href="{{ url('/admin/laporan') }}">
                <span class="nav-icon">▦</span> Laporan Operasional
            </a>
        </nav>

        <div class="nav-divider"></div>

        <p class="nav-label">MANAJEMEN</p>

        <nav class="nav-menu">
            <a href="{{ url('/admin/menu') }}">
                <span class="nav-icon">♧</span> Menu
            </a>
            <a href="{{ url('/admin/paket') }}">
                <span class="nav-icon">▤</span> Paket
            </a>
            <a href="{{ url('/admin/kategori') }}">
                <span class="nav-icon">☷</span> Kategori
            </a>
            <a href="{{ url('/admin/pelanggan') }}">
                <span class="nav-icon">♙</span> Pelanggan
            </a>
        </nav>

        <div class="nav-divider"></div>

        <p class="nav-label">PENGATURAN</p>

        <nav class="nav-menu">
            <a href="{{ url('/owner/pengaturan') }}" class="active">
                <span class="nav-icon">⚙</span> Pengaturan Akun
            </a>

            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <span class="nav-icon">↪</span> Logout
            </a>
        </nav>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>

        <div class="sidebar-bottom">
            <div class="flower-decoration">❀ ✿ ❀</div>
            <p class="sidebar-motto">
                Serving Happiness<br>
                in Every Occasion ♡
            </p>
        </div>

    </aside>

    <!-- MAIN -->
    <main class="main">

        <div class="topbar">
            <div class="owner-profile">
                <div class="profile-circle">O</div>
                <span>Owner</span>
                <span>⌄</span>
            </div>
        </div>

        <div class="content">

            <div class="page-heading">
                <p class="eyebrow">QUEENVI CATERING</p>
                <h2>Pengaturan Akun</h2>
                <p>Kelola informasi profil dan keamanan akun Owner.</p>
            </div>

            <!-- PROFILE BANNER -->
            <section class="profile-banner">
                <div class="large-avatar">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                </div>

                <div>
                    <h3>{{ auth()->user()->nama }}</h3>
                    <p>{{ auth()->user()->email }}</p>
                </div>

                <div class="owner-tag">♛ OWNER ACCOUNT</div>
            </section>

            <section class="settings-grid">
         
                <!-- INFORMASI PROFIL -->
                <div class="settings-card">

                    <div class="card-heading">
                        <div class="card-icon">♙</div>
                        <div>
                            <h3>Informasi Profil</h3>
                            <p>Informasi identitas akun Owner</p>
                        </div>
                    </div>

                    @if(session('success'))
                        <div style="background:#e8f3e9;color:#285c38;padding:12px;border-radius:9px;margin-bottom:15px;font-size:12px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div style="background:#fcebea;color:#a33;padding:12px;border-radius:9px;margin-bottom:15px;font-size:12px;">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ url('/owner/pengaturan/profil') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text"
                                name="nama"
                                value="{{ old('nama', auth()->user()->nama) }}"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Alamat Email</label>
                            <input type="email"
                                name="email"
                                value="{{ old('email', auth()->user()->email) }}"
                                required>
                        </div>

                        <button type="submit" class="save-button">
                            Simpan Perubahan
                        </button>
                    </form>

                </div>

                </div>
                
                <!-- KEAMANAN AKUN -->
                <div class="settings-card">

                    <div class="card-heading">
                        <div class="card-icon gold">♧</div>
                        <div>
                            <h3>Keamanan Akun</h3>
                            <p>Perlindungan akses akun Owner</p>
                        </div>
                    </div>

                    @if(session('password_success'))
                        <div style="background:#e8f3e9;color:#285c38;padding:12px;border-radius:9px;margin-bottom:15px;font-size:12px;">
                            {{ session('password_success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div style="background:#fcebea;color:#a33;padding:12px;border-radius:9px;margin-bottom:15px;font-size:12px;">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ url('/owner/pengaturan/password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Password Saat Ini</label>
                            <input type="password"
                                name="password_lama"
                                placeholder="Masukkan password saat ini"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password"
                                name="password_baru"
                                placeholder="Minimal 8 karakter"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password"
                                name="password_baru_confirmation"
                                placeholder="Ulangi password baru"
                                required>
                        </div>

                        <button type="submit" class="save-button">
                            Perbarui Password
                        </button>
                    </form>

                    <div class="security-note">
                        <strong>Catatan Keamanan</strong><br>
                        Gunakan password yang kuat dan jangan membagikan
                        informasi login akun Owner kepada orang lain.
                    </div>

                </div>


            </section>

        </div>

        <footer class="footer">
            © {{ date('Y') }} Queenvi Catering · Panel Owner
        </footer>

    </main>
</div>
</body>
</html>
