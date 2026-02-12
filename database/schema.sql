CREATE DATABASE IF NOT EXISTS booksmart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE booksmart;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Appointments table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    day_of_week INT NOT NULL COMMENT '0=Monday, 1=Tuesday, ..., 6=Sunday',
    hour TIME NOT NULL,
    status ENUM('free', 'occupied', 'confirmed') DEFAULT 'free',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_day_hour (day_of_week, hour),
    INDEX idx_user_id (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM appointments;
DELETE FROM users;
SET FOREIGN_KEY_CHECKS = 1;

-- Reset AUTO_INCREMENT
ALTER TABLE users AUTO_INCREMENT = 1;
ALTER TABLE appointments AUTO_INCREMENT = 1;

INSERT INTO users (id, email, password, name) VALUES
(1, 'admin@booksmart.com', '$2y$12$sKN5lQaNjROF6GJUzQcPXeQgVyo/fh7XbJm7gt2ZmpaEvnI5oEogm', 'Admin User');



-- Monday (0) - 09:00, 11:00, 15:00, 16:00
INSERT INTO appointments (user_id, day_of_week, hour, status) VALUES
(1, 0, '09:00:00', 'free'),
(1, 0, '11:00:00', 'free'),
(1, 0, '15:00:00', 'free'),
(1, 0, '16:00:00', 'free');

-- Tuesday (1) - 09:00, 10:00, 14:00, 16:00, 17:00
INSERT INTO appointments (user_id, day_of_week, hour, status) VALUES
(1, 1, '09:00:00', 'free'),
(1, 1, '10:00:00', 'free'),
(1, 1, '14:00:00', 'free'),
(1, 1, '16:00:00', 'free'),
(1, 1, '17:00:00', 'free')
;

-- Wednesday (2) - 10:00, 11:00, 14:00, 15:00, 17:00
INSERT INTO appointments (user_id, day_of_week, hour, status) VALUES
(1, 2, '10:00:00', 'free'),
(1, 2, '11:00:00', 'free'),
(1, 2, '14:00:00', 'free'),
(1, 2, '15:00:00', 'free'),
(1, 2, '17:00:00', 'free')
;

-- Thursday (3) - 09:00, 11:00, 14:00, 15:00, 16:00
INSERT INTO appointments (user_id, day_of_week, hour, status) VALUES
(1, 3, '09:00:00', 'free'),
(1, 3, '11:00:00', 'free'),
(1, 3, '14:00:00', 'free'),
(1, 3, '15:00:00', 'free'),
(1, 3, '16:00:00', 'free')
;

-- Friday (4) - 09:00, 10:00, 14:00, 15:00, 17:00
INSERT INTO appointments (user_id, day_of_week, hour, status) VALUES
(1, 4, '09:00:00', 'free'),
(1, 4, '10:00:00', 'free'),
(1, 4, '14:00:00', 'free'),
(1, 4, '15:00:00', 'free'),
(1, 4, '17:00:00', 'free')
;

-- Saturday (5) - 09:00, 10:00, 11:00, 15:00, 16:00, 17:00
INSERT INTO appointments (user_id, day_of_week, hour, status) VALUES
(1, 5, '09:00:00', 'free'),
(1, 5, '10:00:00', 'free'),
(1, 5, '11:00:00', 'free'),
(1, 5, '15:00:00', 'free'),
(1, 5, '16:00:00', 'free'),
(1, 5, '17:00:00', 'free')
;

-- Sunday (6) - 10:00, 11:00, 14:00, 15:00, 16:00
INSERT INTO appointments (user_id, day_of_week, hour, status) VALUES
(1, 6, '10:00:00', 'free'),
(1, 6, '11:00:00', 'free'),
(1, 6, '14:00:00', 'free'),
(1, 6, '15:00:00', 'free'),
(1, 6, '16:00:00', 'free')
;
