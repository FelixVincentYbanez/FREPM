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

// Get report to delete photo
$stmt = mysqli_prepare($conn, "SELECT photo FROM reports WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $report_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$report = mysqli_fetch_assoc($result);

if ($report) {
    // Delete the photo if it exists
    if ($report['photo'] && file_exists("uploads/" . $report['photo'])) {
        unlink("uploads/" . $report['photo']);
    }
    
    // Delete the report
    $stmt = mysqli_prepare($conn, "DELETE FROM reports WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $report_id);
    mysqli_stmt_execute($stmt);
}

header("Location: admin_panel.php");
exit();
?>
