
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
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    $conn->query("INSERT INTO expenses (user_id,category,amount,date)
                  VALUES ($user_id,'$category',$amount,'$date')");
}
?>

<form method="POST">
<h2>Add Expense</h2>
<input type="text" name="category" placeholder="Category" required>
<input type="number" name="amount" required>
<input type="date" name="date" required>
<button name="add">Add</button>
</form>
<a href="dashboard.php">Back</a>