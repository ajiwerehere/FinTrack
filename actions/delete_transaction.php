<?php

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php?page=transactions");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: ../index.php?page=transactions");
    exit;
}

$stmt = $conn->prepare(
    "DELETE FROM transactions WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: ../index.php?page=transactions");
exit;

?>