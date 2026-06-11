<?php
require_once '../../../config/database.php';
require_once '../../../config/session.php';
requireMaster();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$user_id = intval($data['user_id'] ?? 0);

if ($user_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    exit;
}

$conn = getConnection();

try {
    // Start transaction
    $conn->begin_transaction();
    
    // Check if user exists and is staff
    $checkUser = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $checkUser->bind_param("i", $user_id);
    $checkUser->execute();
    $user = $checkUser->get_result()->fetch_assoc();
    
    if (!$user || $user['role'] !== 'staff') {
        throw new Exception('User not found or not a staff');
    }
    
    // Remove PIC assignments
    $deletePic = $conn->prepare("DELETE FROM pic WHERE user_id = ?");
    $deletePic->bind_param("i", $user_id);
    $deletePic->execute();
    
    // Remove user permissions (if any)
    $deletePermissions = $conn->prepare("DELETE FROM user_permissions WHERE user_id = ?");
    $deletePermissions->bind_param("i", $user_id);
    $deletePermissions->execute();
    
    // Check if user has products
    $checkProducts = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE pic_id = ?");
    $checkProducts->bind_param("i", $user_id);
    $checkProducts->execute();
    $productCount = $checkProducts->get_result()->fetch_assoc()['count'];
    
    if ($productCount > 0) {
        // Remove PIC reference from products
        $updateProducts = $conn->prepare("UPDATE products SET pic_id = NULL WHERE pic_id = ?");
        $updateProducts->bind_param("i", $user_id);
        $updateProducts->execute();
    }
    
    // Check if user has stocks
    $checkStocks = $conn->prepare("SELECT COUNT(*) as count FROM product_stock WHERE created_by = ?");
    $checkStocks->bind_param("i", $user_id);
    $checkStocks->execute();
    $stockCount = $checkStocks->get_result()->fetch_assoc()['count'];
    
    if ($stockCount > 0) {
        // Update created_by to current master user
        $updateStocks = $conn->prepare("UPDATE product_stock SET created_by = ? WHERE created_by = ?");
        $updateStocks->bind_param("ii", $_SESSION['user_id'], $user_id);
        $updateStocks->execute();
    }
    
    // Delete the user
    $deleteUser = $conn->prepare("DELETE FROM users WHERE id = ?");
    $deleteUser->bind_param("i", $user_id);
    $deleteUser->execute();
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => 'User berhasil dihapus']);
    
} catch (Exception $e) {
    // Rollback transaction
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
