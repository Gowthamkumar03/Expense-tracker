<?php include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];

$income = $conn->query("SELECT SUM(amount) as total FROM income WHERE user_id=$user_id")->fetch_assoc()['total'] ?? 0;
$expense = $conn->query("SELECT SUM(amount) as total FROM expenses WHERE user_id=$user_id")->fetch_assoc()['total'] ?? 0;

$balance = $income - $expense;
?>

<h2>Dashboard</h2>
<p>Total Income: ₹<?php echo $income; ?></p>
<p>Total Expense: ₹<?php echo $expense; ?></p>
<p>Balance: ₹<?php echo $balance; ?></p>

<a href="income.php">Add Income</a>
<a href="expense.php">Add Expense</a>
<a href="transactions.php">Transactions</a>
<a href="export_pdf.php">Export PDF</a>
<a href="logout.php">Logout</a>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<canvas id="chart"></canvas>

<script>
new Chart(document.getElementById("chart"), {
    type: 'pie',
    data: {
        labels: ['Income', 'Expense'],
        datasets: [{
            data: [<?php echo $income; ?>, <?php echo $expense; ?>]
        }]
    }
});
</script>