<?php
// index.php — Front Controller PHP Native MVC

// Aktifkan error reporting untuk kemudahan debugging bila perlu
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Autoload kelas di namespace App
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Load helper functions
require_once __DIR__ . '/app/Core/Helpers.php';

// Load routes & dispatch
$router = require_once __DIR__ . '/routes/web.php';

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($requestUri, $requestMethod);
