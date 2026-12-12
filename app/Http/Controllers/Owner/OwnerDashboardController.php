<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Karyawan;
use App\Models\Penggajian;
use App\Models\OrderAssignment;
use Illuminate\Http\Request;

class OwnerDashboardController extends Controller
{
   public function index(Request $request)
    {
        abort_unless(
            in_array(auth()->user()->role, ['owner', 'pemilik_catering']),
            403
        );

        // Total pesanan bulan ini
        $totalPesanan = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Total pendapatan bulan ini
        $totalPendapatan = Payment::where('status_pembayaran', 'terverifikasi')
            ->whereMonth('tanggal_pembayaran', now()->month)
            ->whereYear('tanggal_pembayaran', now()->year)
            ->sum('jumlah_bayar');

        // Total pesanan yang masih berjalan
        $pesananBerjalan = Order::whereIn('status', [
            'menunggu',
            'dikonfirmasi',
            'diproses'
        ])->count();

        // Total pelanggan
        $totalPelanggan = User::where('role', 'pelanggan')->count();

        // Grafik penjualan 7 hari terakhir
        $tanggalAwal = now()->subDays(6)->startOfDay();
        $tanggalAkhir = now()->endOfDay();

        // Pendapatan harian
        $pendapatanHarian = Payment::query()
            ->selectRaw('DATE(tanggal_pembayaran) as tanggal, SUM(jumlah_bayar) as total')
            ->where('status_pembayaran', 'terverifikasi')
            ->whereNotNull('tanggal_pembayaran')
            ->whereBetween('tanggal_pembayaran', [$tanggalAwal, $tanggalAkhir])
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        // Jumlah pesanan harian
        $pesananHarian = Order::query()
            ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        // Menyiapkan data tujuh hari
        $grafikPenjualan = collect(range(6, 0))->map(function ($hari) use ($pendapatanHarian, $pesananHarian) {
            $tanggal = now()->subDays($hari)->toDateString();

            return [
                'label' => \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('D'),
                'pendapatan' => (float) ($pendapatanHarian[$tanggal] ?? 0),
                'pesanan' => (int) ($pesananHarian[$tanggal] ?? 0),
            ];
        });

        // Menghitung tinggi batang grafik
        $maksPendapatan = max($grafikPenjualan->max('pendapatan'), 1);
        $maksPesanan = max($grafikPenjualan->max('pesanan'), 1);

        $grafikPenjualan = $grafikPenjualan->map(function ($item) use ($maksPendapatan, $maksPesanan) {
            $item['tinggi_pendapatan'] = ($item['pendapatan'] / $maksPendapatan) * 100;
            $item['tinggi_pesanan'] = ($item['pesanan'] / $maksPesanan) * 100;

            return $item;
        });

        // 3 pesanan terbaru
        $pesananTerbaru = Order::with('user')
            ->latest()
            ->take(3)
            ->get();

        // Grafik pendapatan 10 bulan terakhir
        $pendapatanBulanan = Payment::query()
            ->selectRaw("DATE_FORMAT(tanggal_pembayaran, '%Y-%m') as periode, SUM(jumlah_bayar) as total")
            ->where('status_pembayaran', 'terverifikasi')
            ->whereNotNull('tanggal_pembayaran')
            ->whereBetween('tanggal_pembayaran', [
                now()->subMonths(9)->startOfMonth(),
                now()->endOfMonth()
            ])
            ->groupBy('periode')
            ->pluck('total', 'periode');

        // Menyiapkan data 10 bulan
        $grafikBulanan = collect(range(9, 0))->map(function ($bulan) use ($pendapatanBulanan) {
            $tanggal = now()->subMonths($bulan);
            $periode = $tanggal->format('Y-m');

            return [
                'label' => $tanggal->locale('id')->translatedFormat('M'),
                'pendapatan' => (float) ($pendapatanBulanan[$periode] ?? 0),
            ];
        });

        // Menghitung tinggi batang grafik
        $maksPendapatanBulanan = max($grafikBulanan->max('pendapatan'), 1);

        $grafikBulanan = $grafikBulanan->map(function ($item) use ($maksPendapatanBulanan) {
            $item['tinggi'] = $item['pendapatan'] > 0
                ? max(($item['pendapatan'] / $maksPendapatanBulanan) * 100, 3)
                : 0;

            return $item;
        });

        // Aktivitas pesanan terbaru
        $aktivitasPesanan = Order::latest()->first();

        // Aktivitas pembayaran terbaru
        $aktivitasPembayaran = Payment::latest()->first();

        // =====================================
        // STATISTIK KARYAWAN
        // =====================================

        // Total seluruh karyawan
        $totalKaryawan = Karyawan::count();

        // Total karyawan aktif
        $karyawanAktif = Karyawan::where('status_kerja', 'aktif')->count();

        // Enam data karyawan terbaru untuk pemantauan Owner
        $daftarKaryawan = Karyawan::with(['user', 'jabatan'])
            ->latest()
            ->take(6)
            ->get();

        // =====================================
        // STATISTIK PENGGAJIAN
        // =====================================

        // Total gaji yang sudah dibayar
        $gajiSudahDibayar = Penggajian::where('status', 'dibayar')
            ->sum('total_gaji');

        // Total gaji yang belum dibayar
        $gajiBelumDibayar = Penggajian::where('status', 'belum_dibayar')
            ->sum('total_gaji');

        // Lima riwayat penggajian terbaru
        $riwayatPenggajian = Penggajian::with('karyawan.user', 'karyawan.jabatan')
            ->latest()
            ->take(5)
            ->get();


        // =====================================
        // KINERJA PENUGASAN KARYAWAN
        // =====================================

        // Jumlah penugasan menunggu
        $tugasMenunggu = OrderAssignment::where('status', 'menunggu')->count();

        // Jumlah penugasan berlangsung
        $tugasBerlangsung = OrderAssignment::where('status', 'berlangsung')->count();

        // Jumlah penugasan selesai
        $tugasSelesai = OrderAssignment::where('status', 'selesai')->count();

        // =====================================
        // AKTIVITAS KARYAWAN BULANAN
        // =====================================

        $bulanAktivitas = $request->input('bulan', now()->format('m'));
        $tahunAktivitas = $request->input('tahun', now()->format('Y'));

        // Mengambil penugasan berdasarkan bulan dan tahun
        $dataAktivitas = OrderAssignment::with([
            'karyawan.user',
            'karyawan.jabatan'
        ])
            ->whereMonth('created_at', $bulanAktivitas)
            ->whereYear('created_at', $tahunAktivitas)
            ->get();

        // Mengelompokkan aktivitas berdasarkan karyawan
        $aktivitasKaryawanBulanan = $dataAktivitas
            ->groupBy('karyawan_id')
            ->map(function ($tugas) {
                return [
                    'karyawan' => $tugas->first()->karyawan,
                    'total_tugas' => $tugas->count(),
                    'tugas_menunggu' => $tugas->where('status', 'menunggu')->count(),
                    'tugas_berlangsung' => $tugas->where('status', 'berlangsung')->count(),
                    'tugas_selesai' => $tugas->where('status', 'selesai')->count(),
                ];
            })
            ->values();

            $bulanAktivitas = $request->input('bulan', now()->format('m'));
            $tahunAktivitas = $request->input('tahun', now()->format('Y'));

        return view('owner.dashboard', compact(
            'totalPesanan',
            'totalPendapatan',
            'pesananBerjalan',
            'pesananTerbaru',
            'grafikPenjualan',
            'totalPelanggan',
            'grafikBulanan',
            'maksPendapatanBulanan',
            'aktivitasPesanan',
            'aktivitasPembayaran',

            // Statistik karyawan
            'totalKaryawan',
            'karyawanAktif',
            'daftarKaryawan',

            // Statistik penggajian
            'gajiSudahDibayar',
            'gajiBelumDibayar',
            'riwayatPenggajian',

            // Kinerja penugasan
            'tugasMenunggu',
            'tugasBerlangsung',
            'tugasSelesai',
            'aktivitasKaryawanBulanan',
            'bulanAktivitas',
            'tahunAktivitas'
        ));
    }
}
