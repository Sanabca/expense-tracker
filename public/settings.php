<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

requireLogin();

$userId = currentUserId();
$csrfToken = csrfToken();
$profileErrors = [];
$passwordErrors = [];

$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);

$stmt = $pdo->prepare('SELECT id, name, email, password FROM users WHERE id = :id');
$stmt->execute(['id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: logout.php');
    exit;
}

$oldProfile = [
    'name' => $user['name'],
    'email' => $user['email'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'update_profile') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        $oldProfile['name'] = $name;
        $oldProfile['email'] = $email;

        if (!verifyCsrfToken($token)) {
            $profileErrors[] = 'Invalid CSRF token.';
        }

        if ($name === '') {
            $profileErrors[] = 'Name is required.';
        } elseif (mb_strlen($name) > 255) {
            $profileErrors[] = 'Name must be less than 255 characters.';
        }

        if ($email === '') {
            $profileErrors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $profileErrors[] = 'Email must be a valid email address.';
        }

        if (empty($profileErrors)) {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id != :id');
            $stmt->execute(['email' => $email, 'id' => $userId]);

            if ($stmt->fetch()) {
                $profileErrors[] = 'An account with this email already exists.';
            } else {
                $stmt = $pdo->prepare('UPDATE users SET name = :name, email = :email WHERE id = :id');
                $stmt->execute([
                    'name' => $name,
                    'email' => $email,
                    'id' => $userId,
                ]);

                $_SESSION['user_name'] = $name;
                $_SESSION['flash_success'] = 'Profile updated successfully.';
                header('Location: settings.php');
                exit;
            }
        }
    } elseif ($postAction === 'update_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!verifyCsrfToken($token)) {
            $passwordErrors[] = 'Invalid CSRF token.';
        }

        if ($currentPassword === '') {
            $passwordErrors[] = 'Current password is required.';
        } elseif (!password_verify($currentPassword, $user['password'])) {
            $passwordErrors[] = 'Current password is incorrect.';
        }

        if ($newPassword === '') {
            $passwordErrors[] = 'New password is required.';
        } elseif (mb_strlen($newPassword) > 255) {
            $passwordErrors[] = 'New password must be less than 255 characters.';
        } elseif (mb_strlen($newPassword) < 8) {
            $passwordErrors[] = 'New password must be at least 8 characters.';
        } elseif ($newPassword !== $confirmPassword) {
            $passwordErrors[] = 'New password and confirmation do not match.';
        }

        if (empty($passwordErrors)) {
            $stmt = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
            $stmt->execute([
                'password' => password_hash($newPassword, PASSWORD_DEFAULT),
                'id' => $userId,
            ]);

            session_regenerate_id(true);
            $_SESSION['flash_success'] = 'Password updated successfully.';
            header('Location: settings.php');
            exit;
        }
    }
}

require_once __DIR__ . '/../views/settings/index.php';
