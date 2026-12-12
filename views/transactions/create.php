<?php
/** @var string $csrfToken */
/** @var array<int, string> $errors */
/** @var array{type: string, category_id: string, amount: string, transaction_date: string, description: string} $old */
/** @var array<int, array{id: int, name: string, type: string}> $categories */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Transaction - Expense Tracker</title>
</head>
<body>
    <nav>
        <a href="index.php">Dashboard</a> |
        <a href="transactions.php">Transactions</a> |
        <a href="categories.php">Categories</a> |
        <a href="logout.php">Logout</a>
    </nav>

    <h2>Add Transaction</h2>

    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (empty($categories)): ?>
        <p>You need at least one category before adding a transaction. <a href="categories.php?action=create">Create a category</a>.</p>
    <?php else: ?>
        <form action="transactions.php?action=create" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <div>
                <label for="type">Type</label><br>
                <select id="type" name="type" required>
                    <option value="expense" <?= $old['type'] === 'expense' ? 'selected' : '' ?>>Expense</option>
                    <option value="income" <?= $old['type'] === 'income' ? 'selected' : '' ?>>Income</option>
                </select>
            </div>
            <br>

            <div>
                <label for="category_id">Category</label><br>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= (int) $category['id'] ?>"
                            data-type="<?= htmlspecialchars($category['type'], ENT_QUOTES, 'UTF-8') ?>"
                            <?= $old['category_id'] === (string) $category['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($category['name'] . ' (' . ucfirst($category['type']) . ')', ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <br>

            <div>
                <label for="amount">Amount</label><br>
                <input
                    type="number"
                    id="amount"
                    name="amount"
                    step="0.01"
                    min="0.01"
                    value="<?= htmlspecialchars($old['amount'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>
            <br>

            <div>
                <label for="transaction_date">Date</label><br>
                <input
                    type="date"
                    id="transaction_date"
                    name="transaction_date"
                    value="<?= htmlspecialchars($old['transaction_date'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>
            <br>

            <div>
                <label for="description">Description (optional)</label><br>
                <input
                    type="text"
                    id="description"
                    name="description"
                    maxlength="255"
                    value="<?= htmlspecialchars($old['description'], ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="e.g., Lunch, Monthly rent"
                >
            </div>
            <br>

            <button type="submit">Add Transaction</button>
            <a href="transactions.php">Cancel</a>
        </form>

        <script>
            (function () {
                const typeSelect = document.getElementById('type');
                const categorySelect = document.getElementById('category_id');

                function filterCategories() {
                    const selectedType = typeSelect.value;
                    let selectedVisible = false;

                    Array.from(categorySelect.options).forEach(function (option) {
                        if (!option.value) return;
                        const matches = option.dataset.type === selectedType;
                        option.hidden = !matches;
                        option.disabled = !matches;
                        if (matches && option.selected) {
                            selectedVisible = true;
                        }
                    });

                    if (!selectedVisible) {
                        categorySelect.value = '';
                    }
                }

                typeSelect.addEventListener('change', filterCategories);
                filterCategories();
            })();
        </script>
    <?php endif; ?>
</body>
</html>
