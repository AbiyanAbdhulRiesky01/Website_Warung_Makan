@extends('layouts.admin')

@section('title', 'Tambah Produk - Admin Dashboard')
@section('page_title', 'Tambah Produk Menu Hidangan')

@section('content')
<div class="max-w-2xl bg-white rounded-3xl border border-orange-50 shadow-sm p-8">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <!-- Category -->
        <div class="space-y-2">
            <label for="category_id" class="text-sm font-bold text-gray-700 block">Kategori Menu</label>
            <select name="category_id" id="category_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors text-gray-600">
                <option value="">Pilih Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
                @endforeach
            </select>
            @error('category_id')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Product Name -->
        <div class="space-y-2">
            <label for="nama_produk" class="text-sm font-bold text-gray-700 block">Nama Menu Hidangan</label>
            <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk') }}" required placeholder="Contoh: Nasi Liwet Gurih, Es Cendol Manis..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
            @error('nama_produk')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Description -->
        <div class="space-y-2">
            <label for="deskripsi" class="text-sm font-bold text-gray-700 block">Deskripsi Menu</label>
            <textarea name="deskripsi" id="deskripsi" rows="3" placeholder="Tulis rincian menu hidangan di sini..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Price -->
            <div class="space-y-2">
                <label for="harga" class="text-sm font-bold text-gray-700 block">Harga (Rp)</label>
                <input type="number" name="harga" id="harga" value="{{ old('harga') }}" required min="0" placeholder="Contoh: 15000" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
                @error('harga')
                    <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Stock -->
            <div class="space-y-2">
                <label for="stok" class="text-sm font-bold text-gray-700 block">Stok Porsi</label>
                <input type="number" name="stok" id="stok" value="{{ old('stok') }}" required min="0" placeholder="Contoh: 50" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
                @error('stok')
                    <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Image Upload -->
        <div class="space-y-2">
            <label for="gambar_file" class="text-sm font-bold text-gray-700 block">Foto Menu Hidangan</label>
            <div class="flex items-center space-x-4">
                <input type="file" name="gambar_file" id="gambar_file" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-orange-50 file:text-warung-orange hover:file:bg-orange-100 transition-colors">
            </div>
            <p class="text-[11px] text-gray-400">Format yang diterima: JPG, JPEG, PNG, GIF. Maksimal ukuran 2MB.</p>
            @error('gambar_file')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center space-x-4 pt-4 border-t border-orange-50">
            <button type="submit" class="bg-warung-orange hover:bg-orange-600 text-white font-bold px-6 py-3.5 rounded-xl text-sm shadow-md transition-colors">
                <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Produk
            </button>
            <a href="{{ route('admin.products.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold px-6 py-3.5 rounded-xl text-sm transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
