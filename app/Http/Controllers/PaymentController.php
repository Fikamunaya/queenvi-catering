<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function create($id)
    {
        abort_unless(auth()->user()->role === 'pelanggan', 403);

        $order = Order::with('payments')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        abort_unless($order->status === 'dikonfirmasi', 403);

        $totalDibayar = $order->payments
            ->where('status_pembayaran', 'terverifikasi')
            ->sum('jumlah_bayar');

        $sisaPembayaran = $order->total_harga - $totalDibayar;

        return view('pelanggan.pembayaran', compact(
            'order',
            'totalDibayar',
            'sisaPembayaran'
        ));
    }

    public function store(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'pelanggan', 403);

        $order = Order::with('payments')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        if ($order->status !== 'dikonfirmasi') {
            return back()->with('error', 'Pesanan belum dikonfirmasi.');
        }

        $totalDibayar = $order->payments
            ->where('status_pembayaran', 'terverifikasi')
            ->sum('jumlah_bayar');

        $sisaPembayaran = $order->total_harga - $totalDibayar;

        if ($sisaPembayaran <= 0) {
            return redirect('/pelanggan/pesanan-saya')
                ->with('error', 'Pesanan sudah lunas.');
        }


        if ($order->payments->contains('status_pembayaran', 'menunggu')) {
            return back()->with('error', 'Masih ada pembayaran yang menunggu verifikasi.');
        }

        $validated = $request->validate([
            'jenis_pembayaran' => 'required|in:dp,pelunasan,lunas',
            'metode_bayar' => 'required|in:Transfer Bank,QRIS,Tunai',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $jenis = $validated['jenis_pembayaran'];

        if ($totalDibayar <= 0 && $jenis === 'pelunasan') {
            return back()->with('error', 'Bayar DP terlebih dahulu.');
        }

        if ($totalDibayar > 0 && $jenis !== 'pelunasan') {
            return back()->with('error', 'Pembayaran berikutnya harus berupa pelunasan.');
        }


        if ($jenis === 'dp') {
            $jumlahBayar = round($order->total_harga * 0.5, 2);
        } else {
            $jumlahBayar = $sisaPembayaran;
        }

        $bukti = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        Payment::create([
            'order_id' => $order->id,
            'jenis_pembayaran' => $jenis,
            'metode_bayar' => $validated['metode_bayar'],
            'jumlah_bayar' => $jumlahBayar,
            'bukti_pembayaran' => $bukti,
            'status_pembayaran' => 'menunggu',
        ]);

        return redirect('/pelanggan/pesanan-saya')->with(
            'success',
            'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.'
        );
    }
}