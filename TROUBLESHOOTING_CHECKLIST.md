# ✅ TROUBLESHOOTING CHECKLIST

## 🎯 PANDUAN CEPAT MENGATASI ERROR

Gunakan checklist ini untuk mengatasi error yang mungkin muncul saat instalasi.

---

## ❌ ERROR: "artisan file not found"

### Diagnosis:
```bash
php artisan --version
# Error: Could not open input file: artisan
```

### Penyebab:
File-file core Laravel belum lengkap.

### ✅ Solusi:
**Lihat file:** `SOLUSI_ARTISAN_NOT_FOUND.md` atau `SETUP_DARI_NOL.md`

**Ringkasan:**
1. Install Laravel fresh: `composer create-project laravel/laravel statistik-adventure-new`
2. Copy semua file custom ke folder Laravel baru
3. Install dependencies: `composer install && npm install`
4. Setup database: `php artisan migrate --seed`

---

## ❌ ERROR: "vendor folder not found"

### Diagnosis:
```bash
# Folder vendor tidak ada
```

### Penyebab:
Dependencies PHP belum diinstall.

### ✅ Solusi:
```bash
composer install
```

**Jika composer tidak ada:**
```bash
# Install Composer dari https://getcomposer.org/download/
```

---

## ❌ ERROR: "node_modules not found"

### Diagnosis:
```bash
npm run build
# Error: Cannot find module...
```

### Penyebab:
Dependencies JavaScript belum diinstall.

### ✅ Solusi:
```bash
npm install
```

**Jika npm tidak ada:**
```bash
# Install Node.js dari https://nodejs.org/
```

---

## ❌ ERROR: "Class not found"

### Diagnosis:
```bash
# Error: Class 'App\Models\User' not found
```

### Penyebab:
Autoload belum di-refresh setelah menambah file baru.

### ✅ Solusi:
```bash
composer dump-autoload
php artisan optimize:clear
```

---

## ❌ ERROR: "SQLSTATE[HY000] [1049] Unknown database"

### Diagnosis:
```bash
php artisan migrate
# Error: Unknown database 'statistik_adventure'
```

### Penyebab:
Database belum dibuat di MySQL.

### ✅ Solusi:

**Opsi 1: Buat manual via phpMyAdmin**
1. Buka http://localhost/phpmyadmin
2. New → Database name: `statistik_adventure`
3. Collation: `utf8mb4_unicode_ci`
4. Create

**Opsi 2: Buat via command line**
```bash
# Login ke MySQL
mysql -u root -p

# Buat database
CREATE DATABASE statistik_adventure CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

**Opsi 3: Update .env untuk database yang sudah ada**
```env
DB_DATABASE=nama_database_yang_ada
```

---

## ❌ ERROR: "Access denied for user 'root'@'localhost'"

### Diagnosis:
```bash
# Error: SQLSTATE[HY000] [1045] Access denied
```

### Penyebab:
Username/password database salah di file `.env`.

### ✅ Solusi:

Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=statistik_adventure
DB_USERNAME=root          # Sesuaikan dengan username Anda
DB_PASSWORD=              # Isi password MySQL Anda (kosong untuk XAMPP default)
```

**XAMPP default:**
- Username: `root`
- Password: (kosong)

**Laragon default:**
- Username: `root`
- Password: (kosong)

---

## ❌ ERROR: "The stream or file could not be opened"

### Diagnosis:
```bash
# Error: The stream or file "storage/logs/laravel.log" could not be opened
```

### Penyebab:
Folder storage tidak punya permission yang benar.

### ✅ Solusi:

**Windows:**
```bash
icacls storage /grant Users:F /T
icacls bootstrap\cache /grant Users:F /T
```

**Linux/Mac:**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## ❌ ERROR: "No application encryption key"

### Diagnosis:
```bash
# Error: No application encryption key has been specified
```

### Penyebab:
APP_KEY belum di-generate di file `.env`.

### ✅ Solusi:
```bash
php artisan key:generate
```

Pastikan file `.env` ada (copy dari `.env.example`):
```bash
copy .env.example .env   # Windows
cp .env.example .env     # Linux/Mac
```

---

## ❌ ERROR: "Please provide a valid cache path"

### Diagnosis:
```bash
# Error: Please provide a valid cache path
```

### Penyebab:
Folder-folder di `storage/framework/` belum dibuat.

### ✅ Solusi:

**Windows:**
```bash
mkdir storage\framework\cache
mkdir storage\framework\sessions
mkdir storage\framework\views
mkdir storage\logs
```

**Linux/Mac:**
```bash
mkdir -p storage/framework/{cache,sessions,views}
mkdir -p storage/logs
```

---

## ❌ ERROR: "Vite manifest not found"

### Diagnosis:
```bash
# Browser error: Vite manifest not found at...
```

### Penyebab:
Assets belum di-build.

### ✅ Solusi:

**Development:**
```bash
npm run dev
```

**Production:**
```bash
npm run build
```

---

## ❌ ERROR: "Route not found"

### Diagnosis:
```bash
# 404 Not Found saat akses halaman
```

### Penyebab:
1. Routes belum di-load dengan benar
2. File route belum ter-register

### ✅ Solusi:
```bash
# Clear cache
php artisan route:clear
php artisan config:clear
php artisan cache:clear

# Cek routes terdaftar
php artisan route:list
```

Pastikan `routes/admin.php` sudah didaftarkan di `bootstrap/app.php`:
```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
    then: function () {
        Route::middleware(['web', 'auth', 'admin'])
            ->prefix('admin')
            ->name('admin.')
            ->group(base_path('routes/admin.php'));
    }
)
```

---

## ❌ ERROR: "Class 'TailwindCSS' not found"

### Diagnosis:
```bash
npm run build
# Error: Cannot find module 'tailwindcss'
```

### Penyebab:
Package `tailwindcss` belum terinstall.

### ✅ Solusi:
```bash
# Install ulang dependencies
npm install

# Atau install spesifik
npm install -D tailwindcss postcss autoprefixer
```

---

## ❌ ERROR: "CSRF token mismatch"

### Diagnosis:
```bash
# 419 | Page Expired saat submit form
```

### Penyebab:
1. Session tidak berfungsi
2. CSRF token tidak di-include di form

### ✅ Solusi:

**1. Clear cache:**
```bash
php artisan config:clear
php artisan cache:clear
```

**2. Pastikan form punya @csrf:**
```blade
<form method="POST">
    @csrf
    <!-- form fields -->
</form>
```

**3. Cek session config di .env:**
```env
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

---

## ✅ CHECKLIST VERIFIKASI LENGKAP

Jalankan command ini satu per satu untuk memastikan semua OK:

```bash
# 1. Cek PHP version (minimal 8.2)
php -v
# ✅ Harus: PHP 8.2 atau lebih tinggi

# 2. Cek Composer
composer --version
# ✅ Harus: Composer version 2.x

# 3. Cek Node.js
node -v
npm -v
# ✅ Harus: Node v18+ dan NPM v9+

# 4. Cek artisan
php artisan --version
# ✅ Harus: Laravel Framework 11.x.x

# 5. Cek database connection
php artisan migrate:status
# ✅ Harus: Tampil tabel migrations atau "No migrations found"

# 6. Cek routes
php artisan route:list
# ✅ Harus: Tampil daftar routes

# 7. Cek autoload
composer dump-autoload
# ✅ Harus: Generating autoload files

# 8. Build assets
npm run build
# ✅ Harus: Build completed

# 9. Run server
php artisan serve
# ✅ Harus: Laravel development server started: http://127.0.0.1:8000
```

---

## 🆘 MASIH ERROR SETELAH SEMUA DICOBA?

### Opsi 1: Fresh Install (RECOMMENDED)

Ikuti panduan di `SETUP_DARI_NOL.md`:
```bash
# 1. Install Laravel baru
composer create-project laravel/laravel statistik-fresh

# 2. Copy file custom
# (lihat detail di SETUP_DARI_NOL.md)

# 3. Install dependencies
cd statistik-fresh
composer install
npm install

# 4. Setup
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

### Opsi 2: Gunakan Laragon (Windows)

Download dan install Laragon: https://laragon.org/download/

**Keuntungan:**
- Auto-setup PHP, MySQL, Node.js, Composer
- Auto virtual host
- Lebih mudah untuk development

**Cara pakai:**
1. Install Laragon
2. Start Laragon
3. Menu → Quick app → Laravel
4. Copy file-file custom
5. Done!

### Opsi 3: Tanya di Dokumentasi

Baca dokumentasi lengkap:
- `README.md` - Overview project
- `INSTALLATION_GUIDE.md` - Panduan instalasi detail
- `QUICK_START.md` - Quick start 5 command
- `SOLUSI_ARTISAN_NOT_FOUND.md` - Solusi error artisan

---

## 📊 COMMON ISSUES SUMMARY

| Error | File | Solusi Cepat |
|-------|------|--------------|
| artisan not found | `SOLUSI_ARTISAN_NOT_FOUND.md` | Install Laravel fresh |
| vendor not found | - | `composer install` |
| node_modules not found | - | `npm install` |
| Class not found | - | `composer dump-autoload` |
| Database error | `.env` | Setup DB credentials |
| Permission error | - | `icacls storage /grant Users:F /T` |
| No APP_KEY | `.env` | `php artisan key:generate` |
| Cache error | - | Buat folder di storage/framework/ |
| Vite error | - | `npm run build` |
| CSRF error | - | `php artisan config:clear` |

---

## 🎯 DEBUG MODE

Untuk melihat error detail, aktifkan debug mode:

Edit `.env`:
```env
APP_ENV=local
APP_DEBUG=true
```

**⚠️ PENTING:** Jangan gunakan `APP_DEBUG=true` di production!

---

## 📞 SUPPORT

Jika masih ada masalah:

1. **Cek error log:**
   ```bash
   # Lihat file log
   cat storage/logs/laravel.log
   ```

2. **Aktifkan debug mode** (lihat di atas)

3. **Screenshot error** dan cek dokumentasi

4. **Google error message** spesifik Anda

---

**Semoga berhasil!** ✨
