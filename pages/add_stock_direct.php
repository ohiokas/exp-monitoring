<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$conn = getConnection();
$product = null;
$product_id = 0;
$barcode = '';
$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $barcode = trim($_POST['barcode'] ?? '');
    $qty = $_POST['qty'] ?? 0;
    $tanggal_exp = $_POST['tanggal_exp'] ?? '';
    $product_id = intval($_POST['product_id'] ?? 0);
    
    if (empty($barcode) || empty($qty) || empty($tanggal_exp)) {
        $error = 'Semua field harus diisi!';
    } else {
        // If product_id is not provided, try to get it from barcode
        if ($product_id <= 0) {
            $stmt = $conn->prepare("SELECT id FROM products WHERE barcode = ?");
            $stmt->bind_param("s", $barcode);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
                $product_id = $product['id'];
            }
            $stmt->close();
        }
        
        if ($product_id <= 0) {
            $error = 'Produk tidak ditemukan. Silakan cek barcode atau tambahkan produk terlebih dahulu.';
        } else {
            $stmt = $conn->prepare("INSERT INTO product_stock (product_id, barcode, qty, tanggal_exp) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isis", $product_id, $barcode, $qty, $tanggal_exp);
            
            if ($stmt->execute()) {
                $success = 'Stock berhasil ditambahkan!';
                // Reset form after successful submission
                $barcode = '';
                $product_id = 0;
                $product = null;
            } else {
                $error = 'Gagal menambahkan stock: ' . $conn->error;
            }
            $stmt->close();
        }
    }
} else {
    // Handle direct link with product_id
    $product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
    if ($product_id > 0) {
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();
            $barcode = $product['barcode'];
        } else {
            $error = 'Produk tidak ditemukan';
            header('Location: list_product.php');
            exit;
        }
        $stmt->close();
    }
}

$pageTitle = 'Tambah Stock';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-plus-circle"></i> Tambah Stock</h1>
        <p class="text-muted">Tambah quantity dan tanggal expired baru</p>
    </div>
    
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow">
                <div class="card-body">
                    <?php if ($product): ?>
                    <div class="alert alert-info" id="productInfo">
                        <strong>Produk:</strong> <span id="productName"><?php echo htmlspecialchars($product['nama']); ?></span><br>
                        <strong>Barcode:</strong> <span id="productBarcode"><?php echo htmlspecialchars($product['barcode']); ?></span><br>
                        <strong>Tipe:</strong> <span id="productType"><?php echo htmlspecialchars($product['type']); ?></span>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning" id="productInfo" style="display: none;">
                        <strong>Produk:</strong> <span id="productName"></span><br>
                        <strong>Barcode:</strong> <span id="productBarcode"></span><br>
                        <strong>Tipe:</strong> <span id="productType"></span>
                    </div>
                    <?php endif; ?>
                    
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
                    
                    <form method="POST" action="" class="needs-validation" id="stockForm" novalidate>
                        <div class="mb-3">
                            <label for="barcode" class="form-label">Barcode <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="barcode" name="barcode" 
                                       value="<?php echo htmlspecialchars($barcode); ?>" 
                                       placeholder="Scan atau masukkan barcode" required
                                       autofocus>
                                <button class="btn btn-outline-secondary" type="button" id="scanBarcode">
                                    <i class="bi bi-upc-scan"></i> Scan
                                </button>
                            </div>
                            <div class="form-text">Gunakan scanner barcode atau masukkan secara manual</div>
                            <div class="invalid-feedback">Barcode harus diisi!</div>
                        </div>
                        
                        <input type="hidden" id="product_id" name="product_id" value="<?php echo $product_id; ?>">
                        
                        <div class="mb-3">
                            <label for="qty" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="qty" name="qty" min="1" value="1" required>
                            <div class="invalid-feedback">Quantity harus diisi!</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tanggal_exp" class="form-label">Tanggal Expired <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_exp" name="tanggal_exp" required>
                            <div class="invalid-feedback">Tanggal expired harus diisi!</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                <i class="bi bi-save"></i> Simpan Stock
                            </button>
                            <a href="list_product.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Produk
                            </a>
                        </div>
                    </form>
                    
                    <!-- Modal for Barcode Scanner -->
                    <div class="modal fade" id="scannerModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Scan Barcode</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div id="scanner-container" style="width: 100%; height: 400px; border: 2px dashed #ccc; margin-bottom: 15px;">
                                        <video id="scanner-video" style="width: 100%; height: 100%; object-fit: cover;"></video>
                                    </div>
                                    <div id="scanner-status" class="alert alert-info">Arahkan kamera ke barcode produk</div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
let html5QrCode = null;
let scannerActive = false;

// Initialize form validation
(function() {
    'use strict';
    const form = document.getElementById('stockForm');
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropidity();
            }
            form.classList.add('was-validated');
        }, false);
    }
})();

// Handle barcode input change
document.getElementById('barcode').addEventListener('change', function() {
    const barcode = this.value.trim();
    if (barcode) {
        fetchProductByBarcode(barcode);
    }
});

// Handle scan barcode button click
document.getElementById('scanBarcode').addEventListener('click', function() {
    const scannerModal = new bootstrap.Modal(document.getElementById('scannerModal'));
    scannerModal.show();
    
    // Initialize scanner when modal is shown
    document.getElementById('scannerModal').addEventListener('shown.bs.modal', function() {
        startScanner();
    });
    
    // Stop scanner when modal is hidden
    document.getElementById('scannerModal').addEventListener('hidden.bs.modal', function() {
        stopScanner();
    });
});

// Function to fetch product by barcode
function fetchProductByBarcode(barcode) {
    if (!barcode) return;
    
    const productInfo = document.getElementById('productInfo');
    const submitBtn = document.getElementById('submitBtn');
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memeriksa barcode...';
    
    fetch(`/brokeup/api/get_product_by_barcode.php?barcode=${encodeURIComponent(barcode)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                const product = data.data;
                document.getElementById('productName').textContent = product.nama;
                document.getElementById('productBarcode').textContent = product.barcode;
                document.getElementById('productType').textContent = product.type || '-';
                document.getElementById('product_id').value = product.id;
                productInfo.style.display = 'block';
                
                // Focus on quantity field
                document.getElementById('qty').focus();
            } else {
                productInfo.style.display = 'none';
                document.getElementById('product_id').value = '';
                alert(data.message || 'Produk tidak ditemukan. Pastikan barcode sudah terdaftar.');
                document.getElementById('barcode').focus();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memeriksa barcode');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-save"></i> Simpan Stock';
        });
}

// Barcode scanner functions
function startScanner() {
    const videoElement = document.getElementById('scanner-video');
    const statusElement = document.getElementById('scanner-status');
    
    html5QrCode = new Html5Qrcode('scanner-video');
    
    html5QrCode.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: { width: 250, height: 100 }
        },
        (decodedText, decodedResult) => {
            // Handle on success condition with the decoded text or result.
            console.log(`Scan result: ${decodedText}`, decodedResult);
            
            // Stop scanner
            stopScanner();
            
            // Close modal
            const scannerModal = bootstrap.Modal.getInstance(document.getElementById('scannerModal'));
            scannerModal.hide();
            
            // Set barcode value and trigger change event
            const barcodeInput = document.getElementById('barcode');
            barcodeInput.value = decodedText;
            barcodeInput.dispatchEvent(new Event('change'));
            
            // Focus on quantity field
            document.getElementById('qty').focus();
        },
        (errorMessage) => {
            // Handle any error
            statusElement.textContent = `Pemindaian: ${errorMessage}`;
        }
    )
    .then(() => {
        scannerActive = true;
        statusElement.textContent = 'Arahkan kamera ke barcode produk';
    })
    .catch((err) => {
        console.error('Error starting scanner:', err);
        statusElement.textContent = `Gagal memulai kamera: ${err}`;
    });
}

function stopScanner() {
    if (html5QrCode && scannerActive) {
        html5QrCode.stop().then(ignore => {
            console.log('QR Code scanning stopped.');
            scannerActive = false;
        }).catch(err => {
            console.error('Error stopping scanner:', err);
        });
    }
}

// Set default date to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 30); // Default to 30 days from now
    
    const dd = String(tomorrow.getDate()).padStart(2, '0');
    const mm = String(tomorrow.getMonth() + 1).padStart(2, '0');
    const yyyy = tomorrow.getFullYear();
    
    document.getElementById('tanggal_exp').value = `${yyyy}-${mm}-${dd}`;
    
    // Focus on barcode input if empty
    if (!document.getElementById('barcode').value) {
        document.getElementById('barcode').focus();
    }
});
</script>

<?php
$stmt->close();
$conn->close();
include '../includes/footer.php';
?>
