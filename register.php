<?php
session_start();
include 'config.php';

// Fix: Check if the session variable exists before assigning it
if (!isset($_SESSION['user_id'])) {
    
    header("Location: login.php"); 
    exit();
}

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users (username,password) VALUES ('$username','$password')");
    header("Location: login.php");
}
?>

<form method="POST">
<h2>Register</h2>
<input type="text" name="username" placeholder="Username" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button name="register">Register</button>
</form>