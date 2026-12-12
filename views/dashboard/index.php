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
$pageTitle = 'Dashboard - Expense Tracker';
require __DIR__ . '/../header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="mb-1">Welcome, <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></h2>
        <p class="text-muted mb-0">Overview for <?= htmlspecialchars($selectedMonthLabel, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="transactions.php?action=create" class="btn btn-primary">+ Add Transaction</a>
        <a href="categories.php?action=create" class="btn btn-outline-secondary">+ Add Category</a>
    </div>
</div>

<form action="index.php" method="GET" class="row g-2 align-items-end mb-4">
    <div class="col-auto">
        <label for="month" class="form-label mb-1">Select Month</label>
        <input type="month" class="form-control" id="month" name="month" value="<?= htmlspecialchars($selectedMonth, ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">View</button>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-success shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-subtitle text-muted mb-2">Total Income (<?= htmlspecialchars($selectedMonthLabel, ENT_QUOTES, 'UTF-8') ?>)</h6>
                <h3 class="card-title text-success mb-0"><?= number_format($monthlyIncome, 2) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-danger shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-subtitle text-muted mb-2">Total Expenses (<?= htmlspecialchars($selectedMonthLabel, ENT_QUOTES, 'UTF-8') ?>)</h6>
                <h3 class="card-title text-danger mb-0"><?= number_format($monthlyExpense, 2) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-primary shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-subtitle text-muted mb-2">Net Balance (<?= htmlspecialchars($selectedMonthLabel, ENT_QUOTES, 'UTF-8') ?>)</h6>
                <h3 class="card-title <?= $monthlyBalance < 0 ? 'text-danger' : 'text-dark' ?> mb-0">
                    <?= number_format($monthlyBalance, 2) ?>
                </h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <span class="fw-semibold">All-Time Summary</span>
        <div class="d-flex flex-wrap gap-4">
            <span>Income: <strong class="text-success"><?= number_format($allTimeIncome, 2) ?></strong></span>
            <span>Expenses: <strong class="text-danger"><?= number_format($allTimeExpense, 2) ?></strong></span>
            <span>
                Balance:
                <strong class="<?= $allTimeBalance < 0 ? 'text-danger' : 'text-dark' ?>">
                    <?= number_format($allTimeBalance, 2) ?>
                </strong>
            </span>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                Spending by Category (<?= htmlspecialchars($selectedMonthLabel, ENT_QUOTES, 'UTF-8') ?>)
            </div>
            <div class="card-body">
                <?php if (empty($categoryBreakdown)): ?>
                    <p class="text-muted mb-0">No expenses recorded for this month.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end">Share</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categoryBreakdown as $row): ?>
                                    <?php
                                    $catTotal = (float) $row['total'];
                                    $percent = $monthlyExpense > 0 ? ($catTotal / $monthlyExpense) * 100 : 0;
                                    ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($row['category_name'], ENT_QUOTES, 'UTF-8') ?>
                                            <div class="progress mt-1" style="height: 5px;">
                                                <div
                                                    class="progress-bar bg-danger"
                                                    role="progressbar"
                                                    style="width: <?= number_format($percent, 1, '.', '') ?>%;"
                                                ></div>
                                            </div>
                                        </td>
                                        <td class="text-end"><?= number_format($catTotal, 2) ?></td>
                                        <td class="text-end"><?= number_format($percent, 1) ?>%</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Recent Transactions</span>
                <a href="transactions.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($recentTransactions)): ?>
                    <p class="text-muted mb-0">
                        No transactions yet. <a href="transactions.php?action=create">Add your first transaction</a>.
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentTransactions as $transaction): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($transaction['transaction_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <span class="badge <?= $transaction['type'] === 'income' ? 'bg-success' : 'bg-danger' ?>">
                                                <?= htmlspecialchars(ucfirst($transaction['type']), ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($transaction['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string) ($transaction['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-end fw-semibold"><?= number_format((float) $transaction['amount'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../footer.php'; ?>
