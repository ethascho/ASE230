-- Create DB (do this once if not created)
-- CREATE DATABASE restapi;
USE restapi;

-- Students table
DROP TABLE IF EXISTS students;
CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  age INT NOT NULL,
  major VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (name, age, major) VALUES
('John Doe', 22, 'CS'),
('Jane Smith', 21, 'Math'),
('Sam Carter', 23, 'Physics');

-- Users table for auth
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  token VARCHAR(255),
  role VARCHAR(20) DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default user: username=student, password=password
INSERT INTO users (username, password_hash, role) VALUES
('student', '$2y$10$2xZxKZc9qG8qv0ZrC1l3jOxD2sQnT3h6rT3i0h6VQ8cQ0x7wq6wKS', 'student');
-- The above hash corresponds to the plain password: "password"
