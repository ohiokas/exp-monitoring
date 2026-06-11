<?php
require_once 'config/database.php';
require_once 'config/session.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: pages/dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = trim($_POST['nik'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($nik) || empty($password)) {
        $error = 'NIK dan Password harus diisi!';
    } else {
        $conn = getConnection();
        
        $stmt = $conn->prepare("SELECT id, nama, nik, password FROM users WHERE nik = ?");
        $stmt->bind_param("s", $nik);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nama'] = $user['nama'];
                $_SESSION['user_nik'] = $user['nik'];
                
                header('Location: pages/dashboard.php');
                exit();
            } else {
                $error = 'NIK atau Password salah!';
            }
        } else {
            $error = 'NIK atau Password salah!';
        }
        
        $stmt->close();
        $conn->close();
    }
}

$pageTitle = 'Login';
$hideNavbar = true;
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2><i class="bi bi-box-arrow-in-right"></i> Login</h2>
            <p class="mb-0">Masuk ke sistem manajemen produk</p>
        </div>
        <div class="auth-body">
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="loginForm" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="nik" class="form-label">NIK</label>
                    <input type="text" class="form-control" id="nik" name="nik" required 
                           pattern="[0-9]{16}" maxlength="16"
                           value="<?php echo htmlspecialchars($_POST['nik'] ?? ''); ?>">
                    <div class="invalid-feedback">NIK harus 16 digit angka!</div>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    <div class="invalid-feedback">Password harus diisi!</div>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>
                </div>
            </form>
            
            <div class="text-center mt-3">
                <p class="mb-0">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation
(function() {
    'use strict';
    const form = document.getElementById('loginForm');
    
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    }, false);
})();
</script>

<?php include 'includes/footer.php'; ?>
