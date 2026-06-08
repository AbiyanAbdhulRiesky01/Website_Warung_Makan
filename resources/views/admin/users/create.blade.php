@extends('layouts.admin')

@section('title', 'Tambah User - Admin Dashboard')
@section('page_title', 'Tambah User Baru')

@section('content')
<div class="max-w-2xl bg-white rounded-3xl border border-orange-50 shadow-sm p-8">
    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
        @csrf
        
        <!-- Name -->
        <div class="space-y-2">
            <label for="name" class="text-sm font-bold text-gray-700 block">Nama Lengkap</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
            @error('name')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email -->
        <div class="space-y-2">
            <label for="email" class="text-sm font-bold text-gray-700 block">Alamat Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
            @error('email')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Role -->
        <div class="space-y-2">
            <label for="role" class="text-sm font-bold text-gray-700 block">Role Akun</label>
            <select name="role" id="role" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors text-gray-600">
                <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            @error('role')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <label for="password" class="text-sm font-bold text-gray-700 block">Password</label>
            <input type="password" name="password" id="password" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
            @error('password')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
            <label for="password_confirmation" class="text-sm font-bold text-gray-700 block">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center space-x-4 pt-4 border-t border-orange-50">
            <button type="submit" class="bg-warung-orange hover:bg-orange-600 text-white font-bold px-6 py-3.5 rounded-xl text-sm shadow-md transition-colors">
                <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan User
            </button>
            <a href="{{ route('admin.users.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold px-6 py-3.5 rounded-xl text-sm transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
