# Sistem Penjadwalan Multi-Fungsi 📅

[![Laravel](https://img.shields.io/badge/Laravel-11.x-red)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4-blue)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-9.0-orange)](https://www.mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple)](https://getbootstrap.com)

Aplikasi web untuk mengelola penjadwalan yang fleksibel dan dapat digunakan di berbagai organisasi seperti sekolah, kampus, atau kantor.

---

## 🎯 Visi

Menyediakan solusi penjadwalan yang mudah digunakan, cepat, dan dapat disesuaikan untuk berbagai jenis organisasi dan kebutuhan scheduling yang kompleks.

---

## ✨ Fitur Utama

### 1. **Multi-Organisasi**
- Mendukung multiple organisasi (Sekolah, Kampus, Kantor, dll)
- Setiap organisasi punya departemen sendiri
- Isolasi data per organisasi

### 2. **Manajemen Sumber Daya**
- Support 6 tipe resource: Guru, Dosen, Karyawan, Ruangan, Peralatan, Lainnya
- Tracking max jam per minggu
- Tracking keahlian/skills
- Contact information

### 3. **Penjadwalan Cerdas**
- Deteksi konflik otomatis
- Validasi maksimal jam per minggu
- Status tracking (Scheduled, Ongoing, Completed, Cancelled)
- Support multiple attendees per jadwal
- Tracking lokasi dan catatan

### 4. **Dashboard Analytics**
- Statistik real-time (org, dept, resource, schedule count)
- Jadwal terbaru
- Color-coded status

### 5. **Responsive Design**
- Mobile-friendly
- Tablet optimized
- Desktop full-featured
- Bootstrap 5 UI

---

## 🚀 Quick Start (3 Steps)

### 1. Persiapan
```bash
# Pastikan MySQL sudah running
brew services start mysql

# Buat database
mysql -u root -e "CREATE DATABASE penjadwalan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 2. Setup
```bash
cd /Users/agungwiramulia/Development/php/penjadwalan
php artisan migrate
```

### 3. Run
```bash
php artisan serve
# Buka: http://localhost:8000
```

---

## 📁 Folder Structure

```
penjadwalan/                      # Root project folder
├── app/                          # Application code
│   ├── Models/                   # Database models
│   │   ├── Organization.php
│   │   ├── Department.php
│   │   ├── Resource.php
│   │   └── Schedule.php
│   └── Http/Controllers/         # Request handlers
│       ├── OrganizationController.php
│       ├── DepartmentController.php
│       ├── ResourceController.php
│       └── ScheduleController.php
├── database/
│   └── migrations/               # Database schema
│       ├── create_organizations_table.php
│       ├── create_departments_table.php
│       ├── create_resources_table.php
│       └── create_schedules_table.php
├── resources/
│   └── views/                    # HTML templates (Blade)
│       ├── layouts/app.blade.php
│       ├── dashboard.blade.php
│       ├── organizations/        # CRUD views
│       ├── departments/          # CRUD views
│       ├── resources/            # CRUD views
│       └── schedules/            # CRUD views
├── routes/web.php                # URL routes
├── public/                       # Public assets (CSS, JS, images)
├── config/                       # Configuration files
├── storage/                      # File storage & logs
├── vendor/                       # Composer dependencies
│
├── .env                          # Environment configuration
├── artisan                       # Laravel CLI
├── composer.json                 # PHP dependencies
├── vite.config.js                # Build configuration
│
├── QUICK_START.md                # Panduan cepat
├── SETUP_INSTRUCTIONS.md         # Panduan instalasi detail
├── PROJECT_SUMMARY.md            # Overview lengkap & technical details
├── README_ID.md                  # Dokumentasi lengkap (Bahasa Indonesia)
└── README.md                     # Dokumentasi ini
```

---

## 📊 Database Schema

### Entities
```
Organizations
  ├── Departments
  │   └── Resources
  │       └── Schedules
  └── Schedules (direct)
```

### Tables
- **organizations** - Organisasi (Sekolah, Kampus, Kantor, dll)
- **departments** - Departemen dalam organisasi
- **resources** - Resource (Guru, Dosen, Ruangan, dll)
- **schedules** - Jadwal dengan deteksi konflik

---

## 🎮 Cara Menggunakan

### Setup Organisasi Baru

**1. Buat Organisasi**
```
Organisasi > Tambah Organisasi
├── Nama: "SMA Negeri 1"
├── Tipe: "Sekolah"
├── Alamat: "Jl. Pendidikan No. 123"
└── Email: "sma@example.com"
```

**2. Buat Departemen**
```
Departemen > Tambah Departemen
├── Organisasi: "SMA Negeri 1"
├── Nama: "Departemen IPA"
└── Kode: "IPA"
```

**3. Tambah Resource (Guru)**
```
Resource > Tambah Resource
├── Departemen: "Departemen IPA"
├── Nama: "Bu Rina Wijaya"
├── Tipe: "guru"
├── Kode: "GURU001"
└── Max Jam: 40 jam/minggu
```

**4. Buat Jadwal**
```
Jadwal > Tambah Jadwal
├── Organisasi: "SMA Negeri 1"
├── Resource: "Bu Rina Wijaya"
├── Judul: "Mengajar Kelas X IPA"
├── Hari: "Senin"
├── Waktu: 07:00 - 09:00
├── Durasi: 2 jam (auto)
└── Status: "Scheduled"
```

### Fitur Deteksi Konflik

Jika Anda mencoba membuat jadwal dengan resource yang sudah terjadwal di waktu yang sama:

```
❌ Error: "Jadwal konflik dengan jadwal lain untuk resource ini"

Sistem otomatis mendeteksi dan mencegah double-booking!
```

---

## 🛠️ Tech Stack

| Component | Version | Purpose |
|-----------|---------|---------|
| **Laravel** | 11.x | Web framework |
| **PHP** | 8.4.1 | Server language |
| **MySQL** | 9.0.1 | Database |
| **Bootstrap** | 5.3 | UI framework |
| **Blade** | Built-in | Template engine |

---

## 📚 Documentation

Tersedia dokumentasi lengkap:

| File | Isi |
|------|-----|
| **QUICK_START.md** | Panduan cepat 10 menit |
| **SETUP_INSTRUCTIONS.md** | Setup detail dengan troubleshooting |
| **PROJECT_SUMMARY.md** | Overview lengkap & technical details |
| **README_ID.md** | Dokumentasi lengkap dalam Bahasa Indonesia |

---

## 🔐 Security

✅ **Built-in Security Features:**
- CSRF Protection (Laravel built-in)
- XSS Prevention (Blade escaping)
- SQL Injection Prevention (Eloquent ORM)
- Input Validation (Server-side)
- Password Hashing (bcrypt ready)
- Unique constraints
- Foreign key constraints

---

## 🎨 UI Preview

### Dashboard
```
┌─────────────────────────────────────┐
│  Organisasi: 5  Departemen: 12      │
│  Resources: 45  Jadwal: 128         │
├─────────────────────────────────────┤
│ Jadwal Terbaru                      │
│ [Mengajar Kelas X] Bu Rina - Senin  │
│ [Meeting Team] Ruang 101 - Rabu     │
│ [Seminar IPA] Aula - Kamis          │
└─────────────────────────────────────┘
```

### Sidebar Navigation
```
📅 Penjadwalan
├── 🏠 Dashboard
├── 🏢 Organisasi
├── 📊 Departemen
├── 👤 Resource
└── 📅 Jadwal
```

---

## 📋 Features Breakdown

### Organizational Features
- [x] Multi-organization support
- [x] Department hierarchy
- [x] Organization detail management
- [x] Status active/inactive

### Resource Management
- [x] Multiple resource types (6)
- [x] Skill tracking (JSON)
- [x] Max hours per week
- [x] Contact information
- [x] Resource history

### Scheduling Features
- [x] CRUD operations
- [x] Conflict detection
- [x] DateTime picker
- [x] Auto-duration calculation
- [x] Status tracking
- [x] Location tracking
- [x] Attendees tracking
- [x] Notes

### Dashboard Features
- [x] Statistics
- [x] Recent schedules
- [x] Status badges
- [x] Quick access links

### UI/UX Features
- [x] Responsive design
- [x] Form validation
- [x] Error messages
- [x] Success notifications
- [x] Confirmation dialogs
- [x] Color-coded status
- [x] Mobile-friendly

---

## 🔄 Workflow Example

```
1. Buat Organisasi
   ↓
2. Buat Departemen dalam Organisasi
   ↓
3. Tambah Resource (Guru/Dosen/Karyawan/Ruangan)
   ↓
4. Buat Jadwal
   ├── Sistem deteksi konflik
   ├── Validasi max jam
   └── Simpan ke database
   ↓
5. View & Edit di Dashboard
   ├── Lihat statistik
   ├── List jadwal
   └── Manage semuanya
```

---

## 🚀 Commands

### Development
```bash
# Navigate to project (no need, already there!)
cd /Users/agungwiramulia/Development/php/penjadwalan

# Start server
php artisan serve

# Run migrations
php artisan migrate

# Clear cache
php artisan cache:clear

# View routes
php artisan route:list
```

### Database
```bash
# Create database
mysql -u root -e "CREATE DATABASE penjadwalan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Access database
mysql -u root penjadwalan

# Backup
mysqldump -u root penjadwalan > backup.sql
```

---

## 🐛 Troubleshooting

### MySQL Connection Error
```bash
# Start MySQL
brew services start mysql

# Verify
mysql -u root
```

### Database Not Found
```bash
# Create it
mysql -u root -e "CREATE DATABASE penjadwalan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Port 8000 Already in Use
```bash
# Use different port
php artisan serve --port=8001
```

### See more solutions in SETUP_INSTRUCTIONS.md

---

## 📈 Statistics

### Code Metrics
- **Models**: 4
- **Controllers**: 4
- **Views**: 17
- **Database Tables**: 12
- **Routes**: 28
- **Lines of Code**: ~3000+

### Database
- **Relationships**: 8 (1:N)
- **Tables**: 4 main + 8 Laravel default
- **Columns**: 60+
- **Constraints**: 15+

---

## 🎯 Use Cases

### 1. Sekolah
- Pengacakan guru mengajar
- Penjadwalan kelas
- Manajemen ruangan
- Tracking beban mengajar

### 2. Kampus / Universitas
- Penjadwalan dosen
- Manajemen kelas/lab
- Tracking teaching hours
- Conflict resolution

### 3. Kantor / Perusahaan
- Penjadwalan karyawan
- Booking ruangan meeting
- Resource allocation
- Project assignment

### 4. Organisasi Lainnya
- Training center
- Event management
- Clinic / Hospital
- Library / Museum

---

## 🌟 Highlights

✨ **Smart Conflict Detection**
- Otomatis deteksi double-booking
- Validasi max jam per minggu
- Real-time error messages

✨ **User-Friendly Interface**
- Intuitive navigation
- Clean & modern design
- Responsive on all devices

✨ **Flexible Architecture**
- Multi-organization support
- Multiple resource types
- Customizable status
- Extensible design

✨ **Secure & Reliable**
- Built-in security features
- Database constraints
- Input validation
- Error handling

---

## 📞 Support

### Documentation
- See **QUICK_START.md** untuk setup cepat
- See **SETUP_INSTRUCTIONS.md** untuk troubleshooting
- See **README_ID.md** untuk dokumentasi lengkap

### Resources
- Laravel: https://laravel.com/docs
- Bootstrap: https://getbootstrap.com/docs
- MySQL: https://dev.mysql.com/doc

### Common Commands
```bash
# Check all routes
php artisan route:list

# Debug database
php artisan tinker

# Clear everything
php artisan cache:clear && php artisan config:clear
```

---

## ✅ Installation Checklist

- [ ] MySQL running (`brew services start mysql`)
- [ ] Database created (`CREATE DATABASE penjadwalan`)
- [ ] Migrations run (`php artisan migrate`)
- [ ] Server started (`php artisan serve`)
- [ ] Browser access (`http://localhost:8000`)
- [ ] Start creating organizations!

---

## 📄 License

Open Source - Bebas untuk development dan production.

---

## ✅ Status

**✅ COMPLETE & READY TO USE**

Aplikasi sudah 100% siap digunakan. Hanya perlu setup database dan start server!

---

## 👨‍💻 Development

Dikembangkan dengan Laravel 11 & Bootstrap 5

Teknologi modern dan best practices untuk reliability dan scalability.

---

**Terima kasih telah menggunakan Sistem Penjadwalan!**

📅 Happy Scheduling! 🎊

---

*Last Updated: November 16, 2025*
