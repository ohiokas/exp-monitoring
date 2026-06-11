<?php
// Complete Master Dashboard - All features integrated
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli('localhost', 'root', '', 'product_management');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Assume master user (id=1 is usually the first master created)
$current_user_id = 1;

// Get current user info
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$current_user = $stmt->get_result()->fetch_assoc();

$is_master = ($current_user['role'] === 'master');

// Get comprehensive statistics
$stats = [
    'users' => $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'staff'")->fetch_assoc()['count'],
    'categories' => $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'],
    'pic' => $conn->query("SELECT COUNT(*) as count FROM pic WHERE is_active = TRUE")->fetch_assoc()['count'],
    'products' => $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'],
    'total_stock' => $conn->query("SELECT SUM(qty) as total FROM product_stock")->fetch_assoc()['total'],
    'near_exp' => $conn->query("SELECT COUNT(*) as count FROM product_stock WHERE tanggal_exp BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)")->fetch_assoc()['count'],
    'expired' => $conn->query("SELECT COUNT(*) as count FROM product_stock WHERE tanggal_exp < CURDATE()")->fetch_assoc()['count']
];

// Get recent activities
$recentProducts = $conn->query("
    SELECT p.nama, p.type, ps.created_at, u.nama as created_by_name, ps.qty
    FROM product_stock ps
    JOIN products p ON ps.product_id = p.id
    LEFT JOIN users u ON ps.created_by = u.id
    ORDER BY ps.created_at DESC 
    LIMIT 8
);

$recentPenarikan = $conn->query("
    SELECT barcode, nama, qty, tanggal_penarikan, user_id, u.nama as user_name
    FROM penarikan
    LEFT JOIN users u ON penarikan.user_id = u.id
    ORDER BY tanggal_penarikan DESC 
    LIMIT 5
");

// Get categories with details
$categories = $conn->query("
    SELECT c.*, COUNT(p.id) as product_count,
           COUNT(pic.id) as pic_count
    FROM categories c
    LEFT JOIN products p ON c.id = p.kategori_id
    LEFT JOIN pic pic ON c.id = pic.kategori_id AND pic.is_active = TRUE
    GROUP BY c.id
    ORDER BY c.nama ASC
    LIMIT 6
");

// Get recent staff
$recentStaff = $conn->query("
    SELECT id, nama, nik, is_pic, created_at 
    FROM users 
    WHERE role = 'staff' 
    ORDER BY created_at DESC 
    LIMIT 5
");

// Get top products by stock
$topProducts = $conn->query("
    SELECT p.nama, p.type, SUM(ps.qty) as total_qty, COUNT(ps.id) as stock_entries
    FROM products p
    JOIN product_stock ps ON p.id = ps.product_id
    GROUP BY p.id
    ORDER BY total_qty DESC 
    LIMIT 5
");

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Dashboard - Product Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s;
            height: 100%;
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
        .gradient-7 { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
        .gradient-8 { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); }
        
        .master-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        
        .activity-card {
            border-left: 4px solid #007bff;
            transition: all 0.3s;
        }
        
        .activity-card:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }
        
        .quick-action-card {
            border: none;
            border-radius: 10px;
            transition: all 0.3s;
            height: 100%;
        }
        
        .quick-action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .navbar-brand {
            font-weight: bold;
        }
        
        .master-badge {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            color: #333;
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4);
        }
    </style>
</head>
<body>
    <!-- Enhanced Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard_complete.php">
                <i class="bi bi-box-seam"></i> Product Management System
            </a>
            <div class="navbar-nav">
                <a class="nav-link active" href="dashboard_complete.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                
                <!-- Master Dropdown Menu -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-gear"></i> Master
                        <span class="master-badge">MASTER</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><h6 class="dropdown-header"><i class="bi bi-people"></i> User Management</h6></li>
                        <li><a class="dropdown-item" href="master/add_staff.php">
                            <i class="bi bi-person-plus"></i> Tambah Staff
                        </a></li>
                        <li><a class="dropdown-item" href="master/users.php">
                            <i class="bi bi-people"></i> Daftar Staff
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="bi bi-tags"></i> Category Management</h6></li>
                        <li><a class="dropdown-item" href="master/categories_simple.php">
                            <i class="bi bi-tags"></i> Kelola Kategori
                        </a></li>
                        <li><a class="dropdown-item" href="master/pic.php">
                            <i class="bi bi-person-badge"></i> Kelola PIC
                        </a></li>
                    </ul>
                </div>
                
                <a class="nav-link" href="add_product.php">
                    <i class="bi bi-plus-circle"></i> Tambah Produk
                </a>
                <a class="nav-link" href="list_product.php">
                    <i class="bi bi-list-ul"></i> List Produk
                </a>
                <a class="nav-link" href="near_exp.php">
                    <i class="bi bi-exclamation-triangle"></i> Near Expired
                </a>
                <a class="nav-link" href="calendar.php">
                    <i class="bi bi-calendar-event"></i> Kalender
                </a>
                <a class="nav-link" href="penarikan.php">
                    <i class="bi bi-box-arrow-right"></i> Penarikan
                </a>
                <a class="nav-link" href="riwayat.php">
                    <i class="bi bi-clock-history"></i> Riwayat
                </a>
                <a class="nav-link" href="profile_simple.php">
                    <i class="bi bi-person"></i> Profil
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Master Welcome Header -->
        <div class="master-section p-4 mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-1">🎯 Master Dashboard</h2>
                    <p class="mb-0">Selamat datang, <strong><?php echo htmlspecialchars($current_user['nama']); ?></strong>! Anda memiliki akses penuh ke sistem.</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="master-badge">
                        <i class="bi bi-shield-check"></i> MASTER USER
                    </div>
                </div>
            </div>
        </div>

        <!-- Comprehensive Statistics -->
        <div class="row mb-4">
            <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                <div class="card stat-card gradient-1 text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-people fs-1 mb-3"></i>
                        <h3><?php echo $stats['users']; ?></h3>
                        <p class="mb-0">Total Staff</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                <div class="card stat-card gradient-2 text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-tags fs-1 mb-3"></i>
                        <h3><?php echo $stats['categories']; ?></h3>
                        <p class="mb-0">Kategori</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                <div class="card stat-card gradient-3 text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-person-badge fs-1 mb-3"></i>
                        <h3><?php echo $stats['pic']; ?></h3>
                        <p class="mb-0">PIC Active</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                <div class="card stat-card gradient-4 text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-box fs-1 mb-3"></i>
                        <h3><?php echo $stats['products']; ?></h3>
                        <p class="mb-0">Produk</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                <div class="card stat-card gradient-5 text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-stack fs-1 mb-3"></i>
                        <h3><?php echo number_format($stats['total_stock']); ?></h3>
                        <p class="mb-0">Total Stock</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                <div class="card stat-card gradient-6 text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-exclamation-triangle fs-1 mb-3"></i>
                        <h3><?php echo $stats['near_exp']; ?></h3>
                        <p class="mb-0">Near Exp</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <h4 class="mb-3"><i class="bi bi-lightning"></i> Quick Actions</h4>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <a href="master/add_staff.php" class="card quick-action-card text-decoration-none">
                    <div class="card-body text-center">
                        <i class="bi bi-person-plus fs-1 text-primary mb-3"></i>
                        <h6>Tambah Staff</h6>
                        <small class="text-muted">Buat user staff baru</small>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <a href="master/categories_simple.php" class="card quick-action-card text-decoration-none">
                    <div class="card-body text-center">
                        <i class="bi bi-plus-circle fs-1 text-success mb-3"></i>
                        <h6>Tambah Kategori</h6>
                        <small class="text-muted">Kelola kategori produk</small>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <a href="master/pic.php" class="card quick-action-card text-decoration-none">
                    <div class="card-body text-center">
                        <i class="bi bi-person-badge fs-1 text-info mb-3"></i>
                        <h6>Kelola PIC</h6>
                        <small class="text-muted">Assignment PIC ke kategori</small>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <a href="add_product.php" class="card quick-action-card text-decoration-none">
                    <div class="card-body text-center">
                        <i class="bi bi-plus-square fs-1 text-warning mb-3"></i>
                        <h6>Tambah Produk</h6>
                        <small class="text-muted">Input produk baru</small>
                    </div>
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Recent Activities -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Aktivitas Terbaru</h5>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <?php if ($recentProducts->num_rows > 0): ?>
                            <?php while ($product = $recentProducts->fetch_assoc()): ?>
                                <div class="activity-card p-3 mb-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><?php echo htmlspecialchars($product['nama']); ?></strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="bi bi-person"></i> <?php echo htmlspecialchars($product['created_by_name'] ?? 'System'); ?> • 
                                                <i class="bi bi-calendar"></i> <?php echo date('d M Y H:i', strtotime($product['created_at'])); ?>
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-info"><?php echo $product['type']; ?></span>
                                            <br>
                                            <span class="badge bg-success">Qty: <?php echo $product['qty']; ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted text-center">Belum ada aktivitas</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Categories Overview -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-tags"></i> Overview Kategori</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($categories->num_rows > 0): ?>
                            <?php while ($category = $categories->fetch_assoc()): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded">
                                    <div>
                                        <strong><?php echo htmlspecialchars($category['nama']); ?></strong>
                                        <?php if (!empty($category['deskripsi'])): ?>
                                            <br><small class="text-muted"><?php echo htmlspecialchars(substr($category['deskripsi'], 0, 40)); ?>...</small>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-info me-1"><?php echo $category['pic_count']; ?> PIC</span>
                                        <span class="badge bg-success"><?php echo $category['product_count']; ?> Produk</span>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted text-center">Belum ada kategori</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Info Row -->
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-people"></i> Staff Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($recentStaff->num_rows > 0): ?>
                            <?php while ($staff = $recentStaff->fetch_assoc()): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded">
                                    <div>
                                        <strong><?php echo htmlspecialchars($staff['nama']); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo htmlspecialchars($staff['nik']); ?></small>
                                    </div>
                                    <div class="text-end">
                                        <?php if ($staff['is_pic']): ?>
                                            <span class="badge bg-info">PIC</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">STAFF</span>
                                        <?php endif; ?>
                                        <br>
                                        <small class="text-muted"><?php echo date('d M Y', strtotime($staff['created_at'])); ?></small>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted text-center">Belum ada staff</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Top Produk</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($topProducts->num_rows > 0): ?>
                            <?php while ($product = $topProducts->fetch_assoc()): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded">
                                    <div>
                                        <strong><?php echo htmlspecialchars($product['nama']); ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-tag"></i> <?php echo $product['type']; ?> • 
                                            <i class="bi bi-layers"></i> <?php echo $product['stock_entries']; ?> entries
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-primary fs-6"><?php echo number_format($product['total_qty']); ?></span>
                                        <br>
                                        <small class="text-muted">Total Qty</small>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted text-center">Belum ada produk</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
