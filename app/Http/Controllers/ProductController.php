<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'unit']);
        
        // Fitur pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }
        
        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        // Pagination (10 data per halaman)
        $products = $query->paginate(10)->withQueryString();
        
        // Untuk filter dropdown
        $categories = Category::all();
        
        return view('owner.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $units = Unit::all();
        return view('owner.products.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:products',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'initial_stock' => 'required|integer|min:0'
        ]);

        $productData = $request->except(['initial_stock', '_token']);
        $productData['stock'] = 0;
        $product = Product::create($productData);
        
        if ($request->initial_stock > 0) {
            $product->updateStock($request->initial_stock, 'in', auth()->id(), 'Stok awal');
        }

        return redirect()->route('owner.products.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $units = Unit::all();
        return view('owner.products.edit', compact('product', 'categories', 'units'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:products,code,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0'
        ]);

        $product->update($request->all());
        return redirect()->route('owner.products.index')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy(Product $product)
    {
        if ($product->stockTransactions()->count() > 0) {
            return redirect()->route('owner.products.index')->with('error', 'Tidak dapat menghapus barang yang sudah memiliki transaksi stok');
        }
        
        if ($product->stock > 0) {
            return redirect()->route('owner.products.index')->with('error', 'Tidak dapat menghapus barang yang masih memiliki stok');
        }
        
        $product->delete();
        return redirect()->route('owner.products.index')->with('success', 'Barang berhasil dihapus');
    }
}