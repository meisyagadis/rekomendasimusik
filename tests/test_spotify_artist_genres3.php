<?php
require_once __DIR__ . '/../app/Services/SpotifyService.php';

$spotify = new \App\Services\SpotifyService();
$token = $spotify->getAccessToken();

// Test beberapa track ID dari database songs
$trackIds = [
    '0RGxQocQrEo7hMEaGNSlSg', // Sway - COLORCODE
    '34gCuhDGsG4bRPIf9nG02b', // Hati-Hati di Jalan - Tulus
    '1WvB7eZp6B8l1l4s10Vw7n'  // Surat Cinta - Vina Panduwinata (jika ada)
];

// Ambil track info
foreach ($trackIds as $tid) {
    $url = "https://api.spotify.com/v1/tracks/" . $tid;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $trackData = json_decode(curl_exec($ch), true);

    $artistId = $trackData['artists'][0]['id'] ?? null;
    $artistName = $trackData['artists'][0]['name'] ?? 'Unknown';
    $trackName = $trackData['name'] ?? 'Unknown';

    echo "Track: {$trackName} by {$artistName} (Artist ID: {$artistId})\n";

    if ($artistId) {
        $ch2 = curl_init("https://api.spotify.com/v1/artists/" . $artistId);
        curl_setopt($ch2, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, false);
        $artistData = json_decode(curl_exec($ch2), true);
        echo "Spotify Artist Genres: " . json_encode($artistData['genres'] ?? []) . "\n\n";
    }
}

