<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    public function index()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $categories = Category::withCount('menus')->get();

        return view('admin.kategori', compact('categories'));
    }
    
    public function create()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        return view('admin.kategori-tambah');
    }

    public function store(Request $request)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('kategori', 'public');
        }

        Category::create($validated);

        return redirect('/admin/kategori')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

        public function edit($id)
    {
       abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $category = Category::findOrFail($id);

        return view('admin.kategori-edit', compact('category'));
    }

        public function update(Request $request, $id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('kategori', 'public');
        }

        $category->update($validated);

        return redirect('/admin/kategori')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

        public function destroy($id)
    {
       abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $category = Category::findOrFail($id);

        if ($category->menus()->exists()) {
            return redirect('/admin/kategori')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki menu.');
        }

        $category->delete();

        return redirect('/admin/kategori')
            ->with('success', 'Kategori berhasil dihapus.');
    }

}
