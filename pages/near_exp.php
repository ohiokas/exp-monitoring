<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$conn = getConnection();

// Get products near expiration
$query = "SELECT p.barcode, p.nama, p.type, ps.qty, ps.tanggal_exp,
          DATEDIFF(ps.tanggal_exp, CURDATE()) as days_left
          FROM product_stock ps
          JOIN products p ON ps.product_id = p.id
          WHERE ps.tanggal_exp >= CURDATE()
          AND ps.tanggal_exp <= DATE_ADD(CURDATE(), INTERVAL 3 MONTH)
          ORDER BY ps.tanggal_exp ASC";

$result = $conn->query($query);

function getStatusClass($type, $daysLeft) {
    if ($type === 'import') {
        if ($daysLeft <= 30) return 'status-red';
    } else { // local
        if ($daysLeft <= 30) return 'status-red';
        if ($daysLeft <= 60) return 'status-orange';
        if ($daysLeft <= 90) return 'status-yellow';
    }
    return 'status-green';
}

function getStatusText($type, $daysLeft) {
    if ($type === 'import') {
        if ($daysLeft <= 30) return 'KRITIS (H-1 Bulan)';
    } else {
        if ($daysLeft <= 30) return 'KRITIS (H-1 Bulan)';
        if ($daysLeft <= 60) return 'PERINGATAN (H-2 Bulan)';
        if ($daysLeft <= 90) return 'PERHATIAN (H-3 Bulan)';
    }
    return 'AMAN';
}

$pageTitle = 'Product Near Exp';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-exclamation-triangle"></i> Product Near Expired</h1>
        <p class="text-muted">Produk yang mendekati tanggal kedaluwarsa</p>
    </div>
    
    <div class="card shadow mb-4">
        <div class="card-body">
            <h5 class="mb-3">Keterangan Status:</h5>
            <div class="row">
                <div class="col-md-6">
                    <h6>Local Product:</h6>
                    <ul>
                        <li><span class="badge status-yellow">KUNING</span> - H-3 Bulan (61-90 hari)</li>
                        <li><span class="badge status-orange">ORANYE</span> - H-2 Bulan (31-60 hari)</li>
                        <li><span class="badge status-red">MERAH</span> - H-1 Bulan (≤30 hari)</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Import Product:</h6>
                    <ul>
                        <li><span class="badge status-red">MERAH</span> - H-1 Bulan (≤30 hari)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Barcode</th>
                            <th>Nama</th>
                            <th>Type</th>
                            <th>Qty</th>
                            <th>Tanggal Exp</th>
                            <th>Sisa Hari</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <?php 
                                $statusClass = getStatusClass($row['type'], $row['days_left']);
                                $statusText = getStatusText($row['type'], $row['days_left']);
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['barcode']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $row['type'] === 'local' ? 'info' : 'warning'; ?>">
                                            <?php echo strtoupper($row['type']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($row['qty']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_exp'])); ?></td>
                                    <td><?php echo $row['days_left']; ?> hari</td>
                                    <td>
                                        <span class="badge badge-status <?php echo $statusClass; ?>">
                                            <?php echo $statusText; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    <i class="bi bi-inbox"></i> Tidak ada produk yang mendekati expired
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>
