<?php
// Ultra Simple Master Registration - NO DEPENDENCIES
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nik = trim($_POST['nik'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    $error = '';
    
    // Validasi
    if (empty($nama)) {
        $error = 'Nama harus diisi!';
    } elseif (empty($nik)) {
        $error = 'NIK harus diisi!';
    } elseif (strlen($nik) != 16) {
        $error = 'NIK harus 16 digit!';
    } elseif (empty($password)) {
        $error = 'Password harus diisi!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    }
    
    if (empty($error)) {
        try {
            // Database connection
            $conn = new mysqli('localhost', 'root', '', 'product_management');
            
            // Check NIK sudah ada
            $check = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE nik = ?");
            $check->bind_param("s", $nik);
            $check->execute();
            $count = $check->get_result()->fetch_assoc()['count'];
            
            if ($count > 0) {
                $error = 'NIK sudah terdaftar!';
            } else {
                // Insert master user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (nama, nik, password, role, is_pic) VALUES (?, ?, ?, 'master', FALSE)");
                $stmt->bind_param("sss", $nama, $nik, $hashed_password);
                
                if ($stmt->execute()) {
                    $success = 'Master user berhasil dibuat! Silakan login.';
                    // Clear form
                    $nama = $nik = $password = $confirm_password = '';
                } else {
                    $error = 'Gagal membuat master user: ' . $conn->error;
                }
            }
            
            $conn->close();
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Master User - Simple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .register-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .form-control, .form-select {
            background: rgba(255,255,255,0.9);
            border: none;
        }
        
        .btn-primary {
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
            color: white;
            font-weight: bold;
        }
        
        .btn-primary:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        
        .alert {
            background: rgba(255,255,255,0.9);
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-container">
            <div class="text-center mb-4">
                <i class="bi bi-shield-check" style="font-size: 48px;"></i>
                <h2 class="mt-3">Register Master User</h2>
                <p>Buat akun master untuk mengelola sistem</p>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                
                <div class="text-center mt-3">
                    <a href="login.php" class="btn btn-light">
                        <i class="bi bi-box-arrow-in-right"></i> Login Sekarang
                    </a>
                </div>
            <?php else: ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-person"></i> Nama Lengkap
                        </label>
                        <input type="text" class="form-control" name="nama" required
                               value="<?php echo htmlspecialchars($nama ?? ''); ?>"
                               placeholder="Masukkan nama lengkap">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-card-text"></i> NIK (16 digit)
                        </label>
                        <input type="text" class="form-control" name="nik" required
                               value="<?php echo htmlspecialchars($nik ?? ''); ?>"
                               placeholder="Masukkan 16 digit NIK"
                               maxlength="16" minlength="16">
                        <small class="text-white-50">Harus 16 digit angka</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-lock"></i> Password
                        </label>
                        <input type="password" class="form-control" name="password" required
                               placeholder="Minimal 6 karakter"
                               minlength="6">
                        <small class="text-white-50">Minimal 6 karakter</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-lock-fill"></i> Konfirmasi Password
                        </label>
                        <input type="password" class="form-control" name="confirm_password" required
                               placeholder="Ulangi password">
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="agreement" required>
                            <label class="form-check-label" for="agreement">
                                Saya setuju sebagai master user dan bertanggung jawab atas sistem
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-shield-plus"></i> Buat Akun Master
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-3">
                    <small class="text-white-50">
                        Master user memiliki akses penuh ke sistem
                    </small>
                    <br>
                    <a href="login.php" class="text-white">
                        <i class="bi bi-arrow-left"></i> Kembali ke Login
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
