<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Package;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $packages = Package::all();

        return view('pelanggan.dashboard', compact(
            'categories',
            'packages'
        ));
    }

    public function show($id)
    {
        $category = Category::with('menus')->findOrFail($id);

        return view('pelanggan.menus', compact('category'));
    }
}
