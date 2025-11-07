# Development Scripts untuk Bimbel Excellent

## 🚀 Quick Start

Script otomatis untuk menjalankan semua service development Laravel sekaligus.

---

## 📋 Daftar Script

### 1️⃣ **start-dev.sh** - Start All Services
Menjalankan semua service development:
- Laravel Development Server (`php artisan serve`)
- Vite Dev Server (`npm run dev`)
- Queue Worker (`php artisan queue:work`)

**Cara Pakai:**
```bash
./start-dev.sh
```

**Output:**
- Laravel App: http://127.0.0.1:8000
- Vite Dev: http://localhost:5173
- Logs disimpan di folder `logs/`

---

### 2️⃣ **stop-dev.sh** - Stop All Services
Menghentikan semua service yang berjalan.

**Cara Pakai:**
```bash
./stop-dev.sh
```

---

### 3️⃣ **status-dev.sh** - Check Status
Cek status semua service (running/stopped).

**Cara Pakai:**
```bash
./status-dev.sh
```

---

## 📁 File & Folder

### File PID (Auto-generated)
Script akan membuat file PID untuk tracking process:
- `.laravel-serve.pid`
- `.npm-dev.pid`
- `.queue-worker.pid`

**⚠️ Jangan hapus manual!** File ini otomatis dibuat/dihapus oleh script.

### Log Files
Semua output disimpan di folder `logs/`:
- `logs/laravel-serve.log` - Output Laravel server
- `logs/npm-dev.log` - Output Vite/NPM
- `logs/queue-worker.log` - Output Queue worker

---

## 📖 Cara Penggunaan Lengkap

### Start Development (Pertama Kali)
```bash
# 1. Pastikan di folder project
cd /home/sutris/laravel-app-v5/laravel-app

# 2. Jalankan semua service
./start-dev.sh

# 3. Akses aplikasi di browser
# http://127.0.0.1:8000
```

### Monitor Logs
```bash
# Monitor semua logs sekaligus (terminal terpisah)
tail -f logs/*.log

# Atau satu-satu:
tail -f logs/laravel-serve.log
tail -f logs/npm-dev.log
tail -f logs/queue-worker.log
```

### Cek Status
```bash
./status-dev.sh
```

### Stop Semua Service
```bash
./stop-dev.sh
```

### Restart (Stop lalu Start lagi)
```bash
./stop-dev.sh && ./start-dev.sh
```

---

## 🔧 Troubleshooting

### Error: "Port already in use"
```bash
# Cek process yang pakai port 8000
lsof -i :8000

# Kill manual jika perlu
pkill -f "php artisan serve"
```

### Error: "Permission denied"
```bash
# Berikan permission execute
chmod +x start-dev.sh stop-dev.sh status-dev.sh
```

### Service tidak stop dengan script
```bash
# Stop manual semua process Laravel
pkill -f "php artisan"
pkill -f "npm run dev"
```

### Clear semua PID files
```bash
rm .*.pid
```

---

## 💡 Tips

1. **Development Mode**: Pakai script ini untuk development lokal
2. **Production**: Jangan pakai script ini di production! Pakai supervisor/systemd
3. **Email Queue**: Queue worker otomatis jalan, email langsung terkirim
4. **Hot Reload**: Vite auto-reload saat ada perubahan CSS/JS
5. **Log Files**: Cek logs jika ada error

---

## 🎯 Workflow Recommended

```bash
# Pagi (Mulai kerja)
./start-dev.sh

# Siang (Cek status)
./status-dev.sh

# Malam (Selesai kerja)
./stop-dev.sh
```

---

## ⚙️ Konfigurasi

### Ubah Port Laravel
Edit `start-dev.sh`, line:
```bash
run_service "laravel-serve" "php artisan serve --port=8080" "logs/laravel-serve.log"
```

### Tambah Worker Queue
Edit `start-dev.sh`, tambahkan:
```bash
run_service "queue-worker-2" "php artisan queue:work --queue=emails" "logs/queue-emails.log"
```

---

**Dibuat untuk:** Bimbel Excellent Laravel App  
**Tanggal:** 7 November 2025
