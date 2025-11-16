# Quick Start - Sistem Penjadwalan

## ✅ Selesai Disetup

Aplikasi Laravel untuk Penjadwalan Multi-Fungsi telah sepenuhnya disetup!

### ✨ Yang Sudah Dibuat:

#### 1. **Database & Migrations**
- ✅ Organizations table (Organisasi)
- ✅ Departments table (Departemen)
- ✅ Resources table (Resource/Guru/Dosen/Ruangan)
- ✅ Schedules table (Jadwal)

#### 2. **Models dengan Relationships**
- ✅ Organization.php (hasMany departments, schedules)
- ✅ Department.php (belongsTo organization, hasMany resources & schedules)
- ✅ Resource.php (belongsTo department, hasMany schedules)
- ✅ Schedule.php (belongsTo organization, department, resource + conflict detection)

#### 3. **Controllers (CRUD)**
- ✅ OrganizationController
- ✅ DepartmentController
- ✅ ResourceController
- ✅ ScheduleController (dengan deteksi konflik jadwal)

#### 4. **Views (Blade Templates)**
- ✅ Layout master dengan sidebar navigation
- ✅ Dashboard dengan analytics
- ✅ CRUD pages untuk Organizations
- ✅ CRUD pages untuk Departments
- ✅ CRUD pages untuk Resources
- ✅ CRUD pages untuk Schedules
- ✅ Responsive design dengan Bootstrap 5

#### 5. **Routes**
- ✅ Semua RESTful routes sudah configured

### 📋 Fitur Aplikasi:

1. **Multi-Organisasi** - Dukung Sekolah, Kampus, Kantor, dll
2. **Departemen Hierarchy** - Organisasi → Departemen → Resource
3. **Resource Management** - Guru, Dosen, Karyawan, Ruangan, Peralatan
4. **Smart Scheduling** - Deteksi konflik jadwal otomatis
5. **Dashboard** - Statistik dan overview
6. **Responsive UI** - Mobile, Tablet, Desktop

---

## 🚀 Cara Menjalankan

### Step 1: Navigasi ke folder aplikasi
```bash
cd /Users/agungwiramulia/Development/php/penjadwalan/penjadwalan-app
```

### Step 2: Setup Database (Jika belum)
Buat database MySQL baru:
```bash
mysql -u root
CREATE DATABASE penjadwalan;
EXIT;
```

### Step 3: Jalankan Migrations (Jika belum)
```bash
php artisan migrate
```

### Step 4: Mulai Development Server
```bash
php artisan serve
```

Output akan menunjukkan:
```
Laravel development server started: http://127.0.0.1:8000
```

### Step 5: Akses Aplikasi
Buka browser di: **http://localhost:8000**

---

## 📍 Menu Navigasi Aplikasi

Setelah login/akses aplikasi, Anda akan melihat sidebar dengan menu:

1. **🏠 Dashboard**
   - Overview statistik
   - Jadwal terbaru

2. **🏢 Organisasi**
   - List semua organisasi
   - Create/Edit/Delete organisasi
   - View detail organisasi

3. **📊 Departemen**
   - List departemen per organisasi
   - Create/Edit/Delete departemen
   - View resource dalam departemen

4. **👤 Resource**
   - List semua resource (guru, dosen, dll)
   - Create/Edit/Delete resource
   - Lihat jadwal resource

5. **📅 Jadwal**
   - List semua jadwal
   - Create jadwal baru (dengan deteksi konflik)
   - Edit/Delete jadwal

---

## 🎯 Workflow Contoh

### Scenario 1: Setup Sekolah Baru

1. **Buat Organisasi**
   - Go to: Organisasi → Tambah Organisasi
   - Nama: "SMA Negeri 1"
   - Tipe: "Sekolah"
   - Isi alamat, email, phone

2. **Buat Departemen**
   - Go to: Departemen → Tambah Departemen
   - Organisasi: "SMA Negeri 1"
   - Nama: "Departemen IPA"
   - Kode: "IPA"

3. **Tambah Resource (Guru)**
   - Go to: Resource → Tambah Resource
   - Departemen: "Departemen IPA"
   - Nama: "Bu Rina Wijaya"
   - Tipe: "guru"
   - Kode: "GURU001"
   - Max jam: 40 jam/minggu

4. **Buat Jadwal**
   - Go to: Jadwal → Tambah Jadwal
   - Organisasi: "SMA Negeri 1"
   - Departemen: "Departemen IPA"
   - Resource: "Bu Rina Wijaya"
   - Title: "Mengajar Kelas X IPA"
   - Hari: "Senin"
   - Waktu: 07:00 - 09:00
   - Status: "Scheduled"

### Scenario 2: Edit Jadwal Existing

1. Go to: Jadwal → pilih jadwal
2. Klik tombol "Edit"
3. Ubah data yang diperlukan
4. Sistem otomatis deteksi konflik
5. Simpan

---

## 🛠️ File-File Penting

### Model Files
```
app/Models/
├── Organization.php
├── Department.php
├── Resource.php
└── Schedule.php
```

### Controller Files
```
app/Http/Controllers/
├── OrganizationController.php
├── DepartmentController.php
├── ResourceController.php
└── ScheduleController.php
```

### View Files
```
resources/views/
├── layouts/
│   └── app.blade.php (Master layout)
├── dashboard.blade.php
├── organizations/ (4 files: index, create, edit, show)
├── departments/ (4 files: index, create, edit, show)
├── resources/ (4 files: index, create, edit, show)
└── schedules/ (4 files: index, create, edit, show)
```

### Database
```
database/migrations/
├── create_organizations_table.php
├── create_departments_table.php
├── create_resources_table.php
└── create_schedules_table.php
```

---

## 🔍 Testing Data

Untuk test aplikasi, Anda bisa:

### Option 1: Manual Input
1. Buat organisasi, departemen, resource, jadwal melalui UI

### Option 2: Database Seeder (Optional)
Bisa membuat seeder untuk test data:
```bash
php artisan make:seeder OrganizationSeeder
```

---

## 📊 Database Structure

```
Organizations
├── Departments
│   └── Resources
│       └── Schedules
└── Schedules
```

---

## 🔐 Security Features Included

- ✅ CSRF Protection
- ✅ Form Validation
- ✅ Input Sanitization (Blade escaping)
- ✅ SQL Injection Prevention (Eloquent)
- ✅ Unique Code Validation

---

## 🎨 Customization Tips

### Ubah Warna Tema
Edit di `resources/views/layouts/app.blade.php` - section `<style>`

### Tambah Field Baru
1. Create migration: `php artisan make:migration`
2. Update Model fillable array
3. Add form input di view
4. Update controller validation

### Ubah Sidebar Menu
Edit di `resources/views/layouts/app.blade.php` - section `<nav>`

---

## 📱 Responsive Testing

Aplikasi responsive untuk:
- ✅ Desktop (1920px+)
- ✅ Laptop (1024px)
- ✅ Tablet (768px)
- ✅ Mobile (320px+)

Gunakan browser DevTools (F12) untuk test mobile view.

---

## 🐛 Common Issues & Solutions

### Issue 1: Database Connection Error
**Solution:**
```bash
# Pastikan MySQL running
# Edit .env untuk correct DB_HOST, DB_USER, DB_PASSWORD
php artisan migrate
```

### Issue 2: "Class not found" Error
**Solution:**
```bash
php artisan cache:clear
php artisan config:clear
composer dump-autoload
```

### Issue 3: Blade Templates Not Rendering
**Solution:**
```bash
php artisan config:clear
php artisan cache:clear
```

---

## 📝 Next Steps (Optional Enhancements)

Fitur yang bisa ditambahkan di masa depan:

1. **Export Functionality**
   - Export jadwal ke PDF
   - Export ke Excel

2. **Calendar View**
   - Tampilan kalender interaktif
   - Drag-drop jadwal

3. **User Authentication**
   - Login system
   - Role-based access

4. **Notifications**
   - Email notifications
   - Conflict alerts

5. **Mobile App**
   - React Native / Flutter app
   - API endpoints

6. **Advanced Scheduling**
   - AI-powered scheduling algorithm
   - Optimization engine

---

## 📧 Info Teknis

**System Requirements:**
- PHP 8.4.1 ✅
- MySQL 9.0.1 ✅
- Composer ✅
- Laravel 11 ✅

**Project Location:**
```
/Users/agungwiramulia/Development/php/penjadwalan/penjadwalan-app
```

**Start Command:**
```bash
php artisan serve
```

**Default URL:**
```
http://localhost:8000
```

---

## ✅ Checklist - Sudah Siap!

- [x] Database schemas created
- [x] Models dengan relationships
- [x] Controllers dengan CRUD
- [x] Views dengan Bootstrap 5
- [x] Routes configured
- [x] Validations
- [x] Responsive design
- [x] Conflict detection
- [x] Dashboard
- [x] Documentation

**Status: ✅ SIAP DIGUNAKAN!**

---

Untuk bantuan lebih lanjut, lihat `README_ID.md` untuk dokumentasi lengkap.

Happy scheduling! 🎉
