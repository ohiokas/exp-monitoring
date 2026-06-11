# Changelog

All notable changes to Product Management System will be documented in this file.

## [1.0.1] - 2024-10-25

### Added
- ✅ Manual barcode input feature on Scan Product page
- ✅ Manual barcode input feature on Penarikan (Withdrawal) page
- ✅ Alternative input method when camera is not available or barcode is difficult to scan

### Improved
- Better user experience with dual input options (camera scan + manual input)
- More flexible barcode entry methods

## [1.0.0] - 2024-10-25

### Added
- ✅ User authentication system (Register & Login)
- ✅ Password encryption using PHP password_hash
- ✅ Session management and access protection
- ✅ Dashboard with statistics and quick access menu
- ✅ Barcode scanning using device camera (jsQR library)
- ✅ Product management (Add, Edit, Delete, View)
- ✅ Multiple stock per product with different expiration dates
- ✅ CSV bulk import for products
- ✅ Product list with search and pagination
- ✅ Near expiration filter with color coding
  - Local: Yellow (H-3 months), Orange (H-2 months), Red (H-1 month)
  - Import: Red (H-1 month)
- ✅ Product withdrawal system with barcode scanning
- ✅ Withdrawal history with timestamp and user tracking
- ✅ User profile management (Edit name and password)
- ✅ Responsive design using Bootstrap 5
- ✅ SweetAlert2 for user-friendly notifications
- ✅ Security features (.htaccess, SQL injection protection, XSS protection)
- ✅ Complete documentation (README, INSTALLATION, USER_GUIDE)

### Database Schema
- `users` table - User authentication
- `products` table - Product master data
- `product_stock` table - Stock with expiration dates
- `penarikan` table - Withdrawal history

### Features by Module

**Authentication:**
- Register with NIK validation (16 digits, unique)
- Login with NIK and password
- Secure password hashing
- Session-based authentication
- Logout functionality

**Dashboard:**
- Total products count
- Total stock quantity
- Near expiration count
- Total withdrawals count
- Quick access menu cards

**Product Management:**
- Add product manually
- Upload CSV bulk import
- View product details
- Edit product (name and type only)
- Delete product (cascade delete stocks)
- Add multiple stocks per product
- Edit stock (qty and expiration date)
- Delete stock

**Barcode Scanning:**
- Camera access for barcode scanning
- Real-time barcode detection
- Product detail display after scan
- Stock management from scan interface

**Near Expiration:**
- Automatic filtering (within 3 months)
- Color-coded status based on product type
- Days left calculation
- Sorted by nearest expiration

**Withdrawal:**
- Scan barcode to withdraw
- Select stock to withdraw
- Partial or full withdrawal
- Automatic stock update
- History recording with user info

**Profile:**
- View user information
- Edit name
- Change password with old password verification
- NIK is read-only

### Technical Stack
- **Backend:** PHP 7.4+ (Native, no framework)
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **CSS Framework:** Bootstrap 5.3.0
- **Icons:** Bootstrap Icons 1.10.0
- **Notifications:** SweetAlert2 11
- **Barcode:** jsQR 1.4.0

### Security Features
- Password hashing with bcrypt
- SQL injection protection (prepared statements)
- XSS protection (htmlspecialchars)
- Session hijacking prevention
- Directory browsing disabled
- Config files protected
- CSRF protection ready (for production)

### Browser Support
- Chrome/Edge ✅ (Recommended)
- Firefox ✅
- Safari ✅
- Opera ✅

### Known Limitations
- Camera access requires HTTPS in production
- Barcode scanning requires good lighting
- CSV import limited to 10MB file size
- Pagination shows 10-15 items per page

### Sample Data Included
- 1 Admin user (NIK: 3201234567890001, Password: admin123)
- 8 Sample products (Indomie, Coca Cola, Sprite, Fanta)
- 11 Sample stocks with various expiration dates

---

## Future Enhancements (Planned)

### Version 1.1.0 (Planned)
- [ ] Export data to Excel/PDF
- [ ] Advanced reporting and analytics
- [ ] Email notifications for near expiration
- [ ] Multi-user roles (Admin, Staff, Viewer)
- [ ] Product categories
- [ ] Barcode printing feature
- [ ] API endpoints for mobile app
- [ ] Dark mode theme

### Version 1.2.0 (Planned)
- [ ] Stock movement tracking
- [ ] Supplier management
- [ ] Purchase order system
- [ ] Low stock alerts
- [ ] Batch number tracking
- [ ] Product images upload
- [ ] Advanced search filters
- [ ] Data visualization (charts)

---

## Bug Fixes

### Version 1.0.0
- No bugs reported yet (initial release)

---

## Upgrade Guide

### From 1.0.0 to Future Versions
Instructions will be provided when new versions are released.

---

## Contributors

- Initial Development: Product Management Team
- Testing: QA Team
- Documentation: Technical Writing Team

---

## Support

For issues, questions, or contributions:
- Check documentation in README.md
- Review USER_GUIDE.md for usage instructions
- Check INSTALLATION.md for setup help

---

**Note:** This is the initial release. Please report any bugs or suggestions for improvement.
