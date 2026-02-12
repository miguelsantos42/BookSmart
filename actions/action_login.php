<?php
/**
 * Login Action
 * BookSmart - Handle user login
 */

session_start();
require_once __DIR__ . '/../database/user_queries.php';

// Check if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: ../pages/page_calendar.php');
    exit;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/page_login.php?error=invalid_request');
    exit;
}

// Get form data
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$password = $_POST['password'] ?? '';

// Validate input
if (empty($email) || empty($password)) {
    header('Location: ../pages/page_login.php?error=missing_fields');
    exit;
}

// Authenticate user
$user = authenticateUser($email, $password);

if ($user) {
    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['name'];
    
    // Redirect to calendar
    header('Location: ../pages/page_calendar.php?success=login_success');
    exit;
} else {
    // Invalid credentials
    header('Location: ../pages/page_login.php?error=invalid_credentials');
    exit;
}
