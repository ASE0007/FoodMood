<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "main_order";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
}

// Get action parameter
$action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : '');

// Handle different actions
switch ($action) {
    
    // ===========================================
    // DASHBOARD ACTIONS - Updated for all_orders
    // ===========================================
    
    case 'getDashboardStatsFromAllOrders':
        getDashboardStatsFromAllOrders($conn);
        break;
        
    case 'getRecentOrdersFromAllOrders':
        getRecentOrdersFromAllOrders($conn);
        break;
        
    // ===========================================
    // ORDERS MANAGEMENT - Updated for all_orders
    // ===========================================
    
    case 'getOrdersManagementFromAllOrders':
        getOrdersManagementFromAllOrders($conn);
        break;
        
    case 'getOrderDetailsFromAllOrders':
        $order_id = isset($_GET['order_id']) ? $_GET['order_id'] : '';
        getOrderDetailsFromAllOrders($conn, $order_id);
        break;
        
    case 'updateOrderStatusInAllOrders':
        updateOrderStatusInAllOrders($conn);
        break;
        
    case 'deleteOrderFromAllOrders':
        deleteOrderFromAllOrders($conn);
        break;
        
    // ===========================================
    // CUSTOMERS - Updated for all_orders
    // ===========================================
    
    case 'getCustomersFromAllOrders':
        getCustomersFromAllOrders($conn);
        break;
        
    // ===========================================
    // ANALYTICS - Updated for all_orders
    // ===========================================
    
    case 'getAnalyticsFromAllOrders':
        $period = isset($_GET['period']) ? $_GET['period'] : 'month';
        getAnalyticsFromAllOrders($conn, $period);
        break;
        
    // ===========================================
    // MENU MANAGEMENT (unchanged)
    // ===========================================
    
    case 'getMenuItems':
        getMenuItems($conn);
        break;
        
    case 'addMenuItem':
        addMenuItem($conn);
        break;
        
    case 'updateMenuItem':
        updateMenuItem($conn);
        break;
        
    case 'deleteMenuItem':
        deleteMenuItem($conn);
        break;
        
    case 'toggleAvailability':
        toggleAvailability($conn);
        break;
        
    // ===========================================
    // POPULAR ITEMS (unchanged)
    // ===========================================
    
    case 'getPopularItems':
        getPopularItems($conn);
        break;
        
    // ===========================================
    // FALLBACK ACTIONS (for backward compatibility)
    // ===========================================
    
    case 'getDashboardStats':
        getDashboardStatsFromAllOrders($conn);
        break;
        
    case 'getRecentOrders':
        getRecentOrdersFromAllOrders($conn);
        break;
        
    case 'getCustomers':
        getCustomersFromAllOrders($conn);
        break;
        
    case 'getOrdersManagement':
        getOrdersManagementFromAllOrders($conn);
        break;
        
    case 'getOrderDetails':
        $order_id = isset($_GET['order_id']) ? $_GET['order_id'] : '';
        getOrderDetailsFromAllOrders($conn, $order_id);
        break;
        
    case 'updateOrderStatus':
        updateOrderStatusInAllOrders($conn);
        break;
        
    case 'deleteOrder':
        deleteOrderFromAllOrders($conn);
        break;
        
    case 'getAnalytics':
        $period = isset($_GET['period']) ? $_GET['period'] : 'month';
        getAnalyticsFromAllOrders($conn, $period);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action: ' . $action]);
        break;
}

// ===========================================
// DASHBOARD FUNCTIONS - Updated for all_orders
// ===========================================

function getDashboardStatsFromAllOrders($conn) {
    try {
        // Today's orders
        $today = date('Y-m-d');
        $todayOrdersQuery = "SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as revenue 
                            FROM all_orders 
                            WHERE DATE(created_at) = '$today'";
        $todayResult = $conn->query($todayOrdersQuery);
        $todayData = $todayResult->fetch_assoc();
        
        // Total orders
        $totalOrdersQuery = "SELECT COUNT(*) as count FROM all_orders";
        $totalResult = $conn->query($totalOrdersQuery);
        $totalData = $totalResult->fetch_assoc();
        
        // Average order value
        $avgQuery = "SELECT COALESCE(AVG(total_amount), 0) as avg_value FROM all_orders";
        $avgResult = $conn->query($avgQuery);
        $avgData = $avgResult->fetch_assoc();
        
        echo json_encode([
            'success' => true,
            'todayOrders' => (int)$todayData['count'],
            'todayRevenue' => number_format($todayData['revenue'], 0),
            'totalOrders' => (int)$totalData['count'],
            'avgOrderValue' => number_format($avgData['avg_value'], 0)
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function getRecentOrdersFromAllOrders($conn) {
    try {
        $query = "SELECT ao.*, 
                        COALESCE(
                            (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = ao.order_id), 
                            0
                        ) as items_count
                 FROM all_orders ao 
                 ORDER BY ao.created_at DESC 
                 LIMIT 10";
        
        $result = $conn->query($query);
        $orders = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $orders[] = $row;
            }
        }
        
        echo json_encode([
            'success' => true,
            'orders' => $orders
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ===========================================
// ORDERS MANAGEMENT FUNCTIONS - Updated for all_orders
// ===========================================

function getOrdersManagementFromAllOrders($conn) {
    try {
        $query = "SELECT * FROM all_orders ORDER BY created_at DESC";
        $result = $conn->query($query);
        $orders = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $orders[] = $row;
            }
        }
        
        echo json_encode([
            'success' => true,
            'orders' => $orders
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function getOrderDetailsFromAllOrders($conn, $order_id) {
    try {
        if (empty($order_id)) {
            throw new Exception('Order ID is required');
        }
        
        // Get order details from all_orders
        $orderQuery = "SELECT * FROM all_orders WHERE order_id = ?";
        $stmt = $conn->prepare($orderQuery);
        $stmt->bind_param("s", $order_id);
        $stmt->execute();
        $orderResult = $stmt->get_result();
        
        if ($orderResult->num_rows === 0) {
            throw new Exception('Order not found');
        }
        
        $order = $orderResult->fetch_assoc();
        
        // Get order items
        $itemsQuery = "SELECT * FROM order_items WHERE order_id = ?";
        $stmt = $conn->prepare($itemsQuery);
        $stmt->bind_param("s", $order_id);
        $stmt->execute();
        $itemsResult = $stmt->get_result();
        
        $items = [];
        while ($row = $itemsResult->fetch_assoc()) {
            $items[] = $row;
        }
        
        echo json_encode([
            'success' => true,
            'order' => $order,
            'items' => $items
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function updateOrderStatusInAllOrders($conn) {
    try {
        $order_id = $_POST['order_id'] ?? '';
        $status = $_POST['status'] ?? '';
        
        if (empty($order_id) || empty($status)) {
            throw new Exception('Order ID and status are required');
        }
        
        $query = "UPDATE all_orders SET status = ? WHERE order_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $status, $order_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Order status updated successfully']);
        } else {
            throw new Exception('Failed to update order status');
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function deleteOrderFromAllOrders($conn) {
    try {
        $order_id = $_POST['order_id'] ?? '';
        
        if (empty($order_id)) {
            throw new Exception('Order ID is required');
        }
        
        // Start transaction
        $conn->begin_transaction();
        
        // Delete order items first (due to foreign key constraint)
        $deleteItemsQuery = "DELETE FROM order_items WHERE order_id = ?";
        $stmt = $conn->prepare($deleteItemsQuery);
        $stmt->bind_param("s", $order_id);
        $stmt->execute();
        
        // Delete order from all_orders
        $deleteOrderQuery = "DELETE FROM all_orders WHERE order_id = ?";
        $stmt = $conn->prepare($deleteOrderQuery);
        $stmt->bind_param("s", $order_id);
        
        if ($stmt->execute()) {
            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Order deleted successfully']);
        } else {
            $conn->rollback();
            throw new Exception('Failed to delete order');
        }
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ===========================================
// CUSTOMERS FUNCTIONS - Updated for all_orders
// ===========================================

function getCustomersFromAllOrders($conn) {
    try {
        $query = "SELECT DISTINCT 
                    customer_name, 
                    customer_email, 
                    customer_phone, 
                    customer_address, 
                    payment_method, 
                    special_instructions, 
                    customer_id,
                    MIN(created_at) as created_at
                 FROM all_orders 
                 WHERE customer_email IS NOT NULL AND customer_email != ''
                 GROUP BY customer_email
                 ORDER BY created_at DESC";
        
        $result = $conn->query($query);
        $customers = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $customers[] = $row;
            }
        }
        
        echo json_encode([
            'success' => true,
            'customers' => $customers
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ===========================================
// ANALYTICS FUNCTIONS - Updated for all_orders
// ===========================================

function getAnalyticsFromAllOrders($conn, $period) {
    try {
        // Total revenue
        $totalRevenueQuery = "SELECT COALESCE(SUM(total_amount), 0) as total_revenue FROM all_orders";
        $totalResult = $conn->query($totalRevenueQuery);
        $totalRevenue = $totalResult->fetch_assoc()['total_revenue'];
        
        // Monthly revenue
        $currentMonth = date('Y-m');
        $monthlyRevenueQuery = "SELECT COALESCE(SUM(total_amount), 0) as monthly_revenue 
                               FROM all_orders 
                               WHERE DATE_FORMAT(created_at, '%Y-%m') = '$currentMonth'";
        $monthlyResult = $conn->query($monthlyRevenueQuery);
        $monthlyRevenue = $monthlyResult->fetch_assoc()['monthly_revenue'];
        
        // Customers served
        $customersQuery = "SELECT COUNT(DISTINCT customer_email) as customers_served 
                          FROM all_orders 
                          WHERE customer_email IS NOT NULL AND customer_email != ''";
        $customersResult = $conn->query($customersQuery);
        $customersServed = $customersResult->fetch_assoc()['customers_served'];
        
        // Average revenue
        $avgRevenueQuery = "SELECT COALESCE(AVG(total_amount), 0) as avg_revenue FROM all_orders";
        $avgResult = $conn->query($avgRevenueQuery);
        $avgRevenue = $avgResult->fetch_assoc()['avg_revenue'];
        
        // Delivered orders
        $deliveredQuery = "SELECT COUNT(*) as delivered_orders FROM all_orders WHERE status = 'delivered'";
        $deliveredResult = $conn->query($deliveredQuery);
        $deliveredOrders = $deliveredResult->fetch_assoc()['delivered_orders'];
        
        echo json_encode([
            'success' => true,
            'analytics' => [
                'total_revenue' => number_format($totalRevenue, 0),
                'monthly_revenue' => number_format($monthlyRevenue, 0),
                'customers_served' => (int)$customersServed,
                'avg_revenue' => number_format($avgRevenue, 0),
                'delivered_orders' => (int)$deliveredOrders
            ]
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ===========================================
// MENU MANAGEMENT FUNCTIONS (unchanged)
// ===========================================

function getMenuItems($conn) {
    try {
        $query = "SELECT * FROM menu_items ORDER BY created_at DESC";
        $result = $conn->query($query);
        $items = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $items[] = $row;
            }
        }
        
        echo json_encode([
            'success' => true,
            'items' => $items
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function addMenuItem($conn) {
    try {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $category = $_POST['category'] ?? '';
        $image = $_POST['image'] ?? '';
        
        if (empty($name) || empty($description) || empty($price) || empty($category)) {
            throw new Exception('All fields are required');
        }
        
        $query = "INSERT INTO menu_items (name, description, price, category, image, available) VALUES (?, ?, ?, ?, ?, 1)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssdss", $name, $description, $price, $category, $image);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Menu item added successfully']);
        } else {
            throw new Exception('Failed to add menu item');
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function updateMenuItem($conn) {
    try {
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $category = $_POST['category'] ?? '';
        $image = $_POST['image'] ?? '';
        
        if (empty($id) || empty($name) || empty($description) || empty($price) || empty($category)) {
            throw new Exception('All fields are required');
        }
        
        $query = "UPDATE menu_items SET name = ?, description = ?, price = ?, category = ?, image = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssdssi", $name, $description, $price, $category, $image, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Menu item updated successfully']);
        } else {
            throw new Exception('Failed to update menu item');
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function deleteMenuItem($conn) {
    try {
        $id = $_POST['id'] ?? '';
        
        if (empty($id)) {
            throw new Exception('Menu item ID is required');
        }
        
        $query = "DELETE FROM menu_items WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Menu item deleted successfully']);
        } else {
            throw new Exception('Failed to delete menu item');
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function toggleAvailability($conn) {
    try {
        $id = $_POST['id'] ?? '';
        $available = $_POST['available'] ?? '0';
        
        if (empty($id)) {
            throw new Exception('Menu item ID is required');
        }
        
        $query = "UPDATE menu_items SET available = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $available, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Availability updated successfully']);
        } else {
            throw new Exception('Failed to update availability');
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ===========================================
// POPULAR ITEMS FUNCTION (unchanged)
// ===========================================

function getPopularItems($conn) {
    try {
        $query = "SELECT oi.menu_name, COUNT(*) as order_count 
                 FROM order_items oi 
                 GROUP BY oi.menu_name 
                 ORDER BY order_count DESC 
                 LIMIT 5";
        
        $result = $conn->query($query);
        $items = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $items[] = $row;
            }
        }
        
        echo json_encode([
            'success' => true,
            'items' => $items
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// Close database connection
$conn->close();
?>
