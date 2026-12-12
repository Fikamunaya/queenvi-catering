<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminPackageController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\Owner\OwnerSettingController;
use App\Http\Controllers\AdminEmployeeController;
use App\Http\Controllers\AdminAssignmentController;
use App\Http\Controllers\AdminPenggajianController;

// Halaman utama pelanggan
Route::get('/', function () {
    return view('welcome');
});

// Halaman registrasi
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// Halaman login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard Admin
Route::get('/admin/dashboard', function () {
    abort_unless(auth()->user()->role === 'admin', 403);

    $totalPesanan = \App\Models\Order::count();

    $menungguKonfirmasi = \App\Models\Order::where(
        'status',
        'menunggu'
    )->count();

    $perluVerifikasi = \App\Models\Payment::where(
        'status_pembayaran',
        'menunggu'
    )->count();

    $pendapatanTerverifikasi = \App\Models\Payment::where(
        'status_pembayaran',
        'terverifikasi'
    )->sum('jumlah_bayar');

    // PESANAN DIBATALKAN
    $pesananDibatalkan = \App\Models\Order::whereIn(
        'status',
        ['dibatalkan', 'batal']
    )->count();

    // PENUGASAN KARYAWAN
    $penugasanMenunggu = \App\Models\OrderAssignment::where(
        'status',
        'menunggu'
    )->count();

    $penugasanBerlangsung = \App\Models\OrderAssignment::where(
        'status',
        'berlangsung'
    )->count();

    $penugasanSelesai = \App\Models\OrderAssignment::where(
        'status',
        'selesai'
    )->count();

    // AKTIVITAS PESANAN TERBARU
    $aktivitasPesanan = \App\Models\Order::where(
        'created_at',
        '>=',
        now()->subDays(30)
    )
    ->latest()
    ->take(5)
    ->get()
    ->map(fn ($item) => [
        'jenis' => 'Pesanan',
        'judul' => 'Pesanan baru #' . $item->id,
        'status' => $item->status,
        'waktu' => $item->created_at,
    ]);

    // AKTIVITAS PEMBAYARAN TERBARU
    $aktivitasPembayaran = \App\Models\Payment::where(
        'created_at',
        '>=',
        now()->subDays(30)
    )
    ->latest()
    ->take(5)
    ->get()
    ->map(fn ($item) => [
        'jenis' => 'Pembayaran',
        'judul' => 'Pembayaran pesanan #' . $item->order_id,
        'status' => $item->status_pembayaran,
        'waktu' => $item->created_at,
    ]);

    // GABUNGKAN DAN URUTKAN AKTIVITAS
    $aktivitas = $aktivitasPesanan
        ->concat($aktivitasPembayaran)
        ->sortByDesc('waktu')
        ->take(8);

    // PEMANTAUAN PENUGASAN BULANAN
    $bulanPemantauan = request('bulan', now()->month);
    $tahunPemantauan = request('tahun', now()->year);

    $pemantauanPenugasan = \App\Models\OrderAssignment::with([
        'karyawan.user',
        'order'
    ])
    ->whereMonth('tanggal_mulai', $bulanPemantauan)
    ->whereYear('tanggal_mulai', $tahunPemantauan)
    ->orderBy('tanggal_mulai', 'desc')
    ->get();

    return view('admin.dashboard', compact(
        'totalPesanan',
        'menungguKonfirmasi',
        'perluVerifikasi',
        'pendapatanTerverifikasi',
        'pesananDibatalkan',
        'penugasanMenunggu',
        'penugasanBerlangsung',
        'penugasanSelesai',
        'aktivitas',
        'pemantauanPenugasan',
        'bulanPemantauan',
        'tahunPemantauan'
    ));
})->middleware('auth');

// Dashboard Owner
Route::get('/owner/dashboard', [
    \App\Http\Controllers\Owner\OwnerDashboardController::class,
    'index'
])->middleware('auth')->name('owner.dashboard');

Route::get('/owner/pemantauan-karyawan', [
    \App\Http\Controllers\Owner\OwnerEmployeeController::class,
    'index'
])->middleware('auth')->name('owner.pemantauan-karyawan');

// Pengaturan Akun Owner
Route::middleware(['auth'])->group(function () {

    Route::get('/owner/pengaturan', function () {
        abort_unless(
            in_array(auth()->user()->role, ['owner', 'pemilik_catering']),
            403
        );

        return view('owner.pengaturan');
    });

    Route::put('/owner/pengaturan/profil', [OwnerSettingController::class, 'updateProfile'])
        ->name('owner.pengaturan.profil');

    Route::put('/owner/pengaturan/password', [OwnerSettingController::class, 'updatePassword'])
        ->name('owner.pengaturan.password');

});


// Dashboard Karyawan
Route::get('/karyawan/dashboard', [
    \App\Http\Controllers\KaryawanDashboardController::class,
    'index'
])->middleware('auth')->name('karyawan.dashboard');

// Update Status Penugasan Karyawan
Route::patch('/karyawan/penugasan/{id}/status', [
    \App\Http\Controllers\KaryawanDashboardController::class,
    'updateStatus'
])->middleware('auth');

// Kelola Karyawan - Admin dan Owner
Route::middleware('auth')->prefix('admin/karyawan')->group(function () {

    Route::get('/', [
        \App\Http\Controllers\AdminEmployeeController::class,
        'index'
    ]);

    Route::get('/tambah', [
        \App\Http\Controllers\AdminEmployeeController::class,
        'create'
    ]);

    Route::post('/', [
        \App\Http\Controllers\AdminEmployeeController::class,
        'store'
    ]);

});

// Detail Karyawan
Route::get('/admin/karyawan/{id}', [
    AdminEmployeeController::class,
    'show'
])->middleware('auth');

// Form Edit Karyawan
Route::get('/admin/karyawan/{id}/edit', [
    AdminEmployeeController::class,
    'edit'
])->middleware('auth');

// Update Data Karyawan
Route::put('/admin/karyawan/{id}', [
    AdminEmployeeController::class,
    'update'
])->middleware('auth');

// Nonaktifkan Karyawan
Route::patch('/admin/karyawan/{id}/nonaktifkan', [
    AdminEmployeeController::class,
    'deactivate'
])->middleware('auth');

 // Dashboard Pelanggan
Route::get('/pelanggan/dashboard', function () {
    abort_unless(auth()->user()->role === 'pelanggan', 403);
    return app(CategoryController::class)->index();
})->middleware('auth');

Route::get('/pelanggan/kategori/{id}', [
    CategoryController::class,
    'show'
])->middleware('auth');

// Pemesanan Catering Pelanggan
Route::get('/pelanggan/pesanan/buat', [
    OrderController::class,
    'create'
])->middleware('auth');

Route::post('/pelanggan/pesanan', [
    OrderController::class,
    'store'
])->middleware('auth');

// Batalkan Pesanan Pelanggan
Route::patch('/pelanggan/pesanan/{id}/batalkan', [
    \App\Http\Controllers\OrderController::class,
    'cancel'
])->middleware('auth');

// Riwayat Pesanan Pelanggan
Route::get('/pelanggan/riwayat-pesanan', [
    OrderController::class,
    'index'
])->middleware('auth');

// pesanan saya
Route::get('/pelanggan/pesanan-saya', [
    OrderController::class,
    'pesananSaya'
])->middleware('auth');

// Pembayaran Pelanggan
Route::get('/pelanggan/pembayaran/{id}', [
    PaymentController::class,
    'create'
])->middleware('auth');

Route::post('/pelanggan/pembayaran/{id}', [
    PaymentController::class,
    'store'
])->middleware('auth');


// Pengelolaan Pesanan Admin
Route::get('/admin/pesanan', [
    AdminOrderController::class,
    'index'
])->middleware('auth');

Route::post('/admin/pesanan/{id}/konfirmasi', [
    AdminOrderController::class,
    'konfirmasi'
])->middleware('auth');

Route::post('/admin/pesanan/{id}/selesai', [
    AdminOrderController::class,
    'selesai'
])->middleware('auth');

// Halaman Pembayaran Admin
Route::get('/admin/pembayaran', [
    AdminPaymentController::class,
    'index'
])->middleware('auth');

// Verifikasi Pembayaran
Route::post('/admin/pembayaran/{id}/verifikasi', [
    AdminPaymentController::class,
    'verifikasi'
])->middleware('auth');

// Tolak Pembayaran
Route::post('/admin/pembayaran/{id}/tolak', [
    AdminPaymentController::class,
    'tolak'
])->middleware('auth');

// Kelola Pelanggan Admin
Route::get('/admin/pelanggan', [
    AdminCustomerController::class,
    'index'
])->middleware('auth');

// Halaman Kelola Menu Admin
Route::get('/admin/menu', [
    AdminMenuController::class,
    'index'
])->middleware('auth');


Route::get('/admin/menu/tambah', [
    AdminMenuController::class,
    'create'
])->middleware('auth');

Route::post('/admin/menu', [
    AdminMenuController::class,
    'store'
])->middleware('auth');

Route::get('/admin/menu/{id}/edit', [
    AdminMenuController::class,
    'edit'
])->middleware('auth');

Route::put('/admin/menu/{id}', [
    AdminMenuController::class,
    'update'
])->middleware('auth');

Route::delete('/admin/menu/{id}', [
    AdminMenuController::class,
    'destroy'
])->middleware('auth');

Route::get('/admin/paket', [AdminPackageController::class, 'index'])
    ->middleware('auth');

Route::get('/admin/paket/tambah', [AdminPackageController::class, 'create'])
    ->middleware('auth');

Route::post('/admin/paket', [AdminPackageController::class, 'store'])
    ->middleware('auth');

Route::get('/admin/paket/{id}/edit', [AdminPackageController::class, 'edit'])
    ->middleware('auth');

Route::put('/admin/paket/{id}', [AdminPackageController::class, 'update'])
    ->middleware('auth');

Route::delete('/admin/paket/{id}', [AdminPackageController::class, 'destroy'])
    ->middleware('auth');

// Kelola Kategori Menu
Route::get('/admin/kategori', [AdminCategoryController::class, 'index'])
    ->middleware('auth');

// Tambah Kategori Menu
Route::get('/admin/kategori/tambah', [AdminCategoryController::class, 'create'])
    ->middleware('auth');

Route::post('/admin/kategori', [AdminCategoryController::class, 'store'])
    ->middleware('auth');

// Edit Kategori
Route::get('/admin/kategori/{id}/edit', [AdminCategoryController::class, 'edit'])
    ->middleware('auth');

// Update Kategori
Route::put('/admin/kategori/{id}', [AdminCategoryController::class, 'update'])
    ->middleware('auth');

// Hapus Kategori
Route::delete('/admin/kategori/{id}', [AdminCategoryController::class, 'destroy'])
    ->middleware('auth');

// Laporan Operasional Admin
Route::get('/admin/laporan', [
    AdminReportController::class,
    'index'
])->middleware('auth');

// Jadwal Kalender Admin
Route::get('/admin/kalender', [
    AdminReportController::class,
    'calendar'
])->middleware('auth');

// Kelola Penugasan Karyawan
Route::get('/admin/penugasan', [
    AdminAssignmentController::class,
    'index'
])->middleware('auth');

Route::get('/admin/penugasan/tambah', [
    AdminAssignmentController::class,
    'create'
])->middleware('auth');

Route::post('/admin/penugasan', [
    AdminAssignmentController::class,
    'store'
])->middleware('auth');

Route::get('/admin/penugasan/{id}/edit', [
    AdminAssignmentController::class,
    'edit'
])->middleware('auth');

Route::put('/admin/penugasan/{id}', [
    AdminAssignmentController::class,
    'update'
])->middleware('auth');

// Penggajian Admin dan Owner

// Admin hanya melihat data penggajian
Route::get('/admin/penggajian', [
    AdminPenggajianController::class,
    'index'
])->middleware('auth')->name('admin.penggajian');

// Owner melihat dan mengelola penggajian
Route::get('/owner/penggajian', [
    AdminPenggajianController::class,
    'index'
])->middleware('auth')->name('owner.penggajian');

Route::post('/owner/penggajian', [
    AdminPenggajianController::class,
    'store'
])->middleware('auth')->name('owner.penggajian.store');

Route::post('/owner/penggajian/{id}/bayar', [
    AdminPenggajianController::class,
    'bayar'
])->middleware('auth')->name('owner.penggajian.bayar');

// Form Edit Penggajian
Route::get('/owner/penggajian/{id}/edit', [
    AdminPenggajianController::class,
    'edit'
])->middleware('auth')->name('owner.penggajian.edit');

// Update Data Penggajian
Route::put('/owner/penggajian/{id}', [
    AdminPenggajianController::class,
    'update'
])->middleware('auth')->name('owner.penggajian.update');

// Batalkan Penggajian
Route::patch('/owner/penggajian/{id}/batalkan', [
    AdminPenggajianController::class,
    'batalkan'
])->middleware('auth')->name('owner.penggajian.batalkan');
