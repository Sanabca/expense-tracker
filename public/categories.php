<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

requireLogin();

$userId = currentUserId();
$csrfToken = csrfToken();
$errors = [];
$action = $_GET['action'] ?? 'index';

$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);

if ($action === 'create') {
    $old = [
        'name' => '',
        'type' => 'expense',
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? null;
        $name = trim($_POST['name'] ?? '');
        $type = $_POST['type'] ?? '';

        $old['name'] = $name;
        $old['type'] = $type;

        if (!verifyCsrfToken($token)) {
            $errors[] = 'Invalid CSRF token.';
        }

        if ($name === '') {
            $errors[] = 'Category name is required.';
        } elseif (mb_strlen($name) > 255) {
            $errors[] = 'Category name must be less than 255 characters.';
        }

        if (!in_array($type, ['expense', 'income'], true)) {
            $errors[] = 'Category type must be expense or income.';
        }

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO categories (name, user_id, type) VALUES (:name, :user_id, :type)'
                );
                $stmt->execute([
                    'name' => $name,
                    'user_id' => $userId,
                    'type' => $type,
                ]);

                $_SESSION['flash_success'] = 'Category added successfully.';
                header('Location: categories.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $errors[] = 'A category with this name and type already exists.';
                } else {
                    throw $e;
                }
            }
        }
    }

    require_once __DIR__ . '/../views/categories/create.php';
    exit;
}

if ($action === 'edit') {
    $categoryId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$categoryId) {
        header('Location: categories.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, name, type FROM categories WHERE id = :id AND user_id = :user_id');
    $stmt->execute(['id' => $categoryId, 'user_id' => $userId]);
    $category = $stmt->fetch();

    if (!$category) {
        header('Location: categories.php');
        exit;
    }

    $old = [
        'name' => $category['name'],
        'type' => $category['type'],
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? null;
        $name = trim($_POST['name'] ?? '');
        $type = $_POST['type'] ?? '';

        $old['name'] = $name;
        $old['type'] = $type;

        if (!verifyCsrfToken($token)) {
            $errors[] = 'Invalid CSRF token.';
        }

        if ($name === '') {
            $errors[] = 'Category name is required.';
        } elseif (mb_strlen($name) > 255) {
            $errors[] = 'Category name must be less than 255 characters.';
        }

        if (!in_array($type, ['expense', 'income'], true)) {
            $errors[] = 'Category type must be expense or income.';
        }

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare(
                    'UPDATE categories SET name = :name, type = :type WHERE id = :id AND user_id = :user_id'
                );
                $stmt->execute([
                    'name' => $name,
                    'type' => $type,
                    'id' => $categoryId,
                    'user_id' => $userId,
                ]);

                $_SESSION['flash_success'] = 'Category updated successfully.';
                header('Location: categories.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $errors[] = 'A category with this name and type already exists.';
                } else {
                    throw $e;
                }
            }
        }
    }

    require_once __DIR__ . '/../views/categories/edit.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    $postAction = $_POST['action'] ?? '';

    if (!verifyCsrfToken($token)) {
        $errors[] = 'Invalid CSRF token.';
    } elseif ($postAction === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $errors[] = 'Invalid category ID.';
        } else {
            try {
                $stmt = $pdo->prepare('DELETE FROM categories WHERE id = :id AND user_id = :user_id');
                $stmt->execute(['id' => $id, 'user_id' => $userId]);
                $_SESSION['flash_success'] = 'Category deleted successfully.';
                header('Location: categories.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $errors[] = 'Cannot delete this category because it is used by existing transactions.';
                } else {
                    throw $e;
                }
            }
        }
    } else {
        $errors[] = 'Invalid action.';
    }
}

$stmt = $pdo->prepare(
    'SELECT id, name, user_id, type, created_at FROM categories WHERE user_id = :user_id ORDER BY type ASC, name ASC'
);
$stmt->execute(['user_id' => $userId]);
$categories = $stmt->fetchAll();

require_once __DIR__ . '/../views/categories/index.php';
