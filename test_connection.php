<?php
// test_connection.php - Simple database test
$servername = "localhost";
$username = "root";        // Your MySQL username
$password = "";            // Your MySQL password (usually empty for XAMPP)
$dbname = "main_order";

echo "<h2>Database Test Results</h2>";

try {
    // Test connection
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✅ Database connected successfully!</p>";
    
    // Test orders table
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>Orders count:</strong> " . $result['count'] . "</p>";
    
    // Test order_items table
    $stmt = $pdo->query("SELECT SUM(quantity) as total FROM order_items");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>Total items:</strong> " . ($result['total'] ?? 0) . "</p>";
    
    // Show actual data
    echo "<h3>Sample Orders:</h3>";
    $stmt = $pdo->query("SELECT order_id, status, total_amount FROM orders LIMIT 3");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($orders as $order) {
        echo "<p>Order: {$order['order_id']}, Status: {$order['status']}, Amount: {$order['total_amount']}</p>";
    }
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
