<?php
require_once __DIR__ . '/../includes/auth.php';

requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Expense Tracker</title>
</head>
<body>
    <h2>Welcome! You are logged in (User ID: <?= currentUserId() ?>)</h2>
    <p>
        <a href="transactions.php">Transactions</a> |
        <a href="categories.php">Manage Categories</a> |
        <a href="logout.php">Logout</a>
    </p>
</body>
</html>