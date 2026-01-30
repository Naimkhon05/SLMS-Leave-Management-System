<?php
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$db   = getenv('DB_NAME') ?: 'slms';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("DB Error: " . mysqli_connect_error());
}
?>
