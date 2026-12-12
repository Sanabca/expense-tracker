<?php
/** @var string $csrfToken */
/** @var array<int, string> $errors */
/** @var ?string $flashSuccess */
/** @var array<int, array{id: int, name: string, user_id: int, type: string, created_at: string}> $categories */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Expense Tracker</title>
</head>
<body>
    <nav>
        <a href="index.php">Dashboard</a> |
        <a href="transactions.php">Transactions</a> |
        <a href="categories.php">Categories</a> |
        <a href="logout.php">Logout</a>
    </nav>

    <h2>Categories</h2>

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

    <p><a href="categories.php?action=create">+ Add Category</a></p>

    <?php if (empty($categories)): ?>
        <p>No categories yet. <a href="categories.php?action=create">Add your first category</a>.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(ucfirst($category['type']), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($category['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="categories.php?action=edit&id=<?= (int) $category['id'] ?>">Edit</a>
                            <form
                                action="categories.php"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Delete this category?');"
                            >
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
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
