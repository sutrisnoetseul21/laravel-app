@extends('admin.layouts.admin')
@section('title', 'Tambah Pengguna Baru')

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
    .form-checkbox:checked {
        background-color: #3b82f6;
        border-color: #3b82f6;
    }
</style>
@endpush

@section('content')
<div class="bg-gray-50 p-4 md:p-6 min-h-screen">
    <div class="max-w-7xl mx-auto">
        
        {{-- Header Halaman & Tombol Kembali --}}
        <div class="mb-6 flex flex-col md:flex-row items-start md:items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-1">Tambah Pengguna Baru</h1>
                <p class="text-gray-600">Membuat akun pengguna baru</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="mt-3 md:mt-0 bg-white text-gray-700 px-4 py-2 rounded-lg shadow-sm border border-gray-300 hover:bg-gray-50 transition-colors text-sm font-medium">
                &larr; Kembali ke Daftar Pengguna
            </a>
        </div>

        {{-- Form Utama --}}
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- KOLOM KIRI (LEBAR): DATA USER & SANDI --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Detail Pengguna</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            {{-- Nama --}}
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" required>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            {{-- Email --}}
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror" required>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- (BARU) Role --}}
                            <div>
                                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                                <select name="role" id="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('role') border-red-500 @enderror" required>
                                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                @error('role')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- FORM BUAT SANDI --}}
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Buat Sandi</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <p class="text-sm text-gray-500">
                                <strong>Sandi wajib diisi</strong> untuk pengguna baru. Minimal 8 karakter.
                            </p>
                            
                            {{-- Sandi Baru --}}
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Sandi</label>
                                <input type="password" name="password" id="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror" required>
                                @error('password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            {{-- Konfirmasi Sandi --}}
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Sandi</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN (SEMPIT): GRUP --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Tetapkan Grup</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            @forelse($groups as $group)
                                <label class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                    <input type="checkbox" name="groups[]" value="{{ $group->id }}"
                                        class="form-checkbox h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                        {{ in_array($group->id, old('groups', [])) ? 'checked' : '' }}
                                    >
                                    <span class="text-sm font-medium text-gray-800">{{ $group->name }}</span>
                                </label>
                            @empty
                                <p class="text-sm text-gray-500">Belum ada grup yang dibuat.</p>
                            {{-- =============================================== --}}
                            {{-- !! PERBAIKAN DI SINI !! --}}
                            {{-- =============================================== --}}
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tombol Simpan --}}
            <div class="mt-6 bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex justify-end">
                <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    Simpan Pengguna
                </button>
            </div>
        </form>

    </div>
</div>
@endsection