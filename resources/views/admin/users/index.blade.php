@extends('layouts.admin')

@section('title', 'Kelola User - Admin Dashboard')
@section('page_title', 'Kelola User')

@section('content')
<!-- Search & Actions -->
<div class="bg-white p-6 rounded-3xl border border-orange-50 shadow-sm flex flex-col sm:flex-row gap-4 items-center justify-between">
    <form method="GET" action="{{ route('admin.users.index') }}" class="w-full sm:w-auto flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="pl-5 pr-12 py-3 bg-gray-50 border border-gray-100 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors w-full sm:w-64">
        
        <select name="role" class="py-3 bg-gray-50 border border-gray-100 focus:border-warung-orange focus:ring-warung-orange rounded-xl text-sm transition-colors text-gray-600 px-4">
            <option value="">Semua Role</option>
            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option>
        </select>
        
        <button type="submit" class="bg-warung-orange hover:bg-orange-600 text-white font-bold px-6 py-3 rounded-xl text-sm transition-colors">
            Filter
        </button>
    </form>
    
    <a href="{{ route('admin.users.create') }}" class="w-full sm:w-auto text-center bg-warung-orange hover:bg-orange-600 text-white font-bold px-6 py-3 rounded-xl text-sm transition-all shadow-md flex items-center justify-center space-x-2">
        <i class="fa-solid fa-user-plus text-xs"></i>
        <span>Tambah User</span>
    </a>
</div>

<!-- Users Table -->
<div class="bg-white rounded-3xl border border-orange-50 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-warung-light border-b border-orange-50 text-xs font-bold text-gray-500 uppercase">
                    <th class="p-6">Nama</th>
                    <th class="p-6">Email</th>
                    <th class="p-6">Role</th>
                    <th class="p-6">Terdaftar Pada</th>
                    <th class="p-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-orange-50 text-sm">
                @forelse($users as $user)
                    <tr class="hover:bg-orange-50/20 transition-colors">
                        <td class="p-6">
                            <div class="font-bold text-warung-dark flex items-center space-x-2">
                                <span>{{ $user->name }}</span>
                                @if($user->id === auth()->id())
                                    <span class="bg-amber-100 text-warung-brown text-[10px] font-bold px-2 py-0.5 rounded-full border border-orange-200">Saya</span>
                                @endif
                            </div>
                        </td>
                        <td class="p-6 text-gray-600">{{ $user->email }}</td>
                        <td class="p-6">
                            @if($user->role === 'admin')
                                <span class="bg-orange-100 text-warung-orange text-xs font-bold px-3 py-1 rounded-full border border-orange-200">
                                    Admin
                                </span>
                            @else
                                <span class="bg-amber-50 text-warung-brown text-xs font-bold px-3 py-1 rounded-full border border-amber-200">
                                    Customer
                                </span>
                            @endif
                        </td>
                        <td class="p-6 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="p-6">
                            <div class="flex items-center justify-center space-x-2.5">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="text-xs font-bold text-warung-orange hover:text-orange-600 border border-warung-orange/20 hover:border-warung-orange px-3 py-2 rounded-xl transition-all">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-warung-red hover:bg-red-50 border border-warung-red/20 px-3 py-2 rounded-xl transition-all">
                                            <i class="fa-solid fa-trash-can"></i> Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-gray-400">
                            <i class="fa-solid fa-users text-4xl mb-3 block opacity-30"></i>
                            User tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="p-6 border-t border-orange-50 bg-warung-light">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
