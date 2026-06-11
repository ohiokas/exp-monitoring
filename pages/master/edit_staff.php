<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireMaster();

$staff_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($staff_id <= 0) {
    header('Location: users.php');
    exit;
}

$conn = getConnection();

// Get staff data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 'staff'");
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();

if (!$staff) {
    header('Location: users.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nik = trim($_POST['nik'] ?? '');
    $is_pic = isset($_POST['is_pic']);
    $kategori_ids = $_POST['kategori_ids'] ?? [];
    
    $errors = [];
    
    if (empty($nama)) $errors[] = 'Nama harus diisi';
    if (empty($nik)) $errors[] = 'NIK harus diisi';
    if ($is_pic && empty($kategori_ids)) $errors[] = 'PIC harus memiliki minimal 1 kategori';
    
    // Check if NIK exists (excluding current user)
    $checkNik = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE nik = ? AND id != ?");
    $checkNik->bind_param("si", $nik, $staff_id);
    $checkNik->execute();
    if ($checkNik->get_result()->fetch_assoc()['count'] > 0) {
        $errors[] = 'NIK sudah terdaftar';
    }
    
    if (empty($errors)) {
        // Update user
        $stmt = $conn->prepare("UPDATE users SET nama = ?, nik = ?, is_pic = ? WHERE id = ?");
        $stmt->bind_param("ssii", $nama, $nik, $is_pic, $staff_id);
        $stmt->execute();
        
        // Handle PIC assignments
        if ($is_pic) {
            // Remove existing PIC assignments
            $deleteOld = $conn->prepare("DELETE FROM pic WHERE user_id = ?");
            $deleteOld->bind_param("i", $staff_id);
            $deleteOld->execute();
            
            // Add new PIC assignments
            foreach ($kategori_ids as $kategori_id) {
                $stmt = $conn->prepare("INSERT INTO pic (user_id, kategori_id, assigned_by) VALUES (?, ?, ?)");
                $stmt->bind_param("iii", $staff_id, $kategori_id, $_SESSION['user_id']);
                $stmt->execute();
            }
        } else {
            // Remove all PIC assignments if not PIC anymore
            $deletePic = $conn->prepare("DELETE FROM pic WHERE user_id = ?");
            $deletePic->bind_param("i", $staff_id);
            $deletePic->execute();
        }
        
        header('Location: users.php?success=Staff berhasil diupdate');
        exit;
    }
    
    if (!empty($errors)) {
        $errorString = implode(', ', $errors);
        header("Location: edit_staff.php?id=$staff_id&error=" . urlencode($errorString));
        exit;
    }
}

// Get current PIC assignments
$stmt = $conn->prepare("SELECT kategori_id FROM pic WHERE user_id = ? AND is_active = TRUE");
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$currentAssignments = $stmt->get_result();

$assignedCategories = [];
while ($row = $currentAssignments->fetch_assoc()) {
    $assignedCategories[] = $row['kategori_id'];
}

// Get categories
$categories = $conn->query("SELECT * FROM categories ORDER BY nama ASC");

$conn->close();

$pageTitle = 'Edit Staff';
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
                <h1><i class="bi bi-pencil"></i> Edit Staff</h1>
                <p class="text-muted">Edit informasi staff user</p>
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
                                   value="<?php echo htmlspecialchars($staff['nama']); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" name="nik" required 
                                   value="<?php echo htmlspecialchars($staff['nik']); ?>"
                                   pattern="[0-9]{16}" maxlength="16">
                        </div>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="is_pic" name="is_pic" 
                               <?php echo $staff['is_pic'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_pic">
                            <strong>Jadikan sebagai PIC (Person in Charge)</strong>
                            <br>
                            <small class="text-muted">PIC akan bertanggung jawab untuk kategori produk tertentu</small>
                        </label>
                    </div>
                </div>
                
                <!-- PIC Categories -->
                <div class="form-section" id="picSection" style="<?php echo $staff['is_pic'] ? '' : 'display: none;'; ?>">
                    <h5><i class="bi bi-tags"></i> Kategori PIC</h5>
                    <p class="text-muted">Pilih kategori yang akan ditangani oleh PIC ini:</p>
                    
                    <?php if ($categories->num_rows > 0): ?>
                        <div id="categoryCheckboxes">
                            <?php while ($category = $categories->fetch_assoc()): ?>
                                <label class="category-checkbox <?php echo in_array($category['id'], $assignedCategories) ? 'selected' : ''; ?>">
                                    <input type="checkbox" name="kategori_ids[]" value="<?php echo $category['id']; ?>"
                                           <?php echo in_array($category['id'], $assignedCategories) ? 'checked' : ''; ?>>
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
                        <i class="bi bi-save"></i> Update Staff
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

// Initialize styles on page load
updateCategoryStyles();
</script>

<?php include '../../includes/footer.php'; ?>
