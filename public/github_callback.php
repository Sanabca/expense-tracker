<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
$oauthConfig = require __DIR__ . '/../config/oauth.php';
$github = $oauthConfig['github'];

requireGuest();

// Helper: cURL request bhejne ke liye
function httpRequest(string $url, string $method = 'GET', array $headers = [], ?string $body = null): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => 15,
    ]);

    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    }

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false) {
        throw new RuntimeException('cURL Error: ' . $error);
    }

    return [
        'status' => $status,
        'data'   => json_decode($response, true, 512, JSON_THROW_ON_ERROR),
    ];
}

// If user cancelled then redirect to login page
if (!empty($_GET['error'])) {
    header('Location: login.php');
    exit;
}

// Validate the state parameter to prevent CSRF attacks
$state = (string) ($_GET['state'] ?? '');
$sessionState = (string) ($_SESSION['oauth_state'] ?? '');
unset($_SESSION['oauth_state']);

if ($state === '' || $sessionState === '' || !hash_equals($sessionState, $state)) {
    die('Invalid state parameter. Possible CSRF attack.');
}

$code = (string) ($_GET['code'] ?? '');

if ($code === '') {
    die('Authorization code is missing.');
}

try {
    // 3. Code -> Access Token exchange
    $tokenRes = httpRequest(
        $github['token_url'],
        'POST',
        ['Accept: application/json'],
        http_build_query([
            'client_id'     => $github['client_id'],
            'client_secret' => $github['client_secret'],
            'code'          => $code,
            'redirect_uri'  => $github['redirect_uri'],
        ])
    );

    $accessToken = $tokenRes['data']['access_token'] ?? null;

    if ($accessToken === null) {
        throw new RuntimeException('Failed to get access token from GitHub.');
    }

    $apiHeaders = [
        'Accept: application/json',
        'Authorization: Bearer ' . $accessToken,
        'User-Agent: ExpenseTracker-CorePHP',
    ];

    $userRes = httpRequest($github['user_url'], 'GET', $apiHeaders);

    $ghUser = $userRes['data'];

    $providerUserId = (string) ($ghUser['id'] ?? '');
    $name = trim((string) ($ghUser['name'] ?? $ghUser['login'] ?? 'GitHub User'));
    if ($name === '') {
        $name = 'GitHub User';
    }

    if ($providerUserId === '') {
        throw new RuntimeException('Invalid GitHub user response.');
    }

    // 5. Verified primary email fetch karein
    $emailsRes = httpRequest($github['emails_url'], 'GET', $apiHeaders);
    $verifiedEmail = null;
    foreach ($emailsRes['data'] as $emailRow) {
        if (!empty($emailRow['primary']) && !empty($emailRow['verified'])) {
            $verifiedEmail = $emailRow['email'];
            break;
        }
    }

    if (!$verifiedEmail) {
        throw new RuntimeException('No verified primary email found on your GitHub account.');
    }

    // 6. Find or create user by verified email (simple approach without oauth_accounts table)
    $stmt = $pdo->prepare('SELECT id, name FROM users WHERE email = :email');
    $stmt->execute(['email' => $verifiedEmail]);
    $user = $stmt->fetch();

    if (!$user) {
        // Naya user create karein (password NULL)
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (:name, :email, NULL)');
        $stmt->execute([
            'name'  => $name,
            'email' => $verifiedEmail,
        ]);
        $user = [
            'id'   => (int) $pdo->lastInsertId(),
            'name' => $name,
        ];
    }

    // 7. Session login & redirect to dashboard
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_name'] = (string) $user['name'];

    header('Location: index.php');
    exit;
} catch (Throwable $e) {
    die('Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
