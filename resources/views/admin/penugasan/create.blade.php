<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penugasan | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #f7f5ef;
            color: #263b31;
            font-family: 'DM Sans', sans-serif;
            padding: 35px;
        }

        .container { max-width: 950px; margin: auto; }

        .back {
            display: inline-block;
            color: #174b37;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .eyebrow {
            color: #ad8b4c;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: #174b37;
            font-size: 34px;
            margin: 8px 0;
        }

        .subtitle {
            color: #85877e;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            border: 1px solid #eee9df;
            box-shadow: 0 5px 20px rgba(30, 50, 35, .04);
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: #174b37;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee9df;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }

        label {
            font-size: 13px;
            font-weight: 700;
            color: #46554b;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e5e2d9;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            color: #35483b;
            background: #fff;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #174b37;
            box-shadow: 0 0 0 3px rgba(23, 75, 55, .08);
        }

        textarea { min-height: 85px; resize: vertical; }

        .order-section { margin-bottom: 30px; }

        .info {
            background: #f5f3eb;
            border-left: 3px solid #ad8b4c;
            padding: 13px 15px;
            border-radius: 5px;
            color: #697469;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .role-search-area { margin-bottom: 25px; }

        .position-results, .employee-results {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-top: 7px;
        }

        .position-result, .employee-result {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #eee9df;
            background: white;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            color: #35483b;
            border-radius: 7px;
        }

        .position-result:hover, .employee-result:hover {
            background: #f1f6f1;
            border-color: #174b37;
        }

        .employee-result:disabled {
            color: #999;
            background: #f5f3eb;
            cursor: not-allowed;
        }

        .result-hint {
            color: #85877e;
            font-size: 12px;
            padding: 8px 2px;
        }

        .group-card {
            border: 1px solid #e9e4d8;
            background: #fffefa;
            border-radius: 13px;
            padding: 22px;
            margin-bottom: 18px;
        }

        .group-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .group-title {
            font-family: 'Playfair Display', serif;
            color: #174b37;
            font-size: 18px;
        }

        .group-subtitle {
            color: #85877e;
            font-size: 12px;
            margin-top: 5px;
        }

        .group-number {
            color: #ad8b4c;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .remove-btn {
            border: none;
            background: #fbeceb;
            color: #ad4944;
            padding: 9px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .employee-detail {
            border: 1px solid #e9e4d8;
            background: white;
            border-radius: 10px;
            padding: 18px;
            margin-top: 15px;
        }

        .employee-detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 17px;
        }

        .employee-name {
            color: #174b37;
            font-weight: 700;
            font-size: 14px;
        }

        .employee-position {
            color: #92958c;
            font-size: 11px;
            margin-top: 4px;
        }

        .employee-number {
            color: #ad8b4c;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 16px;
        }

        .full { grid-column: 1 / -1; }

        .empty-state {
            text-align: center;
            padding: 25px 15px;
            color: #92958c;
            font-size: 13px;
            border: 1px dashed #e5e2d9;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .alert {
            background: #fdebea;
            color: #a94442;
            border: 1px solid #f2cecb;
            border-radius: 9px;
            padding: 14px 17px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert ul { padding-left: 20px; margin-top: 8px; }
        .error { color: #b84a45; font-size: 12px; }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-cancel { background: #eeeae1; color: #526052; }
        .btn-save { background: #174b37; color: white; }
        .btn-save:hover { background: #103b2b; }

        @media(max-width: 650px) {
            body { padding: 18px; }
            .form-card { padding: 20px; }
            .form-grid { grid-template-columns: 1fr; }
            h1 { font-size: 28px; }
            .employee-detail { padding: 14px; }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ url('/admin/penugasan') }}" class="back">
        ← Kembali ke Daftar Penugasan
    </a>

    <div class="eyebrow">QUEENVI CATERING MANAGEMENT</div>
    <h1>Tambah Penugasan</h1>

    <div class="subtitle">
        Atur tugas dan tanggung jawab setiap karyawan untuk pesanan catering.
    </div>

    @if($errors->any())
        <div class="alert">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $kelompokLama = old('kelompok', []);
    @endphp

    <form action="{{ url('/admin/penugasan') }}" method="POST" id="assignment-form">
        @csrf

        <div class="form-card">

            <div class="order-section">
                <h3 class="section-title">Informasi Pesanan</h3>

                <div class="form-group">
                    <label>Pesanan Catering *</label>

                    <select name="order_id" required>
                        <option value="">-- Pilih Pesanan --</option>

                        @foreach($pesanan as $pesananItem)
                            <option value="{{ $pesananItem->id }}"
                                @selected(old('order_id') == $pesananItem->id)>
                                Pesanan #{{ $pesananItem->id }}
                                - {{ $pesananItem->nama_acara ?? 'Acara Catering' }}
                            </option>
                        @endforeach
                    </select>

                    @error('order_id')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <h3 class="section-title">Pembagian Penugasan</h3>

            <div class="info">
                Cari jabatan karyawan terlebih dahulu. Karyawan akan dikelompokkan
                secara otomatis berdasarkan jabatannya. Setiap karyawan memiliki
                tugas, jadwal, dan catatan masing-masing.
            </div>

            <div class="role-search-area">
                <div class="form-group">
                    <label>Cari Jabatan Karyawan</label>

                    <input type="text"
                        id="role-search"
                        placeholder="Contoh: Koki, Staf Pelayanan Acara..."
                        autocomplete="off">

                    <div class="position-results" id="role-results"></div>
                </div>
            </div>

            <div id="group-container">

                @foreach($kelompokLama as $index => $kelompok)

                    @php
                        $jabatanId = $kelompok['jabatan_id'] ?? '';
                        $namaJabatan = optional(
                            $karyawan->firstWhere('jabatan_id', $jabatanId)
                        )->jabatan->nama_jabatan ?? 'Jabatan';

                        $anggotaLama = $kelompok['anggota'] ?? [];
                    @endphp

                    <div class="group-card"
                        data-index="{{ $index }}"
                        data-jabatan-id="{{ $jabatanId }}">

                        <div class="group-header">
                            <div>
                                <div class="group-number">KELOMPOK JABATAN</div>
                                <div class="group-title">
                                    {{ $namaJabatan }}
                                </div>
                                <div class="group-subtitle">
                                    Kelompok berdasarkan jabatan karyawan
                                </div>
                            </div>

                            <button type="button"
                                class="remove-btn"
                                onclick="hapusKelompok(this)">
                                Hapus Kelompok
                            </button>
                        </div>

                        <input type="hidden"
                            name="kelompok[{{ $index }}][jabatan_id]"
                            value="{{ $jabatanId }}">

                        <div class="form-group">
                            <label>Tambah Karyawan</label>

                            <input type="text"
                                class="employee-search"
                                placeholder="Cari nama karyawan..."
                                autocomplete="off">

                            <div class="employee-results"></div>
                        </div>

                        <div class="employee-list">

                            @foreach($anggotaLama as $memberIndex => $anggota)

                                @php
                                    $selected = $karyawan->firstWhere(
                                        'id',
                                        $anggota['karyawan_id'] ?? null
                                    );
                                @endphp

                                @if($selected)
                                    <div class="employee-detail"
                                        data-employee-id="{{ $selected->id }}">

                                        <div class="employee-detail-header">
                                            <div>
                                                <div class="employee-number">
                                                    DETAIL KARYAWAN
                                                </div>

                                                <div class="employee-name">
                                                    {{ $selected->user->nama ?? 'Nama tidak tersedia' }}
                                                </div>

                                                <div class="employee-position">
                                                    {{ $selected->jabatan->nama_jabatan ?? 'Tanpa Jabatan' }}
                                                </div>
                                            </div>

                                            <button type="button"
                                                class="remove-btn"
                                                onclick="hapusAnggota(this)">
                                                Hapus
                                            </button>
                                        </div>

                                        <input type="hidden"
                                            name="kelompok[{{ $index }}][anggota][{{ $memberIndex }}][karyawan_id]"
                                            value="{{ $selected->id }}">

                                        <div class="form-group">
                                            <label>Tugas Khusus *</label>
                                            <input type="text"
                                                name="kelompok[{{ $index }}][anggota][{{ $memberIndex }}][tugas]"
                                                value="{{ $anggota['tugas'] ?? '' }}"
                                                placeholder="Contoh: Memasak hidangan"
                                                required>
                                        </div>

                                        <div class="form-grid">
                                            <div class="form-group">
                                                <label>Tanggal dan Waktu Mulai</label>
                                                <input type="datetime-local"
                                                    name="kelompok[{{ $index }}][anggota][{{ $memberIndex }}][tanggal_mulai]"
                                                    value="{{ $anggota['tanggal_mulai'] ?? '' }}">
                                            </div>

                                            <div class="form-group">
                                                <label>Tanggal dan Waktu Selesai</label>
                                                <input type="datetime-local"
                                                    name="kelompok[{{ $index }}][anggota][{{ $memberIndex }}][tanggal_selesai]"
                                                    value="{{ $anggota['tanggal_selesai'] ?? '' }}">
                                            </div>

                                            <div class="form-group full">
                                                <label>Catatan Khusus</label>
                                                <textarea
                                                    name="kelompok[{{ $index }}][anggota][{{ $memberIndex }}][catatan]"
                                                    placeholder="Instruksi khusus untuk karyawan ini...">{{ $anggota['catatan'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            @endforeach

                        </div>

                    </div>

                @endforeach

            </div>

            <div id="empty-state" class="empty-state"
                @if(count($kelompokLama) > 0) style="display:none" @endif>
                Belum ada karyawan yang ditambahkan.<br>
                Silakan cari jabatan untuk mulai membuat penugasan.
            </div>

            <div class="actions">
                <a href="{{ url('/admin/penugasan') }}"
                    class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn btn-save">
                    Simpan Semua Penugasan
                </button>
            </div>

        </div>
    </form>

</div>

    @php
        $daftarKaryawanJs = $karyawan->map(function ($item) {
            return [
                'id' => $item->id,
                'nama' => $item->user->nama ?? 'Nama tidak tersedia',
                'jabatan_id' => $item->jabatan_id,
                'jabatan' => $item->jabatan->nama_jabatan ?? 'Tanpa Jabatan'
            ];
        })->values();
    @endphp

<script>
    let nomorKelompok = {{ count($kelompokLama) > 0 ? max(array_keys($kelompokLama)) + 1 : 0 }};

    let nomorAnggota = {};

    const daftarKaryawan = @json($daftarKaryawanJs);

    function escapeHtml(teks) {
        return String(teks).replace(/[&<>"']/g, function (karakter) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[karakter];
        });
    }

    function karyawanSudahDipilih(id) {
        return [...document.querySelectorAll('.employee-detail')]
            .some(item => item.dataset.employeeId == id);
    }

    function cariKelompok(jabatanId) {
        return [...document.querySelectorAll('.group-card')]
            .find(card => card.dataset.jabatanId == jabatanId);
    }

    // Pencarian jabatan.
    const roleSearch = document.getElementById('role-search');
    const roleResults = document.getElementById('role-results');

    roleSearch.addEventListener('input', function () {
        const kata = this.value.trim().toLowerCase();

        roleResults.innerHTML = '';

        if (!kata) return;

        const jabatan = [];

        daftarKaryawan.forEach(item => {
            const cocok = item.jabatan.toLowerCase().includes(kata);

            if (cocok && !jabatan.some(j => j.id == item.jabatan_id)) {
                jabatan.push({
                    id: item.jabatan_id,
                    nama: item.jabatan
                });
            }
        });

        if (jabatan.length === 0) {
            roleResults.innerHTML =
                '<div class="result-hint">Jabatan tidak ditemukan.</div>';
            return;
        }

        jabatan.forEach(item => {
            const tombol = document.createElement('button');

            tombol.type = 'button';
            tombol.className = 'position-result';

            tombol.innerHTML = `
                <span>${escapeHtml(item.nama)}</span>
                <span>+ Tambahkan</span>
            `;

            tombol.addEventListener('click', function () {
                tambahKelompok(item.id, item.nama);
                roleSearch.value = '';
                roleResults.innerHTML = '';
            });

            roleResults.appendChild(tombol);
        });
    });

    // Membuat kelompok otomatis berdasarkan jabatan.
    function tambahKelompok(jabatanId, namaJabatan) {
        const kelompokLama = cariKelompok(jabatanId);

        if (kelompokLama) {
            kelompokLama.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            kelompokLama.querySelector('.employee-search').focus();
            return;
        }

        const index = nomorKelompok++;

        nomorAnggota[index] = 0;

        const card = document.createElement('div');

        card.className = 'group-card';
        card.dataset.index = index;
        card.dataset.jabatanId = jabatanId;

        card.innerHTML = `
            <div class="group-header">
                <div>
                    <div class="group-number">KELOMPOK JABATAN</div>
                    <div class="group-title">${escapeHtml(namaJabatan)}</div>
                    <div class="group-subtitle">
                        Kelompok berdasarkan jabatan karyawan
                    </div>
                </div>

                <button type="button"
                    class="remove-btn"
                    onclick="hapusKelompok(this)">
                    Hapus Kelompok
                </button>
            </div>

            <input type="hidden"
                name="kelompok[${index}][jabatan_id]"
                value="${jabatanId}">

            <div class="form-group">
                <label>Tambah Karyawan</label>

                <input type="text"
                    class="employee-search"
                    placeholder="Cari nama karyawan..."
                    autocomplete="off">

                <div class="employee-results"></div>
            </div>

            <div class="employee-list"></div>
        `;

        document.getElementById('group-container').appendChild(card);

        initPencarianKaryawan(card);

        document.getElementById('empty-state').style.display = 'none';

        card.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        card.querySelector('.employee-search').focus();
    }

    // Pencarian karyawan dalam kelompok jabatan.
    function initPencarianKaryawan(card) {
        const search = card.querySelector('.employee-search');
        const results = card.querySelector('.employee-results');

        search.addEventListener('input', function () {
            const kata = this.value.trim().toLowerCase();

            results.innerHTML = '';

            if (!kata) return;

            const jabatanId = card.dataset.jabatanId;

            const cocok = daftarKaryawan.filter(item =>
                item.jabatan_id == jabatanId &&
                item.nama.toLowerCase().includes(kata)
            );

            if (cocok.length === 0) {
                results.innerHTML =
                    '<div class="result-hint">Karyawan tidak ditemukan.</div>';
                return;
            }

            cocok.forEach(karyawan => {
                const sudahDipilih = karyawanSudahDipilih(karyawan.id);

                const tombol = document.createElement('button');

                tombol.type = 'button';
                tombol.className = 'employee-result';
                tombol.disabled = sudahDipilih;

                tombol.innerHTML = `
                    <span>${escapeHtml(karyawan.nama)}</span>
                    <span>${sudahDipilih ? 'Sudah dipilih' : '+ Pilih'}</span>
                `;

                tombol.addEventListener('click', function () {
                    tambahAnggota(card, karyawan);
                    search.value = '';
                    results.innerHTML = '';
                });

                results.appendChild(tombol);
            });
        });
    }

    // Menambahkan detail khusus untuk setiap karyawan.
    function tambahAnggota(card, karyawan) {
        if (karyawanSudahDipilih(karyawan.id)) {
            alert('Karyawan ini sudah dipilih.');
            return;
        }

        const index = card.dataset.index;
        const anggotaIndex = nomorAnggota[index]++;

        const detail = document.createElement('div');

        detail.className = 'employee-detail';
        detail.dataset.employeeId = karyawan.id;

        detail.innerHTML = `
            <div class="employee-detail-header">
                <div>
                    <div class="employee-number">DETAIL KARYAWAN</div>
                    <div class="employee-name">
                        ${escapeHtml(karyawan.nama)}
                    </div>
                    <div class="employee-position">
                        ${escapeHtml(karyawan.jabatan)}
                    </div>
                </div>

                <button type="button"
                    class="remove-btn"
                    onclick="hapusAnggota(this)">
                    Hapus
                </button>
            </div>

            <input type="hidden"
                name="kelompok[${index}][anggota][${anggotaIndex}][karyawan_id]"
                value="${karyawan.id}">

            <div class="form-group">
                <label>Tugas Khusus *</label>
                <input type="text"
                    name="kelompok[${index}][anggota][${anggotaIndex}][tugas]"
                    placeholder="Contoh: Memasak hidangan"
                    required>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Tanggal dan Waktu Mulai</label>
                    <input type="datetime-local"
                        name="kelompok[${index}][anggota][${anggotaIndex}][tanggal_mulai]">
                </div>

                <div class="form-group">
                    <label>Tanggal dan Waktu Selesai</label>
                    <input type="datetime-local"
                        name="kelompok[${index}][anggota][${anggotaIndex}][tanggal_selesai]">
                </div>

                <div class="form-group full">
                    <label>Catatan Khusus</label>
                    <textarea
                        name="kelompok[${index}][anggota][${anggotaIndex}][catatan]"
                        placeholder="Instruksi khusus untuk karyawan ini..."></textarea>
                </div>
            </div>
        `;

        card.querySelector('.employee-list').appendChild(detail);
    }

    function hapusAnggota(button) {
        button.closest('.employee-detail').remove();
    }

    function hapusKelompok(button) {
        button.closest('.group-card').remove();

        if (document.querySelectorAll('.group-card').length === 0) {
            document.getElementById('empty-state').style.display = 'block';
        }
    }

    // Aktifkan pencarian pada kelompok lama jika validasi sebelumnya gagal.
    document.querySelectorAll('.group-card').forEach(card => {
        initPencarianKaryawan(card);
    });

    // Validasi sebelum data dikirim.
    document.getElementById('assignment-form')
        .addEventListener('submit', function (event) {

            const kelompok = document.querySelectorAll('.group-card');

            if (kelompok.length === 0) {
                event.preventDefault();
                alert('Silakan tambahkan minimal satu jabatan dan karyawan.');
                return;
            }

            for (const card of kelompok) {
                const anggota = card.querySelectorAll('.employee-detail');

                if (anggota.length === 0) {
                    event.preventDefault();

                    alert(
                        'Silakan pilih minimal satu karyawan untuk jabatan ' +
                        card.querySelector('.group-title').textContent
                    );

                    card.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    return;
                }

                for (const detail of anggota) {
                    const mulai = detail.querySelector(
                        'input[name$="[tanggal_mulai]"]'
                    ).value;

                    const selesai = detail.querySelector(
                        'input[name$="[tanggal_selesai]"]'
                    ).value;

                    if (mulai && selesai && selesai < mulai) {
                        event.preventDefault();

                        alert(
                            'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.'
                        );

                        detail.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });

                        return;
                    }
                }
            }
        });
  
</script>

</body>
</html>
