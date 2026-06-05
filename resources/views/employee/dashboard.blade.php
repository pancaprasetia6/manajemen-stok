@extends('layouts.app')

@section('title', 'Dashboard Karyawan')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-r from-green-400 to-green-600 rounded-lg shadow p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm">Barang Masuk</p>
                <p class="text-2xl font-bold">{{ number_format($totalStockIn) }}</p>
                <p class="text-xs text-green-100">Bulan ini</p>
            </div>
            <div class="bg-white/20 rounded-full p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                </svg>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-red-400 to-red-600 rounded-lg shadow p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-red-100 text-sm">Barang Keluar</p>
                <p class="text-2xl font-bold">{{ number_format($totalStockOut) }}</p>
                <p class="text-xs text-red-100">Bulan ini</p>
            </div>
            <div class="bg-white/20 rounded-full p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4-4m0 0l-4-4m4 4H3"></path>
                </svg>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-lg shadow p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-100 text-sm">Total Produk</p>
                <p class="text-2xl font-bold">{{ number_format($totalProducts) }}</p>
                <p class="text-xs text-yellow-100">Terdaftar</p>
            </div>
            <div class="bg-white/20 rounded-full p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-purple-400 to-purple-600 rounded-lg shadow p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm">Stok Menipis</p>
                <p class="text-2xl font-bold">{{ number_format($lowStockProducts) }}</p>
                <p class="text-xs text-purple-100">Perlu restock</p>
            </div>
            <div class="bg-white/20 rounded-full p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Terbaru dengan Pagination -->
<div class="bg-white rounded-lg shadow-md">
    <div class="border-b border-gray-200 px-6 py-4">
        <h2 class="text-xl font-semibold text-gray-800">Transaksi Terbaru</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok Akhir</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($recentTransactions as $transaction)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $transaction->product->name }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $transaction->type == 'in' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $transaction->type == 'in' ? 'Masuk' : 'Keluar' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">{{ number_format($transaction->quantity) }}</td>
                    <td class="px-6 py-4 text-sm">{{ number_format($transaction->stock_after) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $transaction->description ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                        Belum ada transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-3 border-t border-gray-200 bg-gray-50 flex justify-between items-center">
        <div class="text-sm text-gray-500">
            Menampilkan {{ $recentTransactions->firstItem() ?? 0 }} - {{ $recentTransactions->lastItem() ?? 0 }} dari {{ $recentTransactions->total() }} transaksi
        </div>
        <div>
            {{ $recentTransactions->links() }}
        </div>
    </div>
</div>

@if(session('success'))
<script>
    alert('{{ session('success') }}');
</script>
@endif

@if(session('error'))
<script>
    alert('{{ session('error') }}');
</script>
@endif
@endsection