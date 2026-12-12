
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    
<style>
    :root {
        --green: #173f32;
        --green-dark: #102e25;
        --green-light: #e8f0e9;
        --cream: #faf8f1;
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
    }

    body {
        margin: 0;
        font-family: 'DM Sans', sans-serif;
        background:
            radial-gradient(
                circle at 5% 10%,
                rgba(198, 165, 104, 0.16),
                transparent 28%
            ),
            radial-gradient(
                circle at 95% 35%,
                rgba(23, 63, 50, 0.09),
                transparent 25%
            ),
            linear-gradient(135deg, #faf8f1, #f1f3eb);
        color: var(--text);
        line-height: 1.6;
    }

    /* HEADER */
    header {
        padding: 22px 7%;
        background: rgba(255, 255, 255, 0.94);
        border-bottom: 2px solid var(--gold);
        box-shadow: 0 5px 20px rgba(23, 63, 50, 0.06);
        position: relative;
        z-index: 2;
    }

    .brand {
        color: var(--green);
        font: 700 27px 'Playfair Display', serif;
        text-decoration: none;
        letter-spacing: 0.3px;
    }

    .brand span {
        color: var(--gold);
    }

    /* KONTEN UTAMA */
    .container {
        max-width: 1050px;
        margin: auto;
        padding: 40px 20px 65px;
    }

    .back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 25px;
        padding: 9px 16px;
        color: var(--green);
        background: white;
        border: 1px solid var(--border);
        border-radius: 30px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: 0.25s ease;
    }

    .back:hover {
        background: var(--green);
        color: white;
        border-color: var(--green);
        transform: translateX(-3px);
    }

    h1, h2 {
        font-family: 'Playfair Display', serif;
        color: var(--green);
        line-height: 1.3;
    }

    .container > h1 {
        margin: 0 0 12px;
        font-size: clamp(30px, 4vw, 43px);
        letter-spacing: -0.6px;
    }

    .intro {
        max-width: 700px;
        margin-bottom: 32px;
        color: var(--muted);
        line-height: 1.9;
        font-size: 15px;
    }

    /* KARTU FORM */
    .panel {
        position: relative;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.96);
        padding: 30px;
        margin-bottom: 25px;
        border: 1px solid rgba(232, 229, 219, 0.95);
        border-radius: 18px;
        box-shadow: 0 12px 35px rgba(23, 63, 50, 0.06);
        transition: box-shadow 0.25s ease;
    }

    .panel::before {
        content: "";
        display: block;
        width: 65px;
        height: 4px;
        margin-bottom: 18px;
        border-radius: 10px;
        background: var(--gold);
    }

    .panel h2 {
        margin: 0 0 22px;
        font-size: 25px;
    }

    /* FORM INPUT */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .field {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .full {
        grid-column: 1 / -1;
    }

    label {
        color: var(--green);
        font-size: 13px;
        font-weight: 700;
    }

    input, select, textarea {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #dcded5;
        border-radius: 10px;
        background: #fffefa;
        font: inherit;
        font-size: 14px;
        color: var(--text);
        outline: none;
        transition: border-color 0.25s, box-shadow 0.25s,
                    background 0.25s;
    }

    input:focus, select:focus, textarea:focus {
        border-color: var(--gold);
        background: white;
        box-shadow: 0 0 0 4px rgba(198, 165, 104, 0.16);
    }

    input::placeholder, textarea::placeholder {
        color: #a3a79f;
    }

    textarea {
        min-height: 105px;
        resize: vertical;
    }

    /* KETERANGAN */
    .hint {
        margin: -8px 0 22px;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.8;
    }

    /* KARTU PAKET DAN MENU */
    .item-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .item {
        padding: 22px;
        border: 1px solid var(--border);
        border-radius: 14px;
        background: linear-gradient(145deg, #fffefa, #ffffff);
        transition: transform 0.25s ease,
                    box-shadow 0.25s ease,
                    border-color 0.25s ease;
    }

    .item:hover {
        transform: translateY(-4px);
        border-color: var(--gold);
        box-shadow: 0 12px 25px rgba(23, 63, 50, 0.09);
    }

    .item h3 {
        margin: 0 0 9px;
        color: var(--green);
        font-family: 'Playfair Display', serif;
        font-size: 20px;
    }

    .item p {
        margin: 0 0 16px;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.8;
    }

    .price {
        display: inline-block;
        margin-bottom: 18px;
        padding: 7px 12px;
        border: 1px solid #ead9b6;
        border-radius: 8px;
        background: #fbf5e8;
        color: #89652c;
        font-size: 15px;
        font-weight: 700;
    }

    .quantity {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-top: 15px;
        border-top: 1px dashed var(--border);
    }

    .quantity label {
        flex: 1;
    }

    .quantity input {
        width: 100px;
        padding: 10px;
        text-align: center;
        background: white;
    }

    /* PESAN ERROR */
    .error {
        padding: 17px 20px;
        margin-bottom: 22px;
        border: 1px solid #f0c6c1;
        border-left: 5px solid #b83b35;
        border-radius: 10px;
        background: #fff0ee;
        color: #9d2929;
        font-size: 14px;
    }

    .error ul {
        margin-bottom: 0;
    }

    /* TOMBOL KIRIM */
    .submit {
        width: 100%;
        padding: 16px 22px;
        border: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, #1d503e, #102e25);
        color: white;
        font: inherit;
        font-weight: 700;
        font-size: 15px;
        letter-spacing: 0.3px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(23, 63, 50, 0.17);
        transition: transform 0.25s ease,
                    box-shadow 0.25s ease;
    }

    .submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(23, 63, 50, 0.25);
    }

    .submit:active {
        transform: scale(0.99);
    }

    /* FOOTER */
    footer {
        padding: 27px 20px;
        border-top: 3px solid var(--gold);
        background: var(--green-dark);
        color: #e8eee6;
        text-align: center;
        font-size: 12px;
        letter-spacing: 0.3px;
    }

    /* RESPONSIVE HP */
    @media (max-width: 650px) {
        header {
            padding: 19px 5%;
        }

        .brand {
            font-size: 24px;
        }

        .container {
            padding: 28px 15px 45px;
        }

        .container > h1 {
            font-size: 30px;
        }

        .form-grid, .item-grid {
            grid-template-columns: 1fr;
        }

        .panel {
            padding: 21px 17px;
            border-radius: 14px;
        }

        .panel h2 {
            font-size: 22px;
        }

        .item {
            padding: 18px;
        }
    }
</style>

</head>
<body>

<header>
    <a href="{{ url('/pelanggan/dashboard') }}" class="brand">
        Queenvi <span>Catering.</span>
    </a>
</header>

<main class="container">

    <a href="{{ url('/pelanggan/dashboard') }}" class="back">
        &larr; Kembali ke Dashboard
    </a>

    <h1>Buat Pesanan Catering</h1>

    <p class="intro">
        Lengkapi informasi acara, kemudian pilih paket catering,
        menu satuan, atau keduanya sesuai kebutuhan acaramu.
    </p>

    @if ($errors->any())
        <div class="error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/pelanggan/pesanan') }}" method="POST">
        @csrf

        <section class="panel">
            <h2>Informasi Acara</h2>

            <div class="form-grid">
                <div class="field">
                    <label for="event_type_id">Jenis Acara *</label>
                    <select id="event_type_id" name="event_type_id" required>
                        <option value="">Pilih jenis acara</option>
                        @foreach ($eventTypes as $eventType)
                            <option
                                value="{{ $eventType->id }}"
                                @selected(old('event_type_id') == $eventType->id)
                            >
                                {{ $eventType->nama_acara }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="nama_acara">Nama Acara *</label>
                    <input
                        type="text"
                        id="nama_acara"
                        name="nama_acara"
                        value="{{ old('nama_acara') }}"
                        placeholder="Contoh: Pernikahan keluarga"
                        required
                    >
                </div>

                <div class="field">
                    <label for="tanggal_acara">Tanggal Acara *</label>
                    <input
                        type="date"
                        id="tanggal_acara"
                        name="tanggal_acara"
                        value="{{ old('tanggal_acara') }}"
                        min="{{ date('Y-m-d') }}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="jam_acara">Jam Acara *</label>
                    <input
                        type="time"
                        id="jam_acara"
                        name="jam_acara"
                        value="{{ old('jam_acara') }}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="jumlah_porsi">Jumlah Porsi Acara *</label>
                    <input
                        type="number"
                        id="jumlah_porsi"
                        name="jumlah_porsi"
                        min="1"
                        value="{{ old('jumlah_porsi', 1) }}"
                        required
                    >
                </div>

                <div class="field full">
                    <label for="alamat_pengantaran">
                        Alamat Pengantaran *
                    </label>
                    <textarea
                        id="alamat_pengantaran"
                        name="alamat_pengantaran"
                        placeholder="Masukkan alamat lengkap pengantaran"
                        required
                    >{{ old('alamat_pengantaran') }}</textarea>
                </div>

                <div class="field full">
                    <label for="catatan">Catatan Tambahan</label>
                    <textarea
                        id="catatan"
                        name="catatan"
                        placeholder="Contoh: makanan tidak pedas atau instruksi pengantaran"
                    >{{ old('catatan') }}</textarea>
                </div>
            </div>
        </section>

        <section class="panel">
            <h2>Pilih Paket Catering</h2>

            <p class="hint">
                Masukkan jumlah untuk paket yang ingin dipesan.
                Isi 0 jika tidak ingin memilih paket.
            </p>

            <div class="item-grid">
                @forelse ($packages as $package)
                    <article class="item">
                        <h3>{{ $package->nama_paket }}</h3>

                        <p>
                            {{ $package->deskripsi ?? 'Paket catering Queenvi Catering.' }}
                        </p>

                        <div class="price">
                            Rp{{ number_format($package->harga, 0, ',', '.') }}
                        </div>

                        <div class="quantity">
                            <label for="package_{{ $package->id }}">
                                Jumlah
                            </label>
                            <input
                                type="number"
                                id="package_{{ $package->id }}"
                                name="packages[{{ $package->id }}]"
                                min="0"
                                value="{{ old('packages.' . $package->id, 0) }}"
                            >
                        </div>
                    </article>
                @empty
                    <p>Belum ada paket catering tersedia.</p>
                @endforelse
            </div>
        </section>

        <section class="panel">
            <h2>Pilih Menu Satuan</h2>

            <p class="hint">
                Kamu juga boleh menambahkan menu satuan bersama paket.
                Isi 0 jika menu tidak dipilih.
            </p>

            <div class="item-grid">
                @forelse ($menus as $menu)
                    <article class="item">
                        <h3>{{ $menu->nama_menu }}</h3>

                        <p>
                            {{ $menu->deskripsi ?? 'Menu pilihan Queenvi Catering.' }}
                        </p>

                        <div class="price">
                            Rp{{ number_format($menu->harga, 0, ',', '.') }}
                        </div>

                        <div class="quantity">
                            <label for="menu_{{ $menu->id }}">
                                Jumlah
                            </label>
                            <input
                                type="number"
                                id="menu_{{ $menu->id }}"
                                name="menus[{{ $menu->id }}]"
                                min="0"
                                value="{{ old('menus.' . $menu->id, 0) }}"
                            >
                        </div>
                    </article>
                @empty
                    <p>Belum ada menu tersedia.</p>
                @endforelse
            </div>
        </section>

        <button type="submit" class="submit">
            Kirim Pesanan
        </button>
    </form>

</main>

<footer>
    &copy; {{ date('Y') }} Queenvi Catering. Sajian istimewa, momen berharga.
</footer>

</body>
</html>
