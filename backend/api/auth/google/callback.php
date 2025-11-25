<?php

use Firebase\JWT\JWT;
use GBMail\Controllers\UserController;

require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../../controllers/UserController.php';

if (!isset($_GET['code'])) {
    header('Location: ' . config('FRONTEND_URL') . '?error=google_auth_failed');
    exit();
}

try {
    $client = new Google_Client();
    $client->setClientId(config('GOOGLE_CLIENT_ID'));
    $client->setClientSecret(config('GOOGLE_CLIENT_SECRET'));
    $client->setRedirectUri(config('GOOGLE_REDIRECT_URI'));

    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    if (isset($token['error'])) {
        throw new Exception($token['error_description']);
    }
    
    if (!isset($token['refresh_token'])) {
        // This can happen if the user has already granted consent and is not forced to re-consent.
        // The 'prompt' => 'consent' in redirect.php should prevent this, but as a fallback,
        // we can guide the user to re-authenticate.
        // Or, if we have a refresh token, we can proceed. For now, we'll treat it as an error.
        throw new Exception('Refresh token not received from Google. Please try again and ensure you grant offline access.');
    }

    $client->setAccessToken($token);

    $google_oauth = new Google_Service_Oauth2($client);
    $google_account_info = $google_oauth->userinfo->get();

    $userController = new UserController();
    $user = $userController->findOrCreateUser(
        [
            'email' => $google_account_info->email,
            'name' => $google_account_info->name,
        ],
        $token['refresh_token']
    );

    // Generate JWT
    $jwt_payload = [
        'iss' => 'gbmail_backend',
        'aud' => 'gbmail_frontend',
        'iat' => time(),
        'exp' => time() + (60 * 60 * 24), // 24 hours
        'uid' => (string) $user['_id'],
        'email' => $user['email'],
    ];

    $jwt = JWT::encode($jwt_payload, config('JWT_SECRET'), 'HS256');

    // Redirect to frontend with JWT
    header('Location: ' . config('FRONTEND_URL') . '/auth/callback?token=' . $jwt);
    exit();

} catch (Exception $e) {
    // Log the error
    error_log($e->getMessage());
    header('Location: ' . config('FRONTEND_URL') . '?error=authentication_failed&details=' . urlencode($e->getMessage()));
    exit();
}
