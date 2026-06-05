@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">Detail Karyawan</h2>
                <div class="space-x-2">
                    <a href="{{ route('owner.employees.edit', $employee) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                        Edit
                    </a>
                    <a href="{{ route('owner.employees.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="flex items-center justify-center mb-6">
                <div class="w-32 h-32 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full flex items-center justify-center">
                    <span class="text-4xl text-white font-bold">{{ substr($employee->name, 0, 1) }}</span>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="border-b pb-3">
                    <label class="text-gray-500 text-sm">Nama Lengkap</label>
                    <p class="text-gray-900 font-medium">{{ $employee->name }}</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-gray-500 text-sm">Username</label>
                    <p class="text-gray-900 font-medium">{{ $employee->username }}</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-gray-500 text-sm">Email</label>
                    <p class="text-gray-900 font-medium">{{ $employee->email }}</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-gray-500 text-sm">Role</label>
                    <p class="text-gray-900 font-medium">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            {{ $employee->role == 'owner' ? 'bg-yellow-100 text-yellow-800' : 'bg-purple-100 text-purple-800' }}">
                            {{ $employee->role == 'owner' ? 'Pemilik Toko' : 'Karyawan' }}
                        </span>
                    </p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-gray-500 text-sm">Tanggal Dibuat</label>
                    <p class="text-gray-900 font-medium">{{ $employee->created_at->format('d F Y H:i') }}</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-gray-500 text-sm">Terakhir Update</label>
                    <p class="text-gray-900 font-medium">{{ $employee->updated_at->format('d F Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection