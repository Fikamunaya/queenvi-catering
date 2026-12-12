<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kalender | Queenvi Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f5ef;
            color: #263c32;
        }

        .main {
            max-width: 1500px;
            margin: auto;
            padding: 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: #173d30;
            color: #e4c98b;
            display: grid;
            place-items: center;
            border-radius: 15px;
            font-size: 25px;
        }

        .brand h2 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            color: #173d30;
        }

        .brand p {
            color: #a18b5e;
            font-size: 10px;
            letter-spacing: 3px;
            margin-top: 3px;
        }

        .back-link {
            text-decoration: none;
            color: #315744;
            font-weight: 600;
            font-size: 13px;
            padding: 12px 18px;
            border: 1px solid #d9d2c1;
            border-radius: 12px;
            background: #fff;
        }

        .hero {
            background: linear-gradient(120deg, #143b2d, #285b43);
            padding: 35px 40px;
            border-radius: 22px;
            color: white;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(25, 62, 46, .13);
        }

        .hero::after {
            content: "✿";
            position: absolute;
            right: 45px;
            top: -30px;
            font-size: 150px;
            color: rgba(230, 203, 143, .13);
        }

        .hero-label {
            color: #e4ca91;
            font-size: 11px;
            letter-spacing: 3px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin-bottom: 10px;
        }

        .hero p {
            color: #d9e4dc;
            font-size: 13px;
            line-height: 1.8;
            max-width: 650px;
        }

        .calendar-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            border: 1px solid #eee8dc;
            box-shadow: 0 5px 20px rgba(44, 57, 45, .035);
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .calendar-header h2 {
            font-family: 'Playfair Display', serif;
            color: #1d4331;
            font-size: 25px;
        }

        .calendar-header p {
            color: #929990;
            font-size: 12px;
            margin-top: 5px;
        }

        .calendar-controls {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .calendar-controls button {
            border: 1px solid #e5e0d4;
            background: #f8f6f0;
            color: #28583e;
            border-radius: 9px;
            padding: 9px 15px;
            cursor: pointer;
            font-size: 15px;
        }

        .calendar-controls button:hover {
            background: #edf3ed;
        }

        #currentMonth {
            font-weight: 700;
            color: #315744;
            min-width: 140px;
            text-align: center;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 7px;
        }

        .calendar-day-name {
            text-align: center;
            color: #9a875e;
            font-size: 12px;
            font-weight: 700;
            padding: 13px 2px;
        }

        .calendar-date {
            min-height: 95px;
            border: 1px solid #eeeae1;
            border-radius: 11px;
            padding: 10px;
            background: #fdfcf9;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
            transition: .2s ease;
        }

        .calendar-date:hover {
            border-color: #c5a66a;
            background: #faf8f1;
        }

        .calendar-date.today {
            border: 2px solid #c5a66a;
        }

        .calendar-date.selected {
            background: #edf3ed;
            border: 2px solid #315d43;
        }

        .calendar-date.empty {
            background: transparent;
            border: none;
            cursor: default;
        }

        .date-number {
            font-size: 13px;
            font-weight: 700;
            color: #344c3c;
        }

        .event-dots {
            display: flex;
            gap: 4px;
            margin-top: 9px;
            flex-wrap: wrap;
        }

        .event-dot {
            display: inline-block;
            width: 12px;
            height: 12px;
            min-width: 12px;
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.18);
        }

        .event-dots {
            display: flex;
            gap: 6px;
            margin-top: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .event-dot.selesai {
            background: #25834B;
        }

        .event-dot.proses {
            background: #E69A32;
        }

        .event-dot.dibatalkan {
            background: #D94B45;
        }

        .calendar-date small {
            display: block;
            color: #788477;
            font-size: 9px;
            margin-top: 5px;
        }

        .calendar-legend {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eeeae1;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            color: #68766b;
        }

        .selected-date-panel {
            margin-top: 25px;
            padding: 23px;
            background: #f8f7f1;
            border-radius: 14px;
        }

        .selected-date-panel h3 {
            font-family: 'Playfair Display', serif;
            color: #1d4331;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .selected-date-panel > p {
            color: #929990;
            font-size: 12px;
        }

        .calendar-event {
            background: white;
            border: 1px solid #eee8dc;
            border-radius: 12px;
            padding: 16px;
            margin-top: 12px;
        }

        .calendar-event strong {
            color: #28583e;
            font-size: 14px;
        }

        .calendar-event p {
            color: #788477;
            font-size: 12px;
            margin-top: 7px;
        }

        .event-status {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .event-status.selesai {
            background: #e6f2e9;
            color: #347249;
        }

        .event-status.proses {
            background: #f8f0df;
            color: #a07834;
        }

        .event-status.dibatalkan {
            background: #f8e9e7;
            color: #ad5149;
        }

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #9a9c91;
            font-size: 11px;
        }

        .footer strong {
            color: #42624d;
        }

        @media (max-width: 700px) {
            .main {
                padding: 22px 14px;
            }

            .hero {
                padding: 27px 23px;
            }

            .hero h1 {
                font-size: 27px;
            }

            .calendar-card {
                padding: 18px 12px;
            }

            .calendar-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .calendar-date {
                min-height: 65px;
                padding: 5px;
            }

            .calendar-grid {
                gap: 3px;
            }

            .date-number {
                font-size: 11px;
            }

            .calendar-controls {
                width: 100%;
                justify-content: space-between;
            }

            .back-link {
                font-size: 11px;
                padding: 10px;
            }

            .brand h2 {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>
<div class="main">

    <div class="topbar">
        <div class="brand">
            <div class="brand-icon">✦</div>
            <div>
                <h2>Queenvi Catering</h2>
                <p>ADMINISTRATION</p>
            </div>
        </div>

        <a href="{{ url('/admin/dashboard') }}" class="back-link">
            ← Kembali ke Dashboard
        </a>
    </div>

    <section class="hero">
        <div class="hero-label">QUEENVI CATERING · SCHEDULE MANAGEMENT</div>
        <h1>Jadwal Kalender</h1>
        <p>
            Pantau jadwal acara pelanggan dan perkembangan pesanan
            Queenvi Catering melalui kalender operasional.
        </p>
    </section>

    <section class="calendar-card">

        <div class="calendar-header">
            <div>
                <h2>Kalender Pesanan</h2>
                <p>Pilih tanggal untuk melihat detail acara pelanggan.</p>
            </div>

            <div class="calendar-controls">
                <button type="button" id="prevMonth">&lt;</button>
                <span id="currentMonth"></span>
                <button type="button" id="nextMonth">&gt;</button>
            </div>
        </div>

        <div class="calendar-grid" id="calendarGrid"></div>

        <div class="calendar-legend">
            <div class="legend-item">
                <i class="event-dot selesai"></i> Selesai
            </div>
            <div class="legend-item">
                <i class="event-dot proses"></i> Dalam Proses
            </div>
            <div class="legend-item">
                <i class="event-dot dibatalkan"></i> Dibatalkan
            </div>
        </div>

        <div class="selected-date-panel" id="selectedDatePanel">
            <h3>Pilih tanggal pada kalender</h3>
            <p>Detail pesanan akan muncul di sini.</p>
        </div>

    </section>

    <div class="footer">
        <strong>QUEENVI CATERING</strong>
        <p>Jadwal Kalender · Sistem Informasi Manajemen Catering</p>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const pesananKalender = {{ Illuminate\Support\Js::from(
        $daftarPesanan->map(function ($pesanan) {
            return [
                'tanggal' => $pesanan->tanggal_acara
                    ? \Carbon\Carbon::parse($pesanan->tanggal_acara)->format('Y-m-d')
                    : null,
                'nama' => $pesanan->user->nama ?? 'Pelanggan',
                'acara' => $pesanan->nama_acara ?? '-',
                'porsi' => $pesanan->jumlah_porsi ?? 0,
                'status' => strtolower($pesanan->status ?? ''),
            ];
        })->filter(fn ($item) => $item['tanggal'])->values()
    ) }};

    const calendarGrid = document.getElementById('calendarGrid');
    const currentMonth = document.getElementById('currentMonth');
    const selectedDatePanel = document.getElementById('selectedDatePanel');

    let tanggalSekarang = new Date();
    let bulanAktif = tanggalSekarang.getMonth();
    let tahunAktif = tanggalSekarang.getFullYear();

    const namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    function formatTanggal(tanggal) {
        const tahun = tanggal.getFullYear();
        const bulan = String(tanggal.getMonth() + 1).padStart(2, '0');
        const hari = String(tanggal.getDate()).padStart(2, '0');

        return `${tahun}-${bulan}-${hari}`;
    }

    function statusPesanan(status) {
        if (status === 'selesai') return 'selesai';

        if (['dibatalkan', 'batal', 'cancelled', 'canceled'].includes(status)) {
            return 'dibatalkan';
        }

        return 'proses';
    }

    function tampilkanDetail(tanggal) {
        const daftar = pesananKalender.filter(p => p.tanggal === tanggal);

        if (daftar.length === 0) {
            selectedDatePanel.innerHTML = `
                <h3>${tanggal}</h3>
                <p>Tidak ada pesanan pada tanggal ini.</p>
            `;
            return;
        }

        selectedDatePanel.innerHTML = `
            <h3>Pesanan tanggal ${tanggal}</h3>
            ${daftar.map(p => `
                <div class="calendar-event">
                    <strong>${p.acara}</strong>
                    <p>Pelanggan: ${p.nama}</p>
                    <p>Jumlah porsi: ${p.porsi}</p>
                    <span class="event-status ${statusPesanan(p.status)}">
                        ${statusPesanan(p.status)}
                    </span>
                </div>
            `).join('')}
        `;
    }

    function renderKalender() {
        calendarGrid.innerHTML = '';

        currentMonth.textContent = new Date(
            tahunAktif,
            bulanAktif
        ).toLocaleDateString('id-ID', {
            month: 'long',
            year: 'numeric'
        });

        namaHari.forEach(hari => {
            const elemen = document.createElement('div');
            elemen.className = 'calendar-day-name';
            elemen.textContent = hari;
            calendarGrid.appendChild(elemen);
        });

        const hariPertama = new Date(
            tahunAktif,
            bulanAktif,
            1
        ).getDay();

        const jumlahHari = new Date(
            tahunAktif,
            bulanAktif + 1,
            0
        ).getDate();

        for (let i = 0; i < hariPertama; i++) {
            const kosong = document.createElement('div');
            kosong.className = 'calendar-date empty';
            calendarGrid.appendChild(kosong);
        }

        for (let hari = 1; hari <= jumlahHari; hari++) {
            const tanggal = new Date(tahunAktif, bulanAktif, hari);
            const tanggalString = formatTanggal(tanggal);

            const daftar = pesananKalender.filter(
                p => p.tanggal === tanggalString
            );

            const elemen = document.createElement('button');
            elemen.type = 'button';
            elemen.className = 'calendar-date';

            if (tanggalString === formatTanggal(new Date())) {
                elemen.classList.add('today');
            }

            elemen.innerHTML = `
                <span class="date-number">${hari}</span>
                <div class="event-dots">
                    ${daftar.slice(0, 3).map(p => `
                        <span class="event-dot ${statusPesanan(p.status)}"></span>
                    `).join('')}
                </div>
                ${daftar.length > 3
                    ? `<small>+${daftar.length - 3} pesanan</small>`
                    : ''}
            `;

            elemen.addEventListener('click', function () {
                document.querySelectorAll('.calendar-date.selected')
                    .forEach(item => item.classList.remove('selected'));

                elemen.classList.add('selected');
                tampilkanDetail(tanggalString);
            });

            calendarGrid.appendChild(elemen);
        }
    }

    document.getElementById('prevMonth').addEventListener('click', function () {
        bulanAktif--;

        if (bulanAktif < 0) {
            bulanAktif = 11;
            tahunAktif--;
        }

        renderKalender();
    });

    document.getElementById('nextMonth').addEventListener('click', function () {
        bulanAktif++;

        if (bulanAktif > 11) {
            bulanAktif = 0;
            tahunAktif++;
        }

        renderKalender();
    });

    renderKalender();
});
</script>

</body>
</html>
