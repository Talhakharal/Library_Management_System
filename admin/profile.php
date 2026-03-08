<?php
require_once '../includes/db.php';
check_admin_login();

$page_title = "Admin Profile";

// Handle profile update form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update_profile') {
    $username = clean_input($_POST['username']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $full_name = clean_input($_POST['full_name']);
    
    // Validate input
    $errors = [];
    
    if (empty($username)) {
        $errors[] = "Username is required.";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    
    // Check if username already exists (excluding current admin)
    $admin_id = $_SESSION['admin_id'];
    $check_sql = "SELECT id FROM admin WHERE username = ? AND id != ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("si", $username, $admin_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $errors[] = "This username is already taken by another admin.";
    }
    
    if (empty($errors)) {
        // Update admin profile
        $sql = "UPDATE admin SET username = ?, email = ?, phone = ?, full_name = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $username, $email, $phone, $full_name, $admin_id);
        
        if ($stmt->execute()) {
            // Update session username
            $_SESSION['admin_username'] = $username;
            
            $_SESSION['success_message'] = "Profile updated successfully!";
            header("Location: profile.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Error updating profile: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = implode("<br>", $errors);
    }
}

// Get current admin info
$admin_id = $_SESSION['admin_id'];
$sql = "SELECT * FROM admin WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// Get admin statistics
$total_books = get_total_books($conn);
$total_students = get_total_students($conn);
$issued_books = get_issued_books_count($conn);
$returned_books = get_returned_books_count($conn);

// Get recent activity
$recent_sql = "SELECT ib.*, b.title, s.name as student_name, 
                      CASE WHEN ib.status = 'issued' THEN 'Book Issued' ELSE 'Book Returned' END as activity
               FROM issued_books ib 
               JOIN books b ON ib.book_id = b.id 
               JOIN students s ON ib.student_id = s.id 
               ORDER BY CASE WHEN ib.status = 'issued' THEN ib.issue_date ELSE ib.return_date END DESC 
               LIMIT 5";
$recent_result = $conn->query($recent_sql);
?>

<?php require_once '../includes/header.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-circle"></i> Admin Profile
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="profile.php" class="needs-validation" novalidate>
                    <input type="hidden" name="action" value="update_profile">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username *</label>
                            <input type="text" class="form-control" id="username" name="username" 
                                   placeholder="Enter username" required value="<?php echo htmlspecialchars($admin['username']); ?>">
                            <div class="invalid-feedback">Please enter username.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="Enter email address" required value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>">
                            <div class="invalid-feedback">Please enter a valid email.</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   placeholder="Enter full name" value="<?php echo htmlspecialchars($admin['full_name'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   placeholder="Enter phone number" value="<?php echo htmlspecialchars($admin['phone'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#cancelModal">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Account Statistics -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-graph-up"></i> Account Statistics
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <h4 class="text-primary"><?php echo $total_books; ?></h4>
                        <small class="text-muted">Books Managed</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <h4 class="text-success"><?php echo $total_students; ?></h4>
                        <small class="text-muted">Students Registered</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <h4 class="text-warning"><?php echo $issued_books; ?></h4>
                        <small class="text-muted">Books Issued</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <h4 class="text-info"><?php echo $returned_books; ?></h4>
                        <small class="text-muted">Books Returned</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Profile Actions -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-gear"></i> Account Actions
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="change_password.php" class="btn btn-outline-primary">
                        <i class="bi bi-lock"></i> Change Password
                    </a>
                    <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#exportDataModal">
                        <i class="bi bi-download"></i> Export My Data
                    </button>
                    <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#activityModal">
                        <i class="bi bi-clock-history"></i> View Activity Log
                    </button>
                    <a href="dashboard.php" class="btn btn-outline-secondary">
                        <i class="bi bi-speedometer2"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-clock-history"></i> Recent Activity
                </h6>
            </div>
            <div class="card-body">
                <?php if ($recent_result->num_rows > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php while ($row = $recent_result->fetch_assoc()): ?>
                            <div class="list-group-item">
                                <h6 class="mb-1"><?php echo $row['activity']; ?></h6>
                                <p class="mb-1 small text-muted">
                                    <strong>Book:</strong> <?php echo htmlspecialchars($row['title']); ?><br>
                                    <strong>Student:</strong> <?php echo htmlspecialchars($row['student_name']); ?>
                                </p>
                                <small class="text-muted">
                                    <?php 
                                    if ($row['status'] == 'issued') {
                                        echo 'Date: ' . format_date($row['issue_date']);
                                    } else {
                                        echo 'Date: ' . format_date($row['return_date']);
                                    }
                                    ?>
                                </small>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No recent activity found.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- System Info -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle"></i> System Information
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>System:</strong></td>
                        <td>Library Management System</td>
                    </tr>
                    <tr>
                        <td><strong>Version:</strong></td>
                        <td>1.0.0</td>
                    </tr>
                    <tr>
                        <td><strong>Role:</strong></td>
                        <td>Administrator</td>
                    </tr>
                    <tr>
                        <td><strong>Last Login:</strong></td>
                        <td><?php echo date('d M Y, H:i'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Confirmation Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Changes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to cancel the changes? Any unsaved changes will be lost.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep Editing</button>
                <a href="profile.php" class="btn btn-primary">Cancel Changes</a>
            </div>
        </div>
    </div>
</div>

<!-- Export Data Modal -->
<div class="modal fade" id="exportDataModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export Profile Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Export your profile data for backup or migration purposes.</p>
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="exportProfileData()">
                        <i class="bi bi-file-earmark-text"></i> Export as JSON
                    </button>
                    <button class="btn btn-outline-success" onclick="exportProfileCSV()">
                        <i class="bi bi-file-earmark-excel"></i> Export as CSV
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Activity Log Modal -->
<div class="modal fade" id="activityModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Complete Activity Log</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Activity</th>
                                <th>Book</th>
                                <th>Student</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $recent_result->data_seek(0);
                            while ($row = $recent_result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <?php if ($row['activity'] == 'Book Issued'): ?>
                                            <span class="badge bg-warning">Issued</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Returned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                    <td>
                                        <?php 
                                        if ($row['status'] == 'issued') {
                                            echo format_date($row['issue_date']);
                                        } else {
                                            echo format_date($row['return_date']);
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportProfileData() {
    const profileData = {
        username: '<?php echo htmlspecialchars($admin['username']); ?>',
        email: '<?php echo htmlspecialchars($admin['email'] ?? ''); ?>',
        full_name: '<?php echo htmlspecialchars($admin['full_name'] ?? ''); ?>',
        phone: '<?php echo htmlspecialchars($admin['phone'] ?? ''); ?>',
        export_date: new Date().toISOString()
    };
    
    const dataStr = JSON.stringify(profileData, null, 2);
    const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
    
    const exportFileDefaultName = 'profile_data_' + new Date().toISOString().split('T')[0] + '.json';
    
    const linkElement = document.createElement('a');
    linkElement.setAttribute('href', dataUri);
    linkElement.setAttribute('download', exportFileDefaultName);
    linkElement.click();
}

function exportProfileCSV() {
    const profileData = [
        ['Username', '<?php echo htmlspecialchars($admin['username']); ?>'],
        ['Email', '<?php echo htmlspecialchars($admin['email'] ?? ''); ?>'],
        ['Full Name', '<?php echo htmlspecialchars($admin['full_name'] ?? ''); ?>'],
        ['Phone', '<?php echo htmlspecialchars($admin['phone'] ?? ''); ?>'],
        ['Export Date', new Date().toISOString().split('T')[0]]
    ];
    
    let csvContent = "data:text/csv;charset=utf-8,";
    profileData.forEach(function(rowArray) {
        let row = rowArray.join(",");
        csvContent += row + "\r\n";
    });
    
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "profile_data_" + new Date().toISOString().split('T')[0] + ".csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

<?php require_once '../includes/footer.php'; ?>
