<?php
// Working categories page - fixed version
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Add session back gradually
require_once '../../config/database.php';

$pageTitle = 'Kelola Kategori';
$conn = getConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    
    if (empty($nama)) {
        header('Location: categories.php?error=Nama kategori harus diisi');
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO categories (nama, deskripsi, created_by) VALUES (?, ?, 1)");
    $stmt->bind_param("ss", $nama, $deskripsi);
    
    if ($stmt->execute()) {
        header('Location: categories.php?success=Kategori berhasil ditambahkan');
        exit;
    } else {
        header('Location: categories.php?error=Gagal menambahkan kategori');
        exit;
    }
}

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Check if category has products
    $checkProducts = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE kategori_id = ?");
    $checkProducts->bind_param("i", $id);
    $checkProducts->execute();
    $productCount = $checkProducts->get_result()->fetch_assoc()['count'];
    
    if ($productCount > 0) {
        header('Location: categories.php?error=Kategori tidak dapat dihapus karena digunakan oleh produk');
        exit;
    } else {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            header('Location: categories.php?success=Kategori berhasil dihapus');
            exit;
        } else {
            header('Location: categories.php?error=Gagal menghapus kategori');
            exit;
        }
    }
}

// Get categories with counts
$categories = $conn->query("
    SELECT c.*, COUNT(p.id) as product_count,
           COUNT(pic.id) as pic_count
    FROM categories c
    LEFT JOIN products p ON c.id = p.kategori_id
    LEFT JOIN pic pic ON c.id = pic.kategori_id AND pic.is_active = TRUE
    GROUP BY c.id
    ORDER BY c.nama ASC
");

$conn->close();
include '../../includes/header.php';
?>

<style>
    .category-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
        height: 100%;
    }
    
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .category-header {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 20px;
        border-radius: 15px 15px 0 0;
    }
    
    .stat-badge {
        background: rgba(255,255,255,0.2);
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        margin: 2px;
    }
    
    .add-category-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        font-size: 24px;
        box-shadow: 0 5px 20px rgba(40, 167, 69, 0.4);
        transition: all 0.3s;
        z-index: 1000;
    }
    
    .add-category-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.6);
    }
</style>

<div class="container content-wrapper">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-tags"></i> Kelola Kategori</h1>
                <p class="text-muted">Kelola kategori produk dan PIC assignment</p>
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
    
    <?php if ($categories->num_rows > 0): ?>
        <div class="row">
            <?php while ($category = $categories->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card category-card">
                        <div class="category-header">
                            <h5 class="mb-2"><?php echo htmlspecialchars($category['nama']); ?></h5>
                            <div>
                                <span class="stat-badge">
                                    <i class="bi bi-person-badge"></i> <?php echo $category['pic_count']; ?> PIC
                                </span>
                                <span class="stat-badge">
                                    <i class="bi bi-box"></i> <?php echo $category['product_count']; ?> Produk
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted"><?php echo htmlspecialchars($category['deskripsi'] ?? 'Tidak ada deskripsi'); ?></p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> 
                                    <?php echo date('d M Y', strtotime($category['created_at'])); ?>
                                </small>
                                
                                <div class="btn-group-sm">
                                    <button class="btn btn-sm btn-outline-primary" onclick="editCategory(<?php echo $category['id']; ?>)">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="pic.php?category=<?php echo $category['id']; ?>" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-people"></i>
                                    </a>
                                    <?php if ($category['product_count'] == 0): ?>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteCategory(<?php echo $category['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-tags fs-1 text-muted"></i>
            <h4 class="text-muted mt-3">Belum ada kategori</h4>
            <p class="text-muted">Buat kategori pertama untuk mengelola produk</p>
            <button class="btn btn-success" onclick="showAddCategoryModal()">
                <i class="bi bi-plus-circle"></i> Buat Kategori Pertama
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- Floating Add Button -->
<button class="add-category-btn" onclick="showAddCategoryModal()">
    <i class="bi bi-plus"></i>
</button>

<!-- Add Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Tambah Kategori</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showAddCategoryModal() {
    new bootstrap.Modal(document.getElementById('categoryModal')).show();
}

function editCategory(id) {
    window.location.href = 'edit_category.php?id=' + id;
}

function deleteCategory(id) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'Kategori akan dihapus. Yakin?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'categories.php?delete=' + id;
        }
    });
}
</script>

<?php include '../../includes/footer.php'; ?>
