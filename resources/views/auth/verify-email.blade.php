@extends('layouts.auth')

@section('content')
<div class="w-full max-w-md mx-auto">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Verifikasi Email</h1>
        <p class="text-gray-600">Masukkan kode verifikasi 6 digit yang telah dikirim ke email Anda</p>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
    </div>
    @endif

    <!-- Email Info -->
    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-blue-600 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
            </svg>
            <div>
                <p class="text-sm text-blue-800 font-semibold mb-1">Email terkirim ke:</p>
                <p class="text-sm text-blue-700">{{ Auth::user()->email }}</p>
                <p class="text-xs text-blue-600 mt-2">⏱️ Kode berlaku selama 15 menit</p>
            </div>
        </div>
    </div>

    <!-- Verification Form -->
    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-200">
        <form method="POST" action="{{ route('verification.verify') }}" id="verificationForm">
            @csrf

            <!-- OTP Input - Single Field -->
            <div class="mb-6">
                <label for="code" class="block text-sm font-semibold text-gray-700 mb-3 text-center">Kode Verifikasi</label>
                
                <div class="max-w-xs mx-auto">
                    <input 
                        type="text" 
                        name="code" 
                        id="code" 
                        maxlength="6" 
                        placeholder="000000"
                        class="w-full h-16 text-center text-4xl font-bold tracking-widest border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 outline-none transition"
                        required
                        autofocus
                        autocomplete="off"
                        pattern="[0-9]{6}"
                        value="{{ old('code') }}"
                    >
                    <p class="text-xs text-gray-500 text-center mt-2">Paste kode 6 digit dari email</p>
                </div>

                @error('code')
                    <p class="text-red-500 text-sm mt-3 text-center font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-3 px-4 rounded-lg hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 shadow-md">
                Verifikasi Email
            </button>
        </form>

        <!-- Resend Link -->
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600 mb-2">Tidak menerima kode?</p>
            <form method="POST" action="{{ route('verification.resend') }}" class="inline">
                @csrf
                <button type="submit" class="text-blue-600 hover:text-blue-700 font-semibold text-sm underline">
                    Kirim Ulang Kode
                </button>
            </form>
        </div>
    </div>

    <!-- Help Text -->
    <div class="mt-6 text-center text-sm text-gray-500">
        <p>Cek folder spam jika email tidak ditemukan di inbox</p>
        <p class="mt-2">
            <a href="{{ route('packages.index.public') }}" class="text-blue-600 hover:text-blue-700 underline">Lewati verifikasi untuk sementara</a>
        </p>
    </div>
</div>

@push('scripts')
<script>
    // Auto-select text on focus untuk mudah paste
    document.addEventListener('DOMContentLoaded', function() {
        const codeInput = document.getElementById('code');
        
        if (codeInput) {
            // Select all text when focused
            codeInput.addEventListener('focus', function() {
                this.select();
            });
            
            // Only allow numbers
            codeInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
            
            // Auto-submit when 6 digits entered (optional)
            codeInput.addEventListener('input', function(e) {
                if (this.value.length === 6) {
                    // Could auto-submit here if desired
                    // document.getElementById('verificationForm').submit();
                }
            });
        }
    });
</script>
@endpush
@endsection
