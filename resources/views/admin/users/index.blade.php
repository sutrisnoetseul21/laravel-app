@extends('admin.layouts.admin')
@section('title', 'Manajemen Pengguna')

{{-- (BARU) Tambahkan style Tailwind & Font jika belum ada di layout utama --}}
@push('styles')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Inter', sans-serif;
    }
    .table-row {
        transition: all 0.2s ease;
    }
    .table-row:hover {
        background-color: #f8fafc;
    }
    .action-btn {
        transition: all 0.2s ease;
    }
    .action-btn:hover {
        transform: scale(1.05);
    }
    .status-badge {
        transition: all 0.2s ease;
    }
    /* Hapus 'container' bootstrap jika ada */
    .container {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
</style>
@endpush

@section('content')
<div class="bg-gray-50 p-6">
    <div class="max-w-7xl mx-auto">
        
        {{-- Header Section --}}
        <div class="mb-6 flex flex-col md:flex-row items-start md:items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">👥 Manajemen Pengguna</h1>
                <p class="text-gray-600">Kelola pengguna, role, dan grup</p>
            </div>
            {{-- (BARU) Tombol Tambah Pengguna --}}
            <a href="{{ route('admin.users.create') }}" class="mt-3 md:mt-0 bg-blue-600 text-white px-4 py-2 rounded-lg shadow-sm hover:bg-blue-700 transition-colors font-medium">
                + Tambah Pengguna Baru
            </a>
        </div>

        {{-- (BARU) Menampilkan notifikasi 'success' --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 shadow-sm" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        {{-- (BARU) Statistics Cards (Data dari $stats) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center"><span class="text-2xl">📋</span></div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Pengguna</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center"><span class="text-2xl">🛡️</span></div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Admin</p>
                        <p class="text-2xl font-bold text-green-600">{{ $stats['admin'] }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center"><span class="text-2xl">👤</span></div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total User</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $stats['user'] }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center"><span class="text-2xl">🏷️</span></div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Grup</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $stats['groups'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- (BARU) Filter Section --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
            <form action="{{ route('admin.users.index') }}" method="GET">
                <div class="flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-[200px]">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Cari Nama / Email</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label for="filter-role" class="block text-sm font-medium text-gray-700 mb-2">Filter Role</label>
                        <select name="role" id="filter-role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Role</option>
                            <option value="admin" @if(request('role') == 'admin') selected @endif>Admin</option>
                            <option value="user" @if(request('role') == 'user') selected @endif>User</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"> Filter </button>
                        <a href="{{ route('admin.users.index') }}" class="ml-2 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors"> Reset </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- (BARU) Users Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengguna</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grup</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Bergabung</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="users-table-body">
                        @forelse($users as $user)
                            @php
                                $roleColor = $user->role == 'admin' 
                                    ? 'bg-blue-100 text-blue-800' 
                                    : 'bg-gray-100 text-gray-800';
                            @endphp
                            <tr class="table-row">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full status-badge {{ $roleColor }} capitalize">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4" style="max-width: 300px;">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($user->groups->take(3) as $group) 
                                            <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-gray-200 text-gray-700">{{ $group->name }}</span>
                                        @empty
                                            <span class="text-gray-400 text-sm">-</span>
                                        @endforelse
                                        @if($user->groups->count() > 3)
                                            <span class="text-gray-500 text-sm">+{{ $user->groups->count() - 3 }} lagi</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $user->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.users.show', $user->id) }}" 
                                           class="action-btn bg-blue-100 text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-200 transition-colors flex items-center space-x-1 text-xs" 
                                           title="Lihat Riwayat Tes">
                                            <span>Lihat Riwayat</span>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user->id) }}" 
                                           class="action-btn bg-yellow-100 text-yellow-700 px-3 py-2 rounded-lg hover:bg-yellow-200 transition-colors flex items-center space-x-1 text-xs" 
                                           title="Edit User & Grup">
                                            <span>Edit Grup</span>
                                        </a>
                                        {{-- Tambahkan tombol hapus di sini jika perlu --}}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                        <p class="font-medium">Tidak ada pengguna ditemukan</p>
                                        @if(request('search') || request('role'))
                                            <p class="text-sm">Coba reset filter Anda.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Paginasi --}}
            @if($users->hasPages())
            <div class="p-4 bg-white border-t border-gray-200">
                {{ $users->links() }} {{-- Controller sudah menambahkan withQueryString() --}}
            </div>
            @endif
        </div>
    </div>
</div>

@endsection