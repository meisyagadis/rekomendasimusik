<?php
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Services/SpotifyService.php';

use App\Services\SpotifyService;

$spotify = new SpotifyService();
$testSongs = [
    ['title' => 'surat cinta', 'artist' => 'vina panduwinata'],
    ['title' => 'ya sudahlah', 'artist' => 'bondan prakoso, fade2black'],
    ['title' => 'kenangan terindah', 'artist' => 'samsons'],
    ['title' => 'salam rindu', 'artist' => 'tipe-x'],
    ['title' => 'hanya rindu', 'artist' => 'andmesh']
];

foreach ($testSongs as $s) {
    $t0 = microtime(true);
    $res = $spotify->searchTrackByTitleArtist($s['title'], $s['artist']);
    $took = round((microtime(true) - $t0) * 1000);
    echo "Search: {$s['title']} - {$s['artist']} ({$took}ms)\n";
    if ($res) {
        echo "  Found: ID={$res['spotify_track_id']}, Title={$res['judul_lagu']}, Artist={$res['nama_artis']}\n";
        echo "  Cover: {$res['album_cover_url']}\n";
    } else {
        // Try fallback with just title or cleaned artist
        echo "  NOT FOUND on first try\n";
    }
}

