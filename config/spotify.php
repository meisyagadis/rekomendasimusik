<?php
// config/spotify.php

$getEnv = static function (string $key, string $default = ''): string {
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

$localConfig = [];
$localConfigFile = __DIR__ . '/spotify.local.php';
if (file_exists($localConfigFile)) {
    $loaded = require $localConfigFile;
    if (is_array($loaded)) {
        $localConfig = $loaded;
    }
}

return [
    /*
    |--------------------------------------------------------------------------
    | Spotify Web API Credentials
    |--------------------------------------------------------------------------
    | Kredensial dibaca dari Environment Variables (SPOTIFY_CLIENT_ID &
    | SPOTIFY_CLIENT_SECRET) atau dari config/spotify.local.php di lokal.
    */
    'client_id' => $getEnv('SPOTIFY_CLIENT_ID', $localConfig['client_id'] ?? ''),
    'client_secret' => $getEnv('SPOTIFY_CLIENT_SECRET', $localConfig['client_secret'] ?? ''),

    // Timeout request HTTP dalam detik
    'timeout' => 10,
];
