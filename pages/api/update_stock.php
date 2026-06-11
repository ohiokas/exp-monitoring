<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

$stock_id = $_POST['stock_id'] ?? '';
$qty = $_POST['qty'] ?? 0;
$tanggal_exp = $_POST['tanggal_exp'] ?? '';

if (empty($stock_id) || empty($qty) || empty($tanggal_exp)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$conn = getConnection();

$stmt = $conn->prepare("UPDATE product_stock SET qty = ?, tanggal_exp = ? WHERE id = ?");
$stmt->bind_param("isi", $qty, $tanggal_exp, $stock_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Stock berhasil diupdate']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal mengupdate stock']);
}

$stmt->close();
$conn->close();
?>
