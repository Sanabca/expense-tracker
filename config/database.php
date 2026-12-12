<?php

$host = '127.0.0.1';
$db   = 'expense_tracker';
$user = 'root';
$pass = ''; // XAMPP me default password empty hota hai

$dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // SQL error par exception throw karega
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Result associative array me milega
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Real prepared statements use karega
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Development me error dekhne ke liye:
    die('Database connection failed: ' . $e->getMessage());
}