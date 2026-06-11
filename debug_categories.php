<?php
/**
 * Debug Categories - Check if categories are working
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';

echo "<h2>Category Debug</h2>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

$conn = getConnection();

// Test add category
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    
    echo "<p class='info'>Trying to add category: '$nama'</p>";
    
    if (empty($nama)) {
        echo "<p class='error'>Nama harus diisi</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (nama, deskripsi, created_by) VALUES (?, ?, 1)");
        $stmt->bind_param("ss", $nama, $deskripsi);
        
        if ($stmt->execute()) {
            echo "<p class='success'>✓ Category added successfully! ID: " . $conn->insert_id . "</p>";
        } else {
            echo "<p class='error'>✗ Error: " . $stmt->error . "</p>";
        }
    }
}

// Show all categories
echo "<h3>All Categories:</h3>";
$result = $conn->query("SELECT * FROM categories ORDER BY created_at DESC");

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Deskripsi</th><th>Created By</th><th>Created At</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($row['deskripsi'] ?? '-') . "</td>";
        echo "<td>" . $row['created_by'] . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p class='error'>No categories found</p>";
}

// Test form
echo "<h3>Add Test Category:</h3>";
echo "<form method='POST'>";
echo "<input type='text' name='nama' placeholder='Nama kategori' required><br><br>";
echo "<textarea name='deskripsi' placeholder='Deskripsi'></textarea><br><br>";
echo "<button type='submit'>Add Category</button>";
echo "</form>";

echo "<br><br>";
echo "<a href='../pages/master/categories.php'>Go to Categories Page</a>";

$conn->close();
?>
