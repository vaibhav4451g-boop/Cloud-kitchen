-- Create Database
CREATE DATABASE cloudkitch;

-- Use Database
USE cloudkitch;

-- Create Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Sample Data (optional)
INSERT INTO users (name, email, password)
VALUES 
('Vaibhav', 'vaibhav@gmail.com', '123456'),
('Test User', 'test@gmail.com', '123456');