<?php
/**
 * Database Setup Script for Master/Staff System
 * Run this script once to update database structure
 */

require_once 'config/database.php';

echo "<h2>Database Setup - Master/Staff System</h2>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: green; }
    .error { color: red; }
    .info { color: blue; }
    pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
</style>";

$conn = getConnection();

// Check if role column exists
$checkRole = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
if ($checkRole->num_rows == 0) {
    echo "<p class='info'>Adding role column to users table...</p>";
    $alterRole = "ALTER TABLE users ADD COLUMN role ENUM('master', 'staff') DEFAULT 'staff' AFTER nik";
    if ($conn->query($alterRole)) {
        echo "<p class='success'>✓ Role column added successfully</p>";
    } else {
        echo "<p class='error'>✗ Error adding role column: " . $conn->error . "</p>";
    }
} else {
    echo "<p class='success'>✓ Role column already exists</p>";
}

// Check if is_pic column exists
$checkPic = $conn->query("SHOW COLUMNS FROM users LIKE 'is_pic'");
if ($checkPic->num_rows == 0) {
    echo "<p class='info'>Adding is_pic column to users table...</p>";
    $alterPic = "ALTER TABLE users ADD COLUMN is_pic BOOLEAN DEFAULT FALSE AFTER role";
    if ($conn->query($alterPic)) {
        echo "<p class='success'>✓ is_pic column added successfully</p>";
    } else {
        echo "<p class='error'>✗ Error adding is_pic column: " . $conn->error . "</p>";
    }
} else {
    echo "<p class='success'>✓ is_pic column already exists</p>";
}

// Create categories table
echo "<p class='info'>Creating categories table...</p>";
$createCategories = "
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($createCategories)) {
    echo "<p class='success'>✓ Categories table created successfully</p>";
} else {
    echo "<p class='error'>✗ Error creating categories table: " . $conn->error . "</p>";
}

// Create PIC table
echo "<p class='info'>Creating PIC table...</p>";
$createPic = "
CREATE TABLE IF NOT EXISTS pic (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kategori_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    assigned_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_by) REFERENCES users(id),
    INDEX idx_user (user_id),
    INDEX idx_kategori (kategori_id),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($createPic)) {
    echo "<p class='success'>✓ PIC table created successfully</p>";
} else {
    echo "<p class='error'>✗ Error creating PIC table: " . $conn->error . "</p>";
}

// Check if kategori_id column exists in products
$checkKategori = $conn->query("SHOW COLUMNS FROM products LIKE 'kategori_id'");
if ($checkKategori->num_rows == 0) {
    echo "<p class='info'>Adding kategori_id column to products table...</p>";
    $alterKategori = "ALTER TABLE products ADD COLUMN kategori_id INT AFTER type";
    if ($conn->query($alterKategori)) {
        echo "<p class='success'>✓ kategori_id column added successfully</p>";
        
        // Add foreign key
        echo "<p class='info'>Adding foreign key for kategori_id...</p>";
        $addFKKategori = "ALTER TABLE products ADD FOREIGN KEY (kategori_id) REFERENCES categories(id) ON DELETE SET NULL";
        if ($conn->query($addFKKategori)) {
            echo "<p class='success'>✓ Foreign key for kategori_id added successfully</p>";
        } else {
            echo "<p class='error'>✗ Error adding foreign key for kategori_id: " . $conn->error . "</p>";
        }
        
        // Add index
        $addIndexKategori = "ALTER TABLE products ADD INDEX idx_kategori (kategori_id)";
        $conn->query($addIndexKategori);
    } else {
        echo "<p class='error'>✗ Error adding kategori_id column: " . $conn->error . "</p>";
    }
} else {
    echo "<p class='success'>✓ kategori_id column already exists</p>";
}

// Check if pic_id column exists in products
$checkPicId = $conn->query("SHOW COLUMNS FROM products LIKE 'pic_id'");
if ($checkPicId->num_rows == 0) {
    echo "<p class='info'>Adding pic_id column to products table...</p>";
    $alterPicId = "ALTER TABLE products ADD COLUMN pic_id INT AFTER kategori_id";
    if ($conn->query($alterPicId)) {
        echo "<p class='success'>✓ pic_id column added successfully</p>";
        
        // Add foreign key
        echo "<p class='info'>Adding foreign key for pic_id...</p>";
        $addFKPic = "ALTER TABLE products ADD FOREIGN KEY (pic_id) REFERENCES pic(id) ON DELETE SET NULL";
        if ($conn->query($addFKPic)) {
            echo "<p class='success'>✓ Foreign key for pic_id added successfully</p>";
        } else {
            echo "<p class='error'>✗ Error adding foreign key for pic_id: " . $conn->error . "</p>";
        }
        
        // Add index
        $addIndexPic = "ALTER TABLE products ADD INDEX idx_pic (pic_id)";
        $conn->query($addIndexPic);
    } else {
        echo "<p class='error'>✗ Error adding pic_id column: " . $conn->error . "</p>";
    }
} else {
    echo "<p class='success'>✓ pic_id column already exists</p>";
}

// Check if created_by column exists in product_stock
$checkCreatedBy = $conn->query("SHOW COLUMNS FROM product_stock LIKE 'created_by'");
if ($checkCreatedBy->num_rows == 0) {
    echo "<p class='info'>Adding created_by column to product_stock table...</p>";
    $alterCreatedBy = "ALTER TABLE product_stock ADD COLUMN created_by INT AFTER qty";
    if ($conn->query($alterCreatedBy)) {
        echo "<p class='success'>✓ created_by column added successfully</p>";
        
        // Add foreign key
        echo "<p class='info'>Adding foreign key for created_by...</p>";
        $addFKCreatedBy = "ALTER TABLE product_stock ADD FOREIGN KEY (created_by) REFERENCES users(id)";
        if ($conn->query($addFKCreatedBy)) {
            echo "<p class='success'>✓ Foreign key for created_by added successfully</p>";
        } else {
            echo "<p class='error'>✗ Error adding foreign key for created_by: " . $conn->error . "</p>";
        }
        
        // Add index
        $addIndexCreatedBy = "ALTER TABLE product_stock ADD INDEX idx_created_by (created_by)";
        $conn->query($addIndexCreatedBy);
    } else {
        echo "<p class='error'>✗ Error adding created_by column: " . $conn->error . "</p>";
    }
} else {
    echo "<p class='success'>✓ created_by column already exists</p>";
}

// Insert default categories
echo "<p class='info'>Checking default categories...</p>";
$checkCategories = $conn->query("SELECT COUNT(*) as count FROM categories");
$categoryCount = $checkCategories->fetch_assoc()['count'];

if ($categoryCount == 0) {
    echo "<p class='info'>Inserting default categories...</p>";
    
    // Get first user (assuming admin exists) or use 1 as default
    $firstUser = $conn->query("SELECT id FROM users LIMIT 1");
    $createdBy = $firstUser->num_rows > 0 ? $firstUser->fetch_assoc()['id'] : 1;
    
    $categories = [
        ['Makanan', 'Produk makanan kering dan basah'],
        ['Minuman', 'Produk minuman dalam kemasan'],
        ['Obat-obatan', 'Produk obat dan suplemen kesehatan'],
        ['Kosmetik', 'Produk perawatan kulit dan kecantikan'],
        ['Lainnya', 'Kategori produk lainnya']
    ];
    
    foreach ($categories as $category) {
        $stmt = $conn->prepare("INSERT INTO categories (nama, deskripsi, created_by) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $category[0], $category[1], $createdBy);
        if ($stmt->execute()) {
            echo "<p class='success'>✓ Category '{$category[0]}' inserted</p>";
        } else {
            echo "<p class='error'>✗ Error inserting category '{$category[0]}': " . $stmt->error . "</p>";
        }
    }
} else {
    echo "<p class='success'>✓ Categories already exist ($categoryCount categories)</p>";
}

// Update existing users to have role='staff' if role is null
echo "<p class='info'>Updating existing users to have staff role...</p>";
$updateUsers = "UPDATE users SET role = 'staff' WHERE role IS NULL OR role = ''";
if ($conn->query($updateUsers)) {
    $affectedRows = $conn->affected_rows;
    echo "<p class='success'>✓ Updated $affectedRows users to staff role</p>";
} else {
    echo "<p class='error'>✗ Error updating users: " . $conn->error . "</p>";
}

echo "<h3>Setup Complete!</h3>";
echo "<p class='success'>Database has been updated with master/staff system structure.</p>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ol>";
echo "<li><a href='register_master.php'>Register Master User</a></li>";
echo "<li><a href='login.php'>Login as Master</a></li>";
echo "<li>Create staff users and assign PIC roles</li>";
echo "</ol>";

echo "<hr>";
echo "<h3>Current Database Status:</h3>";

// Show current status
$stats = [
    'users' => "SELECT COUNT(*) as count FROM users",
    'categories' => "SELECT COUNT(*) as count FROM categories", 
    'pic_assignments' => "SELECT COUNT(*) as count FROM pic WHERE is_active = TRUE",
    'products' => "SELECT COUNT(*) as count FROM products"
];

foreach ($stats as $name => $query) {
    $result = $conn->query($query);
    $count = $result->fetch_assoc()['count'];
    echo "<p><strong>" . ucfirst($name) . ":</strong> $count</p>";
}

$conn->close();
?>
