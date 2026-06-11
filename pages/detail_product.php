<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$pageTitle = 'Detail Produk';
$conn = getConnection();

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header('Location: list_product.php');
    exit;
}

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header('Location: list_product.php');
    exit;
}

// Fetch all stocks for this product
$stmt = $conn->prepare("
    SELECT * FROM product_stock 
    WHERE product_id = ? 
    ORDER BY tanggal_exp ASC
");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$stocks = [];
while ($row = $result->fetch_assoc()) {
    $stocks[] = $row;
}

// Calculate total quantity
$total_qty = 0;
$expired_qty = 0;
$near_expiry_qty = 0;
$good_qty = 0;

$today = new DateTime();
$near_expiry_date = (new DateTime())->modify('+30 days');

foreach ($stocks as $stock) {
    $total_qty += $stock['qty'];
    $exp_date = new DateTime($stock['tanggal_exp']);
    
    if ($exp_date < $today) {
        $expired_qty += $stock['qty'];
    } elseif ($exp_date <= $near_expiry_date) {
        $near_expiry_qty += $stock['qty'];
    } else {
        $good_qty += $stock['qty'];
    }
}

include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-box-seam"></i> Detail Produk</h1>
                <p class="text-muted">Informasi lengkap produk dan stock</p>
            </div>
            <div>
                <a href="list_product.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Product Information Card -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Produk</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Barcode</label>
                        <h4 class="mb-0"><?= htmlspecialchars($product['barcode']) ?></h4>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label class="text-muted small">Nama Produk</label>
                        <h5 class="mb-0"><?= htmlspecialchars($product['nama']) ?></h5>
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-muted small">Type</label>
                        <h5 class="mb-0">
                            <span class="badge bg-info"><?= strtoupper(htmlspecialchars($product['type'])) ?></span>
                        </h5>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label class="text-muted small">Tanggal Dibuat</label>
                        <p class="mb-0">
                            <i class="bi bi-calendar-plus"></i> 
                            <?= date('d M Y, H:i', strtotime($product['created_at'])) ?>
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-muted small">Terakhir Diupdate</label>
                        <p class="mb-0">
                            <i class="bi bi-calendar-check"></i> 
                            <?= date('d M Y, H:i', strtotime($product['updated_at'])) ?>
                        </p>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <a href="scan_product.php?barcode=<?= urlencode($product['barcode']) ?>" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Tambah Stock
                        </a>
                        <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit Produk
                        </a>
                        <button class="btn btn-danger" onclick="deleteProduct(<?= $product['id'] ?>)">
                            <i class="bi bi-trash"></i> Hapus Produk
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Summary Card -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Ringkasan Stock</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h2 class="mb-0 text-primary"><?= $total_qty ?></h2>
                                <small class="text-muted">Total Qty</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h2 class="mb-0 text-success"><?= $good_qty ?></h2>
                                <small class="text-muted">Bagus</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h2 class="mb-0 text-warning"><?= $near_expiry_qty ?></h2>
                                <small class="text-muted">Hampir Exp</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h2 class="mb-0 text-danger"><?= $expired_qty ?></h2>
                                <small class="text-muted">Expired</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock Details Card -->
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Detail Stock & Expired Date</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($stocks)): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> 
                            Belum ada stock untuk produk ini.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="10%">No</th>
                                        <th width="20%">Quantity</th>
                                        <th width="30%">Tanggal Expired</th>
                                        <th width="20%">Status</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    foreach ($stocks as $stock): 
                                        $exp_date = new DateTime($stock['tanggal_exp']);
                                        $diff_days = $today->diff($exp_date)->days;
                                        $is_past = $exp_date < $today;
                                        
                                        // Determine status
                                        if ($is_past) {
                                            $status_class = 'danger';
                                            $status_icon = 'x-circle';
                                            $status_text = 'EXPIRED';
                                            $row_class = 'table-danger';
                                        } elseif ($exp_date <= $near_expiry_date) {
                                            $status_class = 'warning';
                                            $status_icon = 'exclamation-triangle';
                                            $status_text = 'Hampir Exp (' . $diff_days . ' hari)';
                                            $row_class = 'table-warning';
                                        } else {
                                            $status_class = 'success';
                                            $status_icon = 'check-circle';
                                            $status_text = 'Bagus (' . $diff_days . ' hari)';
                                            $row_class = '';
                                        }
                                    ?>
                                    <tr class="<?= $row_class ?>">
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <strong class="fs-5"><?= $stock['qty'] ?></strong>
                                        </td>
                                        <td>
                                            <i class="bi bi-calendar-event"></i>
                                            <?= date('d M Y', strtotime($stock['tanggal_exp'])) ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $status_class ?>">
                                                <i class="bi bi-<?= $status_icon ?>"></i>
                                                <?= $status_text ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-warning" onclick="editStock(<?= $stock['id'] ?>, <?= $stock['qty'] ?>, '<?= $stock['tanggal_exp'] ?>')">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-danger" onclick="deleteStock(<?= $stock['id'] ?>)">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="1">Total</th>
                                        <th><strong class="fs-5"><?= $total_qty ?></strong></th>
                                        <th colspan="3"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Stock -->
<div class="modal fade" id="editStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editStockForm">
                <div class="modal-body">
                    <input type="hidden" id="editStockId" name="stock_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="editQty" name="qty" min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tanggal Expired</label>
                        <input type="date" class="form-control" id="editTanggalExp" name="tanggal_exp" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function editStock(stockId, qty, tanggalExp) {
    document.getElementById('editStockId').value = stockId;
    document.getElementById('editQty').value = qty;
    document.getElementById('editTanggalExp').value = tanggalExp;
    new bootstrap.Modal(document.getElementById('editStockModal')).show();
}

function deleteStock(stockId) {
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Hapus stock ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading();
            fetch('api/delete_stock.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ stock_id: stockId })
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showSuccess('Stock berhasil dihapus');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showError(data.message);
                }
            });
        }
    });
}

function deleteProduct(productId) {
    Swal.fire({
        title: 'Konfirmasi Hapus Produk',
        text: 'Semua stock produk ini juga akan dihapus! Yakin?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus Semua!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading();
            fetch('api/delete_product.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ product_id: productId })
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showSuccess('Produk berhasil dihapus');
                    setTimeout(() => window.location.href = 'list_product.php', 1000);
                } else {
                    showError(data.message);
                }
            });
        }
    });
}

document.getElementById('editStockForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    showLoading();
    fetch('api/update_stock.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('editStockModal')).hide();
            showSuccess('Stock berhasil diupdate');
            setTimeout(() => location.reload(), 1000);
        } else {
            showError(data.message);
        }
    });
});
</script>

<?php
$conn->close();
?>
