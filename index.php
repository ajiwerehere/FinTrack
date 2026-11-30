
<?php
require_once "config/database.php";
?>

<?php

// Total Income
$result_income = $conn->query(
    "SELECT COALESCE(SUM(amount), 0) AS total
     FROM transactions
     WHERE transaction_type = 'income'"
);

$total_income = $result_income->fetch_assoc()['total'];

// Total Expenses
$result_expense = $conn->query(
    "SELECT COALESCE(SUM(amount), 0) AS total
     FROM transactions
     WHERE transaction_type = 'expense'"
);

$total_expense = $result_expense->fetch_assoc()['total'];

// Total Balance
$total_balance = $total_income - $total_expense;

// Saving Rate
$saving_rate = $total_income > 0
    ? ($total_balance / $total_income) * 100
    : 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrack - Dashboard</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="app-container">

    <?php include "includes/sidebar.php"; ?>

    <main class="main-content">
        
   <?php
   $page = $_GET['page'] ?? 'dashboard';
   
   if ($page === 'transactions') {
    include 'pages/transactions.php';
    } elseif ($page === 'edit') {
        include 'pages/edit_transaction.php';
    } elseif ($page === 'budgets') {
        include 'pages/budgets.php';
    } elseif ($page === 'analytics') {
        include 'pages/analytics.php';
    } else {
    ?>

        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome back! Here's your financial overview.</p>
            </div>

            <div class="topbar-right">
                <span class="date-label">November 2026</span>
                <div class="avatar">U</div>
            </div>
        </header>

        <section class="summary-grid">

            <div class="summary-card balance-card">
                <p>Total Balance</p>
                <h2>Rp <?= number_format($total_balance, 0, ',', '.') ?></h2>
                <span class="card-note">Your current balance</span>
            </div>

            <div class="summary-card">
                <p>Total Income</p>
                <h2>Rp <?= number_format($total_income, 0, ',', '.') ?></h2>
                <span class="positive">↑ Monthly income</span>
            </div>

            <div class="summary-card">
                <p>Total Expenses</p>
                <h2>Rp <?= number_format($total_expense, 0, ',', '.') ?></h2>
                <span class="negative">↓ Monthly expenses</span>
            </div>

            <div class="summary-card">
                <p>Saving Rate</p>
                <h2><?= number_format($saving_rate, 1) ?>%</h2>
                <span class="positive">Income saved</span>
            </div>

        </section>

        <?php
        $recent_query = $conn->query(
        "SELECT *
        FROM transactions
        ORDER BY transaction_date DESC, id DESC
        LIMIT 5"
        );
        ?>

        <section class="charts-grid">

            <div class="panel cashflow-panel">
                <div class="panel-header">
                    <div>
                        <h3>Cash Flow</h3>
                        <p>Income vs expenses</p>
                    </div>
                </div>

                <canvas id="cashflowChart"></canvas>
            </div>

            <div class="panel category-panel">
                <div class="panel-header">
                    <div>
                        <h3>Expense Categories</h3>
                        <p>Spending breakdown</p>
                    </div>
                </div>

                <canvas id="categoryChart"></canvas>
            </div>

        </section>

        <section class="panel transactions-panel">

            <div class="panel-header">
                <div>
                    <h3>Recent Transactions</h3>
                    <p>Your latest financial activities</p>
                </div>

                <a href="#" class="view-all">View all</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Transaction</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = $recent_query->fetch_assoc()) : ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($row['description'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['category']) ?>
                                </td>
                                    
                                <td>
                                    <?= date("d M Y", strtotime($row['transaction_date'])) ?>
                                </td>

                                <td class="<?= $row['transaction_type'] === 'income' ? 'income' : 'expense' ?>">
                                    <?= $row['transaction_type'] === 'income' ? '+' : '-' ?>
                                    Rp <?= number_format($row['amount'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            
                            <?php endwhile; ?>
                        
                    </tbody>
                </table>
            </div>
        </section>

        <?php
        }
        ?>
        
    </main>
</div>
<?php
            $cashflow_query = $conn->query(
                "SELECT
                DATE_FORMAT(transaction_date, '%b %Y') AS month_label,
                DATE_FORMAT(transaction_date, '%Y-%m') AS month_key,
                SUM(CASE
                WHEN transaction_type = 'income' THEN amount
                ELSE 0
                END) AS income,
                SUM(CASE
                WHEN transaction_type = 'expense' THEN amount
                ELSE 0
                END) AS expense
                FROM transactions
                WHERE transaction_date >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
                GROUP BY month_key, month_label
                ORDER BY month_key ASC"
                );
                
                $cashflow_labels = [];
                $cashflow_income = [];
                $cashflow_expense = [];
                
                while ($row = $cashflow_query->fetch_assoc()) {
                    $cashflow_labels[] = $row['month_label'];
                    $cashflow_income[] = (float)$row['income'];
                    $cashflow_expense[] = (float)$row['expense'];
                }
            ?>

<?php
$category_query = $conn->query(
"SELECT category, SUM(amount) AS total
FROM transactions
WHERE transaction_type = 'expense'
GROUP BY category
ORDER BY total DESC"
);
                
$category_labels = [];
$category_values = [];
                
while ($row = $category_query->fetch_assoc()) {
    $category_labels[] = $row['category'];
    $category_values[] = (float)$row['total'];
    }
?>
<script>
    window.fintrackData = {
        cashflowLabels: <?= json_encode($cashflow_labels) ?>,
        cashflowIncome: <?= json_encode($cashflow_income) ?>,
        cashflowExpense: <?= json_encode($cashflow_expense) ?>,
        categoryLabels: <?= json_encode($category_labels) ?>,
        categoryValues: <?= json_encode($category_values) ?>
    };
</script>

<script src="assets/js/app.js"></script>

</body>
</html>
