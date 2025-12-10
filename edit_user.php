<?php
require_once 'config.php';
require_login();
require_admin();

$error = '';
$success = '';
$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get user details
$stmt = mysqli_prepare($conn, "SELECT id, username, email, full_name, user_type FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user_result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($user_result);

if (!$user) {
    header("Location: admin_panel.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = sanitize_input($_POST['full_name']);
    $email = sanitize_input($_POST['email']);
    $user_type = sanitize_input($_POST['user_type']);
    $password = isset($_POST['password']) && !empty($_POST['password']) ? $_POST['password'] : null;

    // Validation
    if (empty($full_name) || empty($email) || empty($user_type)) {
        $error = "Please fill in all required fields";
    } elseif (!preg_match("/^[a-zA-Z\s\.,]+$/", $full_name)) {
        $error = "Full name must contain only letters, spaces, periods (.), and commas (,).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } else {
        // Check if email already exists for other users
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id != ?");
        mysqli_stmt_bind_param($stmt, "si", $email, $user_id);
        mysqli_stmt_execute($stmt);
        if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0) {
            $error = "Email already exists";
        } else {
            // Update user
            if ($password) {
                // Update with new password
                if (strlen($password) < 6) {
                    $error = "Password must be at least 6 characters";
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = mysqli_prepare($conn, "UPDATE users SET full_name = ?, email = ?, user_type = ?, password = ? WHERE id = ?");
                    mysqli_stmt_bind_param($stmt, "ssssi", $full_name, $email, $user_type, $hashed_password, $user_id);
                    
                    if (mysqli_stmt_execute($stmt)) {
                        $success = "User account updated successfully!";
                        $user['full_name'] = $full_name;
                        $user['email'] = $email;
                        $user['user_type'] = $user_type;
                    } else {
                        $error = "Failed to update account.";
                    }
                }
            } else {
                // Update without password change
                $stmt = mysqli_prepare($conn, "UPDATE users SET full_name = ?, email = ?, user_type = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "sssi", $full_name, $email, $user_type, $user_id);
                
                if (mysqli_stmt_execute($stmt)) {
                    $success = "User account updated successfully!";
                    $user['full_name'] = $full_name;
                    $user['email'] = $email;
                    $user['user_type'] = $user_type;
                } else {
                    $error = "Failed to update account.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - BayanWatch</title>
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
                <li><a href="admin_panel.php">Admin Panel</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="form-container" style="margin: 2rem auto; max-width: 600px;">
            <a href="admin_panel.php" style="margin-bottom: 1rem; display: inline-block; color: #3498db; text-decoration: none; font-weight: 600;">← Back to Admin Panel</a>
            
            <h2>Edit User Account</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" class="form">
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required pattern="[a-zA-Z\s\.,]+" title="Full name must contain only letters, spaces, periods (.), and commas (,)." oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,]/g, '')">
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="user_type">Account Type *</label>
                    <select id="user_type" name="user_type" required>
                        <option value="">-- Select Account Type --</option>
                        <option value="citizen" <?php echo $user['user_type'] == 'citizen' ? 'selected' : ''; ?>>Citizen</option>
                        <option value="lgu" <?php echo $user['user_type'] == 'lgu' ? 'selected' : ''; ?>>LGU</option>
                        <option value="admin" <?php echo $user['user_type'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="password">New Password (Leave blank to keep current password)</label>
                    <div class="password-input-wrapper">
                        <input type="password" id="password" name="password" placeholder="Minimum 6 characters (optional)">
                        <span class="toggle-password" onclick="togglePassword('password')">👁️</span>
                    </div>
                    <small>Only fill this if you want to change the password</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Account</button>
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
    </script>
</body>
</html>
