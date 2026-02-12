<?php
/**
 * Cancel Booking Action
 * BookSmart - Handle booking cancellation
 */

session_start();
require_once __DIR__ . '/../database/booking_queries.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../pages/page_login.php?error=login_required');
    exit;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/page_calendar.php?error=invalid_request');
    exit;
}

// Get appointment ID
$appointment_id = filter_input(INPUT_POST, 'appointment_id', FILTER_VALIDATE_INT);

if (!$appointment_id) {
    header('Location: ../pages/page_calendar.php?error=invalid_appointment');
    exit;
}

// Cancel booking
$user_id = $_SESSION['user_id'];
$success = cancelBooking($appointment_id, $user_id);

if ($success) {
    // Success
    header('Location: ../pages/page_calendar.php?success=booking_cancelled');
    exit;
} else {
    // Failed
    header('Location: ../pages/page_calendar.php?error=cancel_failed');
    exit;
}
