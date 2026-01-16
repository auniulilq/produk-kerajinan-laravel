<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
  public function index(Request $request)
{
    // 1. Ambil input pencarian
    $search = $request->query('search');

    // 2. Query dengan filter dan pagination
    $categories = \App\Models\Category::when($search, function($query) use ($search) {
            $query->where('name', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(5); // Untuk kategori biasanya 10 data per halaman sudah cukup

    return view('admin.category.index', compact('categories'));
}
public function create()
{
    // Mengarahkan ke file resources/views/admin/category/create.blade.php
    return view('admin.category.create');
}
public function store(Request $request)
{
    // 1. Validasi
    $request->validate([
        'name' => 'required|min:3',
    ]);

    // 2. Simpan ke Database
    \App\Models\Category::create([
        'name' => $request->name,
        'slug' => \Str::slug($request->name), // Penting untuk URL yang rapi
    ]);

    // 3. Redirect ke halaman index dengan pesan sukses
    return redirect()->route('categories.index')->with('success', 'Kategori berhasil disimpan!');
}
// 1. Menampilkan form edit dengan data kategori lama
public function edit($id)
{
    $category = \App\Models\Category::findOrFail($id);
    return view('admin.category.edit', compact('category'));
}

// 2. Memproses perubahan data ke database
public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    $category = \App\Models\Category::findOrFail($id);
    $category->update([
        'name' => $request->name,
        'slug' => \Illuminate\Support\Str::slug($request->name),
    ]);

    return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
}
public function destroy($id)
{
    // Mencari data kategori berdasarkan ID
    $category = \App\Models\Category::findOrFail($id);

    // Proses hapus data
    $category->delete();

    // Kembali ke halaman index dengan pesan sukses
    return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
}
}
