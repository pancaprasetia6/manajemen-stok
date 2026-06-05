@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Foto Profil -->
    <div class="bg-white rounded-lg shadow-md mb-6">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-xl font-semibold text-gray-800">Foto Profil</h2>
        </div>
        
        <div class="p-6">
            <div class="flex flex-col items-center">
                <!-- Preview Foto -->
                <div class="relative mb-4">
                    @if($user->profile_photo)
                        <img src="{{ asset('storage/' . $user->profile_photo) }}" 
                             alt="Profile Photo" 
                             class="w-32 h-32 rounded-full object-cover border-4 border-blue-500">
                    @else
                        <div class="w-32 h-32 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-4xl text-white font-bold">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                    @endif
                    
                    <!-- Button Upload -->
                    <label for="profile_photo_input" class="absolute bottom-0 right-0 bg-blue-500 rounded-full p-2 cursor-pointer hover:bg-blue-600 transition">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </label>
                </div>
                
                <!-- Form Upload Foto -->
                <form id="photoForm" action="{{ route('profile.update-photo') }}" method="POST" enctype="multipart/form-data" class="hidden">
                    @csrf
                    @method('PUT')
                    <input type="file" id="profile_photo_input" name="profile_photo" accept="image/*" onchange="submitPhotoForm()">
                </form>
                
                <!-- Tombol Hapus Foto -->
                @if($user->profile_photo)
                    <form action="{{ route('profile.delete-photo') }}" method="POST" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Yakin ingin menghapus foto profil?')">
                            Hapus Foto
                        </button>
                    </form>
                @endif
                
                <p class="text-sm text-gray-500 mt-2">Klik ikon kamera untuk mengganti foto</p>
                <p class="text-xs text-gray-400">Format: JPG, PNG, GIF (Max 2MB)</p>
            </div>
        </div>
    </div>
    
    <!-- Informasi Profil -->
    <div class="bg-white rounded-lg shadow-md mb-6">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-xl font-semibold text-gray-800">Informasi Profil</h2>
        </div>
        
        <form action="{{ route('profile.update') }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('username') border-red-500 @enderror">
                    @error('username')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Role</label>
                    <input type="text" value="{{ $user->role == 'owner' ? 'Pemilik Toko' : 'Karyawan' }}" disabled
                        class="w-full px-3 py-2 border rounded-lg bg-gray-100">
                </div>
            </div>
            
            <div class="flex justify-end">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                    Update Profil
                </button>
            </div>
        </form>
    </div>
    
    <!-- Ganti Password -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-xl font-semibold text-gray-800">Ganti Password</h2>
        </div>
        
        <form action="{{ route('profile.change-password') }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password Saat Ini</label>
                <input type="password" name="current_password" required
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('current_password') border-red-500 @enderror">
                @error('current_password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password Baru</label>
                <input type="password" name="new_password" required
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500 @error('new_password') border-red-500 @enderror">
                <small class="text-gray-500">Minimal 6 karakter</small>
                @error('new_password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Konfirmasi Password Baru</label>
                <input type="password" name="new_password_confirmation" required
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="flex justify-end">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition">
                    Ganti Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function submitPhotoForm() {
    const input = document.getElementById('profile_photo_input');
    if (input.files && input.files[0]) {
        // Preview foto sebelum upload
        const reader = new FileReader();
        reader.onload = function(e) {
            // Optional: show preview
        };
        reader.readAsDataURL(input.files[0]);
        
        // Submit form
        document.getElementById('photoForm').submit();
    }
}
</script>
@endsection