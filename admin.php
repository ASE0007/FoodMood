<?php
// admin.php - Backend for FoodMood Bangladesh Admin Dashboard
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Database configuration
$host = 'localhost';
$dbname = 'main_order';
$username = 'root'; // Change this to your database username
$password = '';     // Change this to your database password

// Create database connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]));
}

// Create menu_items table if it doesn't exist
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS menu_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            price DECIMAL(10,2) NOT NULL,
            category VARCHAR(100) NOT NULL,
            image VARCHAR(500),
            available BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
} catch(PDOException $e) {
    // Table might already exist, continue
}

// Get action from request
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch($action) {
        // Dashboard actions
        case 'getDashboardStats':
            getDashboardStats($pdo);
            break;
            
        case 'getRecentOrders':
            getRecentOrders($pdo);
            break;
            
        case 'getPopularItems':
            getPopularItems($pdo);
            break;
            
        case 'getOrderDetails':
            $orderId = $_GET['order_id'] ?? '';
            if (empty($orderId)) {
                throw new Exception('Order ID is required');
            }
            getOrderDetails($pdo, $orderId);
            break;
            
        case 'updateOrderStatus':
            $orderId = $_POST['order_id'] ?? '';
            $status = $_POST['status'] ?? '';
            if (empty($orderId) || empty($status)) {
                throw new Exception('Order ID and status are required');
            }
            updateOrderStatus($pdo, $orderId, $status);
            break;
            
        case 'deleteOrder':
            $orderId = $_POST['order_id'] ?? '';
            if (empty($orderId)) {
                throw new Exception('Order ID is required');
            }
            deleteOrder($pdo, $orderId);
            break;

        // Menu management actions
        case 'getMenuItems':
            getMenuItems($pdo);
            break;
            
        case 'addMenuItem':
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category = $_POST['category'] ?? '';
            $image = $_POST['image'] ?? '';
            
            if (empty($name) || empty($description) || empty($price) || empty($category) || empty($image)) {
                throw new Exception('All fields are required');
            }
            
            addMenuItem($pdo, $name, $description, $price, $category, $image);
            break;
            
        case 'updateMenuItem':
            $id = $_POST['id'] ?? '';
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category = $_POST['category'] ?? '';
            $image = $_POST['image'] ?? '';
            
            if (empty($id) || empty($name) || empty($description) || empty($price) || empty($category) || empty($image)) {
                throw new Exception('All fields are required');
            }
            
            updateMenuItem($pdo, $id, $name, $description, $price, $category, $image);
            break;
            
        case 'deleteMenuItem':
            $id = $_POST['id'] ?? '';
            if (empty($id)) {
                throw new Exception('Menu item ID is required');
            }
            deleteMenuItem($pdo, $id);
            break;
            
        case 'toggleAvailability':
            $id = $_POST['id'] ?? '';
            $available = $_POST['available'] ?? '';
            if (empty($id) || $available === '') {
                throw new Exception('Menu item ID and availability status are required');
            }
            toggleAvailability($pdo, $id, $available);
            break;
            
        case 'getMenuForWebsite':
            getMenuForWebsite($pdo);
            break;
            
        default:
            throw new Exception('Invalid action: ' . $action);
    }
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

/**
 * Get dashboard statistics
 */
function getDashboardStats($pdo) {
    try {
        // Today's orders count
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE DATE(order_date) = CURDATE()");
        $stmt->execute();
        $todayOrders = $stmt->fetch()['count'];

        // Yesterday's orders for comparison
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE DATE(order_date) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)");
        $stmt->execute();
        $yesterdayOrders = $stmt->fetch()['count'];

        // Today's revenue
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount), 0) as revenue FROM orders WHERE DATE(order_date) = CURDATE()");
        $stmt->execute();
        $todayRevenue = $stmt->fetch()['revenue'];

        // Yesterday's revenue for comparison
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount), 0) as revenue FROM orders WHERE DATE(order_date) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)");
        $stmt->execute();
        $yesterdayRevenue = $stmt->fetch()['revenue'];

        // Total orders
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders");
        $stmt->execute();
        $totalOrders = $stmt->fetch()['count'];

        // Average order value this month
        $stmt = $pdo->prepare("SELECT COALESCE(AVG(total_amount), 0) as avg_value FROM orders WHERE MONTH(order_date) = MONTH(CURDATE()) AND YEAR(order_date) = YEAR(CURDATE())");
        $stmt->execute();
        $avgOrderValue = $stmt->fetch()['avg_value'];

        // Calculate growth percentages
        $todayOrdersGrowth = $yesterdayOrders > 0 ? round((($todayOrders - $yesterdayOrders) / $yesterdayOrders) * 100, 1) : 0;
        $todayRevenueGrowth = $yesterdayRevenue > 0 ? round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 1) : 0;

        echo json_encode([
            'success' => true,
            'todayOrders' => $todayOrders,
            'todayRevenue' => number_format($todayRevenue, 0),
            'totalOrders' => $totalOrders,
            'avgOrderValue' => number_format($avgOrderValue, 0),
            'todayOrdersGrowth' => max(0, $todayOrdersGrowth),
            'todayRevenueGrowth' => max(0, $todayRevenueGrowth)
        ]);
    } catch(Exception $e) {
        throw new Exception('Error fetching dashboard stats: ' . $e->getMessage());
    }
}

/**
 * Get recent orders with items count
 */
function getRecentOrders($pdo) {
    try {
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
                o.created_at,
                COUNT(oi.item_id) as items_count
            FROM orders o
            LEFT JOIN order_items oi ON o.order_id = oi.order_id
            GROUP BY o.order_id
            ORDER BY o.order_date DESC
            LIMIT 20
        ");
        
        $stmt->execute();
        $orders = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'orders' => $orders
        ]);
    } catch(Exception $e) {
        throw new Exception('Error fetching recent orders: ' . $e->getMessage());
    }
}

/**
 * Get popular items based on order frequency
 */
function getPopularItems($pdo) {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                oi.menu_name,
                COUNT(*) as order_count,
                SUM(oi.quantity) as total_quantity
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.order_id
            WHERE o.order_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY oi.menu_name
            ORDER BY order_count DESC
            LIMIT 5
        ");
        
        $stmt->execute();
        $items = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'items' => $items
        ]);
    } catch(Exception $e) {
        throw new Exception('Error fetching popular items: ' . $e->getMessage());
    }
}

/**
 * Get detailed order information with all items
 */
function getOrderDetails($pdo, $orderId) {
    try {
        // Get order information
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();

        if (!$order) {
            throw new Exception('Order not found');
        }

        // Get order items
        $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ? ORDER BY item_id");
        $stmt->execute([$orderId]);
        $items = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'order' => $order,
            'items' => $items
        ]);
    } catch(Exception $e) {
        throw new Exception('Error fetching order details: ' . $e->getMessage());
    }
}

/**
 * Update order status
 */
function updateOrderStatus($pdo, $orderId, $status) {
    try {
        // Validate status
        $validStatuses = ['pending', 'confirmed', 'preparing', 'delivered', 'cancelled'];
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
        $result = $stmt->execute([$status, $orderId]);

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
 * Delete order and all its items
 */
function deleteOrder($pdo, $orderId) {
    try {
        $pdo->beginTransaction();

        // Check if order exists
        $stmt = $pdo->prepare("SELECT order_id FROM orders WHERE order_id = ?");
        $stmt->execute([$orderId]);
        if (!$stmt->fetch()) {
            throw new Exception('Order not found');
        }

        // Delete order items first (due to foreign key constraint)
        $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
        $stmt->execute([$orderId]);
        $deletedItems = $stmt->rowCount();

        // Delete order
        $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ?");
        $stmt->execute([$orderId]);
        
        if ($stmt->rowCount() === 0) {
            throw new Exception('Order could not be deleted');
        }

        $pdo->commit();

        echo json_encode([
            'success' => true,
            'message' => "Order {$orderId} and {$deletedItems} items deleted successfully"
        ]);
    } catch(Exception $e) {
        $pdo->rollback();
        throw new Exception('Error deleting order: ' . $e->getMessage());
    }
}

// MENU MANAGEMENT FUNCTIONS

/**
 * Get all menu items for admin
 */
function getMenuItems($pdo) {
    try {
        $stmt = $pdo->prepare("
            SELECT id, name, description, price, category, image, available, created_at
            FROM menu_items 
            ORDER BY category, name
        ");
        
        $stmt->execute();
        $items = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'items' => $items
        ]);
    } catch(Exception $e) {
        throw new Exception('Error fetching menu items: ' . $e->getMessage());
    }
}

/**
 * Add new menu item
 */
function addMenuItem($pdo, $name, $description, $price, $category, $image) {
    try {
        // Validate price
        if (!is_numeric($price) || $price <= 0) {
            throw new Exception('Price must be a positive number');
        }

        // Validate image URL
        if (!filter_var($image, FILTER_VALIDATE_URL)) {
            throw new Exception('Please provide a valid image URL');
        }

        $stmt = $pdo->prepare("
            INSERT INTO menu_items (name, description, price, category, image, available)
            VALUES (?, ?, ?, ?, ?, 1)
        ");
        
        $stmt->execute([$name, $description, $price, $category, $image]);

        // Update menu.html file
        updateMenuHtmlFile($pdo);

        echo json_encode([
            'success' => true,
            'message' => 'Menu item added successfully',
            'id' => $pdo->lastInsertId()
        ]);
    } catch(Exception $e) {
        throw new Exception('Error adding menu item: ' . $e->getMessage());
    }
}

/**
 * Update menu item
 */
function updateMenuItem($pdo, $id, $name, $description, $price, $category, $image) {
    try {
        // Validate price
        if (!is_numeric($price) || $price <= 0) {
            throw new Exception('Price must be a positive number');
        }

        // Validate image URL
        if (!filter_var($image, FILTER_VALIDATE_URL)) {
            throw new Exception('Please provide a valid image URL');
        }

        $stmt = $pdo->prepare("
            UPDATE menu_items 
            SET name = ?, description = ?, price = ?, category = ?, image = ?
            WHERE id = ?
        ");
        
        $result = $stmt->execute([$name, $description, $price, $category, $image, $id]);

        if ($stmt->rowCount() === 0) {
            throw new Exception('Menu item not found or no changes made');
        }

        // Update menu.html file
        updateMenuHtmlFile($pdo);

        echo json_encode([
            'success' => true,
            'message' => 'Menu item updated successfully'
        ]);
    } catch(Exception $e) {
        throw new Exception('Error updating menu item: ' . $e->getMessage());
    }
}

/**
 * Delete menu item
 */
function deleteMenuItem($pdo, $id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            throw new Exception('Menu item not found');
        }

        // Update menu.html file
        updateMenuHtmlFile($pdo);

        echo json_encode([
            'success' => true,
            'message' => 'Menu item deleted successfully'
        ]);
    } catch(Exception $e) {
        throw new Exception('Error deleting menu item: ' . $e->getMessage());
    }
}

/**
 * Toggle menu item availability
 */
function toggleAvailability($pdo, $id, $available) {
    try {
        $stmt = $pdo->prepare("UPDATE menu_items SET available = ? WHERE id = ?");
        $stmt->execute([$available, $id]);

        if ($stmt->rowCount() === 0) {
            throw new Exception('Menu item not found');
        }

        // Update menu.html file
        updateMenuHtmlFile($pdo);

        echo json_encode([
            'success' => true,
            'message' => 'Menu item availability updated successfully'
        ]);
    } catch(Exception $e) {
        throw new Exception('Error updating availability: ' . $e->getMessage());
    }
}

/**
 * Get menu items for website display
 */
function getMenuForWebsite($pdo) {
    try {
        $stmt = $pdo->prepare("
            SELECT id, name, description, price, category, image
            FROM menu_items 
            WHERE available = 1
            ORDER BY category, name
        ");
        
        $stmt->execute();
        $items = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'items' => $items
        ]);
    } catch(Exception $e) {
        throw new Exception('Error fetching menu for website: ' . $e->getMessage());
    }
}

/**
 * Update menu.html file with new menu items
 */
function updateMenuHtmlFile($pdo) {
    try {
        // Get all available menu items
        $stmt = $pdo->prepare("
            SELECT id, name, description, price, category, image
            FROM menu_items 
            WHERE available = 1
            ORDER BY category, name
        ");
        
        $stmt->execute();
        $items = $stmt->fetchAll();

        // Read the current menu.html file
        $menuFile = 'menu.html';
        if (!file_exists($menuFile)) {
            return; // File doesn't exist, skip update
        }

        $htmlContent = file_get_contents($menuFile);

        // Generate new menu items HTML
        $newMenuItemsHtml = '';
        foreach ($items as $item) {
            $newMenuItemsHtml .= generateMenuItemHtml($item);
        }

        // Replace the menu items section
        $startMarker = '<div class="menu-grid" id="menuGrid">';
        $endMarker = '</div>
        </div>
    </section>';

        $startPos = strpos($htmlContent, $startMarker);
        $endPos = strpos($htmlContent, $endMarker, $startPos);

        if ($startPos !== false && $endPos !== false) {
            $before = substr($htmlContent, 0, $startPos + strlen($startMarker));
            $after = substr($htmlContent, $endPos);

            $newHtmlContent = $before . "\n" . $newMenuItemsHtml . "\n            " . $after;

            // Write back to file
            file_put_contents($menuFile, $newHtmlContent);
        }
    } catch(Exception $e) {
        // Log error but don't throw - this is not critical
        error_log('Error updating menu.html: ' . $e->getMessage());
    }
}

/**
 * Generate HTML for a single menu item
 */
function generateMenuItemHtml($item) {
    $price = number_format($item['price'], 0);
    return '                <div class="menu-item" data-category="' . htmlspecialchars($item['category']) . '">
                    <img src="' . htmlspecialchars($item['image']) . '" alt="' . htmlspecialchars($item['name']) . '">
                    <div class="menu-item-info">
                        <h3>' . htmlspecialchars($item['name']) . '</h3>
                        <p>' . htmlspecialchars($item['description']) . '</p>
                        <div class="menu-item-footer">
                            <span class="price">৳' . $price . '</span>
                            <button class="btn btn-primary btn-small add-to-cart" data-id="' . $item['id'] . '" data-name="' . htmlspecialchars($item['name']) . '" data-price="' . $item['price'] . '">
                                ➕ Add
                            </button>
                        </div>
                    </div>
                </div>

';
}

/**
 * Helper function to log errors (optional)
 */
function logError($message) {
    $logFile = 'admin_errors.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[{$timestamp}] {$message}\n", FILE_APPEND | LOCK_EX);
}
?>
