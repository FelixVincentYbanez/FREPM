<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - BayanWatch</title>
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
                <li><a href="about.php" class="active">About</a></li>
                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <li><a href="admin_panel.php">Admin Panel</a></li>
                    <?php elseif (is_lgu()): ?>
                        <li><a href="lgu_dashboard.php">LGU Dashboard</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="content-section">
            <h1>About BayanWatch</h1>
            
            <div class="about-content">
                <h2>Our Mission</h2>
                <p>BayanWatch is a community-driven platform that empowers citizens to report local issues and work together with their Local Government Unit (LGU) to create positive change in their barangay.</p>
                
                <h2>What We Do</h2>
                <p>We provide a simple, efficient way for residents to:</p>
                <ul>
                    <li>Report infrastructure problems (damaged roads, broken streetlights, etc.)</li>
                    <li>Report environmental concerns (illegal dumping, pollution, etc.)</li>
                    <li>Report public safety issues</li>
                    <li>Track the status of their reports in real-time</li>
                    <li>Communicate with local government officials</li>
                </ul>
                
                <h2>How It Works</h2>
                <div class="steps">
                    <div class="step">
                        <h3>Step 1: Create an Account</h3>
                        <p>Register for free to start submitting reports</p>
                    </div>
                    <div class="step">
                        <h3>Step 2: Submit a Report</h3>
                        <p>Describe the issue, add a photo, and provide location details</p>
                    </div>
                    <div class="step">
                        <h3>Step 3: Track Progress</h3>
                        <p>Monitor your report status: Pending → In-Progress → Resolved</p>
                    </div>
                    <div class="step">
                        <h3>Step 4: See Results</h3>
                        <p>Watch as your concerns are addressed by the LGU</p>
                    </div>
                </div>
                
                <h2>Report Categories</h2>
                <ul>
                    <li><strong>Infrastructure:</strong> Roads, bridges, public facilities</li>
                    <li><strong>Environment:</strong> Waste management, pollution, flooding</li>
                    <li><strong>Public Safety:</strong> Street lighting, traffic hazards</li>
                    <li><strong>Health & Sanitation:</strong> Public health concerns</li>
                    <li><strong>Others:</strong> Any community-related issues</li>
                </ul>
                
                <h2>Contact Us</h2>
                <p>For questions or support, please contact your local barangay office or email us at support@bayanwatch.com</p>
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
