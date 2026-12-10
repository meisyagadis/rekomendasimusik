<?php
session_start();
$_SESSION['user_id'] = 2; // demo user
require_once __DIR__ . '/../app/Core/Helpers.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Song.php';
require_once __DIR__ . '/../app/Models/SearchLog.php';
require_once __DIR__ . '/../app/Services/TfIdfService.php';
require_once __DIR__ . '/../app/Services/SpotifyService.php';
require_once __DIR__ . '/../app/Services/SemanticLyricSearchService.php';

$query = 'Colorcode';

// 1. Dataset
$service = new \App\Services\SemanticLyricSearchService();
$datasetResults = $service->search($query, 12);
echo "Dataset results: " . count($datasetResults) . "\n";

// 2. Spotify
$spotify = new \App\Services\SpotifyService();
echo "Spotify configured: " . ($spotify->isConfigured() ? 'YES' : 'NO') . "\n";
$tracks = $spotify->searchTracks($query, 8);
echo "Spotify tracks: " . count($tracks) . "\n";

$spotifyResults = [];
$existingTrackIds = array_filter(array_column($datasetResults, 'spotify_track_id'));
$existingKeys = [];
foreach ($datasetResults as $dr) {
    $existingKeys[] = mb_strtolower(trim($dr['judul_lagu'])) . '|' . mb_strtolower(trim($dr['nama_artis']));
}

foreach ($tracks as $t) {
    $trackKey = mb_strtolower(trim($t['judul_lagu'])) . '|' . mb_strtolower(trim($t['nama_artis']));
    if (in_array($t['spotify_track_id'], $existingTrackIds) || in_array($trackKey, $existingKeys)) {
        continue;
    }
    $spotifyResults[] = [
        'id_song' => null,
        'spotify_track_id' => $t['spotify_track_id'],
        'judul_lagu' => $t['judul_lagu'],
        'nama_artis' => $t['nama_artis'],
        'genre' => $t['genre'] ?? 'Pop',
        'album_cover_url' => $t['album_cover_url'],
        'preview_url' => $t['preview_url'],
        'skor' => null,
        'label' => null,
        'is_spotify' => true
    ];
}

$results = array_merge($datasetResults, $spotifyResults);
echo "Total merged results: " . count($results) . "\n";

$topSongId = (!empty($results[0]['id_song']) && (int)$results[0]['id_song'] > 0) ? (int)$results[0]['id_song'] : null;
$topScore = !empty($results[0]['score_raw']) ? (float)$results[0]['score_raw'] : null;
\App\Models\SearchLog::log(2, $query, count($results), $topSongId, $topScore);
echo "Logged search successfully!\n";

