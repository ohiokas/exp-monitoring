
-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    nik VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barcode VARCHAR(100) NOT NULL,
    nama VARCHAR(255) NOT NULL,
    type ENUM('local', 'import') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_barcode (barcode),
    INDEX idx_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Product stock table (untuk menampung multiple exp date per product)
CREATE TABLE IF NOT EXISTS product_stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    barcode VARCHAR(100) NOT NULL,
    qty INT NOT NULL DEFAULT 0,
    tanggal_exp DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_barcode (barcode),
    INDEX idx_exp (tanggal_exp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Penarikan table
CREATE TABLE IF NOT EXISTS penarikan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barcode VARCHAR(100) NOT NULL,
    nama VARCHAR(255) NOT NULL,
    type ENUM('local', 'import') NOT NULL,
    qty INT NOT NULL,
    tanggal_exp DATE NOT NULL,
    tanggal_penarikan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_barcode (barcode),
    INDEX idx_tanggal (tanggal_penarikan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample user (password: admin123)
-- NIK: 3201234567890001
-- Password: admin123
INSERT INTO users (nama, nik, password) VALUES 
('Administrator', '3201234567890001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample products
INSERT INTO products (barcode, nama, type) VALUES
('8992761111111', 'Indomie Goreng', 'local'),
('8992761222222', 'Indomie Soto', 'local'),
('8992761333333', 'Mie Sedaap Goreng', 'local'),
('8711200444444', 'Coca Cola 330ml', 'import'),
('8711200555555', 'Sprite 330ml', 'import'),
('8992761666666', 'Indomie Ayam Bawang', 'local'),
('8992761777777', 'Indomie Kari Ayam', 'local'),
('8711200888888', 'Fanta Orange', 'import');

-- Insert sample stock
INSERT INTO product_stock (product_id, barcode, qty, tanggal_exp) VALUES
(1, '8992761111111', 100, '2024-12-31'),
(1, '8992761111111', 150, '2025-01-15'),
(2, '8992761222222', 80, '2024-11-30'),
(2, '8992761222222', 120, '2025-02-28'),
(3, '8992761333333', 90, '2024-12-15'),
(4, '8711200444444', 200, '2025-03-20'),
(4, '8711200444444', 180, '2025-04-10'),
(5, '8711200555555', 150, '2025-02-28'),
(6, '8992761666666', 110, '2024-11-25'),
(7, '8992761777777', 95, '2025-01-20'),
(8, '8711200888888', 170, '2025-03-15');
