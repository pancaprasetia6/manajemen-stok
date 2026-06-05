@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">Tambah Data Barang</h2>
                <a href="{{ route('owner.products.index') }}" class="text-gray-600 hover:text-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </a>
            </div>
        </div>
        
        <form action="{{ route('owner.products.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Barang *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kode Barang *</label>
                    <input type="text" name="code" value="{{ old('code') }}" required placeholder="Contoh: BRG001"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('code') border-red-500 @enderror">
                    @error('code')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kategori *</label>
                    <select name="category_id" required
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('category_id') border-red-500 @enderror">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Satuan *</label>
                    <select name="unit_id" required
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('unit_id') border-red-500 @enderror">
                        <option value="">Pilih Satuan</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }} ({{ $unit->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('unit_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Stok Awal</label>
                    <input type="number" name="initial_stock" value="{{ old('initial_stock', 0) }}" min="0"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                    <small class="text-gray-500">Stok awal barang (opsional)</small>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Stok Minimal *</label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', 10) }}" required min="0"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('min_stock') border-red-500 @enderror">
                    <small class="text-gray-500">Peringatan jika stok di bawah angka ini</small>
                    @error('min_stock')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Harga Beli *</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                        <input type="number" name="purchase_price" value="{{ old('purchase_price') }}" required min="0"
                            class="w-full pl-8 pr-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('purchase_price') border-red-500 @enderror">
                    </div>
                    @error('purchase_price')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Harga Jual *</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                        <input type="number" name="selling_price" value="{{ old('selling_price') }}" required min="0"
                            class="w-full pl-8 pr-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('selling_price') border-red-500 @enderror">
                    </div>
                    @error('selling_price')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                <p class="text-sm text-blue-800">
                    <strong>Informasi:</strong> Stok awal akan dicatat sebagai barang masuk pertama.
                </p>
            </div>
            
            <div class="flex justify-end gap-2 mt-6">
                <a href="{{ route('owner.products.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition">
                    Batal
                </a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                    Simpan Barang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection