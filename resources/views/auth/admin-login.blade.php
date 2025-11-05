{{-- 
  Memberitahu Laravel untuk menggunakan layout 'auth.blade.php' 
  yang baru saja kita buat.
--}}
@extends('layouts.auth')

{{-- Mengisi @yield('title') di layout --}}
@section('title', 'Admin Login')

{{-- Mengisi @yield('content') di layout --}}
@section('content')
    <div class="text-center mb-4">
        <i class="bi bi-shield-lock-fill fs-1 text-secondary"></i>
        <h3 class="card-title mt-2 fw-bold">Admin Panel Login</h3>
    </div>

    {{-- (Opsional) Tambahkan notifikasi error jika login gagal --}}
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            Email atau password salah.
        </div>
    @endif

    <form action="{{ route('admin.login') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control form-control-lg" id="password" name="password" required>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">
                    Ingat Saya
                </label>
            </div>
            
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">Login</button>
        </div>
    </form>
@endsection