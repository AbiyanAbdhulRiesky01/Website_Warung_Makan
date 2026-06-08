@extends('layouts.admin')

@section('title', 'Edit User - Admin Dashboard')
@section('page_title', 'Edit User: ' . $user->name)

@section('content')
<div class="max-w-2xl bg-white rounded-3xl border border-orange-50 shadow-sm p-8">
    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-6">
        @csrf
        @method('PATCH')
        
        <!-- Name -->
        <div class="space-y-2">
            <label for="name" class="text-sm font-bold text-gray-700 block">Nama Lengkap</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
            @error('name')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email -->
        <div class="space-y-2">
            <label for="email" class="text-sm font-bold text-gray-700 block">Alamat Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
            @error('email')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Role -->
        <div class="space-y-2">
            <label for="role" class="text-sm font-bold text-gray-700 block">Role Akun</label>
            @if($user->id === auth()->id())
                <input type="hidden" name="role" value="{{ $user->role }}">
                <select disabled class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-500 cursor-not-allowed">
                    <option value="admin" selected>Admin (Anda tidak bisa mengubah role sendiri)</option>
                </select>
            @else
                <select name="role" id="role" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors text-gray-600">
                    <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            @endif
            @error('role')
                <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password (Optional) -->
        <div class="bg-orange-50/50 p-6 rounded-2xl border border-orange-100 space-y-4">
            <div class="text-xs font-bold text-warung-brown">Ganti Password (Kosongkan jika tidak ingin diubah)</div>
            
            <div class="space-y-2">
                <label for="password" class="text-xs font-bold text-gray-600 block">Password Baru</label>
                <input type="password" name="password" id="password" class="w-full px-4 py-3 bg-white border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
                @error('password')
                    <span class="text-xs text-warung-red font-semibold block">{{ $message }}</span>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="password_confirmation" class="text-xs font-bold text-gray-600 block">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-3 bg-white border border-gray-200 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors">
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center space-x-4 pt-4 border-t border-orange-50">
            <button type="submit" class="bg-warung-orange hover:bg-orange-600 text-white font-bold px-6 py-3.5 rounded-xl text-sm shadow-md transition-colors">
                <i class="fa-solid fa-floppy-disk mr-1"></i> Perbarui User
            </button>
            <a href="{{ route('admin.users.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold px-6 py-3.5 rounded-xl text-sm transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
