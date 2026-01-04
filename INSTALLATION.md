# Panduan Instalasi dan Penggunaan MedInfo

Selamat datang di **MedInfo** - Platform Informasi Kesehatan Terpadu dengan Sistem Manajemen Dokter, Ruangan, dan Pendaftaran Pasien.

## 📋 Daftar Isi
1. [Persyaratan Sistem](#persyaratan-sistem)
2. [Instalasi](#instalasi)
3. [Konfigurasi](#konfigurasi)
4. [Menjalankan Aplikasi](#menjalankan-aplikasi)
5. [Fitur Utama](#fitur-utama)
6. [Sistem Role & Permission](#sistem-role--permission)
7. [Struktur Database](#struktur-database)

---

## 📦 Persyaratan Sistem

- **PHP**: 8.3 atau lebih tinggi
- **Composer**: 2.0 atau lebih tinggi
- **MySQL**: 8.0 atau lebih tinggi
- **XAMPP** (untuk development): Apache + MySQL
- **Node.js**: 18+ (untuk frontend build - opsional)

---

## 🚀 Instalasi

### Step 1: Persiapan Folder Project

Project ini sudah tersedia di: `c:\xampp\htdocs\medinfo`

### Step 2: Install Dependencies

```bash
cd c:\xampp\htdocs\medinfo
composer install
```

### Step 3: Setup Environment File

Buka file `.env` di root project dan pastikan konfigurasi database:

```env
APP_NAME=MedInfo
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/medinfo

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=medinfo
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

### Step 5: Buat Database

Gunakan MySQL command:

```bash
"C:\xampp\mysql\bin\mysql" -u root -e "CREATE DATABASE IF NOT EXISTS medinfo"
```

### Step 6: Run Migrations & Seeding

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat semua tabel di database
- Setup permission tables dari Spatie
- Create roles: Super Admin, Staff, Public
- Create test users untuk login

### Step 7: Setup Storage Link

```bash
php artisan storage:link
```

Perintah ini membuat symlink untuk upload files (dokter & ruangan photos).

---

## 🔧 Konfigurasi

### Database Connection

Edit file `.env`:

```env
DB_HOST=127.0.0.1        # IP MySQL Server
DB_PORT=3306             # Port MySQL (default 3306)
DB_DATABASE=medinfo      # Nama database
DB_USERNAME=root         # Username MySQL
DB_PASSWORD=             # Password (kosong jika default)
```

### Configuration Files Utama

- `config/app.php` - Konfigurasi aplikasi
- `config/database.php` - Konfigurasi database
- `config/auth.php` - Konfigurasi authentication
- `config/filesystems.php` - Konfigurasi storage

---

## ▶️ Menjalankan Aplikasi

### 1. Mulai XAMPP

- Buka XAMPP Control Panel
- Start **Apache** dan **MySQL**

### 2. Jalankan Development Server

```bash
cd c:\xampp\htdocs\medinfo
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

Atau jika menggunakan Apache:
- **Frontend**: http://localhost/medinfo
- **Admin**: http://localhost/medinfo/admin/doctors

### 3. Test Accounts (Default)

#### Super Admin
- **Email**: admin@medinfo.com
- **Password**: password123

#### Staff
- **Email**: staff@medinfo.com
- **Password**: password123

---

## ✨ Fitur Utama

### 1. Halaman Depan (Public)
- **URL**: http://localhost/medinfo
- Menampilkan daftar dokter yang praktik (status: on)
- Menampilkan daftar ruangan dengan status ketersediaan
- Form pendaftaran pasien tanpa login

### 2. Admin Panel

#### Manajemen Dokter
- **URL**: http://localhost/medinfo/admin/doctors
- ✅ Tambah dokter baru
- ✅ Upload foto profil dokter
- ✅ Edit profil dokter
- ✅ Hapus dokter
- ✅ Toggle status jadwal praktik (On/Off)

#### Manajemen Ruangan
- **URL**: http://localhost/medinfo/admin/rooms
- ✅ Tambah ruangan baru
- ✅ Upload foto/gambar ruangan
- ✅ Tentukan tipe kamar (ICU, VIP, Standar)
- ✅ Edit ruangan
- ✅ Hapus ruangan
- ✅ Toggle status ruangan (Tersedia/Penuh)

#### Manajemen Pendaftaran
- **URL**: http://localhost/medinfo/admin/appointments
- ✅ Lihat semua pendaftaran pasien
- ✅ Ubah status pendaftaran (pending → confirmed → selesai/batal)
- ✅ Alokasikan pasien ke ruangan
- ✅ Edit data pendaftaran
- ✅ Hapus pendaftaran

---

## 🔐 Sistem Role & Permission

### Role: Super Admin
**Akses**: Full access ke semua fitur
- ✅ Buat/Edit/Hapus Dokter
- ✅ Buat/Edit/Hapus Ruangan
- ✅ Kelola semua Pendaftaran
- ✅ Toggle status semua data
- ✅ Akses laporan lengkap

### Role: Staff
**Akses**: Terbatas ke monitoring & status update
- ✅ Lihat daftar dokter & ruangan
- ✅ Lihat semua pendaftaran pasien
- ✅ Edit status pendaftaran
- ✅ Toggle status dokter & ruangan (On/Off)
- ❌ Tidak bisa menambah/menghapus master data

### Role: Public/Guest
**Akses**: Read-only dari frontend
- ✅ Lihat daftar dokter & jadwal
- ✅ Lihat status ketersediaan ruangan
- ✅ Isi formulir pendaftaran
- ❌ Tidak ada akses admin panel

---

## 🗄️ Struktur Database

### Tabel: doctors
```
- id (PK)
- nama
- spesialis
- foto (path to image)
- status_jadwal (on/off)
- bio
- phone
- created_at, updated_at
```

### Tabel: rooms
```
- id (PK)
- nomor_kamar
- foto_ruangan (path to image)
- tipe_kamar (ICU/VIP/Standar)
- status (Tersedia/Penuh)
- kapasitas
- deskripsi
- created_at, updated_at
```

### Tabel: appointments
```
- id (PK)
- nama_pasien
- no_hp
- keluhan
- doctor_id (FK)
- room_id (FK nullable)
- tanggal_kunjung
- status (pending/confirmed/selesai/batal)
- catatan
- created_at, updated_at
```

### Tabel: roles, permissions, model_has_roles (dari Spatie)
Tabel-tabel ini menangani sistem RBAC.

---

## 🎨 Teknologi yang Digunakan

- **Laravel 11** - Backend Framework
- **Tailwind CSS** - Frontend Styling
- **Blade Templating** - Template Engine
- **Spatie Permission** - Role-Based Access Control
- **MySQL** - Database
- **Eloquent ORM** - Database Abstraction

---

## 📂 Struktur File Penting

```
medinfo/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/
│   │   │   ├── DoctorController.php
│   │   │   ├── RoomController.php
│   │   │   └── AppointmentController.php
│   │   ├── HomeController.php
│   │   └── AppointmentPublicController.php
│   └── Models/
│       ├── Doctor.php
│       ├── Room.php
│       └── Appointment.php
├── database/
│   ├── migrations/
│   │   ├── *_create_doctors_table.php
│   │   ├── *_create_rooms_table.php
│   │   └── *_create_appointments_table.php
│   └── seeders/
│       └── RolePermissionSeeder.php
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── doctors/
│       │   ├── rooms/
│       │   └── appointments/
│       └── public/
│           ├── index.blade.php
│           └── appointment-form.blade.php
├── routes/
│   └── web.php
└── .env
```

---

## 🐛 Troubleshooting

### MySQL Connection Error
```
Error: Could not open input file: artisan
Solution: Pastikan Anda berada di direktori c:\xampp\htdocs\medinfo
```

### Storage Link Error
```
Command: php artisan storage:link
```

### Database Migration Error
```
Error: Table 'medinfo' doesn't exist
Solution: Jalankan: CREATE DATABASE medinfo;
```

### Upload File Error
Pastikan folder `storage/app/public` memiliki permission write.

---

## 📞 Support & Bantuan

Jika mengalami masalah:

1. Pastikan MySQL sudah running
2. Pastikan Composer dependencies sudah di-install
3. Jalankan `php artisan migrate:fresh --seed` untuk reset database
4. Clear cache: `php artisan config:cache`
5. Check file permissions di storage & bootstrap/cache

---

## 📝 Login & Testing

Setelah seeding berhasil, test dengan:

### Test User 1 (Super Admin)
```
Email: admin@medinfo.com
Password: password123
```

### Test User 2 (Staff)
```
Email: staff@medinfo.com
Password: staff123
```

---

## 🎯 Checklist Aktivitas

Setelah instalasi, coba:

- [ ] Login ke admin panel dengan akun Super Admin
- [ ] Tambah dokter baru dengan foto
- [ ] Tambah ruangan baru dengan foto
- [ ] Logout dan akses halaman depan
- [ ] Isi formulir pendaftaran pasien
- [ ] Login dengan Staff account
- [ ] Toggle status dokter & ruangan
- [ ] Konfirmasi pendaftaran pasien
- [ ] Logout dan verifikasi perubahan di halaman depan

---

## 📄 Lisensi

Project ini dikembangkan untuk keperluan internal.

---

**Selamat menggunakan MedInfo! 🏥**
