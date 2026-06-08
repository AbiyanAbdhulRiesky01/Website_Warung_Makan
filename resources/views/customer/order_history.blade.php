@extends('layouts.customer')

@section('title', 'Riwayat Pesanan - Warung Makan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <!-- Title Page -->
    <div class="space-y-2">
        <h1 class="text-3xl font-extrabold text-warung-dark tracking-tight">Riwayat Pesanan Saya</h1>
        <p class="text-gray-500 text-sm">Lihat status pesanan makanan Anda dan riwayat pembelian sebelumnya.</p>
    </div>

    @if($transactions->isEmpty())
        <!-- Empty State -->
        <div class="bg-white rounded-3xl border border-orange-50 py-24 text-center space-y-5 shadow-sm">
            <div class="bg-orange-50 text-warung-orange w-24 h-24 rounded-full flex items-center justify-center text-4xl mx-auto">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="space-y-2">
                <h3 class="text-xl font-bold text-warung-dark">Belum Ada Riwayat Pesanan</h3>
                <p class="text-gray-500 text-sm max-w-sm mx-auto">Anda belum pernah melakukan pemesanan makanan atau minuman di warung kami.</p>
            </div>
            <a href="{{ route('menu') }}" class="inline-block px-8 py-4 bg-warung-orange hover:bg-orange-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                <i class="fa-solid fa-clipboard-list mr-2"></i> Pesan Sekarang
            </a>
        </div>
    @else
        <!-- Order History Table -->
        <div class="bg-white rounded-3xl border border-orange-50 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-warung-light border-b border-orange-50 text-xs font-bold text-gray-500 uppercase">
                            <th class="p-6">ID Transaksi</th>
                            <th class="p-6">Tanggal Transaksi</th>
                            <th class="p-6">Total Pembayaran</th>
                            <th class="p-6">Status Pesanan</th>
                            <th class="p-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-orange-50 text-sm">
                        @foreach($transactions as $transaction)
                            <tr class="hover:bg-orange-50/20 transition-colors">
                                <td class="p-6 font-bold text-warung-brown">#{{ $transaction->id }}</td>
                                <td class="p-6 text-gray-500">{{ $transaction->created_at->format('d M Y, H:i') }} WIB</td>
                                <td class="p-6 font-extrabold text-warung-dark">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
                                <td class="p-6">
                                    @if($transaction->status_pesanan === 'Pending')
                                        <span class="bg-orange-100 text-warung-orange text-xs font-bold px-3 py-1 rounded-full border border-orange-200">
                                            {{ $transaction->status_pesanan }}
                                        </span>
                                    @elseif($transaction->status_pesanan === 'Diproses')
                                        <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full border border-blue-200">
                                            {{ $transaction->status_pesanan }}
                                        </span>
                                    @elseif($transaction->status_pesanan === 'Selesai')
                                        <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full border border-emerald-200">
                                            {{ $transaction->status_pesanan }}
                                        </span>
                                    @else
                                        <span class="bg-rose-100 text-warung-red text-xs font-bold px-3 py-1 rounded-full border border-rose-200">
                                            {{ $transaction->status_pesanan }}
                                        </span>
                                    @endif
                                </td>
                                <td class="p-6 text-center">
                                    <a href="{{ route('order.detail', $transaction->id) }}" class="inline-flex items-center space-x-1 text-xs font-bold text-warung-orange hover:text-orange-600 border border-warung-orange/20 hover:border-warung-orange px-3.5 py-2.5 rounded-xl transition-all">
                                        <i class="fa-solid fa-eye"></i>
                                        <span>Detail Pesanan</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($transactions->hasPages())
                <div class="p-6 border-t border-orange-50 bg-warung-light">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
