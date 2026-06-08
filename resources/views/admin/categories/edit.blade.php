@extends('layouts.admin')

@section('title', 'Edit Kategori - Admin Dashboard')
@section('page_title', 'Edit Kategori: ' . $category->nama_kategori)

@section('content')
<div class="max-w-2xl bg-white rounded-3xl border border-orange-50 shadow-sm p-8">
    <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" class="space-y-6">
        @csrf
        @method('PATCH')
        
        <!-- Category Name -->
        <div class="space-y-2">
            <label for="nama_kategori" class="text-sm font-bold text-gray-700 block">Nama Kategori</label>
            <input type="text" name="nama_kategori" id="nama_kategori" value="{{ old('nama_kategori', $category->nama_kategori) }}" required placeholder="Contoh: Makanan Utama, Paket Hemat..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
            @error('nama_kategori')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Description -->
        <div class="space-y-2">
            <label for="deskripsi" class="text-sm font-bold text-gray-700 block">Deskripsi Singkat</label>
            <textarea name="deskripsi" id="deskripsi" rows="4" placeholder="Tulis deskripsi kategori di sini..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">{{ old('deskripsi', $category->deskripsi) }}</textarea>
            @error('deskripsi')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center space-x-4 pt-4 border-t border-orange-50">
            <button type="submit" class="bg-warung-orange hover:bg-orange-600 text-white font-bold px-6 py-3.5 rounded-xl text-sm shadow-md transition-colors">
                <i class="fa-solid fa-floppy-disk mr-1"></i> Perbarui Kategori
            </button>
            <a href="{{ route('admin.categories.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold px-6 py-3.5 rounded-xl text-sm transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
