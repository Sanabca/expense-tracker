<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$oauthConfig = require __DIR__ . '/../config/oauth.php';
$github = $oauthConfig['github'];

requireGuest();

$state = bin2hex(random_bytes(32));
$_SESSION['oauth_state'] = $state;

$params = http_build_query([
    'client_id' => $github['client_id'],
    'redirect_uri' => $github['redirect_uri'],
    'scope' => 'user:email',
    'state' => $state,
]);

header('Location: ' . $github['authorize_url'] . '?' . $params);
exit;