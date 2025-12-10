<?php
require_once 'config.php';
require_login();

// Check if user is LGU or Admin
if (!is_lgu() && !is_admin()) {
    header("Location: dashboard.php");
    exit();
}

// Check if report ID is provided
if (!isset($_GET['id'])) {
    header("Location: lgu_dashboard.php");
    exit();
}

$report_id = intval($_GET['id']);

// Get report details
$stmt = mysqli_prepare($conn, "SELECT r.*, u.username, u.full_name FROM reports r 
                              JOIN users u ON r.user_id = u.id 
                              WHERE r.id = ?");
mysqli_stmt_bind_param($stmt, "i", $report_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$report = mysqli_fetch_assoc($result);

if (!$report) {
    header("Location: lgu_dashboard.php");
    exit();
}

$error = '';
$success = '';
$user_id = $_SESSION['user_id'];

// Handle status update and remarks
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_status = sanitize_input($_POST['status']);
    $lgu_remarks = sanitize_input($_POST['lgu_remarks']);
    
    if (in_array($new_status, ['Pending', 'In-Progress', 'Resolved'])) {
        $stmt = mysqli_prepare($conn, "UPDATE reports SET status = ?, lgu_id = ?, lgu_remarks = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sisi", $new_status, $user_id, $lgu_remarks, $report_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Report updated successfully!";
            header("refresh:2;url=lgu_dashboard.php");
        } else {
            $error = "Failed to update report.";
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
    <title>Respond to Report - BayanWatch</title>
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
                <li><a href="lgu_dashboard.php">LGU Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <h2>Respond to Report</h2>
            
            <div class="report-summary">
                <h3>Report #<?php echo $report['id']; ?></h3>
                <p><strong>Title:</strong> <?php echo htmlspecialchars($report['title']); ?></p>
                <p><strong>Reported By:</strong> <?php echo htmlspecialchars($report['full_name']); ?></p>
                <p><strong>Category:</strong> <?php echo htmlspecialchars($report['category']); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($report['location']); ?></p>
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
                    <label for="status">Update Status *</label>
                    <select id="status" name="status" required>
                        <option value="Pending" <?php echo $report['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="In-Progress" <?php echo $report['status'] == 'In-Progress' ? 'selected' : ''; ?>>In-Progress</option>
                        <option value="Resolved" <?php echo $report['status'] == 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="lgu_remarks">LGU Remarks / Update (Optional)</label>
                    <textarea id="lgu_remarks" name="lgu_remarks" rows="4" placeholder="Add your response or update for the citizen..."></textarea>
                </div>
                
                <div class="status-descriptions">
                    <p><strong>Pending:</strong> Report received, awaiting review</p>
                    <p><strong>In-Progress:</strong> We are actively working on this issue</p>
                    <p><strong>Resolved:</strong> Issue has been fixed or addressed</p>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Send Response</button>
                    <a href="lgu_dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
            
            <div class="report-details" style="margin-top: 2rem;">
                <h3>Full Report Details</h3>
                <div class="report-info">
                    <div class="info-row">
                        <strong>Description:</strong>
                        <p><?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
                    </div>
                    
                    <?php if ($report['photo']): ?>
                        <div class="info-row">
                            <strong>Attached Photo:</strong><br>
                            <img src="uploads/<?php echo htmlspecialchars($report['photo']); ?>" alt="Report Photo" style="max-width: 400px; margin-top: 0.5rem;">
                        </div>
                    <?php endif; ?>
                </div>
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
