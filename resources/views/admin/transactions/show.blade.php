@extends('layouts.admin')

@section('title', 'Detail Transaksi #' . $transaction->id . ' - Admin Dashboard')
@section('page_title', 'Detail Transaksi #' . $transaction->id)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    
    <!-- Detail Order & Items -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-orange-50 pb-6 gap-4">
                <div>
                    <h3 class="text-lg font-black text-warung-dark">Daftar Menu Hidangan</h3>
                    <p class="text-xs text-gray-400">Rincian menu yang dipesan oleh customer</p>
                </div>
                <div class="text-right">
                    <span class="text-xs text-gray-400 block">Waktu Pemesanan</span>
                    <span class="text-sm font-bold text-warung-brown">{{ $transaction->created_at->format('d M Y, H:i') }} WIB</span>
                </div>
            </div>
            
            <!-- Items Loop -->
            <div class="divide-y divide-orange-50">
                @foreach($transaction->details as $detail)
                    <div class="py-4 flex items-center justify-between first:pt-0 last:pb-0 gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-14 h-14 bg-orange-50 border border-orange-100 rounded-xl overflow-hidden shrink-0 flex items-center justify-center">
                                @if($detail->product && $detail->product->gambar && file_exists(public_path('images/menu/' . $detail->product->gambar)))
                                    <img src="{{ asset('images/menu/' . $detail->product->gambar) }}" alt="{{ $detail->product->nama_produk }}" class="w-full h-full object-cover">
                                @else
                                    <div class="text-warung-orange/60">
                                        @if($detail->product && $detail->product->category->nama_kategori == 'Makanan')
                                            <i class="fa-solid fa-bowl-food text-xl"></i>
                                        @elseif($detail->product && $detail->product->category->nama_kategori == 'Minuman')
                                            <i class="fa-solid fa-glass-water text-xl"></i>
                                        @elseif($detail->product && $detail->product->category->nama_kategori == 'Snack')
                                            <i class="fa-solid fa-cookie text-xl"></i>
                                        @else
                                            <i class="fa-solid fa-ice-cream text-xl"></i>
                                        @endif
                                    </div>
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
            
            <!-- Total Sum -->
            <div class="border-t border-orange-50 pt-6 flex justify-between items-center bg-warung-light/50 p-6 rounded-2xl">
                <span class="font-bold text-gray-500">Total Pembayaran</span>
                <span class="text-2xl font-black text-warung-orange">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Customer Info & Action Status -->
    <div class="space-y-6">
        <!-- Status Action Card -->
        <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-6">
            <h3 class="text-lg font-black text-warung-dark border-b border-orange-50 pb-4">Status Transaksi</h3>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-gray-500">Status Saat Ini:</span>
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

                <form method="POST" action="{{ route('admin.transactions.status', $transaction->id) }}" class="space-y-4 pt-4 border-t border-orange-50">
                    @csrf
                    @method('PATCH')
                    
                    <div class="space-y-2">
                        <label for="status_pesanan" class="text-xs font-bold text-gray-600 block">Ubah Status Ke:</label>
                        <select name="status_pesanan" id="status_pesanan" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors text-gray-600">
                            <option value="Pending" {{ $transaction->status_pesanan === 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Diproses" {{ $transaction->status_pesanan === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Selesai" {{ $transaction->status_pesanan === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Dibatalkan" {{ $transaction->status_pesanan === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-3 bg-warung-orange hover:bg-orange-600 text-white text-sm font-bold rounded-xl shadow-md transition-colors flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-rotate"></i>
                        <span>Perbarui Status</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Customer Detail Card -->
        <div class="bg-white rounded-3xl border border-orange-50 shadow-sm p-6 sm:p-8 space-y-4">
            <h3 class="text-lg font-black text-warung-dark border-b border-orange-50 pb-4">Informasi Customer</h3>
            
            <div class="space-y-3">
                <div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Nama</span>
                    <span class="text-sm font-bold text-warung-dark">{{ $transaction->user->name }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Email</span>
                    <span class="text-sm font-bold text-warung-brown">{{ $transaction->user->email }}</span>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.transactions.index') }}" class="w-full text-center block bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold px-6 py-3 rounded-xl text-sm transition-colors">
            <i class="fa-solid fa-arrow-left-long mr-1"></i> Kembali ke Transaksi
        </a>
    </div>

</div>
@endsection
