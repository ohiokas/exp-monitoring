<?php
// Simple master registration without complex dependencies
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simple database connection
$conn = new mysqli('localhost', 'root', '', 'product_management');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error . 
        "<br><br>Please: <br>
        1. Make sure XAMPP MySQL is running <br>
        2. Create database 'product_management' <br>
        3. Run simple_setup.php first");
}

// Check if master user already exists
$checkMaster = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'master'");
if (!$checkMaster) {
    die("Query failed: " . $conn->error . "<br>Please run simple_setup.php first");
}

$masterExists = $checkMaster->fetch_assoc()['count'] > 0;

if ($masterExists) {
    header('Location: login.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nik = trim($_POST['nik'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    $errors = [];
    
    if (empty($nama)) $errors[] = 'Nama harus diisi';
    if (empty($nik)) $errors[] = 'NIK harus diisi';
    if (empty($password)) $errors[] = 'Password harus diisi';
    if ($password !== $password_confirm) $errors[] = 'Password tidak cocok';
    
    // Check if NIK exists
    $checkNik = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE nik = ?");
    $checkNik->bind_param("s", $nik);
    $checkNik->execute();
    $nikExists = $checkNik->get_result()->fetch_assoc()['count'] > 0;
    
    if ($nikExists) {
        $errors[] = 'NIK sudah terdaftar';
    }
    
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (nama, nik, password, role, is_pic) VALUES (?, ?, ?, 'master', FALSE)");
        $stmt->bind_param("sss", $nama, $nik, $hashedPassword);
        
        if ($stmt->execute()) {
            // Create default categories
            $masterId = $stmt->insert_id;
            
            $categories = [
                ['Makanan', 'Produk makanan kering dan basah'],
                ['Minuman', 'Produk minuman dalam kemasan'],
                ['Obat-obatan', 'Produk obat dan suplemen kesehatan'],
                ['Kosmetik', 'Produk perawatan kulit dan kecantikan'],
                ['Lainnya', 'Kategori produk lainnya']
            ];
            
            foreach ($categories as $category) {
                $stmt = $conn->prepare("INSERT INTO categories (nama, deskripsi, created_by) VALUES (?, ?, ?)");
                $stmt->bind_param("ssi", $category[0], $category[1], $masterId);
                $stmt->execute();
            }
            
            header('Location: login.php?success=Master user berhasil dibuat! Silakan login.');
            exit;
        } else {
            $errors[] = 'Terjadi kesalahan saat membuat akun';
        }
    }
    
    if (!empty($errors)) {
        $errorString = implode(', ', $errors);
        header("Location: register_master_simple.php?error=" . urlencode($errorString));
        exit;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Master User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        
        .form-control, .form-select {
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 8px;
            padding: 12px;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="master-register">
            <h2><i class="bi bi-shield-lock"></i> Registrasi Master User</h2>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i> 
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" required 
                           placeholder="Masukkan nama lengkap">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">NIK</label>
                    <input type="text" class="form-control" name="nik" required 
                           placeholder="Masukkan NIK" pattern="[0-9]{16}" maxlength="16">
                    <small>NIK harus 16 digit angka</small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required 
                           placeholder="Masukkan password" minlength="6">
                    <small>Minimal 6 karakter</small>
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
                <small>
                    <i class="bi bi-info-circle"></i> 
                    Master User memiliki akses penuh untuk mengelola sistem
                </small>
            </div>
            
            <div class="text-center mt-3">
                <a href="login.php" class="text-white">Kembali ke Login</a>
            </div>
        </div>
    </div>
</body>
</html>
