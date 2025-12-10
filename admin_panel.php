<?php
require_once 'config.php';
require_login();
require_admin();

// Get all reports with user information
$reports_query = "SELECT r.*, u.username, u.full_name FROM reports r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC";
$reports = mysqli_query($conn, $reports_query);

// Get recent activity (last 10 reports)
$recent_reports_query = "SELECT r.*, u.username, u.full_name FROM reports r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC LIMIT 10";
$recent_reports = mysqli_query($conn, $recent_reports_query);

// Get all users count by type
$total_citizens = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE user_type='citizen'"))['count'];
$total_lgu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE user_type='lgu'"))['count'];

// Get statistics
$total_reports = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports"))['count'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports WHERE status='Pending'"))['count'];
$in_progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports WHERE status='In-Progress'"))['count'];
$resolved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports WHERE status='Resolved'"))['count'];
$total_users = $total_citizens;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - BayanWatch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php">🏛️ BayanWatch</a>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="admin_panel.php" class="active">Admin Panel</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="admin-header">
            <h1>Admin Panel</h1>
            <p>Manage all community reports and user accounts</p>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <div class="admin-tabs">
            <button class="tab-btn active" onclick="switchTab('overview')">Overview</button>
            <button class="tab-btn" onclick="switchTab('reports')">Reports</button>
            <button class="tab-btn" onclick="switchTab('accounts')">User Accounts</button>
            <button class="tab-btn" onclick="switchTab('users')">Create LGU Account</button>
            <button class="tab-btn" onclick="switchTab('citizens')">Create Citizen Account</button>
        </div>

        <!-- Overview Tab -->
        <div id="overview-tab" class="tab-content">
            <div class="overview-container">
                <h2>Dashboard Overview</h2>
                
                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3><?php echo $total_reports; ?></h3>
                        <p>Total Reports</p>
                        <div class="stat-subtext">Community reports</div>
                    </div>
                    <div class="stat-card status-pending">
                        <h3><?php echo $pending; ?></h3>
                        <p>Pending</p>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $total_reports > 0 ? round(($pending / $total_reports) * 100) : 0; ?>%"></div>
                        </div>
                    </div>
                    <div class="stat-card status-progress">
                        <h3><?php echo $in_progress; ?></h3>
                        <p>In Progress</p>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $total_reports > 0 ? round(($in_progress / $total_reports) * 100) : 0; ?>%"></div>
                        </div>
                    </div>
                    <div class="stat-card status-resolved">
                        <h3><?php echo $resolved; ?></h3>
                        <p>Resolved</p>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $total_reports > 0 ? round(($resolved / $total_reports) * 100) : 0; ?>%"></div>
                        </div>
                    </div>
                </div>

                <div class="overview-grid">
                    <div class="overview-card">
                        <div class="overview-icon">👥</div>
                        <h3><?php echo $total_citizens; ?></h3>
                        <p>Registered Citizens</p>
                    </div>
                    <div class="overview-card">
                        <div class="overview-icon">🏛️</div>
                        <h3><?php echo $total_lgu; ?></h3>
                        <p>LGU Accounts</p>
                    </div>
                    <div class="overview-card">
                        <div class="overview-icon">✅</div>
                        <h3><?php echo $resolved; ?></h3>
                        <p>Resolved Reports</p>
                    </div>
                    <div class="overview-card">
                        <div class="overview-icon">⏳</div>
                        <h3><?php echo $pending + $in_progress; ?></h3>
                        <p>Active Reports</p>
                    </div>
                </div>

                <div class="recent-activity">
                    <h3>Recent Activity</h3>
                    <div class="activity-list">
                        <?php if (mysqli_num_rows($recent_reports) > 0): ?>
                            <?php while ($report = mysqli_fetch_assoc($recent_reports)): ?>
                                <div class="activity-item">
                                    <div class="activity-left">
                                        <div class="activity-icon">📋</div>
                                    </div>
                                    <div class="activity-middle">
                                        <div class="activity-title"><?php echo htmlspecialchars($report['title']); ?></div>
                                        <div class="activity-details">
                                            by <strong><?php echo htmlspecialchars($report['full_name']); ?></strong> 
                                            in <strong><?php echo htmlspecialchars($report['category']); ?></strong>
                                        </div>
                                    </div>
                                    <div class="activity-right">
                                        <span class="status-badge status-<?php echo strtolower(str_replace('-', '-', $report['status'])); ?>"><?php echo $report['status']; ?></span>
                                        <div class="activity-time"><?php echo date('M d, Y', strtotime($report['created_at'])); ?></div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <p>No reports yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div id="reports-tab" class="tab-content" style="display:none;">
            <div class="dashboard-stats">
                <div class="stat-card">
                    <h3><?php echo $total_reports; ?></h3>
                    <p>Total Reports</p>
                </div>
                <div class="stat-card status-pending">
                    <h3><?php echo $pending; ?></h3>
                    <p>Pending</p>
                </div>
                <div class="stat-card status-progress">
                    <h3><?php echo $in_progress; ?></h3>
                    <p>In Progress</p>
                </div>
                <div class="stat-card status-resolved">
                    <h3><?php echo $resolved; ?></h3>
                    <p>Resolved</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $total_users; ?></h3>
                    <p>Registered Citizens</p>
                </div>
            </div>

            <div class="admin-filters">
                <form method="GET" class="filter-form">
                    <select name="status" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="Pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="In-Progress" <?php echo (isset($_GET['status']) && $_GET['status'] == 'In-Progress') ? 'selected' : ''; ?>>In-Progress</option>
                        <option value="Resolved" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Resolved') ? 'selected' : ''; ?>>Resolved</option>
                    </select>
                    
                    <select name="category" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <option value="Infrastructure" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Infrastructure') ? 'selected' : ''; ?>>Infrastructure</option>
                        <option value="Environment" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Environment') ? 'selected' : ''; ?>>Environment</option>
                        <option value="Public Safety" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Public Safety') ? 'selected' : ''; ?>>Public Safety</option>
                        <option value="Health & Sanitation" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Health & Sanitation') ? 'selected' : ''; ?>>Health & Sanitation</option>
                        <option value="Others" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Others') ? 'selected' : ''; ?>>Others</option>
                    </select>
                    
                    <?php if (isset($_GET['status']) || isset($_GET['category'])): ?>
                        <a href="admin_panel.php" class="btn btn-sm">Clear Filters</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="reports-section">
                <h2>All Reports</h2>
                
                <?php
                // Apply filters
                $filter_query = "SELECT r.*, u.username, u.full_name FROM reports r JOIN users u ON r.user_id = u.id WHERE 1=1";
                
                if (isset($_GET['status']) && !empty($_GET['status'])) {
                    $status = sanitize_input($_GET['status']);
                    $filter_query .= " AND r.status = '$status'";
                }
                
                if (isset($_GET['category']) && !empty($_GET['category'])) {
                    $category = sanitize_input($_GET['category']);
                    $filter_query .= " AND r.category = '$category'";
                }
                
                $filter_query .= " ORDER BY r.created_at DESC";
                $filtered_reports = mysqli_query($conn, $filter_query);
                ?>
                
                <?php if (mysqli_num_rows($filtered_reports) > 0): ?>
                    <div class="reports-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Submitted By</th>
                                    <th>Category</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($report = mysqli_fetch_assoc($filtered_reports)): ?>
                                    <tr>
                                        <td>#<?php echo $report['id']; ?></td>
                                        <td><?php echo htmlspecialchars($report['title']); ?></td>
                                        <td><?php echo htmlspecialchars($report['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($report['category']); ?></td>
                                        <td><?php echo htmlspecialchars($report['location']); ?></td>
                                        <td><span class="status-badge status-<?php echo strtolower($report['status']); ?>"><?php echo $report['status']; ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($report['created_at'])); ?></td>
                                        <td>
                                            <a href="view_report.php?id=<?php echo $report['id']; ?>" class="btn btn-sm">View</a>
                                            <a href="update_status.php?id=<?php echo $report['id']; ?>" class="btn btn-sm btn-primary">Update</a>
                                            <a href="admin_delete.php?id=<?php echo $report['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this report?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <p>No reports found matching the selected filters.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- User Accounts Tab -->
        <div id="accounts-tab" class="tab-content" style="display:none;">
            <div class="reports-section">
                <h2>All Registered Accounts</h2>
                
                <?php
                // Get all users
                $all_users_query = "SELECT id, username, email, full_name, user_type, created_at FROM users ORDER BY created_at DESC";
                $all_users = mysqli_query($conn, $all_users_query);
                
                // Get current active sessions
                $active_sessions = array();
                $session_dir = session_save_path();
                if ($session_dir && is_dir($session_dir)) {
                    $files = glob($session_dir . '/sess_*');
                    foreach ($files as $file) {
                        $content = file_get_contents($file);
                        // Parse session data to get user_id
                        if (preg_match('/user_id\|i:(\d+);/', $content, $matches)) {
                            $active_sessions[] = intval($matches[1]);
                        }
                    }
                }
                ?>
                
                <?php if (mysqli_num_rows($all_users) > 0): ?>
                    <div class="reports-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Account Type</th>
                                    <th>Status</th>
                                    <th>Date Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($user = mysqli_fetch_assoc($all_users)): ?>
                                    <tr>
                                        <td>#<?php echo $user['id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <?php 
                                            $type_badge = '';
                                            if ($user['user_type'] == 'admin') {
                                                $type_badge = '<span style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: white; padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">Admin</span>';
                                            } elseif ($user['user_type'] == 'citizen') {
                                                $type_badge = '<span style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">Citizen</span>';
                                            } elseif ($user['user_type'] == 'lgu') {
                                                $type_badge = '<span style="background: linear-gradient(135deg, #27ae60 0%, #229954 100%); color: white; padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">LGU</span>';
                                            }
                                            echo $type_badge;
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $is_active = in_array($user['id'], $active_sessions);
                                            $status_badge = $is_active 
                                                ? '<span style="background: linear-gradient(135deg, #27ae60 0%, #229954 100%); color: white; padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">🟢 Online</span>'
                                                : '<span style="background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%); color: white; padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">⚪ Offline</span>';
                                            echo $status_badge;
                                            ?>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm">Edit</a>
                                            <?php if ($is_active && $_SESSION['user_id'] != $user['id']): ?>
                                                <a href="force_logout.php?id=<?php echo $user['id']; ?>" class="btn btn-sm" style="background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); color: white;" onclick="return confirm('Force logout this user?')">Logout</a>
                                                <span class="btn btn-sm" style="background-color: #bdc3c7; color: #fff; cursor: not-allowed; opacity: 0.6;" title="User must be offline before deletion">Delete</span>
                                            <?php elseif ($_SESSION['user_id'] == $user['id']): ?>
                                                <span class="btn btn-sm" style="background-color: #bdc3c7; color: #fff; cursor: not-allowed; opacity: 0.6;" title="Cannot delete your own account">Delete</span>
                                            <?php else: ?>
                                                <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this account? This action cannot be undone.')">Delete</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <p>No user accounts found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Create LGU Account Tab -->
        <div id="users-tab" class="tab-content" style="display:none;">
            <div class="form-container" style="margin: 2rem auto;">
                <h2>Create LGU Account</h2>
                
                <?php
                $lgu_error = '';
                $lgu_success = '';
                
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_lgu'])) {
                    $username = sanitize_input($_POST['lgu_username']);
                    $email = sanitize_input($_POST['lgu_email']);
                    $full_name = sanitize_input($_POST['lgu_full_name']);
                    $password = $_POST['lgu_password'];
                    $confirm_password = $_POST['lgu_confirm_password'];
                    
                    // Validation
                    if (empty($username) || empty($email) || empty($full_name) || empty($password) || empty($confirm_password)) {
                        $lgu_error = "Please fill in all fields";
                    } elseif (!preg_match("/^[a-zA-Z\s\.,]+$/", $full_name)) {
                        $lgu_error = "Full name must contain only letters, spaces, periods (.), and commas (,). Special characters and numbers are not allowed.";
                    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $lgu_error = "Invalid email format";
                    } elseif (strlen($password) < 6) {
                        $lgu_error = "Password must be at least 6 characters";
                    } elseif ($password !== $confirm_password) {
                        $lgu_error = "Passwords do not match";
                    } else {
                        // Check if username or email already exists
                        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? OR email = ?");
                        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);
                        
                        if (mysqli_num_rows($result) > 0) {
                            $lgu_error = "Username or email already exists";
                        } else {
                            // Hash password
                            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                            
                            // Insert new LGU user
                            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password, full_name, user_type) VALUES (?, ?, ?, ?, 'lgu')");
                            mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $hashed_password, $full_name);
                            
                            if (mysqli_stmt_execute($stmt)) {
                                $lgu_success = "LGU account created successfully!";
                            } else {
                                $lgu_error = "Failed to create account. Please try again.";
                            }
                        }
                        
                        mysqli_stmt_close($stmt);
                    }
                }
                ?>
                
                <?php if ($lgu_error): ?>
                    <div class="alert alert-error"><?php echo $lgu_error; ?></div>
                <?php endif; ?>
                
                <?php if ($lgu_success): ?>
                    <div class="alert alert-success"><?php echo $lgu_success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" class="form">
                    <input type="hidden" name="create_lgu" value="1">
                    
                    <div class="form-group">
                        <label for="lgu_full_name">Full Name *</label>
                        <input type="text" id="lgu_full_name" name="lgu_full_name" required placeholder="e.g., Barangay Office" pattern="[a-zA-Z\s\.,]+" title="Full name must contain only letters, spaces, periods (.), and commas (,). Special characters and numbers are not allowed." oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,]/g, '')">
                    </div>
                    
                    <div class="form-group">
                        <label for="lgu_username">Username *</label>
                        <input type="text" id="lgu_username" name="lgu_username" required placeholder="Unique username for LGU">
                    </div>
                    
                    <div class="form-group">
                        <label for="lgu_email">Email *</label>
                        <input type="email" id="lgu_email" name="lgu_email" required placeholder="LGU email address">
                    </div>
                    
                    <div class="form-group">
                        <label for="lgu_password">Password *</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="lgu_password" name="lgu_password" required placeholder="Minimum 6 characters">
                            <span class="toggle-password" onclick="togglePassword('lgu_password')">👁️</span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="lgu_confirm_password">Confirm Password *</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="lgu_confirm_password" name="lgu_confirm_password" required placeholder="Confirm password">
                            <span class="toggle-password" onclick="togglePassword('lgu_confirm_password')">👁️</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Create LGU Account</button>
                </form>
            </div>
        </div>

        <!-- Create Citizen Account Tab -->
        <div id="citizens-tab" class="tab-content" style="display:none;">
            <div class="form-container" style="margin: 2rem auto;">
                <h2>Create Citizen Account</h2>
                
                <?php
                $citizen_error = '';
                $citizen_success = '';
                
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_citizen'])) {
                    $username = sanitize_input($_POST['citizen_username']);
                    $email = sanitize_input($_POST['citizen_email']);
                    $full_name = sanitize_input($_POST['citizen_full_name']);
                    $password = $_POST['citizen_password'];
                    $confirm_password = $_POST['citizen_confirm_password'];
                    
                    // Validation
                    if (empty($username) || empty($email) || empty($full_name) || empty($password) || empty($confirm_password)) {
                        $citizen_error = "Please fill in all fields";
                    } elseif (!preg_match("/^[a-zA-Z\s\.,]+$/", $full_name)) {
                        $citizen_error = "Full name must contain only letters, spaces, periods (.), and commas (,). Special characters and numbers are not allowed.";
                    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $citizen_error = "Invalid email format";
                    } elseif (strlen($password) < 6) {
                        $citizen_error = "Password must be at least 6 characters";
                    } elseif ($password !== $confirm_password) {
                        $citizen_error = "Passwords do not match";
                    } else {
                        // Check if username or email already exists
                        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? OR email = ?");
                        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);
                        
                        if (mysqli_num_rows($result) > 0) {
                            $citizen_error = "Username or email already exists";
                        } else {
                            // Hash password
                            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                            
                            // Insert new citizen user
                            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password, full_name, user_type) VALUES (?, ?, ?, ?, 'citizen')");
                            mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $hashed_password, $full_name);
                            
                            if (mysqli_stmt_execute($stmt)) {
                                $citizen_success = "Citizen account created successfully!";
                            } else {
                                $citizen_error = "Failed to create account. Please try again.";
                            }
                        }
                        
                        mysqli_stmt_close($stmt);
                    }
                }
                ?>
                
                <?php if ($citizen_error): ?>
                    <div class="alert alert-error"><?php echo $citizen_error; ?></div>
                <?php endif; ?>
                
                <?php if ($citizen_success): ?>
                    <div class="alert alert-success"><?php echo $citizen_success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" class="form">
                    <input type="hidden" name="create_citizen" value="1">
                    
                    <div class="form-group">
                        <label for="citizen_full_name">Full Name *</label>
                        <input type="text" id="citizen_full_name" name="citizen_full_name" required placeholder="Citizen's full name" pattern="[a-zA-Z\s\.,]+" title="Full name must contain only letters, spaces, periods (.), and commas (,). Special characters and numbers are not allowed." oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,]/g, '')">
                    </div>
                    
                    <div class="form-group">
                        <label for="citizen_username">Username *</label>
                        <input type="text" id="citizen_username" name="citizen_username" required placeholder="Unique username">
                    </div>
                    
                    <div class="form-group">
                        <label for="citizen_email">Email *</label>
                        <input type="email" id="citizen_email" name="citizen_email" required placeholder="Citizen email address">
                    </div>
                    
                    <div class="form-group">
                        <label for="citizen_password">Password *</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="citizen_password" name="citizen_password" required placeholder="Minimum 6 characters">
                            <span class="toggle-password" onclick="togglePassword('citizen_password')">👁️</span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="citizen_confirm_password">Confirm Password *</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="citizen_confirm_password" name="citizen_confirm_password" required placeholder="Confirm password">
                            <span class="toggle-password" onclick="togglePassword('citizen_confirm_password')">👁️</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Create Citizen Account</button>
                </form>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 BayanWatch. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function togglePassword(inputId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = passwordInput.parentElement.querySelector('.toggle-password');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleIcon.textContent = '👁️';
            }
        }
        
        function switchTab(tabName) {
            // Hide all tabs
            document.getElementById('overview-tab').style.display = 'none';
            document.getElementById('reports-tab').style.display = 'none';
            document.getElementById('accounts-tab').style.display = 'none';
            document.getElementById('users-tab').style.display = 'none';
            document.getElementById('citizens-tab').style.display = 'none';
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab and mark button as active
            document.getElementById(tabName + '-tab').style.display = 'block';
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
