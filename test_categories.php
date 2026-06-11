<?php
// Test categories page without session dependency
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Categories Page Test</h2>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

// Test database connection
try {
    $conn = new mysqli('localhost', 'root', '', 'product_management');
    echo "<p class='success'>✓ Database connected</p>";
} catch (Exception $e) {
    echo "<p class='error'>✗ Database error: " . $e->getMessage() . "</p>";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    
    echo "<p class='info'>Adding category: '$nama'</p>";
    
    if (empty($nama)) {
        echo "<p class='error'>Nama harus diisi</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (nama, deskripsi, created_by) VALUES (?, ?, 1)");
        $stmt->bind_param("ss", $nama, $deskripsi);
        
        if ($stmt->execute()) {
            echo "<p class='success'>✓ Category added successfully!</p>";
        } else {
            echo "<p class='error'>✗ Error: " . $stmt->error . "</p>";
        }
    }
    
    // Redirect to avoid form resubmission
    echo "<script>setTimeout(() => window.location.href = 'test_categories.php', 2000);</script>";
    exit;
}

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Check if category has products
    $checkProducts = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE kategori_id = ?");
    $checkProducts->bind_param("i", $id);
    $checkProducts->execute();
    $productCount = $checkProducts->get_result()->fetch_assoc()['count'];
    
    if ($productCount > 0) {
        echo "<p class='error'>Cannot delete: category has $productCount products</p>";
    } else {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo "<p class='success'>✓ Category deleted!</p>";
        } else {
            echo "<p class='error'>✗ Delete error: " . $stmt->error . "</p>";
        }
    }
    
    echo "<script>setTimeout(() => window.location.href = 'test_categories.php', 2000);</script>";
    exit;
}

// Get categories with counts
$categories = $conn->query("
    SELECT c.*, COUNT(p.id) as product_count,
           COUNT(pic.id) as pic_count
    FROM categories c
    LEFT JOIN products p ON c.id = p.kategori_id
    LEFT JOIN pic pic ON c.id = pic.kategori_id AND pic.is_active = TRUE
    GROUP BY c.id
    ORDER BY c.nama ASC
");

echo "<h3>Categories (" . $categories->num_rows . ")</h3>";

if ($categories->num_rows > 0) {
    echo "<div style='display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;'>";
    
    while ($category = $categories->fetch_assoc()) {
        echo "<div style='border: 1px solid #ddd; padding: 20px; border-radius: 10px; background: #f9f9f9;'>";
        echo "<h4 style='color: #28a745; margin: 0 0 10px 0;'>" . htmlspecialchars($category['nama']) . "</h4>";
        echo "<p style='color: #666; margin: 0 0 15px 0;'>" . htmlspecialchars($category['deskripsi'] ?? 'No description') . "</p>";
        
        echo "<div style='display: flex; gap: 10px; margin-bottom: 15px;'>";
        echo "<span style='background: #e9ecef; padding: 4px 8px; border-radius: 12px; font-size: 12px;'>";
        echo "<i class='bi bi-person-badge'></i> " . $category['pic_count'] . " PIC";
        echo "</span>";
        echo "<span style='background: #e9ecef; padding: 4px 8px; border-radius: 12px; font-size: 12px;'>";
        echo "<i class='bi bi-box'></i> " . $category['product_count'] . " Produk";
        echo "</span>";
        echo "</div>";
        
        echo "<small style='color: #999;'>Created: " . date('d M Y', strtotime($category['created_at'])) . "</small>";
        
        echo "<div style='margin-top: 15px;'>";
        echo "<button onclick='editCategory(" . $category['id'] . ", \"" . htmlspecialchars($category['nama']) . "\", \"" . htmlspecialchars($category['deskripsi'] ?? '') . "\")' style='background: #007bff; color: white; border: none; padding: 5px 10px; border-radius: 3px; margin-right: 5px;'>Edit</button>";
        
        if ($category['product_count'] == 0) {
            echo "<button onclick='deleteCategory(" . $category['id'] . ")' style='background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 3px;'>Delete</button>";
        }
        echo "</div>";
        
        echo "</div>";
    }
    
    echo "</div>";
} else {
    echo "<p class='info'>No categories found</p>";
}

// Add category form
echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 10px; margin-top: 30px;'>";
echo "<h3>Add Category</h3>";
echo "<form method='POST'>";
echo "<input type='hidden' name='action' value='add'>";
echo "<div style='margin-bottom: 15px;'>";
echo "<label style='display: block; margin-bottom: 5px; font-weight: bold;'>Nama:</label>";
echo "<input type='text' name='nama' required style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;'>";
echo "</div>";
echo "<div style='margin-bottom: 15px;'>";
echo "<label style='display: block; margin-bottom: 5px; font-weight: bold;'>Deskripsi:</label>";
echo "<textarea name='deskripsi' style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; height: 80px;'></textarea>";
echo "</div>";
echo "<button type='submit' style='background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 4px;'>Add Category</button>";
echo "</form>";
echo "</div>";

echo "<br><br>";
echo "<a href='pages/master/categories.php' style='color: #007bff; text-decoration: none;'>→ Go to Original Categories Page</a>";
echo "<br>";
echo "<a href='simple_debug.php' style='color: #007bff; text-decoration: none;'>→ Back to Simple Debug</a>";

$conn->close();
?>

<script>
function editCategory(id, nama, deskripsi) {
    alert('Edit feature would redirect to: edit_category.php?id=' + id);
    window.location.href = 'edit_category.php?id=' + id;
}

function deleteCategory(id) {
    if (confirm('Delete this category?')) {
        window.location.href = 'test_categories.php?delete=' + id;
    }
}
</script>
