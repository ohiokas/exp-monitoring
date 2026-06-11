<?php
require_once __DIR__ . '/../config/session.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Product Management</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/brokeup/assets/css/style.css">
</head>
<body>
<?php if (isLoggedIn() && !isset($hideNavbar)): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="/brokeup/pages/dashboard.php">
            <i class="bi bi-box-seam"></i> Product Management
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/brokeup/pages/dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/brokeup/pages/scan_product.php">
                        <i class="bi bi-camera"></i> Scan Product
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/brokeup/pages/add_product.php">
                        <i class="bi bi-plus-circle"></i> Tambah Product
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/brokeup/pages/list_product.php">
                        <i class="bi bi-list-ul"></i> List Product
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/brokeup/pages/near_exp.php">
                        <i class="bi bi-exclamation-triangle"></i> Near Exp
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/brokeup/pages/penarikan.php">
                        <i class="bi bi-box-arrow-right"></i> Penarikan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/brokeup/pages/riwayat.php">
                        <i class="bi bi-clock-history"></i> Riwayat
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['user_nama']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/brokeup/pages/profile.php"><i class="bi bi-person"></i> Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/brokeup/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>
