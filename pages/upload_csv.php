<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$success = '';
$error = '';
$imported = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file'];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Error uploading file!';
    } elseif (pathinfo($file['name'], PATHINFO_EXTENSION) !== 'csv') {
        $error = 'File harus berformat CSV!';
    } else {
        $conn = getConnection();
        
        if (($handle = fopen($file['tmp_name'], 'r')) !== FALSE) {
            // Skip header row
            $header = fgetcsv($handle, 1000, ',');
            
            while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                if (count($data) >= 5) {
                    $barcode = trim($data[0]);
                    $nama = trim($data[1]);
                    $type = strtolower(trim($data[2]));
                    $qty = intval($data[3]);
                    $tanggal_exp = trim($data[4]);
                    
                    if (empty($barcode) || empty($nama) || empty($type) || $qty <= 0 || empty($tanggal_exp)) {
                        continue;
                    }
                    
                    // Validate type
                    if (!in_array($type, ['local', 'import'])) {
                        continue;
                    }
                    
                    // Check if product exists
                    $stmt = $conn->prepare("SELECT id FROM products WHERE barcode = ?");
                    $stmt->bind_param("s", $barcode);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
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
                        $imported++;
                    }
                }
            }
            
            fclose($handle);
            $success = "Berhasil import $imported produk dari CSV!";
        } else {
            $error = 'Gagal membaca file CSV!';
        }
        
        $conn->close();
    }
}

$pageTitle = 'Upload CSV';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-file-earmark-arrow-up"></i> Upload CSV</h1>
        <p class="text-muted">Import data produk dari file CSV</p>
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
                    
                    <div class="alert alert-info">
                        <h5><i class="bi bi-info-circle"></i> Format CSV</h5>
                        <p class="mb-2">File CSV harus memiliki kolom berikut (dengan header):</p>
                        <ol class="mb-2">
                            <li><strong>Barcode</strong> - Kode barcode produk</li>
                            <li><strong>Nama</strong> - Nama produk</li>
                            <li><strong>Type</strong> - local atau import</li>
                            <li><strong>Qty</strong> - Jumlah quantity</li>
                            <li><strong>Tanggal_Exp</strong> - Format: YYYY-MM-DD</li>
                        </ol>
                        <p class="mb-0"><strong>Contoh:</strong></p>
                        <code>Barcode,Nama,Type,Qty,Tanggal_Exp<br>
                        123456789,Produk A,local,100,2024-12-31<br>
                        987654321,Produk B,import,50,2025-06-30</code>
                    </div>
                    
                    <form method="POST" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="csv_file" class="form-label">Pilih File CSV <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="csv_file" name="csv_file" accept=".csv" required>
                            <div class="invalid-feedback">File CSV harus dipilih!</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-upload"></i> Upload & Import
                            </button>
                            <a href="dashboard.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                            </a>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <a href="../assets/sample.csv" class="btn btn-outline-success" download>
                            <i class="bi bi-download"></i> Download Sample CSV
                        </a>
                    </div>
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

<?php include '../includes/footer.php'; ?>
