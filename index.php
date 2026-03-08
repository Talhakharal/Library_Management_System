<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System - Home</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-book-half"></i> Library Management System
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light text-primary px-3" href="login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Admin Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4 fade-in">
                        Welcome to Library Management System
                    </h1>
                    <p class="lead mb-4 fade-in">
                        A comprehensive digital solution for managing library operations efficiently. 
                        Track books, manage students, and streamline your library workflow with our modern system.
                    </p>
                    <div class="d-flex gap-3 fade-in">
                        <a href="login.php" class="btn btn-light btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Get Started
                        </a>
                        <a href="#features" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-info-circle"></i> Learn More
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center fade-in">
                        <i class="bi bi-book" style="font-size: 15rem; opacity: 0.1;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Key Features</h2>
                <p class="lead text-muted">Everything you need to manage your library efficiently</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-book"></i>
                        </div>
                        <h4>Book Management</h4>
                        <p class="text-muted">Add, edit, and manage your book inventory with ease. Track availability and categorize books efficiently.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h4>Student Management</h4>
                        <p class="text-muted">Register students, maintain their records, and track borrowing history in one centralized system.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-box-arrow-right"></i>
                        </div>
                        <h4>Book Issuing</h4>
                        <p class="text-muted">Streamlined book issuing process with automatic availability updates and issue tracking.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-box-arrow-in-left"></i>
                        </div>
                        <h4>Book Returns</h4>
                        <p class="text-muted">Easy book return management with overdue tracking and automatic stock updates.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h4>Reports & Analytics</h4>
                        <p class="text-muted">Comprehensive reports and analytics to track library performance and make informed decisions.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-search"></i>
                        </div>
                        <h4>Advanced Search</h4>
                        <p class="text-muted">Powerful search functionality to quickly find books, students, and records.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Statistics Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">System Capabilities</h2>
                <p class="lead text-muted">Built to handle libraries of any size</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="display-4 text-primary fw-bold">∞</h3>
                        <h5>Unlimited Books</h5>
                        <p class="text-muted">No limit on the number of books you can manage</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="display-4 text-success fw-bold">∞</h3>
                        <h5>Unlimited Students</h5>
                        <p class="text-muted">Support for unlimited student registrations</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="display-4 text-warning fw-bold">24/7</h3>
                        <h5>Always Available</h5>
                        <p class="text-muted">Access your library system anytime, anywhere</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="display-4 text-info fw-bold">100%</h3>
                        <h5>Secure</h5>
                        <p class="text-muted">Built with security best practices in mind</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4">About This Project</h2>
                    <p class="lead mb-4">
                        This Library Management System is designed as a comprehensive solution for educational institutions 
                        to efficiently manage their library operations. Built with modern web technologies, it provides a 
                        user-friendly interface for both administrators and students.
                    </p>
                    <div class="mb-4">
                        <h5>Technology Stack</h5>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-primary">HTML5</span>
                            <span class="badge bg-primary">CSS3</span>
                            <span class="badge bg-primary">JavaScript</span>
                            <span class="badge bg-primary">Bootstrap 5</span>
                            <span class="badge bg-success">PHP</span>
                            <span class="badge bg-info">MySQL</span>
                            <span class="badge bg-warning">XAMPP</span>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h5>Key Features</h5>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-check-circle text-success"></i> Responsive design for all devices</li>
                            <li><i class="bi bi-check-circle text-success"></i> Real-time book availability tracking</li>
                            <li><i class="bi bi-check-circle text-success"></i> Comprehensive reporting system</li>
                            <li><i class="bi bi-check-circle text-success"></i> Secure admin authentication</li>
                            <li><i class="bi bi-check-circle text-success"></i> Search and filter capabilities</li>
                        </ul>
                    </div>
                    <a href="login.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-box-arrow-in-right"></i> Try Demo
                    </a>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-4">Quick Demo Access</h5>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Default Admin Credentials:</label>
                                <div class="bg-light p-3 rounded">
                                    <p class="mb-1"><strong>Username:</strong> admin</p>
                                    <p class="mb-0"><strong>Password:</strong> admin123</p>
                                </div>
                            </div>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> This is a demonstration system with sample data. 
                                Feel free to explore all features and test the functionality.
                            </div>
                            <div class="d-grid">
                                <a href="login.php" class="btn btn-primary">
                                    <i class="bi bi-box-arrow-in-right"></i> Login to Admin Panel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Installation Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Installation Guide</h2>
                <p class="lead text-muted">Get your library system running in minutes</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5><i class="bi bi-1-circle-fill text-primary"></i> Prerequisites</h5>
                                    <ul>
                                        <li>XAMPP (or similar PHP/MySQL server)</li>
                                        <li>PHP 7.4 or higher</li>
                                        <li>MySQL 5.7 or higher</li>
                                        <li>Modern web browser</li>
                                    </ul>
                                    
                                    <h5 class="mt-4"><i class="bi bi-2-circle-fill text-primary"></i> Database Setup</h5>
                                    <ol>
                                        <li>Start Apache and MySQL in XAMPP</li>
                                        <li>Go to phpMyAdmin (http://localhost/phpmyadmin)</li>
                                        <li>Import the <code>database.sql</code> file</li>
                                        <li>Verify that <code>library_db</code> database is created</li>
                                    </ol>
                                </div>
                                
                                <div class="col-md-6">
                                    <h5><i class="bi bi-3-circle-fill text-primary"></i> File Setup</h5>
                                    <ol>
                                        <li>Copy project files to <code>htdocs/library-management-system/</code></li>
                                        <li>Ensure all files and folders are properly placed</li>
                                        <li>Check file permissions if needed</li>
                                    </ol>
                                    
                                    <h5 class="mt-4"><i class="bi bi-4-circle-fill text-primary"></i> Access System</h5>
                                    <ol>
                                        <li>Open browser and go to <code>http://localhost/library-management-system</code></li>
                                        <li>Click "Admin Login" or go to <code>http://localhost/library-management-system/login.php</code></li>
                                        <li>Login with default credentials: admin / admin123</li>
                                        <li>Start managing your library!</li>
                                    </ol>
                                </div>
                            </div>
                            
                            <div class="alert alert-success mt-4">
                                <i class="bi bi-check-circle"></i> <strong>That's it!</strong> Your Library Management System is now ready to use.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Library Management System</h5>
                    <p class="text-muted">University Final Year Project</p>
                </div>
                <div class="col-md-6">
                    <h5>Quick Links</h5>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="login.php" class="text-white text-decoration-none">Admin Login</a>
                        <a href="#features" class="text-white text-decoration-none">Features</a>
                        <a href="#about" class="text-white text-decoration-none">About</a>
                    </div>
                </div>
            </div>
            <hr class="bg-secondary my-3">
            <p class="mb-0">&copy; 2024 Library Management System. All Rights Reserved.</p>
            <p class="mb-0 small text-muted">Developed as a Final Year University Project</p>
        </div>
    </footer>
    
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
    
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Add scroll effect to navbar
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Add fade-in animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.feature-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    </script>
    
    <style>
        .navbar.scrolled {
            background-color: rgba(13, 110, 253, 0.95) !important;
            backdrop-filter: blur(10px);
        }
        
        .hero-section {
            padding-top: 100px;
        }
        
        .feature-card {
            height: 100%;
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
        }
    </style>
</body>
</html>
