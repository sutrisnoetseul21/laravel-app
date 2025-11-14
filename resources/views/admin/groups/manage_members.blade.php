@extends('admin.layouts.admin')
@section('title', 'Kelola Anggota: ' . $group->name)

@push('styles')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Inter', sans-serif;
    }
    .container {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
</style>
@endpush

@section('content')
<div class="bg-gray-50 p-4 md:p-6 min-h-screen">
    <div class="max-w-7xl mx-auto">
        
        {{-- Header Halaman & Tombol Kembali --}}
        <div class="mb-6 flex flex-col md:flex-row items-start md:items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-1">Kelola Anggota Grup</h1>
                <p class="text-gray-600">Grup: <span class="font-medium text-blue-600">{{ $group->name }}</span></p>
            </div>
            <a href="{{ route('admin.groups.index') }}" class="mt-3 md:mt-0 bg-white text-gray-700 px-4 py-2 rounded-lg shadow-sm border border-gray-300 hover:bg-gray-50 transition-colors text-sm font-medium">
                &larr; Kembali ke Daftar Grup
            </a>
        </div>

        {{-- Notifikasi Sukses --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 shadow-sm" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Layout 2 Kolom --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- KOLOM KIRI: ANGGOTA SAAT INI --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Anggota Saat Ini ({{ $group->users->count() }})
                    </h3>
                </div>
                
                {{-- Daftar Anggota --}}
                <div class="divide-y divide-gray-200">
                    @forelse($group->users as $member)
                        <div class="p-4 flex justify-between items-center">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $member->name }}</p>
                                <p class="text-sm text-gray-500">{{ $member->email }}</p>
                            </div>
                            {{-- Form untuk Keluarkan Anggota --}}
                            <form action="{{ route('admin.groups.removeMember', ['group' => $group->id, 'user' => $member->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin mengeluarkan {{ $member->name }} dari grup?');">
                                @csrf
                                @method('DELETE')
                                <button type.="submit" class="bg-red-100 text-red-700 px-3 py-1 rounded-lg hover:bg-red-200 transition-colors text-xs font-medium">
                                    Keluarkan
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm p-6 text-center">Belum ada anggota di grup ini.</p>
                    @endforelse
                </div>
            </div>

            {{-- KOLOM KANAN: TAMBAHKAN PENGGUNA --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Tambahkan Pengguna</h3>
                </div>

                {{-- Form Pencarian --}}
                <form method="GET" class="p-4 border-b border-gray-200">
                    <label for="search" class="sr-only">Cari Pengguna</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           placeholder="Cari nama atau email pengguna...">
                </form>

                {{-- Daftar Non-Anggota --}}
                <div class="divide-y divide-gray-200">
                    @forelse($nonMembers as $user)
                        <div class="p-4 flex justify-between items-center">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            </div>
                            {{-- Form untuk Tambah Anggota --}}
                            <form action="{{ route('admin.groups.addMember', ['group' => $group->id, 'user' => $user->id]) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-green-100 text-green-700 px-3 py-1 rounded-lg hover:bg-green-200 transition-colors text-xs font-medium">
                                    Tambahkan
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm p-6 text-center">
                            @if(request('search'))
                                Tidak ada pengguna yang cocok dengan pencarian.
                            @else
                                Semua pengguna sudah ada di dalam grup ini.
                            @endif
                        </p>
                    @endforelse
                </div>

                {{-- Paginasi untuk Non-Anggota --}}
                @if($nonMembers->hasPages())
                <div class="p-4 bg-gray-50 border-t border-gray-200 rounded-b-xl">
                    {{ $nonMembers->links() }}
                </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection