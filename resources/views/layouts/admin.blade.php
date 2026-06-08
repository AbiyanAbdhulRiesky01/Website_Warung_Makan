<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - Warung Makan')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts & CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-warung-light text-warung-dark flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="hidden md:flex flex-col w-64 bg-warung-dark text-amber-50/70 border-r border-amber-950/20 shrink-0 h-full">
        <!-- Sidebar Branding -->
        <div class="h-20 flex items-center px-6 border-b border-amber-900/40">
            <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
                <div class="bg-warung-orange text-white p-2 rounded-xl">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <span class="text-lg font-black tracking-tight text-white">
                    <span class="text-warung-orange">Warung</span>Makan
                </span>
            </a>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex-grow p-4 space-y-1.5 overflow-y-auto">
            <div class="text-[10px] font-bold tracking-widest text-amber-50/30 uppercase px-3 mb-2">Main Panel</div>
            
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-warung-orange text-white shadow-md shadow-warung-orange/20' : 'hover:bg-amber-950/30 hover:text-white' }}">
                <i class="fa-solid fa-chart-line text-base"></i>
                <span>Dashboard</span>
            </a>

            <div class="text-[10px] font-bold tracking-widest text-amber-50/30 uppercase px-3 pt-6 mb-2">Data Master</div>

            <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.users.*') ? 'bg-warung-orange text-white shadow-md shadow-warung-orange/20' : 'hover:bg-amber-950/30 hover:text-white' }}">
                <i class="fa-solid fa-users text-base"></i>
                <span>Kelola User</span>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-warung-orange text-white shadow-md shadow-warung-orange/20' : 'hover:bg-amber-950/30 hover:text-white' }}">
                <i class="fa-solid fa-tags text-base"></i>
                <span>Kelola Kategori</span>
            </a>

            <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.products.*') ? 'bg-warung-orange text-white shadow-md shadow-warung-orange/20' : 'hover:bg-amber-950/30 hover:text-white' }}">
                <i class="fa-solid fa-bowl-food text-base"></i>
                <span>Kelola Produk</span>
            </a>

            <div class="text-[10px] font-bold tracking-widest text-amber-50/30 uppercase px-3 pt-6 mb-2">Transaksi</div>

            <a href="{{ route('admin.transactions.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.transactions.*') ? 'bg-warung-orange text-white shadow-md shadow-warung-orange/20' : 'hover:bg-amber-950/30 hover:text-white' }}">
                <i class="fa-solid fa-receipt text-base"></i>
                <span>Transaksi Pesanan</span>
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-amber-900/40 bg-amber-950/10">
            <a href="{{ route('home') }}" class="flex items-center space-x-2 text-xs font-bold hover:text-white transition-colors">
                <i class="fa-solid fa-arrow-left-long"></i>
                <span>Kembali ke Website</span>
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-grow flex flex-col h-full overflow-hidden">
        
        <!-- Header -->
        <header class="h-20 bg-white border-b border-orange-100 flex items-center justify-between px-6 md:px-8 shrink-0">
            <div class="flex items-center">
                <!-- Mobile Toggle -->
                <button class="md:hidden text-gray-600 hover:text-warung-orange p-2 -ml-2 mr-2" id="mobile-menu-btn">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h1 class="text-xl font-extrabold text-warung-dark">@yield('page_title', 'Overview')</h1>
            </div>

            <!-- Header Actions -->
            <div class="flex items-center space-x-4">
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" class="flex items-center space-x-2 bg-warung-brown/5 hover:bg-warung-brown/10 px-4 py-2 rounded-xl text-sm font-semibold transition-colors">
                        <span class="text-warung-brown hidden sm:inline">{{ Auth::user()->name }}</span>
                        <i class="fa-solid fa-circle-user text-warung-brown text-lg"></i>
                        <i class="fa-solid fa-chevron-down text-xs text-warung-brown"></i>
                    </button>
                    
                    <div x-show="open" x-transition class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-xl shadow-lg py-1 z-50">
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-orange-50 hover:text-warung-orange transition-colors">
                            <i class="fa-solid fa-user-gear w-5 text-gray-400"></i> Profil Saya
                        </a>
                        <div class="border-t border-gray-100 my-1"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center px-4 py-2.5 text-sm text-warung-red hover:bg-red-50 transition-colors">
                                <i class="fa-solid fa-right-from-bracket w-5"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Panel -->
        <main class="flex-grow p-6 md:p-8 overflow-y-auto space-y-6">
            
            <!-- Success/Error Alerts -->
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl flex items-center justify-between shadow-sm" id="admin-alert-success">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                    <button onclick="document.getElementById('admin-alert-success').remove()" class="text-emerald-500 hover:text-emerald-800">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-xl flex items-center justify-between shadow-sm" id="admin-alert-error">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-triangle-exclamation text-rose-500 text-lg"></i>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                    <button onclick="document.getElementById('admin-alert-error').remove()" class="text-rose-500 hover:text-rose-800">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Mobile Drawer Sidebar -->
    <div class="fixed inset-0 bg-black/60 z-50 hidden transition-all" id="mobile-sidebar-backdrop">
        <aside class="w-64 bg-warung-dark text-amber-50/70 h-full flex flex-col transform -translate-x-full transition-transform duration-300" id="mobile-sidebar">
            <div class="h-20 flex items-center justify-between px-6 border-b border-amber-900/40">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="bg-warung-orange text-white p-2 rounded-xl">
                        <i class="fa-solid fa-utensils text-sm"></i>
                    </div>
                    <span class="text-lg font-black tracking-tight text-white">
                        <span class="text-warung-orange">Warung</span>Makan
                    </span>
                </a>
                <button class="text-gray-400 hover:text-white" id="close-mobile-sidebar">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <nav class="flex-grow p-4 space-y-1.5 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-warung-orange text-white shadow-md' : 'hover:bg-amber-950/30' }}">
                    <i class="fa-solid fa-chart-line text-base"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.users.*') ? 'bg-warung-orange text-white shadow-md' : 'hover:bg-amber-950/30' }}">
                    <i class="fa-solid fa-users text-base"></i>
                    <span>Kelola User</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-warung-orange text-white shadow-md' : 'hover:bg-amber-950/30' }}">
                    <i class="fa-solid fa-tags text-base"></i>
                    <span>Kelola Kategori</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.products.*') ? 'bg-warung-orange text-white shadow-md' : 'hover:bg-amber-950/30' }}">
                    <i class="fa-solid fa-bowl-food text-base"></i>
                    <span>Kelola Produk</span>
                </a>
                <a href="{{ route('admin.transactions.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.transactions.*') ? 'bg-warung-orange text-white shadow-md' : 'hover:bg-amber-950/30' }}">
                    <i class="fa-solid fa-receipt text-base"></i>
                    <span>Transaksi Pesanan</span>
                </a>
            </nav>
            
            <div class="p-4 border-t border-amber-900/40 bg-amber-950/10">
                <a href="{{ route('home') }}" class="flex items-center space-x-2 text-xs font-bold">
                    <i class="fa-solid fa-arrow-left-long"></i>
                    <span>Kembali ke Website</span>
                </a>
            </div>
        </aside>
    </div>

    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const closeMobileSidebar = document.getElementById('close-mobile-sidebar');
        const mobileSidebarBackdrop = document.getElementById('mobile-sidebar-backdrop');
        const mobileSidebar = document.getElementById('mobile-sidebar');

        if(mobileMenuBtn && mobileSidebarBackdrop && mobileSidebar) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileSidebarBackdrop.classList.remove('hidden');
                setTimeout(() => {
                    mobileSidebar.classList.remove('-translate-x-full');
                }, 10);
            });

            const closeSidebar = () => {
                mobileSidebar.classList.add('-translate-x-full');
                setTimeout(() => {
                    mobileSidebarBackdrop.classList.add('hidden');
                }, 300);
            };

            closeMobileSidebar.addEventListener('click', closeSidebar);
            mobileSidebarBackdrop.addEventListener('click', (e) => {
                if(e.target === mobileSidebarBackdrop) closeSidebar();
            });
        }
    </script>
    @yield('scripts')
</body>
</html>
