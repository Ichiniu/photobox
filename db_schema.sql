-- Database Schema for Photobox App
-- Make sure to create the database `photobox` first before importing this file

CREATE TABLE IF NOT EXISTS `settings` (
    `key` VARCHAR(100) PRIMARY KEY,
    `value` TEXT NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `frames` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `total_slots` INT NOT NULL DEFAULT 3,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `photos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `frame_id` INT NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`frame_id`) REFERENCES `frames` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Session-based photo capture tables
CREATE TABLE IF NOT EXISTS `photo_sessions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `frame_id` INT NOT NULL,
    `current_take_number` INT NOT NULL DEFAULT 1,
    `status` ENUM('in_progress', 'completed', 'cancelled') DEFAULT 'in_progress',
    `final_image_path` VARCHAR(255) DEFAULT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`frame_id`) REFERENCES `frames` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `session_photos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `session_id` INT NOT NULL,
    `slot_number` INT NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`session_id`) REFERENCES `photo_sessions` (`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_session_slot` (`session_id`, `slot_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Default Settings
INSERT INTO `settings` (`key`, `value`) VALUES 
('app_name', 'Masa Depan Photobox'),
('countdown_duration', '5'),
('default_filter', 'calm') AS new_settings
ON DUPLICATE KEY UPDATE `value` = new_settings.value;

-- Seed Default Active Frame
INSERT INTO `frames` (`id`, `name`, `image_path`, `total_slots`, `status`) VALUES 
(1, 'Elegant Calm Frame', 'uploads/frames/elegant_calm.png', 3, 'active') AS new_frame
ON DUPLICATE KEY UPDATE `name` = new_frame.name, `image_path` = new_frame.image_path, `total_slots` = new_frame.total_slots, `status` = new_frame.status;
