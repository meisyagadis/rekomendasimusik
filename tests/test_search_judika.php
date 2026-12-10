<?php
// tests/test_search_judika.php

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Services/SpotifyService.php';

use App\Services\SpotifyService;

echo "=== Menguji Pencarian Artis 'Judika' Langsung ke Spotify Web API ===\n";

$spotify = new SpotifyService();
$tracks = $spotify->searchTracks('Judika', 6);

if (!empty($tracks)) {
    foreach ($tracks as $t) {
        echo "✓ Lagu : " . $t['judul_lagu'] . "\n";
        echo "  Artis: " . $t['nama_artis'] . "\n";
        echo "  Cover: " . $t['album_cover_url'] . "\n";
        echo "  Track: " . $t['spotify_track_id'] . "\n\n";
    }
    echo "=== PENCARIAN SPOTIFY LIVE BERHASIL! ===\n";
} else {
    echo "Tidak ditemukan lagu.\n";
}
