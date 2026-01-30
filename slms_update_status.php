<?php
session_start();
include "slms_db.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!='manager'){
    die("Access denied");
}

if(isset($_GET['id']) && isset($_GET['status'])){
    $id = intval($_GET['id']);
    $status = $_GET['status'];

    if($status=='approved' || $status=='rejected'){
        $stmt = mysqli_prepare($conn,"UPDATE leave_requests SET status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt,"si",$status,$id);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: slms_manager_dashboard.php");
exit;
?>
