<?php

// Simple test to check database connection
if (!defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'development');
}

require_once 'vendor/autoload.php';

use Config\Database;

$dbConfig = new Database();
$db = \Config\Database::connect();

echo "Attempting to connect to database: " . $db->database . PHP_EOL;

try {
    $db->initialize();
    echo "Database connection successful!";
} catch (Exception $e) {
    echo "Database connection failed: " . $e->getMessage();
}
