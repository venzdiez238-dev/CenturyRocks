<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require '../Project/dbcon.php';

// === ACCESS CONTROL - ALLOW MANAGER & OWNER ===
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Project/index.php");
    exit();
}

$user_role = $_SESSION['role'] ?? 'Staff';
$allowed_roles = ['Owner', 'Manager'];
if (!in_array($user_role, $allowed_roles)) {
    $_SESSION['error'] = "Access denied! Staff management is restricted to owners and managers only.";
    header("Location: access_denied.php");
    exit();
}
// === END ACCESS CONTROL ===

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_staff') {
        $full_name = trim($_POST['full_name']);
        $address = trim($_POST['address']);
        $position = $_POST['position'];
        $daily_salary = floatval($_POST['daily_salary']);
        
        if (empty($full_name) || empty($address) || empty($position) || $daily_salary <= 0) {
            $_SESSION['error'] = "Please fill all fields with valid data!";
        } else {
            $staff_code = 'STF' . str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT);
            $stmt = $conn->prepare("INSERT INTO staff (staff_code, full_name, address, position, daily_salary, hire_date) VALUES (?, ?, ?, ?, ?, CURDATE())");
            $stmt->bind_param("ssssd", $staff_code, $full_name, $address, $position, $daily_salary);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Staff member added successfully!";
            } else {
                $_SESSION['error'] = "Error adding staff member: " . $conn->error;
            }
        }
        
    } elseif ($action === 'mark_attendance') {
        $staff_id = intval($_POST['staff_id']);
        $hours_worked = floatval($_POST['hours_worked']);
        $overtime_hours = floatval($_POST['overtime_hours']);
        
        if ($hours_worked <= 0 || $overtime_hours < 0) {
            $_SESSION['error'] = "Please enter valid hours!";
        } else {
            $staff_query = $conn->query("SELECT daily_salary FROM staff WHERE id = $staff_id");
            if ($staff_query->num_rows === 0) {
                $_SESSION['error'] = "Staff member not found!";
            } else {
                $staff = $staff_query->fetch_assoc();
                $overtime_rate = $staff['daily_salary'] / 8 * 1.5;
                $daily_earnings = ($staff['daily_salary'] / 8 * $hours_worked) + ($overtime_rate * $overtime_hours);
                
                $stmt = $conn->prepare("INSERT INTO staff_attendance (staff_id, work_date, hours_worked, overtime_hours, daily_earnings) VALUES (?, CURDATE(), ?, ?, ?) ON DUPLICATE KEY UPDATE hours_worked = ?, overtime_hours = ?, daily_earnings = ?");
                $stmt->bind_param("idddddd", $staff_id, $hours_worked, $overtime_hours, $daily_earnings, $hours_worked, $overtime_hours, $daily_earnings);
                
                if ($stmt->execute()) {
                    $_SESSION['success'] = "Attendance marked successfully!";
                } else {
                    $_SESSION['error'] = "Error marking attendance: " . $conn->error;
                }
            }
        }
        
    } elseif ($action === 'delete_staff') {
        $staff_id = intval($_POST['staff_id']);
        
        $check_query = $conn->query("SELECT id FROM staff WHERE id = $staff_id");
        if ($check_query->num_rows === 0) {
            $_SESSION['error'] = "Staff member not found!";
        } else {
            $stmt = $conn->prepare("DELETE FROM staff WHERE id = ?");
            $stmt->bind_param("i", $staff_id);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Staff member deleted successfully!";
            } else {
                $_SESSION['error'] = "Error deleting staff member: " . $conn->error;
            }
        }
    }
    
    // Redirect to avoid form resubmission
    header("Location: Staff.php");
    exit();
}

// Fetch staff data for display
$staff_query = $conn->query("SELECT * FROM staff ORDER BY hire_date DESC");
$staff_members = $staff_query->fetch_all(MYSQLI_ASSOC);

// Fetch attendance data
$attendance_query = $conn->query("
    SELECT sa.*, s.full_name 
    FROM staff_attendance sa 
    JOIN staff s ON sa.staff_id = s.id 
    ORDER BY sa.work_date DESC 
    LIMIT 50
");
$attendance_records = $attendance_query->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Century Rocks Restaurant | Staff Management</title>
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
        .btn-danger {
            background: #dc3545;
            border: none;
            padding: 12px 24px;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            border-radius: 6px;
            transition: 0.3s;
        }
        .btn-danger:hover {
            background: #e74c3c;
        }
        input, select, textarea {
            padding: 12px 15px;
            border-radius: 6px;
            border: none;
            background: #0a0a0a;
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
        .stats-card {
            background: rgba(212, 175, 55, 0.1);
            padding: 20px;
            border-radius: 10px;
            border: 1px solid rgba(212, 175, 55, 0.3);
            margin-bottom: 30px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .stat-item {
            text-align: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #d4af37;
            display: block;
        }
        .stat-label {
            color: #bbb;
            font-size: 0.9rem;
            margin-top: 5px;
        }
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        th {
            background: rgba(212, 175, 55, 0.2);
            color: #d4af37;
            font-weight: bold;
        }
        tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        .badge {
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .badge-warning {
            background: rgba(212, 175, 55, 0.2);
            color: #d4af37;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #bbb;
        }
        .empty-state::before {
            content: '👥';
            font-size: 3rem;
            display: block;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        @media (max-width: 1200px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .btn-gold, .btn-blue, .btn-danger {
                width: 100%;
            }
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
        }
    </style>
</head>
<body>
    <?php include '../Project/sidebar.php'; ?>

    <div class="main-content">
        <h1>👥 Staff Management</h1>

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

        <!-- Statistics Overview -->
        <div class="stats-card">
            <h3 style="color: #d4af37; margin-top: 0;">📊 Staff Overview</h3>
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number"><?php echo count($staff_members); ?></span>
                    <span class="stat-label">Total Staff</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php 
                        $chefs = array_filter($staff_members, function($staff) {
                            return stripos($staff['position'], 'chef') !== false;
                        });
                        echo count($chefs);
                    ?></span>
                    <span class="stat-label">Chefs</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php 
                        $servers = array_filter($staff_members, function($staff) {
                            return stripos($staff['position'], 'server') !== false || stripos($staff['position'], 'waiter') !== false;
                        });
                        echo count($servers);
                    ?></span>
                    <span class="stat-label">Servers</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php 
                        $others = count($staff_members) - (count($chefs) + count($servers));
                        echo $others > 0 ? $others : 0;
                    ?></span>
                    <span class="stat-label">Other Roles</span>
                </div>
            </div>
        </div>

        <!-- Add Staff Form -->
        <div class="card">
            <div class="form-section">
                <h3>➕ Add New Staff Member</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_staff">
                    
                    <div class="form-grid">
                        <div>
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" required placeholder="Enter full name">
                        </div>
                        <div>
                            <label for="position">Position *</label>
                            <select id="position" name="position" required>
                                <option value="">Select Position</option>
                                <option value="Head Chef">Head Chef</option>
                                <option value="Sous Chef">Sous Chef</option>
                                <option value="Line Cook">Line Cook</option>
                                <option value="Server">Server</option>
                                <option value="Bartender">Bartender</option>
                                <option value="Host">Host</option>
                                <option value="Manager">Manager</option>
                                <option value="Cleaner">Cleaner</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div>
                            <label for="address">Address *</label>
                            <textarea id="address" name="address" rows="2" required placeholder="Enter complete address"></textarea>
                        </div>
                        <div>
                            <label for="daily_salary">Daily Salary (₱) *</label>
                            <input type="number" id="daily_salary" name="daily_salary" step="0.01" min="0" required placeholder="0.00">
                        </div>
                    </div>

                    <button type="submit" class="btn-gold">➕ Add Staff Member</button>
                </form>
            </div>
        </div>

        <!-- Staff List -->
        <div class="card">
            <div class="form-section">
                <h3>📋 Staff Members (<?php echo count($staff_members); ?>)</h3>
                
                <?php if (empty($staff_members)): ?>
                    <div class="empty-state">
                        No staff members found. Add your first staff member above.
                    </div>
                <?php else: ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Staff Code</th>
                                    <th>Name</th>
                                    <th>Position</th>
                                    <th>Daily Salary</th>
                                    <th>Hire Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($staff_members as $staff): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($staff['staff_code']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($staff['full_name']); ?></td>
                                        <td>
                                            <span class="badge badge-warning"><?php echo htmlspecialchars($staff['position']); ?></span>
                                        </td>
                                        <td>₱<?php echo number_format($staff['daily_salary'], 2); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($staff['hire_date'])); ?></td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="delete_staff">
                                                <input type="hidden" name="staff_id" value="<?php echo $staff['id']; ?>">
                                                <button type="submit" class="btn-danger" onclick="return confirm('Are you sure you want to delete <?php echo htmlspecialchars($staff['full_name']); ?>?')">🗑️ Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Mark Attendance -->
        <div class="card">
            <div class="form-section">
                <h3>⏰ Mark Attendance</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="mark_attendance">
                    
                    <div class="form-grid">
                        <div>
                            <label for="staff_id">Staff Member *</label>
                            <select id="staff_id" name="staff_id" required>
                                <option value="">Select Staff Member</option>
                                <?php foreach ($staff_members as $staff): ?>
                                    <option value="<?php echo $staff['id']; ?>">
                                        <?php echo htmlspecialchars($staff['full_name'] . ' - ' . $staff['position']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="hours_worked">Hours Worked *</label>
                            <input type="number" id="hours_worked" name="hours_worked" step="0.5" min="0" max="24" required placeholder="8.0">
                        </div>
                    </div>

                    <div>
                        <label for="overtime_hours">Overtime Hours</label>
                        <input type="number" id="overtime_hours" name="overtime_hours" step="0.5" min="0" value="0" placeholder="0.0">
                    </div>

                    <button type="submit" class="btn-blue">⏰ Mark Attendance</button>
                </form>
            </div>
        </div>

        <!-- Recent Attendance -->
        <?php if (!empty($attendance_records)): ?>
            <div class="card">
                <div class="form-section">
                    <h3>📊 Recent Attendance Records</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Staff Name</th>
                                    <th>Date</th>
                                    <th>Hours</th>
                                    <th>Overtime</th>
                                    <th>Earnings</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($attendance_records as $record): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($record['full_name']); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($record['work_date'])); ?></td>
                                        <td><?php echo $record['hours_worked']; ?> hrs</td>
                                        <td><?php echo $record['overtime_hours']; ?> hrs</td>
                                        <td><strong>₱<?php echo number_format($record['daily_earnings'], 2); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Staff Management Tips -->
        <div class="card">
            <div class="form-section">
                <h3>💡 Staff Management Tips</h3>
                <div style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 8px;">
                    <h4 style="color: #d4af37; margin-top: 0;">Best Practices:</h4>
                    <ul style="color: #bbb; line-height: 1.6;">
                        <li>Keep staff information updated regularly</li>
                        <li>Mark attendance daily for accurate payroll</li>
                        <li>Review attendance records weekly</li>
                        <li>Update staff positions as they grow</li>
                        <li>Maintain accurate salary records</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form validation and enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Real-time salary formatting
            const salaryInput = document.getElementById('daily_salary');
            if (salaryInput) {
                salaryInput.addEventListener('blur', function() {
                    if (this.value) {
                        this.value = parseFloat(this.value).toFixed(2);
                    }
                });
            }

            // Password confirmation validation for attendance forms
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const requiredFields = this.querySelectorAll('[required]');
                    let valid = true;
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            valid = false;
                            field.style.border = '2px solid #ff6b6b';
                            field.style.background = 'rgba(255, 107, 107, 0.1)';
                        } else {
                            field.style.border = '';
                            field.style.background = '';
                        }
                    });
                    
                    if (!valid) {
                        e.preventDefault();
                        // Show error message
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'error-message';
                        errorDiv.textContent = 'Please fill all required fields marked with *';
                        this.parentNode.insertBefore(errorDiv, this);
                        
                        setTimeout(() => {
                            errorDiv.remove();
                        }, 5000);
                    }
                });
            });

            // Add input validation styling
            const inputs = document.querySelectorAll('input[required], select[required], textarea[required]');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.trim()) {
                        this.style.border = '2px solid #66bb6a';
                        this.style.background = 'rgba(102, 187, 106, 0.1)';
                    } else {
                        this.style.border = '';
                        this.style.background = '';
                    }
                });
            });
        });
    </script>
</body>
</html>