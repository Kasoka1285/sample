CREATE DATABASE IF NOT EXISTS gk;
USE gk;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Test user (password: Test@123)
INSERT INTO users (username, email, password) 
VALUES ('testuser', 'test@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMye7LY4coV7JQH1C3sT7VYzR7N6nGp7S9K');