<?php
/** @var string $userName */
/** @var string $selectedMonth */
/** @var string $selectedMonthLabel */
/** @var float $monthlyIncome */
/** @var float $monthlyExpense */
/** @var float $monthlyBalance */
/** @var float $allTimeIncome */
/** @var float $allTimeExpense */
/** @var float $allTimeBalance */
/** @var array<int, array{category_name: string, total: string}> $categoryBreakdown */
/** @var array<int, array{id: int, type: string, amount: string, description: ?string, transaction_date: string, category_name: string}> $recentTransactions */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Expense Tracker</title>
</head>
<body>
    <nav>
        <a href="index.php">Dashboard</a> |
        <a href="transactions.php">Transactions</a> |
        <a href="categories.php">Categories</a> |
        <a href="logout.php">Logout</a>
    </nav>

    <h2>Welcome, <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></h2>

    <p>
        <a href="transactions.php?action=create">+ Add Transaction</a> |
        <a href="categories.php?action=create">+ Add Category</a>
    </p>

    <form action="index.php" method="GET">
        <label for="month">Month:</label>
        <input type="month" id="month" name="month" value="<?= htmlspecialchars($selectedMonth, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">View</button>
    </form>

    <h3>Summary for <?= htmlspecialchars($selectedMonthLabel, ENT_QUOTES, 'UTF-8') ?></h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Total Income</th>
                <th>Total Expenses</th>
                <th>Net Balance</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="color: green;"><?= number_format($monthlyIncome, 2) ?></td>
                <td style="color: red;"><?= number_format($monthlyExpense, 2) ?></td>
                <td style="color: <?= $monthlyBalance < 0 ? 'red' : 'black' ?>;">
                    <strong><?= number_format($monthlyBalance, 2) ?></strong>
                </td>
            </tr>
        </tbody>
    </table>

    <h3>All-Time Summary</h3>
    <p>
        <strong>Income:</strong> <?= number_format($allTimeIncome, 2) ?> |
        <strong>Expenses:</strong> <?= number_format($allTimeExpense, 2) ?> |
        <strong>Net Balance:</strong>
        <span style="color: <?= $allTimeBalance < 0 ? 'red' : 'black' ?>;">
            <?= number_format($allTimeBalance, 2) ?>
        </span>
    </p>

    <hr>

    <h3>Spending by Category (<?= htmlspecialchars($selectedMonthLabel, ENT_QUOTES, 'UTF-8') ?>)</h3>
    <?php if (empty($categoryBreakdown)): ?>
        <p>No expenses recorded for this month.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Amount</th>
                    <th>Share</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categoryBreakdown as $row): ?>
                    <?php
                    $catTotal = (float) $row['total'];
                    $percent = $monthlyExpense > 0 ? ($catTotal / $monthlyExpense) * 100 : 0;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format($catTotal, 2) ?></td>
                        <td><?= number_format($percent, 1) ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <hr>

    <h3>Recent Transactions</h3>
    <?php if (empty($recentTransactions)): ?>
        <p>No transactions yet. <a href="transactions.php?action=create">Add your first transaction</a>.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentTransactions as $transaction): ?>
                    <tr>
                        <td><?= htmlspecialchars($transaction['transaction_date'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(ucfirst($transaction['type']), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($transaction['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($transaction['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format((float) $transaction['amount'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p><a href="transactions.php">View all transactions</a></p>
    <?php endif; ?>
</body>
</html>
