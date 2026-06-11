<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireMaster();

$pageTitle = 'Kelola Staff';
$conn = getConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nik = trim($_POST['nik'] ?? '');
    $password = $_POST['password'] ?? '';
    $is_pic = isset($_POST['is_pic']);
    $kategori_ids = $_POST['kategori_ids'] ?? [];
    
    $errors = [];
    
    if (empty($nama)) $errors[] = 'Nama harus diisi';
    if (empty($nik)) $errors[] = 'NIK harus diisi';
    if (empty($password)) $errors[] = 'Password harus diisi';
    if ($is_pic && empty($kategori_ids)) $errors[] = 'PIC harus memiliki minimal 1 kategori';
    
    // Check if NIK exists
    $checkNik = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE nik = ?");
    $checkNik->bind_param("s", $nik);
    $checkNik->execute();
    if ($checkNik->get_result()->fetch_assoc()['count'] > 0) {
        $errors[] = 'NIK sudah terdaftar';
    }
    
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (nama, nik, password, role, is_pic) VALUES (?, ?, ?, 'staff', ?)");
        $stmt->bind_param("sssi", $nama, $nik, $hashedPassword, $is_pic);
        
        if ($stmt->execute()) {
            $userId = $stmt->insert_id;
            
            // If PIC, assign to categories
            if ($is_pic && !empty($kategori_ids)) {
                foreach ($kategori_ids as $kategori_id) {
                    $stmt = $conn->prepare("INSERT INTO pic (user_id, kategori_id, assigned_by) VALUES (?, ?, ?)");
                    $stmt->bind_param("iii", $userId, $kategori_id, $_SESSION['user_id']);
                    $stmt->execute();
                }
            }
            
            header('Location: users.php?success=Staff berhasil ditambahkan');
            exit;
        }
    }
    
    if (!empty($errors)) {
        $errorString = implode(', ', $errors);
        header("Location: add_staff.php?error=" . urlencode($errorString));
        exit;
    }
}

// Get categories for PIC assignment
$categories = $conn->query("SELECT * FROM categories ORDER BY nama ASC");
$conn->close();

$pageTitle = 'Tambah Staff';
include '../../includes/header.php';
?>

<style>
    .staff-form {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .form-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    
    .category-checkbox {
        display: inline-block;
        margin: 5px 10px 5px 0;
        background: white;
        padding: 8px 15px;
        border-radius: 20px;
        border: 1px solid #dee2e6;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .category-checkbox:hover {
        background: #e9ecef;
    }
    
    .category-checkbox input[type="checkbox"] {
        margin-right: 8px;
    }
    
    .category-checkbox.selected {
        background: #007bff;
        color: white;
        border-color: #007bff;
    }
</style>

<div class="container content-wrapper">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-person-plus"></i> Tambah Staff</h1>
                <p class="text-muted">Tambah user staff baru ke sistem</p>
            </div>
            <a href="users.php" class="btn btn-secondary">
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
            <form method="POST" class="staff-form">
                <!-- Basic Information -->
                <div class="form-section">
                    <h5><i class="bi bi-person"></i> Informasi Dasar</h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama" required 
                                   placeholder="Masukkan nama lengkap">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" name="nik" required 
                                   placeholder="Masukkan NIK 16 digit" pattern="[0-9]{16}" maxlength="16">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required 
                               placeholder="Masukkan password" minlength="6">
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="is_pic" name="is_pic">
                        <label class="form-check-label" for="is_pic">
                            <strong>Jadikan sebagai PIC (Person in Charge)</strong>
                            <br>
                            <small class="text-muted">PIC akan bertanggung jawab untuk kategori produk tertentu</small>
                        </label>
                    </div>
                </div>
                
                <!-- PIC Categories (shown when is_pic is checked) -->
                <div class="form-section" id="picSection" style="display: none;">
                    <h5><i class="bi bi-tags"></i> Kategori PIC</h5>
                    <p class="text-muted">Pilih kategori yang akan ditangani oleh PIC ini:</p>
                    
                    <?php if ($categories->num_rows > 0): ?>
                        <div id="categoryCheckboxes">
                            <?php while ($category = $categories->fetch_assoc()): ?>
                                <label class="category-checkbox">
                                    <input type="checkbox" name="kategori_ids[]" value="<?php echo $category['id']; ?>">
                                    <?php echo htmlspecialchars($category['nama']); ?>
                                </label>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> 
                            Belum ada kategori. <a href="categories.php">Tambah kategori terlebih dahulu</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-person-plus"></i> Tambah Staff
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('is_pic').addEventListener('change', function() {
    const picSection = document.getElementById('picSection');
    if (this.checked) {
        picSection.style.display = 'block';
    } else {
        picSection.style.display = 'none';
        // Uncheck all categories
        document.querySelectorAll('input[name="kategori_ids[]"]').forEach(cb => cb.checked = false);
        updateCategoryStyles();
    }
});

// Update category checkbox styles
document.querySelectorAll('.category-checkbox input').forEach(checkbox => {
    checkbox.addEventListener('change', updateCategoryStyles);
});

function updateCategoryStyles() {
    document.querySelectorAll('.category-checkbox').forEach(label => {
        const checkbox = label.querySelector('input[type="checkbox"]');
        if (checkbox.checked) {
            label.classList.add('selected');
        } else {
            label.classList.remove('selected');
        }
    });
}
</script>

<?php include '../../includes/footer.php'; ?>
