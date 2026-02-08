-- Jaiwin Offset - Database Setup
-- Digital & Offset Printing Services
-- Clean and Working SQL File

DROP DATABASE IF EXISTS `jaiwin_printserv`;

CREATE DATABASE `jaiwin_printserv` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `jaiwin_printserv`;

-- Main Table: Contact Messages
CREATE TABLE `contact_messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `message` LONGTEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `ip_address` VARCHAR(45),
    `status` ENUM('new', 'read', 'replied', 'archived') DEFAULT 'new',
    INDEX `idx_email` (`email`),
    INDEX `idx_created_at` (`created_at`),
    INDEX `idx_status` (`status`),
    INDEX `idx_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Sample Data
INSERT INTO `contact_messages` (`name`, `phone`, `email`, `message`, `ip_address`, `status`) VALUES
('Raj Kumar', '9843119592', 'raj@example.com', 'I am interested in bill books printing. Please send me quotes for 500 pieces.', '192.168.1.1', 'new'),
('Priya Singh', '9942885730', 'priya@example.com', 'We need visiting cards urgently. Can you deliver within 2 days?', '192.168.1.2', 'new'),
('Vikram Reddy', '9843119592', 'vikram@example.com', 'What is the price for 1000 invoice books with custom design?', '192.168.1.3', 'read');

-- Website Settings Table
CREATE TABLE `website_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` LONGTEXT,
    `setting_type` VARCHAR(50) DEFAULT 'text',
    `description` VARCHAR(255),
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Settings
INSERT INTO `website_settings` (`setting_key`, `setting_value`, `setting_type`, `description`) VALUES
('company_name', 'Jaiwin Offset', 'text', 'Company name'),
('company_email', 'jaiwin587@gmail.com', 'email', 'Company email'),
('company_phone_1', '+91 9843 119 592', 'phone', 'Primary phone'),
('company_phone_2', '+91 9942 885 730', 'phone', 'Secondary phone'),
('company_address', 'R M Velu Nilayam, Puchakkadu, Second Street, Mangalam Road, Tiruppur, Tamil Nadu', 'text', 'Full address'),
('company_city', 'Tiruppur', 'text', 'City'),
('company_state', 'Tamil Nadu', 'text', 'State'),
('company_country', 'India', 'text', 'Country'),
('company_postal_code', '641001', 'text', 'Postal code'),
('working_hours_weekday', '09:00 AM - 06:00 PM', 'text', 'Weekday hours'),
('working_hours_saturday', '09:00 AM - 02:00 PM', 'text', 'Saturday hours');

-- Service Inquiries Table (Optional)
CREATE TABLE `service_inquiries` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `contact_id` INT,
    `service_type` VARCHAR(100) NOT NULL,
    `quantity` INT,
    `budget` DECIMAL(10, 2),
    `deadline` DATE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_service_type` (`service_type`),
    INDEX `idx_contact_id` (`contact_id`),
    FOREIGN KEY (`contact_id`) REFERENCES `contact_messages`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin Users Table (Optional)
CREATE TABLE `admin_users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `role` ENUM('superadmin', 'admin', 'manager') DEFAULT 'admin',
    `is_active` BOOLEAN DEFAULT TRUE,
    `last_login` TIMESTAMP NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_username` (`username`),
    INDEX `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders Table (Optional)
CREATE TABLE `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_number` VARCHAR(20) NOT NULL UNIQUE,
    `contact_id` INT,
    `service_type` VARCHAR(100),
    `quantity` INT,
    `total_amount` DECIMAL(12, 2),
    `delivery_date` DATE,
    `status` ENUM('pending', 'confirmed', 'processing', 'ready', 'delivered', 'cancelled') DEFAULT 'pending',
    `payment_status` ENUM('pending', 'partial', 'paid', 'cancelled') DEFAULT 'pending',
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_contact_id` (`contact_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_created_at` (`created_at`),
    FOREIGN KEY (`contact_id`) REFERENCES `contact_messages`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Quotes Table (Optional)
CREATE TABLE `quotes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `quote_number` VARCHAR(20) NOT NULL UNIQUE,
    `contact_id` INT,
    `service_description` TEXT,
    `quantity` INT,
    `unit_price` DECIMAL(10, 2),
    `total_amount` DECIMAL(12, 2),
    `validity` DATE,
    `status` ENUM('draft', 'sent', 'accepted', 'rejected', 'expired') DEFAULT 'draft',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_contact_id` (`contact_id`),
    INDEX `idx_status` (`status`),
    FOREIGN KEY (`contact_id`) REFERENCES `contact_messages`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- View: Recent Messages
CREATE VIEW `v_recent_messages` AS
SELECT 
    `id`, `name`, `email`, `phone`, `message`, `status`, `created_at`,
    DATEDIFF(CURDATE(), DATE(`created_at`)) as `days_old`
FROM `contact_messages`
ORDER BY `created_at` DESC
LIMIT 50;

-- View: Contact Statistics
CREATE VIEW `v_contact_stats` AS
SELECT 
    COUNT(*) as `total_messages`,
    COUNT(CASE WHEN `status` = 'new' THEN 1 END) as `new_messages`,
    COUNT(CASE WHEN `status` = 'read' THEN 1 END) as `read_messages`,
    COUNT(CASE WHEN `status` = 'replied' THEN 1 END) as `replied_messages`,
    DATE(`created_at`) as `date`
FROM `contact_messages`
GROUP BY DATE(`created_at`)
ORDER BY DATE(`created_at`) DESC;

-- Verification
SELECT 'Database Setup Complete!' as Status;
