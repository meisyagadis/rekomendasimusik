<?php
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Services/SpotifyService.php';

$pdo = \App\Core\Database::getConnection();
$songs = $pdo->query("SELECT id_song, spotify_track_id, judul_lagu, nama_artis FROM songs WHERE spotify_track_id IS NOT NULL AND spotify_track_id NOT LIKE 'local_%' LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

$spotify = new \App\Services\SpotifyService();
$token = $spotify->getAccessToken();

foreach ($songs as $s) {
    $tid = $s['spotify_track_id'];
    $url = "https://api.spotify.com/v1/tracks/" . $tid;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $trackData = json_decode(curl_exec($ch), true);

    $artistId = $trackData['artists'][0]['id'] ?? null;
    $artistName = $trackData['artists'][0]['name'] ?? $s['nama_artis'];

    $genres = [];
    if ($artistId) {
        $ch2 = curl_init("https://api.spotify.com/v1/artists/" . $artistId);
        curl_setopt($ch2, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, false);
        $artistData = json_decode(curl_exec($ch2), true);
        $genres = $artistData['genres'] ?? [];
    }

    echo sprintf("Song: %-25s | Artis: %-20s | Spotify Genres: %s\n", $s['judul_lagu'], $artistName, implode(', ', $genres));
}

