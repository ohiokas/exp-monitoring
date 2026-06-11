<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireMaster();

$pageTitle = 'Kelola PIC';
$conn = getConnection();

// Handle add PIC assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'assign') {
    $user_id = intval($_POST['user_id'] ?? 0);
    $kategori_id = intval($_POST['kategori_id'] ?? 0);
    
    if ($user_id > 0 && $kategori_id > 0) {
        // Check if already assigned
        $checkAssign = $conn->prepare("SELECT COUNT(*) as count FROM pic WHERE user_id = ? AND kategori_id = ?");
        $checkAssign->bind_param("ii", $user_id, $kategori_id);
        $checkAssign->execute();
        $alreadyAssigned = $checkAssign->get_result()->fetch_assoc()['count'] > 0;
        
        if (!$alreadyAssigned) {
            $stmt = $conn->prepare("INSERT INTO pic (user_id, kategori_id, assigned_by) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $user_id, $kategori_id, $_SESSION['user_id']);
            $stmt->execute();
            
            // Update user is_pic status
            $updateUser = $conn->prepare("UPDATE users SET is_pic = TRUE WHERE id = ?");
            $updateUser->bind_param("i", $user_id);
            $updateUser->execute();
            
            header('Location: pic.php?success=PIC berhasil ditambahkan');
            exit;
        } else {
            header('Location: pic.php?error=User sudah menjadi PIC untuk kategori ini');
            exit;
        }
    }
}

// Handle remove PIC
if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    $pic_id = intval($_GET['remove']);
    
    // Get user_id before removing
    $getUser = $conn->prepare("SELECT user_id FROM pic WHERE id = ?");
    $getUser->bind_param("i", $pic_id);
    $getUser->execute();
    $user_id = $getUser->get_result()->fetch_assoc()['user_id'];
    
    // Remove PIC assignment
    $stmt = $conn->prepare("DELETE FROM pic WHERE id = ?");
    $stmt->bind_param("i", $pic_id);
    $stmt->execute();
    
    // Check if user still has other PIC assignments
    $checkOther = $conn->prepare("SELECT COUNT(*) as count FROM pic WHERE user_id = ? AND is_active = TRUE");
    $checkOther->bind_param("i", $user_id);
    $checkOther->execute();
    $hasOtherAssignments = $checkOther->get_result()->fetch_assoc()['count'] > 0;
    
    if (!$hasOtherAssignments) {
        // Update user is_pic status to FALSE
        $updateUser = $conn->prepare("UPDATE users SET is_pic = FALSE WHERE id = ?");
        $updateUser->bind_param("i", $user_id);
        $updateUser->execute();
    }
    
    header('Location: pic.php?success=PIC berhasil dihapus');
    exit;
}

// Get all PIC assignments
$picAssignments = $conn->query("
    SELECT p.id as pic_id, u.id as user_id, u.nama, u.nik, c.nama as kategori_nama, c.id as kategori_id, p.created_at
    FROM pic p
    JOIN users u ON p.user_id = u.id
    JOIN categories c ON p.kategori_id = c.id
    WHERE p.is_active = TRUE
    ORDER BY c.nama ASC, u.nama ASC
");

// Get available staff users (not already PIC for all categories)
$staffUsers = $conn->query("
    SELECT u.id, u.nama, u.nik
    FROM users u
    WHERE u.role = 'staff'
    ORDER BY u.nama ASC
");

// Get categories
$categories = $conn->query("SELECT * FROM categories ORDER BY nama ASC");

$conn->close();
include '../../includes/header.php';
?>

<style>
    .pic-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
        margin-bottom: 20px;
    }
    
    .pic-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .pic-header {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        padding: 20px;
        border-radius: 15px 15px 0 0;
    }
    
    .category-badge {
        background: #e9ecef;
        color: #495057;
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: 500;
    }
    
    .add-pic-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border: none;
        color: white;
        font-size: 24px;
        box-shadow: 0 5px 20px rgba(23, 162, 184, 0.4);
        transition: all 0.3s;
        z-index: 1000;
    }
    
    .add-pic-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 25px rgba(23, 162, 184, 0.6);
    }
    
    .modal-content {
        border-radius: 15px;
        border: none;
    }
    
    .modal-header {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        border-radius: 15px 15px 0 0;
    }
</style>

<div class="container content-wrapper">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-person-badge"></i> Kelola PIC</h1>
                <p class="text-muted">Person in Charge assignment per kategori</p>
            </div>
            <a href="master_dashboard.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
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
    
    <?php if ($picAssignments->num_rows > 0): ?>
        <div class="row">
            <?php while ($pic = $picAssignments->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card pic-card">
                        <div class="pic-header">
                            <h5 class="mb-2"><?php echo htmlspecialchars($pic['nama']); ?></h5>
                            <div class="category-badge">
                                <i class="bi bi-tags"></i> <?php echo htmlspecialchars($pic['kategori_nama']); ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-2">
                                <i class="bi bi-upc"></i> <?php echo htmlspecialchars($pic['nik']); ?>
                            </p>
                            <small class="text-muted">
                                <i class="bi bi-calendar"></i> 
                                <?php echo date('d M Y', strtotime($pic['created_at'])); ?>
                            </small>
                            
                            <div class="mt-3">
                                <button class="btn btn-sm btn-outline-danger" onclick="removePic(<?php echo $pic['pic_id']; ?>)">
                                    <i class="bi bi-trash"></i> Hapus Assignment
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-person-badge fs-1 text-muted"></i>
            <h4 class="text-muted mt-3">Belum ada PIC assignment</h4>
            <p class="text-muted">Tambahkan PIC untuk kategori produk</p>
            <button class="btn btn-info" onclick="showAddPicModal()">
                <i class="bi bi-plus-circle"></i> Tambah PIC Pertama
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- Floating Add Button -->
<button class="add-pic-btn" onclick="showAddPicModal()">
    <i class="bi bi-plus"></i>
</button>

<!-- Add PIC Modal -->
<div class="modal fade" id="picModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah PIC Assignment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="assign">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pilih Staff</label>
                        <select class="form-select" name="user_id" required>
                            <option value="">Pilih Staff</option>
                            <?php while ($user = $staffUsers->fetch_assoc()): ?>
                                <option value="<?php echo $user['id']; ?>">
                                    <?php echo htmlspecialchars($user['nama']); ?> (<?php echo htmlspecialchars($user['nik']); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Pilih Kategori</label>
                        <select class="form-select" name="kategori_id" required>
                            <option value="">Pilih Kategori</option>
                            <?php 
                            $categories->data_seek(0); // Reset pointer
                            while ($category = $categories->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $category['id']; ?>">
                                    <?php echo htmlspecialchars($category['nama']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">
                        <i class="bi bi-plus-circle"></i> Tambah PIC
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showAddPicModal() {
    new bootstrap.Modal(document.getElementById('picModal')).show();
}

function removePic(picId) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'PIC assignment akan dihapus. Yakin?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'pic.php?remove=' + picId;
        }
    });
}
</script>

<?php include '../../includes/footer.php'; ?>
