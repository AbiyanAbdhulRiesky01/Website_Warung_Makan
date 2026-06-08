@extends('layouts.customer')

@section('title', 'Checkout Pesanan - Warung Makan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <!-- Title Page -->
    <div class="space-y-2">
        <h1 class="text-3xl font-extrabold text-warung-dark tracking-tight">Checkout Pesanan</h1>
        <p class="text-gray-500 text-sm">Tinjau kembali rincian pesanan Anda sebelum membuat pesanan.</p>
    </div>

    <!-- Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <!-- Order Items Summary & Billing -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Items Detail -->
            <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-6">
                <h3 class="text-lg font-black text-warung-dark border-b border-orange-50 pb-4">Rincian Hidangan</h3>
                
                <div class="divide-y divide-orange-50">
                    @foreach($cart as $item)
                        <div class="py-4 flex items-center justify-between first:pt-0 last:pb-0 gap-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 bg-orange-50 border border-orange-100 rounded-xl overflow-hidden shrink-0 flex items-center justify-center text-warung-orange/60">
                                    @if($item['gambar'] && file_exists(public_path('images/menu/' . $item['gambar'])))
                                        <img src="{{ asset('images/menu/' . $item['gambar']) }}" alt="{{ $item['nama_produk'] }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fa-solid fa-bowl-food text-xl"></i>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-warung-dark text-sm sm:text-base">{{ $item['nama_produk'] }}</h4>
                                    <p class="text-xs text-gray-400">Rp {{ number_format($item['harga'], 0, ',', '.') }} x {{ $item['qty'] }} porsi</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-extrabold text-warung-dark">Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Payment Method / Notes -->
            <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-4">
                <h3 class="text-lg font-black text-warung-dark border-b border-orange-50 pb-4">Metode Pembayaran</h3>
                <div class="bg-orange-50/50 p-5 rounded-2xl border border-orange-100 flex items-start space-x-3.5">
                    <div class="bg-warung-orange text-white p-2 rounded-xl mt-0.5">
                        <i class="fa-solid fa-money-bill-wave text-base"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-warung-dark text-sm">Bayar Langsung Di Kasir (Tunai / QRIS)</h4>
                        <p class="text-xs text-gray-500 leading-relaxed mt-1">Silakan lakukan pembayaran langsung di kasir Warung Makan dengan menyebutkan nomor/ID transaksi Anda setelah pesanan berhasil dikonfirmasi.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checkout Actions & Confirm Card -->
        <div class="space-y-6">
            <!-- Profile Info Card -->
            <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-4">
                <h3 class="text-lg font-black text-warung-dark border-b border-orange-50 pb-4">Informasi Pelanggan</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-xs text-gray-400 block font-semibold">Nama Pemesan:</span>
                        <span class="font-bold text-warung-dark">{{ Auth::user()->name }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block font-semibold">Email:</span>
                        <span class="font-bold text-warung-brown">{{ Auth::user()->email }}</span>
                    </div>
                </div>
            </div>

            <!-- Confirm Order Card -->
            <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-6">
                <h3 class="text-lg font-black text-warung-dark border-b border-orange-50 pb-4">Total Pembayaran</h3>
                
                <div class="flex justify-between items-center bg-warung-light p-5 rounded-2xl border border-orange-50">
                    <span class="font-bold text-gray-500 text-sm">Total Tagihan</span>
                    <span class="text-2xl font-black text-warung-orange">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <form method="POST" action="{{ route('cart.storeOrder') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="w-full py-4 bg-warung-orange hover:bg-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Konfirmasi & Buat Pesanan</span>
                    </button>
                </form>

                <a href="{{ route('cart.index') }}" class="w-full text-center block bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold px-6 py-3.5 rounded-xl text-sm transition-colors">
                    Kembali ke Keranjang
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
