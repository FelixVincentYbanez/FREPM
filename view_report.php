<?php
require_once 'config.php';
require_login();

// Check if report ID is provided
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$report_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Get report details (ensure user owns this report or is admin)
if (is_admin()) {
    $stmt = mysqli_prepare($conn, "SELECT r.*, u.username, u.full_name FROM reports r JOIN users u ON r.user_id = u.id WHERE r.id = ?");
    mysqli_stmt_bind_param($stmt, "i", $report_id);
} else {
    $stmt = mysqli_prepare($conn, "SELECT r.*, u.username, u.full_name FROM reports r JOIN users u ON r.user_id = u.id WHERE r.id = ? AND r.user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $report_id, $user_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$report = mysqli_fetch_assoc($result);

if (!$report) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Report - BayanWatch</title>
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <?php if (is_admin()): ?>
                    <li><a href="admin_panel.php">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="report-detail">
            <div class="report-header">
                <h1><?php echo htmlspecialchars($report['title']); ?></h1>
                <span class="status-badge status-<?php echo strtolower($report['status']); ?>">
                    <?php echo $report['status']; ?>
                </span>
            </div>

            <div class="report-info">
                <div class="info-row">
                    <strong>Report ID:</strong> #<?php echo $report['id']; ?>
                </div>
                <div class="info-row">
                    <strong>Submitted by:</strong> <?php echo htmlspecialchars($report['full_name']); ?>
                </div>
                <div class="info-row">
                    <strong>Category:</strong> <?php echo htmlspecialchars($report['category']); ?>
                </div>
                <div class="info-row">
                    <strong>Location:</strong> <?php echo htmlspecialchars($report['location']); ?>
                </div>
                <div class="info-row">
                    <strong>Date Submitted:</strong> <?php echo format_date($report['created_at']); ?>
                </div>
                <div class="info-row">
                    <strong>Last Updated:</strong> <?php echo format_date($report['updated_at']); ?>
                </div>
            </div>

            <div class="report-description">
                <h3>Description</h3>
                <p><?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
            </div>

            <?php if ($report['photo']): ?>
                <div class="report-photo">
                    <h3>Attached Photo</h3>
                    <img src="uploads/<?php echo htmlspecialchars($report['photo']); ?>" alt="Report Photo">
                </div>
            <?php endif; ?>

            <div class="report-actions">
                <a href="<?php echo is_admin() ? 'admin_panel.php' : 'dashboard.php'; ?>" class="btn btn-secondary">Back</a>
                <?php if (is_admin()): ?>
                    <a href="update_status.php?id=<?php echo $report['id']; ?>" class="btn btn-primary">Update Status</a>
                <?php elseif ($report['status'] == 'Pending'): ?>
                    <a href="edit_report.php?id=<?php echo $report['id']; ?>" class="btn btn-primary">Edit Report</a>
                    <a href="delete_report.php?id=<?php echo $report['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this report?')">Delete Report</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 BayanWatch. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
