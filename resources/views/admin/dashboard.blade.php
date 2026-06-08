@extends('layouts.admin')

@section('title', 'Admin Dashboard - Warung Makan')
@section('page_title', 'Dashboard Overview')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Card 1: Sales -->
    <div class="bg-white p-6 rounded-3xl border border-orange-50 shadow-sm flex items-center justify-between group hover:shadow-md transition-all duration-300">
        <div class="space-y-2">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest block">Total Pendapatan</span>
            <h3 class="text-2xl font-black text-warung-dark">Rp {{ number_format($totalSales, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-orange-50 text-warung-orange p-4 rounded-2xl group-hover:bg-warung-orange group-hover:text-white transition-all duration-300">
            <i class="fa-solid fa-rupiah-sign text-xl"></i>
        </div>
    </div>

    <!-- Card 2: Orders -->
    <div class="bg-white p-6 rounded-3xl border border-orange-50 shadow-sm flex items-center justify-between group hover:shadow-md transition-all duration-300">
        <div class="space-y-2">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest block">Total Pesanan</span>
            <h3 class="text-2xl font-black text-warung-dark">{{ $totalOrders }}</h3>
        </div>
        <div class="bg-amber-50 text-warung-brown p-4 rounded-2xl group-hover:bg-warung-brown group-hover:text-white transition-all duration-300">
            <i class="fa-solid fa-receipt text-xl"></i>
        </div>
    </div>

    <!-- Card 3: Products -->
    <div class="bg-white p-6 rounded-3xl border border-orange-50 shadow-sm flex items-center justify-between group hover:shadow-md transition-all duration-300">
        <div class="space-y-2">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest block">Total Menu</span>
            <h3 class="text-2xl font-black text-warung-dark">{{ $totalProducts }}</h3>
        </div>
        <div class="bg-orange-50 text-warung-orange p-4 rounded-2xl group-hover:bg-warung-orange group-hover:text-white transition-all duration-300">
            <i class="fa-solid fa-bowl-food text-xl"></i>
        </div>
    </div>

    <!-- Card 4: Customers -->
    <div class="bg-white p-6 rounded-3xl border border-orange-50 shadow-sm flex items-center justify-between group hover:shadow-md transition-all duration-300">
        <div class="space-y-2">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest block">Total Customer</span>
            <h3 class="text-2xl font-black text-warung-dark">{{ $totalUsers }}</h3>
        </div>
        <div class="bg-red-50 text-warung-red p-4 rounded-2xl group-hover:bg-warung-red group-hover:text-white transition-all duration-300">
            <i class="fa-solid fa-users text-xl"></i>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="bg-white rounded-3xl border border-orange-50 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-orange-50 flex items-center justify-between">
        <h3 class="text-lg font-black text-warung-dark">Pesanan Terbaru</h3>
        <a href="{{ route('admin.transactions.index') }}" class="text-xs font-bold text-warung-orange hover:text-orange-600 transition-colors">
            Lihat Semua Pesanan <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-warung-light border-b border-orange-50 text-xs font-bold text-gray-500 uppercase">
                    <th class="p-6">ID Transaksi</th>
                    <th class="p-6">Pelanggan</th>
                    <th class="p-6">Tanggal</th>
                    <th class="p-6">Total Harga</th>
                    <th class="p-6">Status</th>
                    <th class="p-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-orange-50 text-sm">
                @forelse($recentTransactions as $transaction)
                    <tr class="hover:bg-orange-50/20 transition-colors">
                        <td class="p-6 font-bold text-warung-brown">#{{ $transaction->id }}</td>
                        <td class="p-6">
                            <div class="font-bold text-warung-dark">{{ $transaction->user->name }}</div>
                            <div class="text-xs text-gray-400">{{ $transaction->user->email }}</div>
                        </td>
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
                            <a href="{{ route('admin.transactions.show', $transaction->id) }}" class="inline-flex items-center space-x-1 text-xs font-bold text-warung-orange hover:text-orange-600 border border-warung-orange/20 hover:border-warung-orange px-3 py-2 rounded-xl transition-all">
                                <i class="fa-solid fa-eye"></i>
                                <span>Detail</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-12 text-center text-gray-400">
                            <i class="fa-solid fa-receipt text-4xl mb-3 block opacity-30"></i>
                            Belum ada transaksi saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
