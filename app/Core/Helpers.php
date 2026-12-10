<?php
// app/Core/Helpers.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Menghasilkan URL lengkap berbasis base path aplikasi
 */
function url(string $path = ''): string
{
    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $path = '/' . ltrim($path, '/');
    return $basePath . $path;
}

/**
 * Redirect ke path tertentu
 */
function redirect(string $path): void
{
    header("Location: " . url($path));
    exit;
}

/**
 * Mendapatkan user login saat ini
 */
function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Cek apakah user sedang login
 */
function is_auth(): bool
{
    return isset($_SESSION['user']);
}

/**
 * Flash message helper
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

function get_flash(string $type): ?string
{
    if (isset($_SESSION['flash'][$type])) {
        $msg = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $msg;
    }
    return null;
}

/**
 * Helper JSON Response
 */
function json_response(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

/**
 * CSRF Protection Helpers
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
