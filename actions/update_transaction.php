<?php

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php?page=transactions");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

$type = $_POST["transaction_type"] ?? "";
$amount = $_POST["amount"] ?? "";
$category = trim($_POST["category"] ?? "");
$description = trim($_POST["description"] ?? "");
$date = $_POST["transaction_date"] ?? "";

$allowed_types = ["income", "expense"];

$date_valid = DateTime::createFromFormat("Y-m-d", $date);
$date_valid = $date_valid && $date_valid->format("Y-m-d") === $date;

if (
    !$id ||
    !in_array($type, $allowed_types, true) ||
    !is_numeric($amount) ||
    (float)$amount <= 0 ||
    $category === "" ||
    !$date_valid
) {
    die("Invalid transaction data.");
}

$stmt = $conn->prepare(
    "UPDATE transactions
     SET transaction_type = ?,
         amount = ?,
         category = ?,
         description = ?,
         transaction_date = ?
     WHERE id = ?"
);

$stmt->bind_param(
    "sdsssi",
    $type,
    $amount,
    $category,
    $description,
    $date,
    $id
);

if ($stmt->execute()) {
    header("Location: ../index.php?page=transactions");
    exit;
} else {
    echo "Failed to update transaction.";
}

$stmt->close();
$conn->close();

?>