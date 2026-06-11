<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$stock_id = $data['stock_id'] ?? '';

if (empty($stock_id)) {
    echo json_encode(['success' => false, 'message' => 'Stock ID tidak valid']);
    exit;
}

$conn = getConnection();

$stmt = $conn->prepare("DELETE FROM product_stock WHERE id = ?");
$stmt->bind_param("i", $stock_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Stock berhasil dihapus']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus stock']);
}

$stmt->close();
$conn->close();
?>
