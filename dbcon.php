<?php

$databaseConfig = array(
    'host' => getenv('INTRANET_DB_HOST') ?: 'localhost',
    'port' => getenv('INTRANET_DB_PORT') ?: '3306',
    'name' => getenv('INTRANET_DB_NAME') ?: 'socialdb',
    'user' => getenv('INTRANET_DB_USER') ?: 'root',
    'password' => getenv('INTRANET_DB_PASS'),
    'charset' => getenv('INTRANET_DB_CHARSET') ?: 'utf8mb4',
);

if ($databaseConfig['password'] === false) {
    $databaseConfig['password'] = '';
}

$localConfigPath = __DIR__ . '/dbcon.local.php';

if (is_file($localConfigPath)) {
    $localConfig = require $localConfigPath;

    if (is_array($localConfig)) {
        $databaseConfig = array_merge($databaseConfig, $localConfig);
    }
}

try {
    $conn = new PDO(
        'mysql:host=' . $databaseConfig['host']
        . ';port=' . $databaseConfig['port']
        . ';dbname=' . $databaseConfig['name']
        . ';charset=' . $databaseConfig['charset'],
        $databaseConfig['user'],
        $databaseConfig['password'],
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        )
    );
} catch (PDOException $exception) {
    $isLocalRequest = PHP_SAPI === 'cli-server'
        || in_array($_SERVER['SERVER_NAME'] ?? '', array('localhost', '127.0.0.1'), true);

    if ($isLocalRequest) {
        exit('Database connection failed: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8'));
    }

    exit('Database connection failed.');
}
 
