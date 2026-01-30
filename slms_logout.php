<?php
session_start();
session_destroy();
header("Location: slms_login.php");
exit;
?>
