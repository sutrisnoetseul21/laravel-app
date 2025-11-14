@extends('layouts.auth')
@section('title', 'Login')
@section('content')
    {{-- Logo for mobile only --}}
    <div class="lg:hidden text-center mb-8">
        <img src="{{ asset('images/logo-excellent1.png') }}" alt="Bimbel Excellent" class="h-16 mx-auto mb-4">
        <h2 class="text-2xl font-bold text-gray-800">Bimbel Excellent</h2>
    </div>

    {{-- Login Card --}}
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="mb-8">
            <h3 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang Kembali!</h3>
            <p class="text-gray-600">Masuk ke akun Anda untuk melanjutkan belajar</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            
            {{-- Error Alert --}}
            @error('email')
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg" role="alert">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ $message }}</span>
                    </div>
                </div>
            @enderror

            {{-- Email Field --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none text-gray-800"
                    placeholder="nama@email.com"
                >
            </div>

            {{-- Password Field --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none text-gray-800"
                    placeholder="••••••••"
                >
            </div>

            {{-- Remember & Forgot Password --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input 
                        type="checkbox" 
                        name="remember" 
                        id="remember"
                        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                    >
                    <label for="remember" class="ml-2 text-sm text-gray-700">Ingat Saya</label>
                </div>
                <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lupa Password?</a>
            </div>

            {{-- Login Button --}}
            <button 
                type="submit" 
                class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all"
            >
                Login
            </button>
        </form>
        
        {{-- Register Link --}}
        <p class="text-center text-gray-600 mt-6">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Daftar di sini</a>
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