<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Karyawan;
use App\Models\OrderAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminAssignmentController extends Controller
{
    // Memeriksa hak akses Admin dan Owner
    private function authorizeAccess()
    {
        abort_unless(
            in_array(auth()->user()->role, [
                'admin',
                'owner',
                'pemilik_catering'
            ]),
            403
        );
    }

    // Menampilkan daftar penugasan
    public function index()
    {
        $this->authorizeAccess();

        $semuaPenugasan = OrderAssignment::with([
            'order',
            'karyawan.user',
            'karyawan.jabatan'
        ])
        ->latest()
        ->get();

        // Kelompokkan berdasarkan pesanan, lalu kelompok tugas
        $penugasan = $semuaPenugasan
        ->groupBy('order_id')
        ->map(function ($items) {
            return $items->groupBy(function ($item) {
                return $item->karyawan?->jabatan?->id
                    ?? 'tanpa-jabatan-' . $item->id;
            });
        });

        $totalPenugasan = $semuaPenugasan->count();
        $totalMenunggu = $semuaPenugasan->where('status', 'menunggu')->count();
        $totalSelesai = $semuaPenugasan->where('status', 'selesai')->count();

        return view('admin.penugasan.index', compact(
            'penugasan',
            'totalPenugasan',
            'totalMenunggu',
            'totalSelesai'
        ));
    }

    // Menampilkan form tambah penugasan
    public function create()
    {
        $this->authorizeAccess();

        $pesanan = Order::latest()->get();

        $karyawan = Karyawan::with(['user', 'jabatan'])
            ->where('status_kerja', 'aktif')
            ->get();

        return view('admin.penugasan.create', compact(
            'pesanan',
            'karyawan'
        ));
    }

        // Menyimpan penugasan
    public function store(Request $request)
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',

            'kelompok' => 'required|array|min:1',

            'kelompok.*.jabatan_id' => 'required|exists:jabatan,id',

            'kelompok.*.anggota' => 'required|array|min:1',

            'kelompok.*.anggota.*.karyawan_id' =>
                'required|integer|distinct|exists:karyawan,id',

            'kelompok.*.anggota.*.tugas' =>
                'required|string|max:255',

            'kelompok.*.anggota.*.tanggal_mulai' =>
                'nullable|date',

            'kelompok.*.anggota.*.tanggal_selesai' =>
                'nullable|date',

            'kelompok.*.anggota.*.catatan' =>
                'nullable|string',
        ]);

        // Periksa setiap karyawan dan detail tugasnya.
        foreach ($validated['kelompok'] as $kelompok) {
            foreach ($kelompok['anggota'] as $anggota) {

                $karyawan = Karyawan::where('id', $anggota['karyawan_id'])
                    ->where('status_kerja', 'aktif')
                    ->where('jabatan_id', $kelompok['jabatan_id'])
                    ->exists();

                if (!$karyawan) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'kelompok' =>
                                'Pastikan karyawan berstatus aktif dan sesuai dengan jabatannya.'
                        ]);
                }

                // Pastikan tanggal selesai tidak mendahului tanggal mulai.
                if (
                    !empty($anggota['tanggal_mulai']) &&
                    !empty($anggota['tanggal_selesai']) &&
                    strtotime($anggota['tanggal_selesai']) <
                    strtotime($anggota['tanggal_mulai'])
                ) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'kelompok' =>
                                'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.'
                        ]);
                }
            }
        }

        DB::transaction(function () use ($validated) {

            foreach ($validated['kelompok'] as $kelompok) {

                // Satu kelompok UUID untuk karyawan dengan jabatan yang sama.
                $kelompokUuid = (string) Str::uuid();

                foreach ($kelompok['anggota'] as $anggota) {

                    OrderAssignment::create([
                        'order_id' => $validated['order_id'],
                        'kelompok_uuid' => $kelompokUuid,
                        'karyawan_id' => $anggota['karyawan_id'],
                        'tugas' => $anggota['tugas'],
                        'status' => 'menunggu',
                        'tanggal_mulai' =>
                            $anggota['tanggal_mulai'] ?? null,
                        'tanggal_selesai' =>
                            $anggota['tanggal_selesai'] ?? null,
                        'catatan' =>
                            $anggota['catatan'] ?? null,
                    ]);
                }
            }
        });

        return redirect('/admin/penugasan')
            ->with('success', 'Semua penugasan berhasil ditambahkan!');
    }

        // Menampilkan form edit penugasan
    public function edit($id)
    {
        $this->authorizeAccess();

        $penugasan = OrderAssignment::findOrFail($id);

        $pesanan = Order::latest()->get();

        $karyawan = Karyawan::with(['user', 'jabatan'])
            ->where('status_kerja', 'aktif')
            ->orWhere('id', $penugasan->karyawan_id)
            ->get();

        return view('admin.penugasan.edit', compact(
            'penugasan',
            'pesanan',
            'karyawan'
        ));
    }

    // Memperbarui penugasan
    public function update(Request $request, $id)
    {
        $this->authorizeAccess();

        $penugasan = OrderAssignment::findOrFail($id);

        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'karyawan_id' => 'required|exists:karyawan,id',
            'tugas' => 'required|string|max:255',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'catatan' => 'nullable|string',
        ]);

        $karyawan = Karyawan::findOrFail($validated['karyawan_id']);

        if ($karyawan->status_kerja !== 'aktif') {
            return back()
                ->withInput()
                ->withErrors([
                    'karyawan_id' => 'Karyawan tersebut sudah nonaktif.'
                ]);
        }

        $penugasan->update($validated);

        return redirect('/admin/penugasan')
            ->with('success', 'Penugasan berhasil diperbarui!');
    }
}
