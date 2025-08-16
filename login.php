<?php
include 'config.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $user_password = isset($_POST['password']) ? $_POST['password'] : '';
        
        // Validate input
        if (empty($email) || empty($user_password)) {
            echo json_encode(['success' => false, 'message' => 'Please fill in all fields']);
            exit;
        }
        
        // Check user credentials
        $stmt = $pdo->prepare("SELECT id, name, email, password, user_type FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && $user['password'] === $user_password) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['logged_in'] = true;
            
            // Set cookies if remember me is checked
            if (isset($_POST['remember_me']) && $_POST['remember_me']) {
                setcookie('user_email', $email, time() + (30 * 24 * 60 * 60), '/');
                setcookie('user_name', $user['name'], time() + (30 * 24 * 60 * 60), '/');
            }
            
            // Determine redirect URL based on user type
            $redirect_url = ($user['user_type'] === 'admin') ? 'admin-dashboard.html' : 'index.html';
            
            echo json_encode([
                'success' => true, 
                'message' => 'Login successful!',
                'redirect' => $redirect_url,
                'user_type' => $user['user_type']
            ]);
            
        } else {
            echo json_encode(['success' => false, 'message' => 'Email or password is incorrect']);
        }
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    }
    
} catch(PDOException $e) {
    error_log("Login error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Login failed. Please try again.']);
}
?>
