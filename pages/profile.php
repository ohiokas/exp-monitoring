<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$conn = getConnection();

// Get user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_id = $_SESSION['user_id'];
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $password_lama = $_POST['password_lama'] ?? '';
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi_password = $_POST['konfirmasi_password'] ?? '';
    
    if (empty($nama)) {
        $error = 'Nama harus diisi!';
    } else {
        // Update nama
        $stmt = $conn->prepare("UPDATE users SET nama = ? WHERE id = ?");
        $stmt->bind_param("si", $nama, $user_id);
        $stmt->execute();
        
        // Update password if provided
        if (!empty($password_lama) && !empty($password_baru)) {
            if (!password_verify($password_lama, $user['password'])) {
                $error = 'Password lama tidak sesuai!';
            } elseif ($password_baru !== $konfirmasi_password) {
                $error = 'Konfirmasi password tidak sama!';
            } elseif (strlen($password_baru) < 6) {
                $error = 'Password baru minimal 6 karakter!';
            } else {
                $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->bind_param("si", $hashed_password, $user_id);
                $stmt->execute();
            }
        }
        
        if (empty($error)) {
            $success = 'Profile berhasil diupdate!';
            $_SESSION['user_nama'] = $nama;
            $user['nama'] = $nama;
        }
    }
}

$pageTitle = 'Profile';
include '../includes/header.php';
?>

<div class="container content-wrapper">
    <div class="page-header">
        <h1><i class="bi bi-person-circle"></i> Profile</h1>
        <p class="text-muted">Kelola informasi akun Anda</p>
    </div>
    
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="needs-validation" novalidate>
                        <h5 class="mb-3">Informasi Akun</h5>
                        
                        <div class="mb-3">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="text" class="form-control" id="nik" 
                                   value="<?php echo htmlspecialchars($user['nik']); ?>" disabled>
                            <small class="text-muted">NIK tidak dapat diubah</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" required
                                   value="<?php echo htmlspecialchars($user['nama']); ?>">
                            <div class="invalid-feedback">Nama harus diisi!</div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h5 class="mb-3">Ubah Password</h5>
                        <p class="text-muted">Kosongkan jika tidak ingin mengubah password</p>
                        
                        <div class="mb-3">
                            <label for="password_lama" class="form-label">Password Lama</label>
                            <input type="password" class="form-control" id="password_lama" name="password_lama">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password_baru" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="password_baru" name="password_baru" minlength="6">
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" minlength="6">
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>
                            <a href="dashboard.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';
    const form = document.querySelector('.needs-validation');
    
    form.addEventListener('submit', function(event) {
        const passwordLama = document.getElementById('password_lama').value;
        const passwordBaru = document.getElementById('password_baru').value;
        const konfirmasiPassword = document.getElementById('konfirmasi_password').value;
        
        // Validate password fields if any is filled
        if (passwordLama || passwordBaru || konfirmasiPassword) {
            if (!passwordLama) {
                event.preventDefault();
                event.stopPropagation();
                showError('Password lama harus diisi jika ingin mengubah password');
                return;
            }
            if (!passwordBaru) {
                event.preventDefault();
                event.stopPropagation();
                showError('Password baru harus diisi');
                return;
            }
            if (passwordBaru !== konfirmasiPassword) {
                event.preventDefault();
                event.stopPropagation();
                showError('Konfirmasi password tidak sama dengan password baru');
                return;
            }
        }
        
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        form.classList.add('was-validated');
    }, false);
})();
</script>

<?php
$stmt->close();
$conn->close();
include '../includes/footer.php';
?>
