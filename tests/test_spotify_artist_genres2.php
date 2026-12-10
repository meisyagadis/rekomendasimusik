<?php
require_once __DIR__ . '/../app/Services/SpotifyService.php';

$spotify = new \App\Services\SpotifyService();
$token = $spotify->getAccessToken();

// Test search general artists
$artists = ['Paramore', 'Metallica', 'Queen'];
foreach ($artists as $art) {
    $url = 'https://api.spotify.com/v1/search?q=' . urlencode($art) . '&type=artist&limit=1';
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $data = json_decode(curl_exec($ch), true);
    $item = $data['artists']['items'][0] ?? null;
    echo "Artist: " . ($item['name'] ?? $art) . " -> Genres: " . ($item ? implode(', ', $item['genres'] ?? []) : 'None') . "\n";
}

