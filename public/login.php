<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

$csrfToken = csrfToken();

$db  = 'expense_tracker';
$host = '127.0.0.1';
$username = 'root';
$pass = '';

$dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";
$pdo = new PDO($dsn, $username, $pass);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!verifyCsrfToken($token)) {
        $errors[] = "Invalid CSRF token.";
    }
    
    if ($email == '') {
        $errors[] = "Email is required.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email must be a valid email address.";
    }

    if ($password == '') {
        $errors[] = "Password is required.";
    } else if (mb_strlen($password) > 255) {
        $errors[] = "Password must be less than 255 characters.";
    } else if (mb_strlen($password) < 8) {
        $errors[] = "Password must be atleast 8 characters.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT * FROM users where email = :email');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $errors[] =  "Logged in";
        } else {
            $errors[] =  "Invalid email or password.";
        }
    } else {
        $errors[] =  "Something went wrong";
    }
}

require_once __DIR__ . '/../views/auth/login.php';
