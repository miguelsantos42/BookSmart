<?php
/**
 * Logout Action
 * BookSmart - Handle user logout
 */

session_start();

// Destroy session
$_SESSION = [];
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}
session_destroy();

// Redirect to home page
header('Location: ../index.php?success=logout_success');
exit;
