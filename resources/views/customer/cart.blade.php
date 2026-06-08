@extends('layouts.customer')

@section('title', 'Keranjang Belanja - Warung Makan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <!-- Title Page -->
    <div class="space-y-2">
        <h1 class="text-3xl font-extrabold text-warung-dark tracking-tight">Keranjang Belanja</h1>
        <p class="text-gray-500 text-sm">Kelola hidangan yang Anda pilih sebelum melakukan checkout.</p>
    </div>

    @if(empty($cart))
        <!-- Empty State -->
        <div class="bg-white rounded-3xl border border-orange-50 py-24 text-center space-y-5 shadow-sm">
            <div class="bg-orange-50 text-warung-orange w-24 h-24 rounded-full flex items-center justify-center text-4xl mx-auto">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <div class="space-y-2">
                <h3 class="text-xl font-bold text-warung-dark">Keranjang Belanja Kosong</h3>
                <p class="text-gray-500 text-sm max-w-sm mx-auto">Anda belum menambahkan makanan atau minuman apapun ke keranjang Anda.</p>
            </div>
            <a href="{{ route('menu') }}" class="inline-block px-8 py-4 bg-warung-orange hover:bg-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                <i class="fa-solid fa-clipboard-list mr-2"></i> Lihat Menu Hidangan
            </a>
        </div>
    @else
        <!-- Cart Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <!-- Cart Items List -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-6">
                    <div class="divide-y divide-orange-50" id="cart-items-container">
                        @foreach($cart as $item)
                            <div class="py-6 flex flex-col sm:flex-row items-start sm:items-center justify-between first:pt-0 last:pb-0 gap-6" id="cart-item-{{ $item['id'] }}">
                                
                                <!-- Product Details -->
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 bg-orange-50 border border-orange-100 rounded-xl overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($item['gambar'] && file_exists(public_path('images/menu/' . $item['gambar'])))
                                            <img src="{{ asset('images/menu/' . $item['gambar']) }}" alt="{{ $item['nama_produk'] }}" class="w-full h-full object-cover">
                                        @else
                                            <!-- Fallback icon -->
                                            <div class="text-warung-orange/60">
                                                <i class="fa-solid fa-bowl-food text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-warung-dark text-base">{{ $item['nama_produk'] }}</h4>
                                        <p class="text-xs text-warung-orange font-bold">Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                                    </div>
                                </div>

                                <!-- Quantity Controller and Actions -->
                                <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto gap-8">
                                    <!-- Qty input -->
                                    <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-gray-50">
                                        <button type="button" onclick="changeQty({{ $item['id'] }}, -1)" class="px-3.5 py-2 text-gray-500 hover:bg-gray-200 transition-colors font-bold text-sm">-</button>
                                        <input type="number" id="qty-input-{{ $item['id'] }}" value="{{ $item['qty'] }}" min="1" onchange="updateCartQty({{ $item['id'] }}, this.value)" class="w-10 text-center bg-transparent border-none focus:ring-0 p-0 text-xs font-bold text-warung-dark">
                                        <button type="button" onclick="changeQty({{ $item['id'] }}, 1)" class="px-3.5 py-2 text-gray-500 hover:bg-gray-200 transition-colors font-bold text-sm">+</button>
                                    </div>

                                    <!-- Subtotal & Delete -->
                                    <div class="flex items-center space-x-4">
                                        <div class="text-right min-w-[80px]">
                                            <span class="text-xs text-gray-400 block">Subtotal</span>
                                            <span class="font-extrabold text-warung-dark text-sm sm:text-base" id="subtotal-{{ $item['id'] }}">
                                                Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <form method="POST" action="{{ route('cart.remove', $item['id']) }}">
                                            @csrf
                                            <button type="submit" class="text-warung-red hover:bg-red-50 p-2.5 rounded-xl transition-colors" title="Hapus dari keranjang">
                                                <i class="fa-solid fa-trash-can text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-6">
                <h3 class="text-lg font-black text-warung-dark border-b border-orange-50 pb-4">Ringkasan Pesanan</h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>Total Makanan/Minuman</span>
                        <span class="font-bold text-warung-dark" id="cart-item-count">{{ count($cart) }} Item</span>
                    </div>
                    
                    <div class="border-t border-orange-50 pt-4 flex justify-between items-center">
                        <span class="font-bold text-warung-dark">Total Belanja</span>
                        <span class="text-xl font-black text-warung-orange" id="cart-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="{{ route('cart.checkout') }}" class="w-full text-center block py-4 bg-warung-orange hover:bg-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                        <i class="fa-solid fa-cash-register mr-1"></i> Lanjutkan ke Checkout
                    </a>
                </div>
            </div>

        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function changeQty(productId, amount) {
        const input = document.getElementById('qty-input-' + productId);
        let val = parseInt(input.value) + amount;
        if (val < 1) val = 1;
        input.value = val;
        updateCartQty(productId, val);
    }

    function updateCartQty(productId, qty) {
        if (qty < 1) {
            qty = 1;
            document.getElementById('qty-input-' + productId).value = 1;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch(`/cart/update/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ qty: qty })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw err; });
            }
            return response.json();
        })
        .then(data => {
            if(data.success) {
                // Update subtotal
                document.getElementById('subtotal-' + productId).innerText = data.subtotal;
                // Update total
                document.getElementById('cart-total').innerText = data.total;
            }
        })
        .catch(err => {
            console.error(err);
            if (err.message) {
                alert(err.message);
            } else {
                alert("Gagal memperbarui kuantitas produk. Silakan periksa stok.");
            }
            // Reload page to reset values to correct state
            window.location.reload();
        });
    }
</script>
@endsection
