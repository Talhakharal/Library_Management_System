# Library Management System

A complete full-stack Library Management System built with PHP, MySQL, HTML, CSS, Bootstrap 5, and JavaScript. Designed to run on XAMPP.

## Features

- **Admin Authentication** — Session-based login/logout
- **Dashboard** — Summary stats (total books, students, issued, returned) + overdue alerts
- **Book Management** — Add, edit, delete, search books
- **Student Management** — Add, edit, delete, view student list
- **Issue & Return System** — Issue books, track due dates, process returns
- **Fine System** — Automatic late-return fine calculation (Rs. 10/day)
- **Responsive UI** — Bootstrap 5 with sidebar navigation

## Technology Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend**: PHP (mysqli)
- **Database**: MySQL
- **Server**: Apache (XAMPP)

## Project Structure

```
Library_Management_System/
├── admin/
│   ├── dashboard.php       # Admin dashboard with statistics
│   ├── manage_books.php    # View/delete books
│   ├── add_book.php        # Add new books
│   ├── edit_book.php       # Edit book details
│   ├── students.php        # Student CRUD
│   ├── issue_book.php      # Issue books to students
│   └── return_book.php     # Return books + fine display
├── config/
│   └── db.php              # Database connection + helpers
├── css/
│   └── style.css           # Custom stylesheet
├── js/
│   └── script.js           # Custom JavaScript
├── includes/
│   ├── header.php          # Reusable header + sidebar
│   └── footer.php          # Reusable footer
├── database.sql            # Complete SQL schema + sample data
├── index.php               # Entry point (redirects)
├── login.php               # Admin login page
├── logout.php              # Session destroy + redirect
└── README.md
```

## Installation (XAMPP)

1. **Start XAMPP** — Enable Apache and MySQL services
2. **Copy project** — Place this folder inside `C:/xampp/htdocs/`
3. **Create database** — Open phpMyAdmin → create database `library_db`
4. **Import SQL** — Import `database.sql` into the `library_db` database
5. **Access system** — Navigate to `http://localhost/Library_Management_System/`

## Default Login

| Username | Password |
|----------|----------|
| admin    | admin123 |

## Database Tables

| Table | Description |
|-------|-------------|
| `admin` | Admin accounts (id, username, password, full_name, email) |
| `books` | Book inventory (id, title, author, category, isbn, quantity, available) |
| `students` | Student records (id, name, roll_no, email, phone, department) |
| `issued_books` | Issue/return tracking (id, book_id, student_id, issue_date, due_date, return_date, fine_amount, status) |

## Fine System

- Loan period: 14 days (configurable in `config/db.php`)
- Fine rate: Rs. 10 per day after due date
- Fine is automatically calculated on the return page
- Fine amount is stored with each returned record

## Requirements

- PHP 7.4+
- MySQL 5.7+
- XAMPP (or any Apache/MySQL stack)
- Modern web browser
