<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Queenvi Catering</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f9fed6;
            color: #263b30;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        .auth-container {
            width: 100%;
            max-width: 1000px;
            min-height: 590px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fffefa;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(30, 54, 42, 0.12);
        }

        .auth-form {
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            color: #174536;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-bottom: 38px;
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
            margin-bottom: 12px;
        }

        h1 {
            font-size: 34px;
            line-height: 1.2;
            color: #173f35;
            margin: 0 0 12px;
        }

        .subtitle {
            color: #7b8279;
            line-height: 1.7;
            font-size: 14px;
            margin: 0 0 30px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            margin-bottom: 21px;
            border: 1px solid #dedfd5;
            border-radius: 10px;
            background: #fffefa;
            color: #263b30;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: #39735a;
            box-shadow: 0 0 0 3px rgba(57, 115, 90, 0.12);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 14px;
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

        button {
            width: 100%;
            padding: 15px;
            margin-top: 3px;
            border: none;
            border-radius: 10px;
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

        .register-link {
            text-align: center;
            margin: 25px 0 0;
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
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.5;
        }

        .message-error {
            background: #fff0ed;
            color: #a12b20;
            border: 1px solid #f2d0c9;
        }

        .message-success {
            background: #eaf6ec;
            color: #246337;
            border: 1px solid #cce7d0;
        }

        .message-error p {
            margin: 4px 0;
        }

        .auth-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 45px;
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
            display: inline-block;
            align-self: flex-start;
            padding: 9px 14px;
            margin-bottom: 18px;
            border: 1px solid rgba(255,255,255,0.45);
            border-radius: 30px;
            background: rgba(255,255,255,0.12);
            font-size: 11px;
            letter-spacing: 1px;
        }

        .auth-visual h2 {
            max-width: 350px;
            font-family: Georgia, serif;
            font-size: 37px;
            font-weight: 500;
            line-height: 1.2;
            margin: 0 0 15px;
        }

        .auth-visual p {
            max-width: 330px;
            color: #f0eee6;
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        .gold-line {
            width: 55px;
            height: 3px;
            background: #d8b36b;
            margin-bottom: 23px;
        }

        @media (max-width: 760px) {
            body {
                padding: 18px 12px;
            }

            .auth-container {
                max-width: 470px;
                grid-template-columns: 1fr;
                min-height: auto;
                border-radius: 17px;
            }

            .auth-form {
                padding: 35px 25px;
            }

            .brand {
                margin-bottom: 30px;
            }

            h1 {
                font-size: 30px;
            }

            .auth-visual {
                min-height: 270px;
                padding: 28px;
            }

            .auth-visual h2 {
                font-size: 29px;
            }
        }
    </style>
</head>
<body>

    <main class="auth-container">
        <section class="auth-form">
            <div class="brand">Queenvi <span>Catering.</span></div>

            <p class="eyebrow">Selamat datang kembali</p>
            <h1>Senang bertemu lagi!</h1>
            <p class="subtitle">
                Login ke akun kamu dan temukan hidangan
                istimewa untuk momen berharga.
            </p>

            @if ($errors->any())
                <div class="message-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="message-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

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

                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password kamu"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Tampilkan password"
                    >
                        👁
                    </button>
                </div>

                <button type="submit">Masuk ke Akun</button>
            </form>

            <p class="register-link">
                Belum punya akun?
                <a href="{{ url('/register') }}">Daftar sekarang</a>
            </p>
        </section>

        <aside class="auth-visual">
            <span class="visual-tag">QUEENVI CATERING</span>
            <div class="gold-line"></div>
            <h2>Hidangan istimewa, momen penuh makna.</h2>
            <p>
                Temani setiap perayaan dengan sajian lezat
                dan pelayanan catering yang berkesan.
            </p>
        </aside>
    </main>

        <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                togglePassword.textContent = '🙈';
                togglePassword.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                passwordInput.type = 'password';
                togglePassword.textContent = '👁';
                togglePassword.setAttribute('aria-label', 'Tampilkan password');
            }
        });
    </script>

</body>
</html>
