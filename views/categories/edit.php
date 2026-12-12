<?php
/** @var string $csrfToken */
/** @var array<int, string> $errors */
/** @var array{name: string, type: string} $old */
/** @var int $categoryId */
$pageTitle = 'Edit Category - Expense Tracker';
require __DIR__ . '/../header.php';
?>

    <h2>Edit Category</h2>

    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="categories.php?action=edit&id=<?= (int) $categoryId ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

        <div>
            <label for="name">Category Name</label><br>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8') ?>"
                maxlength="255"
                required
            >
        </div>
        <br>

        <div>
            <label for="type">Type</label><br>
            <select id="type" name="type" required>
                <option value="expense" <?= $old['type'] === 'expense' ? 'selected' : '' ?>>Expense</option>
                <option value="income" <?= $old['type'] === 'income' ? 'selected' : '' ?>>Income</option>
            </select>
        </div>
        <br>

        <button type="submit">Update Category</button>
        <a href="categories.php">Cancel</a>
    </form>
<?php require __DIR__ . '/../footer.php'; ?>
