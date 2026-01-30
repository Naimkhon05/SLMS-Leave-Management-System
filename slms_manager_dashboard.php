<?php
session_start();
include "slms_db.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'manager'){
    die("Access denied");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manager Dashboard</title>
    <style>
        body {font-family: Arial; background:#f8f9fa; padding:20px;}
        a {margin-right:15px; text-decoration:none; color:#007bff;}
        a:hover {text-decoration:underline;}
        table {border-collapse:collapse; width:100%; margin-top:20px;}
        th, td {border:1px solid #ccc; padding:8px; text-align:center;}
        th {background:#007bff; color:#fff;}
        .action {color:#28a745; text-decoration:none; margin:0 5px;}
        .reject {color:#dc3545; text-decoration:none; margin:0 5px;}
        .action:hover, .reject:hover {text-decoration:underline;}
        h2 {color:#333;}
    </style>
</head>
<body>
<h2>Welcome Manager</h2>
<a href="slms_logout.php">Logout</a>
<h3>All Leave Requests</h3>
<?php
$sql = "SELECT leave_requests.*, users.username FROM leave_requests JOIN users ON leave_requests.user_id = users.id";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){
    echo "<table><tr><th>Employee</th><th>Start</th><th>End</th><th>Reason</th><th>Status</th><th>Action</th></tr>";
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>
                <td>".$row['username']."</td>
                <td>".$row['start_date']."</td>
                <td>".$row['end_date']."</td>
                <td>".$row['reason']."</td>
                <td>".$row['status']."</td>
                <td>";
        if($row['status']=='pending'){
            echo "<a class='action' href='slms_update_status.php?id=".$row['id']."&status=approved'>Approve</a>
                  <a class='reject' href='slms_update_status.php?id=".$row['id']."&status=rejected'>Reject</a>";
        }
        echo "<a href='slms_delete_leave.php?id=".$row['id']."'>Delete</a>";

        echo "</td></tr>";
    }
    echo "</table>";
}else{
    echo "No leave requests found.";
}
?>
</body>
</html>
