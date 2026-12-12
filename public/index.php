<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$userId = currentUserId();

// Selected month (YYYY-MM), defaults to current month
$selectedMonth = $_GET['month'] ?? date('Y-m');
$monthObj = DateTimeImmutable::createFromFormat('Y-m', (string) $selectedMonth);
if (!$monthObj || $monthObj->format('Y-m') !== $selectedMonth) {
    $selectedMonth = date('Y-m');
    $monthObj = new DateTimeImmutable('first day of this month');
}

$monthStart = $monthObj->format('Y-m-01');
$monthEnd = $monthObj->format('Y-m-t');
$selectedMonthLabel = $monthObj->format('F Y');

// Current user's name
$stmt = $pdo->prepare('SELECT name FROM users WHERE id = :id');
$stmt->execute(['id' => $userId]);
$userName = (string) ($stmt->fetchColumn() ?: 'User');

// All-time totals
$stmt = $pdo->prepare(
    "SELECT
        COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS total_income,
        COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS total_expense
     FROM transactions
     WHERE user_id = :user_id"
);
$stmt->execute(['user_id' => $userId]);
$allTime = $stmt->fetch();

$allTimeIncome = (float) ($allTime['total_income'] ?? 0);
$allTimeExpense = (float) ($allTime['total_expense'] ?? 0);
$allTimeBalance = $allTimeIncome - $allTimeExpense;

// Selected month totals
$stmt = $pdo->prepare(
    "SELECT
        COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS total_income,
        COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS total_expense
     FROM transactions
     WHERE user_id = :user_id
       AND transaction_date >= :month_start
       AND transaction_date <= :month_end"
);
$stmt->execute([
    'user_id' => $userId,
    'month_start' => $monthStart,
    'month_end' => $monthEnd,
]);
$monthly = $stmt->fetch();

$monthlyIncome = (float) ($monthly['total_income'] ?? 0);
$monthlyExpense = (float) ($monthly['total_expense'] ?? 0);
$monthlyBalance = $monthlyIncome - $monthlyExpense;

// Expense breakdown by category for selected month
$stmt = $pdo->prepare(
    "SELECT c.name AS category_name, COALESCE(SUM(t.amount), 0) AS total
     FROM transactions t
     INNER JOIN categories c ON c.id = t.category_id
     WHERE t.user_id = :user_id
       AND t.type = 'expense'
       AND t.transaction_date >= :month_start
       AND t.transaction_date <= :month_end
     GROUP BY c.id, c.name
     ORDER BY total DESC"
);
$stmt->execute([
    'user_id' => $userId,
    'month_start' => $monthStart,
    'month_end' => $monthEnd,
]);
$categoryBreakdown = $stmt->fetchAll();

// Latest 5 transactions
$stmt = $pdo->prepare(
    'SELECT t.id, t.type, t.amount, t.description, t.transaction_date, c.name AS category_name
     FROM transactions t
     INNER JOIN categories c ON c.id = t.category_id
     WHERE t.user_id = :user_id
     ORDER BY t.transaction_date DESC, t.id DESC
     LIMIT 5'
);
$stmt->execute(['user_id' => $userId]);
$recentTransactions = $stmt->fetchAll();

require_once __DIR__ . '/../views/dashboard/index.php';
