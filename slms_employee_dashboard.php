<?php
session_start();
include "slms_db.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!='employee'){
    die("Access denied");
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <style>
        body {font-family: Arial; background:#f8f9fa; padding:20px;}
        a {margin-right:15px; text-decoration:none; color:#007bff;}
        a:hover {text-decoration:underline;}
        table {border-collapse:collapse; width:100%; margin-top:20px;}
        th, td {border:1px solid #ccc; padding:8px; text-align:center;}
        th {background:#007bff; color:#fff;}
        h2 {color:#333;}
    </style>
</head>

<body>
<h2>Welcome Employee</h2>
<a href="slms_leave_request.php">Submit Leave Request</a> | 
<a href="slms_logout.php">Logout</a>
<h3>Your Leave Requests</h3>
<h3>Live Leave Status</h3>
<table id="leaveTable";border="1"></table>
<?php
$sql = "SELECT * FROM leave_requests WHERE user_id='$user_id'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){
    echo "<table><tr><th>Start</th><th>End</th><th>Reason</th><th>Status</th></tr>";
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>
                <td>".$row['start_date']."</td>
                <td>".$row['end_date']."</td>
                <td>".$row['reason']."</td>
                <td>".$row['status']."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No leave requests found.";
}
?>

<script>
function loadLeaves() {
    fetch("api/leaves.php")
        .then(res => res.json())
        .then(data => {
            let html = "<tr><th>Start</th><th>End</th><th>Status</th></tr>";
            data.forEach(l => {
                html += `<tr>
                    <td>${l.start_date}</td>
                    <td>${l.end_date}</td>
                    <td>${l.status}</td>
                </tr>`;
            });
            document.getElementById("leaveTable").innerHTML = html;
        });
}

setInterval(loadLeaves, 5000); // every 5 seconds
loadLeaves();
</script>

</body>
</html>
