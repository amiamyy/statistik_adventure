# 🎮 Statistik Adventure

Game Edukasi Statistik berbasis web untuk meningkatkan literasi statistik di kalangan OPD, mahasiswa, dan masyarakat umum.

---

## ⚠️ PENTING - BACA INI TERLEBIH DAHULU!

**Jika Anda baru pertama kali setup atau mendapat error "artisan not found":**

👉 **BACA:** [`MULAI_DARI_SINI.md`](MULAI_DARI_SINI.md) - Panduan lengkap untuk memulai

**Dokumen penting lainnya:**

- 🔴 [`SOLUSI_ARTISAN_NOT_FOUND.md`](SOLUSI_ARTISAN_NOT_FOUND.md) - Solusi error artisan
- 🔴 [`SETUP_DARI_NOL.md`](SETUP_DARI_NOL.md) - Setup dari awal step-by-step
- 🟡 [`TROUBLESHOOTING_CHECKLIST.md`](TROUBLESHOOTING_CHECKLIST.md) - Solusi error umum
- 🟢 [`INSTALLATION_GUIDE.md`](INSTALLATION_GUIDE.md) - Panduan instalasi lengkap

**Quick Start (5 menit):**

```bash
composer create-project laravel/laravel statistik-adventure-new
# Copy file custom dari folder ini
cd statistik-adventure-new
composer install && npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Detail lengkap ada di [`MULAI_DARI_SINI.md`](MULAI_DARI_SINI.md)

---

## 📋 Deskripsi

**Statistik Adventure** adalah portal game edukasi statistik yang memiliki 3 dunia utama:

- 🌏 **Data Nation** - Satu Data Indonesia
- ⚙️ **Process Core** - GSBPM Adventure
- 📊 **StatLand** - Statistika Dasar

## 🚀 Fitur Utama

- ✅ Sistem autentikasi pengguna dan admin
- ✅ 3 dunia dengan multiple level
- ✅ Berbagai jenis pertanyaan (Multiple Choice, True/False, Drag & Drop)
- ✅ Sistem scoring dan XP
- ✅ Badge dan achievement
- ✅ Leaderboard global
- ✅ Admin panel untuk manajemen konten
- ✅ Responsive design (Desktop, Tablet, Mobile)

## 🛠️ Tech Stack

- **Backend:** Laravel 11
- **Database:** MySQL
- **Frontend:** Blade Templates + TailwindCSS
- **JavaScript:** Alpine.js
- **Build Tool:** Vite

## 📦 Requirements

- PHP >= 8.2
- Composer
- Node.js >= 18.x
- MySQL >= 8.0
- NPM atau Yarn

## 🔧 Instalasi

### 1. Clone atau Extract Project

```bash
cd statistik-adventure
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 3. Setup Environment

```bash
# Copy file .env
copy .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan dengan konfigurasi database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=statistik_adventure
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database

Buat database baru di MySQL:

```sql
CREATE DATABASE statistik_adventure;
```

### 6. Run Migrations & Seeders

```bash
# Run migrations
php artisan migrate

# Run seeders (data awal)
php artisan db:seed
```

### 7. Storage Link

```bash
php artisan storage:link
```

### 8. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 9. Run Application

```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 👤 Default Login

### Admin

- Email: `admin@statistik.go.id`
- Password: `admin123`

### User

- Email: `user@example.com`
- Password: `user123`

## 📁 Struktur Direktori

```
statistik-adventure/
├── app/
│   ├── Enums/              # Enum classes
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/       # Authentication controllers
│   │   │   ├── Game/       # Game controllers
│   │   │   └── Admin/      # Admin panel controllers
│   │   └── Middleware/     # Custom middleware
│   ├── Models/             # Eloquent models
│   └── Services/           # Business logic services
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/            # Database seeders
├── resources/
│   ├── css/                # Stylesheets
│   ├── js/                 # JavaScript files
│   └── views/              # Blade templates
├── routes/
│   ├── web.php             # Web routes
│   └── admin.php           # Admin routes
└── public/                 # Public assets
```

## 🎯 Cara Penggunaan

### Untuk Pemain

1. Register akun baru atau login
2. Pilih dunia yang ingin dimainkan
3. Selesaikan level secara berurutan
4. Dapatkan XP dan badge
5. Bersaing di leaderboard

### Untuk Admin

1. Login sebagai admin
2. Akses admin panel di `/admin`
3. Kelola dunia, level, dan pertanyaan
4. Monitor statistik pemain
5. Export/import data soal

## 🎮 Gameplay

- Setiap level berisi beberapa pertanyaan
- Jawab dengan benar untuk mendapat skor dan XP
- Gunakan hint jika kesulitan (dengan biaya XP)
- Kumpulkan badge dengan menyelesaikan tantangan
- Buka dunia baru dengan mencapai XP minimum

## 🏆 Sistem Poin

- **Stars:** 1-3 bintang berdasarkan performa
- **XP:** Experience points untuk unlock konten
- **Score:** Total skor dari semua level
- **Badge:** Pencapaian khusus

### Gelar Pemain

- 0-100 XP: Data Explorer
- 101-200 XP: Data Ranger
- 201-400 XP: Process Analyst
- 400+ XP: Statistik Master

## 📱 Responsive Design

Aplikasi dioptimalkan untuk:

- 🖥️ Desktop (1024px+)
- 📱 Tablet (768px - 1023px)
- 📱 Mobile (< 768px)

## 🔒 Security

- Password hashing dengan bcrypt
- CSRF protection
- SQL injection protection
- XSS protection
- Role-based access control

## 🧪 Testing

```bash
# Run tests
php artisan test

# Run specific test
php artisan test --filter=GameTest
```

## 📝 Database Schema

### Main Tables

- `users` - Data pengguna
- `worlds` - Dunia game
- `levels` - Level dalam dunia
- `questions` - Pertanyaan
- `answers` - Pilihan jawaban
- `progresses` - Progress pemain
- `badges` - Badge/achievement
- `badge_user` - Pivot table user-badge
- `user_question_logs` - Log jawaban pemain

## 🤝 Contributing

Untuk berkontribusi:

1. Fork repository
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 License

MIT License - bebas digunakan untuk keperluan edukasi dan non-komersial.

## 👥 Credits

Dikembangkan untuk **Badan Pusat Statistik (BPS)** Indonesia.

## 📞 Support

Untuk pertanyaan dan dukungan:

- Email: support@statistik.go.id
- Website: https://statistik.go.id

---

**Happy Learning! 📊🎮**
