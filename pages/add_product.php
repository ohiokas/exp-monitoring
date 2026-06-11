<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $barcode = trim($_POST['barcode'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $type = $_POST['type'] ?? '';
    $qty = $_POST['qty'] ?? 0;
    $tanggal_exp = $_POST['tanggal_exp'] ?? '';
    
    if (empty($barcode) || empty($nama) || empty($type) || empty($qty) || empty($tanggal_exp)) {
        $error = 'Semua field harus diisi!';
    } else {
        $conn = getConnection();
        
        // Check if product exists
        $stmt = $conn->prepare("SELECT id FROM products WHERE barcode = ?");
        $stmt->bind_param("s", $barcode);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Product exists, add stock
            $product = $result->fetch_assoc();
            $product_id = $product['id'];
        } else {
            // Create new product
            $stmt = $conn->prepare("INSERT INTO products (barcode, nama, type) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $barcode, $nama, $type);
            $stmt->execute();
            $product_id = $conn->insert_id;
        }
        
        // Add stock
        $stmt = $conn->prepare("INSERT INTO product_stock (product_id, barcode, qty, tanggal_exp) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isis", $product_id, $barcode, $qty, $tanggal_exp);
        
        if ($stmt->execute()) {
            $success = 'Produk berhasil ditambahkan!';
            $_POST = []; // Clear form
        } else {
            $error = 'Gagal menambahkan produk!';
        }
        
        $stmt->close();
        $conn->close();
    }
}

$pageTitle = 'Tambah Product';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-plus-circle"></i> Tambah Product</h1>
        <p class="text-muted">Input produk baru secara manual</p>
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
                            <label for="barcode" class="form-label">Barcode <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="barcode" name="barcode" required
                                   value="<?php echo htmlspecialchars($_POST['barcode'] ?? ''); ?>"
                                   autocomplete="off">
                            <div class="invalid-feedback">Barcode harus diisi!</div>
                            <small class="text-muted" id="barcode-status"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama-display" required
                                   value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>"
                                   readonly>
                            <input type="hidden" id="nama" name="nama" value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>">
                            <div class="invalid-feedback">Nama produk harus diisi!</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="type" name="type" required disabled>
                                <option value="">Pilih Type</option>
                                <option value="local" <?php echo (isset($_POST['type']) && $_POST['type'] === 'local') ? 'selected' : ''; ?>>Local</option>
                                <option value="import" <?php echo (isset($_POST['type']) && $_POST['type'] === 'import') ? 'selected' : ''; ?>>Import</option>
                            </select>
                            <div class="invalid-feedback">Type harus dipilih!</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="qty" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="qty" name="qty" min="1" required
                                   value="<?php echo htmlspecialchars($_POST['qty'] ?? ''); ?>">
                            <div class="invalid-feedback">Quantity harus diisi!</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tanggal_exp" class="form-label">Tanggal Expired <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_exp" name="tanggal_exp" required
                                   value="<?php echo htmlspecialchars($_POST['tanggal_exp'] ?? ''); ?>">
                            <div class="invalid-feedback">Tanggal expired harus diisi!</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save"></i> Simpan Produk
                            </button>
                            <a href="list_product.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke List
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
            // Enable disabled fields before validation
            const typeSelect = document.getElementById('type');
            typeSelect.removeAttribute('disabled');
            
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
    
    // Auto-fill product data based on barcode
    const barcodeInput = document.getElementById('barcode');
    const namaDisplay = document.getElementById('nama-display');
    const namaInput = document.getElementById('nama');
    const typeSelect = document.getElementById('type');
    const barcodeStatus = document.getElementById('barcode-status');
    let debounceTimer;
    
    barcodeInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const barcode = this.value.trim();
        
        if (barcode.length === 0) {
            resetForm();
            return;
        }
        
        // Debounce untuk menghindari terlalu banyak request
        debounceTimer = setTimeout(() => {
            fetchProductData(barcode);
        }, 500);
    });
    
    function fetchProductData(barcode) {
        barcodeStatus.textContent = 'Mencari produk...';
        barcodeStatus.className = 'text-muted';
        
        fetch(`../api/get_product_by_barcode.php?barcode=${encodeURIComponent(barcode)}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Product found - auto fill
                    namaDisplay.value = data.data.nama;
                    namaInput.value = data.data.nama;
                    typeSelect.value = data.data.type;
                    
                    barcodeStatus.textContent = '✓ Produk ditemukan - Nama dan Type terisi otomatis';
                    barcodeStatus.className = 'text-success';
                    
                    // Focus ke quantity field
                    document.getElementById('qty').focus();
                } else {
                    // Product not found - allow manual input
                    resetForm();
                    barcodeStatus.textContent = '⚠ Produk baru - Silakan isi Nama dan Type';
                    barcodeStatus.className = 'text-warning';
                    
                    // Enable manual input for new product
                    namaDisplay.removeAttribute('readonly');
                    typeSelect.removeAttribute('disabled');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                barcodeStatus.textContent = '✗ Gagal mengambil data produk';
                barcodeStatus.className = 'text-danger';
                resetForm();
            });
    }
    
    function resetForm() {
        namaDisplay.value = '';
        namaInput.value = '';
        typeSelect.value = '';
        barcodeStatus.textContent = '';
        
        // Enable fields for manual input
        namaDisplay.removeAttribute('readonly');
        typeSelect.removeAttribute('disabled');
    }
    
    // Sync nama-display with hidden nama input when manually edited
    namaDisplay.addEventListener('input', function() {
        namaInput.value = this.value;
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
