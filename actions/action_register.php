<?php
/**
 * Register Action
 * BookSmart - Handle user registration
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
    header('Location: ../pages/page_register.php?error=invalid_request');
    exit;
}

// Get form data
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING) ?? '';
$address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING) ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validate input
if (empty($name) || empty($email) || empty($password)) {
    header('Location: ../pages/page_register.php?error=missing_fields');
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../pages/page_register.php?error=invalid_email');
    exit;
}

// Check password length
if (strlen($password) < 6) {
    header('Location: ../pages/page_register.php?error=password_too_short');
    exit;
}

// Check if passwords match
if ($password !== $confirm_password) {
    header('Location: ../pages/page_register.php?error=password_mismatch');
    exit;
}

// Check if email already exists
if (emailExists($email)) {
    header('Location: ../pages/page_register.php?error=email_exists');
    exit;
}

// Create user
$user_id = createUser($email, $password, $name, $phone, $address, '');

if ($user_id) {
    // Success - redirect to login with success message
    header('Location: ../pages/page_login.php?success=account_created');
    exit;
} else {
    // Failed - likely email already exists (double check)
    header('Location: ../pages/page_register.php?error=registration_failed');
    exit;
}
