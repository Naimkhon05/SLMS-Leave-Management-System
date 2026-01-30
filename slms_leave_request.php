<?php
session_start();
include "slms_db.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!='employee'){
    die("Access denied");
}

$user_id = $_SESSION['user_id'];
$message = "";

if(isset($_POST['submit'])){
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $reason = trim($_POST['reason']);

    $stmt = mysqli_prepare($conn,"INSERT INTO leave_requests (user_id,start_date,end_date,reason) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($stmt,"isss",$user_id,$start,$end,$reason);

    if(mysqli_stmt_execute($stmt)){
        $message = "Leave request submitted successfully.";
    } else {
        $message = "Error submitting request.";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Submit Leave Request</title>
    <style>
        body {
            font-family: Arial;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 300px;
        }
        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border:1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background: #28a745;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        button:hover {background: #218838;}
        .message {color: green; text-align: center;}
        a {text-decoration:none; color:#007bff;}
        a:hover {text-decoration:underline;}
    </style>
</head>
<body>
<div class="box">
    <h2>Submit Leave Request</h2>
    <form method="POST">
        Start Date:<br>
        <input type="date" name="start_date" required><br>
        End Date:<br>
        <input type="date" name="end_date" required><br>
        Reason:<br>
        <textarea name="reason"></textarea><br><br>
        <button type="submit" name="submit">Submit</button>
    </form>
    <?php if($message) echo "<p class='message'>$message</p>"; ?>
    <p><a href="slms_employee_dashboard.php">Back to Dashboard</a></p>
</div>
</body>
</html>
