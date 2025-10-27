# 🎮 STATISTIK ADVENTURE - MULAI DARI SINI!

## 👋 Selamat Datang!

Terima kasih telah menggunakan **Statistik Adventure**. Dokumen ini akan memandu Anda untuk memulai dengan cepat.

---

## ⚠️ PENTING: BACA INI DULU!

Jika Anda mendapatkan error **"artisan file not found"** atau error sejenisnya, itu karena file-file ini adalah **file custom** untuk aplikasi, bukan instalasi Laravel yang lengkap.

### 🎯 Cara Setup yang Benar:

**JANGAN** langsung run `php artisan serve` di folder ini!

**LAKUKAN** langkah-langkah di bawah ini:

---

## 🚀 LANGKAH SETUP (5 Menit)

### Step 1: Install Laravel Baru

```bash
# Buka terminal/command prompt
cd C:\xampp\htdocs

# Install Laravel fresh dengan Composer
composer create-project laravel/laravel statistik-adventure-new

# Tunggu hingga selesai (2-5 menit)
```

### Step 2: Copy File-File Custom

Copy file-file dari folder ini (`statistik-adventure`) ke folder baru (`statistik-adventure-new`):

**✅ COPY & REPLACE folder-folder ini:**
```
app/Enums/               → copy ke statistik-adventure-new/app/
app/Http/Controllers/    → replace semua isi
app/Http/Middleware/     → copy IsAdmin.php dan CheckLevelAccess.php
app/Models/              → replace semua isi
app/Services/            → copy ke statistik-adventure-new/app/
database/migrations/     → replace semua isi
database/seeders/        → replace semua isi
resources/css/           → replace app.css
resources/js/            → replace app.js dan bootstrap.js
resources/views/         → replace semua isi
routes/web.php           → replace
routes/admin.php         → copy (file baru)
```

**✅ REPLACE file-file config:**
```
bootstrap/app.php        → replace
composer.json            → replace
package.json             → replace
tailwind.config.js       → replace
vite.config.js           → replace
postcss.config.js        → replace
.env.example             → replace
```

### Step 3: Install Dependencies

```bash
cd statistik-adventure-new

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### Step 4: Setup Environment & Database

```bash
# Copy .env
copy .env.example .env

# Generate application key
php artisan key:generate
```

**Edit file `.env`** dan sesuaikan database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=statistik_adventure
DB_USERNAME=root
DB_PASSWORD=              # Kosong untuk XAMPP default
```

**Buat database** di phpMyAdmin atau MySQL:
```sql
CREATE DATABASE statistik_adventure CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**Run migrations:**
```bash
php artisan migrate --seed
```

### Step 5: Build & Run

```bash
# Build frontend assets
npm run build

# Run development server
php artisan serve
```

**🎉 Selesai!** Buka browser ke: http://localhost:8000

---

## 📚 DOKUMENTASI YANG TERSEDIA

Folder ini berisi dokumentasi lengkap. Baca sesuai kebutuhan:

### 🔴 Harus Dibaca:
1. **`SOLUSI_ARTISAN_NOT_FOUND.md`** ← **BACA INI JIKA ERROR ARTISAN**
2. **`SETUP_DARI_NOL.md`** ← Panduan setup lengkap step-by-step
3. **`TROUBLESHOOTING_CHECKLIST.md`** ← Solusi error-error umum

### 🟡 Panduan Instalasi:
4. **`INSTALLATION_GUIDE.md`** ← Panduan instalasi super detail (10+ halaman)
5. **`QUICK_START.md`** ← Quick start 5 command

### 🟢 Referensi:
6. **`README.md`** ← Overview aplikasi dan fitur
7. **`FILE_STRUCTURE.md`** ← Struktur file dan penjelasan
8. **`PROJECT_SUMMARY.md`** ← Ringkasan project lengkap
9. **`CHANGELOG.md`** ← Versi dan roadmap

---

## ❓ PILIH JALUR ANDA

### 🏃 Jalur Cepat (5 menit)
```bash
# Install Laravel baru
composer create-project laravel/laravel statistik-adventure-new

# Copy file custom (lihat Step 2 di atas)

# Install & setup
cd statistik-adventure-new
composer install && npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

**Baca:** `QUICK_START.md`

### 📖 Jalur Detail (15 menit)
Baca `INSTALLATION_GUIDE.md` untuk panduan langkah demi langkah dengan penjelasan lengkap.

### 🆘 Jalur Troubleshooting
Punya error? Baca `TROUBLESHOOTING_CHECKLIST.md` untuk solusi error umum.

---

## 🎯 URUTAN BACA YANG DISARANKAN

Jika baru pertama kali:

1. ✅ **Baca dokumen ini** (MULAI_DARI_SINI.md) ← Anda di sini
2. ✅ **Ikuti Step 1-5** di atas untuk setup
3. ❌ **Jika error artisan** → Baca `SOLUSI_ARTISAN_NOT_FOUND.md`
4. ❌ **Jika error lain** → Baca `TROUBLESHOOTING_CHECKLIST.md`
5. ✅ **Setelah berhasil** → Baca `README.md` untuk memahami fitur
6. ✅ **Ingin modifikasi** → Baca `FILE_STRUCTURE.md` dan `PROJECT_SUMMARY.md`

---

## 🔧 REQUIREMENTS

Pastikan sudah terinstall:

- **PHP 8.2+** (cek: `php -v`)
- **Composer 2.x** (cek: `composer --version`)
- **Node.js 18+** (cek: `node -v`)
- **NPM 9+** (cek: `npm -v`)
- **MySQL 8.0+** atau **MariaDB 10.3+**

**Belum punya?** Install via:
- **XAMPP**: https://www.apachefriends.org/
- **Laragon**: https://laragon.org/download/ (Recommended untuk Windows!)
- **Composer**: https://getcomposer.org/download/
- **Node.js**: https://nodejs.org/

---

## 🎮 KREDENSIAL DEFAULT

Setelah `php artisan migrate --seed`:

**Admin:**
- Email: `admin@statistik.go.id`
- Password: `admin123`

**Test User:**
- Email: `user@test.com`
- Password: `password`

---

## 🌟 FITUR UTAMA

Aplikasi ini memiliki:

✅ **3 Dunia Permainan:**
- 🌏 Data Nation (Satu Data Indonesia) - 5 level
- ⚙️ Process Core (GSBPM Adventure) - 8 level
- 📊 StatLand (Statistika Dasar) - 10 level

✅ **Sistem Gamifikasi:**
- XP (Experience Points)
- Scoring dengan time bonus
- Star rating (1-3 bintang)
- 13 Badge achievements
- Leaderboard global

✅ **Admin Panel:**
- Kelola worlds, levels, questions
- User management
- Dashboard statistik

✅ **Responsive Design:**
- Mobile-friendly
- TailwindCSS + Alpine.js

---

## 📊 STRUKTUR DATABASE

Total 9 tabel:
1. `users` - Data user & progress
2. `worlds` - 3 dunia game
3. `levels` - 23 level
4. `questions` - Soal quiz
5. `answers` - Opsi jawaban
6. `progresses` - Progress user per level
7. `badges` - Achievement badges
8. `badge_user` - Badge yang dimiliki user
9. `user_question_logs` - History jawaban user

---

## 🔥 QUICK VERIFICATION

Setelah setup, test dengan command ini:

```bash
# 1. Cek artisan
php artisan --version
# ✅ Output: Laravel Framework 11.x.x

# 2. Cek migrations
php artisan migrate:status
# ✅ Output: Daftar migrations

# 3. Cek routes
php artisan route:list
# ✅ Output: Daftar routes

# 4. Run server
php artisan serve
# ✅ Output: Laravel development server started

# 5. Akses browser
# http://localhost:8000
# ✅ Harus muncul halaman welcome
```

---

## 🆘 ERROR UMUM & SOLUSI

### Error: "artisan file not found"
**Solusi:** Lihat `SOLUSI_ARTISAN_NOT_FOUND.md`

### Error: "vendor folder not found"
**Solusi:**
```bash
composer install
```

### Error: "node_modules not found"
**Solusi:**
```bash
npm install
```

### Error: "Database not found"
**Solusi:**
```bash
# Buat database dulu di phpMyAdmin
# Atau via command:
mysql -u root -p
CREATE DATABASE statistik_adventure;
EXIT;
```

### Error lainnya
**Solusi:** Lihat `TROUBLESHOOTING_CHECKLIST.md`

---

## 💡 TIPS PRO

### Gunakan Laragon (Windows)

Laragon adalah tool all-in-one untuk development:
- Auto-install PHP, MySQL, Node.js, Composer
- Auto virtual host
- Pretty URLs (http://statistik-adventure.test)
- Lebih mudah dari XAMPP!

**Download:** https://laragon.org/download/

**Cara pakai:**
1. Install Laragon
2. Start Laragon
3. Menu → Quick app → Laravel
4. Ketik nama: `statistik-adventure`
5. Copy file-file custom (Step 2)
6. Done!

### Development Mode

Untuk development dengan hot reload:
```bash
# Terminal 1: Run Laravel
php artisan serve

# Terminal 2: Run Vite (auto-reload CSS/JS)
npm run dev
```

### Production Build

Sebelum deploy:
```bash
# Build optimized assets
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 📁 FOLDER STRUCTURE (Simplified)

```
statistik-adventure/
├── app/
│   ├── Enums/          → Enum types (Difficulty, QuestionType, dll)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/   → Login, Register
│   │   │   ├── Game/   → Gameplay, Dashboard
│   │   │   └── Admin/  → Admin panel
│   │   └── Middleware/ → IsAdmin, CheckLevelAccess
│   ├── Models/         → User, World, Level, Question, dll
│   └── Services/       → Business logic (Score, Game, Progress, Badge)
├── database/
│   ├── migrations/     → Database schema (9 migrations)
│   └── seeders/        → Sample data
├── resources/
│   ├── css/            → TailwindCSS
│   ├── js/             → Alpine.js
│   └── views/          → Blade templates
├── routes/
│   ├── web.php         → User routes
│   └── admin.php       → Admin routes
└── public/             → Public assets, entry point
```

---

## 🎯 NEXT STEPS

Setelah setup berhasil:

1. **Login ke admin panel:**
   - Akses: http://localhost:8000/admin
   - Login: admin@statistik.go.id / admin123

2. **Tambah konten:**
   - Tambah soal di Admin → Questions
   - Edit level di Admin → Levels
   - Lihat users di Admin → Users

3. **Main game:**
   - Register user baru
   - Pilih world
   - Main quiz
   - Dapatkan XP & badges!

4. **Customize:**
   - Edit views di `resources/views/`
   - Modifikasi style di `resources/css/app.css`
   - Tambah logic di `app/Services/`

---

## 📞 NEED HELP?

Jika masih bingung atau ada error:

1. **Baca dokumentasi:**
   - `TROUBLESHOOTING_CHECKLIST.md` - Untuk error
   - `INSTALLATION_GUIDE.md` - Panduan lengkap
   - `FILE_STRUCTURE.md` - Memahami struktur

2. **Debug mode:**
   ```env
   # Edit .env
   APP_DEBUG=true
   ```

3. **Lihat log:**
   ```bash
   cat storage/logs/laravel.log
   ```

---

## ✨ SELAMAT MEMULAI!

Anda sekarang siap untuk:
- ✅ Setup aplikasi dengan benar
- ✅ Mengatasi error yang mungkin muncul
- ✅ Memahami struktur project
- ✅ Mulai development

**Happy coding!** 🎮📊

---

**Dibuat dengan ❤️ untuk BPS Indonesia**

**Version:** 1.0.0
**Laravel:** 11.x
**PHP:** 8.2+

---

## 📋 CHECKLIST SETUP

Print atau save checklist ini:

```
☐ PHP 8.2+ terinstall
☐ Composer terinstall
☐ Node.js & NPM terinstall
☐ MySQL running
☐ composer create-project laravel/laravel statistik-adventure-new
☐ Copy file custom ke folder baru
☐ composer install
☐ npm install
☐ copy .env.example .env
☐ Edit .env untuk database
☐ Buat database statistik_adventure
☐ php artisan key:generate
☐ php artisan migrate --seed
☐ npm run build
☐ php artisan serve
☐ Akses http://localhost:8000
☐ Login admin: admin@statistik.go.id / admin123
☐ Test main game
☐ Baca dokumentasi lainnya
```

---

**Terakhir diupdate:** 2024
