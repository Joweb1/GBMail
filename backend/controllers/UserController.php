<?php

namespace GBMail\Controllers;

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../utils/encryption.php';

use GBMail\Models\User;
use MongoDB\Collection;

class UserController
{
    private Collection $usersCollection;

    public function __construct()
    {
        $db = get_db();
        $this->usersCollection = $db->users;
    }

    public function findOrCreateUser($googleUser, $refreshToken)
    {
        $user = $this->usersCollection->findOne(['email' => $googleUser['email']]);

        $encryptedRefreshToken = encrypt($refreshToken, config('JWT_SECRET'));

        if ($user) {
            // User exists, update refresh token
            $this->usersCollection->updateOne(
                ['_id' => $user['_id']],
                ['$set' => ['google_refresh_token' => $encryptedRefreshToken, 'name' => $googleUser['name']]]
            );
            return (array) $user;
        } else {
            // Create new user
            $newUser = new User(
                $googleUser['email'],
                $googleUser['email'],
                $googleUser['name'],
                $encryptedRefreshToken
            );

            $result = $this->usersCollection->insertOne([
                '_id' => $newUser->_id,
                'email' => $newUser->email,
                'google_email' => $newUser->google_email,
                'name' => $newUser->name,
                'google_refresh_token' => $newUser->google_refresh_token,
                'createdAt' => new \MongoDB\BSON\UTCDateTime($newUser->createdAt->getTimestamp() * 1000),
            ]);

            return [
                '_id' => $result->getInsertedId(),
                'email' => $newUser->email,
            ];
        }
    }
}
