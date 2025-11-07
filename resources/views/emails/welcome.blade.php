<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Bimbel Excellent</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .header {
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            padding: 40px 20px;
            text-align: center;
        }
        .header img {
            max-width: 80px;
            height: auto;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 20px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 20px;
        }
        .message {
            color: #4b5563;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        .features {
            background-color: #f9fafb;
            border-radius: 12px;
            padding: 25px;
            margin: 30px 0;
        }
        .features h3 {
            color: #1f2937;
            font-size: 18px;
            margin-bottom: 20px;
            text-align: center;
        }
        .feature-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 15px;
            padding: 15px;
            background: white;
            border-radius: 8px;
        }
        .feature-icon {
            font-size: 24px;
            margin-right: 15px;
            flex-shrink: 0;
        }
        .feature-text h4 {
            margin: 0 0 5px 0;
            color: #1f2937;
            font-size: 16px;
        }
        .feature-text p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: #ffffff;
            text-decoration: none;
            padding: 15px 40px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            margin: 20px 0;
            text-align: center;
        }
        .cta-button:hover {
            opacity: 0.9;
        }
        .footer {
            background-color: #1f2937;
            color: #9ca3af;
            padding: 30px;
            text-align: center;
            font-size: 14px;
        }
        .footer a {
            color: #60a5fa;
            text-decoration: none;
        }
        .divider {
            height: 1px;
            background-color: #e5e7eb;
            margin: 30px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('images/logo-excellent1.png') }}" alt="Bimbel Excellent">
            <h1>Selamat Datang! 🎉</h1>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Halo, {{ $user->name }}! 👋
            </div>

            <div class="message">
                <p>Terima kasih telah mendaftar di <strong>Bimbel Excellent</strong>!</p>
                <p>Kami sangat senang Anda bergabung dengan ribuan calon ASN lainnya yang sedang mempersiapkan diri untuk meraih impian menjadi Aparatur Sipil Negara.</p>
            </div>

            <!-- Features Section -->
            <div class="features">
                <h3>Yang Bisa Anda Dapatkan:</h3>
                
                <div class="feature-item">
                    <div class="feature-icon">📚</div>
                    <div class="feature-text">
                        <h4>Materi Terlengkap</h4>
                        <p>Materi pembelajaran komprehensif yang selalu update sesuai kisi-kisi terbaru dari BKN</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">👨‍🏫</div>
                    <div class="feature-text">
                        <h4>Mentor Berpengalaman</h4>
                        <p>Dibimbing langsung oleh mentor yang sudah berpengalaman dan ASN aktif</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">📊</div>
                    <div class="feature-text">
                        <h4>Analisis Mendalam</h4>
                        <p>Analisis hasil belajar dan tryout untuk mengetahui progress dan area improvement Anda</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">🎯</div>
                    <div class="feature-text">
                        <h4>Tryout Berkala</h4>
                        <p>Latihan soal dan tryout yang mirip dengan ujian sebenarnya</p>
                    </div>
                </div>
            </div>

            <div class="divider"></div>

            <!-- CTA Button -->
            <div style="text-align: center;">
                <p style="margin-bottom: 20px; color: #4b5563;">Siap memulai perjalanan Anda?</p>
                <a href="{{ route('login') }}" class="cta-button">
                    Mulai Belajar Sekarang →
                </a>
            </div>

            <div class="divider"></div>

            <!-- Info Section -->
            <div class="message">
                <p style="font-size: 14px; color: #6b7280;">
                    <strong>Info Akun Anda:</strong><br>
                    Email: {{ $user->email }}<br>
                    Terdaftar pada: {{ $user->created_at->format('d F Y, H:i') }} WIB
                </p>
            </div>

            <div class="message" style="font-size: 14px; color: #6b7280; margin-top: 20px;">
                <p>Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi kami di <a href="mailto:info@bimbelexcellent.com" style="color: #2563eb;">info@bimbelexcellent.com</a></p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p style="margin: 0 0 10px 0; font-weight: 600; color: #ffffff;">Bimbel Excellent</p>
            <p style="margin: 0 0 15px 0;">Bimbel belajar terpercaya untuk persiapan tes CPNS dan PPPK</p>
            <p style="margin: 0; font-size: 12px;">
                © {{ date('Y') }} Bimbel Excellent. All rights reserved.<br>
                <a href="{{ route('home') }}">Website</a> • 
                <a href="#">Syarat & Ketentuan</a> • 
                <a href="#">Kebijakan Privasi</a>
            </p>
        </div>
    </div>
</body>
</html>
