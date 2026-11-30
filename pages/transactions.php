<?php
require_once "config/database.php";

$query = "SELECT * FROM transactions ORDER BY transaction_date DESC, id DESC";
$result = $conn->query($query);
?>

<section class="transactions-page">

<div class="panel transaction-form-panel">

    <h3>Add New Transaction</h3>

    <form action="actions/add_transaction.php" method="POST"
          class="transaction-form">

        <div class="form-group">
            <label>Transaction Type</label>
            <select name="transaction_type" required>
                <option value="">Select type</option>
                <option value="income">Income</option>
                <option value="expense">Expense</option>
            </select>
        </div>

        <div class="form-group">
            <label>Amount (Rp)</label>
            <input type="number" name="amount"
                   min="1" step="0.01" required
                   placeholder="Enter amount">
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category" required>
                <option value="">Select category</option>
                <option value="Allowance">Allowance</option>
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
            <label>Description</label>
            <input type="text" name="description"
                   maxlength="255"
                   placeholder="Transaction description">
        </div>

        <div class="form-group">
            <label>Date</label>
            <input type="date" name="transaction_date" required>
        </div>

        <button type="submit" class="btn-primary">
            Save Transaction
        </button>

    </form>

</div>

    <div class="page-heading">
        <div>
            <h1>Transactions</h1>
            <p>Manage your income and expenses.</p>
        </div>

        <button class="btn-primary" onclick="openTransactionModal()">
            + Add Transaction
        </button>
    </div>

    <div class="panel transactions-panel">

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = $result->fetch_assoc()) : ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($row['description'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['transaction_type']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['category']) ?>
                        </td>

                        <td>
                            <?= date("d M Y", strtotime($row['transaction_date'])) ?>
                        </td>

                        <td>
                            Rp <?= number_format($row['amount'], 0, ',', '.') ?>
                        </td>

                        <td>
                            <div class="action-buttons">
                                <a href="index.php?page=edit&id=<?= (int)$row['id'] ?>"
                                class="edit-btn">
                                Edit
                            </a>
                            <form action="actions/delete_transaction.php"
                            method="POST"
                            onsubmit="return confirm('Delete this transaction?')">

                            <input type="hidden"
                            name="id"
                            value="<?= (int)$row['id'] ?>">
                            
                            <button type="submit" class="delete-btn">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
                    </tr>

                    <?php endwhile; ?>
                </tbody>

            </table>
        </div>

    </div>

</section>
