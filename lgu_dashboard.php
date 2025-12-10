<?php
require_once 'config.php';
require_login();

// Check if user is LGU or Admin
if (!is_lgu() && !is_admin()) {
    header("Location: dashboard.php");
    exit();
}

// Get all pending and in-progress reports
$reports_query = "SELECT r.*, u.username, u.full_name FROM reports r 
                  JOIN users u ON r.user_id = u.id 
                  WHERE r.status IN ('Pending', 'In-Progress') 
                  ORDER BY r.created_at DESC";
$reports = mysqli_query($conn, $reports_query);

// Get statistics
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports WHERE status='Pending'"))['count'];
$in_progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports WHERE status='In-Progress'"))['count'];
$resolved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports WHERE status='Resolved'"))['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LGU Dashboard - BayanWatch</title>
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
                <li><a href="lgu_dashboard.php" class="active">LGU Dashboard</a></li>
                <?php if (is_admin()): ?>
                    <li><a href="admin_panel.php">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="admin-header">
            <h1>LGU Dashboard</h1>
            <p>Manage and respond to community reports</p>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card status-pending">
                <h3><?php echo $pending; ?></h3>
                <p>Pending Reports</p>
            </div>
            <div class="stat-card status-progress">
                <h3><?php echo $in_progress; ?></h3>
                <p>In Progress</p>
            </div>
            <div class="stat-card status-resolved">
                <h3><?php echo $resolved; ?></h3>
                <p>Resolved</p>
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
                    <a href="lgu_dashboard.php" class="btn btn-sm">Clear Filters</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="reports-section">
            <h2>Community Reports</h2>
            
            <?php
            // Apply filters
            $filter_query = "SELECT r.*, u.username, u.full_name FROM reports r 
                            JOIN users u ON r.user_id = u.id 
                            WHERE r.status IN ('Pending', 'In-Progress')";
            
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
                                <th>Reported By</th>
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
                                        <a href="lgu_respond.php?id=<?php echo $report['id']; ?>" class="btn btn-sm btn-primary">Respond</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>No pending or in-progress reports at this time.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 BayanWatch. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
