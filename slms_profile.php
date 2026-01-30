<?php
session_start();
include "slms_db.php";

$id = $_SESSION['user_id'];
$message="";

if(isset($_POST['update'])){
    $newpass = $_POST['password'];
    $hash = password_hash($newpass,PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn,"UPDATE users SET password=? WHERE id=?");
    mysqli_stmt_bind_param($stmt,"si",$hash,$id);
    mysqli_stmt_execute($stmt);

    $message="Profile updated successfully.";
}
?>
