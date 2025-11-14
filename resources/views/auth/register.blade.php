@extends('layouts.auth')
@section('title', 'Registrasi')
@section('content')
    {{-- Logo for mobile only --}}
    <div class="lg:hidden text-center mb-8">
        <img src="{{ asset('images/logo-excellent1.png') }}" alt="Bimbel Excellent" class="h-16 mx-auto mb-4">
        <h2 class="text-2xl font-bold text-gray-800">Bimbel Excellent</h2>
    </div>

    {{-- Register Card --}}
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="mb-8">
            <h3 class="text-3xl font-bold text-gray-800 mb-2">Buat Akun Baru</h3>
            <p class="text-gray-600">Bergabunglah untuk memulai persiapan ASN Anda</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf
            
            {{-- Name Field --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required
                    class="w-full px-4 py-3 border @error('name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none text-gray-800"
                    placeholder="Masukkan nama lengkap"
                >
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email Field --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required
                    class="w-full px-4 py-3 border @error('email') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none text-gray-800"
                    placeholder="nama@email.com"
                >
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone Field --}}
            <div>
                <label for="no_hp" class="block text-sm font-semibold text-gray-700 mb-2">No HP</label>
                <input 
                    type="tel" 
                    id="no_hp" 
                    name="no_hp" 
                    value="{{ old('no_hp') }}"
                    class="w-full px-4 py-3 border @error('no_hp') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none text-gray-800"
                    placeholder="08xx xxxx xxxx"
                >
                @error('no_hp')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Address Field --}}
            <div>
                <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                <textarea 
                    id="alamat" 
                    name="alamat" 
                    rows="3"
                    class="w-full px-4 py-3 border @error('alamat') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none text-gray-800"
                    placeholder="Alamat lengkap"
                >{{ old('alamat') }}</textarea>
                @error('alamat')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password Field --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    class="w-full px-4 py-3 border @error('password') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none text-gray-800"
                    placeholder="Minimal 8 karakter"
                >
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm Password Field --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none text-gray-800"
                    placeholder="Ulangi password"
                >
            </div>

            {{-- Register Button --}}
            <button 
                type="submit" 
                class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all mt-6"
            >
                Daftar Sekarang
            </button>
        </form>

        {{-- Login Link --}}
        <p class="text-center text-gray-600 mt-6">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Login di sini</a>
        </p>
    </div>

    {{-- Back to Home --}}
    <div class="text-center mt-6">
        <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-800 text-sm flex items-center justify-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Beranda
        </a>
    </div>
@endsection