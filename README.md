# Product Management System

Aplikasi manajemen produk berbasis barcode dengan sistem tracking tanggal kedaluwarsa.

## Fitur Utama

- **Register & Login** - Sistem autentikasi dengan NIK dan password terenkripsi
- **Dashboard** - Overview statistik produk dan akses cepat ke semua fitur
- **Scan Product** - Scan barcode menggunakan kamera device untuk melihat detail produk
- **Upload CSV** - Import data produk secara bulk dari file CSV
- **Tambah Product** - Input produk manual dengan barcode, nama, type, qty, dan tanggal exp
- **List Product** - Daftar semua produk dengan pencarian dan pagination
- **Product Near Exp** - Filter produk mendekati expired dengan color coding
- **Penarikan** - Scan dan tarik produk expired dari inventory
- **Riwayat** - History penarikan produk
- **Profile** - Edit nama dan password user

## Teknologi

- PHP Native (tanpa framework)
- MySQL Database
- Bootstrap 5
- JavaScript (Vanilla)
- jsQR Library (untuk barcode scanning)
- SweetAlert2 (untuk notifikasi)

## Instalasi

1. **Copy folder ke XAMPP**
   ```
   Copy folder 'brokeup' ke C:\xampp\htdocs\
   ```

2. **Import Database**
   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Buat database baru atau import file `database.sql`
   - Database akan otomatis membuat tabel: users, products, product_stock, penarikan

3. **Konfigurasi Database**
   - Edit file `config/database.php` jika perlu mengubah kredensial database
   - Default: host=localhost, user=root, password=kosong, database=product_management

4. **Akses Aplikasi**
   ```
   http://localhost/brokeup
   ```

5. **Register User Pertama**
   - Klik "Daftar di sini" pada halaman login
   - Isi form registrasi dengan NIK 16 digit

## Struktur Folder

```
brokeup/
├── config/
│   ├── database.php      # Konfigurasi koneksi database
│   └── session.php       # Manajemen session dan autentikasi
├── includes/
│   ├── header.php        # Header template
│   └── footer.php        # Footer template
├── pages/
│   ├── api/              # API endpoints
│   ├── dashboard.php     # Halaman dashboard
│   ├── scan_product.php  # Scan barcode produk
│   ├── add_product.php   # Tambah produk manual
│   ├── upload_csv.php    # Upload file CSV
│   ├── list_product.php  # Daftar semua produk
│   ├── view_product.php  # Detail produk
│   ├── edit_product.php  # Edit produk
│   ├── near_exp.php      # Produk near expired
│   ├── penarikan.php     # Penarikan produk
│   ├── riwayat.php       # Riwayat penarikan
│   └── profile.php       # Profile user
├── assets/
│   ├── css/
│   │   └── style.css     # Custom CSS
│   ├── js/
│   │   └── main.js       # Custom JavaScript
│   └── sample.csv        # Sample file CSV
├── uploads/              # Folder untuk upload file
├── index.php             # Entry point
├── login.php             # Halaman login
├── register.php          # Halaman registrasi
├── logout.php            # Logout handler
├── database.sql          # SQL schema
└── README.md             # Dokumentasi
```

## Format CSV

File CSV harus memiliki header dan kolom berikut:

```csv
Barcode,Nama,Type,Qty,Tanggal_Exp
8992761111111,Indomie Goreng,local,100,2024-12-31
8711200444444,Coca Cola,import,200,2025-03-20
```

**Kolom:**
- Barcode: Kode barcode produk
- Nama: Nama produk
- Type: local atau import
- Qty: Jumlah quantity (angka)
- Tanggal_Exp: Format YYYY-MM-DD

## Status Color Coding (Near Exp)

**Local Product:**
- 🟡 Kuning: H-3 Bulan (61-90 hari)
- 🟠 Oranye: H-2 Bulan (31-60 hari)
- 🔴 Merah: H-1 Bulan (≤30 hari)

**Import Product:**
- 🔴 Merah: H-1 Bulan (≤30 hari)

## Catatan Penting

1. **Barcode Scanning** memerlukan akses kamera device
2. **HTTPS** diperlukan untuk akses kamera di production
3. Setiap produk bisa memiliki multiple stock dengan tanggal expired berbeda
4. Edit produk hanya bisa mengubah nama dan type, barcode tidak bisa diubah
5. Edit stock hanya bisa mengubah qty dan tanggal expired
6. Penarikan produk akan mengurangi atau menghapus stock sesuai qty yang ditarik

## Browser Support

- Chrome/Edge (Recommended)
- Firefox
- Safari
- Opera

Pastikan browser mendukung:
- getUserMedia API (untuk kamera)
- ES6 JavaScript
- CSS Grid & Flexbox

## Keamanan

- Password di-hash menggunakan `password_hash()` PHP
- Session-based authentication
- SQL injection protection dengan prepared statements
- XSS protection dengan `htmlspecialchars()`
- CSRF protection (recommended untuk production)

## Troubleshooting

**Kamera tidak bisa diakses:**
- Pastikan browser memiliki permission untuk akses kamera
- Gunakan HTTPS untuk production
- Periksa apakah kamera tidak digunakan aplikasi lain

**Database connection error:**
- Periksa XAMPP MySQL sudah running
- Cek kredensial di `config/database.php`
- Pastikan database sudah dibuat

**File CSV tidak bisa diupload:**
- Periksa format file harus .csv
- Pastikan kolom sesuai format yang ditentukan
- Cek permission folder uploads/

## Support

Untuk pertanyaan atau issue, silakan hubungi developer.

---
Developed with ❤️ using PHP Native
