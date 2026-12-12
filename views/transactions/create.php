<?php
/** @var string $csrfToken */
/** @var array<int, string> $errors */
/** @var array{type: string, category_id: string, amount: string, transaction_date: string, description: string} $old */
/** @var array<int, array{id: int, name: string, type: string}> $categories */
$pageTitle = 'Add Transaction - Expense Tracker';
require __DIR__ . '/../header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Add Transaction</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (empty($categories)): ?>
                    <div class="alert alert-warning mb-0">
                        You need at least one category before adding a transaction.
                        <a href="categories.php?action=create" class="alert-link">Create a category</a>.
                    </div>
                <?php else: ?>
                    <form action="transactions.php?action=create" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                        <div class="mb-3">
                            <label for="type" class="form-label">Type</label>
                            <select id="type" name="type" class="form-select" required>
                                <option value="expense" <?= $old['type'] === 'expense' ? 'selected' : '' ?>>Expense</option>
                                <option value="income" <?= $old['type'] === 'income' ? 'selected' : '' ?>>Income</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select id="category_id" name="category_id" class="form-select" required>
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

                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount</label>
                            <input
                                type="number"
                                class="form-control"
                                id="amount"
                                name="amount"
                                step="0.01"
                                min="0.01"
                                value="<?= htmlspecialchars($old['amount'], ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="transaction_date" class="form-label">Date</label>
                            <input
                                type="date"
                                class="form-control"
                                id="transaction_date"
                                name="transaction_date"
                                value="<?= htmlspecialchars($old['transaction_date'], ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description (optional)</label>
                            <input
                                type="text"
                                class="form-control"
                                id="description"
                                name="description"
                                maxlength="255"
                                value="<?= htmlspecialchars($old['description'], ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="e.g., Lunch, Monthly rent"
                            >
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Add Transaction</button>
                            <a href="transactions.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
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
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../footer.php'; ?>
