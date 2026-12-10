<?php
// config/database.php

$getEnv = static function (string $key, ?string $default = null): ?string {
    $val = getenv($key);
    if ($val !== false && $val !== '') {
        return $val;
    }
    if (!empty($_ENV[$key])) {
        return (string)$_ENV[$key];
    }
    if (!empty($_SERVER[$key])) {
        return (string)$_SERVER[$key];
    }
    return $default;
};

$host = $getEnv('MYSQLHOST') ?? $getEnv('DB_HOST') ?? '127.0.0.1';
$port = (int)($getEnv('MYSQLPORT') ?? $getEnv('DB_PORT') ?? 3306);
$database = $getEnv('MYSQLDATABASE') ?? $getEnv('DB_DATABASE') ?? 'db_musik';
$username = $getEnv('MYSQLUSER') ?? $getEnv('DB_USERNAME') ?? 'root';
$password = $getEnv('MYSQLPASSWORD') ?? $getEnv('DB_PASSWORD') ?? '';

$mysqlUrl = $getEnv('MYSQL_URL') ?? $getEnv('DATABASE_URL');
if ($mysqlUrl) {
    $parts = parse_url($mysqlUrl);
    if ($parts !== false) {
        $host = $parts['host'] ?? $host;
        $port = isset($parts['port']) ? (int)$parts['port'] : $port;
        $username = isset($parts['user']) ? urldecode($parts['user']) : $username;
        $password = isset($parts['pass']) ? urldecode($parts['pass']) : $password;
        if (!empty($parts['path'])) {
            $database = ltrim($parts['path'], '/');
        }
    }
}

return [
    'host' => $host,
    'port' => $port,
    'database' => $database,
    'username' => $username,
    'password' => $password,
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];
