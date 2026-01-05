-- Create Database (if not exists)
CREATE DATABASE IF NOT EXISTS nook_store;
USE nook_store;

-- Create Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    badge VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Page Sections Table (for Single content like Hero banners, Section Titles)
CREATE TABLE IF NOT EXISTS `page_sections` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `page` varchar(50) NOT NULL COMMENT 'e.g., index, pc, console',
    `section_key` varchar(50) NOT NULL COMMENT 'e.g., hero, rates_header',
    `title` varchar(255) DEFAULT NULL,
    `title1` varchar(255) DEFAULT NULL,
    `subtitle` varchar(255) DEFAULT NULL,
    `content` text DEFAULT NULL,
    `image_url` varchar(255) DEFAULT NULL,
    `link_url` varchar(255) DEFAULT NULL,
    `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) 
-- Use InnoDB for transactions, FK support, and crash safety
-- utf8mb4 supports full Unicode (emojis, all languages)
ENGINE=InnoDB DEFAULT CHARSET=utf8mb4; 

-- Section Items Table (for repeatable cards, list items)
CREATE TABLE IF NOT EXISTS `section_items` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `page` varchar(50) NOT NULL,
    `section_key` varchar(50) NOT NULL COMMENT 'e.g., categories, gallery, featured_games',
    `title` varchar(255) DEFAULT NULL,
    `subtitle` varchar(255) DEFAULT NULL COMMENT 'Used for Price, Genre, etc.',
    `description` text DEFAULT NULL,
    `image_url` varchar(255) DEFAULT NULL,
    `icon_class` varchar(100) DEFAULT NULL COMMENT 'FontAwesome class e.g., fas fa-desktop',
    `link_url` varchar(255) DEFAULT NULL,
    `list_items` text DEFAULT NULL COMMENT 'JSON or delimited string for features/specs',
    `feature1` varchar(255) DEFAULT NULL,
    `feature2` varchar(255) DEFAULT NULL,
    `feature3` varchar(255) DEFAULT NULL,
    `time_duration` varchar(100) DEFAULT NULL,
    `badge` varchar(50) DEFAULT NULL COMMENT 'e.g., popular, new, sale',
    `display_order` int(11) DEFAULT 0,
    `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Users Table
CREATE TABLE IF NOT EXISTS `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `email` varchar(255) NOT NULL,
    `password` varchar(255) NOT NULL,
    `role` varchar(50) DEFAULT 'user',
    `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admins Table
CREATE TABLE IF NOT EXISTS `admins` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL,
    `email` varchar(255) NOT NULL,
    `password` varchar(255) NOT NULL,
    `role` varchar(50) DEFAULT 'admin',
    `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`),
    UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

