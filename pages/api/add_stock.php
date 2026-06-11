<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

$product_id = $_POST['product_id'] ?? '';
$barcode = $_POST['barcode'] ?? '';
$qty = $_POST['qty'] ?? 0;
$tanggal_exp = $_POST['tanggal_exp'] ?? '';

if (empty($product_id) || empty($qty) || empty($tanggal_exp)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$conn = getConnection();

$stmt = $conn->prepare("INSERT INTO product_stock (product_id, barcode, qty, tanggal_exp) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isis", $product_id, $barcode, $qty, $tanggal_exp);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Stock berhasil ditambahkan']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menambahkan stock']);
}

$stmt->close();
$conn->close();
?>
