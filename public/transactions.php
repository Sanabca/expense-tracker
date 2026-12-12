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

function fetchUserCategories(PDO $pdo, int $userId): array
{
    $stmt = $pdo->prepare(
        'SELECT id, name, type FROM categories WHERE user_id = :user_id ORDER BY type ASC, name ASC'
    );
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll();
}

function validateTransactionInput(PDO $pdo, int $userId, array $input, array &$errors): ?array
{
    $type = $input['type'] ?? '';
    $categoryId = filter_var($input['category_id'] ?? null, FILTER_VALIDATE_INT);
    $amountRaw = trim((string) ($input['amount'] ?? ''));
    $transactionDate = trim((string) ($input['transaction_date'] ?? ''));
    $description = trim((string) ($input['description'] ?? ''));

    if (!in_array($type, ['expense', 'income'], true)) {
        $errors[] = 'Type must be expense or income.';
    }

    if (!$categoryId) {
        $errors[] = 'Please select a category.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, type FROM categories WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute(['id' => $categoryId, 'user_id' => $userId]);
        $category = $stmt->fetch();

        if (!$category) {
            $errors[] = 'Selected category does not exist.';
        } elseif (in_array($type, ['expense', 'income'], true) && $category['type'] !== $type) {
            $errors[] = 'Selected category does not match the transaction type.';
        }
    }

    if ($amountRaw === '' || !is_numeric($amountRaw)) {
        $errors[] = 'Amount must be a valid number.';
    } else {
        $amount = (float) $amountRaw;
        if ($amount <= 0) {
            $errors[] = 'Amount must be greater than 0.';
        } elseif ($amount > 99999999.99) {
            $errors[] = 'Amount is too large.';
        }
    }

    $dateObj = DateTimeImmutable::createFromFormat('Y-m-d', $transactionDate);
    if ($transactionDate === '' || !$dateObj || $dateObj->format('Y-m-d') !== $transactionDate) {
        $errors[] = 'Please enter a valid date (YYYY-MM-DD).';
    }

    if (mb_strlen($description) > 255) {
        $errors[] = 'Description must be less than 255 characters.';
    }

    if (!empty($errors)) {
        return null;
    }

    return [
        'type' => $type,
        'category_id' => (int) $categoryId,
        'amount' => number_format((float) $amountRaw, 2, '.', ''),
        'transaction_date' => $transactionDate,
        'description' => $description !== '' ? $description : null,
    ];
}

if ($action === 'create') {
    $categories = fetchUserCategories($pdo, $userId);
    $old = [
        'type' => 'expense',
        'category_id' => '',
        'amount' => '',
        'transaction_date' => date('Y-m-d'),
        'description' => '',
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? null;
        $old = [
            'type' => (string) ($_POST['type'] ?? 'expense'),
            'category_id' => (string) ($_POST['category_id'] ?? ''),
            'amount' => trim((string) ($_POST['amount'] ?? '')),
            'transaction_date' => trim((string) ($_POST['transaction_date'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];

        if (!verifyCsrfToken($token)) {
            $errors[] = 'Invalid CSRF token.';
        } else {
            $data = validateTransactionInput($pdo, $userId, $_POST, $errors);
            if ($data !== null) {
                $stmt = $pdo->prepare(
                    'INSERT INTO transactions (user_id, category_id, type, amount, description, transaction_date)
                     VALUES (:user_id, :category_id, :type, :amount, :description, :transaction_date)'
                );
                $stmt->execute([
                    'user_id' => $userId,
                    'category_id' => $data['category_id'],
                    'type' => $data['type'],
                    'amount' => $data['amount'],
                    'description' => $data['description'],
                    'transaction_date' => $data['transaction_date'],
                ]);

                $_SESSION['flash_success'] = 'Transaction added successfully.';
                header('Location: transactions.php');
                exit;
            }
        }
    }

    require_once __DIR__ . '/../views/transactions/create.php';
    exit;
}

if ($action === 'edit') {
    $transactionId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$transactionId) {
        header('Location: transactions.php');
        exit;
    }

    $stmt = $pdo->prepare(
        'SELECT id, category_id, type, amount, description, transaction_date
         FROM transactions
         WHERE id = :id AND user_id = :user_id'
    );
    $stmt->execute(['id' => $transactionId, 'user_id' => $userId]);
    $transaction = $stmt->fetch();

    if (!$transaction) {
        header('Location: transactions.php');
        exit;
    }

    $categories = fetchUserCategories($pdo, $userId);
    $old = [
        'type' => $transaction['type'],
        'category_id' => (string) $transaction['category_id'],
        'amount' => (string) $transaction['amount'],
        'transaction_date' => $transaction['transaction_date'],
        'description' => (string) ($transaction['description'] ?? ''),
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? null;
        $old = [
            'type' => (string) ($_POST['type'] ?? 'expense'),
            'category_id' => (string) ($_POST['category_id'] ?? ''),
            'amount' => trim((string) ($_POST['amount'] ?? '')),
            'transaction_date' => trim((string) ($_POST['transaction_date'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];

        if (!verifyCsrfToken($token)) {
            $errors[] = 'Invalid CSRF token.';
        } else {
            $data = validateTransactionInput($pdo, $userId, $_POST, $errors);
            if ($data !== null) {
                $stmt = $pdo->prepare(
                    'UPDATE transactions
                     SET category_id = :category_id,
                         type = :type,
                         amount = :amount,
                         description = :description,
                         transaction_date = :transaction_date
                     WHERE id = :id AND user_id = :user_id'
                );
                $stmt->execute([
                    'category_id' => $data['category_id'],
                    'type' => $data['type'],
                    'amount' => $data['amount'],
                    'description' => $data['description'],
                    'transaction_date' => $data['transaction_date'],
                    'id' => $transactionId,
                    'user_id' => $userId,
                ]);

                $_SESSION['flash_success'] = 'Transaction updated successfully.';
                header('Location: transactions.php');
                exit;
            }
        }
    }

    require_once __DIR__ . '/../views/transactions/edit.php';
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
            $errors[] = 'Invalid transaction ID.';
        } else {
            $stmt = $pdo->prepare('DELETE FROM transactions WHERE id = :id AND user_id = :user_id');
            $stmt->execute(['id' => $id, 'user_id' => $userId]);
            $_SESSION['flash_success'] = 'Transaction deleted successfully.';
            header('Location: transactions.php');
            exit;
        }
    } else {
        $errors[] = 'Invalid action.';
    }
}

$filters = [
    'type' => $_GET['type'] ?? '',
    'category_id' => $_GET['category_id'] ?? '',
    'date_from' => $_GET['date_from'] ?? '',
    'date_to' => $_GET['date_to'] ?? '',
];

$where = ['t.user_id = :user_id'];
$params = ['user_id' => $userId];

if (in_array($filters['type'], ['expense', 'income'], true)) {
    $where[] = 't.type = :type';
    $params['type'] = $filters['type'];
} else {
    $filters['type'] = '';
}

if (ctype_digit((string) $filters['category_id'])) {
    $where[] = 't.category_id = :category_id';
    $params['category_id'] = (int) $filters['category_id'];
} else {
    $filters['category_id'] = '';
}

$fromObj = DateTimeImmutable::createFromFormat('Y-m-d', (string) $filters['date_from']);
if ($fromObj && $fromObj->format('Y-m-d') === $filters['date_from']) {
    $where[] = 't.transaction_date >= :date_from';
    $params['date_from'] = $filters['date_from'];
} else {
    $filters['date_from'] = '';
}

$toObj = DateTimeImmutable::createFromFormat('Y-m-d', (string) $filters['date_to']);
if ($toObj && $toObj->format('Y-m-d') === $filters['date_to']) {
    $where[] = 't.transaction_date <= :date_to';
    $params['date_to'] = $filters['date_to'];
} else {
    $filters['date_to'] = '';
}

$sql = 'SELECT t.id, t.type, t.amount, t.description, t.transaction_date, c.name AS category_name
        FROM transactions t
        INNER JOIN categories c ON c.id = t.category_id
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY t.transaction_date DESC, t.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

$totalIncome = 0.0;
$totalExpense = 0.0;
foreach ($transactions as $t) {
    if ($t['type'] === 'income') {
        $totalIncome += (float) $t['amount'];
    } else {
        $totalExpense += (float) $t['amount'];
    }
}
$netBalance = $totalIncome - $totalExpense;

$categories = fetchUserCategories($pdo, $userId);

require_once __DIR__ . '/../views/transactions/index.php';
