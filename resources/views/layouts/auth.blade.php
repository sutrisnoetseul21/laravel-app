<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    {{-- Judul akan diambil dari @section('title') di file anak --}}
    <title>@yield('title') - Bimbel Excellent</title>

    {{-- CSS & Font dari layout Anda --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    {{-- (Opsional) Jika Anda punya file app.css kustom --}}
    {{-- <link href="{{ asset('css/app.css') }}" rel="stylesheet"> --}}

    <style>
        /* Style tambahan khusus untuk halaman auth */
        body {
            /* Variabel --bs-light-gray mungkin tidak ada, ganti ke warna abu-abu standar */
            background-color: #f8f9fa; 
        }
        .auth-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    
                    <div class="text-center mb-4">
                        <a href="/">
                            {{-- Logo dari layout Anda --}}
                            <img src="{{ asset('images/logo-excellent1.png') }}" alt="Bimbel Excellent Logo" height="50">
                        </a>
                    </div>

                    <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                        <div class="card-body p-4 p-md-5">
                            
                            {{-- 
                              **BAGIAN PENTING**
                              Di sinilah isi dari admin-login.blade.php akan ditempatkan.
                            --}}
                            @yield('content')

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>