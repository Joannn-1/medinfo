# 🏥 MedInfo - Platform Informasi Kesehatan Terpadu

[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-00758F?style=flat-square&logo=mysql)](https://www.mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-3+-38B2AC?style=flat-square&logo=tailwind-css)](https://tailwindcss.com)

> **Sistem manajemen layanan kesehatan modern dengan RBAC, upload file, dan dashboard real-time**

---

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Teknologi](#-teknologi)
- [Instalasi Cepat](#-instalasi-cepat)
- [Struktur Role](#-struktur-role)
- [API Endpoints](#-api-endpoints)
- [Database Schema](#-database-schema)
- [Troubleshooting](#-troubleshooting)

---

## ✨ Fitur Utama

### 🩺 Manajemen Dokter
- ✅ CRUD dokter lengkap
- ✅ Upload dan kelola foto profil
- ✅ Data spesialisasi dan kontak
- ✅ Toggle status jadwal praktik (On/Off)
- ✅ Biografi dan informasi tambahan

### 🏥 Manajemen Ruangan
- ✅ CRUD ruangan lengkap
- ✅ Upload dan kelola foto ruangan
- ✅ Tipe kamar: ICU, VIP, Standar
- ✅ Real-time status ketersediaan (Tersedia/Penuh)
- ✅ Informasi kapasitas dan deskripsi

### 📅 Manajemen Pendaftaran
- ✅ Form pendaftaran pasien tanpa login
- ✅ Dashboard monitoring pendaftaran
- ✅ Ubah status: Pending → Confirmed → Selesai/Batal
- ✅ Alokasi ruangan otomatis
- ✅ Notifikasi status perubahan

### 🔐 Sistem RBAC (Role-Based Access Control)
- **Super Admin**: Full access ke semua fitur
- **Staff**: Monitoring & status update terbatas
- **Public**: Read-only dari frontend publik

### 📱 Responsive Design
- ✅ Mobile-friendly interface
- ✅ Tailwind CSS styling
- ✅ Modern & clean UI

---

## 🛠 Teknologi

| Layer | Technology |
|-------|-----------|
| **Backend** | Laravel 11, PHP 8.3+ |
| **Database** | MySQL 8.0+ |
| **Frontend** | Blade, Tailwind CSS |
| **Authentication** | Laravel Auth |
| **Authorization** | Spatie Permission |
| **File Storage** | Laravel Storage (Symlink) |

---

## 🚀 Instalasi Cepat

### Prasyarat
- XAMPP (Apache + MySQL + PHP)
- Composer
- Git (opsional)

### Step-by-Step

```bash
# 1. Buat database
"C:\xampp\mysql\bin\mysql" -u root -e "CREATE DATABASE IF NOT EXISTS medinfo"

# 2. Install dependencies
cd c:\xampp\htdocs\medinfo
composer install

# 3. Configure .env
# Edit file .env:
# DB_DATABASE=medinfo
# DB_USERNAME=root
# DB_PASSWORD=

# 4. Generate app key
php artisan key:generate

# 5. Run migrations & seeding
php artisan migrate:fresh --seed

# 6. Setup storage link
php artisan storage:link

# 7. Run server
php artisan serve
```

**Akses aplikasi di**: `http://localhost:8000`

---

## 🔑 Login Credentials

### Super Admin
```
Email: admin@medinfo.com
Password: password123
```

### Staff Account
```
Email: staff@medinfo.com
Password: password123
```

---

## 👥 Struktur Role

### 1️⃣ Super Admin
**Full Access** ✅

- Manajemen dokter (CRUD)
- Manajemen ruangan (CRUD)
- Manajemen pendaftaran pasien
- Toggle semua status
- Laporan lengkap

### 2️⃣ Staff/Admin Konten
**Limited Access** ⚠️

- Lihat dokter & ruangan
- Lihat semua pendaftaran
- Update status pendaftaran
- Toggle status dokter & ruangan
- ❌ Tidak bisa CRUD master data

### 3️⃣ Public/Guest
**Read-Only** 🌍

- Lihat daftar dokter
- Lihat status ruangan
- Isi form pendaftaran
- ❌ Tidak ada akses admin

---

## 📡 API Endpoints

### Public Routes
```
GET    /                          Halaman depan
GET    /doctors                   Daftar dokter
GET    /rooms                     Daftar ruangan
GET    /appointment               Form pendaftaran
POST   /appointment               Submit pendaftaran
```

### Admin Routes (Requires Auth)
```
GET    /admin/doctors             Daftar dokter (admin)
POST   /admin/doctors             Tambah dokter
GET    /admin/doctors/{id}/edit   Edit dokter
PUT    /admin/doctors/{id}        Update dokter
DELETE /admin/doctors/{id}        Hapus dokter
PATCH  /admin/doctors/{id}/toggle-status  Toggle status

GET    /admin/rooms               Daftar ruangan (admin)
POST   /admin/rooms               Tambah ruangan
GET    /admin/rooms/{id}/edit     Edit ruangan
PUT    /admin/rooms/{id}          Update ruangan
DELETE /admin/rooms/{id}          Hapus ruangan
PATCH  /admin/rooms/{id}/toggle-status    Toggle status

GET    /admin/appointments        Daftar pendaftaran
PUT    /admin/appointments/{id}   Update pendaftaran
DELETE /admin/appointments/{id}   Hapus pendaftaran
```

---

## 🗄️ Database Schema

### Tabel: doctors
```sql
- id (PK, BigInt)
- nama (String, 255)
- spesialis (String, 255)
- foto (String, 255, nullable)
- status_jadwal (Enum: on/off)
- bio (Text, nullable)
- phone (String, 20, nullable)
- created_at, updated_at (Timestamps)
```

### Tabel: rooms
```sql
- id (PK, BigInt)
- nomor_kamar (String, 255, unique)
- foto_ruangan (String, 255, nullable)
- tipe_kamar (Enum: ICU/VIP/Standar)
- status (Enum: Tersedia/Penuh)
- kapasitas (Integer)
- deskripsi (LongText, nullable)
- created_at, updated_at (Timestamps)
```

### Tabel: appointments
```sql
- id (PK, BigInt)
- nama_pasien (String, 255)
- no_hp (String, 20)
- keluhan (Text)
- doctor_id (FK → doctors.id)
- room_id (FK → rooms.id, nullable)
- tanggal_kunjung (DateTime, nullable)
- status (Enum: pending/confirmed/selesai/batal)
- catatan (Text, nullable)
- created_at, updated_at (Timestamps)
```

### Tabel: roles, permissions, model_has_roles
Dari **Spatie Permission** untuk RBAC system.

---

## 📂 Struktur Project

```
medinfo/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/
│   │   │   ├── DoctorController.php        (CRUD Dokter)
│   │   │   ├── RoomController.php          (CRUD Ruangan)
│   │   │   └── AppointmentController.php   (Kelola Pendaftaran)
│   │   ├── HomeController.php              (Halaman Depan)
│   │   └── AppointmentPublicController.php (Form Pendaftaran)
│   ├── Models/
│   │   ├── Doctor.php
│   │   ├── Room.php
│   │   └── Appointment.php
│   └── Policies/
│       └── (Authorization policies)
├── database/
│   ├── migrations/
│   │   ├── create_doctors_table.php
│   │   ├── create_rooms_table.php
│   │   └── create_appointments_table.php
│   └── seeders/
│       ├── RolePermissionSeeder.php
│       ├── DoctorSeeder.php
│       └── RoomSeeder.php
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── doctors/
│       │   ├── rooms/
│       │   └── appointments/
│       ├── public/
│       │   ├── index.blade.php
│       │   ├── doctors.blade.php
│       │   ├── rooms.blade.php
│       │   └── appointment-form.blade.php
│       └── layouts/
│           ├── app.blade.php
│           └── admin.blade.php
├── routes/
│   └── web.php                      (Main routing)
├── storage/
│   ├── app/
│   │   └── public/
│   │       ├── doctors/             (Foto dokter)
│   │       └── rooms/               (Foto ruangan)
│   └── logs/
├── .env                             (Environment config)
├── INSTALLATION.md                  (Detailed docs)
└── QUICKSTART.md                    (Quick reference)
```

---

## 🐛 Troubleshooting

### ❌ MySQL Connection Error
```
Error: Connection refused
Solution: Pastikan XAMPP MySQL sudah running
- Buka XAMPP Control Panel
- Klik "Start" pada MySQL
```

### ❌ Database Not Found
```bash
# Create database
"C:\xampp\mysql\bin\mysql" -u root -e "CREATE DATABASE medinfo"
```

### ❌ Migration Failed
```bash
# Check migrations status
php artisan migrate:status

# Reset and re-migrate
php artisan migrate:fresh --seed
```

### ❌ File Upload Not Working
```bash
# Create storage link
php artisan storage:link

# Check permissions
# storage/ folder harus writable
```

### ❌ Auth Error (Unauthenticated)
- Pastikan logged in dulu
- Clear cookies browser
- Jalankan: `php artisan cache:clear`

### ❌ Permission Denied
- Seeder belum dijalankan
- Jalankan: `php artisan db:seed`

---

## 🔄 Useful Commands

```bash
# Fresh migration with seeding
php artisan migrate:fresh --seed

# Migrate only
php artisan migrate

# Seed database
php artisan db:seed

# Reset database (caution!)
php artisan migrate:reset

# Create symlink for storage
php artisan storage:link

# Clear all cache
php artisan cache:clear
php artisan config:cache

# Create new user
php artisan tinker
>>> $user = new App\Models\User(['name' => 'Name', 'email' => 'email@example.com', 'password' => bcrypt('password')]);
>>> $user->save();

# Assign role to user
>>> $user = App\Models\User::find(1);
>>> $user->assignRole('Super Admin');
```

---

## 📊 Demo Data

**Dokter Otomatis Tersedia**:
1. Dr. Budi Santoso - Dokter Umum
2. Dr. Siti Nurhaliza - Dokter Gigi
3. Dr. Ahmad Wijaya - Dokter Mata
4. Dr. Dewi Kusuma - Dokter Kandungan
5. Dr. Hendra Wijaya - Dokter Bedah
6. Dr. Lisa Margot - Dokter Anak (Tidak praktik)

**Ruangan Otomatis Tersedia**:
- 3x Ruangan Standar
- 2x Ruangan VIP
- 2x Ruangan ICU

---

## 📖 Dokumentasi Lengkap

Baca file:
- 📄 **INSTALLATION.md** - Setup & konfigurasi detail
- 📄 **QUICKSTART.md** - Panduan cepat

---

## 🤝 Contributing

Untuk berkontribusi:
1. Fork repository
2. Create feature branch
3. Commit changes
4. Push ke branch
5. Create Pull Request

---

## 📄 Lisensi

Project ini dilindungi dan untuk keperluan internal.

---

## 📞 Support

Untuk bantuan atau pertanyaan, hubungi tim development.

---

**Happy Coding! 🚀**

<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
