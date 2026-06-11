<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

if ($id > 0) {
    $conn = getConnection();
    
    $stmt = $conn->prepare("DELETE FROM product_stock WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    $stmt->close();
    $conn->close();
}

if ($product_id > 0) {
    header('Location: view_product.php?id=' . $product_id);
} else {
    header('Location: list_product.php');
}
exit;
?>
