<?php

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php?page=transactions");
    exit;
}

$type = $_POST["transaction_type"] ?? "";
$amount = $_POST["amount"] ?? "";
$category = trim($_POST["category"] ?? "");
$description = trim($_POST["description"] ?? "");
$date = $_POST["transaction_date"] ?? "";

$allowed_types = ["income", "expense"];

if (
    !in_array($type, $allowed_types, true) ||
    !is_numeric($amount) ||
    (float)$amount <= 0 ||
    $category === "" ||
    $date === ""
) {
    die("Invalid transaction data.");
}

$stmt = $conn->prepare(
    "INSERT INTO transactions
    (transaction_type, amount, category, description, transaction_date)
    VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sdsss",
    $type,
    $amount,
    $category,
    $description,
    $date
);

if ($stmt->execute()) {
    header("Location: ../index.php?page=transactions");
    exit;
} else {
    echo "Failed to save transaction.";
}

$stmt->close();
$conn->close();

?>
