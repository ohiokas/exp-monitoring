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

// Get stocks
$stmt = $conn->prepare("SELECT * FROM product_stock WHERE product_id = ? ORDER BY tanggal_exp ASC");
$stmt->bind_param("i", $id);
$stmt->execute();
$stocks = $stmt->get_result();

$pageTitle = 'Detail Product';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-box-seam"></i> Detail Product</h1>
        <p class="text-muted">Informasi lengkap produk</p>
    </div>
    
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Informasi Produk</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><strong>Barcode:</strong></td>
                                    <td><?php echo htmlspecialchars($product['barcode']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Nama:</strong></td>
                                    <td><?php echo htmlspecialchars($product['nama']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Type:</strong></td>
                                    <td>
                                        <span class="badge bg-<?php echo $product['type'] === 'local' ? 'info' : 'warning'; ?>">
                                            <?php echo strtoupper($product['type']); ?>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5 class="mb-3">Stock & Expired Date</h5>
                    
                    <?php if ($stocks->num_rows > 0): ?>
                        <?php while ($stock = $stocks->fetch_assoc()): ?>
                            <div class="stock-item">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <p class="mb-1"><strong>Quantity:</strong> <?php echo number_format($stock['qty']); ?></p>
                                        <p class="mb-0"><strong>Expired Date:</strong> <?php echo date('d/m/Y', strtotime($stock['tanggal_exp'])); ?></p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <a href="edit_stock.php?id=<?php echo $stock['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <button onclick="confirmDelete('delete_stock_direct.php?id=<?php echo $stock['id']; ?>&product_id=<?php echo $id; ?>')" 
                                                class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> Belum ada stock untuk produk ini
                        </div>
                    <?php endif; ?>
                    
                    <div class="mt-4">
                        <a href="add_stock_direct.php?product_id=<?php echo $id; ?>" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Tambah Stock
                        </a>
                        <a href="edit_product.php?id=<?php echo $id; ?>" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit Produk
                        </a>
                        <a href="list_product.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
include '../includes/footer.php';
?>
