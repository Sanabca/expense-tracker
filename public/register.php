<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

requireGuest();

$csrfToken = csrfToken();

$errors = [];
$old = [
    'name'  => '',
    'email' => '',
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token            = $_POST['csrf_token'] ?? null;
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $old['name']  = $name;
    $old['email'] = $email;

    if (!verifyCsrfToken($token)) {
        $errors[] = "Invalid CSRF token.";
    }

    if ($name == '') {
        $errors[] = "Name is required.";
    } else if (mb_strlen($name) > 255) {
        $errors[] = "Name must be less than 255 characters.";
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
    } elseif ($password !== $confirm_password) {
        $errors[] = "Password and Confirm Password must match.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);

        if ($stmt->fetch()) {
            $errors[] = "An account with this email already exists.";
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (:name, :email, :password)');
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ]);

            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;

            header('Location: index.php');
            exit;
        }
    }
}
require __DIR__ . '/../views/auth/register.php';
