<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Verifikasi Email</title>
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
            text-align: center;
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
            font-size: 16px;
        }
        .code-container {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border: 3px dashed #2563eb;
            border-radius: 16px;
            padding: 30px;
            margin: 30px 0;
        }
        .code-label {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        .verification-code {
            font-size: 48px;
            font-weight: 800;
            color: #1e40af;
            letter-spacing: 12px;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
        }
        .code-info {
            color: #6b7280;
            font-size: 14px;
            margin-top: 15px;
        }
        .warning-box {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            margin: 30px 0;
            border-radius: 8px;
            text-align: left;
        }
        .warning-box h4 {
            color: #92400e;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .warning-box p {
            color: #92400e;
            margin: 0;
            font-size: 14px;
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
            <h1>Verifikasi Email Anda</h1>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Halo, {{ $user->name }}! 👋
            </div>

            <div class="message">
                <p>Terima kasih telah mendaftar di <strong>Bimbel Excellent</strong>!</p>
                <p>Untuk mengaktifkan akun Anda, silakan masukkan kode verifikasi berikut:</p>
            </div>

            <!-- Verification Code Box -->
            <div class="code-container">
                <div class="code-label">Kode Verifikasi Anda</div>
                <div class="verification-code">{{ $code }}</div>
                <div class="code-info">
                    ⏱️ Kode berlaku selama <strong>15 menit</strong>
                </div>
            </div>

            <div class="message">
                <p>Masukkan kode di atas pada halaman verifikasi untuk melanjutkan.</p>
            </div>

            <div class="divider"></div>

            <!-- Warning Box -->
            <div class="warning-box">
                <h4>⚠️ Perhatian Keamanan</h4>
                <p>Jangan bagikan kode ini kepada siapapun. Tim Bimbel Excellent tidak akan pernah meminta kode verifikasi Anda melalui telepon, email, atau pesan.</p>
            </div>

            <div class="message" style="font-size: 14px; color: #6b7280; margin-top: 30px;">
                <p>Jika Anda tidak mendaftar di Bimbel Excellent, abaikan email ini.</p>
                <p>Ada pertanyaan? Hubungi kami di <a href="mailto:info@bimbelexcellent.com" style="color: #2563eb;">info@bimbelexcellent.com</a></p>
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
