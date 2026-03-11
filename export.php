<?php 
session_start();
include 'config.php';

// Fix: Check if the session variable exists before assigning it
if (!isset($_SESSION['user_id'])) {
    
    header("Location: login.php"); 
    exit();
}
require('fpdf.php');

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM expenses WHERE user_id=$user_id");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,'Expense Report');

while($row = $result->fetch_assoc()){
    $pdf->Ln();
    $pdf->Cell(40,10,$row['category']." - ₹".$row['amount']);
}

$pdf->Output();
?>