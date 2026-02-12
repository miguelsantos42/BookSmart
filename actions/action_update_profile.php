<?php
/**
 * Update Profile Action
 * BookSmart - Handle profile updates
 */

session_start();
require_once __DIR__ . '/../database/user_queries.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../pages/page_login.php?error=login_required');
    exit;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/page_profile.php?error=invalid_request');
    exit;
}

// Get form data
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING) ?? '';
$address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING) ?? '';
$notes = filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_STRING) ?? '';

// Validate input
if (empty($name) || empty($email)) {
    header('Location: ../pages/page_profile.php?error=missing_fields');
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../pages/page_profile.php?error=invalid_email');
    exit;
}

// Update profile
$user_id = $_SESSION['user_id'];
$success = updateUserProfile($user_id, $name, $email, $phone, $address, $notes);

if ($success) {
    // Update session email and name
    $_SESSION['user_email'] = $email;
    $_SESSION['user_name'] = $name;
    
    // Redirect with success message
    header('Location: ../pages/page_profile.php?success=profile_updated');
    exit;
} else {
    // Failed - likely email already exists
    header('Location: ../pages/page_profile.php?error=email_exists');
    exit;
}
