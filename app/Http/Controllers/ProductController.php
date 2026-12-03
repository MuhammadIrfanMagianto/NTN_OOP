<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Katalog Customer (Web) & GET /api/products (API)
    public function index(Request $request)
    {
        $products = Product::latest()->get();

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json([
                'data' => $products,
            ], 200);
        }

        return view('products', compact('products'));
    }

    // Halaman Daftar Kelola Katalog (Khusus Admin)
    public function adminIndex()
    {
        $products = Product::latest()->get();

        return view('admin.products.index', compact('products'));
    }

    // Form Tambah Produk + Upload Gambar (Khusus Admin)
    public function create()
    {
        return view('admin.products.create');
    }

    // Proses Simpan Produk & Upload File ke Storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:100',
            'kategori'  => 'required|string|max:50',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'nullable|integer|min:0',
            'deskripsi' => 'required|string',
            'gambar'    => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'gambar.required' => 'Foto produk wajib diunggah.',
            'gambar.image'    => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes'    => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max'      => 'Ukuran gambar maksimal 2 MB (2048 KB).',
        ]);

        if ($request->hasFile('gambar')) {
            // Simpan file fisik ke storage/app/public/products
            // dan simpan path relatif (contoh: products/abc123.jpg) ke database
            $validated['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        $product = Product::create($validated);

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json([
                'message' => 'Produk dan gambar berhasil diunggah.',
                'data'    => $product,
            ], 201);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk baru berhasil ditambahkan ke katalog.');
    }

    // Detail Produk
    public function show(Request $request, int|string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
            }
            abort(404);
        }

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['data' => $product], 200);
        }

        return view('products.show', compact('product'));
    }

    // Form Edit Produk (Khusus Admin)
    public function edit(int|string $id)
    {
        $product = Product::findOrFail($id);

        return view('admin.products.edit', compact('product'));
    }

    // Proses Update Produk & Ganti File Gambar (Opsional)
    public function update(Request $request, int|string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
            }
            abort(404);
        }

        $validated = $request->validate([
            'nama'      => 'required|string|max:100',
            'kategori'  => 'required|string|max:50',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'nullable|integer|min:0',
            'deskripsi' => 'required|string',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max'   => 'Ukuran gambar maksimal 2 MB (2048 KB).',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika berasal dari folder storage (products/...)
            if ($product->gambar && str_starts_with($product->gambar, 'products/')) {
                Storage::disk('public')->delete($product->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('products', 'public');
        } else {
            unset($validated['gambar']);
        }

        $product->update($validated);

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json([
                'message' => 'Produk berhasil diperbarui.',
                'data'    => $product,
            ], 200);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Hapus Produk & File Fisik dari Storage
    public function destroy(Request $request, int|string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
            }
            abort(404);
        }

        if ($product->gambar && str_starts_with($product->gambar, 'products/')) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['message' => 'Produk dan gambar berhasil dihapus.'], 200);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
