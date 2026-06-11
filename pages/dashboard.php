<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$conn = getConnection();

// Get statistics
$totalProducts = $conn->query("SELECT COUNT(DISTINCT barcode) as total FROM products")->fetch_assoc()['total'];
$totalStock = $conn->query("SELECT SUM(qty) as total FROM product_stock")->fetch_assoc()['total'] ?? 0;

// Products near expiration (within 3 months)
$threeMonthsLater = date('Y-m-d', strtotime('+3 months'));
$nearExpQuery = "SELECT COUNT(*) as total FROM product_stock WHERE tanggal_exp <= '$threeMonthsLater' AND tanggal_exp >= CURDATE()";
$nearExp = $conn->query($nearExpQuery)->fetch_assoc()['total'];

// Total penarikan
$totalPenarikan = $conn->query("SELECT COUNT(*) as total FROM penarikan")->fetch_assoc()['total'];

$conn->close();

$pageTitle = 'Dashboard';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-speedometer2"></i> Dashboard</h1>
        <p class="text-muted">Selamat datang, <?php echo htmlspecialchars($_SESSION['user_nama']); ?>!</p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="dashboard-card card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="bi bi-box-seam dashboard-icon"></i>
                    <h3><?php echo number_format($totalProducts); ?></h3>
                    <p class="mb-0">Total Produk</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="dashboard-card card bg-success text-white">
                <div class="card-body text-center">
                    <i class="bi bi-stack dashboard-icon"></i>
                    <h3><?php echo number_format($totalStock); ?></h3>
                    <p class="mb-0">Total Stok</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="dashboard-card card bg-warning text-dark">
                <div class="card-body text-center">
                    <i class="bi bi-exclamation-triangle dashboard-icon"></i>
                    <h3><?php echo number_format($nearExp); ?></h3>
                    <p class="mb-0">Near Expired</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="dashboard-card card bg-danger text-white">
                <div class="card-body text-center">
                    <i class="bi bi-box-arrow-right dashboard-icon"></i>
                    <h3><?php echo number_format($totalPenarikan); ?></h3>
                    <p class="mb-0">Total Penarikan</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Access Menu -->
    <div class="row">
        <div class="col-12 mb-3">
            <h4><i class="bi bi-grid"></i> Menu Utama</h4>
        </div>
        
        <div class="col-md-4 col-lg-3 mb-3">
            <a href="scan_product.php" class="text-decoration-none">
                <div class="dashboard-card card">
                    <div class="card-body text-center">
                        <i class="bi bi-camera text-primary dashboard-icon"></i>
                        <h5>Scan Product</h5>
                        <p class="text-muted mb-0">Scan barcode produk</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-4 col-lg-3 mb-3">
            <a href="upload_csv.php" class="text-decoration-none">
                <div class="dashboard-card card">
                    <div class="card-body text-center">
                        <i class="bi bi-file-earmark-arrow-up text-success dashboard-icon"></i>
                        <h5>Upload CSV</h5>
                        <p class="text-muted mb-0">Import data dari file</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-4 col-lg-3 mb-3">
            <a href="add_product.php" class="text-decoration-none">
                <div class="dashboard-card card">
                    <div class="card-body text-center">
                        <i class="bi bi-plus-circle text-info dashboard-icon"></i>
                        <h5>Tambah Product</h5>
                        <p class="text-muted mb-0">Input produk manual</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-4 col-lg-3 mb-3">
            <a href="list_product.php" class="text-decoration-none">
                <div class="dashboard-card card">
                    <div class="card-body text-center">
                        <i class="bi bi-list-ul text-secondary dashboard-icon"></i>
                        <h5>List Product</h5>
                        <p class="text-muted mb-0">Lihat semua produk</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-4 col-lg-3 mb-3">
            <a href="near_exp.php" class="text-decoration-none">
                <div class="dashboard-card card">
                    <div class="card-body text-center">
                        <i class="bi bi-exclamation-triangle text-warning dashboard-icon"></i>
                        <h5>Near Expired</h5>
                        <p class="text-muted mb-0">Produk mendekati exp</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-4 col-lg-3 mb-3">
            <a href="penarikan.php" class="text-decoration-none">
                <div class="dashboard-card card">
                    <div class="card-body text-center">
                        <i class="bi bi-box-arrow-right text-danger dashboard-icon"></i>
                        <h5>Penarikan</h5>
                        <p class="text-muted mb-0">Tarik produk expired</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-4 col-lg-3 mb-3">
            <a href="riwayat.php" class="text-decoration-none">
                <div class="dashboard-card card">
                    <div class="card-body text-center">
                        <i class="bi bi-clock-history text-dark dashboard-icon"></i>
                        <h5>Riwayat</h5>
                        <p class="text-muted mb-0">History penarikan</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-4 col-lg-3 mb-3">
            <a href="profile.php" class="text-decoration-none">
                <div class="dashboard-card card">
                    <div class="card-body text-center">
                        <i class="bi bi-person-circle text-primary dashboard-icon"></i>
                        <h5>Profile</h5>
                        <p class="text-muted mb-0">Edit profil Anda</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
