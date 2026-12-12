<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;

class OwnerEmployeeController extends Controller
{
    public function index()
    {
        abort_unless(
            in_array(auth()->user()->role, ['owner', 'pemilik_catering']),
            403
        );

        $daftarKaryawan = Karyawan::with(['user', 'jabatan'])
            ->latest()
            ->get();

        return view('owner.pemantauan-karyawan', compact('daftarKaryawan'));
    }
}
