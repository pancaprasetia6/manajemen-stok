@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Card Laporan Penjualan -->
    <a href="{{ route('owner.reports.sales') }}" class="block">
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-white text-xl font-bold">Laporan Penjualan</h3>
                        <p class="text-blue-100 text-sm mt-2">Lihat data penjualan barang keluar</p>
                    </div>
                    <div class="bg-white/20 rounded-full p-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <p class="text-gray-600">Menampilkan laporan penjualan per bulan, produk terlaris, dan detail transaksi</p>
                <span class="inline-block mt-3 text-blue-600">Lihat Laporan →</span>
            </div>
        </div>
    </a>
    
    <!-- Card Laporan Stok -->
    <a href="{{ route('owner.reports.stock') }}" class="block">
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-green-600 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-white text-xl font-bold">Laporan Stok</h3>
                        <p class="text-green-100 text-sm mt-2">Lihat data persediaan barang</p>
                    </div>
                    <div class="bg-white/20 rounded-full p-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <p class="text-gray-600">Menampilkan laporan stok barang, stok menipis, dan nilai inventaris</p>
                <span class="inline-block mt-3 text-green-600">Lihat Laporan →</span>
            </div>
        </div>
    </a>
</div>
@endsection