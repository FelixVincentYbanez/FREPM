<?php
require_once 'config.php';
require_login();

$error = '';
$success = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = sanitize_input($_POST['title']);
    $category = sanitize_input($_POST['category']);
    $location = sanitize_input($_POST['location']);
    $description = sanitize_input($_POST['description']);
    $user_id = $_SESSION['user_id'];
    
    // Validation
    if (empty($title) || empty($category) || empty($location) || empty($description)) {
        $error = "Please fill in all required fields";
    } else {
        // Handle image upload
        $photo = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $photo = upload_image($_FILES['photo']);
            if ($photo === false) {
                $error = "Failed to upload image. Please ensure it's a valid image file (JPG, PNG, GIF) under 5MB.";
            }
        }
        
        if (empty($error)) {
            // Insert report into database
            $stmt = mysqli_prepare($conn, "INSERT INTO reports (user_id, title, category, location, description, photo, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
            mysqli_stmt_bind_param($stmt, "isssss", $user_id, $title, $category, $location, $description, $photo);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Report submitted successfully!";
                // Redirect to dashboard after 2 seconds
                header("refresh:2;url=dashboard.php");
            } else {
                $error = "Failed to submit report. Please try again.";
            }
            
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Report - BayanWatch</title>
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
        <div class="form-container">
            <h2>Submit New Report</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data" class="form">
                <div class="form-group">
                    <label for="title">Report Title *</label>
                    <input type="text" id="title" name="title" required placeholder="Brief description of the issue">
                </div>
                
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        <option value="">Select a category</option>
                        <option value="Infrastructure">Infrastructure</option>
                        <option value="Environment">Environment</option>
                        <option value="Public Safety">Public Safety</option>
                        <option value="Health & Sanitation">Health & Sanitation</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location" required placeholder="Street, barangay, or landmark">
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" rows="5" required placeholder="Provide detailed information about the issue"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="photo">Upload Photo (Optional)</label>
                    <input type="file" id="photo" name="photo" accept="image/*">
                    <small>Supported formats: JPG, PNG, GIF. Max size: 5MB</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Submit Report</button>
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
