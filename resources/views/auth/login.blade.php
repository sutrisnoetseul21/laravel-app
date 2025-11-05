@extends('layouts.auth')
@section('title', 'Login')
@section('content')
    <h3 class="card-title text-center mb-4 fw-bold">Selamat Datang Kembali!</h3>

    {{-- 
    // (DISEMBUNYIKAN) Kita komentari dulu bagian Google Login
    // sampai kita siap membuat fiturnya.
    
    <div class="d-grid mb-3">
        <a href="#" class="btn btn-light btn-lg border">
            <img src="https://www.google.com/images/branding/googlelogo/1x/googlelogo_color_24dp.png" height="20" alt="Google Logo" class="me-2">
            Masuk dengan Google
        </a>
    </div>

    <div class="text-center text-muted my-3">ATAU</div>
    --}}

    <form action="{{ route('login') }}" method="POST">
        @csrf
        
        {{-- (Tambahan) Tampilkan pesan error jika login gagal --}}
        @error('email')
            <div class="alert alert-danger" role="alert">
                {{ $message }}
            </div>
        @enderror

        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" class="form-control form-control-lg" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control form-control-lg" id="password" name="password" required>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat Saya</label>
            </div>
            <a href="#" class="text-decoration-none text-primary small">Lupa Password?</a>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">Login</button>
        </div>
    </form>
    
    <p class="text-center text-muted small mt-4 mb-0">
        Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none text-primary fw-bold">Daftar di sini</a>
    </p>
@endsection