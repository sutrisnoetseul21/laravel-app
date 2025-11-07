@extends('layouts.auth'){{-- 

  Memberitahu Laravel untuk menggunakan layout 'auth.blade.php' 

@section('title', 'Admin Login - Bimbel Excellent')  yang baru saja kita buat.

--}}

@section('content')@extends('layouts.auth')

<div class="w-full max-w-md mx-auto">

    <!-- Header -->{{-- Mengisi @yield('title') di layout --}}

    <div class="text-center mb-8">@section('title', 'Admin Login')

        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-red-500 to-pink-600 rounded-full mb-4">

            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">{{-- Mengisi @yield('content') di layout --}}

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>@section('content')

            </svg>    <div class="text-center mb-4">

        </div>        <i class="bi bi-shield-lock-fill fs-1 text-secondary"></i>

        <h1 class="text-3xl font-bold text-gray-900 mb-2">Admin Panel</h1>        <h3 class="card-title mt-2 fw-bold">Admin Panel Login</h3>

        <p class="text-gray-600">Login untuk mengakses dashboard admin</p>    </div>

    </div>

    {{-- (Opsional) Tambahkan notifikasi error jika login gagal --}}

    <!-- Error Messages -->    @if ($errors->any())

    @if ($errors->any())        <div class="alert alert-danger" role="alert">

    <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">            Email atau password salah.

        <div class="flex items-center">        </div>

            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">    @endif

                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>

            </svg>    <form action="{{ route('admin.login') }}" method="POST">

            Email atau password salah.        @csrf

        </div>        

    </div>        <div class="mb-3">

    @endif            <label for="email" class="form-label">Alamat Email</label>

            <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>

    <!-- Login Form -->        </div>

    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-200">

        <form action="{{ route('admin.login') }}" method="POST">        <div class="mb-3">

            @csrf            <label for="password" class="form-label">Password</label>

                        <input type="password" class="form-control form-control-lg" id="password" name="password" required>

            <!-- Email -->        </div>

            <div class="mb-5">

                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">        <div class="d-flex justify-content-between align-items-center mb-4">

                    Alamat Email            <div class="form-check">

                </label>                <input class="form-check-input" type="checkbox" name="remember" id="remember">

                <input                 <label class="form-check-label" for="remember">

                    type="email"                     Ingat Saya

                    id="email"                 </label>

                    name="email"             </div>

                    value="{{ old('email') }}"            

                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition @error('email') border-red-500 @enderror"        </div>

                    placeholder="admin@bimbelexcellent.com"

                    required        <div class="d-grid">

                    autocomplete="email"            <button type="submit" class="btn btn-primary btn-lg">Login</button>

                >        </div>

                @error('email')    </form>

                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>@endsection
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-5">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                    Password
                </label>
                <input 
                    type="password" 
                    id="password" 
                    name="password"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                >
            </div>

            <!-- Remember Me -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input 
                        type="checkbox" 
                        name="remember" 
                        id="remember"
                        class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500"
                    >
                    <span class="ml-2 text-sm text-gray-600">Ingat Saya</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-red-600 to-pink-600 text-white font-semibold py-3 px-4 rounded-lg hover:from-red-700 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition duration-200 shadow-md"
            >
                Login ke Admin Panel
            </button>
        </form>
    </div>

    <!-- Back to Home -->
    <div class="mt-6 text-center">
        <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-gray-800 underline">
            ← Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
