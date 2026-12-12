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
$pageTitle = 'Transactions - Expense Tracker';
require __DIR__ . '/../header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Transactions</h2>
    <a href="transactions.php?action=create" class="btn btn-primary">+ Add Transaction</a>
</div>

<?php if (!empty($flashSuccess)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="transactions.php" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label for="type" class="form-label mb-1">Type</label>
                <select id="type" name="type" class="form-select">
                    <option value="">All</option>
                    <option value="expense" <?= $filters['type'] === 'expense' ? 'selected' : '' ?>>Expense</option>
                    <option value="income" <?= $filters['type'] === 'income' ? 'selected' : '' ?>>Income</option>
                </select>
            </div>

            <div class="col-md-3">
                <label for="category_id" class="form-label mb-1">Category</label>
                <select id="category_id" name="category_id" class="form-select">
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
            </div>

            <div class="col-md-2">
                <label for="date_from" class="form-label mb-1">From</label>
                <input type="date" class="form-control" id="date_from" name="date_from" value="<?= htmlspecialchars($filters['date_from'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-2">
                <label for="date_to" class="form-label mb-1">To</label>
                <input type="date" class="form-control" id="date_to" name="date_to" value="<?= htmlspecialchars($filters['date_to'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Filter</button>
                <a href="transactions.php" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-success shadow-sm">
            <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                <span class="text-muted small">Income</span>
                <strong class="text-success"><?= number_format($totalIncome, 2) ?></strong>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-danger shadow-sm">
            <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                <span class="text-muted small">Expense</span>
                <strong class="text-danger"><?= number_format($totalExpense, 2) ?></strong>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-primary shadow-sm">
            <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                <span class="text-muted small">Balance</span>
                <strong class="<?= $netBalance < 0 ? 'text-danger' : 'text-dark' ?>">
                    <?= number_format($netBalance, 2) ?>
                </strong>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (empty($transactions)): ?>
            <p class="text-muted mb-0">
                No transactions found. <a href="transactions.php?action=create">Add your first transaction</a>.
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
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $transaction): ?>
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
                                <td class="text-end">
                                    <a href="transactions.php?action=edit&id=<?= (int) $transaction['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>
                                    <form
                                        action="transactions.php"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Delete this transaction?');"
                                    >
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $transaction['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../footer.php'; ?>
