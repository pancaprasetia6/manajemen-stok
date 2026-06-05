@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="border-b border-gray-200 px-6 py-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h2 class="text-xl font-semibold text-gray-800">Data Barang</h2>
            <a href="{{ route('owner.products.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Barang
            </a>
        </div>
    </div>
    
    <!-- Filter dan Pencarian -->
    <div class="p-4 bg-gray-50 border-b border-gray-200">
        <form method="GET" action="{{ route('owner.products.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <!-- Search -->
            <div class="relative">
                <input type="text" name="search" placeholder="Cari nama atau kode barang..." 
                       value="{{ request('search') }}"
                       class="w-full pl-10 pr-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            
            <!-- Filter Kategori -->
            <div>
                <select name="category_id" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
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
                <select name="sort_by" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Terbaru</option>
                    <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                    <option value="code" {{ request('sort_by') == 'code' ? 'selected' : '' }}>Kode</option>
                    <option value="stock" {{ request('sort_by') == 'stock' ? 'selected' : '' }}>Stok</option>
                </select>
            </div>
            
            <!-- Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded transition">
                    Filter
                </button>
                <a href="{{ route('owner.products.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 px-4 rounded transition text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>
    
    <!-- Tabel Data -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:text-gray-700">
                        <a href="{{ route('owner.products.index', array_merge(request()->query(), ['sort_by' => 'code', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}">
                            Kode
                            @if(request('sort_by') == 'code')
                                <span class="ml-1">{{ request('sort_order') == 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </a>
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Barang</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Satuan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:text-gray-700">
                        <a href="{{ route('owner.products.index', array_merge(request()->query(), ['sort_by' => 'stock', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}">
                            Stok
                            @if(request('sort_by') == 'stock')
                                <span class="ml-1">{{ request('sort_order') == 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </a>
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga Beli</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga Jual</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-sm font-mono text-gray-900">{{ $product->code }}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                    <td class="px-4 py-3 text-sm text-gray-500">
                        <span class="px-2 py-1 bg-gray-100 rounded-full text-xs">
                            {{ $product->category->name ?? '-' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-500">{{ $product->unit->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if($product->stock <= 0)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                Habis
                            </span>
                        @elseif($product->stock <= $product->min_stock)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                {{ number_format($product->stock) }}
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                {{ number_format($product->stock) }}
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm space-x-2">
                        <a href="{{ route('owner.products.edit', $product) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <form action="{{ route('owner.products.destroy', $product) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus" onclick="return confirm('Yakin hapus barang {{ $product->name }}?')">
                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <p>Belum ada data barang</p>
                        <a href="{{ route('owner.products.create') }}" class="mt-2 inline-block text-blue-600 hover:text-blue-800">
                            Tambah barang pertama
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-4 py-3 border-t border-gray-200">
        {{ $products->links() }}
    </div>
    
    <!-- Info Data -->
    <div class="px-4 py-2 text-sm text-gray-500 border-t border-gray-100">
        Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} data
    </div>
</div>

<!-- Sweet Alert untuk notifikasi -->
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