<?php
// customer.php - Backend for Customer Management
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Database configuration - Using same database for all data
$host = 'localhost';
$dbname = 'main_order'; // Use main_order for all data
$username = 'root';     // Update this to your database username
$password = '';         // Update this to your database password

// Create database connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]));
}

// Create/update tables if they don't exist or need modifications
try {
    // Create users table if it doesn't exist
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            user_type ENUM('user', 'admin') DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Check if phone column exists in users table, if not add it
    $stmt = $pdo->prepare("SHOW COLUMNS FROM users LIKE 'phone'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(20) DEFAULT NULL AFTER password");
    }
    
    // Check if address column exists in users table, if not add it
    $stmt = $pdo->prepare("SHOW COLUMNS FROM users LIKE 'address'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN address TEXT DEFAULT NULL AFTER phone");
    }
    
    // Check if customer_email column exists in orders table, if not add it
    $stmt = $pdo->prepare("SHOW COLUMNS FROM orders LIKE 'customer_email'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        // Add customer_email column to orders table
        $pdo->exec("ALTER TABLE orders ADD COLUMN customer_email VARCHAR(100) DEFAULT 'guest@example.com' AFTER order_id");
        
        // Add customer_name column to orders table
        $pdo->exec("ALTER TABLE orders ADD COLUMN customer_name VARCHAR(100) DEFAULT 'Guest Customer' AFTER customer_email");
        
        // Add customer_phone column to orders table
        $pdo->exec("ALTER TABLE orders ADD COLUMN customer_phone VARCHAR(20) DEFAULT '+880 1XXX-XXXXXX' AFTER customer_name");
        
        // Add customer_address column to orders table
        $pdo->exec("ALTER TABLE orders ADD COLUMN customer_address TEXT DEFAULT 'Dhaka, Bangladesh' AFTER customer_phone");
    }
    
    // Insert admin user if not exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = 'foodmood@gmail.com'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO users (name, email, password, user_type) VALUES ('Admin', 'foodmood@gmail.com', '111111', 'admin')");
    }
    
    // Insert sample customers if none exist
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE user_type = 'user'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        // First check if columns exist before inserting with phone/address
        $stmt = $pdo->prepare("SHOW COLUMNS FROM users LIKE 'phone'");
        $stmt->execute();
        $hasPhone = $stmt->rowCount() > 0;
        
        if ($hasPhone) {
            $pdo->exec("
                INSERT INTO users (name, email, password, phone, address, user_type) VALUES 
                ('Ahmed Hassan', 'ahmed@example.com', 'password123', '+880 1712-345678', 'Dhanmondi, Dhaka', 'user'),
                ('Fatema Khan', 'fatema@example.com', 'password123', '+880 1878-901234', 'Uttara, Dhaka', 'user'),
                ('Rahul Das', 'rahul@example.com', 'password123', '+880 1523-456789', 'Gulshan, Dhaka', 'user'),
                ('Nasir Ahmed', 'nasir@example.com', 'password123', '+880 1634-567890', 'Banani, Dhaka', 'user'),
                ('Sadia Rahman', 'sadia@example.com', 'password123', '+880 1745-678901', 'Mirpur, Dhaka', 'user')
            ");
        } else {
            $pdo->exec("
                INSERT INTO users (name, email, password, user_type) VALUES 
                ('Ahmed Hassan', 'ahmed@example.com', 'password123', 'user'),
                ('Fatema Khan', 'fatema@example.com', 'password123', 'user'),
                ('Rahul Das', 'rahul@example.com', 'password123', 'user'),
                ('Nasir Ahmed', 'nasir@example.com', 'password123', 'user'),
                ('Sadia Rahman', 'sadia@example.com', 'password123', 'user')
            ");
        }
        
        // Create some sample orders with customer data (only if orders table has been modified)
        $stmt = $pdo->prepare("SHOW COLUMNS FROM orders LIKE 'customer_email'");
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $customers = ['ahmed@example.com', 'fatema@example.com', 'rahul@example.com'];
            $customerNames = ['Ahmed Hassan', 'Fatema Khan', 'Rahul Das'];
            $customerPhones = ['+880 1712-345678', '+880 1878-901234', '+880 1523-456789'];
            $customerAddresses = ['Dhanmondi, Dhaka', 'Uttara, Dhaka', 'Gulshan, Dhaka'];
            
            for ($i = 1; $i <= 10; $i++) {
                $customerIndex = array_rand($customers);
                $orderId = 'FM' . str_pad($i + 100000, 6, '0', STR_PAD_LEFT);
                $subtotal = rand(200, 800);
                $total = $subtotal + 50; // Adding delivery fee
                $status = ['pending', 'confirmed', 'preparing', 'delivered'][array_rand(['pending', 'confirmed', 'preparing', 'delivered'])];
                
                $pdo->exec("
                    INSERT INTO orders (
                        order_id, customer_email, customer_name, customer_phone, customer_address,
                        order_date, subtotal, delivery_fee, tax, discount, total_amount, status, created_at
                    ) VALUES (
                        '$orderId', '{$customers[$customerIndex]}', '{$customerNames[$customerIndex]}', 
                        '{$customerPhones[$customerIndex]}', '{$customerAddresses[$customerIndex]}',
                        NOW() - INTERVAL " . rand(0, 30) . " DAY, $subtotal, 50, 0, 0, $total, '$status', NOW()
                    )
                ");
                
                // Add sample order items
                $menuItems = [
                    ['Chicken Biryani', 'Aromatic rice with chicken', 350],
                    ['Beef Curry', 'Spicy beef curry', 280],
                    ['Fish Fry', 'Crispy fried fish', 220],
                    ['Dal', 'Lentil curry', 120]
                ];
                
                for ($j = 0; $j < rand(1, 3); $j++) {
                    $menuItem = $menuItems[array_rand($menuItems)];
                    $quantity = rand(1, 2);
                    $itemTotal = $menuItem[2] * $quantity;
                    
                    $pdo->exec("
                        INSERT INTO order_items (
                            order_id, menu_name, menu_description, price, quantity, item_total
                        ) VALUES (
                            '$orderId', '{$menuItem[0]}', '{$menuItem[1]}', {$menuItem[2]}, $quantity, $itemTotal
                        )
                    ");
                }
            }
        }
    }
    
} catch(PDOException $e) {
    // Log error but continue
    error_log('Database setup error: ' . $e->getMessage());
}

// Get action from request
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch($action) {
        case 'getCustomers':
            getCustomers($pdo);
            break;
            
        case 'getCustomerDetails':
            $customerId = $_GET['customer_id'] ?? '';
            if (empty($customerId)) {
                throw new Exception('Customer ID is required');
            }
            getCustomerDetails($pdo, $customerId);
            break;
            
        case 'deleteCustomer':
            $customerId = $_POST['customer_id'] ?? '';
            if (empty($customerId)) {
                throw new Exception('Customer ID is required');
            }
            deleteCustomer($pdo, $customerId);
            break;
            
        case 'getOrdersManagement':
            getOrdersManagement($pdo);
            break;
            
        case 'updateOrderStatusManagement':
            $orderId = $_POST['order_id'] ?? '';
            $status = $_POST['status'] ?? '';
            if (empty($orderId) || empty($status)) {
                throw new Exception('Order ID and status are required');
            }
            updateOrderStatusManagement($pdo, $orderId, $status);
            break;
            
        default:
            throw new Exception('Invalid action: ' . $action);
    }
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

/**
 * Get all customers with their order statistics
 */
function getCustomers($pdo) {
    try {
        // Check which columns exist in users table
        $stmt = $pdo->prepare("SHOW COLUMNS FROM users");
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $hasPhone = in_array('phone', $columns);
        $hasAddress = in_array('address', $columns);
        
        // Build query based on available columns
        $selectFields = "id, name, email, created_at";
        if ($hasPhone) $selectFields .= ", phone";
        if ($hasAddress) $selectFields .= ", address";
        
        // Get all users (excluding admin)
        $stmt = $pdo->prepare("
            SELECT $selectFields
            FROM users 
            WHERE user_type = 'user'
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        $customers = $stmt->fetchAll();

        // For each customer, get their order statistics
        foreach ($customers as &$customer) {
            // Set default values for missing columns
            if (!$hasPhone) $customer['phone'] = '+880 1XXX-XXXXXX';
            if (!$hasAddress) $customer['address'] = 'Dhaka, Bangladesh';
            
            // Get total orders count
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total_orders,
                       COALESCE(SUM(total_amount), 0) as total_spent,
                       MAX(order_date) as last_order_date
                FROM orders 
                WHERE customer_email = ?
            ");
            $stmt->execute([$customer['email']]);
            $orderStats = $stmt->fetch();
            
            $customer['total_orders'] = $orderStats['total_orders'] ?? 0;
            $customer['total_spent'] = $orderStats['total_spent'] ?? 0;
            $customer['last_order_date'] = $orderStats['last_order_date'];
            
            // Generate avatar initials
            $nameParts = explode(' ', $customer['name']);
            $customer['avatar'] = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
        }

        echo json_encode([
            'success' => true,
            'customers' => $customers
        ]);
    } catch(Exception $e) {
        throw new Exception('Error fetching customers: ' . $e->getMessage());
    }
}

/**
 * Get detailed customer information with order history
 */
function getCustomerDetails($pdo, $customerId) {
    try {
        // Check which columns exist in users table
        $stmt = $pdo->prepare("SHOW COLUMNS FROM users");
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $hasPhone = in_array('phone', $columns);
        $hasAddress = in_array('address', $columns);
        
        // Build query based on available columns
        $selectFields = "*";
        
        // Get customer information
        $stmt = $pdo->prepare("SELECT $selectFields FROM users WHERE id = ? AND user_type = 'user'");
        $stmt->execute([$customerId]);
        $customer = $stmt->fetch();

        if (!$customer) {
            throw new Exception('Customer not found');
        }
        
        // Set default values for missing columns
        if (!$hasPhone) $customer['phone'] = '+880 1XXX-XXXXXX';
        if (!$hasAddress) $customer['address'] = 'Dhaka, Bangladesh';

        // Get customer's order history
        $stmt = $pdo->prepare("
            SELECT order_id, order_date, total_amount, status, created_at
            FROM orders 
            WHERE customer_email = ?
            ORDER BY order_date DESC
            LIMIT 20
        ");
        $stmt->execute([$customer['email']]);
        $orders = $stmt->fetchAll();

        // Get order statistics
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as total_orders,
                   COALESCE(SUM(total_amount), 0) as total_spent,
                   COALESCE(AVG(total_amount), 0) as avg_order_value,
                   MAX(order_date) as last_order_date
            FROM orders 
            WHERE customer_email = ?
        ");
        $stmt->execute([$customer['email']]);
        $stats = $stmt->fetch();

        echo json_encode([
            'success' => true,
            'customer' => $customer,
            'orders' => $orders,
            'stats' => $stats
        ]);
    } catch(Exception $e) {
        throw new Exception('Error fetching customer details: ' . $e->getMessage());
    }
}

/**
 * Delete customer and all their orders
 */
function deleteCustomer($pdo, $customerId) {
    try {
        // Start transaction
        $pdo->beginTransaction();

        // Get customer email first
        $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ? AND user_type = 'user'");
        $stmt->execute([$customerId]);
        $customer = $stmt->fetch();

        if (!$customer) {
            throw new Exception('Customer not found');
        }

        // Delete all order items for this customer's orders (only if customer_email column exists)
        $stmt = $pdo->prepare("SHOW COLUMNS FROM orders LIKE 'customer_email'");
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->prepare("
                DELETE oi FROM order_items oi
                JOIN orders o ON oi.order_id = o.order_id
                WHERE o.customer_email = ?
            ");
            $stmt->execute([$customer['email']]);

            // Delete all orders for this customer
            $stmt = $pdo->prepare("DELETE FROM orders WHERE customer_email = ?");
            $stmt->execute([$customer['email']]);
            $deletedOrders = $stmt->rowCount();
        } else {
            $deletedOrders = 0;
        }

        // Delete the customer
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$customerId]);

        if ($stmt->rowCount() === 0) {
            throw new Exception('Customer could not be deleted');
        }

        // Commit transaction
        $pdo->commit();

        echo json_encode([
            'success' => true,
            'message' => "Customer and {$deletedOrders} orders deleted successfully"
        ]);
    } catch(Exception $e) {
        // Rollback transaction
        $pdo->rollback();
        throw new Exception('Error deleting customer: ' . $e->getMessage());
    }
}

/**
 * Get orders for management section with customer information
 */
function getOrdersManagement($pdo) {
    try {
        // Check if customer columns exist in orders table
        $stmt = $pdo->prepare("SHOW COLUMNS FROM orders LIKE 'customer_email'");
        $stmt->execute();
        $hasCustomerColumns = $stmt->rowCount() > 0;
        
        if ($hasCustomerColumns) {
            // Get orders with existing customer info columns
            $stmt = $pdo->prepare("
                SELECT 
                    o.order_id,
                    o.order_date,
                    o.subtotal,
                    o.delivery_fee,
                    o.tax,
                    o.discount,
                    o.total_amount,
                    o.status,
                    COALESCE(o.customer_email, 'guest@example.com') as customer_email,
                    COALESCE(o.customer_name, 'Guest Customer') as customer_name,
                    COALESCE(o.customer_phone, '+880 1XXX-XXXXXX') as customer_phone,
                    COALESCE(o.customer_address, 'Dhaka, Bangladesh') as customer_address,
                    o.created_at,
                    COUNT(oi.item_id) as items_count
                FROM orders o
                LEFT JOIN order_items oi ON o.order_id = oi.order_id
                GROUP BY o.order_id
                ORDER BY o.order_date DESC
                LIMIT 50
            ");
        } else {
            // Get orders without customer columns (fallback)
            $stmt = $pdo->prepare("
                SELECT 
                    o.order_id,
                    o.order_date,
                    o.subtotal,
                    o.delivery_fee,
                    o.tax,
                    o.discount,
                    o.total_amount,
                    o.status,
                    'guest@example.com' as customer_email,
                    'Guest Customer' as customer_name,
                    '+880 1XXX-XXXXXX' as customer_phone,
                    'Dhaka, Bangladesh' as customer_address,
                    o.created_at,
                    COUNT(oi.item_id) as items_count
                FROM orders o
                LEFT JOIN order_items oi ON o.order_id = oi.order_id
                GROUP BY o.order_id
                ORDER BY o.order_date DESC
                LIMIT 50
            ");
        }
        
        $stmt->execute();
        $orders = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'orders' => $orders
        ]);
    } catch(Exception $e) {
        throw new Exception('Error fetching orders for management: ' . $e->getMessage());
    }
}

/**
 * Update order status for management section
 */
function updateOrderStatusManagement($pdo, $orderId, $status) {
    try {
        // Validate status
        $validStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'out-for-delivery', 'delivered', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            throw new Exception('Invalid status. Valid statuses are: ' . implode(', ', $validStatuses));
        }

        // Check if order exists
        $stmt = $pdo->prepare("SELECT order_id FROM orders WHERE order_id = ?");
        $stmt->execute([$orderId]);
        if (!$stmt->fetch()) {
            throw new Exception('Order not found');
        }

        // Update order status
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
        $stmt->execute([$status, $orderId]);

        if ($stmt->rowCount() === 0) {
            throw new Exception('Order status was not changed (may already be the same status)');
        }

        echo json_encode([
            'success' => true,
            'message' => "Order {$orderId} status updated to {$status} successfully"
        ]);
    } catch(Exception $e) {
        throw new Exception('Error updating order status: ' . $e->getMessage());
    }
}

/**
 * Helper function to log errors
 */
function logError($message) {
    $logFile = 'customer_errors.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[{$timestamp}] {$message}\n", FILE_APPEND | LOCK_EX);
}
?>
