<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,  // JS (document.cookie) session cookie read nahi kar payega
        'samesite' => 'Lax', // Cross-site POST requests par cookie nahi jayegi
    ]);
    session_start();
}

function requireGuest(): void
{
    if (!empty($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}

function requireLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function currentUserId(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function currentUserName(?PDO $pdo = null): string
{
    if (!empty($_SESSION['user_name'])) {
        return (string) $_SESSION['user_name'];
    }

    $userId = currentUserId();
    if ($userId !== null && $pdo !== null) {
        $stmt = $pdo->prepare('SELECT name FROM users WHERE id = :id');
        $stmt->execute(['id' => $userId]);
        $name = $stmt->fetchColumn();
        if (is_string($name) && $name !== '') {
            $_SESSION['user_name'] = $name;
            return $name;
        }
    }

    return 'User';
}