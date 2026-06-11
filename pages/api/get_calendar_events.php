<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

header('Content-Type: application/json');

$conn = getConnection();

try {
    // Get month and year from request (optional)
    $month = isset($_GET['month']) ? intval($_GET['month']) : date('n');
    $year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
    
    // Calculate start and end dates for the month
    $startDate = new DateTime("$year-$month-01");
    $endDate = clone $startDate;
    $endDate->modify('last day of this month');
    
    // Query to get products with expiration dates in the specified month
    $query = "SELECT 
                ps.id as stock_id,
                ps.product_id,
                ps.barcode,
                ps.qty,
                ps.tanggal_exp,
                p.nama,
                p.type,
                DATEDIFF(ps.tanggal_exp, CURDATE()) as days_left
              FROM product_stock ps
              JOIN products p ON ps.product_id = p.id
              WHERE ps.tanggal_exp BETWEEN ? AND ?
              ORDER BY ps.tanggal_exp ASC, p.nama ASC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $startDate->format('Y-m-d'), $endDate->format('Y-m-d'));
    $stmt->execute();
    $result = $stmt->get_result();
    
    $events = [];
    
    while ($row = $result->fetch_assoc()) {
        $daysLeft = $row['days_left'];
        $isExpired = $daysLeft < 0;
        $isNearExpiry = $daysLeft >= 0 && $daysLeft <= 30;
        
        // Determine color based on status
        if ($isExpired) {
            $color = '#dc3545'; // Red for expired
            $className = 'expired-event';
        } elseif ($isNearExpiry) {
            $color = '#ffc107'; // Yellow for near expiry
            $className = 'near-expiry-event';
        } else {
            $color = '#28a745'; // Green for good
            $className = 'good-event';
        }
        
        // Create event for calendar
        $event = [
            'id' => $row['stock_id'],
            'title' => $row['nama'] . ' (' . $row['qty'] . ' pcs)',
            'start' => $row['tanggal_exp'],
            'backgroundColor' => $color,
            'borderColor' => $color,
            'textColor' => '#fff',
            'className' => $className,
            'extendedProps' => [
                'product_id' => $row['product_id'],
                'stock_id' => $row['stock_id'],
                'barcode' => $row['barcode'],
                'nama' => $row['nama'],
                'type' => $row['type'],
                'qty' => $row['qty'],
                'tanggal_exp' => $row['tanggal_exp'],
                'days_left' => $daysLeft,
                'is_expired' => $isExpired,
                'is_near_expiry' => $isNearExpiry
            ]
        ];
        
        $events[] = $event;
    }
    
    echo json_encode([
        'success' => true,
        'events' => $events
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
