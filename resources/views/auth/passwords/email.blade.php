@extends('layouts.auth')
@section('title', 'Lupa Password')
@section('content')
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full">
        <div class="mb-8 text-center">
            <h3 class="text-3xl font-bold text-gray-800 mb-2">Lupa Password?</h3>
            <p class="text-gray-600">Masukkan email Anda, kami akan kirim kode verifikasi.</p>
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

        <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
            @csrf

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

            {{-- Submit Button --}}
            <button 
                type="submit" 
                class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg"
            >
                Kirim Kode Reset
            </button>
        </form>

        {{-- Login Link --}}
        <p class="text-center text-gray-600 mt-6">
            Ingat password Anda? 
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Login di sini</a>
        </p>
    </div>
@endsection