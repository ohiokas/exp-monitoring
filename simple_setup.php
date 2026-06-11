<?php
/**
 * Simple Database Check and Setup
 */

echo "<h2>Database Check & Setup</h2>";
echo "<style>body{font-family:Arial;margin:20px;}.success{color:green;}.error{color:red;}.info{color:blue;}</style>";

// Test database connection
try {
    $conn = new mysqli('localhost', 'root', '', 'product_management');
    echo "<p class='success'>✓ Connected to database 'product_management'</p>";
} catch (Exception $e) {
    echo "<p class='error'>✗ Cannot connect to database: " . $e->getMessage() . "</p>";
    echo "<p class='info'>Trying to create database...</p>";
    
    // Create database first
    $conn = new mysqli('localhost', 'root', '', '');
    $sql = "CREATE DATABASE IF NOT EXISTS product_management";
    if ($conn->query($sql)) {
        echo "<p class='success'>✓ Database 'product_management' created</p>";
        $conn->select_db('product_management');
    } else {
        echo "<p class='error'>✗ Cannot create database: " . $conn->error . "</p>";
        die("Please create database manually in phpMyAdmin");
    }
}

// Check if users table exists
$checkTable = $conn->query("SHOW TABLES LIKE 'users'");
if ($checkTable->num_rows == 0) {
    echo "<p class='info'>Creating users table...</p>";
    
    $sql = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(255) NOT NULL,
        nik VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('master', 'staff') DEFAULT 'staff',
        is_pic BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($sql)) {
        echo "<p class='success'>✓ Users table created</p>";
    } else {
        echo "<p class='error'>✗ Error creating users table: " . $conn->error . "</p>";
    }
} else {
    echo "<p class='success'>✓ Users table exists</p>";
}

// Check if role column exists
$checkRole = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
if ($checkRole->num_rows == 0) {
    echo "<p class='info'>Adding role column...</p>";
    $sql = "ALTER TABLE users ADD COLUMN role ENUM('master', 'staff') DEFAULT 'staff' AFTER nik";
    if ($conn->query($sql)) {
        echo "<p class='success'>✓ Role column added</p>";
    } else {
        echo "<p class='error'>✗ Error adding role column: " . $conn->error . "</p>";
    }
} else {
    echo "<p class='success'>✓ Role column exists</p>";
}

// Check if is_pic column exists
$checkPic = $conn->query("SHOW COLUMNS FROM users LIKE 'is_pic'");
if ($checkPic->num_rows == 0) {
    echo "<p class='info'>Adding is_pic column...</p>";
    $sql = "ALTER TABLE users ADD COLUMN is_pic BOOLEAN DEFAULT FALSE AFTER role";
    if ($conn->query($sql)) {
        echo "<p class='success'>✓ is_pic column added</p>";
    } else {
        echo "<p class='error'>✗ Error adding is_pic column: " . $conn->error . "</p>";
    }
} else {
    echo "<p class='success'>✓ is_pic column exists</p>";
}

// Create basic tables if they don't exist
$tables = [
    "products" => "
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            barcode VARCHAR(100) NOT NULL,
            nama VARCHAR(255) NOT NULL,
            type ENUM('local', 'import') NOT NULL,
            kategori_id INT,
            pic_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "product_stock" => "
        CREATE TABLE IF NOT EXISTS product_stock (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NOT NULL,
            barcode VARCHAR(100) NOT NULL,
            qty INT NOT NULL DEFAULT 0,
            tanggal_exp DATE NOT NULL,
            created_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "categories" => "
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(255) NOT NULL,
            deskripsi TEXT,
            created_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    
    "pic" => "
        CREATE TABLE IF NOT EXISTS pic (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            kategori_id INT,
            is_active BOOLEAN DEFAULT TRUE,
            assigned_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
];

foreach ($tables as $tableName => $sql) {
    $checkTable = $conn->query("SHOW TABLES LIKE '$tableName'");
    if ($checkTable->num_rows == 0) {
        echo "<p class='info'>Creating $tableName table...</p>";
        if ($conn->query($sql)) {
            echo "<p class='success'>✓ $tableName table created</p>";
        } else {
            echo "<p class='error'>✗ Error creating $tableName table: " . $conn->error . "</p>";
        }
    } else {
        echo "<p class='success'>✓ $tableName table exists</p>";
    }
}

// Insert default admin if no users exist
$checkUsers = $conn->query("SELECT COUNT(*) as count FROM users");
$userCount = $checkUsers->fetch_assoc()['count'];

if ($userCount == 0) {
    echo "<p class='info'>Inserting default admin user...</p>";
    $sql = "INSERT INTO users (nama, nik, password, role, is_pic) VALUES (?, ?, ?, 'staff', FALSE)";
    $stmt = $conn->prepare($sql);
    $nama = 'Administrator';
    $nik = '3201234567890001';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt->bind_param("sss", $nama, $nik, $password);
    
    if ($stmt->execute()) {
        echo "<p class='success'>✓ Default admin user created</p>";
        echo "<p><strong>Login:</strong><br>";
        echo "NIK: 3201234567890001<br>";
        echo "Password: admin123</p>";
    } else {
        echo "<p class='error'>✗ Error creating admin user: " . $stmt->error . "</p>";
    }
} else {
    echo "<p class='success'>✓ Users exist ($userCount users)</p>";
}

// Insert default categories
$checkCategories = $conn->query("SELECT COUNT(*) as count FROM categories");
$categoryCount = $checkCategories->fetch_assoc()['count'];

if ($categoryCount == 0) {
    echo "<p class='info'>Inserting default categories...</p>";
    $categories = [
        ['Makanan', 'Produk makanan kering dan basah'],
        ['Minuman', 'Produk minuman dalam kemasan'],
        ['Obat-obatan', 'Produk obat dan suplemen kesehatan'],
        ['Kosmetik', 'Produk perawatan kulit dan kecantikan'],
        ['Lainnya', 'Kategori produk lainnya']
    ];
    
    foreach ($categories as $category) {
        $sql = "INSERT INTO categories (nama, deskripsi, created_by) VALUES (?, ?, 1)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $category[0], $category[1]);
        $stmt->execute();
    }
    echo "<p class='success'>✓ Default categories created</p>";
} else {
    echo "<p class='success'>✓ Categories exist ($categoryCount categories)</p>";
}

echo "<h3>Setup Complete!</h3>";
echo "<p class='success'>Database is ready for use.</p>";
echo "<p><a href='register_master.php'>Register Master User</a> | <a href='login.php'>Login</a></p>";

// Show current status
echo "<h3>Current Status:</h3>";
$showTables = $conn->query("SHOW TABLES");
while ($table = $showTables->fetch_array()) {
    $tableName = $table[0];
    $count = $conn->query("SELECT COUNT(*) as count FROM $tableName")->fetch_assoc()['count'];
    echo "<p><strong>$tableName:</strong> $count records</p>";
}

$conn->close();
?>
