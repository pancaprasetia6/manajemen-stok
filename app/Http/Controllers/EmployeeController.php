<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $totalStockIn = StockTransaction::where('type', 'in')
            ->whereMonth('created_at', now()->month)
            ->sum('quantity');
            
        $totalStockOut = StockTransaction::where('type', 'out')
            ->whereMonth('created_at', now()->month)
            ->sum('quantity');
            
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')->count();
        $totalProducts = Product::count();
        
        // Pagination untuk transaksi terbaru (10 per halaman)
        $recentTransactions = StockTransaction::with('product')
            ->latest()
            ->paginate(10);
            
        return view('employee.dashboard', compact(
            'totalStockIn', 'totalStockOut', 'lowStockProducts', 
            'totalProducts', 'recentTransactions'
        ));
    }
    
    // Barang Masuk Form
    public function stockInForm()
    {
        $products = Product::with('unit')->get();
        return view('employee.stock_in', compact('products'));
    }
    
    public function stockIn(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string'
        ]);
        
        $product = Product::findOrFail($request->product_id);
        $product->updateStock(
            $request->quantity,
            'in',
            Auth::id(),
            $request->description
        );
        
        return redirect()->route('employee.stock.in')->with('success', 'Barang masuk berhasil ditambahkan');
    }
    
    // Barang Keluar Form
    public function stockOutForm()
    {
        $products = Product::with('unit')->get();
        return view('employee.stock_out', compact('products'));
    }
    
    public function stockOut(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string'
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi! Stok tersisa: ' . $product->stock);
        }
        
        $product->updateStock(
            $request->quantity,
            'out',
            Auth::id(),
            $request->description
        );
        
        return redirect()->route('employee.stock.out')->with('success', 'Barang keluar berhasil diproses');
    }
    
    // Laporan (DENGAN PAGINATION)
public function report(Request $request)
{
    // Laporan per bulan
    $monthlyReport = StockTransaction::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as total_in'),
            DB::raw('SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as total_out')
        )
        ->groupBy('year', 'month')
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->paginate(10);
    
    // Laporan hari ini
    $todayIn = StockTransaction::where('type', 'in')
        ->whereDate('created_at', today())
        ->sum('quantity');
        
    $todayOut = StockTransaction::where('type', 'out')
        ->whereDate('created_at', today())
        ->sum('quantity');
    
    // Stok menipis
    $lowStock = Product::whereColumn('stock', '<=', 'min_stock')->get();
    
    // Laporan per produk dengan PAGINATION
    $productReport = StockTransaction::with('product')
        ->select(
            'product_id',
            DB::raw('SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as total_in'),
            DB::raw('SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as total_out')
        )
        ->groupBy('product_id')
        ->paginate(10);
    
    return view('employee.report', compact(
        'monthlyReport', 'todayIn', 'todayOut', 'lowStock', 'productReport'
    ));
}
    
    public function printReport()
    {
        $transactions = StockTransaction::with('product', 'user')
            ->whereMonth('created_at', now()->month)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('employee.print_report', compact('transactions'));
    }
    
    // Data Barang (Dengan Pencarian, Filter, Sorting, dan Pagination)
    public function products(Request $request)
    {
        $query = Product::with('category', 'unit');
        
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
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        
        // Validasi sorting yang aman
        $allowedSorts = ['name', 'code', 'stock', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('name', 'asc');
        }
        
        // Pagination 10 per halaman
        $products = $query->paginate(10)->withQueryString();
        
        // Untuk filter dropdown
        $categories = Category::all();
        
        return view('employee.products', compact('products', 'categories'));
    }
    
    // Update Stok Ajax
    public function updateStockAjax(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'new_stock' => 'required|integer|min:0'
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = abs($request->new_stock - $product->stock);
        $type = $request->new_stock > $product->stock ? 'in' : 'out';
        
        $product->updateStock(
            $quantity,
            $type,
            Auth::id(),
            'Update stok manual oleh ' . Auth::user()->name
        );

        return response()->json(['success' => true, 'new_stock' => $product->fresh()->stock]);
    }
}