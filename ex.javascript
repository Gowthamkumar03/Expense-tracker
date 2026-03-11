<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Expense Tracker</h2>
        
        <div class="balance-container">
            <h4>Your Balance</h4>
            <h1 id="balance">$0.00</h1>
        </div>

        <div class="form-container">
            <h3>Add New Transaction</h3>
            <form id="expense-form">
                <input type="text" id="text" placeholder="Enter description..." required>
                <input type="number" id="amount" placeholder="Amount (+ for income, - for expense)" required>
                <button class="btn">Add Transaction</button>
            </form>
        </div>

        <h3>History</h3>
        <ul id="list" class="list">
            </ul>
    </div>
    <script src="script.js"></script>
</body>
</html>