<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$pageTitle = 'Tarik Produk';
include '../includes/header.php';

$conn = getConnection();
$error = '';
$success = '';

// Get stock_id from URL
$stock_id = isset($_GET['stock_id']) ? intval($_GET['stock_id']) : 0;

if ($stock_id <= 0) {
    header('Location: penarikan.php');
    exit;
}

// Get stock details
$stmt = $conn->prepare("
    SELECT ps.*, p.barcode, p.nama, p.type 
    FROM product_stock ps 
    JOIN products p ON ps.barcode = p.barcode 
    WHERE ps.id = ?
");
$stmt->bind_param("i", $stock_id);
$stmt->execute();
$result = $stmt->get_result();
$stock = $result->fetch_assoc();
$stmt->close();

if (!$stock) {
    header('Location: penarikan.php');
    exit;
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty_tarik = isset($_POST['qty']) ? intval($_POST['qty']) : 0;
    
    if ($qty_tarik <= 0) {
        $error = 'Jumlah penarikan harus lebih dari 0';
    } elseif ($qty_tarik > $stock['qty']) {
        $error = 'Jumlah penarikan melebihi stock tersedia';
    } else {
        $conn->begin_transaction();
        
        try {
            // Insert into penarikan table
            $stmt = $conn->prepare("INSERT INTO penarikan (barcode, nama, type, qty, tanggal_exp, user_id) VALUES (?, ?, ?, ?, ?, ?)");
            $user_id = $_SESSION['user_id'];
            $stmt->bind_param("sssisi", $stock['barcode'], $stock['nama'], $stock['type'], $qty_tarik, $stock['tanggal_exp'], $user_id);
            $stmt->execute();
            $stmt->close();
            
            // Update or delete stock
            if ($qty_tarik >= $stock['qty']) {
                // Delete stock if all quantity is pulled
                $stmt = $conn->prepare("DELETE FROM product_stock WHERE id = ?");
                $stmt->bind_param("i", $stock_id);
            } else {
                // Update stock quantity
                $new_qty = $stock['qty'] - $qty_tarik;
                $stmt = $conn->prepare("UPDATE product_stock SET qty = ? WHERE id = ?");
                $stmt->bind_param("ii", $new_qty, $stock_id);
            }
            $stmt->execute();
            $stmt->close();
            
            $conn->commit();
            $success = 'Produk berhasil ditarik!';
            
            // Redirect after 2 seconds
            header("refresh:2;url=penarikan.php");
            
        } catch (Exception $e) {
            $conn->rollback();
            $error = 'Gagal melakukan penarikan: ' . $e->getMessage();
        }
    }
}

$conn->close();
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-box-arrow-right"></i> Tarik Produk</h1>
        <p class="text-muted">Konfirmasi penarikan produk</p>
    </div>
    
    <div class="row">
        <div class="col-lg-6 mx-auto">
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-box-seam"></i> Detail Produk</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Barcode:</th>
                            <td><?php echo htmlspecialchars($stock['barcode']); ?></td>
                        </tr>
                        <tr>
                            <th>Nama Produk:</th>
                            <td><strong><?php echo htmlspecialchars($stock['nama']); ?></strong></td>
                        </tr>
                        <tr>
                            <th>Type:</th>
                            <td><span class="badge bg-info"><?php echo strtoupper(htmlspecialchars($stock['type'])); ?></span></td>
                        </tr>
                        <tr>
                            <th>Tanggal Exp:</th>
                            <td><span class="text-danger"><i class="bi bi-calendar-x"></i> <?php echo htmlspecialchars($stock['tanggal_exp']); ?></span></td>
                        </tr>
                        <tr>
                            <th>Stock Tersedia:</th>
                            <td><span class="badge bg-success fs-6"><?php echo htmlspecialchars($stock['qty']); ?> unit</span></td>
                        </tr>
                    </table>
                    
                    <hr>
                    
                    <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menarik produk ini?');">
                        <div class="mb-3">
                            <label class="form-label">Jumlah yang Ditarik <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-lg" name="qty" 
                                   min="1" max="<?php echo $stock['qty']; ?>" 
                                   value="<?php echo $stock['qty']; ?>" required>
                            <small class="text-muted">Maksimal: <?php echo $stock['qty']; ?> unit</small>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger btn-lg">
                                <i class="bi bi-box-arrow-right"></i> Tarik Produk
                            </button>
                            <a href="penarikan.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
