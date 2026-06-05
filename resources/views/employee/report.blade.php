@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="space-y-6">
    <!-- Summary Hari Ini -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gradient-to-r from-green-400 to-green-600 rounded-lg shadow p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Barang Masuk Hari Ini</p>
                    <p class="text-3xl font-bold mt-1">{{ number_format($todayIn) }}</p>
                    <p class="text-green-100 text-xs mt-1">Unit barang masuk</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-red-400 to-red-600 rounded-lg shadow p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm">Barang Keluar Hari Ini</p>
                    <p class="text-3xl font-bold mt-1">{{ number_format($todayOut) }}</p>
                    <p class="text-red-100 text-xs mt-1">Unit barang keluar</p>
                </div>
                <div class="bg-white/20 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4-4m0 0l-4-4m4 4H3"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stok Menipis -->
    @if($lowStock->count() > 0)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-center gap-2 mb-3">
            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-yellow-800">Peringatan Stok Menipis ({{ $lowStock->count() }} produk)</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 max-h-48 overflow-y-auto">
            @foreach($lowStock as $product)
            <div class="bg-white rounded p-3 border border-yellow-200">
                <p class="font-semibold text-gray-800 text-sm">{{ $product->name }}</p>
                <p class="text-sm text-gray-600">Stok: <span class="font-bold text-red-600">{{ number_format($product->stock) }}</span> / Min: {{ number_format($product->min_stock) }}</p>
                <p class="text-xs text-gray-500">{{ $product->category->name ?? '-' }} | {{ $product->unit->name ?? '-' }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    
    <!-- Laporan Bulanan -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
            <!-- Tombol Cetak -->
    <div class="text-center">
        <a href="{{ route('employee.reports.print') }}" target="_blank" class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition shadow-md">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            Cetak Laporan Bulanan
        </a>
    </div>
            <!-- Cetak Selesai -->
            <h2 class="text-lg font-semibold text-gray-800">Laporan Bulanan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tahun</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bulan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang Masuk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang Keluar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Selisih</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($monthlyReport as $report)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $report->year }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $report->month }}</td>
                        <td class="px-6 py-4 text-sm text-green-600 font-semibold">{{ number_format($report->total_in) }}</td>
                        <td class="px-6 py-4 text-sm text-red-600 font-semibold">{{ number_format($report->total_out) }}</td>
                        <td class="px-6 py-4 text-sm font-semibold {{ ($report->total_in - $report->total_out) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($report->total_in - $report->total_out) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada data transaksi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-gray-200 bg-gray-50">
            {{ $monthlyReport->links() }}
        </div>
    </div>
    
    <!-- Laporan Per Produk (Dengan Pagination) -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
            <h2 class="text-lg font-semibold text-gray-800">Laporan Per Produk</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Masuk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Keluar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok Saat Ini</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($productReport as $index => $report)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ ($productReport->currentPage() - 1) * $productReport->perPage() + $loop->iteration }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $report->product->name ?? 'Produk Dihapus' }}</td>
                        <td class="px-6 py-4 text-sm text-green-600 font-semibold">{{ number_format($report->total_in) }}</td>
                        <td class="px-6 py-4 text-sm text-red-600 font-semibold">{{ number_format($report->total_out) }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-blue-600">
                            {{ number_format(($report->product->stock ?? 0)) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada data transaksi per produk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Laporan Per Produk -->
        <div class="px-6 py-3 border-t border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-3">
                <div class="text-sm text-gray-500">
                    Menampilkan {{ $productReport->firstItem() ?? 0 }} - {{ $productReport->lastItem() ?? 0 }} dari {{ $productReport->total() }} produk
                </div>
                <div>
                    {{ $productReport->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection