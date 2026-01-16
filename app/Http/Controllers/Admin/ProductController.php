<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category; // Pastikan ini di-import
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // 1. Menampilkan Semua Data Produk
    public function index(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category_id');

        $products = Product::with('category')
            ->when($search, function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($categoryId, function($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(5)
            ->appends($request->query());

        $categories = Category::all();

        return view('admin.product.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    // 2. Form Tambah Produk
    public function create()
    {
        $categories = Category::all();
        return view('admin.product.create', compact('categories'));
    }

    // 3. Simpan Produk Baru
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'category_id' => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'image'       => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->hashName();
            $image->move(public_path('storage/products'), $imageName);
            $relativePath = 'products/' . $imageName;

            $slug = Str::slug($request->name);
            if (Product::where('slug', $slug)->exists()) {
                $slug .= '-' . time();
            }

            Product::create([
                'name'        => $request->name,
                'slug'        => $slug,
                'category_id' => $request->category_id,
                'price'       => $request->price,
                'stock'       => $request->stock,
                'description' => $request->description,
                'image'       => $relativePath,
            ]);

            return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
        }

        return back()->with('error', 'Gagal mengupload gambar');
    }

    // 4. Form Edit Produk (SUDAH DIPERBAIKI)
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    // 5. Update Data Produk (Hanya ada SATU fungsi update)
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required',
            'category_id' => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $imagePath = $product->image;

        if ($request->hasFile('image')) {
            // Hapus foto lama
            if ($product->image && file_exists(public_path('storage/' . $product->image))) {
                unlink(public_path('storage/' . $product->image));
            }

            $image = $request->file('image');
            $newName = time() . '_' . $image->hashName();
            $image->move(public_path('storage/products'), $newName);
            $imagePath = 'products/' . $newName;
        }

        $slug = $product->slug;
        if ($product->name !== $request->name) {
            $slug = Str::slug($request->name);
            if (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug .= '-' . time();
            }
        }

        $product->update([
            'name'        => $request->name,
            'slug'        => $slug,
            'category_id' => $request->category_id,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'description' => $request->description,
            'image'       => $imagePath,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    // 6. Hapus Produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        if ($product->image && file_exists(public_path('storage/' . $product->image))) {
            unlink(public_path('storage/' . $product->image));
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Data produk berhasil dihapus!');
    }
}