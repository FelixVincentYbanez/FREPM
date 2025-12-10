<?php
require_once 'config.php';
require_login();

// Get user's reports
$user_id = $_SESSION['user_id'];
$stmt = mysqli_prepare($conn, "SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$reports = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BayanWatch</title>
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
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <?php if (is_admin()): ?>
                    <li><a href="admin_panel.php">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
            <?php if (!is_admin()): ?>
                <a href="form_submit.php" class="btn btn-primary">Submit New Report</a>
            <?php endif; ?>
        </div>

        <div class="dashboard-stats">
            <?php
            $total = mysqli_num_rows($reports);
            mysqli_data_seek($reports, 0);
            $pending = 0;
            $in_progress = 0;
            $resolved = 0;
            $categories_count = array();
            
            while ($row = mysqli_fetch_assoc($reports)) {
                if ($row['status'] == 'Pending') $pending++;
                if ($row['status'] == 'In-Progress') $in_progress++;
                if ($row['status'] == 'Resolved') $resolved++;
                
                // Count by category
                $cat = $row['category'];
                if (!isset($categories_count[$cat])) {
                    $categories_count[$cat] = 0;
                }
                $categories_count[$cat]++;
            }
            mysqli_data_seek($reports, 0);
            
            // Calculate percentages
            $pending_pct = $total > 0 ? round(($pending / $total) * 100) : 0;
            $progress_pct = $total > 0 ? round(($in_progress / $total) * 100) : 0;
            $resolved_pct = $total > 0 ? round(($resolved / $total) * 100) : 0;
            ?>
            <div class="stat-card">
                <h3><?php echo $total; ?></h3>
                <p>Total Reports</p>
                <div class="stat-subtext">Submitted by you</div>
            </div>
            <div class="stat-card status-pending">
                <h3><?php echo $pending; ?></h3>
                <p>Pending</p>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $pending_pct; ?>%"></div>
                </div>
                <div class="progress-text"><?php echo $pending_pct; ?>%</div>
            </div>
            <div class="stat-card status-progress">
                <h3><?php echo $in_progress; ?></h3>
                <p>In Progress</p>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $progress_pct; ?>%"></div>
                </div>
                <div class="progress-text"><?php echo $progress_pct; ?>%</div>
            </div>
            <div class="stat-card status-resolved">
                <h3><?php echo $resolved; ?></h3>
                <p>Resolved</p>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $resolved_pct; ?>%"></div>
                </div>
                <div class="progress-text"><?php echo $resolved_pct; ?>%</div>
            </div>
        </div>

        <!-- Category Statistics -->
        <?php if (!empty($categories_count)): ?>
        <div class="category-stats">
            <h3>Reports by Category</h3>
            <div class="category-grid">
                <?php 
                arsort($categories_count);
                foreach ($categories_count as $category => $count): 
                    $percentage = round(($count / $total) * 100);
                ?>
                    <div class="category-card">
                        <div class="category-name"><?php echo htmlspecialchars($category); ?></div>
                        <div class="category-count"><?php echo $count; ?> report<?php echo $count != 1 ? 's' : ''; ?></div>
                        <div class="category-bar">
                            <div class="category-fill" style="width: <?php echo $percentage; ?>%"></div>
                        </div>
                        <div class="category-pct"><?php echo $percentage; ?>%</div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="reports-section">
            <h2>Your Reports</h2>
            
            <?php if (mysqli_num_rows($reports) > 0): ?>
                <div class="reports-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($report = mysqli_fetch_assoc($reports)): ?>
                                <tr>
                                    <td><?php echo $report['id']; ?></td>
                                    <td><?php echo htmlspecialchars($report['title']); ?></td>
                                    <td><?php echo htmlspecialchars($report['category']); ?></td>
                                    <td><?php echo htmlspecialchars($report['location']); ?></td>
                                    <td><span class="status-badge status-<?php echo strtolower($report['status']); ?>"><?php echo $report['status']; ?></span></td>
                                    <td><?php echo date('M d, Y', strtotime($report['created_at'])); ?></td>
                                    <td>
                                        <a href="view_report.php?id=<?php echo $report['id']; ?>" class="btn btn-sm">View</a>
                                        <?php if ($report['status'] == 'Pending'): ?>
                                            <a href="edit_report.php?id=<?php echo $report['id']; ?>" class="btn btn-sm">Edit</a>
                                            <a href="delete_report.php?id=<?php echo $report['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this report?')">Delete</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>Recent activity should be visible here, and you should be able to view all the activities.</p>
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
