<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header('Location: list_product.php');
    exit;
}

$conn = getConnection();

// Get stock
$stmt = $conn->prepare("SELECT ps.*, p.nama, p.barcode FROM product_stock ps JOIN products p ON ps.product_id = p.id WHERE ps.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stock = $stmt->get_result()->fetch_assoc();

if (!$stock) {
    header('Location: list_product.php');
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = $_POST['qty'] ?? 0;
    $tanggal_exp = $_POST['tanggal_exp'] ?? '';
    
    if (empty($qty) || empty($tanggal_exp)) {
        $error = 'Semua field harus diisi!';
    } else {
        $stmt = $conn->prepare("UPDATE product_stock SET qty = ?, tanggal_exp = ? WHERE id = ?");
        $stmt->bind_param("isi", $qty, $tanggal_exp, $id);
        
        if ($stmt->execute()) {
            $success = 'Stock berhasil diupdate!';
            header('refresh:1;url=view_product.php?id=' . $stock['product_id']);
        } else {
            $error = 'Gagal mengupdate stock!';
        }
    }
}

$pageTitle = 'Edit Stock';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-pencil"></i> Edit Stock</h1>
        <p class="text-muted">Edit quantity dan tanggal expired</p>
    </div>
    
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow">
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Produk:</strong> <?php echo htmlspecialchars($stock['nama']); ?><br>
                        <strong>Barcode:</strong> <?php echo htmlspecialchars($stock['barcode']); ?>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="qty" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="qty" name="qty" min="1" required
                                   value="<?php echo htmlspecialchars($stock['qty']); ?>">
                            <div class="invalid-feedback">Quantity harus diisi!</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tanggal_exp" class="form-label">Tanggal Expired <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_exp" name="tanggal_exp" required
                                   value="<?php echo htmlspecialchars($stock['tanggal_exp']); ?>">
                            <div class="invalid-feedback">Tanggal expired harus diisi!</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save"></i> Update Stock
                            </button>
                            <a href="view_product.php?id=<?php echo $stock['product_id']; ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>

<?php
$stmt->close();
$conn->close();
include '../includes/footer.php';
?>
