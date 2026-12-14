<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

requireGuest();

$csrfToken = csrfToken();
$errors = [];
$old = ['email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $old['email'] = $email;
    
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

        if ($user && !empty($user['password']) && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = (string) $user['name'];

            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Invalid email or password.";
        }
    }
}

require_once __DIR__ . '/../views/auth/login.php';
