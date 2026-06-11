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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nik = trim($_POST['nik'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    // Validation
    $errors = [];
    
    if (empty($nama)) {
        $errors[] = 'Nama harus diisi';
    }
    
    if (empty($nik)) {
        $errors[] = 'NIK harus diisi';
    } elseif (!preg_match('/^[0-9]{16}$/', $nik)) {
        $errors[] = 'NIK harus 16 digit angka';
    }
    
    if (empty($password)) {
        $errors[] = 'Password harus diisi';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter';
    }
    
    if ($password !== $password_confirm) {
        $errors[] = 'Konfirmasi password tidak cocok';
    }
    
    // Check if NIK already exists
    $checkNik = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE nik = ?");
    $checkNik->bind_param("s", $nik);
    $checkNik->execute();
    $nikExists = $checkNik->get_result()->fetch_assoc()['count'] > 0;
    
    if ($nikExists) {
        $errors[] = 'NIK sudah terdaftar';
    }
    
    if (empty($errors)) {
        // Create master user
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
            
            header('Location: register_master.php?success=Akun Master User berhasil dibuat! Silakan login.');
            exit;
        } else {
            $errors[] = 'Terjadi kesalahan saat membuat akun';
        }
    }
    
    if (!empty($errors)) {
        $errorString = implode(', ', $errors);
        header("Location: register_master.php?error=" . urlencode($errorString));
        exit;
    }
}

$conn->close();
?>
