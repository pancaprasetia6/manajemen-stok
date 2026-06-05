<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function ownerDashboard()
    {
        // Total Barang Masuk (bulan ini)
        $totalBarangMasuk = StockTransaction::where('type', 'in')
            ->whereMonth('stock_transactions.created_at', now()->month)
            ->sum('quantity');
        
        // Total Barang Keluar (bulan ini)
        $totalBarangKeluar = StockTransaction::where('type', 'out')
            ->whereMonth('stock_transactions.created_at', now()->month)
            ->sum('quantity');
        
        // Ringkasan Stok (5 produk dengan stok paling sedikit)
        $ringkasanStok = Product::with('category')
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();
        
        // Laporan Penjualan Mingguan (total pendapatan)
        $penjualanMingguan = StockTransaction::where('stock_transactions.type', 'out')
            ->whereBetween('stock_transactions.created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->join('products', 'stock_transactions.product_id', '=', 'products.id')
            ->sum(DB::raw('stock_transactions.quantity * products.selling_price'));
        
        // Penjualan Tertinggi (produk terlaris bulan ini)
        $penjualanTertinggi = StockTransaction::where('stock_transactions.type', 'out')
            ->whereMonth('stock_transactions.created_at', now()->month)
            ->join('products', 'stock_transactions.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(stock_transactions.quantity) as total_terjual'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_terjual', 'desc')
            ->first();
        
        // Rata-rata harian penjualan bulan ini
        $totalHari = now()->daysInMonth;
        $rataRataHarian = $totalBarangKeluar / $totalHari;
        
        return view('owner.dashboard', compact(
            'totalBarangMasuk',
            'totalBarangKeluar',
            'ringkasanStok',
            'penjualanMingguan',
            'penjualanTertinggi',
            'rataRataHarian'
        ));
    }

    public function employeeDashboard()
    {
        $totalProducts = Product::count();
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')->count();
        
        $recentStockIn = StockTransaction::with('product')
            ->where('type', 'in')
            ->latest('stock_transactions.created_at')
            ->take(5)
            ->get();
            
        $recentStockOut = StockTransaction::with('product')
            ->where('type', 'out')
            ->latest('stock_transactions.created_at')
            ->take(5)
            ->get();

        return view('employee.dashboard', compact(
            'totalProducts', 'lowStockProducts', 
            'recentStockIn', 'recentStockOut'
        ));
    }
} 