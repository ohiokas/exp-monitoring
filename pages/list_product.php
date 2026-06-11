<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$conn = getConnection();

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchCondition = '';
$searchParam = '';

if (!empty($search)) {
    $searchCondition = " WHERE p.barcode LIKE ? OR p.nama LIKE ?";
    $searchParam = "%$search%";
}

// Get total records
$countQuery = "SELECT COUNT(DISTINCT p.id) as total FROM products p" . $searchCondition;
if (!empty($search)) {
    $stmt = $conn->prepare($countQuery);
    $stmt->bind_param("ss", $searchParam, $searchParam);
    $stmt->execute();
    $totalRecords = $stmt->get_result()->fetch_assoc()['total'];
} else {
    $totalRecords = $conn->query($countQuery)->fetch_assoc()['total'];
}

$totalPages = ceil($totalRecords / $limit);

// Get products with stock info
$query = "SELECT p.id, p.barcode, p.nama, p.type, 
          (SELECT SUM(qty) FROM product_stock WHERE product_id = p.id) as total_qty,
          (SELECT MIN(tanggal_exp) FROM product_stock WHERE product_id = p.id) as nearest_exp
          FROM products p" . $searchCondition . "
          ORDER BY p.nama ASC
          LIMIT ? OFFSET ?";

$stmt = $conn->prepare($query);
if (!empty($search)) {
    $stmt->bind_param("ssii", $searchParam, $searchParam, $limit, $offset);
} else {
    $stmt->bind_param("ii", $limit, $offset);
}
$stmt->execute();
$result = $stmt->get_result();

$pageTitle = 'List Product';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-list-ul"></i> List All Product</h1>
        <p class="text-muted">Daftar semua produk yang terdaftar</p>
    </div>
    
    <div class="card shadow">
        <div class="card-body">
            <!-- Search Bar -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form method="GET" action="" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" 
                               placeholder="Cari barcode atau nama produk..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari
                        </button>
                        <?php if (!empty($search)): ?>
                            <a href="list_product.php" class="btn btn-secondary ms-2">
                                <i class="bi bi-x"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="col-md-6 text-end">
                    <a href="add_product.php" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Produk
                    </a>
                </div>
            </div>
            
            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Barcode</th>
                            <th>Nama</th>
                            <th>Type</th>
                            <th>Total Qty</th>
                            <th>Nearest Exp</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = $offset + 1; ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['barcode']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $row['type'] === 'local' ? 'info' : 'warning'; ?>">
                                            <?php echo strtoupper($row['type']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($row['total_qty'] ?? 0); ?></td>
                                    <td>
                                        <?php if ($row['nearest_exp']): ?>
                                            <?php echo date('d/m/Y', strtotime($row['nearest_exp'])); ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="detail_product.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-sm btn-info btn-action" title="Lihat Detail">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        <a href="edit_product.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-sm btn-warning btn-action" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button onclick="confirmDelete('delete_product.php?id=<?php echo $row['id']; ?>')" 
                                                class="btn btn-sm btn-danger btn-action" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    <i class="bi bi-inbox"></i> Tidak ada data produk
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">
                                <i class="bi bi-chevron-left"></i> Previous
                            </a>
                        </li>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == 1 || $i == $totalPages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">
                                Next <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
            
            <div class="text-center text-muted">
                <small>Menampilkan <?php echo $offset + 1; ?> - <?php echo min($offset + $limit, $totalRecords); ?> dari <?php echo $totalRecords; ?> produk</small>
            </div>
        </div>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
include '../includes/footer.php';
?>
