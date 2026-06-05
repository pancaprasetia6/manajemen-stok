@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Data Persediaan Barang</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola dan lihat stok barang</p>
            </div>
            <div class="text-sm text-gray-500">
                Total: <span class="font-semibold text-gray-800">{{ $products->total() }}</span> barang
            </div>
        </div>
    </div>
    
    <!-- Filter dan Pencarian -->
    <div class="p-4 bg-gray-50 border-b border-gray-200">
        <form method="GET" action="{{ route('employee.products') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <!-- Search -->
            <div class="relative">
                <input type="text" name="search" placeholder="Cari nama atau kode barang..." 
                       value="{{ request('search') }}"
                       class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            
            <!-- Filter Kategori -->
            <div>
                <select name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Sort By -->
            <div>
                <select name="sort_by" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                    <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                    <option value="code" {{ request('sort_by') == 'code' ? 'selected' : '' }}>Kode Barang</option>
                    <option value="stock" {{ request('sort_by') == 'stock' ? 'selected' : '' }}>Stok Terbanyak</option>
                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Terbaru</option>
                </select>
            </div>
            
            <!-- Sort Order -->
            <div class="flex gap-2">
                <select name="sort_order" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm">
                    <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascending</option>
                    <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending</option>
                </select>
                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition text-sm font-medium">
                    Filter
                </button>
                <a href="{{ route('employee.products') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 px-4 rounded-lg transition text-center text-sm font-medium">
                    Reset
                </a>
            </div>
        </form>
    </div>
    
    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Satuan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Min Stok</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-sm font-mono text-gray-600">{{ $product->code }}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                    <td class="px-4 py-3 text-sm text-gray-500">
                        <span class="px-2 py-0.5 bg-gray-100 rounded-full text-xs">
                            {{ $product->category->name ?? '-' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-500">{{ $product->unit->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if($product->stock <= 0)
                            <span class="font-bold text-gray-400">{{ number_format($product->stock) }}</span>
                        @elseif($product->stock <= $product->min_stock)
                            <span class="font-bold text-red-600">{{ number_format($product->stock) }}</span>
                        @else
                            <span class="font-bold text-green-600">{{ number_format($product->stock) }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-500">{{ number_format($product->min_stock) }}</td>
                    <td class="px-4 py-3">
                        @if($product->stock <= 0)
                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Habis</span>
                        @elseif($product->stock <= $product->min_stock)
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Stok Menipis</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Aman</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <p>Belum ada data barang</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="text-sm text-gray-500">
                Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} barang
            </div>
            <div>
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<script>
    alert('{{ session('success') }}');
</script>
@endif
@endsection