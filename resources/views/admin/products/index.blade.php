@extends('layouts.admin')

@section('title', 'Kelola Produk - Admin Dashboard')
@section('page_title', 'Kelola Produk')

@section('content')
<!-- Search & Filter Actions -->
<div class="bg-white p-6 rounded-3xl border border-orange-50 shadow-sm flex flex-col lg:flex-row gap-4 items-center justify-between">
    <form method="GET" action="{{ route('admin.products.index') }}" class="w-full lg:w-auto flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama menu hidangan..." class="pl-5 pr-12 py-3 bg-gray-50 border border-gray-100 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors w-full sm:w-64">
        
        <select name="category" class="py-3 bg-gray-50 border border-gray-100 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors text-gray-600 px-4">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
            @endforeach
        </select>
        
        <button type="submit" class="bg-warung-orange hover:bg-orange-600 text-white font-bold px-6 py-3 rounded-xl text-sm transition-colors">
            Filter
        </button>
    </form>
    
    <a href="{{ route('admin.products.create') }}" class="w-full lg:w-auto text-center bg-warung-orange hover:bg-orange-600 text-white font-bold px-6 py-3 rounded-xl text-sm transition-all shadow-md flex items-center justify-center space-x-2">
        <i class="fa-solid fa-plus text-xs"></i>
        <span>Tambah Produk Menu</span>
    </a>
</div>

<!-- Products Table -->
<div class="bg-white rounded-3xl border border-orange-50 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-warung-light border-b border-orange-50 text-xs font-bold text-gray-500 uppercase">
                    <th class="p-6">Menu Hidangan</th>
                    <th class="p-6">Kategori</th>
                    <th class="p-6">Harga</th>
                    <th class="p-6">Stok</th>
                    <th class="p-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-orange-50 text-sm">
                @forelse($products as $product)
                    <tr class="hover:bg-orange-50/20 transition-colors">
                        <!-- Product Info (Image & Title) -->
                        <td class="p-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 bg-orange-50 rounded-xl overflow-hidden shrink-0 border border-orange-100 flex items-center justify-center">
                                    @if($product->gambar && file_exists(public_path('images/menu/' . $product->gambar)))
                                        <img src="{{ asset('images/menu/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="text-warung-orange/60">
                                            @if($product->category->nama_kategori == 'Makanan')
                                                <i class="fa-solid fa-bowl-food text-xl"></i>
                                            @elseif($product->category->nama_kategori == 'Minuman')
                                                <i class="fa-solid fa-glass-water text-xl"></i>
                                            @elseif($product->category->nama_kategori == 'Snack')
                                                <i class="fa-solid fa-cookie text-xl"></i>
                                            @else
                                                <i class="fa-solid fa-ice-cream text-xl"></i>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-warung-dark">{{ $product->nama_produk }}</div>
                                    <div class="text-xs text-gray-400 max-w-xs truncate">{{ $product->deskripsi }}</div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Category -->
                        <td class="p-6">
                            <span class="bg-amber-50 text-warung-brown text-xs font-bold px-3 py-1 rounded-full border border-amber-200">
                                {{ $product->category->nama_kategori }}
                            </span>
                        </td>
                        
                        <!-- Price -->
                        <td class="p-6 font-extrabold text-warung-dark">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </td>
                        
                        <!-- Stock -->
                        <td class="p-6">
                            <span class="font-bold {{ $product->stok > 10 ? 'text-emerald-600' : ($product->stok > 0 ? 'text-warung-orange' : 'text-warung-red') }}">
                                {{ $product->stok }} porsi
                            </span>
                        </td>
                        
                        <!-- Action Buttons -->
                        <td class="p-6">
                            <div class="flex items-center justify-center space-x-2.5">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="text-xs font-bold text-warung-orange hover:text-orange-600 border border-warung-orange/20 hover:border-warung-orange px-3 py-2 rounded-xl transition-all">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-warung-red hover:bg-red-50 border border-warung-red/20 px-3 py-2 rounded-xl transition-all">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-gray-400">
                            <i class="fa-solid fa-bowl-food text-4xl mb-3 block opacity-30"></i>
                            Produk menu tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div class="p-6 border-t border-orange-50 bg-warung-light">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
