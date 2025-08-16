<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'admin_api_errors.log');

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "main_order";

// Log function for debugging
function logDebug($message) {
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents('admin_debug.log', "[$timestamp] $message\n", FILE_APPEND);
}

logDebug("Admin API called");

try {
    // Create PDO connection
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    logDebug("Database connected successfully");
    
    // Create necessary tables if they don't exist
    createTables($conn);
    
} catch(PDOException $e) {
    logDebug("Database connection failed: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

// Get action from request
$action = $_GET['action'] ?? $_POST['action'] ?? '';
logDebug("Action requested: " . $action);

try {
    switch($action) {
        // Dashboard Actions
        case 'getDashboardStats':
            getDashboardStats($conn);
            break;
            
        case 'getRecentOrders':
            getRecentOrders($conn);
            break;
            
        case 'getPopularItems':
            getPopularItems($conn);
            break;
            
        // Order Management Actions
        case 'getAllOrders':
        case 'getOrdersManagement':
            getOrdersManagement($conn);
            break;
            
        case 'getOrderDetails':
            $orderId = $_GET['order_id'] ?? '';
            getOrderDetails($conn, $orderId);
            break;
            
        case 'updateOrderStatus':
            $orderId = $_POST['order_id'] ?? '';
            $status = $_POST['status'] ?? '';
            updateOrderStatus($conn, $orderId, $status);
            break;
            
        case 'deleteOrder':
            $orderId = $_POST['order_id'] ?? '';
            deleteOrder($conn, $orderId);
            break;
            
        // Menu Management Actions
        case 'getMenuItems':
            getMenuItems($conn);
            break;
            
        case 'addMenuItem':
            addMenuItem($conn, $_POST);
            break;
            
        case 'updateMenuItem':
            updateMenuItem($conn, $_POST);
            break;
            
        case 'deleteMenuItem':
            $itemId = $_POST['id'] ?? '';
            deleteMenuItem($conn, $itemId);
            break;
            
        case 'toggleAvailability':
            $itemId = $_POST['id'] ?? '';
            $available = $_POST['available'] ?? '0';
            toggleAvailability($conn, $itemId, $available);
            break;
            
        // Customer Management Actions
        case 'getCustomers':
            getCustomers($conn);
            break;
            
        case 'getCustomerDetails':
            $customerId = $_GET['customer_id'] ?? '';
            getCustomerDetails($conn, $customerId);
            break;
            
        case 'deleteCustomer':
            $customerId = $_POST['customer_id'] ?? '';
            deleteCustomer($conn, $customerId);
            break;
            
        // Analytics Actions
        case 'getAnalytics':
            $period = $_GET['period'] ?? 'month';
            getAnalytics($conn, $period);
            break;
            
        default:
            logDebug("Invalid action: " . $action);
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action: ' . $action]);
    }
    
} catch(Exception $e) {
    logDebug("Error in action $action: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}

// Close connection
$conn = null;

// ==================== FUNCTION DEFINITIONS ====================

function createTables($conn) {
    try {
        // Create menu_items table if not exists
        $menuItemsSQL = "
            CREATE TABLE IF NOT EXISTS menu_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                description TEXT,
                price DECIMAL(10,2) NOT NULL,
                category VARCHAR(100),
                image TEXT,
                available TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ";
        
        // Create orders table if not exists
        $ordersSQL = "
            CREATE TABLE IF NOT EXISTS orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_id VARCHAR(50) UNIQUE NOT NULL,
                customer_name VARCHAR(255) DEFAULT 'Guest Customer',
                customer_email VARCHAR(255) DEFAULT 'guest@example.com',
                customer_phone VARCHAR(20) DEFAULT '+880 1XXX-XXXXXX',
                customer_address TEXT DEFAULT 'Dhaka, Bangladesh',
                subtotal DECIMAL(10,2) DEFAULT 0,
                delivery_fee DECIMAL(10,2) DEFAULT 0,
                tax DECIMAL(10,2) DEFAULT 0,
                discount DECIMAL(10,2) DEFAULT 0,
                total_amount DECIMAL(10,2) NOT NULL,
                status ENUM('pending', 'confirmed', 'preparing', 'ready', 'out-for-delivery', 'delivered', 'cancelled') DEFAULT 'pending',
                order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ";
        
        // Create order_items table if not exists
        $orderItemsSQL = "
            CREATE TABLE IF NOT EXISTS order_items (
                item_id INT AUTO_INCREMENT PRIMARY KEY,
                order_id VARCHAR(50) NOT NULL,
                menu_name VARCHAR(255) NOT NULL,
                menu_image TEXT,
                menu_description TEXT,
                price DECIMAL(10,2) NOT NULL,
                quantity INT NOT NULL,
                item_total DECIMAL(10,2) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_order_id (order_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ";
        
        // Create order_info table if not exists
        $orderInfoSQL = "
            CREATE TABLE IF NOT EXISTS order_info (
                id INT AUTO_INCREMENT PRIMARY KEY,
                customer_id VARCHAR(50),
                customer_name VARCHAR(255) NOT NULL,
                customer_email VARCHAR(255) NOT NULL,
                customer_phone VARCHAR(20) NOT NULL,
                customer_address TEXT NOT NULL,
                payment_method VARCHAR(50) NOT NULL,
                special_instructions TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ";
        
        $conn->exec($menuItemsSQL);
        $conn->exec($ordersSQL);
        $conn->exec($orderItemsSQL);
        $conn->exec($orderInfoSQL);
        
        logDebug("Tables created/verified successfully");
        
    } catch(Exception $e) {
        logDebug("Error creating tables: " . $e->getMessage());
    }
}

// ==================== DASHBOARD FUNCTIONS ====================

function getDashboardStats($conn) {
    try {
        $today = date('Y-m-d');
        
        // Today's orders and revenue
        $stmt = $conn->prepare("
            SELECT 
                COUNT(*) as today_orders,
                COALESCE(SUM(total_amount), 0) as today_revenue
            FROM orders 
            WHERE DATE(order_date) = ?
        ");
        $stmt->execute([$today]);
        $todayData = $stmt->fetch();
        
        // Total orders
        $stmt = $conn->prepare("SELECT COUNT(*) as total_orders FROM orders");
        $stmt->execute();
        $totalOrders = $stmt->fetch()['total_orders'];
        
        // Average order value this month
        $stmt = $conn->prepare("
            SELECT AVG(total_amount) as avg_value 
            FROM orders 
            WHERE MONTH(order_date) = MONTH(CURRENT_DATE()) 
            AND YEAR(order_date) = YEAR(CURRENT_DATE())
            AND total_amount > 0
        ");
        $stmt->execute();
        $avgOrderValue = $stmt->fetch()['avg_value'];
        
        logDebug("Dashboard stats calculated successfully");
        
        echo json_encode([
            'success' => true,
            'todayOrders' => (int)$todayData['today_orders'],
            'todayRevenue' => round($todayData['today_revenue']),
            'totalOrders' => (int)$totalOrders,
            'avgOrderValue' => round($avgOrderValue ?: 0),
            'todayOrdersGrowth' => 0,
            'todayRevenueGrowth' => 0
        ]);
        
    } catch(Exception $e) {
        logDebug("Error in getDashboardStats: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function getRecentOrders($conn) {
    try {
        $stmt = $conn->prepare("
            SELECT 
                o.*,
                COUNT(oi.item_id) as items_count
            FROM orders o
            LEFT JOIN order_items oi ON o.order_id = oi.order_id
            GROUP BY o.order_id
            ORDER BY o.order_date DESC
            LIMIT 15
        ");
        $stmt->execute();
        $orders = $stmt->fetchAll();
        
        logDebug("Recent orders fetched: " . count($orders));
        
        echo json_encode(['success' => true, 'orders' => $orders]);
        
    } catch(Exception $e) {
        logDebug("Error in getRecentOrders: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function getPopularItems($conn) {
    try {
        $stmt = $conn->prepare("
            SELECT 
                menu_name,
                COUNT(*) as order_count,
                SUM(quantity) as total_quantity
            FROM order_items
            GROUP BY menu_name
            ORDER BY order_count DESC
            LIMIT 10
        ");
        $stmt->execute();
        $items = $stmt->fetchAll();
        
        logDebug("Popular items fetched: " . count($items));
        
        echo json_encode(['success' => true, 'items' => $items]);
        
    } catch(Exception $e) {
        logDebug("Error in getPopularItems: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== ORDER MANAGEMENT FUNCTIONS ====================

function getOrdersManagement($conn) {
    try {
        $stmt = $conn->prepare("
            SELECT 
                o.*,
                COUNT(oi.item_id) as items_count,
                SUM(oi.quantity) as total_items
            FROM orders o
            LEFT JOIN order_items oi ON o.order_id = oi.order_id
            GROUP BY o.order_id
            ORDER BY o.order_date DESC
        ");
        $stmt->execute();
        $orders = $stmt->fetchAll();
        
        logDebug("Orders management fetched: " . count($orders));
        
        echo json_encode(['success' => true, 'orders' => $orders]);
        
    } catch(Exception $e) {
        logDebug("Error in getOrdersManagement: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function getOrderDetails($conn, $orderId) {
    try {
        if (empty($orderId)) {
            throw new Exception('Order ID is required');
        }
        
        // Get order details
        $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();
        
        if (!$order) {
            throw new Exception('Order not found');
        }
        
        // Get order items
        $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$orderId]);
        $items = $stmt->fetchAll();
        
        logDebug("Order details fetched for: " . $orderId);
        
        echo json_encode([
            'success' => true,
            'order' => $order,
            'items' => $items
        ]);
        
    } catch(Exception $e) {
        logDebug("Error in getOrderDetails: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function updateOrderStatus($conn, $orderId, $status) {
    try {
        if (empty($orderId) || empty($status)) {
            throw new Exception('Order ID and status are required');
        }
        
        $validStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'out-for-delivery', 'delivered', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            throw new Exception('Invalid status');
        }
        
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
        $stmt->execute([$status, $orderId]);
        
        if ($stmt->rowCount() === 0) {
            throw new Exception('Order not found or no changes made');
        }
        
        logDebug("Order status updated: $orderId to $status");
        
        echo json_encode(['success' => true, 'message' => 'Order status updated successfully']);
        
    } catch(Exception $e) {
        logDebug("Error in updateOrderStatus: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function deleteOrder($conn, $orderId) {
    try {
        if (empty($orderId)) {
            throw new Exception('Order ID is required');
        }
        
        $conn->beginTransaction();
        
        // Delete order items first
        $stmt = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
        $stmt->execute([$orderId]);
        
        // Delete order
        $stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
        $stmt->execute([$orderId]);
        
        if ($stmt->rowCount() === 0) {
            throw new Exception('Order not found');
        }
        
        $conn->commit();
        
        logDebug("Order deleted: " . $orderId);
        
        echo json_encode(['success' => true, 'message' => 'Order deleted successfully']);
        
    } catch(Exception $e) {
        $conn->rollback();
        logDebug("Error in deleteOrder: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== MENU MANAGEMENT FUNCTIONS ====================

function getMenuItems($conn) {
    try {
        $stmt = $conn->prepare("SELECT * FROM menu_items ORDER BY created_at DESC");
        $stmt->execute();
        $items = $stmt->fetchAll();
        
        logDebug("Menu items fetched: " . count($items));
        
        echo json_encode(['success' => true, 'items' => $items]);
        
    } catch(Exception $e) {
        logDebug("Error in getMenuItems: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function addMenuItem($conn, $data) {
    try {
        $required = ['name', 'description', 'price', 'category', 'image'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new Exception("Field '$field' is required");
            }
        }
        
        $stmt = $conn->prepare("
            INSERT INTO menu_items (name, description, price, category, image, available) 
            VALUES (?, ?, ?, ?, ?, 1)
        ");
        $stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['category'],
            $data['image']
        ]);
        
        logDebug("Menu item added: " . $data['name']);
        
        echo json_encode(['success' => true, 'message' => 'Menu item added successfully']);
        
    } catch(Exception $e) {
        logDebug("Error in addMenuItem: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function updateMenuItem($conn, $data) {
    try {
        $required = ['id', 'name', 'description', 'price', 'category', 'image'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new Exception("Field '$field' is required");
            }
        }
        
        $stmt = $conn->prepare("
            UPDATE menu_items 
            SET name = ?, description = ?, price = ?, category = ?, image = ?
            WHERE id = ?
        ");
        $stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['category'],
            $data['image'],
            $data['id']
        ]);
        
        if ($stmt->rowCount() === 0) {
            throw new Exception('Menu item not found or no changes made');
        }
        
        logDebug("Menu item updated: " . $data['name']);
        
        echo json_encode(['success' => true, 'message' => 'Menu item updated successfully']);
        
    } catch(Exception $e) {
        logDebug("Error in updateMenuItem: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function deleteMenuItem($conn, $itemId) {
    try {
        if (empty($itemId)) {
            throw new Exception('Menu item ID is required');
        }
        
        $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->execute([$itemId]);
        
        if ($stmt->rowCount() === 0) {
            throw new Exception('Menu item not found');
        }
        
        logDebug("Menu item deleted: " . $itemId);
        
        echo json_encode(['success' => true, 'message' => 'Menu item deleted successfully']);
        
    } catch(Exception $e) {
        logDebug("Error in deleteMenuItem: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function toggleAvailability($conn, $itemId, $available) {
    try {
        if (empty($itemId)) {
            throw new Exception('Menu item ID is required');
        }
        
        $stmt = $conn->prepare("UPDATE menu_items SET available = ? WHERE id = ?");
        $stmt->execute([$available, $itemId]);
        
        if ($stmt->rowCount() === 0) {
            throw new Exception('Menu item not found or no changes made');
        }
        
        logDebug("Menu item availability updated: $itemId to $available");
        
        echo json_encode(['success' => true, 'message' => 'Availability updated successfully']);
        
    } catch(Exception $e) {
        logDebug("Error in toggleAvailability: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== CUSTOMER MANAGEMENT FUNCTIONS ====================

function getCustomers($conn) {
    try {
        $stmt = $conn->prepare("
            SELECT 
                oi.id,
                oi.customer_name,
                oi.customer_email,
                oi.customer_phone,
                oi.customer_address,
                oi.created_at,
                COUNT(DISTINCT o.order_id) as total_orders,
                COALESCE(SUM(o.total_amount), 0) as total_spent,
                SUBSTRING(oi.customer_name, 1, 1) as avatar
            FROM order_info oi
            LEFT JOIN orders o ON oi.customer_email = o.customer_email
            GROUP BY oi.id, oi.customer_email
            ORDER BY oi.created_at DESC
        ");
        $stmt->execute();
        $customers = $stmt->fetchAll();
        
        logDebug("Customers fetched: " . count($customers));
        
        echo json_encode(['success' => true, 'customers' => $customers]);
        
    } catch(Exception $e) {
        logDebug("Error in getCustomers: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function getCustomerDetails($conn, $customerId) {
    try {
        if (empty($customerId)) {
            throw new Exception('Customer ID is required');
        }
        
        // Get customer info
        $stmt = $conn->prepare("SELECT * FROM order_info WHERE id = ?");
        $stmt->execute([$customerId]);
        $customer = $stmt->fetch();
        
        if (!$customer) {
            throw new Exception('Customer not found');
        }
        
        // Get customer orders
        $stmt = $conn->prepare("
            SELECT * FROM orders 
            WHERE customer_email = ? 
            ORDER BY order_date DESC 
            LIMIT 20
        ");
        $stmt->execute([$customer['customer_email']]);
        $orders = $stmt->fetchAll();
        
        // Get customer statistics
        $stmt = $conn->prepare("
            SELECT 
                COUNT(*) as total_orders,
                COALESCE(SUM(total_amount), 0) as total_spent,
                COALESCE(AVG(total_amount), 0) as avg_order_value,
                MAX(order_date) as last_order_date
            FROM orders 
            WHERE customer_email = ?
        ");
        $stmt->execute([$customer['customer_email']]);
        $stats = $stmt->fetch();
        
        logDebug("Customer details fetched for: " . $customerId);
        
        echo json_encode([
            'success' => true,
            'customer' => $customer,
            'orders' => $orders,
            'stats' => $stats
        ]);
        
    } catch(Exception $e) {
        logDebug("Error in getCustomerDetails: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function deleteCustomer($conn, $customerId) {
    try {
        if (empty($customerId)) {
            throw new Exception('Customer ID is required');
        }
        
        $conn->beginTransaction();
        
        // Get customer email first
        $stmt = $conn->prepare("SELECT customer_email FROM order_info WHERE id = ?");
        $stmt->execute([$customerId]);
        $customer = $stmt->fetch();
        
        if (!$customer) {
            throw new Exception('Customer not found');
        }
        
        // Delete order items for this customer
        $stmt = $conn->prepare("
            DELETE oi FROM order_items oi 
            JOIN orders o ON oi.order_id = o.order_id 
            WHERE o.customer_email = ?
        ");
        $stmt->execute([$customer['customer_email']]);
        
        // Delete orders for this customer
        $stmt = $conn->prepare("DELETE FROM orders WHERE customer_email = ?");
        $stmt->execute([$customer['customer_email']]);
        
        // Delete customer info
        $stmt = $conn->prepare("DELETE FROM order_info WHERE id = ?");
        $stmt->execute([$customerId]);
        
        $conn->commit();
        
        logDebug("Customer deleted: " . $customerId);
        
        echo json_encode(['success' => true, 'message' => 'Customer deleted successfully']);
        
    } catch(Exception $e) {
        $conn->rollback();
        logDebug("Error in deleteCustomer: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== ANALYTICS FUNCTIONS ====================

function getAnalytics($conn, $period = 'month') {
    try {
        $whereClause = '';
        $periodText = '';
        
        switch($period) {
            case 'today':
                $whereClause = "WHERE DATE(order_date) = CURRENT_DATE()";
                $periodText = 'today';
                break;
            case 'week':
                $whereClause = "WHERE order_date >= DATE_SUB(CURRENT_DATE(), INTERVAL 7 DAY)";
                $periodText = 'this week';
                break;
            case 'month':
                $whereClause = "WHERE MONTH(order_date) = MONTH(CURRENT_DATE()) AND YEAR(order_date) = YEAR(CURRENT_DATE())";
                $periodText = 'this month';
                break;
            case 'year':
                $whereClause = "WHERE YEAR(order_date) = YEAR(CURRENT_DATE())";
                $periodText = 'this year';
                break;
            default:
                $whereClause = "WHERE MONTH(order_date) = MONTH(CURRENT_DATE()) AND YEAR(order_date) = YEAR(CURRENT_DATE())";
                $periodText = 'this month';
        }
        
        // Get analytics data
        $stmt = $conn->prepare("
            SELECT 
                COUNT(DISTINCT order_id) as total_orders,
                COUNT(DISTINCT customer_email) as total_customers,
                COALESCE(SUM(total_amount), 0) as total_revenue,
                COALESCE(AVG(total_amount), 0) as avg_order_value
            FROM orders 
            $whereClause
        ");
        $stmt->execute();
        $analytics = $stmt->fetch();
        
        // Round values
        $analytics['total_revenue'] = round($analytics['total_revenue']);
        $analytics['avg_order_value'] = round($analytics['avg_order_value']);
        
        logDebug("Analytics fetched for period: " . $period);
        
        echo json_encode([
            'success' => true,
            'analytics' => $analytics,
            'period' => $periodText
        ]);
        
    } catch(Exception $e) {
        logDebug("Error in getAnalytics: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

logDebug("Admin API execution completed");
?>
