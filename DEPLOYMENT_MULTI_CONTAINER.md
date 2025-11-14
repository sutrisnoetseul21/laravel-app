# 🚀 Deployment Guide - Multi Container (Nginx + PHP-FPM)

## 📋 Arsitektur

```
┌─────────────────────────────────────────────┐
│   Nginx Proxy Manager (NPM)                │
│   Domain: bimbel.raportsmp.my.id            │
│   Port: 80/443                              │
└──────────────┬──────────────────────────────┘
               │
               ▼
┌──────────────────────────────────────────────┐
│  Container: bimbel-excellent-nginx           │
│  Image: nginx:alpine                         │
│  Port: 80 (internal)                         │
│  - Serve static files (CSS, JS, images)      │
│  - Forward PHP requests ke PHP-FPM           │
└──────────────┬───────────────────────────────┘
               │ fastcgi_pass app:9000
               ▼
┌──────────────────────────────────────────────┐
│  Container: bimbel-excellent-app             │
│  Image: php:8.3-fpm-alpine                   │
│  Port: 9000 (internal)                       │
│  - Execute PHP code                          │
│  - Laravel application logic                 │
└──────────────┬───────────────────────────────┘
               │
               ▼
┌──────────────────────────────────────────────┐
│  Container: central_db                       │
│  Database: MariaDB 10.6                      │
│  Port: 3306                                  │
└──────────────────────────────────────────────┘
```

## 🎯 Keuntungan Arsitektur Ini

✅ **Separation of Concerns** - setiap service fokus pada tugasnya  
✅ **Easy Troubleshooting** - log terpisah per container  
✅ **Scalable** - bisa tambah worker PHP-FPM jika perlu  
✅ **Easy Maintenance** - update Nginx tanpa rebuild PHP  
✅ **Best Practice** - one process per container  

## 📝 Prerequisites

1. ✅ Docker & Docker Compose installed
2. ✅ Network `proxy-net` sudah dibuat
3. ✅ Database container `central_db` sudah running
4. ✅ Nginx Proxy Manager sudah running  

## 📝 Perubahan yang Dilakukan

### 1. **Dockerfile** (PHP-FPM Only)
- Base image: `php:8.3-fpm-alpine` (sesuai requirement Laravel 12)
- Install PHP extensions: pdo_mysql, mbstring, gd, zip, dll
- No Nginx, no Supervisor di base image
- Composer install dependencies saat build
- Size: ~200MB (vs ~500MB dengan nginx included)

### 2. **docker-compose.yml** (2 Services)
- Service `app`: PHP-FPM container (port 9000)
- Service `nginx`: Official Nginx Alpine (port 80)
- Nginx depends on app
- Environment variables untuk production
- Volume untuk storage dan bootstrap/cache

### 3. **Konfigurasi Nginx** (`docker/nginx/default.conf`)
- `fastcgi_pass app:9000` → kirim request ke container app via TCP
- Serve static files langsung (CSS, JS, images)
- Security headers (X-Frame-Options, X-Content-Type-Options, dll)
- Client max body size: 20M (untuk upload)

### 4. **Konfigurasi PHP-FPM** (`docker/php/php-fpm.conf`)
- `listen = 9000` → listen di TCP (bukan unix socket)
- `clear_env = no` → forward environment variables
- Process manager: `pm = dynamic` dengan pm.max_children, pm.start_servers, dll
- Request timeout settings untuk prevent hanging

### 5. **PHP Configuration** (`docker/php/php.ini`)
- `memory_limit = 512M` → cukup untuk Laravel + composer
- `upload_max_filesize = 20M` dan `post_max_size = 20M`
- `opcache.enable = 1` → cache opcode untuk performance
- `expose_php = Off` → security (hide PHP version header)

### 6. **docker-setup.sh** (Automated Setup Script)
- 9-step deployment process dengan validasi
- Check prerequisites: Docker, network proxy-net, database central_db
- Generate .env dari .env.example
- Generate APP_KEY dengan `php artisan key:generate --show`
- Build multi-container images
- Provide NPM proxy configuration instructions untuk domain

## 🚀 Deployment Steps

### Opsi 1: Menggunakan Script Otomatis (Recommended)

```bash
# Upload semua file ke server
scp -P 2609 -r laravel-app sutris@10.77.77.1:~/

# SSH ke server
ssh -p 2609 sutris@10.77.77.1

# Copy ke direktori production
sudo cp -r ~/laravel-app/* /srv/3-aplikasi/laravel-app/
cd /srv/3-aplikasi/laravel-app

# Jalankan script setup
chmod +x docker-setup.sh
sudo ./docker-setup.sh
```

Script akan otomatis:
- ✅ Validasi Docker & network proxy-net
- ✅ Validasi database central_db
- ✅ Generate .env file
- ✅ Generate APP_KEY
- ✅ Build multi-container images
- ✅ Start containers
- ✅ Run migrations & seeders
- ✅ Tampilkan instruksi NPM proxy setup

### Opsi 2: Manual Deployment

### Step 1: Masuk ke Server
```bash
ssh -p 2609 sutris@10.77.77.1
cd /srv/3-aplikasi/laravel-app
```

### Step 2: Stop Container Lama (jika ada)
```bash
docker compose down
```

### Step 3: Update File .env
```bash
# Pastikan .env sudah ada dan sesuai
cp .env.example .env
nano .env  # Edit sesuai kebutuhan
```

**Setting penting di .env:**
```env
APP_KEY=base64:GynuLqneGlexDShmzdq0y9b2xZwce5GEYXrVDxn4QP0=
APP_URL=https://bimbel.raportsmp.my.id

DB_CONNECTION=mysql
DB_HOST=central_db
DB_PORT=3306
DB_DATABASE=bimbel_excellent
DB_USERNAME=bimbel_user
DB_PASSWORD=tLp/mss)!JJLoErW

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=sutrisnoetseul@gmail.com
MAIL_PASSWORD=pzyewjouemoplsid
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=sutrisnoetseul@gmail.com
MAIL_FROM_NAME="Bimbel Excellent"

QUEUE_CONNECTION=database
```

### Step 4: Build Multi-Container Images
```bash
docker compose build --no-cache
```

### Step 5: Start Containers
```bash
docker compose up -d
```

Containers yang akan berjalan:
- `bimbel-excellent-app` (PHP-FPM di port 9000)
- `bimbel-excellent-nginx` (Nginx di port 80)

### Step 6: Cek Status Containers
```bash
docker compose ps
```

Output yang diharapkan:
```
NAME                      STATUS    PORTS
bimbel-excellent-app      Up        9000/tcp
bimbel-excellent-nginx    Up        0.0.0.0:8085->80/tcp
```

### Step 7: Run Migrations (jika belum)
```bash
docker compose exec app php artisan migrate --force
```

### Step 8: Setup Nginx Proxy Manager

Login ke NPM: https://npm.raportsmp.my.id

**Add Proxy Host:**
- Domain: `bimbel.raportsmp.my.id`
- Forward Hostname/IP: `bimbel-excellent-nginx` (nama container)
- Forward Port: `80`
- Cache Assets: ✅ ON
- Block Common Exploits: ✅ ON
- Websockets Support: ✅ ON

**SSL Tab:**
- SSL Certificate: Request New (Let's Encrypt)
- Force SSL: ✅ ON
- HTTP/2 Support: ✅ ON
- HSTS Enabled: ✅ ON

### Step 9: Test Aplikasi
```bash
# Cek logs
docker compose logs -f --tail=50

# Test dari server
curl -I http://localhost:8085

# Test dari browser
# https://bimbel.raportsmp.my.id
```

### Step 10: Setup Queue Worker (untuk Email)

**Opsi A: Run Manual (untuk testing)**
```bash
docker compose exec app php artisan queue:work --daemon
```

**Opsi B: Add ke Supervisor (recommended untuk production)**
Edit `docker/supervisor/supervisord.conf` sudah include laravel-worker, tapi perlu update Dockerfile:

```dockerfile
# Di Dockerfile, ganti CMD:
CMD ["supervisord", "-c", "/etc/supervisor/supervisord.conf"]
```

Rebuild container untuk aktivasi queue worker otomatis.

---

## 🔍 Troubleshooting

# Log Nginx
docker logs -f bimbel-excellent-nginx
```

---

## 🔍 Troubleshooting

### Problem 1: Container Restart Terus

**Check logs:**
```bash
docker compose logs app --tail=100
docker compose logs nginx --tail=100
```

**Common issues:**
- ❌ Database tidak bisa diakses → Cek central_db running & network proxy-net
- ❌ Migration error → Set `SKIP_MIGRATIONS=true` di entrypoint.sh
- ❌ APP_KEY tidak valid → Generate ulang dengan `php artisan key:generate --show`

**Debug steps:**
```bash
# Cek database connection
docker compose exec app php artisan tinker
>>> DB::connection()->getPdo();

# Cek PHP-FPM process
docker compose exec app ps aux | grep php-fpm

# Cek permissions
docker compose exec app ls -la storage/logs
```

### Problem 2: 502 Bad Gateway

**Penyebab:**
1. ❌ PHP-FPM tidak running atau crash
2. ❌ Nginx tidak bisa connect ke PHP-FPM (network issue)
3. ❌ PHP-FPM listen di unix socket (harusnya TCP)

**Check steps:**
```bash
# 1. Cek PHP-FPM listen di port 9000
docker compose exec app netstat -tuln | grep 9000
# Expected: tcp  0  0  0.0.0.0:9000  0.0.0.0:*  LISTEN

# 2. Cek network connection nginx -> app
docker compose exec nginx ping app
# Expected: 64 bytes from...

# 3. Test PHP-FPM dari nginx container
docker compose exec nginx wget -O- http://app:9000 2>&1
# Expected: muncul response (bukan connection refused)

# 4. Cek nginx error log
docker compose logs nginx | grep error
```

**Fix:**
- Pastikan `docker/php/php-fpm.conf` punya `listen = 9000`
- Pastikan `docker/nginx/default.conf` punya `fastcgi_pass app:9000;`
- Restart containers: `docker compose restart`

### Problem 3: Static Files (CSS/JS) Tidak Load

**Penyebab:** Volume `./public` tidak ter-mount di nginx container

**Check:**
```bash
# Cek volume mounts nginx container
docker inspect bimbel-excellent-nginx | grep -A 10 Mounts

# Cek file di dalam nginx container
docker compose exec nginx ls -la /var/www/html/public/css
docker compose exec nginx ls -la /var/www/html/public/build
```

**Fix:**
```bash
# Pastikan Vite assets sudah di-build
npm run build

# Cek public/build/manifest.json ada
ls -la public/build/

# Restart nginx
docker compose restart nginx
```

### Problem 4: Vite Manifest Not Found

**Error:** `Vite manifest not found at: /var/www/html/public/build/manifest.json`

**Penyebab:** Assets belum di-build dengan Vite

**Fix:**
```bash
# Install dependencies (di local)
npm install

# Build assets
npm run build

# Upload ke server termasuk folder public/build/
# Re-deploy container
```

### Problem 5: Email Tidak Terkirim

**Penyebab:** Queue worker tidak running

**Check:**
```bash
# Cek jobs table
docker compose exec app php artisan queue:failed
docker compose exec app php artisan tinker
>>> DB::table('jobs')->count();
```

**Fix:**
```bash
# Opsi 1: Run queue worker manual
docker compose exec -d app php artisan queue:work --daemon

# Opsi 2: Use supervisor (update Dockerfile CMD)
# Lihat Step 10 deployment
```

### Problem 6: Permission Denied di storage/logs

**Fix:**
```bash
docker compose exec app chown -R www-data:www-data /var/www/html/storage
docker compose exec app chown -R www-data:www-data /var/www/html/bootstrap/cache
docker compose exec app chmod -R 775 /var/www/html/storage
docker compose exec app chmod -R 775 /var/www/html/bootstrap/cache
```

## 📊 Monitoring

### Check Resource Usage
```bash
docker stats bimbel-excellent-app bimbel-excellent-nginx
```

Output:
```
CONTAINER              CPU %   MEM USAGE / LIMIT    MEM %   NET I/O
bimbel-excellent-app   5%      150MiB / 2GiB       7.5%    1.2kB / 800B
bimbel-excellent-nginx 0.5%    10MiB / 2GiB        0.5%    800B / 1.2kB
```

### Check Container Logs (Real-time)
```bash
# All containers
docker compose logs -f

# Specific container
docker compose logs -f app
docker compose logs -f nginx

# Last 100 lines
docker compose logs --tail=100 app
```

### Check Disk Usage
```bash
docker system df
```

### Check Container Health & Uptime
```bash
docker compose ps
```

### Check Active Processes
```bash
# PHP-FPM processes
docker compose exec app ps aux | grep php-fpm

# Nginx processes  
docker compose exec nginx ps aux | grep nginx
```

## 🔄 Update & Maintenance

### Update Application Code
```bash
cd /srv/3-aplikasi/laravel-app

# Backup database terlebih dahulu
docker compose exec app php artisan db:backup  # jika ada package backup

# Pull latest code
git pull  # atau upload manual

# Rebuild app container (jika ada dependency baru)
docker compose build app

# Restart app
docker compose up -d app

# Clear cache
docker compose exec app php artisan config:clear
docker compose exec app php artisan cache:clear
docker compose exec app php artisan view:clear
docker compose exec app php artisan route:cache
docker compose exec app php artisan config:cache

# Run migrations (jika ada)
docker compose exec app php artisan migrate --force
```

### Update Nginx Configuration
```bash
# Edit nginx config
nano docker/nginx/default.conf

# Restart nginx only (no rebuild needed)
docker compose restart nginx

# Or reload nginx
docker compose exec nginx nginx -s reload
```

### Update PHP Configuration
```bash
# Edit php.ini atau php-fpm.conf
nano docker/php/php.ini
nano docker/php/php-fpm.conf

# Rebuild & restart app container
docker compose build app
docker compose up -d app
```

### Rebuild Everything (Clean Build)
```bash
docker compose down
docker compose build --no-cache
docker compose up -d
```

### Backup & Restore

**Backup Database:**
```bash
# Manual backup via docker exec
docker exec central_db mysqldump -u bimbel_user -p bimbel_excellent > backup_$(date +%Y%m%d).sql
# Password: tLp/mss)!JJLoErW

# Atau via Laravel
docker compose exec app php artisan db:dump  # jika install spatie/laravel-backup
```

**Backup Application Files:**
```bash
cd /srv/3-aplikasi
tar -czf laravel-app-backup-$(date +%Y%m%d).tar.gz \
    --exclude='laravel-app/vendor' \
    --exclude='laravel-app/node_modules' \
    --exclude='laravel-app/storage/logs/*' \
    laravel-app/
```

**Restore:**
```bash
# Restore database
docker exec -i central_db mysql -u bimbel_user -p bimbel_excellent < backup_20250110.sql

# Restore files
cd /srv/3-aplikasi
tar -xzf laravel-app-backup-20250110.tar.gz
```

---

## 🔐 Security Notes

✅ **Sudah Diimplementasikan:**
- Nginx serve static files dengan cache headers
- PHP-FPM hanya accessible dari nginx container (tidak expose ke host)
- Security headers sudah di-set di nginx config (X-Frame-Options, X-Content-Type-Options, dll)
- `.env` file tidak accessible dari web (location ~ /\.(?!well-known) deny all)
- PHP version hidden (`expose_php = Off`)
- opcache enabled untuk performance
- File upload limit 20M (prevent DoS via large uploads)

⚠️ **Security Checklist:**
- [ ] Ganti APP_KEY production (jangan pakai dari development)
- [ ] Ganti semua password database default
- [ ] Enable firewall di server (ufw atau iptables)
- [ ] Backup database secara regular (cron job)
- [ ] Monitor disk usage storage/logs
- [ ] Update Docker images secara berkala
- [ ] Review access logs untuk suspicious activity

---

## � Performance Optimization

### Opcache (Sudah Enabled)
```ini
# docker/php/php.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=10000
```

### Laravel Optimization (Production)
```bash
# Cache configuration
docker compose exec app php artisan config:cache

# Cache routes
docker compose exec app php artisan route:cache

# Cache views
docker compose exec app php artisan view:cache

# Optimize autoloader
docker compose exec app composer install --optimize-autoloader --no-dev
```

### Nginx Caching
Sudah diatur di `docker/nginx/default.conf`:
```nginx
# Static files cache
location ~* \.(jpg|jpeg|png|gif|ico|css|js|woff|woff2)$ {
    expires 1y;
    add_header Cache-Control "public, immutable";
}
```

---

## 📞 Support & Troubleshooting Workflow

**Jika ada masalah, ikuti urutan ini:**

1. **Cek Status Containers**
   ```bash
   docker compose ps
   docker compose logs --tail=50
   ```

2. **Verify Network Connectivity**
   ```bash
   docker compose exec nginx ping app
   docker compose exec app ping central_db
   ```

3. **Check File Permissions**
   ```bash
   docker compose exec app ls -la storage/
   docker compose exec app ls -la bootstrap/cache/
   ```

4. **Verify Environment Variables**
   ```bash
   docker compose exec app php artisan tinker
   >>> env('APP_KEY')
   >>> env('DB_HOST')
   >>> config('database.connections.mysql')
   ```

5. **Test Database Connection**
   ```bash
   docker compose exec app php artisan migrate:status
   ```

6. **Check Logs Detail**
   ```bash
   docker compose exec app tail -f storage/logs/laravel.log
   docker compose exec nginx tail -f /var/log/nginx/error.log
   ```

---

**Deployment Architecture:** Multi-Container (Nginx + PHP-FPM Separated)  
**PHP Version:** 8.3 FPM Alpine  
**Laravel Version:** 12.x  
**Last Updated:** 2025-01-10  
**Tested On:** Production Server (10.77.77.1:2609)
**Architecture:** Multi-Container (Nginx + PHP-FPM)
