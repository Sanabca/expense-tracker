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
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            padding: 0;
            background: #f6f8fa;
            color: #1f2328;
            line-height: 1.5;
        }
        header {
            background: #1f2328;
            color: #ffffff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        header .brand {
            font-weight: 700;
            font-size: 1.1rem;
            color: #ffffff;
            text-decoration: none;
        }
        header nav {
            display: flex;
            gap: 16px;
            align-items: center;
        }
        header nav a {
            color: #d0d7de;
            text-decoration: none;
            font-size: 0.95rem;
        }
        header nav a:hover,
        header nav a.active {
            color: #ffffff;
            text-decoration: underline;
        }
        header nav .user-name {
            color: #8b949e;
            font-size: 0.9rem;
            margin-left: 8px;
        }
        main.container {
            max-width: 960px;
            margin: 24px auto;
            padding: 24px;
            background: #ffffff;
            border: 1px solid #d0d7de;
            border-radius: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
        }
        th, td {
            border: 1px solid #d0d7de;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background: #f6f8fa;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="date"],
        input[type="month"],
        select {
            padding: 6px 8px;
            border: 1px solid #d0d7de;
            border-radius: 4px;
            font-size: 0.95rem;
        }
        button {
            padding: 6px 14px;
            background: #1f883d;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.95rem;
        }
        button:hover {
            background: #1a7f37;
        }
        footer {
            max-width: 960px;
            margin: 0 auto 24px;
            padding: 0 24px;
            color: #656d76;
            font-size: 0.85rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <a class="brand" href="index.php">Expense Tracker</a>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <nav>
                <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Dashboard</a>
                <a href="transactions.php" class="<?= $currentPage === 'transactions.php' ? 'active' : '' ?>">Transactions</a>
                <a href="categories.php" class="<?= $currentPage === 'categories.php' ? 'active' : '' ?>">Categories</a>
                <span class="user-name">Hi, <?= htmlspecialchars(currentUserName($pdo ?? null), ENT_QUOTES, 'UTF-8') ?></span>
                <a href="logout.php">Logout</a>
            </nav>
        <?php endif; ?>
    </header>
    <main class="container">
