<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;

class KaryawanDashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'karyawan', 403);

        $karyawan = Karyawan::with('user', 'jabatan')
            ->where('user_id', auth()->id())
            ->first();

        abort_if(!$karyawan, 403, 'Data karyawan tidak ditemukan.');

        // Mengambil penugasan milik karyawan yang login
        $penugasan = $karyawan->penugasan()
            ->with('order')
            ->orderBy('tanggal_mulai')
            ->get();

        // Mengambil riwayat gaji karyawan
        $riwayatGaji = $karyawan->penggajian()
            ->orderByDesc('periode')
            ->get();

        // Menghitung jumlah tugas berdasarkan status
        $totalMenunggu = $penugasan
            ->where('status', 'menunggu')
            ->count();

        $totalBerlangsung = $penugasan
            ->where('status', 'berlangsung')
            ->count();

        $totalSelesai = $penugasan
            ->where('status', 'selesai')
            ->count();

        return view('karyawan.dashboard', compact(
            'karyawan',
            'penugasan',
            'riwayatGaji',
            'totalMenunggu',
            'totalBerlangsung',
            'totalSelesai'
        ));
    }

    public function updateStatus(\Illuminate\Http\Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'karyawan', 403);

        $request->validate([
            'status' => 'required|in:menunggu,berlangsung,selesai',
        ]);

        $karyawan = Karyawan::where('user_id', auth()->id())->firstOrFail();

        $penugasan = $karyawan->penugasan()->findOrFail($id);

        $penugasan->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('karyawan.dashboard')
            ->with('success', 'Status penugasan berhasil diperbarui.');
    }
}
