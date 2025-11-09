# 🌐 NETWORK SETUP UNTUK NGINX PROXY MANAGER

## Prerequisites di Server

### 1. Buat Docker Network untuk NPM (Sekali Saja)

**Cek network yang ada:**
```bash
docker network ls
```

**Jika `nginx-proxy` belum ada, buat:**
```bash
docker network create nginx-proxy
```

**Verifikasi:**
```bash
docker network inspect nginx-proxy
```

---

## Setup Nginx Proxy Manager

### 1. Pastikan NPM sudah running
```bash
docker ps | grep nginx-proxy-manager
```

### 2. Login ke NPM Web Interface
```
URL: http://your-server-ip:81
Default Login:
  Email: admin@example.com
  Password: changeme
```

**PENTING**: Ganti password default setelah login pertama!

---

## Tambah Proxy Host untuk Laravel App

### 1. Klik "Proxy Hosts" → "Add Proxy Host"

### 2. Tab "Details"
```
Domain Names: 
  - yourdomain.com
  - www.yourdomain.com

Scheme: http
Forward Hostname/IP: bimbel-excellent-app
Forward Port: 80

☑ Cache Assets
☑ Block Common Exploits
☑ Websockets Support
```

**Penjelasan**:
- `bimbel-excellent-app` = nama container Laravel (dari docker-compose.yml)
- Port `80` = Nginx internal di dalam container Laravel
- NPM akan forward request dari domain ke container

### 3. Tab "SSL"
```
☑ Request a New SSL Certificate

Email: your-email@gmail.com

☑ Force SSL
☑ HTTP/2 Support
☑ HSTS Enabled
☑ HSTS Subdomains
```

**Let's Encrypt akan otomatis:**
- Generate SSL certificate
- Auto-renewal setiap 90 hari
- Redirect HTTP → HTTPS

### 4. Tab "Advanced" (Optional)

Tambahkan custom Nginx config:

```nginx
# Increase upload size
client_max_body_size 20M;

# Additional security headers
add_header Strict-Transport-Security "max-age=31536000; includeSubDomains; preload" always;
add_header X-Frame-Options "SAMEORIGIN" always;
add_header X-Content-Type-Options "nosniff" always;
add_header X-XSS-Protection "1; mode=block" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;

# Hide server version
server_tokens off;
```

### 5. Save & Test
- Klik **Save**
- Tunggu beberapa detik untuk SSL provisioning
- Akses `https://yourdomain.com`

---

## Troubleshooting

### ❌ Error: "502 Bad Gateway"
**Penyebab**: Container Laravel belum running atau tidak di network yang sama

**Solusi**:
```bash
# Cek container running
docker ps | grep bimbel-excellent-app

# Cek network container
docker inspect bimbel-excellent-app | grep NetworkMode

# Restart container
cd /path/to/laravel-app
docker-compose restart
```

### ❌ Error: "Unable to obtain SSL certificate"
**Penyebab**: Domain belum pointing ke IP server atau port 80/443 blocked

**Solusi**:
```bash
# Cek DNS
nslookup yourdomain.com

# Cek port terbuka
sudo netstat -tlnp | grep -E '80|443'

# Cek firewall
sudo ufw status
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
```

### ❌ Container tidak bisa connect ke NPM
**Penyebab**: Network tidak sama

**Solusi**:
```bash
# Pastikan NPM di network nginx-proxy
docker inspect nginx-proxy-manager | grep NetworkMode

# Pastikan Laravel app juga di network nginx-proxy (sudah di-set di docker-compose.yml)
docker inspect bimbel-excellent-app | grep Networks -A 5
```

---

## Verifikasi Setup

### 1. Cek Network Connections
```bash
# List semua container di network nginx-proxy
docker network inspect nginx-proxy --format='{{range .Containers}}{{.Name}} {{end}}'

# Expected output:
# nginx-proxy-manager bimbel-excellent-app
```

### 2. Test dari dalam NPM Container
```bash
# Masuk ke NPM container
docker exec -it nginx-proxy-manager sh

# Test curl ke Laravel app
curl -I http://bimbel-excellent-app

# Expected: HTTP/1.1 200 OK
```

### 3. Test dari Browser
```
http://yourdomain.com    → Redirect ke HTTPS
https://yourdomain.com   → Show Laravel app ✅
```

---

## Network Architecture

```
Internet (HTTPS)
     ↓
[Nginx Proxy Manager] (Port 80, 443)
     ↓ (network: nginx-proxy)
[bimbel-excellent-app] (Port 80 internal)
     ↓ (network: internal)
[bimbel-excellent-db] (Port 3306)
```

**Network Isolation**:
- `nginx-proxy`: External network - NPM dapat akses Laravel
- `internal`: Private network - Hanya Laravel yang bisa akses Database

**Security Benefits**:
- Database tidak exposed ke internet
- Hanya NPM yang bisa akses Laravel
- SSL termination di NPM
- Auto-renewal SSL certificate

---

## Advanced: Multiple Domains

Jika ingin setup multiple subdomain (e.g., admin.yourdomain.com):

### 1. Tambah Proxy Host Baru di NPM
```
Domain: admin.yourdomain.com
Forward to: bimbel-excellent-app:80
SSL: Enable

Advanced Config:
location / {
    proxy_pass http://bimbel-excellent-app;
    proxy_set_header Host $host;
    proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    proxy_set_header X-Forwarded-Proto $scheme;
    
    # Redirect /admin requests
    rewrite ^/$ /admin permanent;
}
```

### 2. Update Laravel .env
```env
APP_URL=https://yourdomain.com
ADMIN_URL=https://admin.yourdomain.com
```

---

## Monitoring

### NPM Access Logs
```bash
docker logs -f nginx-proxy-manager | grep yourdomain.com
```

### Laravel App Logs
```bash
docker-compose logs -f app
```

### Combined Monitoring
```bash
# Terminal 1: NPM logs
docker logs -f nginx-proxy-manager

# Terminal 2: Laravel logs
cd /path/to/laravel-app
docker-compose logs -f
```

---

## Summary Checklist

Sebelum production:
- [ ] Docker network `nginx-proxy` sudah dibuat
- [ ] Laravel container running di network yang benar
- [ ] Domain sudah pointing ke IP server
- [ ] Proxy Host sudah ditambahkan di NPM
- [ ] SSL certificate berhasil di-generate
- [ ] Force SSL enabled
- [ ] Test akses dari browser (HTTPS working)
- [ ] Upload file test (max 20MB)
- [ ] Login/logout test
- [ ] Database connection test

**Status**: ✅ Ready for Production
