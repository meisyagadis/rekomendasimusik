<?php
// app/Core/Helpers.php

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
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
    return is_string($token) && $token !== '' && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

/**
 * Validasi CSRF token dan hentikan request bila tidak valid
 */
function require_csrf(bool $asJson = false, string $redirectPath = '/'): void
{
    if (verify_csrf()) {
        return;
    }

    if ($asJson) {
        json_response(['success' => false, 'message' => 'Token keamanan (CSRF) tidak valid. Silakan muat ulang halaman.'], 403);
    }

    set_flash('error', 'Sesi keamanan tidak valid atau kedaluwarsa. Silakan coba lagi.');
    redirect($redirectPath);
    exit;
}
