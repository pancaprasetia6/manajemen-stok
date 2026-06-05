@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-xl font-semibold text-gray-800">Form Barang Keluar</h2>
        </div>
        
        <form action="{{ route('employee.stock.out.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Barang</label>
                <select name="product_id" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} ({{ $product->code }}) - Stok: {{ $product->stock }} {{ $product->unit->name ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Jumlah Barang Keluar</label>
                <input type="number" name="quantity" required min="1" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Keterangan</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" placeholder="Contoh: Penjualan ke customer, Penggunaan internal, dll"></textarea>
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition">
                    Simpan Barang Keluar
                </button>
                <a href="{{ route('employee.dashboard') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection