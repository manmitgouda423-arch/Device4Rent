CREATE DATABASE IF NOT EXISTS `device`;
USE `device`;

CREATE TABLE IF NOT EXISTS `users_registration` (
    `user_no` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `address` TEXT NOT NULL,
    `state` VARCHAR(100) NOT NULL,
    `city` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `vendor_registration` (
    `vid` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `address` TEXT NOT NULL,
    `state` VARCHAR(100) NOT NULL,
    `city` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `add_device` (
    `dno` INT AUTO_INCREMENT PRIMARY KEY,
    `vid` VARCHAR(150) NOT NULL,
    `category` VARCHAR(100) NOT NULL,
    `dname` VARCHAR(100) NOT NULL,
    `company` VARCHAR(100) NOT NULL,
    `dprice` DECIMAL(10,2) NOT NULL,
    `dimage` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `booking_device` (
    `bid` INT AUTO_INCREMENT PRIMARY KEY,
    `book_date` VARCHAR(50) NOT NULL,
    `duration` VARCHAR(50) NOT NULL,
    `address` TEXT NOT NULL,
    `paytype` VARCHAR(50) NOT NULL,
    `dno` INT NOT NULL,
    `user_no` INT NOT NULL,
    `status` VARCHAR(50) DEFAULT 'Pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `feedback` (
    `f_id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(150) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `message` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `user_feedback` (
    `f_id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(150) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `rating` VARCHAR(50) NOT NULL,
    `message` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed default user (Password: Password@123)
INSERT INTO `users_registration` (`user_no`, `email`, `name`, `phone`, `address`, `state`, `city`, `password`)
VALUES (1, 'user@example.com', 'Test User', '9876543210', '123 MG Road', 'Karnataka', 'Karwar', '$2y$10$XttmE9afti1MXbdGl1Jly.jHxlJzQbtka9Z11kSud65Jha2d0bRy6')
ON DUPLICATE KEY UPDATE `email`=`email`;

-- Seed default vendor (Password: Password@123)
INSERT INTO `vendor_registration` (`vid`, `email`, `name`, `phone`, `address`, `state`, `city`, `password`)
VALUES (1, 'vendor@example.com', 'Tech Rentals', '9876543211', '456 Commercial Street', 'Karnataka', 'Karwar', '$2y$10$XttmE9afti1MXbdGl1Jly.jHxlJzQbtka9Z11kSud65Jha2d0bRy6')
ON DUPLICATE KEY UPDATE `email`=`email`;

-- Seed sample devices
INSERT INTO `add_device` (`dno`, `vid`, `category`, `dname`, `company`, `dprice`, `dimage`) VALUES
(1, 'vendor@example.com', 'Photography', 'Canon EOS 1500D', 'Canon', 500.00, 'uploads/device_6851e785484f40.21479145.jpg'),
(2, 'vendor@example.com', 'Music_Speaker', 'JBL PartyBox', 'JBL', 350.00, 'uploads/device_6851ee85e12213.10253288.png'),
(3, 'vendor@example.com', 'Projectors', 'Epson Full HD Projector', 'Epson', 800.00, 'uploads/device_6851ef021fefd3.10552015.jpg'),
(4, 'vendor@example.com', 'PC_Systems', 'Dell Latitude i7', 'Dell', 600.00, 'uploads/device_685289f7645972.54457533.jpg'),
(5, 'vendor@example.com', 'Photography', 'Nikon D3500', 'Nikon', 450.00, 'uploads/device_6af9c8ff9839b0.74308645.jpg'),
(6, 'vendor@example.com', 'Music_Speaker', 'boAt Stone Portable Speaker', 'boAt', 250.00, 'uploads/device_68528ac933ee20.87946976.jpg'),
(7, 'vendor@example.com', 'PC_Systems', 'Acer Aspire Desktop Setup', 'Acer', 550.00, 'uploads/device_6854068af308f4.64312057.jpg'),
(8, 'vendor@example.com', 'Photography', 'Nikon Z8 Mirrorless Camera', 'Nikon', 1200.00, 'uploads/device_685867bdeedb49.50761171.jpg'),
(9, 'vendor@example.com', 'Photography', 'Canon EOS R Mirrorless', 'Canon', 950.00, 'uploads/device_685874f5aed309.22517902.jpg'),
(10, 'vendor@example.com', 'Projectors', 'Smart Home Theater 4K Projector', 'Play', 750.00, 'uploads/device_68559c5b005781.49045782.jpg'),
(11, 'vendor@example.com', 'Other', 'Smartwatch Pro Series', 'Apple', 200.00, 'assets/img/portfolio/product-1.jpg'),
(12, 'vendor@example.com', 'Gaming', 'Sony PlayStation 5 (PS5) + DualSense', 'Sony', 750.00, 'uploads/gaming_ps5.jpg'),
(13, 'vendor@example.com', 'Gaming', 'ASUS ROG Strix Gaming Laptop', 'ASUS', 1100.00, 'uploads/gaming_rog_laptop.jpg'),
(14, 'vendor@example.com', 'Gaming', 'Meta Quest 3 VR Headset', 'Meta', 650.00, 'uploads/gaming_vr_quest3.jpg'),
(15, 'vendor@example.com', 'Gaming', 'Nintendo Switch OLED', 'Nintendo', 450.00, 'uploads/gaming_switch_oled.jpg'),
(16, 'vendor@example.com', 'Gaming', 'Logitech G29 Racing Wheel & Pedals', 'Logitech', 400.00, 'uploads/gaming_racing_wheel.jpg')
ON DUPLICATE KEY UPDATE `dname`=`dname`;

-- Seed sample user feedback
INSERT INTO `user_feedback` (`f_id`, `email`, `name`, `rating`, `message`) VALUES
(1, 'user@example.com', 'Test User', '5', 'Great service and high quality devices!')
ON DUPLICATE KEY UPDATE `f_id`=`f_id`;
