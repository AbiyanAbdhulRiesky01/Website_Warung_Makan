<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Warung Makan - Cita Rasa Nusantara')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts & CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-warung-light text-warung-dark flex flex-col min-h-screen">

    <!-- Header / Navbar -->
    <nav class="bg-white border-b border-orange-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 group">
                        <div class="bg-warung-orange text-white p-2.5 rounded-xl shadow-md group-hover:scale-105 transition-transform duration-200">
                            <i class="fa-solid fa-utensils text-xl"></i>
                        </div>
                        <span class="text-2xl font-extrabold tracking-tight">
                            <span class="text-warung-orange">Warung</span><span class="text-warung-brown">Makan</span>
                        </span>
                    </a>
                    
                    <!-- Desktop Nav Links -->
                    <div class="hidden md:flex items-center space-x-8 ml-10">
                        <a href="{{ route('home') }}" class="font-medium text-sm {{ request()->routeIs('home') ? 'text-warung-orange border-b-2 border-warung-orange pb-1' : 'text-gray-600 hover:text-warung-orange transition-colors' }}">Home</a>
                        <a href="{{ route('menu') }}" class="font-medium text-sm {{ request()->routeIs('menu') ? 'text-warung-orange border-b-2 border-warung-orange pb-1' : 'text-gray-600 hover:text-warung-orange transition-colors' }}">Menu Hidangan</a>
                        @auth
                            <a href="{{ route('order.history') }}" class="font-medium text-sm {{ request()->routeIs('order.*') ? 'text-warung-orange border-b-2 border-warung-orange pb-1' : 'text-gray-600 hover:text-warung-orange transition-colors' }}">Riwayat Pesanan</a>
                        @endauth
                    </div>
                </div>
                
                <!-- Navbar Actions -->
                <div class="flex items-center space-x-4">
                    <!-- Cart -->
                    @auth
                    <a href="{{ route('cart.index') }}" class="relative bg-orange-50 hover:bg-orange-100 text-warung-orange p-3 rounded-xl transition-all duration-200">
                        <i class="fa-solid fa-bag-shopping text-lg"></i>
                        @php
                            $cartCount = count(session('cart', []));
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-1.5 -right-1.5 bg-warung-red text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-white animate-pulse">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="relative bg-orange-50 hover:bg-orange-100 text-warung-orange p-3 rounded-xl transition-all duration-200">
                        <i class="fa-solid fa-bag-shopping text-lg"></i>
                    </a>
                    @endauth

                    <!-- Auth Dropdown / Buttons -->
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="flex items-center space-x-2 bg-warung-brown/5 hover:bg-warung-brown/10 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                                <span class="text-warung-brown hidden sm:inline">{{ Auth::user()->name }}</span>
                                <i class="fa-solid fa-circle-user text-warung-brown text-lg"></i>
                                <i class="fa-solid fa-chevron-down text-xs text-warung-brown"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div x-show="open" x-transition class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-xl shadow-lg py-1 z-50">
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-orange-50 hover:text-warung-orange transition-colors">
                                        <i class="fa-solid fa-gauge w-5 text-gray-400"></i> Admin Dashboard
                                    </a>
                                @endif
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
                    @else
                        <div class="hidden sm:flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-warung-brown hover:text-warung-orange transition-colors px-3 py-2">Masuk</a>
                            <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-warung-orange hover:bg-orange-600 px-5 py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all">Daftar</a>
                        </div>
                    @endguest

                    <!-- Mobile Menu Toggle -->
                    <button class="md:hidden p-2 text-gray-600 hover:text-warung-orange focus:outline-none" id="mobile-menu-button">
                        <i class="fa-solid fa-bars text-xl" id="menu-icon"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden md:hidden border-t border-orange-50 bg-white px-4 pt-2 pb-4 space-y-2 shadow-inner" id="mobile-menu">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-xl text-base font-medium {{ request()->routeIs('home') ? 'bg-orange-50 text-warung-orange' : 'text-gray-700 hover:bg-gray-50' }}">Home</a>
            <a href="{{ route('menu') }}" class="block px-3 py-2 rounded-xl text-base font-medium {{ request()->routeIs('menu') ? 'bg-orange-50 text-warung-orange' : 'text-gray-700 hover:bg-gray-50' }}">Menu Hidangan</a>
            @auth
                <a href="{{ route('order.history') }}" class="block px-3 py-2 rounded-xl text-base font-medium {{ request()->routeIs('order.*') ? 'bg-orange-50 text-warung-orange' : 'text-gray-700 hover:bg-gray-50' }}">Riwayat Pesanan</a>
            @else
                <div class="border-t border-gray-100 pt-3 mt-3 flex flex-col space-y-2">
                    <a href="{{ route('login') }}" class="text-center py-2.5 rounded-xl font-semibold text-warung-orange border border-warung-orange hover:bg-orange-50 transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="text-center py-2.5 rounded-xl font-semibold text-white bg-warung-orange hover:bg-orange-600 transition-colors">Daftar</a>
                </div>
            @endauth
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        <!-- Notification Alert -->
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" id="alert-success">
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl flex items-center justify-between shadow-sm">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                    <button onclick="document.getElementById('alert-success').remove()" class="text-emerald-500 hover:text-emerald-800 transition-colors">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" id="alert-error">
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-xl flex items-center justify-between shadow-sm">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-triangle-exclamation text-rose-500 text-lg"></i>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                    <button onclick="document.getElementById('alert-error').remove()" class="text-rose-500 hover:text-rose-800 transition-colors">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-warung-dark text-amber-50/70 border-t-4 border-warung-orange pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-10">
            <!-- About Warung -->
            <div class="space-y-4">
                <div class="flex items-center space-x-2 text-white">
                    <div class="bg-warung-orange p-2 rounded-lg text-white">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight">Warung Makan</span>
                </div>
                <p class="text-sm leading-relaxed">
                    Menyajikan kelezatan cita rasa masakan rumah tradisional khas Nusantara dengan bahan pilihan terbaik dan resep turun-temurun sejak dahulu kala.
                </p>
                <div class="flex space-x-4 text-white">
                    <a href="#" class="hover:text-warung-orange transition-colors"><i class="fa-brands fa-instagram text-xl"></i></a>
                    <a href="#" class="hover:text-warung-orange transition-colors"><i class="fa-brands fa-facebook text-xl"></i></a>
                    <a href="#" class="hover:text-warung-orange transition-colors"><i class="fa-brands fa-whatsapp text-xl"></i></a>
                </div>
            </div>
            
            <!-- Opening Hours -->
            <div class="space-y-4">
                <h3 class="text-lg font-bold text-white">Jam Operasional</h3>
                <ul class="space-y-2.5 text-sm">
                    <li class="flex justify-between">
                        <span>Senin - Jumat:</span>
                        <span class="font-medium text-white">09:00 - 21:00 WIB</span>
                    </li>
                    <li class="flex justify-between">
                        <span>Sabtu - Minggu:</span>
                        <span class="font-medium text-white">08:00 - 22:00 WIB</span>
                    </li>
                    <li class="text-xs text-warung-orange/80 italic font-semibold">
                        *Dapur tutup 30 menit sebelum jam operasional selesai.
                    </li>
                </ul>
            </div>

            <!-- Contact / Address -->
            <div class="space-y-4">
                <h3 class="text-lg font-bold text-white">Hubungi Kami</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start space-x-3">
                        <i class="fa-solid fa-location-dot mt-0.5 text-warung-orange"></i>
                        <span>Jl. Kuliner Lezat No. 45, Kebayoran Baru, Sidoarjo Selatan, 12130</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fa-solid fa-phone text-warung-orange"></i>
                        <span>+62 123-3456-7890</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fa-solid fa-envelope text-warung-orange"></i>
                        <span>info@warungmakan.com</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-t border-amber-900/50 mt-12 pt-8 text-center text-xs">
            &copy; 2026 Warung Makan Nusantara.
        </div>
    </footer>

    <!-- Mobile menu trigger script -->
    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        if(mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                if(mobileMenu.classList.contains('hidden')) {
                    menuIcon.className = 'fa-solid fa-bars text-xl';
                } else {
                    menuIcon.className = 'fa-solid fa-xmark text-xl';
                }
            });
        }
    </script>
    
    @yield('scripts')
</body>
</html>
