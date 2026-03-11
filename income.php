<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
session_start();
include("config.php")
?>
<?php include 'config.php';
$user_id = $_SESSION['user_id'];

if(isset($_POST['add'])){
    $source = $_POST['source'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    $conn->query("INSERT INTO income (user_id,source,amount,date)
                  VALUES ($user_id,'$source',$amount,'$date')");
}
?>

<form method="POST">
<h2>Add Income</h2>
<input type="text" name="source" placeholder="Source" required>
<input type="number" name="amount" required>
<input type="date" name="date" required>
<button name="add">Add</button>
</form>
<a href="dashboard.php">Back</a>