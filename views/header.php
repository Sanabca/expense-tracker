<?php
/** @var ?string $pageTitle */
$title = $pageTitle ?? 'Expense Tracker';
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Expense Tracker</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'transactions.php' ? 'active' : '' ?>" href="transactions.php">Transactions</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'categories.php' ? 'active' : '' ?>" href="categories.php">Categories</a>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center gap-3">
                        <span class="navbar-text text-light">
                            Hi, <?= htmlspecialchars(currentUserName($pdo ?? null), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </nav>
    <main class="container py-4 flex-grow-1">
