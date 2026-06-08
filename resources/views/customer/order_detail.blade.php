@extends('layouts.customer')

@section('title', 'Detail Pesanan #' . $transaction->id . ' - Warung Makan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    
    <!-- Title Page & Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="space-y-2">
            <h1 class="text-3xl font-extrabold text-warung-dark tracking-tight">Detail Pesanan #{{ $transaction->id }}</h1>
            <p class="text-gray-500 text-sm">Rincian menu makanan yang Anda pesan.</p>
        </div>
        <a href="{{ route('order.history') }}" class="inline-flex items-center space-x-2 text-sm font-bold text-warung-brown hover:text-warung-orange transition-colors">
            <i class="fa-solid fa-arrow-left-long"></i>
            <span>Kembali ke Riwayat</span>
        </a>
    </div>

    <!-- Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <!-- Ordered Items Summary -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-6">
                <div class="border-b border-orange-50 pb-6">
                    <h3 class="text-lg font-black text-warung-dark">Daftar Menu Hidangan</h3>
                    <p class="text-xs text-gray-400">Daftar makanan & minuman yang dibeli</p>
                </div>
                
                <div class="divide-y divide-orange-50">
                    @foreach($transaction->details as $detail)
                        <div class="py-4 flex items-center justify-between first:pt-0 last:pb-0 gap-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 bg-orange-50 border border-orange-100 rounded-xl overflow-hidden shrink-0 flex items-center justify-center text-warung-orange/60">
                                    @if($detail->product && $detail->product->gambar && file_exists(public_path('images/menu/' . $detail->product->gambar)))
                                        <img src="{{ asset('images/menu/' . $detail->product->gambar) }}" alt="{{ $detail->product->nama_produk }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fa-solid fa-bowl-food text-xl"></i>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-warung-dark text-sm sm:text-base">{{ $detail->product ? $detail->product->nama_produk : 'Menu Dihapus' }}</h4>
                                    <p class="text-xs text-gray-400">Rp {{ number_format($detail->harga, 0, ',', '.') }} x {{ $detail->qty }} porsi</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-extrabold text-warung-dark">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Status / Payment Method Card -->
        <div class="space-y-6">
            <!-- Order status card -->
            <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-6">
                <h3 class="text-lg font-black text-warung-dark border-b border-orange-50 pb-4">Status Pesanan</h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-500">Status saat ini:</span>
                        @if($transaction->status_pesanan === 'Pending')
                            <span class="bg-orange-100 text-warung-orange text-xs font-bold px-3 py-1.5 rounded-full border border-orange-200">
                                {{ $transaction->status_pesanan }}
                            </span>
                        @elseif($transaction->status_pesanan === 'Diproses')
                            <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1.5 rounded-full border border-blue-200">
                                {{ $transaction->status_pesanan }}
                            </span>
                        @elseif($transaction->status_pesanan === 'Selesai')
                            <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1.5 rounded-full border border-emerald-200">
                                {{ $transaction->status_pesanan }}
                            </span>
                        @else
                            <span class="bg-rose-100 text-warung-red text-xs font-bold px-3 py-1.5 rounded-full border border-rose-200">
                                {{ $transaction->status_pesanan }}
                            </span>
                        @endif
                    </div>
                    
                    <div class="text-xs text-gray-400 leading-relaxed border-t border-orange-50 pt-4 space-y-2">
                        @if($transaction->status_pesanan === 'Pending')
                            <p class="font-semibold text-warung-orange"><i class="fa-solid fa-clock mr-1 animate-pulse"></i> Menunggu Konfirmasi</p>
                            <p>Pesanan Anda telah diterima dan sedang menunggu peninjauan oleh admin warung kami.</p>
                        @elseif($transaction->status_pesanan === 'Diproses')
                            <p class="font-semibold text-blue-700"><i class="fa-solid fa-kitchen-set mr-1 animate-bounce"></i> Sedang Dimasak</p>
                            <p>Koki kami sedang menyiapkan hidangan lezat pesanan Anda. Silakan tunggu sebentar.</p>
                        @elseif($transaction->status_pesanan === 'Selesai')
                            <p class="font-semibold text-emerald-700"><i class="fa-solid fa-circle-check mr-1"></i> Pesanan Selesai</p>
                            <p>Pesanan telah diserahkan/disajikan. Terima kasih telah berbelanja di Warung Makan kami!</p>
                        @else
                            <p class="font-semibold text-warung-red"><i class="fa-solid fa-ban mr-1"></i> Pesanan Dibatalkan</p>
                            <p>Maaf, pesanan Anda telah dibatalkan. Hubungi admin atau buat pesanan baru.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Total Card -->
            <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-6">
                <h3 class="text-lg font-black text-warung-dark border-b border-orange-50 pb-4">Total Pembayaran</h3>
                
                <div class="flex justify-between items-center bg-warung-light p-5 rounded-2xl border border-orange-50">
                    <span class="font-bold text-gray-500 text-sm">Total Belanja</span>
                    <span class="text-xl font-black text-warung-orange">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</span>
                </div>

                <div class="text-xs text-gray-400 text-center">
                    Metode Pembayaran: <strong class="text-warung-brown">Bayar di Kasir</strong>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
