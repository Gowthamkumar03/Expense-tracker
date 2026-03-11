<?php
session_start();
include 'config.php';

// Fix: Check if the session variable exists before assigning it
if (!isset($_SESSION['user_id'])) {
    
    header("Location: login.php"); 
    exit();
}
$user_id = $_SESSION['user_id'];

if(isset($_POST['add'])){
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    $conn->query("INSERT INTO transactions (user_id,type,amount,date)
                  VALUES ($user_id,'$type',$amount,'$date')");
}
?>

<form method="POST">
<h2>Add Transaction</h2>
<select name="type">
    <option>Sent</option>
    <option>Received</option>
</select>
<input type="number" name="amount" required>
<input type="date" name="date" required>
<button name="add">Add</button>
</form>
<a href="dashboard.php">Back</a>