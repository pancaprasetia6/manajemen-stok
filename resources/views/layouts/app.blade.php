<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TB Rizki Sarana Konstruksi - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-item:hover {
            background-color: #374151;
            transition: all 0.3s ease;
        }
        .sidebar-item.active {
            background-color: #2563eb;
        }
        .sidebar-item {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 text-white flex flex-col">
            <div class="p-4 border-b border-gray-700">
                <h2 class="text-xl font-bold">TB RIZKI SARANA</h2>
                <p class="text-sm text-gray-400">Manajemen Stok</p>
            </div>
            
            <nav class="flex-1 mt-6 overflow-y-auto">
                @if(Auth::user()->role == 'owner')
                    <!-- ==================== MENU OWNER ==================== -->
                    
                    <!-- Dashboard -->
                    <a href="{{ route('owner.dashboard') }}" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ Request::routeIs('owner.dashboard') ? 'active bg-blue-600' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Dashboard
                    </a>
                    
                    <!-- Manajemen Pengguna -->
                    <a href="{{ route('owner.employees.index') }}" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ Request::routeIs('owner.employees.*') ? 'active bg-blue-600' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        Manajemen Pengguna
                    </a>
                    
                    <!-- Manajemen Barang (Submenu) -->
                    <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700" onclick="toggleSubmenu('productSubmenu', event)">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        Manajemen Barang
                        <svg class="w-4 h-4 ml-auto transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    <div id="productSubmenu" class="ml-8 hidden">
                        <a href="{{ route('owner.products.index') }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white hover:bg-gray-700 rounded">
                            Data Barang
                        </a>
                        <a href="{{ route('owner.categories.index') }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white hover:bg-gray-700 rounded">
                            Kategori
                        </a>
                        <a href="{{ route('owner.units.index') }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white hover:bg-gray-700 rounded">
                            Satuan
                        </a>
                    </div>
                    
                    <!-- Laporan (Submenu) -->
                    <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700" onclick="toggleSubmenu('reportSubmenu', event)">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Laporan
                        <svg class="w-4 h-4 ml-auto transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    <div id="reportSubmenu" class="ml-8 hidden">
                        <a href="{{ route('owner.reports.sales') }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white hover:bg-gray-700 rounded">
                            Laporan Penjualan
                        </a>
                        <a href="{{ route('owner.reports.stock') }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white hover:bg-gray-700 rounded">
                            Laporan Stok
                        </a>
                    </div>
                    
                @else
                    <!-- ==================== MENU KARYAWAN ==================== -->
                    
                    <!-- Dashboard -->
                    <a href="{{ route('employee.dashboard') }}" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ Request::routeIs('employee.dashboard') ? 'active bg-blue-600' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Dashboard
                    </a>
                    
                    <!-- Barang Masuk & Keluar (Submenu) -->
                    <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700" onclick="toggleSubmenu('stockSubmenu', event)">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                        </svg>
                        Transaksi Stok
                        <svg class="w-4 h-4 ml-auto transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    <div id="stockSubmenu" class="ml-8 hidden">
                        <a href="{{ route('employee.stock.in') }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white hover:bg-gray-700 rounded">
                            Barang Masuk
                        </a>
                        <a href="{{ route('employee.stock.out') }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white hover:bg-gray-700 rounded">
                            Barang Keluar
                        </a>
                    </div>
                    
                    <!-- Persediaan Barang -->
                    <a href="{{ route('employee.products') }}" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ Request::routeIs('employee.products') ? 'active bg-blue-600' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        Persediaan Barang
                    </a>
                    
                    <!-- Laporan -->
                    <a href="{{ route('employee.reports.index') }}" class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ Request::routeIs('employee.reports.*') ? 'active bg-blue-600' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Laporan
                    </a>
                @endif
            </nav>
            
            <!-- Logout Button -->
            <div class="border-t border-gray-700 p-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-item w-full flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 rounded">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm">
                <div class="px-6 py-4 flex justify-between items-center">
                    <h1 class="text-xl font-semibold text-gray-800">@yield('title')</h1>
                    <div class="flex items-center space-x-4 relative">
                        <span class="text-gray-600">Halo, {{ Auth::user()->name }}</span>
                        <div class="relative">
                            <button onclick="toggleProfileMenu()" class="focus:outline-none">
                                @if(Auth::user()->profile_photo && Storage::disk('public')->exists(Auth::user()->profile_photo))
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                                         alt="Profile" 
                                         class="w-8 h-8 rounded-full object-cover border-2 border-blue-500">
                                @else
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold hover:bg-blue-600 transition">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </button>
                            
                            <!-- Dropdown Menu Profile -->
                            <div id="profileMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                                <div class="px-4 py-2 border-b border-gray-200 flex items-center space-x-3">
                                    @if(Auth::user()->profile_photo && Storage::disk('public')->exists(Auth::user()->profile_photo))
                                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                                             alt="Profile" 
                                             class="w-10 h-10 rounded-full object-cover">
                                    @else
                                        <div class="w-10 h-10 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Profil Saya
                                </a>
                                <hr class="my-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Function to toggle submenu with animation
        function toggleSubmenu(submenuId, event) {
            if (event) event.preventDefault();
            const submenu = document.getElementById(submenuId);
            const arrow = event ? event.currentTarget.querySelector('.ml-auto') : null;
            
            if (submenu) {
                submenu.classList.toggle('hidden');
                if (arrow) {
                    arrow.style.transform = submenu.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
                }
            }
        }

        // Function to toggle profile menu
        function toggleProfileMenu() {
            const menu = document.getElementById('profileMenu');
            if (menu) menu.classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('profileMenu');
            const button = event.target.closest('button');
            if (menu && !menu.classList.contains('hidden')) {
                if (!button || !button.closest('.relative')) {
                    menu.classList.add('hidden');
                }
            }
        });

       
    </script>
</body>
</html>