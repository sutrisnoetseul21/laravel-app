@extends('layouts.auth')
@section('title', 'Reset Password')
@section('content')
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full">
        <div class="mb-8 text-center">
            <h3 class="text-3xl font-bold text-gray-800 mb-2">Reset Password</h3>
            <p class="text-gray-600">Masukkan kode dan password baru Anda.</p>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf

            <input type="hidden" name="email" value="{{ $email }}">

            {{-- Kode Verifikasi --}}
            <div>
                <label for="code" class="block text-sm font-semibold text-gray-700 mb-2">Kode Verifikasi (6 Digit)</label>
                <input 
                    type="text" 
                    id="code" 
                    name="code" 
                    required
                    maxlength="6"
                    class="w-full px-4 py-3 border @error('code') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none text-gray-800"
                    placeholder="000000"
                >
                @error('code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password Baru --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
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

            {{-- Konfirmasi Password --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password Baru</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none text-gray-800"
                    placeholder="Ulangi password baru"
                >
            </div>

            {{-- Submit Button --}}
            <button 
                type="submit" 
                class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg"
            >
                Reset Password
            </button>
        </form>
    </div>
@endsection