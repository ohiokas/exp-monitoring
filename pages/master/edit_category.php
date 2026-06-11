<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireMaster();

$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($category_id <= 0) {
    header('Location: categories.php');
    exit;
}

$conn = getConnection();

// Get category data
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->bind_param("i", $category_id);
$stmt->execute();
$result = $stmt->get_result();
$category = $result->fetch_assoc();

if (!$category) {
    header('Location: categories.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    
    if (empty($nama)) {
        header('Location: edit_category.php?id=' . $category_id . '&error=Nama kategori harus diisi');
        exit;
    }
    
    // Check if name already exists (excluding current category)
    $checkName = $conn->prepare("SELECT COUNT(*) as count FROM categories WHERE nama = ? AND id != ?");
    $checkName->bind_param("si", $nama, $category_id);
    $checkName->execute();
    if ($checkName->get_result()->fetch_assoc()['count'] > 0) {
        header('Location: edit_category.php?id=' . $category_id . '&error=Nama kategori sudah ada');
        exit;
    }
    
    // Update category
    $stmt = $conn->prepare("UPDATE categories SET nama = ?, deskripsi = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nama, $deskripsi, $category_id);
    
    if ($stmt->execute()) {
        header('Location: categories.php?success=Kategori berhasil diupdate');
        exit;
    } else {
        header('Location: edit_category.php?id=' . $category_id . '&error=Gagal mengupdate kategori');
        exit;
    }
}

$conn->close();

$pageTitle = 'Edit Kategori';
include '../../includes/header.php';
?>

<style>
    .category-form {
        max-width: 600px;
        margin: 0 auto;
    }
    
    .form-section {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
</style>

<div class="container content-wrapper">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-pencil"></i> Edit Kategori</h1>
                <p class="text-muted">Edit informasi kategori produk</p>
            </div>
            <a href="categories.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>
    
    <div class="card shadow">
        <div class="card-body">
            <form method="POST" class="category-form">
                <div class="form-section">
                    <div class="mb-4">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control form-control-lg" name="nama" required 
                               value="<?php echo htmlspecialchars($category['nama']); ?>"
                               placeholder="Masukkan nama kategori">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="4" 
                                  placeholder="Masukkan deskripsi kategori (opsional)"><?php echo htmlspecialchars($category['deskripsi'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="text-center">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-save"></i> Update Kategori
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
