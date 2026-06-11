<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $conn = getConnection();
    
    // Delete product (cascade will delete stocks)
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    $stmt->close();
    $conn->close();
}

header('Location: list_product.php');
exit;
?>
