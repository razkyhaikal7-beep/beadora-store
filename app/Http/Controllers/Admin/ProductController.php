<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // 1. Tampilkan semua produk
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    // 2. Tampilkan form tambah produk
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // 3. Simpan produk ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_featured' => 'nullable|boolean',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        $data['is_featured'] = $request->has('is_featured'); // convert checkbox to boolean

        // Logic Upload Gambar
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    // (Nanti kita isi edit, update, destroy di step berikutnya)
    public function show($id) {}
    public function edit($id) {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }
    public function update(Request $request, $id) {
        // 1. Validasi input dari form edit
    $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|numeric|min:0',
        'stock'       => 'required|integer|min:0',
        'description' => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // 2. Cari produk berdasarkan ID
    $product = Product::findOrFail($id);

    // 3. Siapkan data dasar yang mau di-update
    $data = [
        'name'        => $request->name,
        'price'       => $request->price,
        'stock'       => $request->stock,
        'description' => $request->description,
    ];

    // 4. Cek apakah ada file gambar baru yang di-upload
    if ($request->hasFile('image')) {
        // Hapus gambar lama jika ada (opsional, biar storage nggak numpuk)
        if ($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image);
        }

        // Simpan gambar baru ke folder storage/app/public/products (atau sesuaikan foldernya)
        $imagePath = $request->file('image')->store('products', 'public');
        $data['image'] = $imagePath;
    }

    // 5. Update data ke database
    $product->update($data);

    // 6. Redirect kembali ke halaman kelola produk dengan pesan sukses
    return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }
    public function destroy($id) {}
}