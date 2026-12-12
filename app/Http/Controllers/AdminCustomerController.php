<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminCustomerController extends Controller
{
    public function index()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $pelanggan = User::where('role', 'pelanggan')
            ->latest()
            ->get();

        return view('admin.pelanggan', compact('pelanggan'));
    }
}