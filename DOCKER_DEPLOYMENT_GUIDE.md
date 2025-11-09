# 🚀 DOCKER DEPLOYMENT GUIDE
**Bimbel Excellent - Laravel App dengan Nginx Proxy Manager**

---

## 📋 PREREQUISITE DI SERVER

### 1. Docker & Docker Compose
```bash
# Cek versi Docker
docker --version  # Minimal: 20.10+
docker-compose --version  # Minimal: 2.0+
```

### 2. Nginx Proxy Manager
Pastikan Nginx Proxy Manager sudah running dan memiliki network `nginx-proxy`.

**Cek network yang ada:**
```bash
docker network ls
```

**Jika network `nginx-proxy` belum ada, buat dulu:**
```bash
docker network create nginx-proxy
```

---

## 📦 FILE YANG PERLU DI-COMPRESS & UPLOAD

### File Structure untuk Upload:
```
laravel-app/
├── app/                        # ✅ Upload
├── bootstrap/                  # ✅ Upload
├── config/                     # ✅ Upload
├── database/                   # ✅ Upload
├── public/                     # ✅ Upload
├── resources/                  # ✅ Upload
├── routes/                     # ✅ Upload
├── storage/                    # ✅ Upload (tapi isinya akan di-clear)
├── docker/                     # ✅ Upload (PENTING!)
│   ├── entrypoint.sh
│   ├── nginx/default.conf
│   ├── php/php-fpm.conf
│   ├── php/php.ini
│   ├── supervisor/supervisord.conf
│   └── mysql/init.sql          # ✅ Database dump
├── Dockerfile                  # ✅ Upload
├── docker-compose.yml          # ✅ Upload
├── .dockerignore               # ✅ Upload
├── composer.json               # ✅ Upload
├── composer.lock               # ✅ Upload
├── package.json                # ✅ Upload
├── artisan                     # ✅ Upload
└── .env.example                # ✅ Upload

❌ JANGAN UPLOAD:
├── .env                        # Buat manual di server
├── /node_modules               # Akan di-install otomatis
├── /vendor                     # Akan di-install otomatis
├── /storage/logs/*             # Akan dibuat otomatis
├── *.py                        # Python scripts (tidak perlu)
└── *.md                        # Documentation (optional)
```

### Cara Compress:
```bash
cd /home/sutris/laravel-app-v5

# Compress hanya file yang dibutuhkan (exclude vendor, node_modules, dll)
tar -czvf laravel-app-docker.tar.gz \
  --exclude='laravel-app/vendor' \
  --exclude='laravel-app/node_modules' \
  --exclude='laravel-app/.env' \
  --exclude='laravel-app/.git' \
  --exclude='laravel-app/storage/logs/*' \
  --exclude='laravel-app/storage/framework/cache/*' \
  --exclude='laravel-app/storage/framework/sessions/*' \
  --exclude='laravel-app/storage/framework/views/*' \
  --exclude='laravel-app/*.py' \
  --exclude='laravel-app/*.sql' \
  laravel-app/
```

**Ukuran file**: Sekitar 10-20 MB (tanpa vendor & node_modules)

---

## 🔧 SETUP DI SERVER

### 1. Upload & Extract File
```bash
# Upload file laravel-app-docker.tar.gz ke server

# Extract
tar -xzvf laravel-app-docker.tar.gz
cd laravel-app/
```

### 2. Buat File .env untuk Production
```bash
cp .env.example .env
nano .env
```

**Konfigurasi .env yang WAJIB diubah:**
```env
APP_NAME="Bimbel Excellent"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com  # Ganti dengan domain Anda

# Generate APP_KEY nanti setelah container running

# Database (sesuaikan dengan docker-compose.yml)
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel_bimbel
DB_USERNAME=laravel_user
DB_PASSWORD=your_secure_password_here  # GANTI dengan password yang kuat

# Session (PENTING untuk security)
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_SECURE_COOKIE=true   # Karena pakai HTTPS (via Nginx Proxy Manager)
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

# Cache
CACHE_DRIVER=file
QUEUE_CONNECTION=database

# Mail (opsional, sesuaikan dengan setup email Anda)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 3. Buat File .env untuk Docker Compose
```bash
nano .env.docker
```

**Isi .env.docker:**
```env
# Database credentials (harus sama dengan .env Laravel)
DB_DATABASE=laravel_bimbel
DB_USERNAME=laravel_user
DB_PASSWORD=your_secure_password_here
DB_ROOT_PASSWORD=your_root_password_here
```

### 4. Update docker-compose.yml (Optional)
Jika nama network Nginx Proxy Manager Anda bukan `nginx-proxy`, edit:
```bash
nano docker-compose.yml
```

Ubah bagian networks:
```yaml
networks:
  nginx-proxy:
    external: true
    name: nama-network-npm-anda  # Ganti jika beda
```

---

## 🚀 DEPLOYMENT STEPS

### 1. Pastikan Network Nginx Proxy Manager Ada
```bash
# Cek network
docker network ls | grep nginx-proxy

# Jika belum ada, buat:
docker network create nginx-proxy
```

### 2. Build & Run Container
```bash
# Build image dan start containers
docker-compose up -d --build

# Lihat logs untuk memastikan tidak ada error
docker-compose logs -f
```

**Output yang diharapkan:**
```
✅ Database is ready!
🔒 Setting permissions...
🔗 Creating storage symlink...
📦 Running database migrations...
🧹 Clearing cache...
⚡ Caching configuration...
🚀 Optimizing application...
✅ Application ready!
```

### 3. Generate Application Key
```bash
docker-compose exec app php artisan key:generate
```

### 4. Verifikasi Container Running
```bash
docker ps

# Expected output:
# bimbel-excellent-app    Up
# bimbel-excellent-db     Up
```

### 5. Test Aplikasi
```bash
# Cek response dari container
docker-compose exec app curl -I http://localhost

# Expected: HTTP/1.1 200 OK
```

---

## 🌐 SETUP NGINX PROXY MANAGER

### 1. Login ke Nginx Proxy Manager
```
URL: http://your-server-ip:81
Default: admin@example.com / changeme
```

### 2. Add Proxy Host
**Settings:**
- **Domain Names**: `yourdomain.com`, `www.yourdomain.com`
- **Scheme**: `http`
- **Forward Hostname/IP**: `bimbel-excellent-app` (nama container)
- **Forward Port**: `80`
- **Cache Assets**: ✅ Enabled
- **Block Common Exploits**: ✅ Enabled
- **Websockets Support**: ✅ Enabled (jika pakai Laravel Echo)

**SSL Tab:**
- **SSL Certificate**: Request a New SSL Certificate (Let's Encrypt)
- **Force SSL**: ✅ Enabled
- **HTTP/2 Support**: ✅ Enabled
- **HSTS Enabled**: ✅ Enabled

**Advanced Tab (Optional):**
```nginx
# Increase client max body size untuk upload
client_max_body_size 20M;

# Security headers (tambahan)
add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
add_header X-Frame-Options "SAMEORIGIN" always;
add_header X-Content-Type-Options "nosniff" always;
```

### 3. Save & Test
- Klik **Save**
- Akses `https://yourdomain.com`
- Seharusnya aplikasi sudah bisa diakses dengan HTTPS ✅

---

## 🗄️ DATABASE MANAGEMENT

### 1. Import Database (Otomatis)
Database akan otomatis di-import dari `docker/mysql/init.sql` saat container pertama kali dibuat.

### 2. Manual Import (Jika Perlu)
```bash
# Copy file SQL ke container
docker cp database-backup.sql bimbel-excellent-db:/tmp/

# Import ke database
docker-compose exec db mysql -u laravel_user -p laravel_bimbel < /tmp/database-backup.sql
```

### 3. Export Database (Backup)
```bash
# Export database
docker-compose exec db mysqldump -u laravel_user -p laravel_bimbel > backup-$(date +%Y%m%d).sql
```

### 4. Akses MySQL CLI
```bash
docker-compose exec db mysql -u laravel_user -p
```

---

## 🔒 SECURITY CHECKLIST

### ✅ Before Going Live:
- [ ] `APP_DEBUG=false` di .env
- [ ] `APP_ENV=production` di .env
- [ ] `SESSION_SECURE_COOKIE=true` di .env
- [ ] Gunakan password database yang kuat
- [ ] SSL Certificate aktif di Nginx Proxy Manager
- [ ] Force SSL enabled
- [ ] File permissions sudah benar (otomatis via entrypoint.sh)
- [ ] Rate limiting sudah aktif (sudah ada di routes/web.php)
- [ ] Backup database setup (lihat bagian backup di bawah)

---

## 📊 MONITORING & MAINTENANCE

### Logs
```bash
# Application logs
docker-compose logs -f app

# Database logs
docker-compose logs -f db

# Nginx logs (di dalam container)
docker-compose exec app tail -f /var/log/nginx/access.log
docker-compose exec app tail -f /var/log/nginx/error.log

# Laravel logs
docker-compose exec app tail -f /var/www/html/storage/logs/laravel.log
```

### Restart Services
```bash
# Restart semua
docker-compose restart

# Restart hanya app
docker-compose restart app

# Restart hanya database
docker-compose restart db
```

### Update Application
```bash
# Pull latest code dari Git
git pull origin main

# Rebuild container
docker-compose up -d --build

# Clear cache
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear

# Optimize
docker-compose exec app php artisan optimize
```

### Database Backup Automation
```bash
# Buat script backup
nano /home/backup-db.sh
```

**Isi script:**
```bash
#!/bin/bash
BACKUP_DIR="/home/backups"
DATE=$(date +%Y%m%d_%H%M%S)
mkdir -p $BACKUP_DIR

docker-compose -f /path/to/laravel-app/docker-compose.yml exec -T db \
  mysqldump -u laravel_user -pyour_password laravel_bimbel \
  > $BACKUP_DIR/bimbel_excellent_$DATE.sql

# Keep only last 7 days
find $BACKUP_DIR -name "*.sql" -mtime +7 -delete

echo "Backup completed: bimbel_excellent_$DATE.sql"
```

**Setup cron:**
```bash
chmod +x /home/backup-db.sh

# Edit crontab
crontab -e

# Backup setiap hari jam 2 pagi
0 2 * * * /home/backup-db.sh >> /var/log/db-backup.log 2>&1
```

---

## 🐛 TROUBLESHOOTING

### Container tidak bisa start
```bash
# Cek logs
docker-compose logs

# Cek network
docker network ls
docker network inspect nginx-proxy

# Recreate containers
docker-compose down
docker-compose up -d --build
```

### Database connection error
```bash
# Cek database container
docker-compose exec db mysql -u root -p -e "SHOW DATABASES;"

# Cek credentials di .env
cat .env | grep DB_

# Restart database
docker-compose restart db
```

### Permission denied errors
```bash
# Fix permissions
docker-compose exec app chown -R www-data:www-data /var/www/html
docker-compose exec app chmod -R 775 /var/www/html/storage
docker-compose exec app chmod -R 775 /var/www/html/bootstrap/cache
```

### SSL certificate error di Nginx Proxy Manager
- Pastikan domain sudah pointing ke IP server
- Pastikan port 80 dan 443 terbuka di firewall
- Tunggu beberapa menit untuk DNS propagation
- Coba request ulang certificate

### Upload file tidak bisa
```bash
# Cek PHP upload limits
docker-compose exec app php -i | grep upload_max_filesize
docker-compose exec app php -i | grep post_max_size

# Sudah di-set di docker/php/php.ini:
# upload_max_filesize = 20M
# post_max_size = 25M
```

---

## 🎯 QUICK REFERENCE

### Common Commands
```bash
# Start all containers
docker-compose up -d

# Stop all containers
docker-compose down

# Rebuild containers
docker-compose up -d --build

# View logs
docker-compose logs -f

# Enter app container
docker-compose exec app sh

# Run artisan commands
docker-compose exec app php artisan [command]

# Clear all caches
docker-compose exec app php artisan optimize:clear
```

### File Locations
```
Application: /var/www/html (inside container)
Database: /var/lib/mysql (inside container)
Logs: /var/www/html/storage/logs
Nginx Config: docker/nginx/default.conf
PHP Config: docker/php/php.ini
Database Dump: docker/mysql/init.sql
```

---

## 📞 SUPPORT

**Developer**: Bimbel Excellent Team  
**Deployment Date**: <?php echo date('Y-m-d'); ?>  
**Docker Version**: 20.10+  
**PHP Version**: 8.4  
**MySQL Version**: 8.0  
**Nginx**: Alpine Linux

---

## ✅ CHECKLIST SEBELUM COMPRESS

- [x] Database sudah di-export ke `docker/mysql/init.sql` ✅
- [x] Dockerfile sudah dibuat
- [x] docker-compose.yml sudah dibuat
- [x] .dockerignore sudah dibuat
- [x] File konfigurasi Docker (nginx, php, supervisor) sudah dibuat
- [x] Entrypoint script sudah dibuat
- [ ] .env.example sudah diupdate dengan konfigurasi production
- [ ] README.md sudah diupdate (optional)

**Siap untuk compress dan upload!** 🚀
