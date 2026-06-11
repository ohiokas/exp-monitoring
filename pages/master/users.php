<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireMaster();

$pageTitle = 'Kelola User';
$conn = getConnection();

// Get all staff users
$users = $conn->query("
    SELECT u.*, 
           COUNT(p.id) as pic_count,
           GROUP_CONCAT(c.nama SEPARATOR ', ') as kategori_names
    FROM users u
    LEFT JOIN pic p ON u.id = p.user_id AND p.is_active = TRUE
    LEFT JOIN categories c ON p.kategori_id = c.id
    WHERE u.role = 'staff'
    GROUP BY u.id
    ORDER BY u.created_at DESC
");

$conn->close();
include '../../includes/header.php';
?>

<style>
    .user-table {
        border-radius: 10px;
        overflow: hidden;
    }
    
    .user-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .badge-pic {
        background: #28a745;
    }
    
    .badge-staff {
        background: #6c757d;
    }
    
    .kategori-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 3px;
    }
    
    .kategori-badge {
        background: #e9ecef;
        color: #495057;
        padding: 2px 6px;
        border-radius: 10px;
        font-size: 11px;
    }
    
    .action-buttons .btn {
        padding: 4px 8px;
        font-size: 12px;
    }
</style>

<div class="container content-wrapper">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-people"></i> Kelola User</h1>
                <p class="text-muted">Kelola semua user staff dalam sistem</p>
            </div>
            <a href="add_staff.php" class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Tambah Staff
            </a>
        </div>
    </div>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>
    
    <div class="card shadow">
        <div class="card-body">
            <?php if ($users->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover user-table">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Nama</th>
                                <th width="15%">NIK</th>
                                <th width="10%">Role</th>
                                <th width="25%">Kategori PIC</th>
                                <th width="15%">Tanggal Daftar</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php while ($user = $users->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($user['nama']); ?></strong>
                                    </td>
                                    <td>
                                        <code><?php echo htmlspecialchars($user['nik']); ?></code>
                                    </td>
                                    <td>
                                        <?php if ($user['is_pic']): ?>
                                            <span class="badge badge-pic">PIC</span>
                                        <?php else: ?>
                                            <span class="badge badge-staff">Staff</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user['pic_count'] > 0): ?>
                                            <div class="kategori-badges">
                                                <?php 
                                                $kategori_names = explode(', ', $user['kategori_names']);
                                                foreach ($kategori_names as $kategori_name): 
                                                    if (!empty(trim($kategori_name))):
                                                ?>
                                                    <span class="kategori-badge"><?php echo htmlspecialchars(trim($kategori_name)); ?></span>
                                                <?php 
                                                    endif;
                                                endforeach; 
                                                ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small><?php echo date('d M Y', strtotime($user['created_at'])); ?></small>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_staff.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteUser(<?php echo $user['id']; ?>)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-people fs-1 text-muted"></i>
                    <h4 class="text-muted mt-3">Belum ada user staff</h4>
                    <p class="text-muted">Tambahkan user staff pertama untuk memulai</p>
                    <a href="add_staff.php" class="btn btn-primary">
                        <i class="bi bi-person-plus"></i> Tambah Staff Pertama
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function deleteUser(userId) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'User dan semua data terkait akan dihapus. Yakin?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading();
            fetch('api/delete_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId })
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showSuccess('User berhasil dihapus');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showError(data.message);
                }
            })
            .catch(error => {
                hideLoading();
                showError('Terjadi kesalahan: ' + error.message);
            });
        }
    });
}
</script>

<?php include '../../includes/footer.php'; ?>
