<?php
// Smart dashboard - detects user role and shows appropriate features
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli('localhost', 'root', '', 'product_management');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// For now, assume master user (you can change this to 1 for master, 2 for staff)
// In production, this would come from session
$current_user_id = 1; // Change this to test different users

// Get current user info
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$current_user = $stmt->get_result()->fetch_assoc();

$is_master = ($current_user['role'] === 'master');

// Get statistics
$stats = [
    'users' => $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'staff'")->fetch_assoc()['count'],
    'categories' => $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'],
    'pic' => $conn->query("SELECT COUNT(*) as count FROM pic WHERE is_active = TRUE")->fetch_assoc()['count'],
    'products' => $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count']
];

// Get recent activities
$recentProducts = $conn->query("
    SELECT p.nama, p.type, ps.created_at, u.nama as created_by_name
    FROM product_stock ps
    JOIN products p ON ps.product_id = p.id
    LEFT JOIN users u ON ps.created_by = u.id
    ORDER BY ps.created_at DESC 
    LIMIT 5
");

$nearExp = $conn->query("
    SELECT p.nama, p.type, ps.tanggal_exp, ps.qty
    FROM product_stock ps
    JOIN products p ON ps.product_id = p.id
    WHERE ps.tanggal_exp BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
    ORDER BY ps.tanggal_exp ASC 
    LIMIT 5
");

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo $is_master ? 'Master' : 'Staff'; ?></title>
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
        
        .master-only {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .activity-card {
            border-left: 4px solid #007bff;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard_smart.php">
                <i class="bi bi-box-seam"></i> Product Management
            </a>
            <div class="navbar-nav">
                <a class="nav-link active" href="dashboard_smart.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a class="nav-link" href="profile_simple.php">
                    <i class="bi bi-person"></i> Profil
                </a>
                
                <?php if ($is_master): ?>
                    <!-- Master Navigation -->
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-gear"></i> Master
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="master/categories_simple.php">
                                <i class="bi bi-tags"></i> Kategori
                            </a></li>
                            <li><a class="dropdown-item" href="master/users.php">
                                <i class="bi bi-people"></i> Users
                            </a></li>
                            <li><a class="dropdown-item" href="master/pic.php">
                                <i class="bi bi-person-badge"></i> PIC
                            </a></li>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <a class="nav-link" href="add_product.php">
                    <i class="bi bi-plus-circle"></i> Tambah Produk
                </a>
                <a class="nav-link" href="list_product.php">
                    <i class="bi bi-list-ul"></i> List Produk
                </a>
                <a class="nav-link" href="calendar.php">
                    <i class="bi bi-calendar-event"></i> Kalender
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- User Info Header -->
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>Selamat datang, <?php echo htmlspecialchars($current_user['nama']); ?>!</strong>
                    <br>
                    <small class="text-muted">
                        Role: 
                        <?php if ($is_master): ?>
                            <span class="badge bg-warning text-dark">MASTER USER</span>
                        <?php elseif ($current_user['is_pic']): ?>
                            <span class="badge bg-info">PIC</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">STAFF</span>
                        <?php endif; ?>
                    </small>
                </div>
                <div>
                    <a href="profile_simple.php" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-person"></i> Edit Profil
                    </a>
                </div>
            </div>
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

        <!-- Master Only Section -->
        <?php if ($is_master): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card master-only">
                    <div class="card-body">
                        <h5 class="text-white mb-3">
                            <i class="bi bi-gear"></i> Master Controls
                        </h5>
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <a href="master/categories_simple.php" class="btn btn-light w-100">
                                    <i class="bi bi-tags"></i> Kelola Kategori
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="master/add_staff.php" class="btn btn-light w-100">
                                    <i class="bi bi-person-plus"></i> Tambah Staff
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="master/users.php" class="btn btn-light w-100">
                                    <i class="bi bi-people"></i> Kelola User
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="master/pic.php" class="btn btn-light w-100">
                                    <i class="bi bi-person-badge"></i> Kelola PIC
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Recent Activities -->
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Produk Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($recentProducts->num_rows > 0): ?>
                            <?php while ($product = $recentProducts->fetch_assoc()): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2 activity-card">
                                    <div>
                                        <strong><?php echo htmlspecialchars($product['nama']); ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($product['created_by_name'] ?? 'Unknown'); ?> • 
                                            <?php echo date('d M Y H:i', strtotime($product['created_at'])); ?>
                                        </small>
                                    </div>
                                    <span class="badge bg-info"><?php echo $product['type']; ?></span>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted">Belum ada aktivitas</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Near Expired</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($nearExp->num_rows > 0): ?>
                            <?php while ($product = $nearExp->fetch_assoc()): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2 activity-card">
                                    <div>
                                        <strong><?php echo htmlspecialchars($product['nama']); ?></strong>
                                        <br>
                                        <small class="text-warning">
                                            <i class="bi bi-calendar"></i> 
                                            Exp: <?php echo date('d M Y', strtotime($product['tanggal_exp'])); ?>
                                        </small>
                                    </div>
                                    <span class="badge bg-warning">Qty: <?php echo $product['qty']; ?></span>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted">Tidak ada produk yang akan expired</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
