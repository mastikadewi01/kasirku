<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->has('kategori_id') && $request->kategori_id != '') {
            $query->where('kategori_id', $request->kategori_id);
        }

        $products = $query->orderBy('sku', 'asc')->paginate(10);
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'sku' => 'required|string|max:50|unique:products,sku',
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:categories,id',
            'harga' => 'required|numeric|gt:0',
            'stok' => 'required|integer|gte:0',
        ], [
            'sku.unique' => 'SKU sudah terdaftar di sistem.',
            'harga.gt' => 'Harga harus lebih besar dari 0.',
            'stok.gte' => 'Stok tidak boleh negatif.',
        ]);

        Product::create([
            'sku' => strtoupper($request->sku),
            'nama_produk' => $request->nama_produk,
            'kategori_id' => $request->kategori_id,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:categories,id',
            'harga' => 'required|numeric|gt:0',
            'stok' => 'required|integer|gte:0',
        ], [
            'sku.unique' => 'SKU sudah terdaftar di sistem.',
            'harga.gt' => 'Harga harus lebih besar dari 0.',
            'stok.gte' => 'Stok tidak boleh negatif.',
        ]);

        $product->update([
            'sku' => strtoupper($request->sku),
            'nama_produk' => $request->nama_produk,
            'kategori_id' => $request->kategori_id,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    
    public function destroy(Product $product)
    {
        if ($product->transactionDetails()->count() > 0) {
            return redirect()->route('admin.products.index')->with('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
