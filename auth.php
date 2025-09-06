<?php
session_start();

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

// Function to require authentication
function requireAuth() {
    if (!isLoggedIn()) {
        // Check if we're in a subdirectory (pages/)
        $current_path = $_SERVER['PHP_SELF'];
        if (strpos($current_path, '/pages/') !== false) {
            header('Location: ../login.php');
        } else {
            header('Location: login.php');
        }
        exit();
    }
}

// Function to get current user email
function getCurrentUserEmail() {
    return $_SESSION['user_email'] ?? null;
}

// Function to logout user
function logout() {
    session_destroy();
    header('Location: ../login.php');
    exit();
}
?> 