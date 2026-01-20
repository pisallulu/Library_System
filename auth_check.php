<?php


// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 * Redirects to login if not authenticated
 */
function requireLogin() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header("Location: login.php");
        exit();
    }
}

/**
 * Check if user has admin role
 * Redirects to user dashboard if not admin
 */
function requireAdmin() {
    requireLogin(); // First check if logged in
    
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: user_dashboard.php");
        exit();
    }
}

/**
 * Check if user is NOT admin (regular user)
 * Redirects to admin dashboard if admin
 */
function requireUser() {
    requireLogin(); // First check if logged in
    
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        // 
        
        echo"Error 403 Not Found";
        exit();
    }
}

/**
 * Get current user info
 */
function getCurrentUser() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        return null;
    }
    
    return [
        'user_id' => $_SESSION['user_id'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'role' => $_SESSION['role'] ?? 'user'
    ];
}

/**
 * Check if current user is admin
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Redirect to appropriate dashboard based on role
 */
function redirectToDashboard() {
    if (isAdmin()) {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit();
}
?>