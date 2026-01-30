<?php
include "slms_db.php";

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if(strlen($password) < 5){
        die("Password must be at least 5 characters.");
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn,"INSERT INTO users (username,password,role) VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt,"sss",$username,$hashed,$role);

    if(mysqli_stmt_execute($stmt)){
        echo "Registered successfully. <a href='slms_login.php'>Login here</a>";
    } else {
        echo "Error: Username may already exist.";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>SLMS Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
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
        h2 {text-align: center;}
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background: #28a745;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        button:hover {background: #218838;}
        a {text-decoration: none; color: #007bff;}
        a:hover {text-decoration: underline;}
    </style>
</head>
<body>
<div class="box">
    <h2>Register</h2>
    <form method="POST">
        Username:<br>
        <input type="text" name="username" required><br>
        Password:<br>
        <input type="password" name="password" required><br>
        Role:<br>
        <select name="role">
            <option value="employee">Employee</option>
            <option value="manager">Manager</option>
        </select><br><br>
        <button type="submit" name="register">Register</button>
    </form>
</div>
</body>
</html>
