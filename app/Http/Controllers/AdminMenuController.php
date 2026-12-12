<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMenuController extends Controller
{
    public function index()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $menus = Menu::with('category')->get();

        return view('admin.menu', compact('menus'));
    }

    public function create()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $categories = Category::all();

        return view('admin.menu-tambah', compact('categories'));
    }

    public function store(Request $request)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('menu', 'public');
        }

        Menu::create($validated);

        return redirect('/admin/menu')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $menu = Menu::findOrFail($id);
        $categories = Category::all();

        return view('admin.menu-edit', compact('menu', 'categories'));
    }

    public function update(Request $request, $id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('menu', 'public');
        }

        $menu->update($validated);

        return redirect('/admin/menu')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner']), 403);

        $menu = Menu::findOrFail($id);

        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $menu->delete();

        return redirect('/admin/menu')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
