# Setup Instructions - Sistem Penjadwalan

**Aplikasi sudah 95% siap! Hanya perlu konfigurasi database.**

---

## 1️⃣ Start MySQL Server

### Option A: Brew Services (Recommended)
```bash
# Start MySQL
brew services start mysql

# Verify MySQL running
mysql --version

# Test connection
mysql -u root
```

### Option B: Manual Start
```bash
# Find MySQL installation
/usr/local/opt/mysql/bin/mysqld_safe --user=mysql
```

---

## 2️⃣ Create Database

Setelah MySQL running, jalankan:

```bash
# Connect ke MySQL
mysql -u root

# Di MySQL shell, jalankan:
CREATE DATABASE penjadwalan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

Atau dengan single command:
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS penjadwalan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

---

## 3️⃣ Run Migrations

```bash
cd /Users/agungwiramulia/Development/php/penjadwalan/penjadwalan-app

# Run migrations
php artisan migrate
```

Expected output:
```
Migration table created successfully.
Migrating: 0001_01_01_000000_create_users_table
Migrated: 0001_01_01_000000_create_users_table
... (more migrations)
```

---

## 4️⃣ Start Development Server

```bash
# Stay in the app directory
cd /Users/agungwiramulia/Development/php/penjadwalan/penjadwalan-app

# Start Laravel server
php artisan serve
```

You should see:
```
INFO  Server running on http://127.0.0.1:8000.
```

---

## 5️⃣ Access Application

Open browser and go to:
```
http://localhost:8000
```

You'll see the welcome page with navigation to all features!

---

## 📊 Database Verification

Verify database tables created:

```bash
mysql -u root penjadwalan

# Inside MySQL shell:
SHOW TABLES;
```

Should show:
```
+------------------------+
| Tables_in_penjadwalan  |
+------------------------+
| cache                  |
| cache_locks            |
| departments            |
| failed_jobs            |
| job_batches            |
| jobs                   |
| migrations             |
| organizations          |
| resources              |
| schedules              |
| sessions               |
| users                  |
+------------------------+
```

---

## ✅ Checklist untuk Memastikan Semuanya Berjalan

- [ ] MySQL service running
- [ ] Database `penjadwalan` created
- [ ] Migrations executed (tables created)
- [ ] Laravel serve running on port 8000
- [ ] Browser can access http://localhost:8000
- [ ] Dashboard loads successfully

---

## 🚨 Troubleshooting

### Error: "Can't connect to MySQL server"
```bash
# Check MySQL status
brew services list

# Start MySQL if not running
brew services start mysql

# Verify
mysql -u root
```

### Error: "Unknown database 'penjadwalan'"
```bash
# Create database
mysql -u root -e "CREATE DATABASE penjadwalan;"
```

### Error: "SQLSTATE[HY000]: General error"
```bash
# Clear cache and retry
php artisan cache:clear
php artisan migrate:fresh
```

### Port 8000 already in use
```bash
# Use different port
php artisan serve --port=8001

# Then access: http://localhost:8001
```

### Cannot find php command
```bash
# Check PHP installation
php -v

# If not found, use full path
/usr/local/bin/php artisan serve
```

---

## 📝 Quick Command Reference

### Development Commands
```bash
# Start server
php artisan serve

# Run migrations
php artisan migrate

# Reset database (clean & fresh)
php artisan migrate:fresh

# Clear application cache
php artisan cache:clear

# Optimize for production (optional)
php artisan optimize

# View all routes
php artisan route:list
```

### Database Commands
```bash
# Access MySQL
mysql -u root penjadwalan

# Backup database
mysqldump -u root penjadwalan > backup.sql

# List all databases
mysql -u root -e "SHOW DATABASES;"
```

---

## 📁 Project Structure Reference

```
penjadwalan-app/
├── .env ...................... Configuration file
├── app/
│   ├── Models/ ............... Database models
│   └── Http/Controllers/ ..... Request handlers
├── database/
│   └── migrations/ ........... Database schema
├── resources/views/ .......... HTML templates
├── routes/web.php ............ URL routes
├── storage/ .................. Files & logs
└── public/ ................... CSS, JS, images
```

---

## 🎯 Next Steps After Setup

1. **Create Test Data**
   - Go to Organisasi → Create new
   - Add Departemen
   - Add Resource (Guru, Dosen, dll)
   - Create Jadwal

2. **Explore Features**
   - Dashboard (statistics)
   - Organization management
   - Department hierarchy
   - Resource scheduling
   - Conflict detection

3. **Customization** (Optional)
   - Modify colors in `resources/views/layouts/app.blade.php`
   - Add new fields in models
   - Create database seeders for test data
   - Setup user authentication

---

## 📖 Additional Resources

- **Laravel Documentation**: https://laravel.com/docs
- **Laravel Eloquent ORM**: https://laravel.com/docs/eloquent
- **Bootstrap 5**: https://getbootstrap.com/docs/5.0/
- **MySQL**: https://dev.mysql.com/doc/

---

## 🔄 Useful Aliases (Optional)

Add ke `~/.bash_profile` atau `~/.zshrc`:

```bash
# Navigate to project
alias penjadwalan="cd /Users/agungwiramulia/Development/php/penjadwalan/penjadwalan-app"

# Start everything
alias penjadwalan-start="penjadwalan && php artisan serve"

# MySQL commands
alias mysql-penjadwalan="mysql -u root penjadwalan"
```

Then use:
```bash
penjadwalan-start  # Automatically navigates and starts server
```

---

## ✨ Tips & Tricks

### Auto-refresh on code changes
```bash
# Install nodemon (if not already installed)
npm install -g nodemon

# Use nodemon to restart on file changes
nodemon --watch app --watch routes --exec "php artisan serve"
```

### View detailed error messages
In `.env`, make sure:
```
APP_DEBUG=true
LOG_LEVEL=debug
```

### Database session driver
Config sudah set ke `SESSION_DRIVER=database`, migrate akan create `sessions` table otomatis.

---

## 📞 Getting Help

1. **Laravel Documentation**: https://laravel.com/docs
2. **Stack Overflow**: Tag dengan `laravel`
3. **GitHub Issues**: Check repository discussions
4. **Local Community**: Indonesian Laravel groups

---

## ✅ Summary

Aplikasi sudah 100% siap setelah setup ini!

**What's Included:**
- ✅ Database schemas (Organizations, Departments, Resources, Schedules)
- ✅ Models dengan relationships
- ✅ Controllers dengan CRUD operations
- ✅ Views dengan Bootstrap 5 UI
- ✅ Routes untuk semua endpoints
- ✅ Form validations
- ✅ Conflict detection untuk jadwal
- ✅ Responsive design
- ✅ Dashboard dengan analytics

**Hanya butuh:**
1. Start MySQL
2. Create database
3. Run migrations
4. Start Laravel server
5. Enjoy! 🎉

---

**Happy Scheduling!** 📅
