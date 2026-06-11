<?php
// Simple debug without dependencies
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Simple Database Debug</h2>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

// Test basic database connection
try {
    $conn = new mysqli('localhost', 'root', '', 'product_management');
    echo "<p class='success'>✓ Database connected</p>";
} catch (Exception $e) {
    echo "<p class='error'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    echo "<p>Please check: <br>1. XAMPP MySQL running<br>2. Database 'product_management' exists</p>";
    exit;
}

// Check if categories table exists
$checkTable = $conn->query("SHOW TABLES LIKE 'categories'");
if ($checkTable->num_rows == 0) {
    echo "<p class='error'>✗ Categories table doesn't exist</p>";
    echo "<p>Creating categories table...</p>";
    
    $sql = "CREATE TABLE categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(255) NOT NULL,
        deskripsi TEXT,
        created_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($sql)) {
        echo "<p class='success'>✓ Categories table created</p>";
    } else {
        echo "<p class='error'>✗ Error creating table: " . $conn->error . "</p>";
        exit;
    }
} else {
    echo "<p class='success'>✓ Categories table exists</p>";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    
    echo "<p class='info'>Trying to add: '$nama'</p>";
    
    if (empty($nama)) {
        echo "<p class='error'>Nama harus diisi</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (nama, deskripsi, created_by) VALUES (?, ?, 1)");
        $stmt->bind_param("ss", $nama, $deskripsi);
        
        if ($stmt->execute()) {
            echo "<p class='success'>✓ Added! ID: " . $conn->insert_id . "</p>";
        } else {
            echo "<p class='error'>✗ SQL Error: " . $stmt->error . "</p>";
        }
    }
}

// Show all categories
echo "<h3>All Categories (" . $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'] . "):</h3>";

$result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8' style='border-collapse:collapse;'>";
    echo "<tr style='background:#f0f0f0;'><th>ID</th><th>Nama</th><th>Deskripsi</th><th>Created</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td><strong>" . htmlspecialchars($row['nama']) . "</strong></td>";
        echo "<td>" . htmlspecialchars($row['deskripsi'] ?? '-') . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p class='info'>No categories yet</p>";
}

// Simple test form
echo "<br><h3>Add Category:</h3>";
echo "<form method='POST' style='background:#f9f9f9;padding:15px;border-radius:5px;'>";
echo "Nama: <input type='text' name='nama' required style='padding:5px;margin:5px;'><br><br>";
echo "Deskripsi:<br><textarea name='deskripsi' style='width:300px;height:60px;margin:5px;'></textarea><br><br>";
echo "<button type='submit' style='padding:8px 20px;background:#007bff;color:white;border:none;border-radius:3px;'>Add Category</button>";
echo "</form>";

echo "<br><br>";
echo "<a href='pages/master/categories.php' style='color:#007bff;'>→ Go to Categories Page</a>";

$conn->close();
?>
