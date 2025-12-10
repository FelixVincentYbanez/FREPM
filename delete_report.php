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

if ($report) {
    // Delete the photo if it exists
    if ($report['photo'] && file_exists("uploads/" . $report['photo'])) {
        unlink("uploads/" . $report['photo']);
    }
    
    // Delete the report
    $stmt = mysqli_prepare($conn, "DELETE FROM reports WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $report_id, $user_id);
    mysqli_stmt_execute($stmt);
}

header("Location: dashboard.php");
exit();
?>
