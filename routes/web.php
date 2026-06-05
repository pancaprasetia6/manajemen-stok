<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route Login & Logout
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes yang membutuhkan autentikasi
Route::middleware(['auth'])->group(function () {
    
    // ==================== PROFILE ROUTES (Semua User) ====================
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::put('/photo', [ProfileController::class, 'updatePhoto'])->name('update-photo');
        Route::delete('/photo', [ProfileController::class, 'deletePhoto'])->name('delete-photo');
        Route::put('/change-password', [ProfileController::class, 'changePassword'])->name('change-password');
    });
    
    // ==================== OWNER ROUTES ====================
    Route::middleware(['role:owner'])->prefix('owner')->name('owner.')->group(function () {
        
        // Dashboard Owner
        Route::get('/dashboard', [DashboardController::class, 'ownerDashboard'])->name('dashboard');
        
        // Manajemen Produk/Barang
        Route::resource('products', ProductController::class);
        
        // Manajemen Kategori
        Route::resource('categories', CategoryController::class);
        
        // Manajemen Satuan
        Route::resource('units', UnitController::class);
        
        // Manajemen Karyawan (User)
        Route::resource('employees', UserController::class);
        
        // ==================== LAPORAN OWNER ====================
        Route::prefix('reports')->name('reports.')->group(function () {
            // Halaman utama laporan
            Route::get('/', [ReportController::class, 'index'])->name('index');
            
            // Laporan Penjualan
            Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
            Route::get('/sales/print', [ReportController::class, 'printSales'])->name('print-sales');
            
            // Laporan Stok
            Route::get('/stock', [ReportController::class, 'stock'])->name('stock');
            Route::get('/stock/print', [ReportController::class, 'printStock'])->name('print-stock');
        });
    });
    
    // ==================== EMPLOYEE ROUTES ====================
    Route::middleware(['role:employee'])->prefix('employee')->name('employee.')->group(function () {
        
        // Dashboard Karyawan
        Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('dashboard');
        
        // ==================== PERSEDIAAN BARANG ====================
        // Barang Masuk
        Route::get('/stock-in', [EmployeeController::class, 'stockInForm'])->name('stock.in');
        Route::post('/stock-in', [EmployeeController::class, 'stockIn'])->name('stock.in.store');
        
        // Barang Keluar
        Route::get('/stock-out', [EmployeeController::class, 'stockOutForm'])->name('stock.out');
        Route::post('/stock-out', [EmployeeController::class, 'stockOut'])->name('stock.out.store');
        
        // Update Stok via AJAX (Bonus)
        Route::put('/stock/update', [EmployeeController::class, 'updateStockAjax'])->name('stock.update.ajax');
        
        // Data Barang (Lihat Persediaan)
        Route::get('/products', [EmployeeController::class, 'products'])->name('products');
        
        // ==================== LAPORAN KARYAWAN ====================
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [EmployeeController::class, 'report'])->name('index');
            Route::get('/print', [EmployeeController::class, 'printReport'])->name('print');
        });
    });
});