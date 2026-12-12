<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class AdminPackageController extends Controller
{
    public function index()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $packages = Package::all();

        return view('admin.paket', compact('packages'));
    }

    public function create()
    {
       abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        return view('admin.paket-tambah');
    }

    public function store(Request $request)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('paket', 'public');
        }

        Package::create($validated);

        return redirect('/admin/paket')
            ->with('success', 'Paket berhasil ditambahkan.');
    }
    
    public function edit($id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $package = Package::findOrFail($id);

        return view('admin.paket-edit', compact('package'));
    }

    public function update(Request $request, $id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $package = Package::findOrFail($id);

        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('paket', 'public');
        }

        $package->update($validated);

        return redirect('/admin/paket')
            ->with('success', 'Paket berhasil diperbarui.');
    }

        public function destroy($id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);
        
        $package = Package::findOrFail($id);

        $package->delete();

        return redirect('/admin/paket')
            ->with('success', 'Paket berhasil dihapus.');
    }

}
