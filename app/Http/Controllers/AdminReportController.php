<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Penggajian;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(
            in_array(auth()->user()->role, [
                'admin',
                'owner',
                'pemilik_catering'
            ]),
            403
        );

        // FILTER BULAN DAN TAHUN
        $bulan = $request->has('bulan')
            ? ($request->input('bulan') !== ''
                ? (int) $request->input('bulan')
                : null)
            : now()->month;

        $tahun = $request->has('tahun')
            ? ($request->input('tahun') !== ''
                ? (int) $request->input('tahun')
                : null)
            : now()->year;

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;

        // QUERY PESANAN
        $pesananQuery = Order::query();

        if ($bulan) {
            $pesananQuery->whereMonth('tanggal_acara', $bulan);
        }

        if ($tahun) {
            $pesananQuery->whereYear('tanggal_acara', $tahun);
        }

        // QUERY PEMBAYARAN
        $pembayaranQuery = Payment::where(
            'status_pembayaran',
            'terverifikasi'
        );

        if ($bulan) {
            $pembayaranQuery->whereMonth(
                'tanggal_pembayaran',
                $bulan
            );
        }

        if ($tahun) {
            $pembayaranQuery->whereYear(
                'tanggal_pembayaran',
                $tahun
            );
        }

        // FILTER TANGGAL TAMBAHAN
        if ($tanggalMulai) {
            $pesananQuery->whereDate(
                'tanggal_acara',
                '>=',
                $tanggalMulai
            );

            $pembayaranQuery->whereDate(
                'tanggal_pembayaran',
                '>=',
                $tanggalMulai
            );
        }

        if ($tanggalSelesai) {
            $pesananQuery->whereDate(
                'tanggal_acara',
                '<=',
                $tanggalSelesai
            );

            $pembayaranQuery->whereDate(
                'tanggal_pembayaran',
                '<=',
                $tanggalSelesai
            );
        }

        // RINGKASAN PESANAN
        $totalPesanan = (clone $pesananQuery)->count();

        $pesananSelesai = (clone $pesananQuery)
            ->where('status', 'selesai')
            ->count();

        $pesananMenunggu = (clone $pesananQuery)
            ->where('status', 'menunggu')
            ->count();

        $totalPendapatan = (clone $pembayaranQuery)
            ->sum('jumlah_bayar');

        $totalPelanggan = (clone $pesananQuery)
            ->whereNotNull('user_id')
            ->distinct()
            ->count('user_id');

        $daftarPesanan = (clone $pesananQuery)
            ->with('user', 'eventType')
            ->latest()
            ->get();

        // PESANAN DIBATALKAN
        $pesananDibatalkan = $daftarPesanan
            ->filter(fn ($pesanan) =>
                in_array(strtolower($pesanan->status ?? ''), [
                    'dibatalkan',
                    'batal'
                ])
            )->count();

        // DIAGRAM STATUS PESANAN
        $grafikStatus = [
            'selesai' => $daftarPesanan
                ->where('status', 'selesai')
                ->count(),

            'proses' => $daftarPesanan
                ->filter(fn ($pesanan) =>
                    !in_array(strtolower($pesanan->status ?? ''), [
                        'selesai',
                        'dibatalkan',
                        'batal'
                    ])
                )->count(),

            'dibatalkan' => $daftarPesanan
                ->filter(fn ($pesanan) =>
                    in_array(strtolower($pesanan->status ?? ''), [
                        'dibatalkan',
                        'batal'
                    ])
                )->count(),
        ];

        // GRAFIK PENDAPATAN BERDASARKAN TAHUN
        $grafikQuery = Payment::where(
            'status_pembayaran',
            'terverifikasi'
        );

        if ($tahun) {
            $grafikQuery->whereYear(
                'tanggal_pembayaran',
                $tahun
            );
        }

        $dataPembayaranGrafik = $grafikQuery->get([
            'tanggal_pembayaran',
            'jumlah_bayar'
        ]);

        $labelBulan = [
            'Jan', 'Feb', 'Mar', 'Apr',
            'Mei', 'Jun', 'Jul', 'Agu',
            'Sep', 'Okt', 'Nov', 'Des'
        ];

        $grafikPendapatan = array_fill(0, 12, 0);

        foreach ($dataPembayaranGrafik as $pembayaran) {
            if ($pembayaran->tanggal_pembayaran) {
                $nomorBulan = (int) $pembayaran
                    ->tanggal_pembayaran
                    ->format('n') - 1;

                $grafikPendapatan[$nomorBulan] +=
                    (float) $pembayaran->jumlah_bayar;
            }
        }

        // QUERY PENGGAJIAN
        // Data yang dibatalkan tidak masuk laporan
        $penggajianQuery = Penggajian::with([
            'karyawan.user',
            'karyawan.jabatan'
        ])->where('status', '!=', 'dibatalkan');

        if ($bulan) {
            $penggajianQuery->whereMonth('periode', $bulan);
        }

        if ($tahun) {
            $penggajianQuery->whereYear('periode', $tahun);
        }

        $daftarPenggajian = (clone $penggajianQuery)
            ->orderBy('periode', 'desc')
            ->get();

        // RINGKASAN PENGGAJIAN
        $totalGaji = (clone $penggajianQuery)
            ->sum('total_gaji');

        $gajiDibayar = (clone $penggajianQuery)
            ->where('status', 'dibayar')
            ->sum('total_gaji');

        $gajiBelumDibayar = (clone $penggajianQuery)
            ->where('status', 'belum_dibayar')
            ->sum('total_gaji');

        $jumlahKaryawanDigaji = (clone $penggajianQuery)
            ->distinct()
            ->count('karyawan_id');

        // NAMA PERIODE
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $namaPeriode = ($bulan
            ? $namaBulan[$bulan]
            : 'Semua Bulan')
            . ' '
            . ($tahun ?: 'Semua Tahun');

        return view('admin.laporan', compact(
            'bulan',
            'tahun',
            'namaPeriode',
            'tanggalMulai',
            'tanggalSelesai',
            'totalPesanan',
            'pesananSelesai',
            'pesananMenunggu',
            'pesananDibatalkan',
            'totalPendapatan',
            'totalPelanggan',
            'daftarPesanan',
            'labelBulan',
            'grafikPendapatan',
            'grafikStatus',
            'daftarPenggajian',
            'totalGaji',
            'gajiDibayar',
            'gajiBelumDibayar',
            'jumlahKaryawanDigaji'
        ));
    }

    // JADWAL KALENDER ADMIN
    public function calendar()
    {
        abort_unless(
            in_array(auth()->user()->role, [
                'admin',
                'owner',
                'pemilik_catering'
            ]),
            403
        );

        $daftarPesanan = Order::with('user', 'eventType')
            ->orderBy('tanggal_acara')
            ->get();

        return view('admin.kalender', compact('daftarPesanan'));
    }
}
