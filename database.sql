-- Create database
CREATE DATABASE IF NOT EXISTS school_management;
USE school_management;

-- Users table (for login - both students and admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    full_name VARCHAR(100),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students registration table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    date_of_birth DATE,
    address TEXT,
    course VARCHAR(100),
    enrollment_date DATE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin account
INSERT INTO users (username, password, role, full_name, email) 
VALUES ('admin', MD5('admin123'), 'admin', 'System Administrator', 'admin@school.com');

-- Insert sample student account
INSERT INTO users (username, password, role, full_name, email) 
VALUES ('john_doe', MD5('student123'), 'student', 'John Doe', 'john@example.com');