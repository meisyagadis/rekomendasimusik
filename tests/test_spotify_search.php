<?php
require_once __DIR__ . '/../app/Services/SpotifyService.php';

$spotify = new \App\Services\SpotifyService();
echo "Configured: " . ($spotify->isConfigured() ? "YES" : "NO") . "\n";
$token = $spotify->getAccessToken();
echo "Token: " . ($token ? substr($token, 0, 15) . '...' : 'NULL') . "\n";

$tracks = $spotify->searchTracks('Colorcode', 5);
echo "Tracks found: " . count($tracks) . "\n";
print_r($tracks);

