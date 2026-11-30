<?php

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "ID transaksi tidak valid.";
    exit;
}

$stmt = $conn->prepare(
    "SELECT * FROM transactions WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$transaction = $result->fetch_assoc();

$stmt->close();

if (!$transaction) {
    echo "Transaksi tidak ditemukan.";
    exit;
}

?>

<section class="transactions-page">

    <div class="page-heading">
        <div>
            <h1>Edit Transaction</h1>
            <p>Update your transaction details.</p>
        </div>
    </div>

    <div class="panel transaction-form-panel">

        <h3>Edit Transaction</h3>

        <form action="actions/update_transaction.php"
              method="POST"
              class="transaction-form">

            <input type="hidden"
                   name="id"
                   value="<?= (int)$transaction['id'] ?>">

            <div class="form-group">
                <label>Transaction Type</label>

                <select name="transaction_type" required>
                    <option value="income"
                        <?= $transaction['transaction_type'] === 'income' ? 'selected' : '' ?>>
                        Income
                    </option>

                    <option value="expense"
                        <?= $transaction['transaction_type'] === 'expense' ? 'selected' : '' ?>>
                        Expense
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Amount (Rp)</label>

                <input type="number"
                       name="amount"
                       min="1"
                       step="0.01"
                       value="<?= htmlspecialchars($transaction['amount']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Category</label>

                <select name="category" required>
                    <?php
                    $categories = [
                        "Allowance",
                        "Food",
                        "Transport",
                        "Education",
                        "Shopping",
                        "Entertainment",
                        "Bills",
                        "Other"
                    ];

                    foreach ($categories as $category) :
                    ?>

                    <option value="<?= htmlspecialchars($category) ?>"
                        <?= $transaction['category'] === $category ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category) ?>
                    </option>

                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Description</label>

                <input type="text"
                       name="description"
                       maxlength="255"
                       value="<?= htmlspecialchars($transaction['description'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Date</label>

                <input type="date"
                       name="transaction_date"
                       value="<?= htmlspecialchars($transaction['transaction_date']) ?>"
                       required>
            </div>

            <button type="submit" class="btn-primary">
                Update Transaction
            </button>

            <a href="index.php?page=transactions" class="cancel-btn">
                Cancel
            </a>

        </form>

    </div>

</section>