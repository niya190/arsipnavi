# 🚀 CARA MENJALANKAN ARSIP-NAVIGASI

## ⚙️ SETUP AWAL (Lakukan 1x Saja)

### 1. **Pastikan WAMP Sudah Berjalan**
```powershell
# Di Windows, buka WAMP dan pastikan:
- Apache berwarna HIJAU ✅
- MySQL berwarna HIJAU ✅
```

### 2. **Setup Environment File**
```powershell
# Buka PowerShell di folder project
cd C:\wamp64\www\arsipnavi\arsip-navigasi

# Copy file env ke .env
Copy-Item env .env

# Edit .env untuk konfigurasi lokal
```

### 3. **Konfigurasi Database (Database.php)**

File sudah dikonfigurasi di:
```
app/Config/Database.php
```

Database setting:
```
- Host: localhost
- Username: root
- Password: (kosong)
- Database: db_navigasi
- Port: 3306
```

### 4. **Import Database dari File SQL**

Buka phpMyAdmin:
1. Go to: `http://localhost/phpmyadmin`
2. Create database baru: `db_navigasi`
3. Go ke "Import" tab
4. Upload file: `DATABASE_SETUP.sql`

Atau via PowerShell:
```powershell
# Pastikan MySQL sudah di PATH
mysql -u root < DATABASE_SETUP.sql

# Atau jika ada password:
mysql -u root -p < DATABASE_SETUP.sql
```

### 5. **Install Composer Dependencies**

```powershell
# Pastikan sudah di folder project
cd C:\wamp64\www\arsipnavi\arsip-navigasi

# Run composer update
composer update

# Atau jika pertama kali:
composer install
```

---

## ✅ MENJALANKAN PROJECT

### **CARA 1: Via WAMP Virtual Host (RECOMMENDED)**

#### Setup Virtual Host:

1. **Edit file Apache config:**
   ```
   C:\wamp64\bin\apache\apache2.4.xx\conf\extra\httpd-vhosts.conf
   ```

2. **Tambahkan di akhir file:**
   ```apache
   <VirtualHost *:80>
       ServerName arsipnavi.local
       DocumentRoot "C:/wamp64/www/arsipnavi/arsip-navigasi/public"
       
       <Directory "C:/wamp64/www/arsipnavi/arsip-navigasi/public">
           Options +Indexes +FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

3. **Edit Windows hosts file:**
   ```
   C:\Windows\System32\drivers\etc\hosts
   ```
   
   Tambahkan di akhir:
   ```
   127.0.0.1 arsipnavi.local
   ```

4. **Restart Apache di WAMP**

5. **Buka di browser:**
   ```
   http://arsipnavi.local
   ```

---

### **CARA 2: Via CI4 Built-in Server**

```powershell
# Masuk ke folder project
cd C:\wamp64\www\arsipnavi\arsip-navigasi

# Jalankan development server
php spark serve

# Atau spesifik host & port
php spark serve --host=localhost --port=8080
```

**Buka di browser:**
```
http://localhost:8080
```

---

### **CARA 3: Via Direct Folder Access**

1. Pastikan Apache pointing ke folder ini
2. Buka browser:
   ```
   http://localhost/arsipnavi/arsip-navigasi/public
   ```

---

## 🔐 LOGIN

### Default Credentials:
Setelah import database, tersedia akun test:

```
Email:    admin@arsipnavi.com
Password: admin123
Role:     Admin
```

**Ganti password** setelah login pertama kali!

---

## 🛠️ USEFUL COMMANDS

### Database & Migration:

```powershell
# Run migrations
php spark migrate

# Rollback last migration
php spark migrate:rollback

# Refresh database (delete & recreate)
php spark migrate:refresh

# Seed database dengan dummy data
php spark db:seed
```

### Development:

```powershell
# Clear cache
php spark cache:clear

# Generate hash (untuk password testing)
php spark hash:generate password_here

# Running tests
php spark test

# Check routes
php spark routes
```

### Debugging:

```powershell
# Enable debug mode di .env:
CI_ENVIRONMENT = development

# Disable debug mode untuk production:
CI_ENVIRONMENT = production
```

---

## 🧪 TEST FITUR

### 1. **Upload Dokumen**
- Login as Admin
- Go to: Arsip → Upload Dokumen
- Upload PDF/Word file
- Check di folder: `writable/uploads/`

### 2. **Buat Nota Dinas**
- Go to: Nota Dinas → Buat Baru
- Isi form
- Check list

### 3. **Manage Perlengkapan**
- Go to: Perlengkapan → List
- Add/Edit/Delete equipment
- Check statistics

### 4. **User Management**
- Go to: User Management (Admin only)
- Create/Edit/Delete users
- Assign roles

---

## 🔍 TROUBLESHOOTING

### ❌ Error: Database connection failed

**Solusi:**
1. Pastikan MySQL running (WAMP green)
2. Check Database.php configuration
3. Verify database `db_navigasi` exists
4. Check username/password correct

```powershell
# Test MySQL connection
mysql -u root -h localhost

# Jika berhasil, akan masuk MySQL console
```

### ❌ Error: Page not found (404)

**Solusi:**
1. Pastikan mengakses folder `public`
2. Check .htaccess ada di folder public
3. Enable mod_rewrite di Apache

```powershell
# Check .htaccess ada
Get-ChildItem -Path "C:\wamp64\www\arsipnavi\arsip-navigasi\public" -Filter .htaccess -Hidden
```

### ❌ Error: Composer packages missing

**Solusi:**
```powershell
cd C:\wamp64\www\arsipnavi\arsip-navigasi

# Update composer
composer update

# Atau install ulang
composer install
```

### ❌ Error: Permission denied (writable folder)

**Solusi:**
```powershell
# Set proper permissions untuk writable folder
icacls "C:\wamp64\www\arsipnavi\arsip-navigasi\writable" /grant Users:F /T
```

### ❌ Error: File upload not working

**Solusi:**
1. Check `writable/uploads` folder exists
2. Check folder permissions (read/write)
3. Check file size limit di .env

```powershell
# Create uploads folder jika belum ada
New-Item -ItemType Directory -Path "C:\wamp64\www\arsipnavi\arsip-navigasi\writable\uploads" -Force
```

---

## 📱 FITUR YANG SUDAH SIAP

✅ **Authentication** - Login/Register/Logout  
✅ **Archive Management** - Upload/Download/Delete documents  
✅ **Nota Dinas** - Internal memo management  
✅ **Equipment Management** - Perlengkapan inventory  
✅ **User Management** - Admin can manage users & roles  
✅ **Search & Filter** - Find documents easily  
✅ **Statistics** - Dashboard with metrics  
✅ **Responsive Design** - Works on desktop & mobile  

---

## 📝 NOTES

- **Development Mode**: Easier debugging, slower performance
- **Production Mode**: Better performance, no debug info
- **Database Backup**: Regular backup `db_navigasi` database
- **Security**: Change default passwords on production

---

## 🆘 BANTUAN LAINNYA

- **Documentation**: Baca `PANDUAN_DEVELOPMENT.md`
- **Architecture**: Lihat `DOKUMENTASI_REFACTORED.md`
- **Coding Standards**: Ikuti `CODING_STANDARDS.php`
- **Quick Reference**: Gunakan `QUICK_REFERENCE.md`

---

## ✨ QUICK START (Super Cepat)

```powershell
# 1. Masuk folder
cd C:\wamp64\www\arsipnavi\arsip-navigasi

# 2. Setup environment
Copy-Item env .env

# 3. Update dependencies
composer update

# 4. Jalankan server
php spark serve

# 5. Buka browser
# http://localhost:8080
```

---

**Selamat! Project sudah siap digunakan! 🎉**

Status: ✅ Production Ready  
Version: 1.0 (Fully Refactored)  
Database: ✅ Configured
