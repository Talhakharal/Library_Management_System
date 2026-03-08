# Library Management System

A comprehensive Library Management System built for university final year projects. This system provides complete functionality for managing library operations including book management, student registration, book issuing/returning, and detailed reporting.

## 🚀 Features

### Core Functionality
- **Admin Authentication** - Secure login system for administrators
- **Book Management** - Add, edit, delete, and search books
- **Student Management** - Register and manage student records
- **Book Issuing System** - Issue books to students with automatic stock updates
- **Book Return System** - Track returned books and update availability
- **Comprehensive Reports** - Generate detailed reports and analytics
- **Search & Filter** - Advanced search capabilities for books and students
- **Responsive Design** - Works perfectly on all devices

### Advanced Features
- **Real-time Stock Tracking** - Automatic availability updates
- **Overdue Book Tracking** - Monitor overdue books and send alerts
- **Low Stock Alerts** - Get notified when books run low on stock
- **Popular Books Analytics** - Track most borrowed books
- **Student Activity Reports** - Monitor student borrowing patterns
- **Monthly Statistics** - Track monthly library activity
- **Export Functionality** - Export reports to CSV/Excel
- **Print Support** - Print reports and lists

## 🛠 Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend**: Core PHP
- **Database**: MySQL
- **Server**: Apache (XAMPP compatible)

## 📋 System Requirements

- XAMPP (or similar PHP/MySQL server)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser (Chrome, Firefox, Safari, Edge)

## 📦 Installation Guide

### Step 1: Prerequisites
1. Install XAMPP on your system
2. Start Apache and MySQL services from XAMPP control panel

### Step 2: Database Setup
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `library_db`
3. Import the `database.sql` file from the project directory
4. Verify all tables are created successfully

### Step 3: File Setup
1. Copy the entire `library-management-system` folder to `C:/xampp/htdocs/`
2. Ensure the folder structure is maintained:
   ```
   htdocs/
   └── library-management-system/
       ├── admin/
       ├── assets/
       ├── includes/
       ├── database.sql
       ├── index.php
       ├── login.php
       └── logout.php
   ```

### Step 4: Access the System
1. Open your web browser
2. Navigate to: `http://localhost/library-management-system`
3. Click "Admin Login" or go directly to: `http://localhost/library-management-system/login.php`
4. Login with default credentials:
   - **Username**: admin
   - **Password**: admin123

## 🏗 Project Structure

```
library-management-system/
├── admin/
│   ├── dashboard.php          # Admin dashboard with statistics
│   ├── add_book.php           # Add new books
│   ├── edit_book.php          # Edit existing books
│   ├── manage_books.php       # View and manage all books
│   ├── students.php           # Student management
│   ├── student_history.php    # Individual student history
│   ├── issue_book.php         # Issue books to students
│   ├── return_book.php        # Return issued books
│   └── reports.php            # Comprehensive reports
├── assets/
│   ├── css/
│   │   └── style.css          # Custom styles
│   ├── js/
│   │   └── script.js          # Custom JavaScript
│   └── images/                # Image assets
├── includes/
│   ├── db.php                 # Database configuration
│   ├── header.php             # Common header
│   └── footer.php             # Common footer
├── database.sql               # Database schema and sample data
├── index.php                  # Home page
├── login.php                  # Admin login page
└── logout.php                 # Logout functionality
```

## 🗄 Database Schema

### Tables Overview

1. **books** - Stores book information
   - id, title, author, category, isbn, quantity, available

2. **students** - Stores student records
   - id, name, roll_no, email, phone

3. **issued_books** - Tracks book issuing and returns
   - id, book_id, student_id, issue_date, return_date, status

4. **admin** - Admin user accounts
   - id, username, password

## 👤 Default Login Credentials

- **Username**: admin
- **Password**: admin123

## 📱 Screenshots & Features

### Dashboard
- Real-time statistics cards
- Recent issued books display
- Popular books section
- Low stock alerts
- Quick action buttons

### Book Management
- Add new books with validation
- Edit existing book details
- Search and filter books
- Delete books (with safety checks)
- View book availability status

### Student Management
- Register new students
- View student lists
- Search students
- View individual student history
- Track student borrowing patterns

### Book Issuing
- Select books from available inventory
- Choose students from registered list
- Automatic stock updates
- Issue date tracking
- Validation to prevent duplicate issues

### Book Returns
- Easy return process
- Automatic stock restoration
- Overdue book tracking
- Return date recording

### Reports & Analytics
- Comprehensive overview statistics
- Books by category distribution
- Popular books rankings
- Active students leaderboard
- Monthly activity trends
- Overdue books alerts
- Low stock notifications
- Recent activity log

## 🔧 Configuration

### Database Configuration
Edit `includes/db.php` to modify database settings:
```php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'library_db';
```

### Customization
- Modify colors and styles in `assets/css/style.css`
- Add custom JavaScript functionality in `assets/js/script.js`
- Customize layout by editing header and footer files

## 🚀 Usage Instructions

1. **Adding Books**: Navigate to Admin → Books → Add New Book
2. **Registering Students**: Navigate to Admin → Students → Add New Student
3. **Issuing Books**: Navigate to Admin → Issue Book → Select book and student
4. **Returning Books**: Navigate to Admin → Return Book → Select issued book
5. **Viewing Reports**: Navigate to Admin → Reports → Select report type

## 🛡 Security Features

- SQL injection prevention using prepared statements
- Input validation and sanitization
- Session-based authentication
- XSS protection
- CSRF protection considerations

## 📊 Sample Data

The system comes pre-loaded with sample data including:
- 10 sample books across different categories
- 10 sample students
- Sample issued books for testing
- Admin account for demonstration

## 🔄 Future Enhancements

- Email notifications for overdue books
- Fine management system
- Book reservation system
- Multi-language support
- Mobile app integration
- Barcode/QR code support
- Advanced reporting with charts
- Student self-service portal

## 🤝 Contributing

This project is designed as a university final year project. Students are encouraged to:
- Study the code structure
- Add new features
- Improve the UI/UX
- Enhance security measures
- Optimize performance

## 📞 Support

For any issues or questions regarding this Library Management System:
1. Check the installation guide
2. Verify database setup
3. Ensure proper file permissions
4. Test with sample data

## 📄 License

This project is developed for educational purposes as a university final year project. Feel free to use, modify, and enhance according to your requirements.

---

**Note**: This system is designed to work seamlessly with XAMPP on localhost. Ensure all prerequisites are met before installation.
