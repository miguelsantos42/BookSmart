<?php

require_once __DIR__ . '/connect.php';

/**
 * Authenticate user by email and password
 * @param string $email
 * @param string $password
 * @return array|false User data on success, false on failure
 */
function authenticateUser($email, $password) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }
    
    try {
        $stmt = $conn->prepare("SELECT id, email, password, name FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Remove password from return array
            unset($user['password']);
            return $user;
        }
        
        return false;
    } catch (PDOException $e) {
        error_log("Authentication error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get user by ID
 * @param int $user_id
 * @return array|false User data on success, false on failure
 */
function getUserById($user_id) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }
    
    try {
        $stmt = $conn->prepare("SELECT id, email, name, phone, address, notes, created_at FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get user error: " . $e->getMessage());
        return false;
    }
}

/**
 * Update user profile
 * @param int $user_id
 * @param string $name
 * @param string $email
 * @param string $phone
 * @param string $address
 * @param string $notes
 * @return bool True on success, false on failure
 */
function updateUserProfile($user_id, $name, $email, $phone = '', $address = '', $notes = '') {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }
    
    try {
        // Check if email is already taken by another user
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        if ($stmt->fetch()) {
            return false; // Email already exists
        }
        
        // Update user
        $stmt = $conn->prepare("
            UPDATE users 
            SET name = ?, email = ?, phone = ?, address = ?, notes = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");
        $stmt->execute([$name, $email, $phone, $address, $notes, $user_id]);
        
        return true;
    } catch (PDOException $e) {
        error_log("Update user error: " . $e->getMessage());
        return false;
    }
}

/**
 * Update user password
 * @param int $user_id
 * @param string $new_password
 * @return bool True on success, false on failure
 */
function updateUserPassword($user_id, $new_password) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }
    
    try {
        $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$hashedPassword, $user_id]);
        return true;
    } catch (PDOException $e) {
        error_log("Update password error: " . $e->getMessage());
        return false;
    }
}

/**
 * Check if email exists
 * @param string $email
 * @return bool
 */
function emailExists($email) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }
    
    try {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    } catch (PDOException $e) {
        error_log("Email check error: " . $e->getMessage());
        return false;
    }
}

/**
 * Create new user
 * @param string $email
 * @param string $password
 * @param string $name
 * @param string $phone Optional phone number
 * @param string $address Optional address
 * @param string $notes Optional notes
 * @return int|false User ID on success, false on failure
 */
function createUser($email, $password, $name, $phone = '', $address = '', $notes = '') {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }
    
    // Check if email already exists
    if (emailExists($email)) {
        return false;
    }
    
    try {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (email, password, name, phone, address, notes) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$email, $hashedPassword, $name, $phone, $address, $notes]);
        return $conn->lastInsertId();
    } catch (PDOException $e) {
        error_log("Create user error: " . $e->getMessage());
        return false;
    }
}
