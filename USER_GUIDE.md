# Panduan Penggunaan Product Management System

## Daftar Isi

1. [Login & Register](#login--register)
2. [Dashboard](#dashboard)
3. [Scan Product](#scan-product)
4. [Tambah Product](#tambah-product)
5. [Upload CSV](#upload-csv)
6. [List Product](#list-product)
7. [Product Near Exp](#product-near-exp)
8. [Penarikan Produk](#penarikan-produk)
9. [Riwayat Penarikan](#riwayat-penarikan)
10. [Profile](#profile)

---

## Login & Register

### Register (Pendaftaran User Baru)

1. Buka aplikasi di browser: `http://localhost/brokeup`
2. Klik **"Daftar di sini"** pada halaman login
3. Isi form registrasi:
   - **Nama Lengkap**: Masukkan nama lengkap Anda
   - **NIK**: Masukkan NIK 16 digit (contoh: 3201234567890001)
   - **Password**: Minimal 6 karakter
   - **Konfirmasi Password**: Ulangi password yang sama
4. Klik tombol **"Daftar"**
5. Jika berhasil, Anda akan diarahkan ke halaman login

**Catatan:** NIK harus unik dan tidak boleh sama dengan user lain.

### Login

1. Masukkan **NIK** (16 digit)
2. Masukkan **Password**
3. Klik tombol **"Login"**
4. Jika berhasil, Anda akan masuk ke Dashboard

**Login Default (jika menggunakan sample data):**
- NIK: `3201234567890001`
- Password: `admin123`

---

## Dashboard

Dashboard adalah halaman utama yang menampilkan:

### Statistik
- **Total Produk**: Jumlah produk unik yang terdaftar
- **Total Stok**: Total quantity semua produk
- **Near Expired**: Jumlah produk yang mendekati expired
- **Total Penarikan**: Jumlah penarikan yang sudah dilakukan

### Menu Utama
Akses cepat ke semua fitur aplikasi dengan klik card menu.

---

## Scan Product

Fitur untuk scan barcode produk menggunakan kamera device.

### Cara Menggunakan:

1. Klik menu **"Scan Product"**
2. Klik tombol **"Start Camera"**
3. Izinkan browser mengakses kamera (jika diminta)
4. Arahkan kamera ke barcode produk
5. Sistem akan otomatis membaca barcode dan menampilkan detail produk

### Setelah Produk Terdeteksi:

**Jika produk sudah terdaftar:**
- Tampil detail produk (barcode, nama, type)
- Tampil daftar stock dengan qty dan tanggal expired
- Bisa **Tambah Qty & Exp** baru
- Bisa **Edit** stock yang ada
- Bisa **Hapus** stock

**Jika produk belum terdaftar:**
- Muncul notifikasi "Produk belum terdaftar"
- Anda perlu menambahkan produk terlebih dahulu

### Tambah Stock dari Scan:

1. Setelah produk terdeteksi, klik **"Tambah Qty & Exp"**
2. Isi form:
   - **Quantity**: Jumlah stock yang ditambahkan
   - **Tanggal Expired**: Pilih tanggal expired
3. Klik **"Simpan"**

### Edit Stock:

1. Klik tombol **"Edit"** pada stock yang ingin diubah
2. Ubah **Quantity** atau **Tanggal Expired**
3. Klik **"Update"**

---

## Tambah Product

Menambahkan produk baru secara manual.

### Langkah-langkah:

1. Klik menu **"Tambah Product"**
2. Isi form:
   - **Barcode**: Kode barcode produk (wajib)
   - **Nama Produk**: Nama produk (wajib)
   - **Type**: Pilih Local atau Import (wajib)
   - **Quantity**: Jumlah stock awal (wajib)
   - **Tanggal Expired**: Tanggal kedaluwarsa (wajib)
3. Klik **"Simpan Produk"**

**Catatan:**
- Jika barcode sudah ada, sistem akan menambahkan stock baru ke produk yang sama
- Satu produk bisa memiliki multiple stock dengan tanggal expired berbeda

---

## Upload CSV

Import data produk secara bulk menggunakan file CSV.

### Format CSV:

File CSV harus memiliki header dan 5 kolom:

```csv
Barcode,Nama,Type,Qty,Tanggal_Exp
8992761111111,Indomie Goreng,local,100,2024-12-31
8711200444444,Coca Cola,import,200,2025-03-20
```

**Kolom:**
1. **Barcode**: Kode barcode produk
2. **Nama**: Nama produk
3. **Type**: `local` atau `import` (huruf kecil)
4. **Qty**: Jumlah quantity (angka)
5. **Tanggal_Exp**: Format `YYYY-MM-DD`

### Cara Upload:

1. Klik menu **"Upload CSV"** di dashboard
2. Klik **"Download Sample CSV"** untuk contoh format (opsional)
3. Klik **"Pilih File CSV"**
4. Pilih file CSV dari komputer Anda
5. Klik **"Upload & Import"**
6. Tunggu proses import selesai
7. Sistem akan menampilkan jumlah produk yang berhasil diimport

**Tips:**
- Pastikan format file adalah `.csv`
- Gunakan Excel atau Google Sheets untuk membuat file CSV
- Save As → CSV (Comma delimited)

---

## List Product

Menampilkan daftar semua produk yang terdaftar.

### Fitur:

**1. Search (Pencarian)**
- Ketik barcode atau nama produk di search box
- Klik **"Cari"**
- Klik **"Reset"** untuk menampilkan semua produk

**2. Tabel Produk**
Menampilkan:
- No urut
- Barcode
- Nama produk
- Type (Local/Import)
- Total Qty (total semua stock)
- Nearest Exp (tanggal expired terdekat)
- Aksi (Lihat, Edit, Hapus)

**3. Aksi:**
- **👁️ Lihat**: Melihat detail lengkap produk dan semua stock
- **✏️ Edit**: Edit nama dan type produk
- **🗑️ Hapus**: Hapus produk (akan menghapus semua stock)

**4. Pagination**
- Menampilkan 10 produk per halaman
- Navigasi Previous/Next
- Jump ke halaman tertentu

### View Product (Detail):

Menampilkan:
- Informasi produk (barcode, nama, type)
- Daftar semua stock dengan qty dan tanggal expired
- Tombol untuk tambah stock baru
- Edit atau hapus stock individual

---

## Product Near Exp

Menampilkan produk yang mendekati tanggal kedaluwarsa.

### Status Color Coding:

**Local Product:**
- 🟡 **KUNING** (PERHATIAN): H-3 Bulan (61-90 hari)
- 🟠 **ORANYE** (PERINGATAN): H-2 Bulan (31-60 hari)
- 🔴 **MERAH** (KRITIS): H-1 Bulan (≤30 hari)

**Import Product:**
- 🔴 **MERAH** (KRITIS): H-1 Bulan (≤30 hari)

### Informasi yang Ditampilkan:

- Barcode
- Nama produk
- Type (Local/Import)
- Quantity
- Tanggal Expired
- Sisa Hari
- Status (dengan warna)

**Filter Otomatis:**
- Hanya menampilkan produk yang expired dalam 3 bulan ke depan
- Diurutkan berdasarkan tanggal expired terdekat

---

## Penarikan Produk

Fitur untuk menarik produk expired dari inventory.

### Cara Menggunakan:

1. Klik menu **"Penarikan"**
2. Klik **"Start Camera"**
3. Scan barcode produk yang akan ditarik
4. Sistem menampilkan detail produk dan daftar stock
5. Klik tombol **"Tarik"** pada stock yang ingin ditarik
6. Muncul form konfirmasi:
   - Menampilkan nama produk, exp date, stock tersedia
   - Masukkan **Jumlah yang Ditarik**
   - Default: semua stock
7. Klik **"Tarik Produk"**
8. Produk berhasil ditarik dan masuk ke riwayat

**Catatan:**
- Jika qty yang ditarik = stock tersedia, stock akan dihapus
- Jika qty yang ditarik < stock tersedia, stock akan dikurangi
- Penarikan akan tercatat di riwayat dengan timestamp

---

## Riwayat Penarikan

Menampilkan history semua penarikan produk.

### Informasi yang Ditampilkan:

- Tanggal & Waktu Penarikan
- Barcode
- Nama Produk
- Type (Local/Import)
- Qty yang Ditarik
- Tanggal Expired
- Nama Petugas (user yang melakukan penarikan)

### Fitur:

- **Pagination**: 15 riwayat per halaman
- **Urutan**: Terbaru di atas
- **Filter**: Menampilkan semua riwayat dari semua user

**Kegunaan:**
- Audit trail penarikan produk
- Monitoring siapa yang melakukan penarikan
- Tracking produk expired yang sudah ditarik

---

## Profile

Mengelola informasi akun user.

### Fitur:

**1. Informasi Akun**
- **NIK**: Tidak bisa diubah (read-only)
- **Nama Lengkap**: Bisa diubah

**2. Ubah Password**
- **Password Lama**: Masukkan password saat ini
- **Password Baru**: Minimal 6 karakter
- **Konfirmasi Password Baru**: Harus sama dengan password baru

### Cara Update Profile:

**Update Nama:**
1. Ubah nama di field "Nama Lengkap"
2. Klik **"Simpan Perubahan"**

**Update Password:**
1. Isi **Password Lama**
2. Isi **Password Baru** (minimal 6 karakter)
3. Isi **Konfirmasi Password Baru** (sama dengan password baru)
4. Klik **"Simpan Perubahan"**

**Catatan:**
- Jika hanya update nama, kosongkan field password
- Jika update password, semua field password harus diisi
- Password lama harus benar

---

## Tips & Best Practices

### Manajemen Stock:

1. **Scan Rutin**: Lakukan scan produk secara berkala untuk update stock
2. **FIFO**: Tarik produk dengan expired terdekat terlebih dahulu
3. **Monitoring**: Cek halaman "Near Exp" setiap hari
4. **Backup**: Export data secara berkala

### Barcode Scanning:

1. **Pencahayaan**: Pastikan area terang untuk hasil scan optimal
2. **Jarak**: Jaga jarak 10-20cm dari barcode
3. **Fokus**: Tunggu kamera fokus sebelum scan
4. **Alternatif**: Jika scan gagal, input manual via "Tambah Product"

### Upload CSV:

1. **Format**: Pastikan format sesuai contoh
2. **Validasi**: Cek data di Excel sebelum upload
3. **Backup**: Simpan file CSV sebagai backup
4. **Batch**: Upload dalam batch kecil untuk menghindari timeout

### Keamanan:

1. **Password**: Gunakan password yang kuat
2. **Logout**: Selalu logout setelah selesai
3. **Akses**: Jangan share kredensial login
4. **Update**: Update password secara berkala

---

## Troubleshooting

### Kamera Tidak Berfungsi:

1. Refresh halaman dan coba lagi
2. Cek permission browser untuk akses kamera
3. Pastikan kamera tidak digunakan aplikasi lain
4. Coba browser lain (Chrome recommended)

### Barcode Tidak Terbaca:

1. Pastikan barcode jelas dan tidak rusak
2. Tingkatkan pencahayaan
3. Coba scan dari jarak berbeda
4. Gunakan input manual jika tetap gagal

### Data Tidak Muncul:

1. Refresh halaman (F5)
2. Clear browser cache
3. Logout dan login kembali
4. Cek koneksi database

---

## Keyboard Shortcuts

- **F5**: Refresh halaman
- **Ctrl + F**: Search di halaman
- **Esc**: Close modal/popup
- **Tab**: Navigate antar field form

---

**Selamat menggunakan Product Management System!**

Untuk bantuan lebih lanjut, hubungi administrator sistem.
