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

// Get product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header('Location: list_product.php');
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $type = $_POST['type'] ?? '';
    
    if (empty($nama) || empty($type)) {
        $error = 'Semua field harus diisi!';
    } else {
        $stmt = $conn->prepare("UPDATE products SET nama = ?, type = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nama, $type, $id);
        
        if ($stmt->execute()) {
            $success = 'Produk berhasil diupdate!';
            $product['nama'] = $nama;
            $product['type'] = $type;
        } else {
            $error = 'Gagal mengupdate produk!';
        }
    }
}

$pageTitle = 'Edit Product';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-pencil"></i> Edit Product</h1>
        <p class="text-muted">Edit informasi produk</p>
    </div>
    
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow">
                <div class="card-body">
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
                            <label class="form-label">Barcode</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($product['barcode']); ?>" disabled>
                            <small class="text-muted">Barcode tidak dapat diubah</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" required
                                   value="<?php echo htmlspecialchars($product['nama']); ?>">
                            <div class="invalid-feedback">Nama produk harus diisi!</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Pilih Type</option>
                                <option value="local" <?php echo $product['type'] === 'local' ? 'selected' : ''; ?>>Local</option>
                                <option value="import" <?php echo $product['type'] === 'import' ? 'selected' : ''; ?>>Import</option>
                            </select>
                            <div class="invalid-feedback">Type harus dipilih!</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save"></i> Update Produk
                            </button>
                            <a href="view_product.php?id=<?php echo $id; ?>" class="btn btn-secondary">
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
