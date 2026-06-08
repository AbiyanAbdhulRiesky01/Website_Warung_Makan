@extends('layouts.customer')

@section('title', 'Menu Hidangan - Warung Makan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    
    <!-- Title Page -->
    <div class="text-center space-y-3">
        <h1 class="text-3xl md:text-4xl font-extrabold text-warung-dark">Daftar Menu Hidangan</h1>
        <p class="text-gray-500 text-sm max-w-md mx-auto">Pilih dan pesan menu hidangan Nusantara favorit Anda secara praktis.</p>
    </div>

    <!-- Search and Filter Bar -->
    <div class="bg-white rounded-3xl border border-orange-50 p-6 shadow-sm flex flex-col md:flex-row gap-6 items-center justify-between">
        
        <!-- Search Form -->
        <form method="GET" action="{{ route('menu') }}" class="w-full md:w-96 flex relative">
            <!-- Retain category filter if applied -->
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari makanan atau minuman..." class="w-full pl-5 pr-12 py-3.5 bg-gray-50 border border-gray-100 focus:border-warung-orange focus:ring-warung-orange rounded-2xl text-sm transition-colors">
            <button type="submit" class="absolute right-2 top-2 bottom-2 bg-warung-orange hover:bg-orange-600 text-white px-4.5 rounded-xl flex items-center justify-center transition-colors">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
            </button>
        </form>

        <!-- Category Filter Pills -->
        <div class="w-full md:w-auto flex flex-wrap gap-2.5 items-center">
            <!-- All Categories -->
            <a href="{{ route('menu', request()->only('search')) }}" class="px-5 py-3 rounded-2xl text-sm font-bold transition-all {{ !request('category') ? 'bg-warung-orange text-white shadow-md' : 'bg-gray-50 text-gray-600 hover:bg-orange-50 hover:text-warung-orange' }}">
                Semua
            </a>
            
            @foreach($categories as $cat)
                <a href="{{ route('menu', array_merge(request()->only('search'), ['category' => $cat->id])) }}" class="px-5 py-3 rounded-2xl text-sm font-bold transition-all {{ request('category') == $cat->id ? 'bg-warung-orange text-white shadow-md' : 'bg-gray-50 text-gray-600 hover:bg-orange-50 hover:text-warung-orange' }}">
                    {{ $cat->nama_kategori }}
                </a>
            @endforeach
        </div>

    </div>

    <!-- Menu Grid -->
    @if($products->isEmpty())
        <div class="bg-white rounded-3xl border border-orange-50 py-24 text-center space-y-4">
            <div class="bg-orange-50 text-warung-orange w-20 h-20 rounded-full flex items-center justify-center text-3xl mx-auto">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <h3 class="text-xl font-bold text-warung-dark">Menu Tidak Ditemukan</h3>
            <p class="text-gray-500 text-sm max-w-xs mx-auto">Maaf, kami tidak dapat menemukan menu hidangan yang cocok dengan kata kunci pencarian Anda.</p>
            <a href="{{ route('menu') }}" class="inline-block px-6 py-2.5 bg-warung-orange text-white text-xs font-bold rounded-xl shadow-md">Lihat Semua Menu</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($products as $product)
                <div class="bg-white rounded-3xl border border-orange-50 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group">
                    
                    <!-- Product Image / SVG Fallback -->
                    <div class="relative aspect-[4/3] bg-orange-50 overflow-hidden">
                        @if($product->gambar && file_exists(public_path('images/menu/' . $product->gambar)))
                            <img src="{{ asset('images/menu/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <!-- Food SVG Placeholder -->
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
                            <div class="flex justify-between items-start gap-2">
                                <h3 class="font-bold text-warung-dark text-lg group-hover:text-warung-orange transition-colors line-clamp-1">{{ $product->nama_produk }}</h3>
                                <!-- Detail Button triggers Modal -->
                                <button onclick="openDetailModal({{ $product->id }})" class="text-xs font-bold text-warung-orange hover:text-orange-600 transition-colors shrink-0">Detail</button>
                            </div>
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
                                    <i class="fa-solid fa-cart-plus mr-2"></i> Tambah ke Keranjang
                                </button>
                            </form>
                        @else
                            <button disabled class="w-full py-3 bg-gray-100 text-gray-400 text-sm font-bold rounded-2xl cursor-not-allowed flex items-center justify-center">
                                <i class="fa-solid fa-ban mr-2"></i> Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pt-6">
            {{ $products->links() }}
        </div>
    @endif
</div>

<!-- Dynamic Detail Modal -->
<div id="detail-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-xl overflow-hidden shadow-2xl relative border border-orange-50 transform scale-95 opacity-0 transition-all duration-300" id="modal-content">
        <!-- Close Button -->
        <button onclick="closeDetailModal()" class="absolute top-4 right-4 bg-gray-100 hover:bg-gray-200 text-gray-600 w-10 h-10 rounded-full flex items-center justify-center transition-colors z-10">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>
        
        <div class="grid grid-cols-1 md:grid-cols-2">
            <!-- Modal Left: Graphic -->
            <div class="aspect-square bg-orange-50 flex items-center justify-center relative overflow-hidden" id="modal-image-container">
                <!-- Image or SVG will be dynamically injected here -->
            </div>
            
            <!-- Modal Right: Content -->
            <div class="p-8 flex flex-col justify-between h-full space-y-6">
                <div class="space-y-4">
                    <span id="modal-category" class="bg-orange-50 text-warung-brown font-bold text-[9px] uppercase tracking-widest px-3 py-1 rounded-full border border-orange-50">
                        MAKANAN
                    </span>
                    <h3 id="modal-title" class="text-2xl font-black text-warung-dark">
                        Nasi Goreng Spesial
                    </h3>
                    <p id="modal-desc" class="text-xs text-gray-500 leading-relaxed">
                        Nasi goreng spesial dengan cita rasa lezat.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-4 border-y border-orange-50 py-4">
                        <div>
                            <span class="text-[9px] font-semibold text-gray-400 uppercase tracking-widest block">Harga</span>
                            <span id="modal-price" class="text-xl font-extrabold text-warung-orange">Rp 20.000</span>
                        </div>
                        <div>
                            <span class="text-[9px] font-semibold text-gray-400 uppercase tracking-widest block">Stok Tersedia</span>
                            <span id="modal-stock" class="text-sm font-bold text-emerald-600">50 porsi</span>
                        </div>
                    </div>
                </div>
                
                <!-- Form Add to Cart -->
                <form id="modal-form" method="POST" action="{{ route('cart.add') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" id="modal-product-id">
                    
                    <!-- Qty Selector -->
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-700">Jumlah Pesanan:</span>
                        <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-gray-50">
                            <button type="button" onclick="decrementModalQty()" class="px-3 py-2 text-gray-500 hover:bg-gray-200 transition-colors font-bold">-</button>
                            <input type="number" name="qty" id="modal-qty" value="1" min="1" max="100" class="w-12 text-center bg-transparent border-none focus:ring-0 p-0 text-xs font-bold text-warung-dark">
                            <button type="button" onclick="incrementModalQty()" class="px-3 py-2 text-gray-500 hover:bg-gray-200 transition-colors font-bold">+</button>
                        </div>
                    </div>
                    
                    <button type="submit" id="modal-submit-btn" class="w-full py-3.5 bg-warung-orange hover:bg-orange-600 text-white text-sm font-bold rounded-2xl shadow-md flex items-center justify-center transition-all">
                        <i class="fa-solid fa-cart-plus mr-2"></i> Tambah Ke Keranjang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const modal = document.getElementById('detail-modal');
    const modalContent = document.getElementById('modal-content');
    const modalTitle = document.getElementById('modal-title');
    const modalCategory = document.getElementById('modal-category');
    const modalDesc = document.getElementById('modal-desc');
    const modalPrice = document.getElementById('modal-price');
    const modalStock = document.getElementById('modal-stock');
    const modalProductId = document.getElementById('modal-product-id');
    const modalQty = document.getElementById('modal-qty');
    const modalImageContainer = document.getElementById('modal-image-container');
    const modalSubmitBtn = document.getElementById('modal-submit-btn');
    
    let maxStock = 1;

    function openDetailModal(productId) {
        // Fetch details via AJAX
        fetch(`/products/${productId}`)
            .then(response => response.json())
            .then(product => {
                modalTitle.innerText = product.nama_produk;
                modalCategory.innerText = product.category.nama_kategori.toUpperCase();
                modalDesc.innerText = product.deskripsi || 'Tidak ada deskripsi.';
                modalPrice.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(product.harga);
                modalProductId.value = product.id;
                
                maxStock = product.stok;
                modalQty.value = 1;
                modalQty.setAttribute('max', maxStock);
                
                if(product.stok > 0) {
                    modalStock.innerText = product.stok + ' porsi';
                    modalStock.className = 'text-sm font-bold text-emerald-600';
                    modalSubmitBtn.removeAttribute('disabled');
                    modalSubmitBtn.className = "w-full py-3.5 bg-warung-orange hover:bg-orange-600 text-white text-sm font-bold rounded-2xl shadow-md flex items-center justify-center transition-all";
                    modalSubmitBtn.innerHTML = '<i class="fa-solid fa-cart-plus mr-2"></i> Tambah Ke Keranjang';
                } else {
                    modalStock.innerText = 'Habis';
                    modalStock.className = 'text-sm font-bold text-warung-red';
                    modalSubmitBtn.setAttribute('disabled', 'true');
                    modalSubmitBtn.className = "w-full py-3.5 bg-gray-100 text-gray-400 text-sm font-bold rounded-2xl cursor-not-allowed flex items-center justify-center";
                    modalSubmitBtn.innerHTML = '<i class="fa-solid fa-ban mr-2"></i> Stok Habis';
                }
                
                // Inject Image/SVG
                if (product.gambar) {
                    modalImageContainer.innerHTML = `<img src="/images/menu/${product.gambar}" alt="${product.nama_produk}" class="w-full h-full object-cover">`;
                } else {
                    let icon = 'fa-bowl-food';
                    if (product.category.nama_kategori === 'Minuman') icon = 'fa-glass-water';
                    if (product.category.nama_kategori === 'Snack') icon = 'fa-cookie';
                    if (product.category.nama_kategori === 'Dessert') icon = 'fa-ice-cream';
                    
                    modalImageContainer.innerHTML = `
                        <div class="w-full h-full bg-gradient-to-br from-orange-50 to-orange-100 flex items-center justify-center text-warung-orange/60">
                            <i class="fa-solid ${icon} text-6xl"></i>
                        </div>
                    `;
                }

                // Show Modal
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modalContent.classList.remove('scale-95', 'opacity-0');
                }, 10);
            })
            .catch(err => {
                console.error("Gagal memuat detail menu: ", err);
                alert("Gagal memuat detail menu.");
            });
    }

    function closeDetailModal() {
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    function incrementModalQty() {
        let current = parseInt(modalQty.value);
        if (current < maxStock) {
            modalQty.value = current + 1;
        }
    }

    function decrementModalQty() {
        let current = parseInt(modalQty.value);
        if (current > 1) {
            modalQty.value = current - 1;
        }
    }
</script>
@endsection
