<?php
/** @var string $csrfToken */
/** @var array<int, string> $errors */
/** @var array{name: string, type: string} $old */
/** @var int $categoryId */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category - Expense Tracker</title>
</head>
<body>
    <nav>
        <a href="index.php">Dashboard</a> |
        <a href="transactions.php">Transactions</a> |
        <a href="categories.php">Categories</a> |
        <a href="logout.php">Logout</a>
    </nav>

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
</body>
</html>
