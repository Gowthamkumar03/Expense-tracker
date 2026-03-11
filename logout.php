<?php
session_start();
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    // If not, stop the script and redirect to login
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['add'])){
    // ... existing POST logic ...
}
?>