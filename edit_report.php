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

// Verify the report belongs to the user and is still pending
$stmt = mysqli_prepare($conn, "SELECT * FROM reports WHERE id = ? AND user_id = ? AND status = 'Pending'");
mysqli_stmt_bind_param($stmt, "ii", $report_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$report = mysqli_fetch_assoc($result);

if (!$report) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = sanitize_input($_POST['title']);
    $category = sanitize_input($_POST['category']);
    $location = sanitize_input($_POST['location']);
    $description = sanitize_input($_POST['description']);
    
    if (empty($title) || empty($category) || empty($location) || empty($description)) {
        $error = "Please fill in all required fields";
    } else {
        // Handle new image upload
        $photo = $report['photo'];
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $new_photo = upload_image($_FILES['photo']);
            if ($new_photo !== false) {
                // Delete old photo if exists
                if ($photo && file_exists("uploads/" . $photo)) {
                    unlink("uploads/" . $photo);
                }
                $photo = $new_photo;
            }
        }
        
        // Update report
        $stmt = mysqli_prepare($conn, "UPDATE reports SET title = ?, category = ?, location = ?, description = ?, photo = ? WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "sssssii", $title, $category, $location, $description, $photo, $report_id, $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Report updated successfully!";
            header("refresh:2;url=dashboard.php");
        } else {
            $error = "Failed to update report. Please try again.";
        }
        
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Report - BayanWatch</title>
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
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <h2>Edit Report</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data" class="form">
                <div class="form-group">
                    <label for="title">Report Title *</label>
                    <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($report['title']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        <option value="Infrastructure" <?php echo $report['category'] == 'Infrastructure' ? 'selected' : ''; ?>>Infrastructure</option>
                        <option value="Environment" <?php echo $report['category'] == 'Environment' ? 'selected' : ''; ?>>Environment</option>
                        <option value="Public Safety" <?php echo $report['category'] == 'Public Safety' ? 'selected' : ''; ?>>Public Safety</option>
                        <option value="Health & Sanitation" <?php echo $report['category'] == 'Health & Sanitation' ? 'selected' : ''; ?>>Health & Sanitation</option>
                        <option value="Others" <?php echo $report['category'] == 'Others' ? 'selected' : ''; ?>>Others</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location" required value="<?php echo htmlspecialchars($report['location']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($report['description']); ?></textarea>
                </div>
                
                <?php if ($report['photo']): ?>
                    <div class="current-photo">
                        <label>Current Photo:</label>
                        <img src="uploads/<?php echo htmlspecialchars($report['photo']); ?>" alt="Current Photo" style="max-width: 300px;">
                    </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="photo">Upload New Photo (Optional)</label>
                    <input type="file" id="photo" name="photo" accept="image/*">
                    <small>Leave empty to keep current photo</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Report</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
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
