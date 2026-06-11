<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

$barcode = $_GET['barcode'] ?? '';

if (empty($barcode)) {
    echo json_encode(['success' => false, 'message' => 'Barcode tidak valid']);
    exit;
}

$conn = getConnection();

// Get product
$stmt = $conn->prepare("SELECT id, barcode, nama, type FROM products WHERE barcode = ?");
$stmt->bind_param("s", $barcode);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
    exit;
}

$product = $result->fetch_assoc();

// Get stocks
$stmt = $conn->prepare("SELECT id, qty, tanggal_exp FROM product_stock WHERE product_id = ? ORDER BY tanggal_exp ASC");
$stmt->bind_param("i", $product['id']);
$stmt->execute();
$stockResult = $stmt->get_result();

$stocks = [];
while ($stock = $stockResult->fetch_assoc()) {
    $stocks[] = $stock;
}

$product['stocks'] = $stocks;

$stmt->close();
$conn->close();

echo json_encode(['success' => true, 'product' => $product]);
?>
