<?php
// menu-admin.php - Backend for Menu Management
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
?>
