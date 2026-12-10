<?php
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Services/SpotifyService.php';

use App\Core\Database;
use App\Services\SpotifyService;

$s = new SpotifyService();
$pdo = Database::getConnection();

// Cari Runtuh (Feby Putri)
$m1 = $s->searchTrackByTitleArtist('Runtuh', 'Feby Putri');
if ($m1 && !empty($m1['album_cover_url'])) {
    $pdo->prepare("UPDATE songs SET album_cover_url = ?, spotify_track_id = ? WHERE judul_lagu LIKE '%Runtuh%'")->execute([$m1['album_cover_url'], $m1['spotify_track_id']]);
    echo "Runtuh OK: " . $m1['album_cover_url'] . "\n";
}

// Cari Semenjak Ada Dirimu (Yovie)
$m2 = $s->searchTrackByTitleArtist('Semenjak Ada Dirimu', '');
if ($m2 && !empty($m2['album_cover_url'])) {
    $pdo->prepare("UPDATE songs SET album_cover_url = ?, spotify_track_id = ? WHERE judul_lagu LIKE '%Semenjak Ada Dirimu%'")->execute([$m2['album_cover_url'], $m2['spotify_track_id']]);
    echo "Semenjak Ada Dirimu OK: " . $m2['album_cover_url'] . "\n";
}
