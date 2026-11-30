<?php

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php?page=budgets");
    exit;
}

$category = trim($_POST['category'] ?? '');
$monthly_limit = $_POST['monthly_limit'] ?? '';
$budget_month = $_POST['budget_month'] ?? '';

$allowed_categories = [
    "Food",
    "Transport",
    "Education",
    "Shopping",
    "Entertainment",
    "Bills",
    "Other"
];

$month_valid = DateTime::createFromFormat("Y-m", $budget_month);
$month_valid = $month_valid &&
    $month_valid->format("Y-m") === $budget_month;

if (
    !in_array($category, $allowed_categories, true) ||
    !is_numeric($monthly_limit) ||
    (float)$monthly_limit <= 0 ||
    !$month_valid
) {
    die("Invalid budget data.");
}

// Mengubah YYYY-MM menjadi YYYY-MM-01
$budget_month = $budget_month . "-01";

// Insert atau update jika kategori dan bulan sudah ada
$stmt = $conn->prepare(
    "INSERT INTO budgets (category, monthly_limit, budget_month)
     VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE monthly_limit = VALUES(monthly_limit)"
);

$stmt->bind_param(
    "sds",
    $category,
    $monthly_limit,
    $budget_month
);

if ($stmt->execute()) {

    header("Location: ../index.php?page=budgets");
    exit;

} else {

    echo "Failed to save budget.";

}

$stmt->close();
$conn->close();

?>