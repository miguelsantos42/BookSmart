<?php
/**
 * Update Password Action
 * BookSmart - Handle password updates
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
$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validate input
if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
    header('Location: ../pages/page_profile.php?error=missing_fields');
    exit;
}

// Check if new passwords match
if ($new_password !== $confirm_password) {
    header('Location: ../pages/page_profile.php?error=password_mismatch');
    exit;
}

// Check minimum length
if (strlen($new_password) < 6) {
    header('Location: ../pages/page_profile.php?error=password_too_short');
    exit;
}

// Verify current password
$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);

if (!$user) {
    header('Location: ../pages/page_profile.php?error=user_not_found');
    exit;
}

// Get full user data with password for verification
require_once __DIR__ . '/../database/connect.php';
$conn = getConnection();
$stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch();

if (!password_verify($current_password, $user_data['password'])) {
    header('Location: ../pages/page_profile.php?error=invalid_password');
    exit;
}

// Update password
$success = updateUserPassword($user_id, $new_password);

if ($success) {
    header('Location: ../pages/page_profile.php?success=password_updated');
    exit;
} else {
    header('Location: ../pages/page_profile.php?error=update_failed');
    exit;
}
