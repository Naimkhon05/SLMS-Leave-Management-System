<?php
include('slms_db.php'); 

header('Content-Type: application/json');

$sql = "SELECT * FROM holidays";
$result = mysqli_query($conn, $sql);

$holidays = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $holidays[] = $row;
    }
}

echo json_encode($holidays);

