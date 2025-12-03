-- Database setup for PHP Blog Application
-- Run this file to set up the required database structure

CREATE DATABASE IF NOT EXISTS blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE blog;

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional: Insert sample posts
INSERT INTO posts (title, text) VALUES 
    ('Welcome to the Modernized Blog', 'This blog has been modernized with PDO, prepared statements, and modern security practices.'),
    ('Security First', 'All user inputs are now validated and sanitized. SQL injection is prevented through prepared statements.')
ON DUPLICATE KEY UPDATE title=title;
