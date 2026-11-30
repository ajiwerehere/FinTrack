<?php

$current_month = date("Y-m-01");
$next_month = date("Y-m-01", strtotime("+1 month"));
$month_label = date("F Y");

$stmt = $conn->prepare(
    "SELECT
        b.category,
        b.monthly_limit,
        COALESCE(e.total_spent, 0) AS total_spent
    FROM budgets b
    LEFT JOIN (
        SELECT category, SUM(amount) AS total_spent
        FROM transactions
        WHERE transaction_type = 'expense'
          AND transaction_date >= ?
          AND transaction_date < ?
        GROUP BY category
    ) e ON b.category = e.category
    WHERE b.budget_month = ?
    ORDER BY b.category ASC"
);

$stmt->bind_param(
    "sss",
    $current_month,
    $next_month,
    $current_month
);

$stmt->execute();
$budget_result = $stmt->get_result();

$budgets = [];
$total_budget = 0;
$total_spent = 0;

while ($row = $budget_result->fetch_assoc()) {

    $row['remaining'] = (float)$row['monthly_limit'] - (float)$row['total_spent'];

    $row['percentage'] = $row['monthly_limit'] > 0
        ? ((float)$row['total_spent'] / (float)$row['monthly_limit']) * 100
        : 0;

    $total_budget += (float)$row['monthly_limit'];
    $total_spent += (float)$row['total_spent'];

    $budgets[] = $row;
}

$stmt->close();

$total_remaining = $total_budget - $total_spent;

?>

<section class="budgets-page">

    <div class="page-heading">
        <div>
            <h1>Budget Management</h1>
            <p>Track your spending limits for <?= $month_label ?></p>
        </div>
    </div>

    <!-- SUMMARY -->

    <div class="budget-summary">

        <div class="budget-summary-card">
            <span>Total Budget</span>
            <h2>Rp <?= number_format($total_budget, 0, ',', '.') ?></h2>
        </div>

        <div class="budget-summary-card">
            <span>Total Spent</span>
            <h2>Rp <?= number_format($total_spent, 0, ',', '.') ?></h2>
        </div>

        <div class="budget-summary-card">
            <span>Remaining</span>
            <h2>Rp <?= number_format($total_remaining, 0, ',', '.') ?></h2>
        </div>

    </div>

    <!-- ADD BUDGET FORM -->

    <div class="panel budget-form-panel">

        <h3>Set Monthly Budget</h3>

        <form action="actions/save_budget.php"
              method="POST"
              class="budget-form">

            <div class="form-group">
                <label>Category</label>

                <select name="category" required>
                    <option value="">Select category</option>
                    <option value="Food">Food</option>
                    <option value="Transport">Transport</option>
                    <option value="Education">Education</option>
                    <option value="Shopping">Shopping</option>
                    <option value="Entertainment">Entertainment</option>
                    <option value="Bills">Bills</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Monthly Limit (Rp)</label>

                <input type="number"
                       name="monthly_limit"
                       min="1"
                       step="1"
                       placeholder="Example: 600000"
                       required>
            </div>

            <div class="form-group">
                <label>Budget Month</label>

                <input type="month"
                       name="budget_month"
                       value="<?= date('Y-m') ?>"
                       required>
            </div>

            <button type="submit" class="btn-primary">
                Save Budget
            </button>

        </form>

    </div>

    <!-- BUDGET LIST -->

    <div class="budget-list">

        <div class="page-heading">
            <div>
                <h2>Budget Overview</h2>
                <p>Spending progress by category</p>
            </div>
        </div>

        <?php if (empty($budgets)) : ?>

            <div class="panel">
                <p>No budgets found for <?= $month_label ?>.</p>
                <p>Start by creating your first monthly budget above.</p>
            </div>

        <?php else : ?>

            <?php foreach ($budgets as $budget) :

                $percentage = $budget['percentage'];
                $progress = min($percentage, 100);

                if ($percentage >= 100) {
                    $status = "over";
                } elseif ($percentage >= 80) {
                    $status = "warning";
                } else {
                    $status = "safe";
                }

            ?>

            <div class="panel budget-card">

                <div class="budget-card-top">

                    <div>
                        <h3><?= htmlspecialchars($budget['category']) ?></h3>

                        <span class="budget-caption">
                            Rp <?= number_format($budget['total_spent'], 0, ',', '.') ?>
                            spent of
                            Rp <?= number_format($budget['monthly_limit'], 0, ',', '.') ?>
                        </span>
                    </div>

                    <div class="budget-percentage <?= $status ?>">
                        <?= number_format($percentage, 1) ?>%
                    </div>

                </div>

                <div class="budget-progress">
                    <div class="budget-progress-fill <?= $status ?>"
                         style="width: <?= $progress ?>%">
                    </div>
                </div>

                <div class="budget-card-bottom">

                    <span>
                        <?php if ($budget['remaining'] < 0) : ?>

                            Over budget by
                            Rp <?= number_format(abs($budget['remaining']), 0, ',', '.') ?>

                        <?php else : ?>

                            Rp <?= number_format($budget['remaining'], 0, ',', '.') ?>
                            remaining

                        <?php endif; ?>
                    </span>

                    <?php if ($percentage >= 100) : ?>

                        <span class="budget-status over">Limit exceeded</span>

                    <?php elseif ($percentage >= 80) : ?>

                        <span class="budget-status warning">Almost reaching limit</span>

                    <?php else : ?>

                        <span class="budget-status safe">On track</span>

                    <?php endif; ?>

                </div>

            </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</section>