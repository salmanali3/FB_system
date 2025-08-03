
-- Create database
CREATE DATABASE IF NOT EXISTS feedback_system;
USE feedback_system;

-- Create feedback table
CREATE TABLE feedbacks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT
);
