-- =============================================================
-- Library Management System - Database Schema
-- Import this file in phpMyAdmin (XAMPP) or via the MySQL CLI.
-- It creates the `library_db` database and all required tables.
-- =============================================================

CREATE DATABASE IF NOT EXISTS `library_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `library_db`;

-- -------------------------------------------------------------
-- Table: admin
-- Stores admin accounts used to log into the panel.
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100)        NOT NULL,
  `username`   VARCHAR(50)         NOT NULL UNIQUE,
  `password`   VARCHAR(255)        NOT NULL,            -- bcrypt hash
  `created_at` TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin account.
-- Username: admin
-- Password: admin123   (stored as a bcrypt hash below)
INSERT INTO `admin` (`name`, `username`, `password`) VALUES
('Administrator', 'admin', '$2y$10$ByW84xxZ3XH2Fzg1aRyCUuBgp179sG01SlV6vvvt2.orao55f4KdO');

-- -------------------------------------------------------------
-- Table: books
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `books`;
CREATE TABLE `books` (
  `id`               INT AUTO_INCREMENT PRIMARY KEY,
  `title`            VARCHAR(200)  NOT NULL,
  `author`           VARCHAR(150)  NOT NULL,
  `isbn`             VARCHAR(50)   DEFAULT NULL,
  `category`         VARCHAR(100)  DEFAULT NULL,
  `total_copies`     INT           NOT NULL DEFAULT 1,
  `available_copies` INT           NOT NULL DEFAULT 1,
  `created_at`       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- Table: students
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `roll_no`    VARCHAR(50)   NOT NULL UNIQUE,
  `name`       VARCHAR(150)  NOT NULL,
  `email`      VARCHAR(150)  DEFAULT NULL,
  `phone`      VARCHAR(30)   DEFAULT NULL,
  `department` VARCHAR(100)  DEFAULT NULL,
  `created_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- Table: issued_books
-- Tracks each issue/return transaction.
-- status: 'issued' or 'returned'
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `issued_books`;
CREATE TABLE `issued_books` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `book_id`     INT           NOT NULL,
  `student_id`  INT           NOT NULL,
  `issue_date`  DATE          NOT NULL,
  `due_date`    DATE          NOT NULL,
  `return_date` DATE          DEFAULT NULL,
  `fine`        DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status`      ENUM('issued','returned') NOT NULL DEFAULT 'issued',
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_issued_book`    FOREIGN KEY (`book_id`)    REFERENCES `books`(`id`)    ON DELETE CASCADE,
  CONSTRAINT `fk_issued_student` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- Sample data (optional - helps you see the dashboard populated)
-- -------------------------------------------------------------
INSERT INTO `books` (`title`, `author`, `isbn`, `category`, `total_copies`, `available_copies`) VALUES
('Clean Code', 'Robert C. Martin', '9780132350884', 'Programming', 5, 5),
('The Pragmatic Programmer', 'Andrew Hunt', '9780201616224', 'Programming', 3, 3),
('Introduction to Algorithms', 'Thomas H. Cormen', '9780262033848', 'Computer Science', 4, 4);

INSERT INTO `students` (`roll_no`, `name`, `email`, `phone`, `department`) VALUES
('CS-001', 'Ali Khan', 'ali@example.com', '03001234567', 'Computer Science'),
('CS-002', 'Sara Ahmed', 'sara@example.com', '03007654321', 'Computer Science');
