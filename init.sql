-- Create posts table if it doesn't exist
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample posts
INSERT INTO posts (title, text) VALUES 
    ('Welcome to the Blog', 'This is the first post on our modernized blog application!'),
    ('PHP 8 Features', 'We are now using PHP 8 with PDO for secure database operations.')
ON DUPLICATE KEY UPDATE title=title;
