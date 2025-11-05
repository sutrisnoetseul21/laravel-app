<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Tes Serentak - Masukkan Token</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            text-align: center;
            padding-top: 60px;
        }

        img.logo {
            height: 120px;
            width: auto;
            margin-bottom: 20px;
        }

        h2 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        h5.subtitle {
            color: #6c757d;
            font-weight: 400;
            margin-bottom: 25px;
        }

        .login-box {
            max-width: 450px;
            margin: 0 auto;
            padding: 25px 20px;
            border: 1px solid #e6e6e6;
            border-radius: 6px;
            background-color: #ffffff;
        }

        .login-header {
            background-color: #d8f3dc;
            padding: 10px;
            border-radius: 4px;
            font-weight: 600;
            color: #1b4332;
            margin-bottom: 20px;
        }

        input.form-control {
            height: 48px;
            text-transform: uppercase;
            text-align: center;
            font-weight: 600;
            letter-spacing: 0.25em;
        }

        .btn-login {
            background-color: #0d6efd;
            color: white;
            font-size: 1.05rem;
            padding: 10px;
            border: none;
            width: 100%;
        }

        .btn-login:hover {
            background-color: #0b5ed7;
        }

        .note {
            margin-top: 40px;
            text-align: left;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .note h6 {
            font-weight: 700;
            text-decoration: underline;
            margin-bottom: 8px;
        }

        .note ul {
            padding-left: 20px;
        }

        .alert {
            max-width: 450px;
            margin: 15px auto;
        }
    </style>
</head>
<body>

    <!-- Logo -->
    <img src="{{ asset('images/logobkn.png') }}" alt="Logo BKN" class="logo">

    <!-- Judul -->
    <h2>UJIAN TES SERENTAK</h2>
    <h5 class="subtitle">BIMBEL EXCELLENT</h5>

    <!-- Form Box -->
    <div class="login-box">
        <div class="login-header">
            MASUKKAN TOKEN UNTUK MEMULAI UJIAN
        </div>

        <!-- Error & Warning -->
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif

        <form action="{{ route('scheduled_exam.verify') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text"
                       class="form-control @error('token') is-invalid @enderror"
                       id="token" name="token"
                       value="{{ old('token', session('attempted_token')) }}"
                       maxlength="6"
                       placeholder="XXXXXX"
                       required>
                @error('token')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-login">Mulai Ujian</button>
        </form>
    </div>

    <!-- Keterangan -->
    <div class="note mt-4">
        <h6>KETERANGAN :</h6>
        <ul>
            <li>Token ujian diberikan oleh admin sebelum sesi ujian dimulai.</li>
            <li>Pastikan Anda sudah login ke akun sebelum memasukkan token.</li>
            <li>Token hanya berlaku untuk satu sesi ujian dan bersifat rahasia.</li>
        </ul>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
