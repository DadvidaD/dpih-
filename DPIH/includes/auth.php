<?php
// FILE: DPIH/includes/auth.php
session_start();

// Ensure db.php is included if auth.php needs it for user roles, 
// though typically it's included separately.

/**
 * Checks if the current logged-in user has the 'admin' role.
 */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Checks if a user is logged in.
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Requires a user to be logged in, otherwise redirects to login page.
 */
function require_login() {
    if (!is_logged_in()) {
        header("Location: /DPIH/login.php");
        exit();
    }
}

/**
 * Requires the user to have a specific role, otherwise redirects to dashboard.
 */
function require_role($required_role) {
    if (!is_logged_in() || $_SESSION['role'] !== $required_role) {
        // Redirect to a safe page or deny access
        header("Location: /DPIH/user/home.php");
        exit();
    }
}

?>