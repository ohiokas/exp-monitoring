---
description: Master User Management Workflow
---

# Master User Management Workflow

Workflow ini menjelaskan cara setup dan menggunakan sistem master/staff user management yang telah dibuat.

## Initial Setup

### 1. Database Preparation
// turbo
1. Pastikan XAMPP MySQL dan Apache running
2. Buka `http://localhost/brokeup/simple_setup.php` untuk setup database otomatis
3. Atau import manual `database_complete.sql` via phpMyAdmin

### 2. Register Master User
1. Buka `http://localhost/brokeup/register_master_simple.php`
2. Isi form registrasi master user:
   - Nama lengkap
   - NIK (16 digit)
   - Password (minimal 6 karakter)
   - Centang persetujuan sebagai master user
3. Klik "Buat Akun Master"
4. Master user berhasil dibuat, auto-redirect ke login

### 3. First Login
1. Buka `http://localhost/brokeup/login.php`
2. Login dengan master credentials
3. Auto-redirect ke master dashboard

## Master Dashboard Operations

### 4. Access Master Dashboard
1. Buka `http://localhost/brokeup/pages/dashboard_smart.php`
2. Verifikasi "MASTER USER" badge terlihat
3. "Master Controls" section akan muncul

### 5. Manage Categories
1. Dari master dashboard, klik "Kelola Kategori"
2. Atau langsung: `http://localhost/brokeup/pages/master/categories_simple.php`
3. Tambah kategori:
   - Klik tombol + (hijau) di pojok kanan bawah
   - Isi nama kategori
   - Isi deskripsi (opsional)
   - Klik "Tambah Kategori"
4. Edit kategori:
   - Klik icon pencil di kategori card
   - Edit nama/deskripsi
   - Klik "Update Kategori"
5. Hapus kategori:
   - Klik icon trash (hanya jika tidak ada produk)
   - Konfirmasi penghapusan

### 6. Add Staff Users
1. Dari master dashboard, klik "Tambah Staff"
2. Atau langsung: `http://localhost/brokeup/pages/master/add_staff.php`
3. Isi form staff:
   - Nama lengkap
   - NIK (16 digit, unik)
   - Password (minimal 6 karakter)
   - Centang "Jadikan sebagai PIC" (jika applicable)
   - Pilih kategori untuk PIC (jika dicentang)
4. Klik "Tambah Staff"

### 7. Manage Existing Staff
1. Dari master dashboard, klik "Kelola User"
2. Atau langsung: `http://localhost/brokeup/pages/master/users.php`
3. Lihat daftar semua staff dengan:
   - Role badges (STAFF/PIC)
   - Kategori assignment untuk PIC
   - Edit/delete options
4. Edit staff:
   - Klik icon pencil
   - Update informasi staff
5. Delete staff:
   - Klik icon trash
   - Konfirmasi penghapusan

### 8. Manage PIC Assignments
1. Dari master dashboard, klik "Kelola PIC"
2. Atau langsung: `http://localhost/brokeup/pages/master/pic.php`
3. Tambah PIC assignment:
   - Klik tombol + (biru) di pojok kanan bawah
   - Pilih staff dari dropdown
   - Pilih kategori dari dropdown
   - Klik "Tambah PIC"
4. Hapus PIC assignment:
   - Klik "Hapus Assignment" di PIC card
   - Konfirmasi penghapusan

## Staff User Operations

### 9. Staff Login
1. Buka `http://localhost/brokeup/login.php`
2. Login dengan staff credentials
3. Auto-redirect ke staff dashboard
4. Verifikasi "STAFF" badge terlihat

### 10. Add Products with Category/PIC
1. Dari staff dashboard, klik "Tambah Produk"
2. Atau langsung: `http://localhost/brokeup/pages/add_product.php`
3. Scan barcode atau input manual
4. Pilih kategori dari dropdown
5. PIC akan auto-terisi berdasarkan kategori
6. Isi quantity dan expiry date
7. Klik "Tambah Stock"

## Daily Operations

### 11. Monitor Products
1. **List Products**: `http://localhost/brokeup/pages/list_product.php`
2. **Near Expired**: `http://localhost/brokeup/pages/near_exp.php`
3. **Calendar View**: `http://localhost/brokeup/pages/calendar.php`
4. **Penarikan**: `http://localhost/brokeup/pages/penarikan.php`
5. **Riwayat**: `http://localhost/brokeup/pages/riwayat.php`

### 12. Profile Management
1. Buka `http://localhost/brokeup/pages/profile_simple.php`
2. Edit nama dan/atau password
3. Klik "Simpan Perubahan"

## Troubleshooting

### Common Issues and Solutions

#### Database Connection Error
- **Issue**: HTTP ERROR 500
- **Solution**: Run `simple_setup.php` untuk setup otomatis
- **Alternative**: Import `database_complete.sql` manual

#### Login Issues
- **Issue**: Invalid credentials
- **Solution**: Check NIK dan password di database
- **Reset**: Delete user dan buat baru

#### Category Management Error
- **Issue**: Modal tidak muncul
- **Solution**: Gunakan `categories_simple.php`
- **Alternative**: Check JavaScript console untuk error

#### Master Features Not Visible
- **Issue**: Login sebagai staff, bukan master
- **Solution**: Login dengan master account
- **Verification**: Check "MASTER USER" badge

#### Session Issues
- **Issue**: Auto-logout atau session lost
- **Solution**: Restart browser, clear cookies
- **Alternative**: Gunakan versi simple tanpa session dependencies

## File References

### Core Files
- `register_master_simple.php` - Registrasi master user
- `dashboard_smart.php` - Dashboard pintar berdasarkan role
- `categories_simple.php` - Manajemen kategori
- `add_staff.php` - Tambah staff user
- `users.php` - Daftar staff users
- `pic.php` - Manajemen PIC assignment
- `profile_simple.php` - Edit profil user

### API Files
- `pages/master/api/delete_user.php` - Hapus user API

### Database Files
- `database_complete.sql` - Schema lengkap
- `simple_setup.php` - Setup otomatis
- `simple_debug.php` - Debug database

## Security Notes

### Master User Security
- Gunakan password yang kuat (minimal 6 karakter)
- NIK harus 16 digit dan unik
- Master user memiliki akses penuh ke sistem

### Staff User Security
- Set password yang kuat untuk setiap staff
- PIC hanya bisa akses kategori yang ditugaskan
- Regular staff hanya akses fitur basic

### Data Protection
- Semua password di-hash dengan bcrypt
- SQL injection protection dengan prepared statements
- Session management yang aman

## Best Practices

### For Master Users
1. Buat kategori yang jelas dan spesifik
2. Assign PIC yang kompeten untuk setiap kategori
3. Monitor aktivitas staff secara regular
4. Backup data secara berkala

### For Staff Users
1. Input data produk dengan teliti
2. Check expiry date secara regular
3. Follow SOP untuk penarikan produk expired
4. Update profile jika ada perubahan

### System Maintenance
1. Monitor disk space untuk database growth
2. Update password secara berkala
3. Review user permissions quarterly
4. Test backup and recovery procedures

## Support

### Debug Tools
- `simple_debug.php` - Test koneksi dan query database
- `test_categories.php` - Test kategori management
- `categories_working.php` - Versi kategori yang working

### Emergency Access
Jika semua error, gunakan versi simple:
- Dashboard: `dashboard_smart.php`
- Categories: `categories_simple.php`
- Profile: `profile_simple.php`

Workflow ini memastikan sistem master/staff berjalan dengan optimal dan aman.
