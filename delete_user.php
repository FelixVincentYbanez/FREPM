<?php
require_once 'config.php';
require_login();
require_admin();

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($user_id <= 0) {
    header("Location: admin_panel.php");
    exit();
}

// Prevent deleting the currently logged-in admin
if ($_SESSION['user_id'] == $user_id) {
    header("Location: admin_panel.php?error=Cannot delete your own account. Please log out and log in with another admin account to delete your account.");
    exit();
}

// Check if user is currently active/logged in
$session_dir = session_save_path();
$is_active = false;
if ($session_dir && is_dir($session_dir)) {
    $files = glob($session_dir . '/sess_*');
    foreach ($files as $file) {
        $content = file_get_contents($file);
        if (strpos($content, 'user_id|i:' . $user_id . ';') !== false) {
            $is_active = true;
            break;
        }
    }
}

// Prevent deletion of active/logged-in accounts
if ($is_active) {
    header("Location: admin_panel.php?error=Cannot delete an active account. Please force logout the user first before deletion.");
    exit();
}

// Check if user exists
$stmt = mysqli_prepare($conn, "SELECT user_type FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: admin_panel.php?error=User not found");
    exit();
}

// Delete user's reports first (to maintain referential integrity)
$stmt = mysqli_prepare($conn, "DELETE FROM reports WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

// Delete the user
$stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: admin_panel.php?success=User account and associated reports deleted successfully");
} else {
    header("Location: admin_panel.php?error=Failed to delete user account");
}

mysqli_stmt_close($stmt);
?>
