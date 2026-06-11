<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$conn = getConnection();

// Pagination
$limit = 15;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Get total records
$totalRecords = $conn->query("SELECT COUNT(*) as total FROM penarikan")->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $limit);

// Get riwayat penarikan
$query = "SELECT p.*, u.nama as user_nama 
          FROM penarikan p
          JOIN users u ON p.user_id = u.id
          ORDER BY p.tanggal_penarikan DESC
          LIMIT ? OFFSET ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$pageTitle = 'Riwayat Penarikan';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-clock-history"></i> Riwayat Penarikan</h1>
        <p class="text-muted">History penarikan produk expired</p>
    </div>
    
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Penarikan</th>
                            <th>Barcode</th>
                            <th>Nama Produk</th>
                            <th>Type</th>
                            <th>Qty Ditarik</th>
                            <th>Tanggal Exp</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = $offset + 1; ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_penarikan'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['barcode']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $row['type'] === 'local' ? 'info' : 'warning'; ?>">
                                            <?php echo strtoupper($row['type']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($row['qty']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_exp'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['user_nama']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    <i class="bi bi-inbox"></i> Belum ada riwayat penarikan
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
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>">
                                <i class="bi bi-chevron-left"></i> Previous
                            </a>
                        </li>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == 1 || $i == $totalPages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>">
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
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>">
                                Next <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
            
            <div class="text-center text-muted">
                <small>Menampilkan <?php echo $offset + 1; ?> - <?php echo min($offset + $limit, $totalRecords); ?> dari <?php echo $totalRecords; ?> riwayat</small>
            </div>
        </div>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
include '../includes/footer.php';
?>
