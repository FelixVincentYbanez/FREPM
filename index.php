<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BayanWatch - Community Reporting System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php">🏛️ BayanWatch</a>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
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

    <header class="hero">
        <div class="container">
            <h1>Welcome to BayanWatch</h1>
            <p>Your voice matters. Report community issues and help make our barangay better.</p>
            <?php if (!is_logged_in()): ?>
                <a href="register.php" class="btn btn-primary btn-large">Get Started</a>
            <?php endif; ?>
        </div>
    </header>

    <section class="features">
        <div class="container">
            <h2>How BayanWatch Works</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h3>Report Issues</h3>
                    <p>Submit reports about community problems with photos and details</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👁️</div>
                    <h3>Track Progress</h3>
                    <p>Monitor the status of your reports in real-time</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">✅</div>
                    <h3>Get Results</h3>
                    <p>See issues resolved by your local government unit</p>
                </div>
            </div>
        </div>
    </section>

    <section class="stats">
        <div class="container">
            <h2>Community Impact</h2>
            <div class="stats-grid">
                <?php
                // Get statistics
                $total_reports = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports"))['count'];
                $resolved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports WHERE status='Resolved'"))['count'];
                $in_progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports WHERE status='In-Progress'"))['count'];
                ?>
                <div class="stat-card">
                    <h3><?php echo $total_reports; ?></h3>
                    <p>Total Reports</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $in_progress; ?></h3>
                    <p>In Progress</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $resolved; ?></h3>
                    <p>Resolved</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 BayanWatch. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>