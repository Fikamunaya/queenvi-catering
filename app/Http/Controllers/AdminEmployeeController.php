<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Jabatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class AdminEmployeeController extends Controller
{
    // Menampilkan daftar karyawan untuk Admin dan Owner
    public function index()
    {
        abort_unless(
            in_array(auth()->user()->role, [
                'admin',
                'owner',
                'pemilik_catering'
            ]),
            403
        );

        $karyawan = Karyawan::with(['user', 'jabatan'])
            ->latest()
            ->get();

        return view('admin.karyawan.index', compact('karyawan'));
    }

    // Form tambah karyawan khusus Admin
    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $jabatan = Jabatan::orderBy('nama_jabatan')->get();

        return view('admin.karyawan.create', compact('jabatan'));
    }

    // Menyimpan data karyawan sekaligus membuat akun login
    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
            'no_hp' => 'nullable|string|max:20',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
            'jabatan_id' => 'required|exists:jabatan,id',
            'no_rekening' => 'required|string|max:50',
            'gaji_pokok' => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {

            $user = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'no_hp' => $validated['no_hp'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $validated['alamat'],
                'role' => 'karyawan',
            ]);

            Karyawan::create([
                'user_id' => $user->id,
                'jabatan_id' => $validated['jabatan_id'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $validated['alamat'],
                'no_rekening' => $validated['no_rekening'],
                'gaji_pokok' => $validated['gaji_pokok'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'status_kerja' => 'aktif',
            ]);
        });

        return redirect('/admin/karyawan')
            ->with('success', 'Karyawan dan akun login berhasil ditambahkan!');
    }


    // Menampilkan detail karyawan
    public function show($id)
    {
        abort_unless(
            in_array(auth()->user()->role, ['admin', 'owner', 'pemilik_catering']),
            403
        );

        $item = Karyawan::with(['user', 'jabatan', 'penugasan', 'penggajian'])
            ->findOrFail($id);

        return view('admin.karyawan.show', compact('item'));
    }

    // Menampilkan form edit karyawan
    public function edit($id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $item = Karyawan::with('user')->findOrFail($id);
        $jabatan = Jabatan::orderBy('nama_jabatan')->get();

        return view('admin.karyawan.edit', compact('item', 'jabatan'));
    }

    // Memperbarui data karyawan
    public function update(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $item = Karyawan::with('user')->findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $item->user_id,
            'no_hp' => 'nullable|string|max:20',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
            'jabatan_id' => 'required|exists:jabatan,id',
            'no_rekening' => 'required|string|max:50',
            'gaji_pokok' => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
            'status_kerja' => 'required|in:aktif,nonaktif',
        ]);

        DB::transaction(function () use ($validated, $item) {
            $item->user->update([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $validated['alamat'],
            ]);

            $item->update([
                'jabatan_id' => $validated['jabatan_id'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $validated['alamat'],
                'no_rekening' => $validated['no_rekening'],
                'gaji_pokok' => $validated['gaji_pokok'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'status_kerja' => $validated['status_kerja'],
            ]);
        });

        return redirect('/admin/karyawan')
            ->with('success', 'Data karyawan berhasil diperbarui!');
    }

    // Menonaktifkan karyawan
    public function deactivate($id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $item = Karyawan::findOrFail($id);

        $item->update([
            'status_kerja' => 'nonaktif',
        ]);

        return redirect('/admin/karyawan')
            ->with('success', 'Karyawan berhasil dinonaktifkan!');
    }
}
