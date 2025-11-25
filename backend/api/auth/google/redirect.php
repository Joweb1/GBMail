<?php

require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../vendor/autoload.php';

$client = new Google_Client();
$client->setClientId(config('GOOGLE_CLIENT_ID'));
$client->setClientSecret(config('GOOGLE_CLIENT_SECRET'));
$client->setRedirectUri(config('GOOGLE_REDIRECT_URI'));
$client->setAccessType('offline');
$client->setPrompt('consent'); // Force to get a refresh token every time

$client->addScope('email');
$client->addScope('profile');
$client->addScope('https://mail.google.com/');

$auth_url = $client->createAuthUrl();

header('Location: ' . filter_var($auth_url, FILTER_SANITIZE_URL));
exit();
