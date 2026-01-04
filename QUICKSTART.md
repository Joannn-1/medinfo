# 🏥 MedInfo - Quick Start Guide

## ⚡ Mulai Cepat (5 Menit)

### 1️⃣ Setup Database
```bash
"C:\xampp\mysql\bin\mysql" -u root -e "CREATE DATABASE IF NOT EXISTS medinfo"
```

### 2️⃣ Install Dependencies
```bash
cd c:\xampp\htdocs\medinfo
composer install
```

### 3️⃣ Setup Environment
Edit `.env`:
```env
DB_DATABASE=medinfo
DB_USERNAME=root
DB_PASSWORD=
```

### 4️⃣ Run Migrations & Seeding
```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

### 5️⃣ Start Server
```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

---

## 🔑 Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@medinfo.com | password123 |
| Staff | staff@medinfo.com | password123 |

---

## 🌐 URL Penting

| Menu | URL |
|------|-----|
| Halaman Depan | http://localhost:8000 |
| Daftar Dokter | http://localhost:8000/doctors |
| Daftar Ruangan | http://localhost:8000/rooms |
| Form Pendaftaran | http://localhost:8000/appointment |
| Admin - Dokter | http://localhost:8000/admin/doctors (Login required) |
| Admin - Ruangan | http://localhost:8000/admin/rooms (Login required) |
| Admin - Pendaftaran | http://localhost:8000/admin/appointments (Login required) |

---

## 📊 Demo Data Tersedia

### Dokter (6 orang)
- Dr. Budi Santoso - Dokter Umum ✓
- Dr. Siti Nurhaliza - Dokter Gigi ✓
- Dr. Ahmad Wijaya - Dokter Mata ✓
- Dr. Dewi Kusuma - Dokter Kandungan ✓
- Dr. Hendra Wijaya - Dokter Bedah ✓
- Dr. Lisa Margot - Dokter Anak ✗ (Tidak praktik)

### Ruangan (6 ruangan)
- Kamar 101, 102 - Standar (Tersedia)
- Kamar 201, 202 - VIP (1 Tersedia, 1 Penuh)
- Kamar 301, 302 - ICU (Tersedia)

### Pasien
- Data kosong (Siap terima pendaftaran)

---

## 🎯 Fitur Utama

### 👥 Super Admin
✅ Buat/Edit/Hapus Dokter  
✅ Buat/Edit/Hapus Ruangan  
✅ Kelola Pendaftaran Pasien  
✅ Laporan Lengkap  

### 👔 Staff
✅ Lihat Dokter & Ruangan  
✅ Lihat Pendaftaran Pasien  
✅ Update Status Pasien  
✅ Toggle Status Dokter & Ruangan  

### 🌍 Public/Tamu
✅ Lihat Dokter & Jadwal  
✅ Lihat Status Ruangan  
✅ Isi Form Pendaftaran  

---

## 🔗 Struktur File

```
medinfo/
├── app/Http/Controllers/
│   ├── Admin/ → DoctorController, RoomController, AppointmentController
│   ├── HomeController → Halaman depan
│   └── AppointmentPublicController → Form pendaftaran
├── app/Models/ → Doctor, Room, Appointment
├── database/
│   ├── migrations/ → Struktur database
│   └── seeders/ → Data dummy
├── resources/views/
│   ├── admin/ → View admin panel
│   ├── public/ → View publik
│   └── layouts/ → Template layout
└── routes/web.php → Routing
```

---

## ❗ Troubleshooting

**Error: Could not open input file: artisan**
→ Pastikan Anda di folder `c:\xampp\htdocs\medinfo`

**Error: Connection refused (MySQL)**
→ Pastikan XAMPP MySQL sudah running

**Error: Database not found**
```bash
"C:\xampp\mysql\bin\mysql" -u root -e "CREATE DATABASE medinfo"
```

**Error: File upload tidak berfungsi**
→ Jalankan: `php artisan storage:link`

---

## 📞 Bantuan Lebih Lanjut

Lihat file **INSTALLATION.md** untuk dokumentasi lengkap.

---

**Selamat menggunakan MedInfo! 🚀**
