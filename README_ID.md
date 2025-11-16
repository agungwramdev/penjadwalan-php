# Sistem Penjadwalan Multi-Fungsi

Aplikasi web untuk mengelola penjadwalan di berbagai organisasi seperti sekolah, kampus, atau kantor.

## 📋 Fitur

- **Manajemen Organisasi**: Kelola berbagai organisasi (Sekolah, Kampus, Kantor, dll)
- **Manajemen Departemen**: Kelola departemen dalam setiap organisasi
- **Manajemen Resource**: Kelola resource seperti guru, dosen, karyawan, ruangan, atau peralatan
- **Penjadwalan**: Buat dan kelola jadwal dengan fitur:
  - Deteksi konflik jadwal otomatis
  - Validasi maksimal jam per minggu
  - Status jadwal (Scheduled, Ongoing, Completed, Cancelled)
  - Dukungan untuk multiple resources per jadwal

## 🛠️ Tech Stack

- **Framework**: Laravel 11.x
- **PHP Version**: 8.4.1
- **Database**: MySQL 9.0.1
- **Frontend**: Bootstrap 5.3.0
- **CSS Framework**: Bootstrap Icons

## 📦 Instalasi

### 1. Clone atau Setup Awal (Sudah Dilakukan)
```bash
composer create-project laravel/laravel penjadwalan-app
```

### 2. Konfigurasi Database
Edit file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=penjadwalan
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Jalankan Migration
```bash
cd penjadwalan-app
php artisan migrate
```

### 4. Mulai Development Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 📁 Struktur Project

```
penjadwalan-app/
├── app/
│   ├── Models/
│   │   ├── Organization.php
│   │   ├── Department.php
│   │   ├── Resource.php
│   │   └── Schedule.php
│   └── Http/
│       └── Controllers/
│           ├── OrganizationController.php
│           ├── DepartmentController.php
│           ├── ResourceController.php
│           └── ScheduleController.php
├── database/
│   └── migrations/
│       ├── create_organizations_table.php
│       ├── create_departments_table.php
│       ├── create_resources_table.php
│       └── create_schedules_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── dashboard.blade.php
│       ├── organizations/
│       ├── departments/
│       ├── resources/
│       └── schedules/
└── routes/
    └── web.php
```

## 🗄️ Database Schema

### Organizations (Organisasi)
- `id` - Primary Key
- `name` - Nama organisasi
- `type` - Tipe (sekolah, kampus, kantor, lainnya)
- `description` - Deskripsi
- `address` - Alamat
- `phone` - Telepon
- `email` - Email
- `logo` - Logo
- `is_active` - Status aktif/nonaktif

### Departments (Departemen)
- `id` - Primary Key
- `organization_id` - Foreign Key ke Organizations
- `name` - Nama departemen
- `code` - Kode unik departemen
- `description` - Deskripsi
- `is_active` - Status aktif/nonaktif

### Resources (Resource)
- `id` - Primary Key
- `department_id` - Foreign Key ke Departments
- `name` - Nama resource (guru, dosen, ruangan, dll)
- `type` - Tipe (guru, dosen, karyawan, ruangan, peralatan, lainnya)
- `code` - Kode unik resource
- `description` - Deskripsi
- `email` - Email
- `phone` - Telepon
- `skills` - Keahlian (JSON)
- `max_hours_per_week` - Maksimal jam per minggu
- `is_active` - Status aktif/nonaktif

### Schedules (Jadwal)
- `id` - Primary Key
- `organization_id` - Foreign Key ke Organizations
- `department_id` - Foreign Key ke Departments (optional)
- `resource_id` - Foreign Key ke Resources
- `title` - Judul jadwal
- `description` - Deskripsi
- `start_time` - Waktu mulai
- `end_time` - Waktu selesai
- `status` - Status (scheduled, ongoing, completed, cancelled)
- `day_of_week` - Hari dalam seminggu
- `duration_hours` - Durasi dalam jam
- `attendees` - Resource yang terlibat (JSON)
- `location` - Lokasi
- `notes` - Catatan

## 🔄 Relasi Model

```
Organization
  ├─ hasMany(Department)
  └─ hasMany(Schedule)

Department
  ├─ belongsTo(Organization)
  ├─ hasMany(Resource)
  └─ hasMany(Schedule)

Resource
  ├─ belongsTo(Department)
  └─ hasMany(Schedule)

Schedule
  ├─ belongsTo(Organization)
  ├─ belongsTo(Department)
  └─ belongsTo(Resource)
```

## 📌 Menu Utama

1. **Dashboard** - Ringkasan statistik
2. **Organisasi** - Kelola organisasi
3. **Departemen** - Kelola departemen
4. **Resource** - Kelola resource (guru, dosen, ruangan, dll)
5. **Jadwal** - Kelola jadwal

## 🎯 Fitur Khusus

### Deteksi Konflik Jadwal
Sistem otomatis mendeteksi jika ada konflik jadwal pada resource yang sama:
```php
if ($schedule->isConflict()) {
    // Terdapat konflik
}
```

### Dashboard Analytics
Dashboard menampilkan:
- Total organisasi
- Total departemen
- Total resource
- Total jadwal
- Jadwal terbaru (5 jadwal terakhir)

### Validasi Form
Setiap form dilengkapi validasi:
- Email validation
- Unique codes
- DateTime validation
- Range validation

## 📝 User Workflows

### Alur 1: Setup Organisasi Baru
1. Buat Organisasi di menu "Organisasi"
2. Tambah Departemen untuk organisasi tersebut
3. Tambah Resource (guru, dosen, ruangan) ke departemen
4. Buat Jadwal dengan resource yang sudah ada

### Alur 2: Membuat Jadwal
1. Pilih Organisasi
2. Pilih Departemen (opsional)
3. Pilih Resource
4. Isi detail jadwal (judul, waktu, durasi)
5. Sistem akan otomatis mendeteksi konflik
6. Simpan jadwal

## 🚀 Cara Menjalankan

### Development Mode
```bash
cd /Users/agungwiramulia/Development/php/penjadwalan/penjadwalan-app
php artisan serve
```

Buka browser: `http://localhost:8000`

### Production Mode
1. Set `APP_ENV=production` di `.env`
2. Set `APP_DEBUG=false` di `.env`
3. Run: `php artisan key:generate`
4. Run: `php artisan migrate --force`
5. Run: `php artisan config:cache`
6. Setup web server (Apache/Nginx)

## 🔐 Security

- CSRF Protection (build-in Laravel)
- XSS Protection (blade template escaping)
- SQL Injection Protection (prepared statements)
- HTTPS recommended untuk production

## 📱 Responsive Design

Aplikasi fully responsive dengan Bootstrap 5:
- Desktop: Full layout dengan sidebar
- Tablet: Collapsible sidebar
- Mobile: Mobile-optimized navigation

## 🎨 Styling

- Color scheme: Purple gradient
- Icons: Bootstrap Icons
- Cards & Tables: Bootstrap 5 components
- Validation: Bootstrap form validation

## 💾 Backup & Export

Fitur yang bisa ditambahkan:
- Export jadwal ke PDF
- Export jadwal ke Excel
- Backup database
- Import data dari Excel

## 🐛 Troubleshooting

### Error: "SQLSTATE[HY000]: General error"
Jalankan migration:
```bash
php artisan migrate:fresh
```

### Error: "Class not found"
Clear cache:
```bash
php artisan cache:clear
php artisan config:clear
```

### Database connection error
Pastikan MySQL running dan `.env` database config benar

## 📧 Support & Development

Untuk pertanyaan atau improvement:
1. Check dokumentasi Laravel: https://laravel.com/docs
2. Check Bootstrap docs: https://getbootstrap.com
3. Review code di file-file model dan controller

## 📄 Lisensi

Open source - Bebas untuk development dan production

---

**Dibuat dengan ❤️ menggunakan Laravel**
