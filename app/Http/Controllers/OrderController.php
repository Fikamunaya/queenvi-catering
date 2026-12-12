<?php

namespace App\Http\Controllers;

use App\Models\EventType;
use App\Models\Menu;
use App\Models\Package;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create()
    {
        abort_unless(auth()->user()->role === 'pelanggan', 403);

        $eventTypes = EventType::all();
        $menus = Menu::all();
        $packages = Package::all();

        return view('pelanggan.pesanan', compact(
            'eventTypes',
            'menus',
            'packages'
        ));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'pelanggan', 403);

        $validated = $request->validate([
            'event_type_id' => 'required|exists:event_types,id',
            'nama_acara' => 'required|string|max:255',
            'tanggal_acara' => 'required|date|after_or_equal:today',
            'jam_acara' => 'required|date_format:H:i',
            'jumlah_porsi' => 'required|integer|min:1',
            'alamat_pengantaran' => 'required|string',
            'catatan' => 'nullable|string',

            'packages' => 'nullable|array',
            'packages.*' => 'required|integer|min:0',
            'menus' => 'nullable|array',
            'menus.*' => 'required|integer|min:0',
        ]);

        $packages = $validated['packages'] ?? [];
        $menus = $validated['menus'] ?? [];

        $adaItem = collect($packages)->contains(fn ($qty) => $qty > 0)
            || collect($menus)->contains(fn ($qty) => $qty > 0);

        if (! $adaItem) {
            return back()->withInput()->withErrors([
                'items' => 'Pilih minimal satu paket atau menu.',
            ]);
        }

        foreach ($packages as $id => $qty) {
            if (! Package::whereKey($id)->exists()) {
                return back()->withInput()->withErrors([
                    'packages' => 'Paket yang dipilih tidak ditemukan.',
                ]);
            }
        }

        foreach ($menus as $id => $qty) {
            if (! Menu::whereKey($id)->exists()) {
                return back()->withInput()->withErrors([
                    'menus' => 'Menu yang dipilih tidak ditemukan.',
                ]);
            }
        }

        DB::transaction(function () use ($validated, $packages, $menus) {
            $totalHarga = 0;

            foreach ($packages as $id => $qty) {
                if ($qty > 0) {
                    $package = Package::findOrFail($id);
                    $totalHarga += $package->harga * $qty;
                }
            }

            foreach ($menus as $id => $qty) {
                if ($qty > 0) {
                    $menu = Menu::findOrFail($id);
                    $totalHarga += $menu->harga * $qty;
                }
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'event_type_id' => $validated['event_type_id'],
                'nama_acara' => $validated['nama_acara'],
                'tanggal_acara' => $validated['tanggal_acara'],
                'jam_acara' => $validated['jam_acara'],
                'jumlah_porsi' => $validated['jumlah_porsi'],
                'alamat_pengantaran' => $validated['alamat_pengantaran'],
                'catatan' => $validated['catatan'] ?? null,
                'total_harga' => $totalHarga,
                'status' => 'menunggu',
            ]);

            foreach ($packages as $id => $qty) {
                if ($qty > 0) {
                    $package = Package::findOrFail($id);

                    $order->orderDetails()->create([
                        'menu_id' => null,
                        'package_id' => $package->id,
                        'quantity' => $qty,
                        'price' => $package->harga,
                        'subtotal' => $package->harga * $qty,
                    ]);
                }
            }

            foreach ($menus as $id => $qty) {
                if ($qty > 0) {
                    $menu = Menu::findOrFail($id);

                    $order->orderDetails()->create([
                        'menu_id' => $menu->id,
                        'package_id' => null,
                        'quantity' => $qty,
                        'price' => $menu->harga,
                        'subtotal' => $menu->harga * $qty,
                    ]);
                }
            }
        });

        return redirect('/pelanggan/dashboard')->with(
            'success',
            'Pesanan berhasil dikirim! Silakan tunggu konfirmasi dari Queenvi Catering.'
        );
    }

        public function pesananSaya()
    {
        abort_unless(auth()->user()->role === 'pelanggan', 403);

        $orders = Order::with([
            'eventType',
            'orderDetails.menu',
            'orderDetails.package',
            'payments'
        ])
        ->where('user_id', auth()->id())
        ->whereNotIn('status', ['selesai', 'dibatalkan', 'batal'])
        ->latest()
        ->get();

        $halaman = 'aktif';

        return view('pelanggan.riwayat-pesanan', compact('orders', 'halaman'));
    }

    public function index()
    {
        abort_unless(auth()->user()->role === 'pelanggan', 403);

        $orders = Order::with([
            'eventType',
            'orderDetails.menu',
            'orderDetails.package',
            'payments'
        ])
        ->where('user_id', auth()->id())
        ->whereIn('status', ['selesai', 'dibatalkan', 'batal'])
        ->latest()
        ->get();

        $halaman = 'riwayat';

        return view('pelanggan.riwayat-pesanan', compact('orders', 'halaman'));
    }

    public function cancel($id)
    {
        abort_unless(auth()->user()->role === 'pelanggan', 403);

        $order = Order::where('user_id', auth()->id())
            ->findOrFail($id);

        // Pesanan yang sudah selesai atau dibatalkan tidak bisa dibatalkan lagi
        if (in_array($order->status, ['selesai', 'dibatalkan', 'batal'])) {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan lagi.');
        }

        // Cek apakah karyawan sudah mulai bekerja
        $sudahMulai = $order->orderAssignments()
            ->whereIn('status', ['berlangsung', 'selesai'])
            ->exists();

        if ($sudahMulai) {
            return back()->with(
                'error',
                'Pesanan tidak dapat dibatalkan karena karyawan sudah mulai bekerja.'
            );
        }

        // Ubah status tanpa menghapus data pembayaran dan penugasan
        $order->update([
            'status' => 'dibatalkan',
        ]);

        return back()->with(
            'success',
            'Pesanan berhasil dibatalkan.'
        );
    }
}