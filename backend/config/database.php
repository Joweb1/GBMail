<?php

require_once __DIR__ . '/config.php';

use MongoDB\Client;

function get_db()
{
    static $db = null;

    if ($db === null) {
        $uri = config('MONGODB_URI');
        if (empty($uri)) {
            throw new Exception("MONGODB_URI is not set in the environment file.");
        }
        try {
            $client = new Client($uri);
            $dbName = parse_url($uri, PHP_URL_PATH);
            // Remove the leading slash from the path
            $dbName = ltrim($dbName, '/');
            if (empty($dbName)) {
                // Default database name if not in URI
                $dbName = 'gbmail';
            }
            $db = $client->selectDatabase($dbName);
        } catch (Exception $e) {
            // Handle connection error
            throw new Exception("Failed to connect to MongoDB: " . $e->getMessage());
        }
    }

    return $db;
}
