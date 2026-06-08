@extends('layouts.admin')

@section('title', 'Kelola Kategori - Admin Dashboard')
@section('page_title', 'Kelola Kategori')

@section('content')
<!-- Search & Actions -->
<div class="bg-white p-6 rounded-3xl border border-orange-50 shadow-sm flex flex-col sm:flex-row gap-4 items-center justify-between">
    <form method="GET" action="{{ route('admin.categories.index') }}" class="w-full sm:w-auto flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori..." class="pl-5 pr-12 py-3 bg-gray-50 border border-gray-100 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors w-full sm:w-64">
        
        <button type="submit" class="bg-warung-orange hover:bg-orange-600 text-white font-bold px-6 py-3 rounded-xl text-sm transition-colors">
            Cari
        </button>
    </form>
    
    <a href="{{ route('admin.categories.create') }}" class="w-full sm:w-auto text-center bg-warung-orange hover:bg-orange-600 text-white font-bold px-6 py-3 rounded-xl text-sm transition-all shadow-md flex items-center justify-center space-x-2">
        <i class="fa-solid fa-plus text-xs"></i>
        <span>Tambah Kategori</span>
    </a>
</div>

<!-- Categories Table -->
<div class="bg-white rounded-3xl border border-orange-50 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-warung-light border-b border-orange-50 text-xs font-bold text-gray-500 uppercase">
                    <th class="p-6">Nama Kategori</th>
                    <th class="p-6">Deskripsi</th>
                    <th class="p-6">Jumlah Produk</th>
                    <th class="p-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-orange-50 text-sm">
                @forelse($categories as $category)
                    <tr class="hover:bg-orange-50/20 transition-colors">
                        <td class="p-6">
                            <div class="font-bold text-warung-dark flex items-center space-x-2">
                                <div class="bg-orange-50 text-warung-orange w-8 h-8 rounded-lg flex items-center justify-center">
                                    @if($category->nama_kategori == 'Makanan')
                                        <i class="fa-solid fa-bowl-food text-sm"></i>
                                    @elseif($category->nama_kategori == 'Minuman')
                                        <i class="fa-solid fa-glass-water text-sm"></i>
                                    @elseif($category->nama_kategori == 'Snack')
                                        <i class="fa-solid fa-cookie text-sm"></i>
                                    @else
                                        <i class="fa-solid fa-ice-cream text-sm"></i>
                                    @endif
                                </div>
                                <span>{{ $category->nama_kategori }}</span>
                            </div>
                        </td>
                        <td class="p-6 text-gray-500 max-w-sm truncate">{{ $category->deskripsi ?? '-' }}</td>
                        <td class="p-6 font-bold text-warung-brown">{{ $category->products()->count() }} item</td>
                        <td class="p-6">
                            <div class="flex items-center justify-center space-x-2.5">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-xs font-bold text-warung-orange hover:text-orange-600 border border-warung-orange/20 hover:border-warung-orange px-3 py-2 rounded-xl transition-all">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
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
                        <td colspan="4" class="p-12 text-center text-gray-400">
                            <i class="fa-solid fa-tags text-4xl mb-3 block opacity-30"></i>
                            Kategori tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
        <div class="p-6 border-t border-orange-50 bg-warung-light">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
