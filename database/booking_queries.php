<?php
require_once __DIR__ . '/connect.php';

/**
 * Get all available slots for a week
 * @return array Array of appointments with day_of_week, hour, and status
 */
function getAvailableSlots() {
    $conn = getConnection();
    if (!$conn) {
        return [];
    }
    
    try {
        $stmt = $conn->query("
            SELECT day_of_week, hour, status, id, user_id 
            FROM appointments 
            ORDER BY day_of_week ASC, hour ASC
        ");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Get slots error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get slots organized by day and hour for easy display
 * @return array Associative array: [day_of_week][hour] => appointment data
 */
function getSlotsByDayAndHour() {
    $slots = getAvailableSlots();
    $organized = [];
    
    // Initialize all days
    for ($day = 0; $day < 7; $day++) {
        $organized[$day] = [];
    }
    
    // Organize slots
    foreach ($slots as $slot) {
        $day = (int)$slot['day_of_week'];
        $hour = $slot['hour'];
        $organized[$day][$hour] = $slot;
    }
    
    return $organized;
}

/**
 * Get appointment by ID
 * @param int $appointment_id
 * @return array|false Appointment data on success, false on failure
 */
function getAppointmentById($appointment_id) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }
    
    try {
        $stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ? LIMIT 1");
        $stmt->execute([$appointment_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get appointment error: " . $e->getMessage());
        return false;
    }
}

/**
 * Create a new booking
 * @param int $user_id
 * @param int $day_of_week (0=Monday, 6=Sunday)
 * @param string $hour (HH:MM:SS format)
 * @param string $notes Optional notes
 * @return int|false Appointment ID on success, false on failure
 */
function createBooking($user_id, $day_of_week, $hour, $notes = '') {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }
    
    try {
        // Check if slot already exists and is available
        $stmt = $conn->prepare("
            SELECT id, status FROM appointments 
            WHERE day_of_week = ? AND hour = ?
        ");
        $stmt->execute([$day_of_week, $hour]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update existing slot
            if ($existing['status'] === 'free') {
                $updateStmt = $conn->prepare("
                    UPDATE appointments 
                    SET user_id = ?, status = 'confirmed', notes = ?, updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                $updateStmt->execute([$user_id, $notes, $existing['id']]);
                return $existing['id'];
            } else {
                // Slot is already occupied or confirmed
                return false;
            }
        } else {
            // Create new appointment
            $insertStmt = $conn->prepare("
                INSERT INTO appointments (user_id, day_of_week, hour, status, notes) 
                VALUES (?, ?, ?, 'confirmed', ?)
            ");
            $insertStmt->execute([$user_id, $day_of_week, $hour, $notes]);
            return $conn->lastInsertId();
        }
    } catch (PDOException $e) {
        error_log("Create booking error: " . $e->getMessage());
        return false;
    }
}

/**
 * Cancel a booking
 * @param int $appointment_id
 * @param int $user_id User ID to verify ownership
 * @return bool True on success, false on failure
 */
function cancelBooking($appointment_id, $user_id) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }
    
    try {
        // Verify ownership and update status
        $stmt = $conn->prepare("
            UPDATE appointments 
            SET status = 'free', user_id = 1, notes = '', updated_at = CURRENT_TIMESTAMP
            WHERE id = ? AND user_id = ? AND status = 'confirmed'
        ");
        $stmt->execute([$appointment_id, $user_id]);
        
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        error_log("Cancel booking error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get user's bookings
 * @param int $user_id
 * @return array Array of user's appointments
 */
function getUserBookings($user_id) {
    $conn = getConnection();
    if (!$conn) {
        return [];
    }
    
    try {
        $stmt = $conn->prepare("
            SELECT * FROM appointments 
            WHERE user_id = ? AND status = 'confirmed'
            ORDER BY day_of_week ASC, hour ASC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Get user bookings error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get day name from day_of_week number
 * @param int $day_of_week (0-6)
 * @return string Day name in Portuguese
 */
function getDayName($day_of_week) {
    $days = [
        0 => 'Segunda',
        1 => 'Terça',
        2 => 'Quarta',
        3 => 'Quinta',
        4 => 'Sexta',
        5 => 'Sábado',
        6 => 'Domingo'
    ];
    return $days[$day_of_week] ?? 'Desconhecido';
}
