# ⚡ QUICK START - STATISTIK ADVENTURE

Panduan cepat untuk memulai dalam 10 menit!

---

## 📋 Prerequisites

✅ PHP 8.2+
✅ Composer
✅ Node.js 18+
✅ MySQL
✅ XAMPP/Laragon running

---

## 🚀 Installation (5 Commands)

```bash
# 1. Masuk ke folder project
cd statistik-adventure

# 2. Install dependencies
composer install && npm install

# 3. Setup environment
copy .env.example .env
php artisan key:generate

# 4. Setup database (edit .env dulu!)
php artisan migrate --seed

# 5. Build & Run
npm run build
php artisan serve
```

---

## ⚙️ Database Setup

**Buat database:**
```sql
CREATE DATABASE statistik_adventure;
```

**Edit `.env`:**
```env
DB_DATABASE=statistik_adventure
DB_USERNAME=root
DB_PASSWORD=
```

---

## 🎮 Access Application

**URL:** http://localhost:8000

**Login Admin:**
- Email: `admin@statistik.go.id`
- Password: `admin123`

**Login User:**
- Email: `user@example.com`
- Password: `user123`

---

## 📱 Features

✅ **3 Worlds** - Data Nation, Process Core, StatLand
✅ **23 Levels** - Konten edukatif statistik
✅ **Gamification** - XP, Badges, Leaderboard
✅ **Admin Panel** - Kelola konten game
✅ **Responsive** - Desktop, Tablet, Mobile

---

## 🔧 Development Mode

**Terminal 1:**
```bash
npm run dev
```

**Terminal 2:**
```bash
php artisan serve
```

---

## ❓ Troubleshooting

**Migration Error?**
```bash
php artisan migrate:fresh --seed
```

**Assets tidak muncul?**
```bash
npm run build
php artisan optimize:clear
```

**Port sudah digunakan?**
```bash
php artisan serve --port=8080
```

---

## 📚 Full Documentation

Lihat **INSTALLATION_GUIDE.md** untuk panduan lengkap.

---

**Happy Coding! 🎉**
