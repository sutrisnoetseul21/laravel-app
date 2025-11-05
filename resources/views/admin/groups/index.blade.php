@extends('admin.layouts.admin')
@section('title', 'Manajemen Grup')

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
        
        {{-- Header Section & Tombol Tambah --}}
        <div class="mb-6 flex flex-col md:flex-row items-start md:items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">🏷️ Manajemen Grup</h1>
                <p class="text-gray-600">Kelola grup untuk pengguna</p>
            </div>
            <a href="{{ route('admin.groups.create') }}" class="mt-3 md:mt-0 bg-blue-600 text-white px-4 py-2 rounded-lg shadow-sm hover:bg-blue-700 transition-colors font-medium">
                + Tambah Grup Baru
            </a>
        </div>

        {{-- Notifikasi --}}
        @include('admin.partials.alerts') {{-- Ini akan menampilkan notifikasi sukses/error Anda --}}

        {{-- Statistics Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center"><span class="text-2xl">🏷️</span></div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Grup</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_groups'] }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center"><span class="text-2xl">👥</span></div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Pengguna</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
            <form action="{{ route('admin.groups.index') }}" method="GET">
                <div class="flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-[250px]">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Cari Nama Grup</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"> Filter </button>
                        <a href="{{ route('admin.groups.index') }}" class="ml-2 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors"> Reset </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Groups Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Grup</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Anggota</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="groups-table-body">
                        @forelse($groups as $group)
                            <tr class="table-row">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $group->name }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-600">{{ Str::limit($group->description, 70) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $group->users_count }} Anggota</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        {{-- Tombol Kelola Anggota --}}
                                        <a href="{{ route('admin.groups.members', $group->id) }}" 
                                           class="bg-blue-100 text-blue-700 px-3 py-2 rounded-lg hover:bg-blue-200 transition-colors text-xs font-medium" 
                                           title="Kelola Anggota">
                                            Kelola Anggota
                                        </a>
                                        
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.groups.edit', $group->id) }}" 
                                           class="bg-yellow-100 text-yellow-700 px-3 py-2 rounded-lg hover:bg-yellow-200 transition-colors text-xs" 
                                           title="Edit Grup">
                                            Edit
                                        </a>
                                        
                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('admin.groups.destroy', $group->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus grup ini? User di dalamnya tidak akan terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-red-100 text-red-700 px-3 py-2 rounded-lg hover:bg-red-200 transition-colors text-xs" 
                                                    title="Hapus Grup">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-1.657-.672-3.157-1.757-4.243M12 14c-1.657 0-3-1.343-3-3s1.343-3 3-3 3 1.343 3 3-1.343 3-3 3zM6 10a2 2 0 11-4 0 2 2 0 014 0zM6 10c0 1.105.895 2 2 2m-2-2c0-1.105.895-2 2-2m0 4c-1.105 0-2-.895-2-2m2 2c1.105 0 2-.895 2-2m-2 2v2m0-6V4m6 6v-2m0 6V6"></path></svg>
                                        <p class="font-medium">Tidak ada grup ditemukan</d>
                                        @if(request('search'))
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
            @if($groups->hasPages())
            <div class="p-4 bg-white border-t border-gray-200">
                {{ $groups->links() }} {{-- Controller sudah menambahkan withQueryString() --}}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection