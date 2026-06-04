-- ============================================
-- Library Management System - Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- Admin table
CREATE TABLE IF NOT EXISTS admin (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (username: admin, password: admin123)
INSERT INTO admin (username, password, full_name, email) VALUES
('admin', 'admin123', 'System Administrator', 'admin@library.com');

-- Books table
CREATE TABLE IF NOT EXISTS books (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    quantity INT(11) NOT NULL DEFAULT 1,
    available INT(11) NOT NULL DEFAULT 1,
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    roll_no VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    department VARCHAR(100) DEFAULT NULL,
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Issued books table (with fine support)
CREATE TABLE IF NOT EXISTS issued_books (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    book_id INT(11) NOT NULL,
    student_id INT(11) NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    fine_amount DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('issued', 'returned') DEFAULT 'issued',
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Sample data: Books
INSERT INTO books (title, author, category, isbn, quantity, available) VALUES
('Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', '978-0262033848', 5, 3),
('Data Structures and Algorithms', 'Mark Allen Weiss', 'Computer Science', '978-0132576277', 3, 2),
('Database System Concepts', 'Abraham Silberschatz', 'Database', '978-0078022159', 4, 4),
('Operating System Concepts', 'Abraham Silberschatz', 'Computer Science', '978-1119457331', 3, 2),
('Computer Networks', 'Andrew S. Tanenbaum', 'Networking', '978-0132126953', 2, 2),
('Artificial Intelligence', 'Stuart Russell', 'AI/ML', '978-0136042594', 3, 3),
('Machine Learning', 'Tom Mitchell', 'AI/ML', '978-0070428072', 2, 1),
('Software Engineering', 'Ian Sommerville', 'Software Engineering', '978-0133943038', 4, 3),
('Web Development with PHP', 'Luke Welling', 'Web Development', '978-0672327844', 2, 2),
('JavaScript: The Good Parts', 'Douglas Crockford', 'Web Development', '978-0596517748', 3, 2);

-- Sample data: Students
INSERT INTO students (name, roll_no, email, phone, department) VALUES
('John Smith', 'CS2021001', 'john.smith@university.edu', '123-456-7890', 'Computer Science'),
('Emily Johnson', 'CS2021002', 'emily.johnson@university.edu', '234-567-8901', 'Computer Science'),
('Michael Brown', 'CS2021003', 'michael.brown@university.edu', '345-678-9012', 'Information Technology'),
('Sarah Davis', 'CS2021004', 'sarah.davis@university.edu', '456-789-0123', 'Computer Science'),
('Robert Wilson', 'CS2021005', 'robert.wilson@university.edu', '567-890-1234', 'Software Engineering');

-- Sample data: Issued books
INSERT INTO issued_books (book_id, student_id, issue_date, due_date, status) VALUES
(1, 1, '2024-01-15', '2024-01-29', 'issued'),
(2, 2, '2024-01-16', '2024-01-30', 'issued'),
(4, 4, '2024-01-17', '2024-01-31', 'issued');

INSERT INTO issued_books (book_id, student_id, issue_date, due_date, return_date, fine_amount, status) VALUES
(3, 3, '2024-01-10', '2024-01-24', '2024-01-24', 0.00, 'returned'),
(5, 5, '2024-01-12', '2024-01-26', '2024-01-28', 20.00, 'returned');

-- Indexes for performance
CREATE INDEX idx_books_title ON books(title);
CREATE INDEX idx_books_category ON books(category);
CREATE INDEX idx_students_roll_no ON students(roll_no);
CREATE INDEX idx_issued_status ON issued_books(status);
CREATE INDEX idx_issued_dates ON issued_books(issue_date, due_date);
