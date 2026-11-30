<?php

// Bulan ini
$month_start = date("Y-m-01");
$next_month = date("Y-m-01", strtotime("+1 month"));

// Bulan sebelumnya
$previous_month_start = date("Y-m-01", strtotime("-1 month"));

// ==============================
// CURRENT MONTH SUMMARY
// ==============================

$stmt = $conn->prepare(
    "SELECT
        COALESCE(SUM(CASE
            WHEN transaction_type = 'income'
            THEN amount ELSE 0 END), 0) AS income,

        COALESCE(SUM(CASE
            WHEN transaction_type = 'expense'
            THEN amount ELSE 0 END), 0) AS expense

     FROM transactions

     WHERE transaction_date >= ?
       AND transaction_date < ?"
);

$stmt->bind_param("ss", $month_start, $next_month);
$stmt->execute();

$current = $stmt->get_result()->fetch_assoc();

$current_income = (float)$current['income'];
$current_expense = (float)$current['expense'];

$stmt->close();

// ==============================
// PREVIOUS MONTH SUMMARY
// ==============================

$stmt = $conn->prepare(
    "SELECT
        COALESCE(SUM(CASE
            WHEN transaction_type = 'income'
            THEN amount ELSE 0 END), 0) AS income,

        COALESCE(SUM(CASE
            WHEN transaction_type = 'expense'
            THEN amount ELSE 0 END), 0) AS expense

     FROM transactions

     WHERE transaction_date >= ?
       AND transaction_date < ?"
);

$stmt->bind_param("ss", $previous_month_start, $month_start);
$stmt->execute();

$previous = $stmt->get_result()->fetch_assoc();

$previous_income = (float)$previous['income'];
$previous_expense = (float)$previous['expense'];

$stmt->close();

// ==============================
// EXPENSE CATEGORY
// ==============================

$stmt = $conn->prepare(
    "SELECT category, SUM(amount) AS total
     FROM transactions
     WHERE transaction_type = 'expense'
       AND transaction_date >= ?
       AND transaction_date < ?
     GROUP BY category
     ORDER BY total DESC"
);

$stmt->bind_param("ss", $month_start, $next_month);
$stmt->execute();

$category_result = $stmt->get_result();

$analytics_categories = [];
$analytics_category_values = [];

while ($row = $category_result->fetch_assoc()) {
    $analytics_categories[] = $row['category'];
    $analytics_category_values[] = (float)$row['total'];
}

$stmt->close();

// ==============================
// MONTHLY EXPENSE AVERAGE
// ==============================

$average_expense = ($current_expense + $previous_expense) / 2;

// ==============================
// TOP SPENDING CATEGORY
// ==============================

$top_category = !empty($analytics_categories)
    ? $analytics_categories[0]
    : "No data";

$top_category_amount = !empty($analytics_category_values)
    ? $analytics_category_values[0]
    : 0;

// ==============================
// EXPENSE CHANGE
// ==============================

if ($previous_expense > 0) {

    $expense_change = (
        ($current_expense - $previous_expense)
        / $previous_expense
    ) * 100;

} else {

    $expense_change = null;

}

// ==============================
// MONTHLY CASHFLOW (6 MONTHS)
// ==============================

$stmt = $conn->prepare(
    "SELECT
        DATE_FORMAT(transaction_date, '%b %Y') AS month_label,
        DATE_FORMAT(transaction_date, '%Y-%m') AS month_key,

        SUM(CASE
            WHEN transaction_type = 'income'
            THEN amount ELSE 0 END) AS income,

        SUM(CASE
            WHEN transaction_type = 'expense'
            THEN amount ELSE 0 END) AS expense

     FROM transactions

     WHERE transaction_date >= DATE_SUB(?, INTERVAL 5 MONTH)
       AND transaction_date < ?

     GROUP BY month_key, month_label
     ORDER BY month_key ASC"
);

$six_month_start = date("Y-m-01", strtotime("-5 months"));

$stmt->bind_param("ss", $six_month_start, $next_month);
$stmt->execute();

$monthly_result = $stmt->get_result();

$monthly_labels = [];
$monthly_income = [];
$monthly_expense = [];

while ($row = $monthly_result->fetch_assoc()) {

    $monthly_labels[] = $row['month_label'];
    $monthly_income[] = (float)$row['income'];
    $monthly_expense[] = (float)$row['expense'];

}

$stmt->close();

?>

<section class="analytics-page">

    <div class="page-heading">
        <div>
            <h1>Financial Analytics</h1>
            <p>Understand your financial habits and spending patterns.</p>
        </div>
    </div>

    <!-- ANALYTICS SUMMARY -->

    <div class="analytics-summary">

        <div class="analytics-card">
            <span>Income This Month</span>
            <h2>
                Rp <?= number_format($current_income, 0, ',', '.') ?>
            </h2>
        </div>

        <div class="analytics-card">
            <span>Expense This Month</span>
            <h2>
                Rp <?= number_format($current_expense, 0, ',', '.') ?>
            </h2>
        </div>

        <div class="analytics-card">
            <span>Average Expense (2 Months)</span>
            <h2>
                Rp <?= number_format($average_expense, 0, ',', '.') ?>
            </h2>
        </div>

        <div class="analytics-card">
            <span>Top Spending Category</span>
            <h2><?= htmlspecialchars($top_category) ?></h2>
            <small>
                Rp <?= number_format($top_category_amount, 0, ',', '.') ?>
        </div>

    </div>

    <!-- EXPENSE TREND -->

    <div class="panel analytics-insight">

        <h3>Expense Trend</h3>

        <?php if ($expense_change === null) : ?>

            <p>No previous month expense data available for comparison.</p>

        <?php elseif ($expense_change > 0) : ?>

            <p class="trend-up">
                Expenses increased by <?= number_format($expense_change, 1) ?>%
                compared to last month.
            </p>

        <?php elseif ($expense_change < 0) : ?>

            <p class="trend-down">
                Expenses decreased by <?= number_format(abs($expense_change), 1) ?>%
                compared to last month.
            </p>

        <?php else : ?>

            <p>Expenses remained the same as last month.</p>

        <?php endif; ?>

    </div>

    <!-- CHARTS -->

    <div class="analytics-grid">

        <div class="panel analytics-panel">

            <h3>Monthly Cashflow</h3>

            <div class="chart-container">
                <canvas id="analyticsCashflowChart"></canvas>
            </div>

        </div>

        <div class="panel analytics-panel">

            <h3>Expense Breakdown</h3>

            <div class="chart-container">
                <canvas id="analyticsCategoryChart"></canvas>
            </div>

        </div>

    </div>

</section>

<script>
window.analyticsData = {
    monthlyLabels: <?= json_encode($monthly_labels) ?>,
    monthlyIncome: <?= json_encode($monthly_income) ?>,
    monthlyExpense: <?= json_encode($monthly_expense) ?>,

    categoryLabels: <?= json_encode($analytics_categories) ?>,
    categoryValues: <?= json_encode($analytics_category_values) ?>
};
</script>