# Panduan Instalasi Product Management System

## Persyaratan Sistem

- XAMPP (PHP 7.4+ dan MySQL 5.7+)
- Browser modern (Chrome, Firefox, Edge, Safari)
- Kamera device (untuk fitur barcode scanning)

## Langkah Instalasi

### 1. Setup XAMPP

1. Download dan install XAMPP dari https://www.apachefriends.org/
2. Jalankan XAMPP Control Panel
3. Start Apache dan MySQL

### 2. Copy Files

1. Copy folder `brokeup` ke direktori:
   ```
   C:\xampp\htdocs\brokeup
   ```

2. Pastikan struktur folder seperti ini:
   ```
   C:\xampp\htdocs\brokeup\
   ├── config\
   ├── includes\
   ├── pages\
   ├── assets\
   ├── uploads\
   ├── index.php
   ├── login.php
   └── ...
   ```

### 3. Setup Database

**Opsi A: Import SQL File**

1. Buka browser, akses: `http://localhost/phpmyadmin`
2. Klik tab "SQL"
3. Copy isi file `database.sql` dan paste ke SQL editor
4. Klik "Go" untuk execute

**Opsi B: Manual**

1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Klik "New" untuk buat database baru
3. Nama database: `product_management`
4. Collation: `utf8mb4_unicode_ci`
5. Klik "Create"
6. Pilih database yang baru dibuat
7. Klik tab "SQL"
8. Copy paste isi file `database.sql`
9. Klik "Go"

### 4. Konfigurasi Database (Opsional)

Jika menggunakan kredensial database berbeda:

1. Edit file: `config/database.php`
2. Ubah konstanta sesuai kebutuhan:
   ```php
   define('DB_HOST', 'localhost');    // Host database
   define('DB_USER', 'root');         // Username database
   define('DB_PASS', '');             // Password database
   define('DB_NAME', 'product_management'); // Nama database
   ```

### 5. Set Permissions (Untuk Linux/Mac)

```bash
chmod 755 uploads/
chmod 644 config/*.php
```

### 6. Akses Aplikasi

1. Buka browser
2. Akses: `http://localhost/brokeup`
3. Anda akan diarahkan ke halaman login

### 7. Registrasi User Pertama

1. Klik "Daftar di sini" pada halaman login
2. Isi form registrasi:
   - **Nama Lengkap**: Nama lengkap Anda
   - **NIK**: 16 digit angka (contoh: 3201234567890001)
   - **Password**: Minimal 6 karakter
   - **Konfirmasi Password**: Sama dengan password
3. Klik "Daftar"
4. Setelah berhasil, Anda akan diarahkan ke halaman login
5. Login dengan NIK dan password yang sudah didaftarkan

## Testing Aplikasi

### 1. Test Login

- NIK: (NIK yang Anda daftarkan)
- Password: (Password yang Anda buat)

### 2. Test Upload CSV

1. Download sample CSV: Klik tombol "Download Sample CSV" di halaman Upload CSV
2. Edit file sample.csv sesuai kebutuhan
3. Upload file tersebut
4. Cek di "List Product" apakah data berhasil diimport

### 3. Test Barcode Scanning

1. Buka halaman "Scan Product"
2. Klik "Start Camera"
3. Izinkan browser mengakses kamera
4. Arahkan kamera ke barcode produk
5. Sistem akan otomatis membaca dan menampilkan detail produk

**Catatan:** Untuk testing barcode, Anda bisa:
- Print barcode dari internet
- Gunakan barcode pada produk fisik
- Generate barcode online di: https://barcode.tec-it.com/

## Troubleshooting

### Error: "Connection failed"

**Penyebab:** MySQL tidak running atau kredensial salah

**Solusi:**
1. Pastikan MySQL di XAMPP sudah running (lampu hijau)
2. Cek kredensial di `config/database.php`
3. Pastikan database `product_management` sudah dibuat

### Error: "Cannot access camera"

**Penyebab:** Browser tidak memiliki permission atau tidak support

**Solusi:**
1. Gunakan browser Chrome atau Edge (recommended)
2. Klik ikon kamera di address bar, pilih "Allow"
3. Untuk production, gunakan HTTPS
4. Pastikan kamera tidak digunakan aplikasi lain

### Error: "Page not found" atau 404

**Penyebab:** Path tidak sesuai atau mod_rewrite tidak aktif

**Solusi:**
1. Pastikan akses dengan path lengkap: `http://localhost/brokeup`
2. Cek folder sudah benar di `C:\xampp\htdocs\brokeup`

### Error: "Failed to upload CSV"

**Penyebab:** Permission folder atau format file salah

**Solusi:**
1. Pastikan folder `uploads/` ada dan writable
2. Cek format CSV sesuai dengan contoh
3. Pastikan file extension adalah `.csv`

### Error: "Session expired" terus menerus

**Penyebab:** Session tidak tersimpan

**Solusi:**
1. Cek folder session PHP writable
2. Restart Apache di XAMPP
3. Clear browser cache dan cookies

## Konfigurasi Production

Untuk deploy ke production server:

1. **Update database.php** dengan kredensial production
2. **Enable HTTPS** untuk fitur kamera
3. **Disable error display** di `.htaccess`:
   ```
   php_flag display_errors Off
   ```
4. **Set strong password** untuk database
5. **Backup database** secara berkala
6. **Update file permissions** sesuai server

## Update Aplikasi

Untuk update ke versi baru:

1. Backup database terlebih dahulu
2. Backup folder `uploads/`
3. Replace semua file kecuali `config/database.php` dan folder `uploads/`
4. Jalankan script SQL update jika ada
5. Clear browser cache

## Backup & Restore

### Backup Database

1. Buka phpMyAdmin
2. Pilih database `product_management`
3. Klik tab "Export"
4. Pilih "Quick" export method
5. Format: SQL
6. Klik "Go"

### Restore Database

1. Buka phpMyAdmin
2. Pilih database `product_management`
3. Klik tab "Import"
4. Choose file: pilih file backup .sql
5. Klik "Go"

## Support

Jika mengalami masalah:

1. Cek error log di: `C:\xampp\apache\logs\error.log`
2. Cek PHP error log
3. Gunakan browser console (F12) untuk debug JavaScript
4. Pastikan semua requirement terpenuhi

---

**Selamat menggunakan Product Management System!**
