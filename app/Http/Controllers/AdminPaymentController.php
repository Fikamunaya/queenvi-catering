<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class AdminPaymentController extends Controller
{
    public function index()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $payments = Payment::with([
            'order.user',
            'order.eventType',
        ])->latest()->get();

        return view('admin.pembayaran', compact('payments'));
    }

    public function verifikasi($id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $payment = Payment::findOrFail($id);

        if ($payment->status_pembayaran !== 'menunggu') {
            return back()->with(
                'error',
                'Pembayaran ini sudah diproses.'
            );
        }

        $payment->update([
            'status_pembayaran' => 'terverifikasi',
            'tanggal_pembayaran' => now(),
        ]);

        return back()->with(
            'success',
            'Pembayaran berhasil diverifikasi.'
        );
    }

    public function tolak($id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $payment = Payment::findOrFail($id);

        if ($payment->status_pembayaran !== 'menunggu') {
            return back()->with(
                'error',
                'Pembayaran ini sudah diproses.'
            );
        }

        $payment->update([
            'status_pembayaran' => 'ditolak',
        ]);

        return back()->with(
            'success',
            'Pembayaran berhasil ditolak.'
        );
    }
}
