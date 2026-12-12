<?php

namespace App\Http\Controllers;

use App\Models\Penggajian;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class AdminPenggajianController extends Controller
{
    // Memeriksa hak akses Owner
    private function pastikanOwner()
    {
        abort_unless(
            in_array(auth()->user()->role, ['owner', 'pemilik_catering']),
            403
        );
    }

    // Menampilkan data penggajian
    public function index()
    {
        $role = auth()->user()->role;

        abort_unless(
            in_array($role, ['admin', 'owner', 'pemilik_catering']),
            403
        );

        // Data yang dibatalkan tidak ditampilkan di riwayat aktif
        $penggajian = Penggajian::with([
            'karyawan.user',
            'karyawan.jabatan',
        ])
        ->where('status', '!=', 'dibatalkan')
        ->latest()
        ->get();

        $karyawan = collect();

        if (in_array($role, ['owner', 'pemilik_catering'])) {
            $karyawan = Karyawan::with('user', 'jabatan')
                ->where('status_kerja', 'aktif')
                ->get();
        }

        return view('penggajian.index', compact(
            'penggajian',
            'karyawan'
        ));
    }

    // Menambahkan data penggajian
    public function store(Request $request)
    {
        $this->pastikanOwner();

        $validated = $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'periode' => 'required|date',
            'tunjangan' => 'nullable|numeric|min:0',
            'potongan' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        $karyawan = Karyawan::where('status_kerja', 'aktif')
            ->findOrFail($validated['karyawan_id']);

        // Cek penggajian ganda pada bulan dan tahun yang sama
        $sudahAda = Penggajian::where('karyawan_id', $karyawan->id)
            ->whereYear('periode', date('Y', strtotime($validated['periode'])))
            ->whereMonth('periode', date('m', strtotime($validated['periode'])))
            ->where('status', '!=', 'dibatalkan')
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'karyawan_id' => 'Karyawan ini sudah memiliki data gaji untuk periode tersebut.',
            ]);
        }

        $gajiPokok = (float) $karyawan->gaji_pokok;
        $tunjangan = (float) ($validated['tunjangan'] ?? 0);
        $potongan = (float) ($validated['potongan'] ?? 0);

        $totalGaji = $gajiPokok + $tunjangan - $potongan;

        if ($totalGaji < 0) {
            return back()->withInput()->withErrors([
                'potongan' => 'Potongan tidak boleh melebihi total gaji.',
            ]);
        }

        Penggajian::create([
            'karyawan_id' => $karyawan->id,
            'periode' => $validated['periode'],
            'gaji_pokok' => $gajiPokok,
            'tunjangan' => $tunjangan,
            'potongan' => $potongan,
            'total_gaji' => $totalGaji,
            'status' => 'belum_dibayar',
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return back()->with('success', 'Data penggajian berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $this->pastikanOwner();

        $gaji = Penggajian::with('karyawan')->findOrFail($id);

        abort_unless($gaji->status === 'belum_dibayar', 403);

        $karyawan = Karyawan::with('user', 'jabatan')
            ->where('status_kerja', 'aktif')
            ->get();

        return view('penggajian.edit', compact('gaji', 'karyawan'));
    }

    // Memperbarui data penggajian
    public function update(Request $request, $id)
    {
        $this->pastikanOwner();

        $gaji = Penggajian::findOrFail($id);

        abort_unless($gaji->status === 'belum_dibayar', 403);

        $validated = $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'periode' => 'required|date',
            'tunjangan' => 'nullable|numeric|min:0',
            'potongan' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        $karyawan = Karyawan::where('status_kerja', 'aktif')
            ->findOrFail($validated['karyawan_id']);

        // Cek duplikasi, kecuali data yang sedang diedit
        $sudahAda = Penggajian::where('karyawan_id', $karyawan->id)
            ->whereYear('periode', date('Y', strtotime($validated['periode'])))
            ->whereMonth('periode', date('m', strtotime($validated['periode'])))
            ->where('status', '!=', 'dibatalkan')
            ->where('id', '!=', $gaji->id)
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'karyawan_id' => 'Karyawan ini sudah memiliki data gaji untuk periode tersebut.',
            ]);
        }

        $gajiPokok = (float) $karyawan->gaji_pokok;
        $tunjangan = (float) ($validated['tunjangan'] ?? 0);
        $potongan = (float) ($validated['potongan'] ?? 0);

        $totalGaji = $gajiPokok + $tunjangan - $potongan;

        if ($totalGaji < 0) {
            return back()->withInput()->withErrors([
                'potongan' => 'Potongan tidak boleh melebihi total gaji.',
            ]);
        }

        $gaji->update([
            'karyawan_id' => $karyawan->id,
            'periode' => $validated['periode'],
            'gaji_pokok' => $gajiPokok,
            'tunjangan' => $tunjangan,
            'potongan' => $potongan,
            'total_gaji' => $totalGaji,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('owner.penggajian')
            ->with('success', 'Data penggajian berhasil diperbarui.');
    }

    // Membatalkan data penggajian
    public function batalkan($id)
    {
        $this->pastikanOwner();

        $gaji = Penggajian::findOrFail($id);

        if ($gaji->status !== 'belum_dibayar') {
            return back()->with(
                'error',
                'Hanya penggajian yang belum dibayar yang dapat dibatalkan.'
            );
        }

        $gaji->update([
            'status' => 'dibatalkan',
        ]);

        return back()->with(
            'success',
            'Data penggajian berhasil dibatalkan.'
        );
    }

    // Mencatat pembayaran gaji
    public function bayar($id)
    {
        $this->pastikanOwner();

        $gaji = Penggajian::findOrFail($id);

        if ($gaji->status !== 'belum_dibayar') {
            return back()->with(
                'error',
                'Gaji ini sudah dibayar atau sudah diproses.'
            );
        }

        $gaji->update([
            'status' => 'dibayar',
            'tanggal_bayar' => now(),
        ]);

        return back()->with(
            'success',
            'Pembayaran gaji berhasil dicatat.'
        );
    }
}