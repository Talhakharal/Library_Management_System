# Library Management System

A complete full-stack **Library Management System** built with **PHP (MySQLi)**, **MySQL**, **HTML**, **CSS**, **Bootstrap 5**, and **JavaScript**. Designed to run inside **XAMPP** (`htdocs`).

## Features

- **Admin authentication** — session-based login/logout with bcrypt-hashed passwords.
- **Dashboard** — summary cards (total books, total students, issued books, returned books) + recent transactions.
- **Book management** — add, edit, delete, and list books (tracks total vs. available copies).
- **Student management** — add, edit, delete, and list students.
- **Issue & return system** — issue books to students with automatic due dates, return books, and automatic restocking.
- **Fine system** — automatically calculates late-return fines (per-day rate, configurable).
- **Responsive UI** — modern Bootstrap design with a collapsible sidebar.

## Project Structure

```
library-management-system/
├── index.php                 # Redirects to the admin login/dashboard
├── config/
│   └── db.php                # Database connection + app settings
├── css/
│   └── style.css             # Custom styles
├── js/
│   └── script.js             # Custom JavaScript
├── includes/
│   ├── auth.php              # Session guard + helpers
│   ├── header.php            # Shared header (opens layout)
│   ├── sidebar.php           # Sidebar navigation
│   └── footer.php            # Shared footer (closes layout)
├── admin/
│   ├── login.php             # Login page
│   ├── logout.php            # Logout
│   ├── dashboard.php         # Dashboard with stats
│   ├── books.php             # Add + list books
│   ├── edit_book.php         # Edit a book
│   ├── delete_book.php       # Delete a book
│   ├── students.php          # Add + list students
│   ├── edit_student.php      # Edit a student
│   ├── delete_student.php    # Delete a student
│   ├── issue_book.php        # Issue a book to a student
│   ├── issued_books.php      # List transactions + return action
│   └── return_book.php       # Process a return + fine
└── sql/
    └── library_db.sql        # Database schema + sample data
```

## Installation (XAMPP)

1. Copy the `library-management-system` folder into `xampp/htdocs/`.
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and **import** `sql/library_db.sql`.
   - This creates the `library_db` database, all tables, the default admin account, and some sample data.
4. (If needed) edit `config/db.php` to match your MySQL credentials. XAMPP defaults are `root` / empty password.
5. Visit `http://localhost/library-management-system/` in your browser.

## Default Login

| Username | Password   |
|----------|------------|
| `admin`  | `admin123` |

## Configuration

Open `config/db.php` to change:

- `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` — database credentials.
- `FINE_PER_DAY` — fine charged per late day (default `10`).
- `LOAN_DAYS` — default loan period in days (default `14`).

## Notes

- All database access uses **prepared statements** (MySQLi) to prevent SQL injection.
- Passwords are stored as **bcrypt** hashes via PHP's `password_hash()` / `password_verify()`.
- Fines are calculated automatically on return and shown live (estimated) for overdue loans.
