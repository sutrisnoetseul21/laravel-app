# Auto-Finish System - Setup Guide

## 📋 Overview

Sistem auto-finish otomatis menyelesaikan ujian yang:
1. **Waktu ujian habis** (sesuai durasi yang ditentukan)
2. **Sudah lebih dari 3 jam** sejak user mulai mengerjakan
3. **User lupa submit/keluar** dari aplikasi

## ✅ Fitur yang Sudah Diterapkan

### 1. **Auto-Finish di Frontend (JavaScript)**
- Cek waktu setiap detik
- Cek durasi 3 jam setiap 30 detik
- Notifikasi modal sebelum auto-submit
- Auto-submit form setelah 2-3 detik

### 2. **Auto-Finish via Command (Backend)**
- Command: `php artisan tests:auto-finish-expired`
- Cek semua test results dengan status `ongoing`
- Auto-finish yang sudah lebih dari 3 jam ATAU waktu habis
- Hitung score otomatis
- Update status menjadi `timeout`

### 3. **Scheduled Task (Cron Job)**
- Berjalan otomatis setiap 5 menit
- Tidak overlap (hanya 1 instance running)
- Background process

## 🚀 Cara Setup di Production

### Option 1: Linux Cron Job (Recommended)

1. **Edit crontab**:
```bash
crontab -e
```

2. **Tambahkan baris ini**:
```bash
* * * * * cd /path/to/laravel-app && php artisan schedule:run >> /dev/null 2>&1
```

Ganti `/path/to/laravel-app` dengan path absolut project Anda.

3. **Save dan exit** (Ctrl+X, Y, Enter di nano)

4. **Verifikasi cron sudah berjalan**:
```bash
crontab -l
```

### Option 2: Shared Hosting (cPanel)

1. Login ke **cPanel**
2. Cari menu **Cron Jobs**
3. Tambahkan cron job baru:
   - **Command**: `/usr/local/bin/php /home/username/laravel-app/artisan schedule:run`
   - **Minute**: `*` (setiap menit)
   - **Hour**: `*`
   - **Day**: `*`
   - **Month**: `*`
   - **Weekday**: `*`

### Option 3: Manual Testing (Development)

Jalankan command manual:
```bash
php artisan tests:auto-finish-expired
```

Atau test scheduler:
```bash
php artisan schedule:work
```
(Ctrl+C untuk stop)

## 📊 Monitoring

### Cek Test Results yang Auto-Finished:

```bash
php artisan tinker
```

```php
// Lihat semua test yang timeout
TestResult::where('status', 'timeout')->latest()->get();

// Lihat test yang masih ongoing
TestResult::where('status', 'ongoing')->get();
```

### Log Command Execution:

Edit `routes/console.php` untuk add logging:
```php
Schedule::command('tests:auto-finish-expired')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/auto-finish.log'));
```

Cek log:
```bash
tail -f storage/logs/auto-finish.log
```

## 🧪 Testing

### Test 1: Manual Command
```bash
php artisan tests:auto-finish-expired
```

Expected output:
```
Checking for expired test results...
✓ Test Result ID 43 - User: John Doe - Reason: Waktu ujian habis
Total 1 test result(s) auto-finished.
```

### Test 2: Scheduler
```bash
php artisan schedule:list
```

Should show:
```
0 */5 * * * tests:auto-finish-expired ............ Next Due: 5 minutes from now
```

### Test 3: Frontend Auto-Finish
1. Buka halaman ujian di browser
2. Biarkan timer countdown sampai 00:00:00
3. Seharusnya muncul modal "Waktu Habis"
4. Form auto-submit setelah 2 detik

## 🔧 Troubleshooting

### Scheduler tidak berjalan?

**Cek cron job**:
```bash
crontab -l
```

**Cek permission**:
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

**Cek timezone**:
```php
// config/app.php
'timezone' => 'Asia/Jakarta',
```

### Command error?

**Clear cache**:
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

**Check log**:
```bash
tail -f storage/logs/laravel.log
```

## 📝 Konfigurasi

### Ubah durasi maksimal (default 3 jam):

Edit `resources/views/user/tryout_page.blade.php`:
```javascript
const maxDurationSeconds = 3 * 60 * 60; // 3 jam
```

Ganti `3` dengan jumlah jam yang diinginkan.

### Ubah interval cek scheduler (default 5 menit):

Edit `routes/console.php`:
```php
Schedule::command('tests:auto-finish-expired')
    ->everyFiveMinutes()  // Ganti dengan: ->everyMinute(), ->everyTenMinutes(), dll
```

## 📌 Important Notes

1. **Cron job WAJIB** untuk production
2. **Scheduler berjalan di background**, tidak perlu terminal terbuka
3. **Auto-finish menghitung score** sebelum finish
4. Status jadi **`timeout`**, bukan `completed`
5. User bisa lihat hasil di riwayat ujian

## 🎯 Summary

✅ Frontend auto-finish: Timer habis → Modal → Auto-submit
✅ Backend auto-finish: Cron job setiap 5 menit → Cek expired → Auto-finish
✅ Durasi maksimal: 3 jam sejak started_at
✅ Score dihitung otomatis
✅ Status: `timeout`

---

**Created**: 2025-11-06
**Last Updated**: 2025-11-06
