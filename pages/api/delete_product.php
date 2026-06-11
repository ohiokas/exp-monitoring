<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['product_id'])) {
        throw new Exception('Product ID tidak ditemukan');
    }
    
    $product_id = intval($data['product_id']);
    
    // Start transaction
    $pdo->beginTransaction();
    
    // Delete all stocks first
    $stmt = $pdo->prepare("DELETE FROM product_stocks WHERE product_id = ?");
    $stmt->execute([$product_id]);
    
    // Delete product
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    
    if ($stmt->rowCount() === 0) {
        throw new Exception('Produk tidak ditemukan');
    }
    
    // Commit transaction
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Produk dan semua stock berhasil dihapus'
    ]);
    
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
