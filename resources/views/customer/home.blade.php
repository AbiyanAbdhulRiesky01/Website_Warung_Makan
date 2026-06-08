@extends('layouts.customer')

@section('title', 'Warung Makan - Hidangan Nusantara Terbaik')

@section('content')
<!-- Hero Section -->
<div class="relative overflow-hidden bg-gradient-to-br from-amber-50 via-white to-orange-50/70 pt-8 pb-16 md:py-24">
    <!-- Background Accents -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-warung-orange/5 rounded-full filter blur-3xl -z-10"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-warung-brown/5 rounded-full filter blur-3xl -z-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <!-- Text Content -->
        <div class="space-y-6 text-center md:text-left">
            <div class="inline-flex items-center space-x-2 bg-orange-100/70 text-warung-orange px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider">
                <i class="fa-solid fa-fire text-xs animate-bounce"></i>
                <span>Cita Rasa Nusantara Asli</span>
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-warung-dark leading-tight">
                Cita Rasa Rumah <br>
                <span class="text-warung-orange">Penuh Kehangatan</span>
            </h1>
            <p class="text-gray-600 text-base md:text-lg max-w-lg mx-auto md:mx-0 leading-relaxed">
                Menyajikan kuliner khas Nusantara dengan bumbu rempah pilihan tradisional, diolah langsung oleh koki terbaik kami untuk Anda sekeluarga.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center md:justify-start gap-4 pt-2">
                <a href="{{ route('menu') }}" class="w-full sm:w-auto text-center px-8 py-4 bg-warung-orange hover:bg-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fa-solid fa-clipboard-list mr-2"></i> Pesan Sekarang
                </a>
                <a href="#kategori" class="w-full sm:w-auto text-center px-8 py-4 bg-white hover:bg-gray-50 border border-gray-200 text-warung-brown font-bold rounded-2xl shadow-sm hover:shadow transition-all duration-200">
                    Pelajari Menu
                </a>
            </div>
            
            <!-- Trust badges -->
            <div class="grid grid-cols-3 gap-4 border-t border-gray-100 pt-8 max-w-md mx-auto md:mx-0">
                <div class="text-center md:text-left">
                    <h4 class="text-xl font-bold text-warung-orange">100%</h4>
                    <p class="text-xs text-gray-500 font-medium">Bahan Halal & Segar</p>
                </div>
                <div class="text-center md:text-left">
                    <h4 class="text-xl font-bold text-warung-orange">Rp 5k+</h4>
                    <p class="text-xs text-gray-500 font-medium">Harga Terjangkau</p>
                </div>
                <div class="text-center md:text-left">
                    <h4 class="text-xl font-bold text-warung-orange">Fast</h4>
                    <p class="text-xs text-gray-500 font-medium">Pengajian Cepat</p>
                </div>
            </div>
        </div>
        
        <!-- Graphic / Image Hero -->
        <div class="relative flex justify-center">
            <!-- Decorative circle shape -->
            <div class="absolute inset-0 bg-gradient-to-tr from-warung-orange to-amber-400 rounded-full w-[350px] h-[350px] sm:w-[420px] sm:h-[420px] m-auto opacity-10 blur-xl"></div>
            
            <div class="relative w-full max-w-md aspect-square rounded-[3rem] overflow-hidden shadow-2xl border-8 border-white bg-amber-50">
                @if(file_exists(public_path('images/menu/nasi_goreng.png')))
                    <img src="{{ asset('images/menu/nasi_goreng.png') }}" alt="Nasi Goreng Warung" class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-orange-400 to-amber-600 flex flex-col items-center justify-center text-white p-8 text-center">
                        <i class="fa-solid fa-utensils text-7xl mb-4 opacity-80"></i>
                        <h3 class="text-2xl font-bold">Warung Makan Nusantara</h3>
                        <p class="text-xs mt-2 opacity-90">Kuliner Tradisional Indonesia</p>
                    </div>
                @endif
                <div class="absolute bottom-6 left-6 right-6 bg-white/95 backdrop-blur-sm p-4 rounded-2xl shadow-lg flex items-center justify-between border border-orange-50">
                    <div>
                        <h5 class="font-bold text-warung-dark text-sm">Nasi Goreng Spesial</h5>
                        <p class="text-xs text-warung-orange font-semibold">Menu Favorit Minggu Ini</p>
                    </div>
                    <span class="text-warung-brown font-extrabold text-sm">Rp 20.000</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Promo Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Promo 1 -->
        <div class="bg-gradient-to-r from-warung-orange to-amber-500 rounded-3xl p-8 text-white relative overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 group">
            <div class="absolute -right-8 -bottom-8 text-white/10 text-9xl transform rotate-12 group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-ticket"></i>
            </div>
            <div class="relative space-y-4 max-w-sm">
                <span class="bg-white/20 text-white px-3 py-1 rounded-full text-xs font-bold uppercase">Promo Jumat Berkah</span>
                <h3 class="text-2xl font-extrabold">Diskon Makan Di Tempat</h3>
                <p class="text-orange-50 text-sm">Nikmati potongan harga 15% untuk makan langsung di warung setiap hari Jumat.</p>
                <a href="{{ route('menu') }}" class="inline-flex items-center text-sm font-bold bg-white text-warung-orange px-5 py-2.5 rounded-xl hover:bg-orange-50 transition-colors">
                    Pesan Sekarang <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
        </div>
        
        <!-- Promo 2 -->
        <div class="bg-gradient-to-r from-warung-brown to-amber-950 rounded-3xl p-8 text-white relative overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 group">
            <div class="absolute -right-8 -bottom-8 text-white/10 text-9xl transform rotate-12 group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-mug-hot"></i>
            </div>
            <div class="relative space-y-4 max-w-sm">
                <span class="bg-white/20 text-white px-3 py-1 rounded-full text-xs font-bold uppercase">Spesial Menu Baru</span>
                <h3 class="text-2xl font-extrabold">Free Es Teh Manis</h3>
                <p class="text-amber-100 text-sm">Gratis segelas Es Teh Manis untuk setiap pembelian menu makanan apa saja.</p>
                <a href="{{ route('menu') }}" class="inline-flex items-center text-sm font-bold bg-white text-warung-brown px-5 py-2.5 rounded-xl hover:bg-orange-50 transition-colors">
                    Lihat Menu <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div id="kategori" class="bg-white border-y border-orange-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center space-y-2">
            <h2 class="text-3xl font-extrabold text-warung-dark tracking-tight">Kategori Makanan</h2>
            <p class="text-gray-500 text-sm max-w-md mx-auto">Jelajahi berbagai varian menu kuliner lezat berdasarkan kategori kesukaan Anda.</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($categories as $category)
                <a href="{{ route('menu', ['category' => $category->id]) }}" class="group bg-warung-light hover:bg-white border border-transparent hover:border-warung-orange/30 p-8 rounded-3xl text-center shadow-sm hover:shadow-lg transition-all duration-300">
                    <div class="w-16 h-16 mx-auto bg-orange-100 text-warung-orange rounded-2xl flex items-center justify-center text-2xl group-hover:bg-warung-orange group-hover:text-white transition-all duration-300">
                        @if($category->nama_kategori == 'Makanan')
                            <i class="fa-solid fa-bowl-food"></i>
                        @elseif($category->nama_kategori == 'Minuman')
                            <i class="fa-solid fa-glass-water"></i>
                        @elseif($category->nama_kategori == 'Snack')
                            <i class="fa-solid fa-cookie"></i>
                        @else
                            <i class="fa-solid fa-ice-cream"></i>
                        @endif
                    </div>
                    <h3 class="mt-5 font-bold text-warung-dark group-hover:text-warung-orange transition-colors">{{ $category->nama_kategori }}</h3>
                    <p class="mt-2 text-xs text-gray-500 leading-relaxed line-clamp-2">{{ $category->deskripsi }}</p>
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Featured / Favorite Products Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-12">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-center sm:text-left space-y-2">
            <h2 class="text-3xl font-extrabold text-warung-dark tracking-tight">Menu Populer Favorit</h2>
            <p class="text-gray-500 text-sm">Cobalah beberapa menu andalan kami yang paling sering dipesan oleh para pelanggan setia.</p>
        </div>
        <a href="{{ route('menu') }}" class="font-bold text-sm text-warung-orange hover:text-orange-600 transition-colors flex items-center">
            Lihat Semua Menu <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
        </a>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach($featuredProducts as $product)
            <div class="bg-white rounded-3xl border border-orange-50 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group">
                <!-- Product Image / SVG Fallback -->
                <div class="relative aspect-[4/3] bg-orange-50 overflow-hidden">
                    @if($product->gambar && file_exists(public_path('images/menu/' . $product->gambar)))
                        <img src="{{ asset('images/menu/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <!-- Premium Food SVG Placeholder -->
                        <div class="w-full h-full bg-gradient-to-br from-orange-50 to-orange-100 flex items-center justify-center text-warung-orange/60">
                            @if($product->category->nama_kategori == 'Makanan')
                                <i class="fa-solid fa-bowl-food text-5xl"></i>
                            @elseif($product->category->nama_kategori == 'Minuman')
                                <i class="fa-solid fa-glass-water text-5xl"></i>
                            @elseif($product->category->nama_kategori == 'Snack')
                                <i class="fa-solid fa-cookie text-5xl"></i>
                            @else
                                <i class="fa-solid fa-ice-cream text-5xl"></i>
                            @endif
                        </div>
                    @endif
                    
                    <!-- Category Tag -->
                    <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-warung-brown font-bold text-[10px] uppercase tracking-wider px-3 py-1 rounded-full border border-orange-50">
                        {{ $product->category->nama_kategori }}
                    </span>
                </div>
                
                <!-- Product Body -->
                <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                    <div class="space-y-1.5">
                        <h3 class="font-bold text-warung-dark text-lg group-hover:text-warung-orange transition-colors line-clamp-1">{{ $product->nama_produk }}</h3>
                        <p class="text-xs text-gray-500 leading-relaxed line-clamp-2">{{ $product->deskripsi }}</p>
                    </div>
                    
                    <div class="flex items-center justify-between border-t border-orange-50 pt-4">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Harga</span>
                            <span class="text-base font-extrabold text-warung-brown">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex flex-col items-end">
                            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Stok</span>
                            <span class="text-xs font-bold {{ $product->stok > 0 ? 'text-emerald-600' : 'text-warung-red' }}">
                                {{ $product->stok > 0 ? $product->stok : 'Habis' }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Add To Cart Button / Form -->
                    @if($product->stok > 0)
                        <form method="POST" action="{{ route('cart.add') }}" class="w-full">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="qty" value="1">
                            <button type="submit" class="w-full py-3 bg-warung-orange hover:bg-orange-600 text-white text-sm font-bold rounded-2xl shadow-sm hover:shadow hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center">
                                <i class="fa-solid fa-cart-plus mr-2"></i> Tambah
                            </button>
                        </form>
                    @else
                        <button disabled class="w-full py-3 bg-gray-100 text-gray-400 text-sm font-bold rounded-2xl cursor-not-allowed flex items-center justify-center">
                            <i class="fa-solid fa-ban mr-2"></i> Habis
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
