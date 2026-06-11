<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$stock_id = $data['stock_id'] ?? '';
$barcode = $data['barcode'] ?? '';
$nama = $data['nama'] ?? '';
$type = $data['type'] ?? '';
$qty = $data['qty'] ?? 0;
$tanggal_exp = $data['tanggal_exp'] ?? '';
$max_qty = $data['max_qty'] ?? 0;

if (empty($stock_id) || empty($barcode) || empty($nama) || empty($type) || empty($qty) || empty($tanggal_exp)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

if ($qty > $max_qty) {
    echo json_encode(['success' => false, 'message' => 'Jumlah penarikan melebihi stock']);
    exit;
}

$conn = getConnection();
$conn->begin_transaction();

try {
    // Insert into penarikan table
    $stmt = $conn->prepare("INSERT INTO penarikan (barcode, nama, type, qty, tanggal_exp, user_id) VALUES (?, ?, ?, ?, ?, ?)");
    $user_id = $_SESSION['user_id'];
    $stmt->bind_param("sssisi", $barcode, $nama, $type, $qty, $tanggal_exp, $user_id);
    $stmt->execute();
    
    // Update or delete stock
    if ($qty >= $max_qty) {
        // Delete stock if all quantity is pulled
        $stmt = $conn->prepare("DELETE FROM product_stock WHERE id = ?");
        $stmt->bind_param("i", $stock_id);
    } else {
        // Update stock quantity
        $new_qty = $max_qty - $qty;
        $stmt = $conn->prepare("UPDATE product_stock SET qty = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_qty, $stock_id);
    }
    $stmt->execute();
    
    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Penarikan berhasil']);
    
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Gagal melakukan penarikan: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>
