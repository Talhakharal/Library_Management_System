-- Library Management System Database
-- Create database
CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- Create admin table
CREATE TABLE admin (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    full_name VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO admin (username, password, email, phone, full_name) VALUES 
('admin', 'admin123', 'admin@library.com', '+1234567890', 'System Administrator');

-- Create books table
CREATE TABLE books (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    quantity INT(11) NOT NULL DEFAULT 1,
    available INT(11) NOT NULL DEFAULT 1
);

-- Create students table
CREATE TABLE students (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    roll_no VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL
);

-- Create issued_books table
CREATE TABLE issued_books (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    book_id INT(11) NOT NULL,
    student_id INT(11) NOT NULL,
    issue_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    status ENUM('issued', 'returned') DEFAULT 'issued',
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Insert sample books
INSERT INTO books (title, author, category, isbn, quantity, available) VALUES
('Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', '978-0262033848', 5, 3),
('Data Structures and Algorithms', 'Mark Allen Weiss', 'Computer Science', '978-0132576277', 3, 2),
('Database System Concepts', 'Abraham Silberschatz', 'Database', '978-0078022159', 4, 4),
('Operating System Concepts', 'Abraham Silberschatz', 'Computer Science', '978-1119457331', 3, 1),
('Computer Networks', 'Andrew S. Tanenbaum', 'Networking', '978-0132126953', 2, 2),
('Artificial Intelligence', 'Stuart Russell', 'AI/ML', '978-0136042594', 3, 3),
('Machine Learning', 'Tom Mitchell', 'AI/ML', '978-0070428072', 2, 1),
('Software Engineering', 'Ian Sommerville', 'Software Engineering', '978-0133943038', 4, 3),
('Web Development with PHP', 'Luke Welling', 'Web Development', '978-0672327844', 2, 2),
('JavaScript: The Good Parts', 'Douglas Crockford', 'Web Development', '978-0596517748', 3, 2);

-- Insert sample students
INSERT INTO students (name, roll_no, email, phone) VALUES
('John Smith', 'CS2021001', 'john.smith@university.edu', '123-456-7890'),
('Emily Johnson', 'CS2021002', 'emily.johnson@university.edu', '234-567-8901'),
('Michael Brown', 'CS2021003', 'michael.brown@university.edu', '345-678-9012'),
('Sarah Davis', 'CS2021004', 'sarah.davis@university.edu', '456-789-0123'),
('Robert Wilson', 'CS2021005', 'robert.wilson@university.edu', '567-890-1234'),
('Jessica Martinez', 'CS2021006', 'jessica.martinez@university.edu', '678-901-2345'),
('David Anderson', 'CS2021007', 'david.anderson@university.edu', '789-012-3456'),
('Lisa Thompson', 'CS2021008', 'lisa.thompson@university.edu', '890-123-4567'),
('James Garcia', 'CS2021009', 'james.garcia@university.edu', '901-234-5678'),
('Maria Rodriguez', 'CS2021010', 'maria.rodriguez@university.edu', '012-345-6789');

-- Insert sample issued books
INSERT INTO issued_books (book_id, student_id, issue_date, status) VALUES
(1, 1, '2024-01-15', 'issued'),
(2, 2, '2024-01-16', 'issued'),
(3, 3, '2024-01-10', 'returned'),
(4, 4, '2024-01-17', 'issued'),
(5, 5, '2024-01-12', 'returned'),
(6, 6, '2024-01-18', 'issued');

-- Update return date for returned books
UPDATE issued_books SET return_date = '2024-01-24' WHERE status = 'returned' AND return_date IS NULL;

-- Update available quantities based on issued books
UPDATE books SET available = available - 1 WHERE id IN (
    SELECT book_id FROM issued_books WHERE status = 'issued'
);

-- Add indexes for better performance
CREATE INDEX idx_books_title ON books(title);
CREATE INDEX idx_books_author ON books(author);
CREATE INDEX idx_books_category ON books(category);
CREATE INDEX idx_students_roll_no ON students(roll_no);
CREATE INDEX idx_issued_books_status ON issued_books(status);
CREATE INDEX idx_issued_dates ON issued_books(issue_date, return_date);
