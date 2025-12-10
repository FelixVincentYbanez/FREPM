<?php
require_once 'config.php';
require_login();
require_admin();

// Check if report ID is provided
if (!isset($_GET['id'])) {
    header("Location: admin_panel.php");
    exit();
}

$report_id = intval($_GET['id']);

// Get report details
$stmt = mysqli_prepare($conn, "SELECT * FROM reports WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $report_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$report = mysqli_fetch_assoc($result);

if (!$report) {
    header("Location: admin_panel.php");
    exit();
}

$error = '';
$success = '';

// Handle status update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_status = sanitize_input($_POST['status']);
    
    if (in_array($new_status, ['Pending', 'In-Progress', 'Resolved'])) {
        $stmt = mysqli_prepare($conn, "UPDATE reports SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $new_status, $report_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Status updated successfully!";
            header("refresh:2;url=admin_panel.php");
        } else {
            $error = "Failed to update status.";
        }
        
        mysqli_stmt_close($stmt);
    } else {
        $error = "Invalid status selected.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status - BayanWatch</title>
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
                <li><a href="admin_panel.php">Admin Panel</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <h2>Update Report Status</h2>
            
            <div class="report-summary">
                <h3>Report #<?php echo $report['id']; ?></h3>
                <p><strong>Title:</strong> <?php echo htmlspecialchars($report['title']); ?></p>
                <p><strong>Current Status:</strong> <span class="status-badge status-<?php echo strtolower($report['status']); ?>"><?php echo $report['status']; ?></span></p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" class="form">
                <div class="form-group">
                    <label for="status">New Status *</label>
                    <select id="status" name="status" required>
                        <option value="Pending" <?php echo $report['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="In-Progress" <?php echo $report['status'] == 'In-Progress' ? 'selected' : ''; ?>>In-Progress</option>
                        <option value="Resolved" <?php echo $report['status'] == 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                    </select>
                </div>
                
                <div class="status-descriptions">
                    <p><strong>Pending:</strong> Report has been received and is awaiting review</p>
                    <p><strong>In-Progress:</strong> Report is being actively addressed</p>
                    <p><strong>Resolved:</strong> Issue has been fixed or resolved</p>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Status</button>
                    <a href="admin_panel.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 BayanWatch. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
