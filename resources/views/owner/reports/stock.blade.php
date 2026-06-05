@extends('layouts.app')

@section('title', 'Laporan Stok')

@section('content')
<div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
            <p class="text-blue-600 text-sm">Total Produk</p>
            <p class="text-2xl font-bold text-blue-800">{{ number_format($products->total()) }}</p>
            <p class="text-xs text-blue-500">Jenis barang</p>
        </div>
        <div class="bg-red-50 rounded-lg p-4 border border-red-200">
            <p class="text-red-600 text-sm">Stok Menipis</p>
            <p class="text-2xl font-bold text-red-800">{{ number_format($lowStockProducts->count()) }}</p>
            <p class="text-xs text-red-500">Perlu restock</p>
        </div>
        <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
            <p class="text-yellow-600 text-sm">Stok Habis</p>
            <p class="text-2xl font-bold text-yellow-800">{{ number_format($emptyStockProducts->count()) }}</p>
            <p class="text-xs text-yellow-500">Stock = 0</p>
        </div>
        <div class="bg-green-50 rounded-lg p-4 border border-green-200">
            <p class="text-green-600 text-sm">Total Nilai Stok</p>
            <p class="text-2xl font-bold text-green-800">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</p>
            <p class="text-xs text-green-500">Modal</p>
        </div>
    </div>
    
    <!-- Stok Menipis Alert -->
    @if($lowStockProducts->count() > 0)
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <h3 class="text-red-800 font-semibold mb-3">⚠️ Peringatan Stok Menipis</h3>
        <div class="grid grid-cols-1 md:grid-cols-6 gap-2 max-h-60 overflow-y-auto">
            @foreach($lowStockProducts as $product)
            <div class="bg-white rounded p-3 border border-red-200">
                <p class="font-semibold text-gray-800 text-sm">{{ $product->name }}</p>
                <p class="text-sm text-gray-600">Stok: <span class="font-bold text-red-600">{{ number_format($product->stock) }}</span> / Min: {{ number_format($product->min_stock) }}</p>
                <p class="text-xs text-gray-500">{{ $product->category->name ?? '-' }} | {{ $product->unit->name ?? '-' }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    
    <!-- Laporan Per Kategori -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Laporan Stok Per Kategori</h2>
            <a href="{{ route('owner.reports.print-stock') }}" target="_blank" class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded text-sm transition">
                🖨️ Cetak Laporan Stok
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai Stok</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($categoryReports as $report)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $report['name'] }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ number_format($report['total_products']) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ number_format($report['total_stock']) }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-green-600">Rp {{ number_format($report['total_value'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Detail Semua Produk (Dengan Pagination) -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-xl font-semibold text-gray-800">Detail Stok Semua Produk</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Min Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga Beli</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga Jual</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $product->code }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $product->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $product->category->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm font-bold">{{ number_format($product->stock) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ number_format($product->min_stock) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @if($product->stock <= 0)
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Habis</span>
                            @elseif($product->stock <= $product->min_stock)
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Menipis</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aman</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- PAGINATION -->
        <div class="px-6 py-3 border-t border-gray-200 bg-gray-50">
            {{ $products->links() }}
        </div>
        
        <!-- Info Pagination -->
        <div class="px-6 py-2 text-sm text-gray-500 border-t border-gray-100">
            Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk
        </div>
    </div>
</div>
@endsection