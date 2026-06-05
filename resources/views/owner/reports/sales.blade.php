@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
            <p class="text-blue-600 text-sm">Penjualan Hari Ini</p>
            <p class="text-2xl font-bold text-blue-800">{{ number_format($todaySales) }}</p>
            <p class="text-xs text-blue-500">Unit terjual</p>
        </div>
        <div class="bg-green-50 rounded-lg p-4 border border-green-200">
            <p class="text-green-600 text-sm">Penjualan Minggu Ini</p>
            <p class="text-2xl font-bold text-green-800">{{ number_format($weeklySales) }}</p>
            <p class="text-xs text-green-500">Unit terjual</p>
        </div>
        <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
            <p class="text-purple-600 text-sm">Penjualan Bulan Ini</p>
            <p class="text-2xl font-bold text-purple-800">{{ number_format($monthlySalesTotal) }}</p>
            <p class="text-xs text-purple-500">Unit terjual</p>
        </div>
        <div class="bg-orange-50 rounded-lg p-4 border border-orange-200">
            <p class="text-orange-600 text-sm">Total Transaksi</p>
            <p class="text-2xl font-bold text-orange-800">{{ number_format($recentTransactions->count()) }}</p>
            <p class="text-xs text-orange-500">20 Transaksi terakhir</p>
        </div>
    </div>
    
    <!-- Laporan Bulanan -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Laporan Penjualan Bulanan</h2>
            <a href="{{ route('owner.reports.print-sales') }}" target="_blank" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition">
                🖨️ Cetak Laporan
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tahun</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bulan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Penjualan (Unit)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Transaksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($monthlySales as $sale)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $sale->year }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $sale->month }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-blue-600">{{ number_format($sale->total_quantity) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ number_format($sale->total_transactions) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada data penjualan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Produk Terlaris -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-xl font-semibold text-gray-800">10 Produk Terlaris</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Terjual</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($topProducts as $index => $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $product->product->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-green-600">{{ number_format($product->total_sold) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Transaksi Terbaru -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-xl font-semibold text-gray-800">20 Transaksi Penjualan Terbaru</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recentTransactions as $transaction)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $transaction->product->name }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-red-600">{{ number_format($transaction->quantity) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $transaction->user->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $transaction->description ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection