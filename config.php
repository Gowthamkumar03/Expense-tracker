<?php
$conn = mysqli_connect("localhost", "root", "root", "Expense tracker");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>