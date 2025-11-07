# 📧 Setup Email Gmail untuk Laravel

## 🚀 Langkah-langkah Setup Gmail SMTP

### 1️⃣ Buat App Password di Gmail

Karena Gmail tidak mengizinkan login langsung dengan password biasa untuk aplikasi third-party, Anda perlu membuat **App Password**.

**Langkah-langkahnya:**

1. Buka [Google Account](https://myaccount.google.com/)
2. Klik **Security** di menu samping
3. Aktifkan **2-Step Verification** (jika belum aktif)
   - Klik "2-Step Verification"
   - Ikuti petunjuk untuk mengaktifkannya
4. Setelah 2-Step Verification aktif, kembali ke halaman Security
5. Cari **App passwords** (di bagian "How you sign in to Google")
6. Klik **App passwords**
7. Pilih:
   - **App**: Mail
   - **Device**: Other (custom name) → Ketik: "Laravel Bimbel Excellent"
8. Klik **Generate**
9. **COPY password 16 karakter** yang muncul (tanpa spasi)
   - Contoh: `abcd efgh ijkl mnop` → Copy sebagai `annokaewmlrwstte` anno kaew mlrw stte

---

### 2️⃣ Update File `.env`

Buka file `.env` di root project Laravel Anda, lalu ubah bagian MAIL seperti ini:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=emailanda@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=emailanda@gmail.com
MAIL_FROM_NAME="Bimbel Excellent"
```

**Ganti:**
- `emailanda@gmail.com` → Email Gmail Anda
- `abcdefghijklmnop` → App Password yang sudah Anda copy (16 karakter)

---

### 3️⃣ Clear Config Cache

Setelah update `.env`, jalankan command ini di terminal:

```bash
php artisan config:clear
php artisan cache:clear
```

---

### 4️⃣ Test Kirim Email

Untuk test apakah email sudah berfungsi, jalankan di terminal:

```bash
php artisan tinker
```

Lalu ketik:

```php
Mail::raw('Test email dari Laravel', function($message) {
    $message->to('email_tujuan@gmail.com')
            ->subject('Test Email');
});
```

Tekan Enter. Jika berhasil, Anda akan menerima email di `email_tujuan@gmail.com`.

---

## ⚡ Kecepatan Pengiriman

- **Gmail SMTP**: 1-5 detik
- **Limit**: 500 email per hari untuk akun Gmail gratis
- **Untuk VPS**: Gmail SMTP akan tetap berfungsi meskipun VPS tidak mendukung port email standar (karena menggunakan port 587/465 Gmail)

---

## 🔧 Troubleshooting

### Error: "Could not authenticate"
- Pastikan App Password benar (16 karakter, tanpa spasi)
- Pastikan 2-Step Verification aktif di Gmail

### Error: "Connection timeout"
- Pastikan VPS/server bisa akses port 587
- Test dengan command: `telnet smtp.gmail.com 587`
- Jika timeout, coba ganti `MAIL_PORT=465` dan `MAIL_ENCRYPTION=ssl`

### Email masuk ke Spam
- Tambahkan SPF record di domain Anda (jika punya)
- Gunakan email yang reputasinya baik
- Hindari kata-kata spam di subject/body

---

## 🎯 Queue untuk Performa Lebih Baik

Agar registrasi tidak terhambat menunggu email terkirim, gunakan **Queue**:

1. Setup queue di `.env`:
```env
QUEUE_CONNECTION=database
```

2. Buat table jobs:
```bash
php artisan queue:table
php artisan migrate
```

3. Jalankan queue worker:
```bash
php artisan queue:work
```

Email akan dikirim di background, registrasi jadi lebih cepat!

---

## 📝 Catatan Penting

✅ **JANGAN** commit file `.env` ke Git/GitHub (sudah di-ignore)
✅ App Password berbeda dengan password login Gmail Anda
✅ Jika ganti password Gmail, App Password tetap valid
✅ Untuk production, gunakan layanan email profesional seperti SendGrid/Mailgun

---

## 🆘 Butuh Bantuan?

Jika masih error, check log Laravel:
```bash
tail -f storage/logs/laravel.log
```

Atau test manual dengan Tinker untuk lihat error lengkapnya.

**Selamat mencoba! 🚀**
