<?php
session_start();
require '../Project/dbcon.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Get current user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_profile') {
        $username = trim($_POST['username']);
        $q1 = trim($_POST['q1']);
        $q2 = trim($_POST['q2']);
        $q3 = trim($_POST['q3']);
        $q4 = trim($_POST['q4']);
        $q5 = trim($_POST['q5']);
        
        // Validate inputs
        if (empty($username) || empty($q1) || empty($q2) || empty($q3) || empty($q4) || empty($q5)) {
            $_SESSION['error'] = "Please fill in all required fields";
        } else {
            // Check if username already exists (excluding current user)
            $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
            $check_stmt->bind_param("si", $username, $user_id);
            $check_stmt->execute();
            
            if ($check_stmt->get_result()->num_rows > 0) {
                $_SESSION['error'] = "Username already exists. Please choose a different username.";
            } else {
                // Update user profile
                $update_stmt = $conn->prepare("UPDATE users SET username = ?, q1 = ?, q2 = ?, q3 = ?, q4 = ?, q5 = ? WHERE id = ?");
                $update_stmt->bind_param("ssssssi", $username, $q1, $q2, $q3, $q4, $q5, $user_id);
                
                if ($update_stmt->execute()) {
                    $_SESSION['success'] = "Profile updated successfully!";
                    $_SESSION['username'] = $username; // Update session username
                    // Refresh user data
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $user = $result->fetch_assoc();
                } else {
                    $_SESSION['error'] = "Failed to update profile: " . $conn->error;
                }
            }
        }
    }
    
    elseif ($action === 'change_password') {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validate inputs
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $_SESSION['error'] = "Please fill in all password fields";
        } elseif ($new_password !== $confirm_password) {
            $_SESSION['error'] = "New passwords do not match";
        } elseif (strlen($new_password) < 6) {
            $_SESSION['error'] = "New password must be at least 6 characters long";
        } else {
            // Verify current password
            if (password_verify($current_password, $user['password'])) {
                // Update password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update_stmt->bind_param("si", $hashed_password, $user_id);
                
                if ($update_stmt->execute()) {
                    $_SESSION['success'] = "Password changed successfully!";
                } else {
                    $_SESSION['error'] = "Failed to change password: " . $conn->error;
                }
            } else {
                $_SESSION['error'] = "Current password is incorrect";
            }
        }
    }
    
    // Redirect to avoid form resubmission
    header("Location: settings.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Century Rocks Restaurant | Settings</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0a0a;
            color: #fff;
            margin: 0;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
            transition: margin-left 0.3s;
        }
        .card {
            background: rgba(255, 255, 255, 0.05);
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 1px solid rgba(212, 175, 55, 0.15);
        }
        .btn-gold {
            background: #d4af37;
            border: none;
            padding: 12px 24px;
            color: #000;
            font-weight: bold;
            cursor: pointer;
            border-radius: 6px;
            transition: 0.3s;
        }
        .btn-gold:hover {
            background: #f0d75c;
        }
        .btn-blue {
            background: #4285f4;
            border: none;
            padding: 12px 24px;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            border-radius: 6px;
            transition: 0.3s;
        }
        .btn-blue:hover {
            background: #5a95f5;
        }
        input, select, textarea {
            padding: 12px 15px;
            border-radius: 6px;
            border: none;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            font-size: 15px;
            width: 100%;
            box-sizing: border-box;
            margin-bottom: 15px;
        }
        input::placeholder, textarea::placeholder {
            color: #bbb;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .form-section {
            margin-bottom: 30px;
        }
        .form-section h3 {
            color: #d4af37;
            border-bottom: 2px solid rgba(212, 175, 55, 0.3);
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .error-message {
            background: rgba(255, 107, 107, 0.2);
            border-left: 4px solid #ff6b6b;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            color: #ff6b6b;
        }
        .success-message {
            background: rgba(102, 187, 106, 0.2);
            border-left: 4px solid #66bb6a;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            color: #66bb6a;
        }
        .user-info-card {
            background: rgba(212, 175, 55, 0.1);
            padding: 20px;
            border-radius: 10px;
            border: 1px solid rgba(212, 175, 55, 0.3);
            margin-bottom: 30px;
        }
        .user-info-card h3 {
            color: #d4af37;
            margin-top: 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .info-label {
            font-weight: bold;
            color: #d4af37;
        }
        .info-value {
            color: #fff;
        }
        @media (max-width: 1200px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .btn-gold, .btn-blue {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <?php include '../Project/sidebar.php'; ?>

    <div class="main-content">
        <h1>⚙️ Settings</h1>

        <!-- Display Messages -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error-message">
                <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="success-message">
                <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <!-- User Information Card -->
        <div class="user-info-card">
            <h3>👤 Account Information</h3>
            <div class="info-row">
                <span class="info-label">Username:</span>
                <span class="info-value"><?php echo htmlspecialchars($user['username']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Role:</span>
                <span class="info-value"><?php echo htmlspecialchars($user['role']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Account Created:</span>
                <span class="info-value"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></span>
            </div>
        </div>

        <!-- Profile Settings Form -->
        <div class="card">
            <div class="form-section">
                <h3>📝 Edit Profile</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="form-grid">
                        <div>
                            <label for="username">Username *</label>
                            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                        <div>
                            <label for="role">Role</label>
                            <input type="text" id="role" value="<?php echo htmlspecialchars($user['role']); ?>" disabled style="background: rgba(255,255,255,0.05);">
                            <small style="color: #bbb;">Role cannot be changed</small>
                        </div>
                    </div>

                    <h4 style="color: #d4af37; margin-top: 30px; margin-bottom: 15px;">Security Questions</h4>
                    
                    <div class="form-grid">
                        <div>
                            <label for="q1">Security Question 1 *</label>
                            <input type="text" id="q1" name="q1" value="<?php echo htmlspecialchars($user['q1']); ?>" required>
                        </div>
                        <div>
                            <label for="q2">Security Question 2 *</label>
                            <input type="text" id="q2" name="q2" value="<?php echo htmlspecialchars($user['q2']); ?>" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div>
                            <label for="q3">Security Question 3 *</label>
                            <input type="text" id="q3" name="q3" value="<?php echo htmlspecialchars($user['q3']); ?>" required>
                        </div>
                        <div>
                            <label for="q4">Security Question 4 *</label>
                            <input type="text" id="q4" name="q4" value="<?php echo htmlspecialchars($user['q4']); ?>" required>
                        </div>
                    </div>

                    <div>
                        <label for="q5">Security Question 5 *</label>
                        <input type="text" id="q5" name="q5" value="<?php echo htmlspecialchars($user['q5']); ?>" required>
                    </div>

                    <button type="submit" class="btn-gold">💾 Update Profile</button>
                </form>
            </div>
        </div>

        <!-- Change Password Form -->
        <div class="card">
            <div class="form-section">
                <h3>🔒 Change Password</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="form-grid">
                        <div>
                            <label for="current_password">Current Password *</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                        <div>
                            <label for="new_password">New Password *</label>
                            <input type="password" id="new_password" name="new_password" required minlength="6">
                        </div>
                    </div>

                    <div>
                        <label for="confirm_password">Confirm New Password *</label>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                    </div>

                    <button type="submit" class="btn-blue">🔄 Change Password</button>
                </form>
            </div>
        </div>

        <!-- Account Security Info -->
        <div class="card">
            <div class="form-section">
                <h3>🛡️ Account Security</h3>
                <div style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 8px;">
                    <h4 style="color: #d4af37; margin-top: 0;">Security Tips:</h4>
                    <ul style="color: #bbb; line-height: 1.6;">
                        <li>Use a strong, unique password</li>
                        <li>Keep your security questions secure and memorable</li>
                        <li>Never share your login credentials</li>
                        <li>Log out when using shared devices</li>
                        <li>Regularly update your security questions</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Password confirmation validation
        document.addEventListener('DOMContentLoaded', function() {
            const newPassword = document.getElementById('new_password');
            const confirmPassword = document.getElementById('confirm_password');
            
            function validatePasswords() {
                if (newPassword.value !== confirmPassword.value) {
                    confirmPassword.style.borderColor = '#ff6b6b';
                } else {
                    confirmPassword.style.borderColor = '#66bb6a';
                }
            }
            
            newPassword.addEventListener('input', validatePasswords);
            confirmPassword.addEventListener('input', validatePasswords);
        });
    </script>
</body>
</html>