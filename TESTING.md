# Testing Guide - Product Management System

Panduan lengkap untuk testing semua fitur aplikasi.

---

## 🧪 Pre-Testing Checklist

### Environment Setup
- ✅ XAMPP Apache running
- ✅ XAMPP MySQL running
- ✅ Database `product_management` created
- ✅ Tables imported from `database.sql`
- ✅ Browser: Chrome/Edge (recommended)
- ✅ Camera device available (for scanning)

### Access URLs
- Application: `http://localhost/brokeup`
- phpMyAdmin: `http://localhost/phpmyadmin`
- System Info: `http://localhost/brokeup/info.php`

---

## 🔐 Test 1: Authentication

### 1.1 Register New User

**Steps:**
1. Open `http://localhost/brokeup`
2. Click "Daftar di sini"
3. Fill form:
   - Nama: `Test User`
   - NIK: `3201234567890002`
   - Password: `test123`
   - Konfirmasi: `test123`
4. Click "Daftar"

**Expected Result:**
- ✅ Success message appears
- ✅ Redirect to login page after 2 seconds
- ✅ User saved in database

**Validation:**
- ❌ Empty fields → Error message
- ❌ NIK not 16 digits → Validation error
- ❌ Password mismatch → Error message
- ❌ Duplicate NIK → Error message

### 1.2 Login

**Steps:**
1. Open `http://localhost/brokeup/login.php`
2. Enter NIK: `3201234567890001`
3. Enter Password: `admin123`
4. Click "Login"

**Expected Result:**
- ✅ Redirect to dashboard
- ✅ Session created
- ✅ Navbar shows username

**Validation:**
- ❌ Wrong NIK → Error message
- ❌ Wrong password → Error message
- ❌ Empty fields → Validation error

### 1.3 Logout

**Steps:**
1. Click username dropdown in navbar
2. Click "Logout"

**Expected Result:**
- ✅ Session destroyed
- ✅ Redirect to login page
- ✅ Cannot access protected pages

---

## 📊 Test 2: Dashboard

### 2.1 View Statistics

**Steps:**
1. Login and view dashboard

**Expected Result:**
- ✅ Total Produk shows correct count
- ✅ Total Stok shows sum of all quantities
- ✅ Near Expired shows products within 3 months
- ✅ Total Penarikan shows withdrawal count

### 2.2 Quick Access Menu

**Steps:**
1. Click each menu card

**Expected Result:**
- ✅ Each card redirects to correct page
- ✅ All links working
- ✅ Icons displayed correctly

---

## 📦 Test 3: Product Management

### 3.1 Add Product Manually

**Steps:**
1. Click "Tambah Product"
2. Fill form:
   - Barcode: `TEST123456789`
   - Nama: `Test Product`
   - Type: `local`
   - Qty: `100`
   - Tanggal Exp: `2025-12-31`
3. Click "Simpan Produk"

**Expected Result:**
- ✅ Success message
- ✅ Product saved in database
- ✅ Stock created with correct data

**Validation:**
- ❌ Empty fields → Error message
- ❌ Invalid date → Validation error

### 3.2 Add Same Product (Different Exp)

**Steps:**
1. Add product with same barcode `TEST123456789`
2. Different exp date: `2026-06-30`
3. Qty: `50`

**Expected Result:**
- ✅ New stock added to existing product
- ✅ Product not duplicated
- ✅ Total qty = 150

### 3.3 Upload CSV

**Steps:**
1. Click "Upload CSV"
2. Download sample CSV
3. Edit sample CSV (add 2-3 products)
4. Upload file

**Expected Result:**
- ✅ Success message with import count
- ✅ Products saved in database
- ✅ Stocks created correctly

**Validation:**
- ❌ Wrong file type → Error message
- ❌ Invalid CSV format → Skip invalid rows
- ❌ Empty file → Error message

### 3.4 List Products

**Steps:**
1. Click "List Product"
2. View table

**Expected Result:**
- ✅ All products displayed
- ✅ Pagination works (if > 10 products)
- ✅ Total qty calculated correctly
- ✅ Nearest exp date shown

### 3.5 Search Product

**Steps:**
1. In List Product page
2. Enter search term (barcode or name)
3. Click "Cari"

**Expected Result:**
- ✅ Filtered results shown
- ✅ Search term highlighted
- ✅ "Reset" button appears
- ✅ Pagination adjusted

### 3.6 View Product Detail

**Steps:**
1. In List Product, click "👁️" icon
2. View detail page

**Expected Result:**
- ✅ Product info displayed
- ✅ All stocks listed
- ✅ Edit/Delete buttons available
- ✅ Add stock button available

### 3.7 Edit Product

**Steps:**
1. In product detail, click "Edit Produk"
2. Change nama to `Test Product Updated`
3. Change type to `import`
4. Click "Update Produk"

**Expected Result:**
- ✅ Success message
- ✅ Product updated in database
- ✅ Barcode unchanged (read-only)

### 3.8 Add Stock to Product

**Steps:**
1. In product detail, click "Tambah Stock"
2. Fill qty: `75`
3. Fill exp date: `2025-09-15`
4. Click "Simpan Stock"

**Expected Result:**
- ✅ New stock added
- ✅ Total qty increased
- ✅ Stock listed in detail page

### 3.9 Edit Stock

**Steps:**
1. In product detail, click "Edit" on a stock
2. Change qty to `80`
3. Change exp date
4. Click "Update Stock"

**Expected Result:**
- ✅ Stock updated
- ✅ Changes reflected immediately

### 3.10 Delete Stock

**Steps:**
1. In product detail, click "Hapus" on a stock
2. Confirm deletion

**Expected Result:**
- ✅ Confirmation dialog appears
- ✅ Stock deleted from database
- ✅ Total qty recalculated

### 3.11 Delete Product

**Steps:**
1. In List Product, click "🗑️" icon
2. Confirm deletion

**Expected Result:**
- ✅ Confirmation dialog appears
- ✅ Product deleted
- ✅ All stocks deleted (cascade)
- ✅ Removed from list

---

## 📷 Test 4: Barcode Scanning

### 4.1 Scan Product (Registered)

**Steps:**
1. Click "Scan Product"
2. Click "Start Camera"
3. Allow camera access
4. Scan barcode of registered product

**Expected Result:**
- ✅ Camera starts
- ✅ Barcode detected automatically
- ✅ Product detail displayed
- ✅ All stocks shown
- ✅ Camera stops after detection

### 4.2 Scan Product (Not Registered)

**Steps:**
1. Scan barcode not in database

**Expected Result:**
- ✅ Warning message: "Produk belum terdaftar"
- ✅ Barcode shown in message
- ✅ Option to scan again

### 4.3 Add Stock from Scan

**Steps:**
1. Scan registered product
2. Click "Tambah Qty & Exp"
3. Fill form and save

**Expected Result:**
- ✅ Modal opens
- ✅ Stock added successfully
- ✅ Product detail refreshed

### 4.4 Edit Stock from Scan

**Steps:**
1. Scan product
2. Click "Edit" on a stock
3. Update and save

**Expected Result:**
- ✅ Modal opens with current data
- ✅ Stock updated
- ✅ Changes reflected

### 4.5 Stop Camera

**Steps:**
1. Click "Stop Camera"

**Expected Result:**
- ✅ Camera stream stops
- ✅ "Start Camera" button appears
- ✅ No errors in console

---

## ⚠️ Test 5: Near Expiration

### 5.1 View Near Exp Products

**Steps:**
1. Click "Near Exp"
2. View table

**Expected Result:**
- ✅ Only products within 3 months shown
- ✅ Sorted by nearest exp date
- ✅ Days left calculated correctly

### 5.2 Color Coding (Local)

**Expected Result:**
- ✅ Yellow badge: 61-90 days left
- ✅ Orange badge: 31-60 days left
- ✅ Red badge: ≤30 days left

### 5.3 Color Coding (Import)

**Expected Result:**
- ✅ Red badge: ≤30 days left
- ✅ No yellow/orange for import

---

## 🔄 Test 6: Withdrawal

### 6.1 Scan for Withdrawal

**Steps:**
1. Click "Penarikan"
2. Start camera
3. Scan product barcode

**Expected Result:**
- ✅ Product detail shown
- ✅ All stocks listed
- ✅ "Tarik" button on each stock

### 6.2 Partial Withdrawal

**Steps:**
1. Click "Tarik" on stock with qty 100
2. Enter qty: `30`
3. Confirm

**Expected Result:**
- ✅ Confirmation modal shows
- ✅ Stock reduced to 70
- ✅ Withdrawal recorded
- ✅ Success message

### 6.3 Full Withdrawal

**Steps:**
1. Click "Tarik" on stock
2. Use default qty (all stock)
3. Confirm

**Expected Result:**
- ✅ Stock deleted completely
- ✅ Withdrawal recorded
- ✅ Product still exists (if has other stocks)

### 6.4 Withdrawal Validation

**Steps:**
1. Try to withdraw more than available

**Expected Result:**
- ❌ Error message
- ❌ Withdrawal not processed

---

## 📜 Test 7: History

### 7.1 View Withdrawal History

**Steps:**
1. Click "Riwayat"
2. View table

**Expected Result:**
- ✅ All withdrawals listed
- ✅ Newest first (DESC order)
- ✅ User name shown
- ✅ Timestamp displayed

### 7.2 Pagination

**Steps:**
1. If > 15 records, test pagination

**Expected Result:**
- ✅ 15 records per page
- ✅ Navigation works
- ✅ Page numbers correct

---

## 👤 Test 8: Profile

### 8.1 View Profile

**Steps:**
1. Click username → Profile

**Expected Result:**
- ✅ NIK displayed (read-only)
- ✅ Current name shown
- ✅ Password fields empty

### 8.2 Update Name

**Steps:**
1. Change name to `Updated Name`
2. Leave password fields empty
3. Click "Simpan Perubahan"

**Expected Result:**
- ✅ Success message
- ✅ Name updated in database
- ✅ Navbar shows new name

### 8.3 Change Password

**Steps:**
1. Fill password lama: `admin123`
2. Fill password baru: `newpass123`
3. Fill konfirmasi: `newpass123`
4. Click "Simpan Perubahan"

**Expected Result:**
- ✅ Success message
- ✅ Password updated
- ✅ Can login with new password

### 8.4 Password Validation

**Steps:**
1. Try wrong old password
2. Try mismatched new passwords
3. Try password < 6 chars

**Expected Result:**
- ❌ Error messages for each case
- ❌ Password not updated

---

## 🔒 Test 9: Security

### 9.1 Session Protection

**Steps:**
1. Logout
2. Try to access `pages/dashboard.php` directly

**Expected Result:**
- ✅ Redirect to login page
- ✅ Cannot access without login

### 9.2 SQL Injection

**Steps:**
1. Try login with: `' OR '1'='1`
2. Try search with: `'; DROP TABLE products; --`

**Expected Result:**
- ✅ No SQL injection
- ✅ Prepared statements protect

### 9.3 XSS Protection

**Steps:**
1. Add product with name: `<script>alert('XSS')</script>`

**Expected Result:**
- ✅ Script not executed
- ✅ Displayed as text (htmlspecialchars)

### 9.4 File Upload Security

**Steps:**
1. Try upload .php file as CSV
2. Try upload .exe file

**Expected Result:**
- ❌ Only .csv accepted
- ❌ Other files rejected

---

## 📱 Test 10: Responsive Design

### 10.1 Mobile View

**Steps:**
1. Open DevTools (F12)
2. Toggle device toolbar
3. Test on iPhone/Android sizes

**Expected Result:**
- ✅ Layout adapts to screen
- ✅ Navbar collapses to hamburger
- ✅ Tables scrollable
- ✅ Buttons accessible

### 10.2 Tablet View

**Steps:**
1. Test on iPad size (768px)

**Expected Result:**
- ✅ 2-column layout for cards
- ✅ Readable text
- ✅ Touch-friendly buttons

---

## 🌐 Test 11: Browser Compatibility

### 11.1 Chrome/Edge

**Expected Result:**
- ✅ All features work
- ✅ Camera access works
- ✅ No console errors

### 11.2 Firefox

**Expected Result:**
- ✅ All features work
- ✅ Camera access works
- ✅ Layout correct

### 11.3 Safari

**Expected Result:**
- ✅ All features work
- ✅ Camera access works (with HTTPS)
- ✅ Date picker works

---

## ⚡ Test 12: Performance

### 12.1 Page Load Time

**Expected Result:**
- ✅ Dashboard loads < 2 seconds
- ✅ List page loads < 3 seconds
- ✅ No timeout errors

### 12.2 Large Dataset

**Steps:**
1. Import CSV with 100+ products
2. Test list page
3. Test search

**Expected Result:**
- ✅ Pagination handles large data
- ✅ Search still fast
- ✅ No memory errors

### 12.3 Concurrent Users

**Steps:**
1. Open 2-3 browser windows
2. Login different users
3. Perform actions simultaneously

**Expected Result:**
- ✅ No session conflicts
- ✅ Data integrity maintained
- ✅ No race conditions

---

## 🐛 Bug Reporting Template

When you find a bug, report with:

```
**Bug Title**: [Short description]

**Steps to Reproduce**:
1. Step 1
2. Step 2
3. Step 3

**Expected Result**:
[What should happen]

**Actual Result**:
[What actually happened]

**Environment**:
- Browser: [Chrome 120]
- OS: [Windows 11]
- PHP Version: [7.4.33]

**Screenshots**:
[Attach if applicable]

**Console Errors**:
[Copy from browser console]
```

---

## ✅ Test Completion Checklist

- [ ] All authentication tests passed
- [ ] Dashboard displays correctly
- [ ] Product CRUD operations work
- [ ] CSV import successful
- [ ] Barcode scanning functional
- [ ] Near exp filter accurate
- [ ] Withdrawal process works
- [ ] History tracked correctly
- [ ] Profile updates work
- [ ] Security measures effective
- [ ] Responsive on mobile
- [ ] Cross-browser compatible
- [ ] Performance acceptable
- [ ] No critical bugs found

---

## 📊 Test Results Template

```
Test Date: [YYYY-MM-DD]
Tester: [Name]
Environment: [XAMPP 8.2.4, PHP 8.2.4, MySQL 8.0.31]

| Test Case | Status | Notes |
|-----------|--------|-------|
| Authentication | ✅ Pass | All scenarios work |
| Product Management | ✅ Pass | CRUD operations OK |
| Barcode Scanning | ⚠️ Warning | Needs good lighting |
| Near Expiration | ✅ Pass | Color coding correct |
| Withdrawal | ✅ Pass | Stock updates OK |
| History | ✅ Pass | All records shown |
| Profile | ✅ Pass | Updates work |
| Security | ✅ Pass | No vulnerabilities |
| Responsive | ✅ Pass | Mobile friendly |
| Performance | ✅ Pass | Fast load times |

Overall Status: ✅ READY FOR PRODUCTION
```

---

**Happy Testing! 🧪**

Report any issues found during testing.
