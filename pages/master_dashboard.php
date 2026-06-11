<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireMaster();

$pageTitle = 'Master Dashboard';
$conn = getConnection();

// Get statistics
$totalStaff = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'staff'")->fetch_assoc()['total'];
$totalCategories = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'];
$totalPIC = $conn->query("SELECT COUNT(*) as total FROM pic WHERE is_active = TRUE")->fetch_assoc()['total'];
$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];

// Get recent staff users
$recentStaff = $conn->query("SELECT id, nama, nik, is_pic, created_at FROM users WHERE role = 'staff' ORDER BY created_at DESC LIMIT 5");

// Get categories with PIC count
$categories = $conn->query("
    SELECT c.*, COUNT(p.id) as pic_count 
    FROM categories c 
    LEFT JOIN pic p ON c.id = p.kategori_id AND p.is_active = TRUE 
    GROUP BY c.id 
    ORDER BY c.nama ASC
");

$conn->close();
include '../includes/header.php';
?>

<style>
    .master-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .master-card h5 {
        margin-bottom: 20px;
        font-weight: bold;
    }
    
    .stat-item {
        text-align: center;
        padding: 15px;
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
        margin-bottom: 15px;
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }
    
    .action-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
        height: 100%;
    }
    
    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .action-card .card-body {
        padding: 25px;
        text-align: center;
    }
    
    .action-icon {
        font-size: 3rem;
        margin-bottom: 15px;
    }
    
    .table-master {
        border-radius: 10px;
        overflow: hidden;
    }
    
    .table-master thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .badge-pic {
        background: #28a745;
    }
    
    .btn-master {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        border-radius: 8px;
        padding: 8px 16px;
        transition: all 0.3s;
    }
    
    .btn-master:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }
</style>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-shield-check"></i> Master Dashboard</h1>
        <p class="text-muted">Kelola sistem pengelolaan produk</p>
    </div>
    
    <!-- Statistics Card -->
    <div class="master-card">
        <h5><i class="bi bi-graph-up"></i> Statistik Sistem</h5>
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $totalStaff; ?></div>
                    <div class="stat-label">Total Staff</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $totalCategories; ?></div>
                    <div class="stat-label">Kategori</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $totalPIC; ?></div>
                    <div class="stat-label">PIC Aktif</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $totalProducts; ?></div>
                    <div class="stat-label">Produk</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card action-card">
                <div class="card-body">
                    <i class="bi bi-person-plus action-icon text-primary"></i>
                    <h5>Tambah Staff</h5>
                    <p class="text-muted">Tambah user staff baru</p>
                    <a href="master/add_staff.php" class="btn btn-master">Tambah</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card action-card">
                <div class="card-body">
                    <i class="bi bi-tags action-icon text-success"></i>
                    <h5>Kategori</h5>
                    <p class="text-muted">Kelola kategori produk</p>
                    <a href="master/categories.php" class="btn btn-master">Kelola</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card action-card">
                <div class="card-body">
                    <i class="bi bi-person-badge action-icon text-warning"></i>
                    <h5>PIC</h5>
                    <p class="text-muted">Kelola Person in Charge</p>
                    <a href="master/pic.php" class="btn btn-master">Kelola</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card action-card">
                <div class="card-body">
                    <i class="bi bi-people action-icon text-info"></i>
                    <h5>User Management</h5>
                    <p class="text-muted">Kelola semua user</p>
                    <a href="master/users.php" class="btn btn-master">Kelola</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Recent Staff -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-people"></i> Staff Terbaru</h5>
                </div>
                <div class="card-body">
                    <?php if ($recentStaff->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>NIK</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($staff = $recentStaff->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($staff['nama']); ?></td>
                                            <td><?php echo htmlspecialchars($staff['nik']); ?></td>
                                            <td>
                                                <?php if ($staff['is_pic']): ?>
                                                    <span class="badge badge-pic">PIC</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Staff</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group-sm">
                                                    <a href="master/edit_staff.php?id=<?php echo $staff['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-people fs-1"></i>
                            <p>Belum ada staff yang terdaftar</p>
                            <a href="master/add_staff.php" class="btn btn-primary">Tambah Staff Pertama</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Categories -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-tags"></i> Kategori & PIC</h5>
                </div>
                <div class="card-body">
                    <?php if ($categories->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kategori</th>
                                        <th>PIC</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($category = $categories->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($category['nama']); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo htmlspecialchars($category['deskripsi']); ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?php echo $category['pic_count']; ?> PIC</span>
                                            </td>
                                            <td>
                                                <div class="btn-group-sm">
                                                    <a href="master/edit_category.php?id=<?php echo $category['id']; ?>" class="btn btn-sm btn-outline-warning">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-tags fs-1"></i>
                            <p>Belum ada kategori</p>
                            <a href="master/categories.php" class="btn btn-success">Buat Kategori Pertama</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
