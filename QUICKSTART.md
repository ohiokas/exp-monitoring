# Quick Start Guide

Panduan cepat untuk mulai menggunakan Product Management System dalam 5 menit!

## 🚀 Setup Cepat (5 Menit)

### 1️⃣ Install XAMPP
- Download XAMPP dari https://www.apachefriends.org/
- Install dan jalankan Apache + MySQL

### 2️⃣ Copy Files
```
Copy folder 'brokeup' ke: C:\xampp\htdocs\
```

### 3️⃣ Import Database
1. Buka: http://localhost/phpmyadmin
2. Klik "New" → Nama: `product_management`
3. Klik tab "SQL"
4. Copy-paste isi file `database.sql`
5. Klik "Go"

### 4️⃣ Akses Aplikasi
```
http://localhost/brokeup
```

### 5️⃣ Login
```
NIK: 3201234567890001
Password: admin123
```

**🎉 Selesai! Aplikasi siap digunakan.**

---

## 📱 Fitur Utama (Quick Tour)

### 1. Dashboard
Lihat statistik dan akses cepat semua fitur

### 2. Scan Product
- Klik "Scan Product"
- Klik "Start Camera"
- Arahkan ke barcode
- Lihat detail produk

### 3. Tambah Product
- Klik "Tambah Product"
- Isi: Barcode, Nama, Type, Qty, Exp Date
- Klik "Simpan"

### 4. Upload CSV
- Klik "Upload CSV"
- Download sample CSV
- Edit sesuai data Anda
- Upload file

### 5. List Product
- Lihat semua produk
- Search by barcode/nama
- Edit/Delete produk

### 6. Near Exp
- Lihat produk mendekati expired
- Color coding: Kuning/Oranye/Merah

### 7. Penarikan
- Scan barcode produk expired
- Pilih stock yang ditarik
- Konfirmasi penarikan

### 8. Riwayat
- Lihat history penarikan
- Track siapa yang tarik

### 9. Profile
- Edit nama
- Ganti password

---

## 🎯 Use Case Umum

### Scenario 1: Tambah Produk Baru
```
1. Scan Product → Start Camera
2. Scan barcode produk
3. Jika belum terdaftar → Tambah Product
4. Isi form → Simpan
```

### Scenario 2: Update Stock
```
1. Scan Product → Start Camera
2. Scan barcode produk yang sudah ada
3. Klik "Tambah Qty & Exp"
4. Isi qty dan exp date baru → Simpan
```

### Scenario 3: Cek Produk Near Exp
```
1. Klik "Near Exp"
2. Lihat produk dengan status merah/oranye
3. Prioritaskan untuk dijual/ditarik
```

### Scenario 4: Tarik Produk Expired
```
1. Klik "Penarikan"
2. Scan barcode produk expired
3. Pilih stock → Klik "Tarik"
4. Isi jumlah → Konfirmasi
```

### Scenario 5: Import Bulk Data
```
1. Klik "Upload CSV"
2. Download sample CSV
3. Edit dengan data Anda (Excel/Google Sheets)
4. Save as CSV → Upload
```

---

## 💡 Tips Cepat

### Barcode Scanning
- ✅ Gunakan pencahayaan yang baik
- ✅ Jarak 10-20cm dari barcode
- ✅ Tunggu kamera fokus
- ❌ Jangan goyang-goyang

### CSV Import
- ✅ Format: `Barcode,Nama,Type,Qty,Tanggal_Exp`
- ✅ Type: `local` atau `import` (huruf kecil)
- ✅ Date: `YYYY-MM-DD` (2024-12-31)
- ❌ Jangan ada baris kosong

### Manajemen Stock
- ✅ Cek "Near Exp" setiap hari
- ✅ FIFO: First In First Out
- ✅ Update stock secara real-time
- ✅ Backup data berkala

---

## 🔧 Troubleshooting Cepat

### Kamera Tidak Berfungsi?
```
1. Refresh halaman (F5)
2. Klik ikon kamera di address bar → Allow
3. Gunakan Chrome/Edge
4. Pastikan tidak ada app lain yang pakai kamera
```

### Database Error?
```
1. Cek MySQL di XAMPP running (lampu hijau)
2. Cek database 'product_management' sudah dibuat
3. Re-import database.sql
```

### Login Gagal?
```
1. Pastikan sudah register dulu
2. NIK harus 16 digit
3. Cek Caps Lock
4. Reset password jika lupa
```

### CSV Upload Gagal?
```
1. Cek format file: .csv
2. Cek kolom sesuai format
3. Cek size file < 10MB
4. Coba upload batch kecil dulu
```

---

## 📚 Dokumentasi Lengkap

- **README.md** - Overview aplikasi
- **INSTALLATION.md** - Panduan instalasi detail
- **USER_GUIDE.md** - Panduan penggunaan lengkap
- **CHANGELOG.md** - History perubahan

---

## 🎓 Video Tutorial (Coming Soon)

- [ ] Setup & Installation
- [ ] Basic Usage
- [ ] Barcode Scanning
- [ ] CSV Import
- [ ] Product Management

---

## 📞 Butuh Bantuan?

1. Baca USER_GUIDE.md untuk panduan detail
2. Cek INSTALLATION.md untuk masalah setup
3. Lihat info.php untuk system check
4. Hubungi administrator

---

## ⚡ Shortcut Keyboard

- **F5** - Refresh halaman
- **Ctrl + F** - Search
- **Esc** - Close modal
- **Tab** - Navigate form

---

**Selamat menggunakan! 🎉**

Mulai dengan scan produk pertama Anda sekarang!
