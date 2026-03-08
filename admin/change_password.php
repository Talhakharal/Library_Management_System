<?php
require_once '../includes/db.php';
check_admin_login();

$page_title = "Change Password";

// Handle password change form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = clean_input($_POST['current_password']);
    $new_password = clean_input($_POST['new_password']);
    $confirm_password = clean_input($_POST['confirm_password']);
    
    // Validate input
    $errors = [];
    
    if (empty($current_password)) {
        $errors[] = "Current password is required.";
    }
    
    if (empty($new_password)) {
        $errors[] = "New password is required.";
    } elseif (strlen($new_password) < 6) {
        $errors[] = "New password must be at least 6 characters long.";
    }
    
    if (empty($confirm_password)) {
        $errors[] = "Please confirm your new password.";
    } elseif ($new_password !== $confirm_password) {
        $errors[] = "New passwords do not match.";
    }
    
    // Verify current password
    if (empty($errors)) {
        $admin_id = $_SESSION['admin_id'];
        $sql = "SELECT password FROM admin WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        
        if ($current_password !== $admin['password']) {
            $errors[] = "Current password is incorrect.";
        }
    }
    
    if (empty($errors)) {
        // Update password
        $admin_id = $_SESSION['admin_id'];
        $sql = "UPDATE admin SET password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $new_password, $admin_id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Password changed successfully!";
            header("Location: profile.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Error changing password: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = implode("<br>", $errors);
    }
}

// Get current admin info
$admin_id = $_SESSION['admin_id'];
$sql = "SELECT username, password FROM admin WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
?>

<?php require_once '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-lock"></i> Change Password
                </h5>
                <a href="profile.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Profile
                </a>
            </div>
            <div class="card-body">
                <form method="POST" action="change_password.php" class="needs-validation" novalidate>
                    <div class="mb-4">
                        <label class="form-label">Current Username</label>
                        <div class="form-control-plaintext">
                            <strong><?php echo htmlspecialchars($admin['username']); ?></strong>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password *</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="current_password" name="current_password" 
                                   placeholder="Enter current password" required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleCurrent">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">
                            Please enter your current password.
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password *</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password" name="new_password" 
                                   placeholder="Enter new password" minlength="6" required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleNew">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Password must be at least 6 characters long.</div>
                        <div class="invalid-feedback">
                            Please enter a valid new password (minimum 6 characters).
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password *</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   placeholder="Confirm new password" required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirm">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">
                            Please confirm your new password.
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-text">
                            <i class="bi bi-info-circle"></i> 
                            <strong>Password Guidelines:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Minimum 6 characters</li>
                                <li>Use a combination of letters and numbers</li>
                                <li>Avoid using common passwords</li>
                                <li>Change passwords regularly for security</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="profile.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Security Tips Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-shield-check"></i> Security Tips
                </h6>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Never share your password with anyone</li>
                    <li>Use unique passwords for different systems</li>
                    <li>Change your password regularly</li>
                    <li>Always log out when finished using the system</li>
                    <li>Clear browser cache after using public computers</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.getElementById('toggleCurrent').addEventListener('click', function() {
        const input = document.getElementById('current_password');
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });
    
    document.getElementById('toggleNew').addEventListener('click', function() {
        const input = document.getElementById('new_password');
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });
    
    document.getElementById('toggleConfirm').addEventListener('click', function() {
        const input = document.getElementById('confirm_password');
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });
    
    // Password confirmation validation
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');
    
    confirmPassword.addEventListener('input', function() {
        if (this.value !== newPassword.value) {
            this.setCustomValidity('Passwords do not match');
        } else {
            this.setCustomValidity('');
        }
    });
    
    newPassword.addEventListener('input', function() {
        if (confirmPassword.value && confirmPassword.value !== this.value) {
            confirmPassword.setCustomValidity('Passwords do not match');
        } else {
            confirmPassword.setCustomValidity('');
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
