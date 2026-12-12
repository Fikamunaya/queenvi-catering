<?php

namespace App\Http\Controllers;

use App\Models\Order;

class AdminOrderController extends Controller
{
    public function index()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $orders = Order::with([
            'user',
            'eventType',
            'orderDetails.menu',
            'orderDetails.package',
            'payments'
        ])
        ->latest()
        ->get();

        return view('admin.pesanan', compact('orders'));
    }

    public function konfirmasi($id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $order = Order::findOrFail($id);

        if ($order->status !== 'menunggu') {
            return back()->with(
                'error',
                'Pesanan ini tidak dapat dikonfirmasi.'
            );
        }

        $order->update([
            'status' => 'dikonfirmasi'
        ]);

        return back()->with(
            'success',
            'Pesanan berhasil dikonfirmasi. Pelanggan sekarang dapat melanjutkan pembayaran.'
        );
    }

    public function selesai($id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $order = Order::findOrFail($id);

        if ($order->status !== 'dikonfirmasi') {
            return back()->with(
                'error',
                'Pesanan belum dapat diselesaikan.'
            );
        }

        $totalDibayar = $order->payments
            ->where('status_pembayaran', 'terverifikasi')
            ->sum('jumlah_bayar');

        if ($totalDibayar < $order->total_harga) {
            return back()->with(
                'error',
                'Pesanan belum lunas.'
            );
        }

        $order->update([
            'status' => 'selesai'
        ]);

        return back()->with(
            'success',
            'Pesanan berhasil diselesaikan dan masuk ke riwayat pelanggan.'
        );
    }
}

