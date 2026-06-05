@extends('layouts.app')

@section('title', 'Dashboard Owner')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">TB RIZKI SARANA KONSTRUKSI</h1>
    <p class="text-gray-600">Dashboard Owner</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <!-- Total Barang Masuk -->
    <div class="bg-gradient-to-r from-green-400 to-green-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-green-100 mb-1">Total Barang Masuk</p>
                <p class="text-3xl font-bold">{{ number_format($totalBarangMasuk) }}</p>
                <p class="text-green-100 text-sm mt-2">Satuan barang bulan ini</p>
            </div>
            <div class="bg-white/20 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Total Barang Keluar -->
    <div class="bg-gradient-to-r from-red-400 to-red-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-red-100 mb-1">Total Barang Keluar</p>
                <p class="text-3xl font-bold">{{ number_format($totalBarangKeluar) }}</p>
                <p class="text-red-100 text-sm mt-2">Pesanan terproses</p>
            </div>
            <div class="bg-white/20 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Two Column Layout -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Ringkasan Stok -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-xl font-semibold text-gray-800">RINGKASAN STOK</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PRODUK</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SISA</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">KATEGORI</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($ringkasanStok as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $item->stock <= $item->min_stok ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ $item->stock }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->category->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada data produk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-gray-200 px-6 py-4">
            <a href="{{ route('owner.products.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                Lihat Semua Stok →
            </a>
        </div>
    </div>

    <!-- Laporan Penjualan -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-xl font-semibold text-gray-800">LAPORAN PENJUALAN MINGGUAN</h2>
        </div>
        <div class="p-6">
            <p class="text-3xl font-bold text-green-600 mb-4">Rp {{ number_format($penjualanMingguan, 0, ',', '.') }}</p>
            
            <div class="space-y-4">
                <div class="border-t pt-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600">Penjualan Tertinggi</span>
                        <span class="text-blue-600 font-semibold">
                            {{ $penjualanTertinggi ? $penjualanTertinggi->name : '-' }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Rata-rata Harian</span>
                        <span class="text-blue-600 font-semibold">{{ number_format($rataRataHarian, 0) }} unit/hari</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 