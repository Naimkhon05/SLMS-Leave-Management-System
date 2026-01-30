<?php
session_start();
include "slms_db.php";

if($_SESSION['role']!='manager'){
    die("Access denied");
}

$id = intval($_GET['id']);

$stmt = mysqli_prepare($conn,"DELETE FROM leave_requests WHERE id=?");
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);

header("Location: slms_manager_dashboard.php");
exit;
?>
