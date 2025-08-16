<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "main_order";

try {
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception("Invalid JSON data");
    }
    
    // Validate input data
    if (empty($input['order_id']) || empty($input['customer']) || empty($input['cart']) || empty($input['totals'])) {
        throw new Exception("Missing required order data");
    }
    
    // Start transaction
    $conn->begin_transaction();
    
    // Extract data
    $order_id = $input['order_id'];
    $customer = $input['customer'];
    $cart = $input['cart'];
    $totals = $input['totals'];
    
    // Insert into all_orders table (combined orders + order_info)
    $stmt = $conn->prepare("INSERT INTO all_orders (
        order_id, 
        customer_email, 
        customer_name, 
        customer_phone, 
        customer_address, 
        payment_method, 
        special_instructions, 
        customer_id, 
        subtotal, 
        delivery_fee, 
        tax, 
        discount, 
        total_amount, 
        status, 
        created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
    
    $stmt->bind_param("ssssssssddddd", 
        $order_id,
        $customer['email'],
        $customer['name'],
        $customer['phone'],
        $customer['address'],
        $customer['paymentMethod'],
        $customer['specialInstructions'],
        $customer['customer_id'],
        $totals['subtotal'],
        $totals['delivery_fee'],
        $totals['tax'],
        $totals['discount'],
        $totals['total']
    );
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to create order: " . $stmt->error);
    }
    
    // Insert order items
    $item_stmt = $conn->prepare("INSERT INTO order_items (
        order_id, 
        menu_name, 
        menu_image, 
        menu_description, 
        price, 
        quantity, 
        item_total
    ) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($cart as $item) {
        $item_total = $item['price'] * $item['quantity'];
        $menu_description = isset($item['description']) ? $item['description'] : 'Delicious Bangladeshi cuisine';
        $menu_image = isset($item['image']) ? $item['image'] : '';
        
        $item_stmt->bind_param("ssssdid",
            $order_id,
            $item['name'],
            $menu_image,
            $menu_description,
            $item['price'],
            $item['quantity'],
            $item_total
        );
        
        if (!$item_stmt->execute()) {
            throw new Exception("Failed to add order item: " . $item_stmt->error);
        }
    }
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Order processed successfully',
        'order_id' => $order_id,
        'customer_id' => $customer['customer_id']
    ]);
    
} catch (Exception $e) {
    // Rollback transaction on error
    if (isset($conn)) {
        $conn->rollback();
    }
    
    echo json_encode([
        'success' => false,
        'message' => 'Failed to process order: ' . $e->getMessage()
    ]);
}

if (isset($conn)) {
    $conn->close();
}
?>
