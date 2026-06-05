<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Halaman utama laporan
    public function index()
    {
        return view('owner.reports.index');
    }
    
    // Laporan Penjualan (Barang Keluar)
    public function sales()
    {
        // Laporan per bulan dengan pagination
        $monthlySales = StockTransaction::where('type', 'out')
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('COUNT(*) as total_transactions')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->paginate(10);
        
        // Laporan per produk terlaris
        $topProducts = StockTransaction::where('type', 'out')
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as total_sold')
            )
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();
        
        // Laporan hari ini
        $todaySales = StockTransaction::where('type', 'out')
            ->whereDate('created_at', today())
            ->sum('quantity');
        
        // Laporan minggu ini
        $weeklySales = StockTransaction::where('type', 'out')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('quantity');
        
        // Laporan bulan ini
        $monthlySalesTotal = StockTransaction::where('type', 'out')
            ->whereMonth('created_at', now()->month)
            ->sum('quantity');
        
        // Transaksi terbaru
        $recentTransactions = StockTransaction::with('product', 'user')
            ->where('type', 'out')
            ->latest()
            ->limit(20)
            ->get();
        
        return view('owner.reports.sales', compact(
            'monthlySales', 'topProducts', 'todaySales', 
            'weeklySales', 'monthlySalesTotal', 'recentTransactions'
        ));
    }
    
    // Laporan Stok (Dengan Pagination)
    public function stock(Request $request)
    {
        // SEMUA produk yang stoknya menipis
        $lowStockProducts = Product::with('category', 'unit')
            ->whereColumn('stock', '<=', 'min_stock')
            ->get();
        
        // Stok habis
        $emptyStockProducts = Product::with('category', 'unit')
            ->where('stock', 0)
            ->get();
        
        // Total nilai stok
        $totalStockValue = Product::sum(DB::raw('stock * purchase_price'));
        
        // PAGINATION untuk produk (10 per halaman)
        $products = Product::with('category', 'unit')->paginate(10);
        
        // Laporan per kategori (tanpa pagination dulu, biar simple)
        $categories = Category::with('products')->get();
        $categoryReports = [];
        
        foreach ($categories as $category) {
            $totalStock = 0;
            $totalValue = 0;
            
            foreach ($category->products as $product) {
                $totalStock += $product->stock;
                $totalValue += $product->stock * $product->purchase_price;
            }
            
            $categoryReports[] = [
                'name' => $category->name,
                'total_products' => $category->products->count(),
                'total_stock' => $totalStock,
                'total_value' => $totalValue
            ];
        }
        
        return view('owner.reports.stock', compact(
            'lowStockProducts', 'emptyStockProducts', 'totalStockValue', 
            'products', 'categoryReports'
        ));
    }
    
    // Cetak Laporan Penjualan
    public function printSales()
    {
        $monthlySales = StockTransaction::where('type', 'out')
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('COUNT(*) as total_transactions')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();
        
        $topProducts = StockTransaction::where('type', 'out')
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();
        
        return view('owner.reports.print_sales', compact('monthlySales', 'topProducts'));
    }
    
    // Cetak Laporan Stok (DIPERBAIKI)
public function printStock()
{
    $products = Product::with('category', 'unit')->get();
    $totalStockValue = Product::sum(DB::raw('stock * purchase_price'));
    $totalSellingValue = Product::sum(DB::raw('stock * selling_price'));
    $lowStockProducts = Product::with('category', 'unit')
        ->whereColumn('stock', '<=', 'min_stock')
        ->get();
    $emptyStockProducts = Product::where('stock', 0)->get();
    
    return view('owner.reports.print_stock', compact(
        'products', 'totalStockValue', 'totalSellingValue', 
        'lowStockProducts', 'emptyStockProducts'
    ));
}
}