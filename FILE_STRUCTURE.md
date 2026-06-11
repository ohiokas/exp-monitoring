# File Structure - Product Management System

## 📁 Struktur Lengkap Aplikasi

```
brokeup/
│
├── 📁 config/                          # Konfigurasi aplikasi
│   ├── database.php                    # Koneksi database MySQL
│   └── session.php                     # Manajemen session & autentikasi
│
├── 📁 includes/                        # Template components
│   ├── header.php                      # Header template (navbar)
│   └── footer.php                      # Footer template (scripts)
│
├── 📁 pages/                           # Halaman aplikasi
│   │
│   ├── 📁 api/                         # API endpoints
│   │   ├── get_product.php             # Get product by barcode
│   │   ├── add_stock.php               # Add new stock
│   │   ├── update_stock.php            # Update stock
│   │   ├── delete_stock.php            # Delete stock
│   │   └── process_penarikan.php       # Process withdrawal
│   │
│   ├── dashboard.php                   # Dashboard utama
│   ├── scan_product.php                # Scan barcode produk
│   ├── add_product.php                 # Tambah produk manual
│   ├── upload_csv.php                  # Upload file CSV
│   ├── list_product.php                # List semua produk
│   ├── view_product.php                # Detail produk
│   ├── edit_product.php                # Edit produk
│   ├── delete_product.php              # Hapus produk
│   ├── add_stock_direct.php            # Tambah stock langsung
│   ├── edit_stock.php                  # Edit stock
│   ├── delete_stock_direct.php         # Hapus stock langsung
│   ├── near_exp.php                    # Produk near expired
│   ├── penarikan.php                   # Penarikan produk
│   ├── riwayat.php                     # Riwayat penarikan
│   └── profile.php                     # Profile user
│
├── 📁 assets/                          # Static files
│   │
│   ├── 📁 css/                         # Stylesheets
│   │   └── style.css                   # Custom CSS
│   │
│   ├── 📁 js/                          # JavaScript files
│   │   └── main.js                     # Custom JavaScript
│   │
│   └── sample.csv                      # Sample CSV file
│
├── 📁 uploads/                         # Upload directory
│   ├── .htaccess                       # Security rules
│   └── index.php                       # Prevent direct access
│
├── 📄 index.php                        # Entry point (redirect)
├── 📄 login.php                        # Halaman login
├── 📄 register.php                     # Halaman registrasi
├── 📄 logout.php                       # Logout handler
│
├── 📄 database.sql                     # Database schema + sample data
│
├── 📄 .htaccess                        # Apache configuration
├── 📄 .gitignore                       # Git ignore rules
│
├── 📄 README.md                        # Dokumentasi utama
├── 📄 INSTALLATION.md                  # Panduan instalasi
├── 📄 USER_GUIDE.md                    # Panduan penggunaan
├── 📄 QUICKSTART.md                    # Quick start guide
├── 📄 CHANGELOG.md                     # History perubahan
├── 📄 FILE_STRUCTURE.md                # File ini
├── 📄 LICENSE                          # MIT License
│
└── 📄 info.php                         # System info (dev only)
```

---

## 📝 Deskripsi File

### 🔧 Config Files

| File | Deskripsi | Fungsi Utama |
|------|-----------|--------------|
| `config/database.php` | Konfigurasi database | Koneksi MySQL, fungsi getConnection() |
| `config/session.php` | Manajemen session | Login check, user data, logout |

### 🎨 Template Files

| File | Deskripsi | Fungsi Utama |
|------|-----------|--------------|
| `includes/header.php` | Header template | Navbar, menu, CSS links |
| `includes/footer.php` | Footer template | JavaScript libraries |

### 📱 Main Pages

| File | Deskripsi | Fitur |
|------|-----------|-------|
| `pages/dashboard.php` | Dashboard | Statistik, menu cards |
| `pages/scan_product.php` | Scan barcode | Camera, jsQR, product detail |
| `pages/add_product.php` | Tambah produk | Form input manual |
| `pages/upload_csv.php` | Upload CSV | Bulk import |
| `pages/list_product.php` | List produk | Table, search, pagination |
| `pages/view_product.php` | Detail produk | Product info, stocks |
| `pages/edit_product.php` | Edit produk | Update nama & type |
| `pages/near_exp.php` | Near expired | Filter, color coding |
| `pages/penarikan.php` | Penarikan | Scan, withdraw |
| `pages/riwayat.php` | Riwayat | History table |
| `pages/profile.php` | Profile | Edit user data |

### 🔌 API Endpoints

| File | Method | Deskripsi |
|------|--------|-----------|
| `api/get_product.php` | GET | Get product by barcode |
| `api/add_stock.php` | POST | Add new stock |
| `api/update_stock.php` | POST | Update stock |
| `api/delete_stock.php` | POST | Delete stock |
| `api/process_penarikan.php` | POST | Process withdrawal |

### 🎯 Static Assets

| File | Deskripsi | Teknologi |
|------|-----------|-----------|
| `assets/css/style.css` | Custom styles | CSS3, Flexbox, Grid |
| `assets/js/main.js` | Custom scripts | Vanilla JavaScript |
| `assets/sample.csv` | Sample data | CSV format |

### 🔐 Security Files

| File | Deskripsi | Fungsi |
|------|-----------|--------|
| `.htaccess` | Apache config | Security headers, permissions |
| `uploads/.htaccess` | Upload security | File type restrictions |
| `uploads/index.php` | Access blocker | Prevent direct access |

### 📚 Documentation

| File | Deskripsi | Target Audience |
|------|-----------|-----------------|
| `README.md` | Overview | Developer, User |
| `INSTALLATION.md` | Setup guide | Administrator |
| `USER_GUIDE.md` | Usage manual | End User |
| `QUICKSTART.md` | Quick start | New User |
| `CHANGELOG.md` | Version history | Developer |
| `FILE_STRUCTURE.md` | This file | Developer |
| `LICENSE` | MIT License | Legal |

### 🗄️ Database

| File | Deskripsi | Content |
|------|-----------|---------|
| `database.sql` | SQL schema | Tables, sample data |

---

## 📊 File Count Summary

- **Total Files**: 45+
- **PHP Files**: 28
- **CSS Files**: 1
- **JavaScript Files**: 1
- **Documentation**: 7
- **Config Files**: 5
- **Sample Data**: 2

---

## 🔍 File Dependencies

### Core Dependencies
```
index.php
  └── config/session.php
      └── config/database.php

login.php
  ├── config/database.php
  ├── config/session.php
  ├── includes/header.php
  └── includes/footer.php

register.php
  ├── config/database.php
  ├── config/session.php
  ├── includes/header.php
  └── includes/footer.php
```

### Page Dependencies
```
pages/*.php
  ├── config/database.php
  ├── config/session.php
  ├── includes/header.php
  └── includes/footer.php

pages/api/*.php
  ├── config/database.php
  └── config/session.php
```

### Asset Dependencies
```
includes/header.php
  ├── Bootstrap 5 CSS (CDN)
  ├── Bootstrap Icons (CDN)
  ├── SweetAlert2 CSS (CDN)
  └── assets/css/style.css

includes/footer.php
  ├── Bootstrap 5 JS (CDN)
  ├── SweetAlert2 JS (CDN)
  └── assets/js/main.js

pages/scan_product.php
  └── jsQR Library (CDN)

pages/penarikan.php
  └── jsQR Library (CDN)
```

---

## 🎯 File Purpose by Feature

### Authentication
- `login.php` - Login page
- `register.php` - Registration page
- `logout.php` - Logout handler
- `config/session.php` - Session management

### Product Management
- `pages/add_product.php` - Manual input
- `pages/upload_csv.php` - Bulk import
- `pages/list_product.php` - List & search
- `pages/view_product.php` - Detail view
- `pages/edit_product.php` - Edit product
- `pages/delete_product.php` - Delete product

### Stock Management
- `pages/scan_product.php` - Scan & view stocks
- `pages/add_stock_direct.php` - Add stock
- `pages/edit_stock.php` - Edit stock
- `pages/delete_stock_direct.php` - Delete stock
- `api/add_stock.php` - API add stock
- `api/update_stock.php` - API update stock
- `api/delete_stock.php` - API delete stock

### Expiration Tracking
- `pages/near_exp.php` - Near expiration list

### Withdrawal
- `pages/penarikan.php` - Withdrawal process
- `pages/riwayat.php` - Withdrawal history
- `api/process_penarikan.php` - API withdrawal

### User Management
- `pages/profile.php` - Profile & settings

---

## 🚀 Deployment Checklist

### Files to Keep
✅ All PHP files
✅ All CSS/JS files
✅ .htaccess files
✅ Documentation files
✅ Sample CSV

### Files to Remove/Modify
❌ `info.php` - Remove in production
⚠️ `config/database.php` - Update credentials
⚠️ `.htaccess` - Set display_errors Off
⚠️ `database.sql` - Remove sample data if needed

### Files to Protect
🔒 `config/` directory
🔒 `uploads/` directory
🔒 `.htaccess` files

---

## 📦 Backup Important Files

### Critical Files (Must Backup)
1. `config/database.php` - Database credentials
2. `uploads/*` - Uploaded files
3. Database dump - MySQL data

### Important Files (Should Backup)
1. All PHP files
2. Custom CSS/JS
3. Documentation

---

## 🔄 Update Workflow

When updating the application:

1. **Backup** current files
2. **Replace** old files with new ones
3. **Keep** config/database.php
4. **Keep** uploads/ directory
5. **Run** SQL migration if any
6. **Test** all features
7. **Clear** browser cache

---

**Last Updated**: 2024-10-25
**Version**: 1.0.0
