<?php
/**
 * Create Booking Action
 * BookSmart - Handle booking creation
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

// Get form data
$day_of_week = filter_input(INPUT_POST, 'day_of_week', FILTER_VALIDATE_INT);
$hour = filter_input(INPUT_POST, 'hour', FILTER_SANITIZE_STRING);
$notes = filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_STRING) ?? '';

// Validate input
if ($day_of_week === false || $day_of_week < 0 || $day_of_week > 6) {
    header('Location: ../pages/page_calendar.php?error=invalid_slot');
    exit;
}

if (empty($hour) || !preg_match('/^\d{2}:\d{2}:\d{2}$/', $hour)) {
    header('Location: ../pages/page_calendar.php?error=invalid_slot');
    exit;
}

// Create booking
$user_id = $_SESSION['user_id'];
$appointment_id = createBooking($user_id, $day_of_week, $hour, $notes);

if ($appointment_id) {
    // Success
    header('Location: ../pages/page_calendar.php?success=booking_created');
    exit;
} else {
    // Failed - slot unavailable
    header('Location: ../pages/page_calendar.php?error=slot_unavailable');
    exit;
}
