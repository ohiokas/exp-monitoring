<?php
// Simple master dashboard - clean and working
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli('localhost', 'root', '', 'product_management');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get statistics
$stats = [
    'users' => $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'staff'")->fetch_assoc()['count'],
    'categories' => $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'],
    'pic' => $conn->query("SELECT COUNT(*) as count FROM pic WHERE is_active = TRUE")->fetch_assoc()['count'],
    'products' => $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count']
];

// Get recent staff
$recentStaff = $conn->query("
    SELECT id, nama, nik, is_pic, created_at 
    FROM users 
    WHERE role = 'staff' 
    ORDER BY created_at DESC 
    LIMIT 5
");

// Get categories with counts
$categories = $conn->query("
    SELECT c.*, COUNT(p.id) as product_count
    FROM categories c
    LEFT JOIN products p ON c.id = p.kategori_id
    GROUP BY c.id
    ORDER BY c.nama ASC
    LIMIT 6
");

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .gradient-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .gradient-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .gradient-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .gradient-4 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .gradient-5 { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .gradient-6 { background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); }
    </style>
</head>
<body>
    <!-- Simple Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="master_dashboard.php">
                <i class="bi bi-box-seam"></i> Product Management
            </a>
            <div class="navbar-nav">
                <a class="nav-link active" href="master_dashboard.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a class="nav-link" href="users_simple.php">
                    <i class="bi bi-people"></i> Users
                </a>
                <a class="nav-link" href="categories_simple.php">
                    <i class="bi bi-tags"></i> Kategori
                </a>
                <a class="nav-link" href="pic_simple.php">
                    <i class="bi bi-person-badge"></i> PIC
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1><i class="bi bi-speedometer2"></i> Master Dashboard</h1>
                <p class="text-muted">Selamat datang di Master Dashboard</p>
            </div>
            <a href="../dashboard.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Staff Dashboard
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card gradient-1 text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-people fs-1 mb-3"></i>
                        <h3><?php echo $stats['users']; ?></h3>
                        <p class="mb-0">Total Staff</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card gradient-2 text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-tags fs-1 mb-3"></i>
                        <h3><?php echo $stats['categories']; ?></h3>
                        <p class="mb-0">Kategori</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card gradient-3 text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-person-badge fs-1 mb-3"></i>
                        <h3><?php echo $stats['pic']; ?></h3>
                        <p class="mb-0">PIC Active</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card gradient-4 text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-box fs-1 mb-3"></i>
                        <h3><?php echo $stats['products']; ?></h3>
                        <p class="mb-0">Produk</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <h3><i class="bi bi-lightning"></i> Quick Actions</h3>
            </div>
            <div class="col-md-3 mb-3">
                <a href="add_staff.php" class="btn btn-outline-primary w-100">
                    <i class="bi bi-person-plus"></i> Tambah Staff
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="categories_simple.php" class="btn btn-outline-success w-100">
                    <i class="bi bi-plus-circle"></i> Tambah Kategori
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="pic_simple.php" class="btn btn-outline-info w-100">
                    <i class="bi bi-person-badge"></i> Kelola PIC
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="../add_product.php" class="btn btn-outline-warning w-100">
                    <i class="bi bi-plus-square"></i> Tambah Produk
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Recent Staff -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-people"></i> Staff Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($recentStaff->num_rows > 0): ?>
                            <?php while ($staff = $recentStaff->fetch_assoc()): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <strong><?php echo htmlspecialchars($staff['nama']); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo htmlspecialchars($staff['nik']); ?></small>
                                    </div>
                                    <div>
                                        <?php if ($staff['is_pic']): ?>
                                            <span class="badge bg-info">PIC</span>
                                        <?php endif; ?>
                                        <small class="text-muted"><?php echo date('d M Y', strtotime($staff['created_at'])); ?></small>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted">Belum ada staff</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Categories Overview -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-tags"></i> Kategori Overview</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($categories->num_rows > 0): ?>
                            <?php while ($category = $categories->fetch_assoc()): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <strong><?php echo htmlspecialchars($category['nama']); ?></strong>
                                        <?php if (!empty($category['deskripsi'])): ?>
                                            <br><small class="text-muted"><?php echo htmlspecialchars(substr($category['deskripsi'], 0, 50)); ?>...</small>
                                        <?php endif; ?>
                                    </div>
                                    <span class="badge bg-success"><?php echo $category['product_count']; ?> Produk</span>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted">Belum ada kategori</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
