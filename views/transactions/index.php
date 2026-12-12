<?php
/** @var string $csrfToken */
/** @var array<int, string> $errors */
/** @var ?string $flashSuccess */
/** @var array{type: string, category_id: string, date_from: string, date_to: string} $filters */
/** @var array<int, array{id: int, name: string, type: string}> $categories */
/** @var array<int, array{id: int, type: string, amount: string, description: ?string, transaction_date: string, category_name: string}> $transactions */
/** @var float $totalIncome */
/** @var float $totalExpense */
/** @var float $netBalance */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - Expense Tracker</title>
</head>
<body>
    <nav>
        <a href="index.php">Dashboard</a> |
        <a href="transactions.php">Transactions</a> |
        <a href="categories.php">Categories</a> |
        <a href="logout.php">Logout</a>
    </nav>

    <h2>Transactions</h2>

    <?php if (!empty($flashSuccess)): ?>
        <p style="color: green;"><?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <p><a href="transactions.php?action=create">+ Add Transaction</a></p>

    <form action="transactions.php" method="GET">
        <label for="type">Type:</label>
        <select id="type" name="type">
            <option value="">All</option>
            <option value="expense" <?= $filters['type'] === 'expense' ? 'selected' : '' ?>>Expense</option>
            <option value="income" <?= $filters['type'] === 'income' ? 'selected' : '' ?>>Income</option>
        </select>

        <label for="category_id">Category:</label>
        <select id="category_id" name="category_id">
            <option value="">All</option>
            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= (int) $category['id'] ?>"
                    <?= (string) $filters['category_id'] === (string) $category['id'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($category['name'] . ' (' . ucfirst($category['type']) . ')', ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="date_from">From:</label>
        <input type="date" id="date_from" name="date_from" value="<?= htmlspecialchars($filters['date_from'], ENT_QUOTES, 'UTF-8') ?>">

        <label for="date_to">To:</label>
        <input type="date" id="date_to" name="date_to" value="<?= htmlspecialchars($filters['date_to'], ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit">Filter</button>
        <a href="transactions.php">Reset</a>
    </form>

    <p>
        <strong>Income:</strong> <?= number_format($totalIncome, 2) ?> |
        <strong>Expense:</strong> <?= number_format($totalExpense, 2) ?> |
        <strong>Balance:</strong> <?= number_format($netBalance, 2) ?>
    </p>

    <?php if (empty($transactions)): ?>
        <p>No transactions found. <a href="transactions.php?action=create">Add your first transaction</a>.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $transaction): ?>
                    <tr>
                        <td><?= htmlspecialchars($transaction['transaction_date'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(ucfirst($transaction['type']), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($transaction['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($transaction['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format((float) $transaction['amount'], 2) ?></td>
                        <td>
                            <a href="transactions.php?action=edit&id=<?= (int) $transaction['id'] ?>">Edit</a>
                            <form
                                action="transactions.php"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Delete this transaction?');"
                            >
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $transaction['id'] ?>">
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
