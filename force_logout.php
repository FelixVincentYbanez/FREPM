<?php
require_once 'config.php';
require_login();
require_admin();

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($user_id <= 0) {
    header("Location: admin_panel.php");
    exit();
}

// Prevent logging out yourself
if ($_SESSION['user_id'] == $user_id) {
    header("Location: admin_panel.php?error=Cannot force logout your own account");
    exit();
}

// Destroy their sessions from sessions directory
$session_dir = session_save_path();
$logged_out = false;

if ($session_dir && is_dir($session_dir)) {
    $files = glob($session_dir . '/sess_*');
    foreach ($files as $file) {
        $content = file_get_contents($file);
        if (strpos($content, 'user_id|i:' . $user_id . ';') !== false) {
            @unlink($file);
            $logged_out = true;
        }
    }
}

if ($logged_out) {
    header("Location: admin_panel.php?success=User has been force logged out successfully");
} else {
    header("Location: admin_panel.php?error=User was not logged in or logout failed");
}
?>
