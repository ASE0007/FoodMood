<?php
// get_stats.php - Fixed version
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

$servername = "localhost";
$username = "root";        // Change if different
$password = "";            // Change if you have a password
$dbname = "main_order";

$response = [
    'success' => false,
    'customers' => 0,
    'total_orders' => 0,
    'menu_items' => 0,
    'delivered_orders' => 0,
    'error' => null
];

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get total orders count
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $response['total_orders'] = (int)$result['count'];
    $response['customers'] = (int)$result['count']; // Assuming each order is from different customer
    
    // Get total menu items (sum of quantities)
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) as total FROM order_items");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $response['menu_items'] = (int)$result['total'];
    
    // Get delivered orders count
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE status = 'delivered'");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $response['delivered_orders'] = (int)$result['count'];
    
    $response['success'] = true;
    
} catch(PDOException $e) {
    $response['error'] = "Database error: " . $e->getMessage();
}

// Output JSON
echo json_encode($response);
?>
