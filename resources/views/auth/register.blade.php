
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | Queenvi Catering</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 30px 20px;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f9fed6;
            color: #263b30;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-container {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            background: #fffefa;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(30, 54, 42, 0.12);
        }

        .auth-form {
            padding: 42px 45px;
        }

        .brand {
            color: #174536;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 28px;
        }

        .brand span {
            color: #b38a43;
        }

        .eyebrow {
            color: #a17c3d;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        h1 {
            color: #173f35;
            font-size: 32px;
            line-height: 1.2;
            margin: 0 0 12px;
        }

        .subtitle {
            color: #7b8279;
            font-size: 14px;
            line-height: 1.7;
            margin: 0 0 25px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 7px;
        }

        /* Tampilan input, pilihan jenis kelamin, dan alamat */
        input,
        select,
        textarea {
            display: block;
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 16px;
            border: 1px solid #dedfd5;
            border-radius: 9px;
            background: #fffefa;
            color: #263b30;
            font-size: 14px;
            outline: none;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #39735a;
            box-shadow: 0 0 0 3px rgba(57, 115, 90, 0.12);
        }

        /* Bungkus input password dan ikon mata */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        /* Tombol ikon mata */
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 11px;
            width: auto;
            margin: 0;
            padding: 0;
            border: none;
            background: transparent;
            color: #174536;
            cursor: pointer;
            font-size: 18px;
            transform: none;
        }

        .toggle-password:hover {
            background: transparent;
            transform: none;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 5px;
            border: none;
            border-radius: 9px;
            background: #174536;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        button:hover {
            background: #23644c;
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin: 22px 0 0;
            color: #777e75;
            font-size: 13px;
        }

        a {
            color: #a17c3d;
            font-weight: 700;
            text-decoration: none;
        }

        a:hover {
            color: #174536;
            text-decoration: underline;
        }

        .message-error,
        .message-success {
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.5;
        }

        .message-error {
            background: #fff0ed;
            color: #a12b20;
            border: 1px solid #f2d0c9;
        }

        .message-error ul {
            margin: 0;
            padding-left: 20px;
        }

        .message-success {
            background: #eaf6ec;
            color: #246337;
            border: 1px solid #cce7d0;
        }

        .auth-visual {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 48px;
            min-height: 700px;
            color: white;
            background:
                linear-gradient(
                    180deg,
                    rgba(15, 36, 27, 0.05) 10%,
                    rgba(15, 36, 27, 0.88) 100%
                ),
                url('https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1200&q=85')
                center / cover no-repeat;
        }

        .visual-tag {
            align-self: flex-start;
            padding: 9px 14px;
            margin-bottom: 18px;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.12);
            font-size: 11px;
            letter-spacing: 1px;
        }

        .gold-line {
            width: 55px;
            height: 3px;
            background: #d8b36b;
            margin-bottom: 22px;
        }

        .auth-visual h2 {
            max-width: 380px;
            font-family: Georgia, serif;
            font-size: 39px;
            font-weight: 500;
            line-height: 1.2;
            margin: 0 0 15px;
        }

        .auth-visual p {
            max-width: 350px;
            color: #f0eee6;
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        @media (max-width: 760px) {
            body {
                padding: 15px 10px;
            }

            .auth-container {
                max-width: 470px;
                grid-template-columns: 1fr;
                border-radius: 17px;
            }

            .auth-form {
                padding: 32px 24px;
            }

            .auth-visual {
                min-height: 300px;
                padding: 28px;
            }

            h1 {
                font-size: 29px;
            }

            .auth-visual h2 {
                font-size: 30px;
            }
        }
    </style>
</head>
<body>

    <main class="auth-container">
        <section class="auth-form">
            <div class="brand">Queenvi <span>Catering.</span></div>

            <p class="eyebrow">Bergabung bersama kami</p>
            <h1>Buat akun baru</h1>
            <p class="subtitle">
                Daftar sebagai pelanggan dan siapkan hidangan
                spesial untuk setiap momen berharga.
            </p>

            @if ($errors->any())
                <div class="message-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="message-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ url('/register') }}" method="POST">
                @csrf

                <label for="nama">Nama lengkap</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap"
                    autocomplete="name"
                    required
                >

                <label for="email">Alamat email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    autocomplete="email"
                    required
                >

                <label for="no_hp">Nomor HP</label>
                <input
                    type="tel"
                    id="no_hp"
                    name="no_hp"
                    value="{{ old('no_hp') }}"
                    placeholder="Contoh: 08xxxxxxxxxx"
                    autocomplete="tel"
                >

                <!-- Tambahan: jenis kelamin -->
                <label for="jenis_kelamin">Jenis kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">-- Pilih jenis kelamin --</option>
                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>

                <!-- Tambahan: alamat lengkap -->
                <label for="alamat">Alamat lengkap</label>
                <textarea
                    id="alamat"
                    name="alamat"
                    placeholder="Masukkan alamat lengkap"
                    required
                >{{ old('alamat') }}</textarea>

                <!-- Password -->
                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePasswordVisibility('password', this)"
                        aria-label="Tampilkan password"
                    >
                        👁
                    </button>
                </div>

                <!-- Konfirmasi Password -->
                <label for="password_confirmation">Konfirmasi password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePasswordVisibility('password_confirmation', this)"
                        aria-label="Tampilkan konfirmasi password"
                    >
                        👁
                    </button>
                </div>

                <button type="submit">Buat Akun Pelanggan</button>
            </form>

            <p class="login-link">
                Sudah punya akun?
                <a href="{{ url('/login') }}">Login di sini</a>
            </p>
        </section>

        <aside class="auth-visual">
            <span class="visual-tag">QUEENVI CATERING</span>
            <div class="gold-line"></div>
            <h2>Awali momen spesial dengan sajian istimewa.</h2>
            <p>
                Dari acara keluarga hingga perayaan penting,
                Queenvi Catering siap menemani momen berharga kamu.
            </p>
        </aside>
    </main>

        <script>
        function togglePasswordVisibility(inputId, button) {
            const passwordInput = document.getElementById(inputId);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                button.textContent = '🙈';
                button.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                passwordInput.type = 'password';
                button.textContent = '👁';
                button.setAttribute('aria-label', 'Tampilkan password');
            }
        }
    </script>

</body>
</html>
