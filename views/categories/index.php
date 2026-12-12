<?php
/** @var string $csrfToken */
/** @var array<int, string> $errors */
/** @var ?string $flashSuccess */
/** @var array<int, array{id: int, name: string, user_id: int, type: string, created_at: string}> $categories */
$pageTitle = 'Categories - Expense Tracker';
require __DIR__ . '/../header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Categories</h2>
    <a href="categories.php?action=create" class="btn btn-primary">+ Add Category</a>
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

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (empty($categories)): ?>
            <p class="text-muted mb-0">
                No categories yet. <a href="categories.php?action=create">Add your first category</a>.
            </p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td class="fw-medium"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="badge <?= $category['type'] === 'income' ? 'bg-success' : 'bg-danger' ?>">
                                        <?= htmlspecialchars(ucfirst($category['type']), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($category['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-end">
                                    <a href="categories.php?action=edit&id=<?= (int) $category['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>
                                    <form
                                        action="categories.php"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Delete this category?');"
                                    >
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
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
