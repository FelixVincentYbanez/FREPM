-- BayanWatch Database Setup
-- Run this script in phpMyAdmin or MySQL to create the database

CREATE DATABASE IF NOT EXISTS bayanwatch;
USE bayanwatch;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    user_type ENUM('citizen', 'admin', 'lgu') DEFAULT 'citizen',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Reports Table
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lgu_id INT DEFAULT NULL,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(50) NOT NULL,
    location VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    status ENUM('Pending', 'In-Progress', 'Resolved') DEFAULT 'Pending',
    lgu_remarks TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lgu_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert default admin account (only one)
-- Username: admin, Password: admin123
INSERT INTO users (username, email, password, full_name, user_type) 
VALUES ('admin', 'admin@bayanwatch.com', '$2y$10$WAkLN7OQqvvb7HS/tcLiB.xyMIIBtLb3D9vFe8orloSzYZiJ07MqC', 'System Administrator', 'admin');

-- Insert sample citizen account
-- Username: citizen, Password: citizen123
INSERT INTO users (username, email, password, full_name, user_type) 
VALUES ('citizen', 'citizen@example.com', '$2y$10$H.iH/IqOoQV109o1RSTjBegx8/D80Ypnjp5.EiiBjwvpgoTM6oWDq', 'Juan Dela Cruz', 'citizen');

-- Insert sample LGU account
-- Username: lgu, Password: lgu123
INSERT INTO users (username, email, password, full_name, user_type) 
VALUES ('lgu', 'lgu@bayanwatch.com', '$2y$10$KQxXlKmL5pM3nN8oO9pQ1.xyMIIBtLb3D9vFe8orloSzYZiJ07MqC', 'Local Government Unit', 'lgu');
