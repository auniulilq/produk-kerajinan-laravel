<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
{
    // Pencarian katalog berdasarkan nama produk, deskripsi, atau kategori
    $search = $request->query('search');

    $products = \App\Models\Product::with('category')
        ->when($search, function($query) use ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            })
            ->orWhereHas('category', function($qc) use ($search) {
                $qc->where('name', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(8);

    return view('user.index', compact('products'));
}

public function show($slug)
{
    // Menampilkan detail satu produk berdasarkan slug
    $product = \App\Models\Product::where('slug', $slug)->firstOrFail();
    return view('user.show', compact('product'));
}

}
