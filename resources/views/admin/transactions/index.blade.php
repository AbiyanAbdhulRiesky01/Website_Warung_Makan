@extends('layouts.admin')

@section('title', 'Transaksi Pesanan - Admin Dashboard')
@section('page_title', 'Transaksi Pesanan Masuk')

@section('content')
<!-- Search and Filters -->
<div class="bg-white p-6 rounded-3xl border border-orange-50 shadow-sm flex flex-col sm:flex-row gap-4 items-center justify-between">
    <form method="GET" action="{{ route('admin.transactions.index') }}" class="w-full sm:w-auto flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, ID..." class="pl-5 pr-12 py-3 bg-gray-50 border border-gray-100 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors w-full sm:w-64">
        
        <select name="status" class="py-3 bg-gray-50 border border-gray-100 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors text-gray-600 px-4">
            <option value="">Semua Status</option>
            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
        
        <button type="submit" class="bg-warung-orange hover:bg-orange-600 text-white font-bold px-6 py-3 rounded-xl text-sm transition-colors">
            Filter
        </button>
    </form>
</div>

<!-- Transactions Table -->
<div class="bg-white rounded-3xl border border-orange-50 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-warung-light border-b border-orange-50 text-xs font-bold text-gray-500 uppercase">
                    <th class="p-6">ID Transaksi</th>
                    <th class="p-6">Pelanggan</th>
                    <th class="p-6">Tanggal Pesan</th>
                    <th class="p-6">Total Harga</th>
                    <th class="p-6">Status</th>
                    <th class="p-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-orange-50 text-sm">
                @forelse($transactions as $transaction)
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
                                <span>Detail Pesanan</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-12 text-center text-gray-400">
                            <i class="fa-solid fa-receipt text-4xl mb-3 block opacity-30"></i>
                            Transaksi tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
        <div class="p-6 border-t border-orange-50 bg-warung-light">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection
