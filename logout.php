<?php
session_start();

// Clear all session variables
session_unset();
session_destroy();

// Clear cookies
setcookie('user_email', '', time() - 3600, '/');
setcookie('user_name', '', time() - 3600, '/');

// Redirect to login page
header('Location: login.html');
exit;
?>
