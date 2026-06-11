<?php
require_once '../config/database.php';
require_once '../config/session.php';

// Check if master user already exists
$conn = getConnection();
$checkMaster = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'master'");
$masterExists = $checkMaster->fetch_assoc()['count'] > 0;

if ($masterExists) {
    header('Location: /brokeup/login.php');
    exit;
}

$pageTitle = 'Registrasi Master User';
$hideNavbar = true;
include '../includes/header.php';
?>

<style>
    .master-register {
        max-width: 500px;
        margin: 50px auto;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .master-register h2 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: bold;
    }
    
    .form-control, .form-select {
        background: rgba(255,255,255,0.9);
        border: none;
        border-radius: 8px;
        padding: 12px;
    }
    
    .form-control:focus, .form-select:focus {
        background: white;
        box-shadow: 0 0 0 3px rgba(255,255,255,0.3);
    }
    
    .btn-register {
        background: white;
        color: #667eea;
        border: none;
        border-radius: 8px;
        padding: 12px;
        font-weight: bold;
        width: 100%;
        transition: all 0.3s;
    }
    
    .btn-register:hover {
        background: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .alert {
        background: rgba(255,255,255,0.9);
        color: #333;
        border: none;
        border-radius: 8px;
    }
</style>

<div class="container">
    <div class="master-register">
        <h2><i class="bi bi-shield-lock"></i> Registrasi Master User</h2>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i> 
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> 
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="register_master_process.php">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" name="nama" required 
                       placeholder="Masukkan nama lengkap">
            </div>
            
            <div class="mb-3">
                <label class="form-label">NIK</label>
                <input type="text" class="form-control" name="nik" required 
                       placeholder="Masukkan NIK" pattern="[0-9]{16}" maxlength="16">
                <small class="text-white-50">NIK harus 16 digit angka</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required 
                       placeholder="Masukkan password" minlength="6">
                <small class="text-white-50">Minimal 6 karakter</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" name="password_confirm" required 
                       placeholder="Konfirmasi password">
            </div>
            
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                    <label class="form-check-label" for="agreeTerms">
                        Saya setuju bahwa akun ini memiliki akses penuh sebagai Master User
                    </label>
                </div>
            </div>
            
            <button type="submit" class="btn-register">
                <i class="bi bi-shield-check"></i> Buat Akun Master
            </button>
        </form>
        
        <div class="text-center mt-3">
            <small class="text-white-50">
                <i class="bi bi-info-circle"></i> 
                Master User memiliki akses penuh untuk mengelola sistem
            </small>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
<?php $conn->close(); ?>
