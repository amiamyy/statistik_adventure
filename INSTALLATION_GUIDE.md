# 📘 PANDUAN INSTALASI LENGKAP - STATISTIK ADVENTURE

Panduan step-by-step instalasi aplikasi Statistik Adventure dari awal hingga siap digunakan.

---

## 📋 DAFTAR ISI

1. [Persyaratan Sistem](#persyaratan-sistem)
2. [Persiapan Environment](#persiapan-environment)
3. [Instalasi Aplikasi](#instalasi-aplikasi)
4. [Konfigurasi Database](#konfigurasi-database)
5. [Build & Compile Assets](#build--compile-assets)
6. [Menjalankan Aplikasi](#menjalankan-aplikasi)
7. [Testing & Verifikasi](#testing--verifikasi)
8. [Troubleshooting](#troubleshooting)
9. [Deploy ke Production](#deploy-ke-production)

---

## 1. PERSYARATAN SISTEM

### Minimum Requirements:

- **PHP:** >= 8.2
- **Composer:** Latest version
- **Node.js:** >= 18.x
- **NPM:** >= 9.x (atau Yarn)
- **MySQL:** >= 8.0 (atau MariaDB >= 10.3)
- **Web Server:** Apache atau Nginx
- **RAM:** Minimal 2GB
- **Storage:** Minimal 500MB

### Software yang Diperlukan:

1. **XAMPP** (Windows/Mac/Linux) atau **Laragon** (Windows)
   - Download: https://www.apachefriends.org/
   - Atau Laragon: https://laragon.org/

2. **Composer**
   - Download: https://getcomposer.org/download/

3. **Node.js & NPM**
   - Download: https://nodejs.org/ (pilih LTS version)

4. **Git** (Optional, untuk version control)
   - Download: https://git-scm.com/

---

## 2. PERSIAPAN ENVIRONMENT

### Step 1: Install XAMPP/Laragon

**Windows (XAMPP):**
```bash
# Download dan install XAMPP dari:
https://www.apachefriends.org/download.html

# Atau Laragon dari:
https://laragon.org/download/

# Jalankan XAMPP Control Panel
# Start Apache dan MySQL
```

**Verifikasi PHP:**
```bash
php -v
# Output harus: PHP 8.2.x atau lebih tinggi
```

### Step 2: Install Composer

**Windows:**
```bash
# Download Composer-Setup.exe
https://getcomposer.org/Composer-Setup.exe

# Jalankan installer
# Pilih PHP executable (biasanya C:\xampp\php\php.exe)

# Verifikasi
composer -v
```

### Step 3: Install Node.js & NPM

```bash
# Download dan install Node.js LTS
https://nodejs.org/

# Verifikasi
node -v   # harus: v18.x.x atau lebih tinggi
npm -v    # harus: 9.x.x atau lebih tinggi
```

---

## 3. INSTALASI APLIKASI

### Step 1: Extract Project

```bash
# Extract folder 'statistik-adventure' ke:
# - XAMPP: C:\xampp\htdocs\
# - Laragon: C:\laragon\www\

# Atau gunakan terminal:
cd C:\xampp\htdocs
# (atau cd C:\laragon\www untuk Laragon)
```

### Step 2: Install Dependencies PHP

```bash
# Masuk ke folder project
cd statistik-adventure

# Install dependencies Laravel
composer install

# Tunggu hingga selesai (bisa memakan waktu 2-5 menit)
```

**Output yang diharapkan:**
```
Discovered Package: ...
Publishing complete.
```

### Step 3: Install Dependencies JavaScript

```bash
# Masih di folder project
npm install

# Tunggu hingga selesai (bisa memakan waktu 3-10 menit)
```

**Output yang diharapkan:**
```
added XXX packages in XXs
```

### Step 4: Setup Environment File

```bash
# Copy .env.example menjadi .env
copy .env.example .env

# (untuk Linux/Mac gunakan: cp .env.example .env)
```

### Step 5: Generate Application Key

```bash
php artisan key:generate
```

**Output:**
```
Application key set successfully.
```

---

## 4. KONFIGURASI DATABASE

### Step 1: Buat Database di MySQL

**Via phpMyAdmin:**
1. Buka browser: `http://localhost/phpmyadmin`
2. Login (default: username `root`, password kosong)
3. Klik tab "Databases"
4. Buat database baru dengan nama: `statistik_adventure`
5. Collation: `utf8mb4_unicode_ci`

**Via Command Line:**
```bash
# Buka MySQL CLI
mysql -u root -p

# Buat database
CREATE DATABASE statistik_adventure CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Keluar
exit;
```

### Step 2: Konfigurasi File .env

Buka file `.env` dengan text editor, edit bagian database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=statistik_adventure
DB_USERNAME=root
DB_PASSWORD=

# Jika MySQL Anda pakai password, isi DB_PASSWORD
# Contoh: DB_PASSWORD=rahasia123
```

### Step 3: Run Migrations

```bash
php artisan migrate
```

**Output yang diharapkan:**
```
Migration table created successfully.
Migrating: 2024_01_01_000000_create_users_table
Migrated:  2024_01_01_000000_create_users_table (XX.XXms)
Migrating: 2024_01_01_000001_create_worlds_table
Migrated:  2024_01_01_000001_create_worlds_table (XX.XXms)
...
```

**⚠️ Jika Error:**
- Pastikan MySQL sudah running
- Cek kredensial DB di `.env`
- Cek apakah database sudah dibuat

### Step 4: Run Seeders (Data Awal)

```bash
php artisan db:seed
```

**Output yang diharapkan:**
```
Seeding: Database\Seeders\UserSeeder
Seeded:  Database\Seeders\UserSeeder (XX.XXms)
Seeding: Database\Seeders\WorldSeeder
Seeded:  Database\Seeders\WorldSeeder (XX.XXms)
...
```

**Data yang di-seed:**
- **Admin Account:** admin@statistik.go.id / admin123
- **User Account:** user@example.com / user123
- **3 Worlds:** Data Nation, Process Core, StatLand
- **23 Levels** dengan konten edukatif
- **Sample Questions** untuk testing
- **Badges** dan achievement system

---

## 5. BUILD & COMPILE ASSETS

### Development Mode (dengan hot reload):

```bash
npm run dev
```

**Output:**
```
VITE v5.x.x  ready in XXX ms

➜  Local:   http://localhost:5173/
➜  Network: use --host to expose
➜  press h + enter to show help
```

**Biarkan terminal ini tetap running!** Ini untuk development.

### Production Mode (untuk deploy):

```bash
npm run build
```

**Output:**
```
vite v5.x.x building for production...
✓ XXX modules transformed.
dist/... (XX kB)
✓ built in XXs
```

---

## 6. MENJALANKAN APLIKASI

### Development Server

**Terminal Baru** (jangan tutup terminal `npm run dev`):

```bash
# Masuk ke folder project
cd C:\xampp\htdocs\statistik-adventure

# Jalankan Laravel server
php artisan serve
```

**Output:**
```
Starting Laravel development server: http://127.0.0.1:8000
[Wed Oct 25 10:00:00 2025] PHP 8.2.x Development Server (http://127.0.0.1:8000) started
```

### Akses Aplikasi

1. **Buka Browser**
2. **Ketik:** `http://localhost:8000` atau `http://127.0.0.1:8000`

**Halaman yang muncul:**
- Landing page dengan animasi
- Tombol Login & Register
- Info 3 dunia game

---

## 7. TESTING & VERIFIKASI

### Step 1: Test Login Admin

1. Buka: `http://localhost:8000/login`
2. Email: `admin@statistik.go.id`
3. Password: `admin123`
4. Klik **Login**

**Yang diharapkan:**
- Redirect ke `/admin` (Admin Dashboard)
- Tampil statistik: Users, Worlds, Levels, Questions
- Menu sidebar: Dashboard, Dunia, Level, Pertanyaan, Users

### Step 2: Test Login User

1. Logout dari admin
2. Login dengan:
   - Email: `user@example.com`
   - Password: `user123`

**Yang diharapkan:**
- Redirect ke `/game/dashboard`
- Tampil XP, Score, Progress
- Bisa akses menu: Dashboard, Dunia, Leaderboard

### Step 3: Test Gameplay

1. Dari dashboard user, klik **"Pilih Dunia"**
2. Pilih **"Data Nation"** (sudah unlocked)
3. Pilih **Level 1** (Pengenalan Satu Data Indonesia)
4. Klik **"Mulai Sekarang"**
5. Jawab pertanyaan
6. Klik **"Jawab"**

**Yang diharapkan:**
- Timer berjalan
- Pertanyaan tampil dengan 4 opsi
- Bisa pilih jawaban
- Feedback benar/salah
- Skor terupdate
- Redirect ke result page setelah selesai

### Step 4: Test Admin Panel

1. Login sebagai admin
2. Pergi ke **Dunia** → Tambah Dunia Baru
3. Isi form dan save
4. Cek apakah muncul di daftar

**Yang diharapkan:**
- Form validasi berjalan
- Data tersimpan
- Tampil di table

---

## 8. TROUBLESHOOTING

### Error: "No application encryption key has been specified"

**Solusi:**
```bash
php artisan key:generate
```

### Error: "SQLSTATE[HY000] [1045] Access denied"

**Penyebab:** Kredensial database salah

**Solusi:**
1. Cek `.env` → `DB_USERNAME` dan `DB_PASSWORD`
2. Sesuaikan dengan setting MySQL Anda
3. Jalankan ulang: `php artisan migrate`

### Error: "Class 'XXX' not found"

**Solusi:**
```bash
composer dump-autoload
php artisan optimize:clear
```

### Error: "npm ERR! code ENOENT"

**Solusi:**
```bash
# Hapus folder node_modules dan file lock
rm -rf node_modules package-lock.json

# Install ulang
npm install
```

### Error: "Vite manifest not found"

**Solusi:**
```bash
# Build assets
npm run build

# Atau jalankan dev mode
npm run dev
```

### Assets (CSS/JS) tidak muncul

**Solusi:**
```bash
# Clear cache
php artisan optimize:clear

# Rebuild assets
npm run build
```

### Migration Error: "Table already exists"

**Solusi:**
```bash
# Fresh migrate (HATI-HATI: menghapus semua data!)
php artisan migrate:fresh --seed
```

### Port 8000 sudah digunakan

**Solusi:**
```bash
# Gunakan port lain
php artisan serve --port=8080

# Akses di: http://localhost:8080
```

---

## 9. DEPLOY KE PRODUCTION

### Persiapan Server

**Requirements:**
- VPS/Server dengan PHP 8.2+
- MySQL/MariaDB
- Nginx atau Apache
- SSL Certificate (Let's Encrypt)
- Domain (opsional)

### Step 1: Upload Files

```bash
# Via FTP/SFTP, upload semua file KECUALI:
- node_modules/
- .env
- storage/
- bootstrap/cache/
```

### Step 2: Setup di Server

```bash
# SSH ke server
ssh user@your-server.com

# Masuk ke folder project
cd /var/www/statistik-adventure

# Install dependencies
composer install --optimize-autoloader --no-dev

# Setup permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Copy dan edit .env
cp .env.example .env
nano .env

# Generate key
php artisan key:generate

# Migrate
php artisan migrate --force

# Seed
php artisan db:seed --force

# Optimize
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 3: Build Assets Production

```bash
# Di local, build production
npm run build

# Upload folder public/build ke server
```

### Step 4: Configure Web Server

**Nginx Config:**
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/statistik-adventure/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Step 5: Setup SSL

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Generate SSL
sudo certbot --nginx -d your-domain.com

# Auto-renewal
sudo certbot renew --dry-run
```

### Step 6: Setup Cron Jobs

```bash
# Edit crontab
crontab -e

# Tambahkan:
* * * * * cd /var/www/statistik-adventure && php artisan schedule:run >> /dev/null 2>&1
```

### Step 7: Setup Queue Worker (Optional)

```bash
# Install supervisor
sudo apt install supervisor

# Create config
sudo nano /etc/supervisor/conf.d/statistik-adventure.conf

# Isi:
[program:statistik-adventure-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/statistik-adventure/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/statistik-adventure/storage/logs/worker.log

# Reload supervisor
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start statistik-adventure-worker:*
```

---

## 10. MAINTENANCE & BACKUP

### Backup Database

```bash
# Manual backup
mysqldump -u root -p statistik_adventure > backup_$(date +%Y%m%d).sql

# Auto backup (crontab)
0 2 * * * mysqldump -u root -pPASSWORD statistik_adventure > /backups/db_$(date +\%Y\%m\%d).sql
```

### Update Aplikasi

```bash
# Pull latest code
git pull origin main

# Update dependencies
composer install --no-dev
npm install
npm run build

# Migrate database
php artisan migrate --force

# Clear cache
php artisan optimize:clear
php artisan optimize
```

### Monitoring

```bash
# Check logs
tail -f storage/logs/laravel.log

# Check queue
php artisan queue:monitor

# Check failed jobs
php artisan queue:failed
```

---

## 📞 SUPPORT

Jika mengalami masalah:

1. Cek file log: `storage/logs/laravel.log`
2. Cek dokumentasi: `README.md`
3. Google error messagenya
4. Hubungi tim development

---

## ✅ CHECKLIST INSTALASI

- [ ] PHP 8.2+ installed
- [ ] Composer installed
- [ ] Node.js 18+ installed
- [ ] MySQL running
- [ ] Database created
- [ ] `.env` configured
- [ ] `composer install` success
- [ ] `npm install` success
- [ ] `php artisan key:generate` success
- [ ] `php artisan migrate` success
- [ ] `php artisan db:seed` success
- [ ] `npm run build` success
- [ ] `php artisan serve` running
- [ ] Login admin works
- [ ] Login user works
- [ ] Gameplay works
- [ ] Admin panel works

---

**Selamat! Aplikasi Statistik Adventure sudah siap digunakan! 🎉**
