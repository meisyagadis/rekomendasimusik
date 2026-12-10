<?php
// database/update_spotify_covers.php

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Services/SpotifyService.php';

use App\Core\Database;
use App\Services\SpotifyService;

echo "=== Memperbarui Semua Cover Lagu Menggunakan Spotify Web API Resmi ===\n";

$spotify = new SpotifyService();
if (!$spotify->isConfigured()) {
    echo "ERROR: Spotify API belum terkonfigurasi!\n";
    exit(1);
}

$pdo = Database::getConnection();
$stmt = $pdo->query("SELECT id_song, judul_lagu, nama_artis FROM songs");
$songs = $stmt->fetchAll();

$updateStmt = $pdo->prepare("
    UPDATE songs 
    SET album_cover_url = ?, spotify_track_id = ?, preview_url = COALESCE(?, preview_url)
    WHERE id_song = ?
");

$updateCoverOnlyStmt = $pdo->prepare("
    UPDATE songs 
    SET album_cover_url = ?, preview_url = COALESCE(?, preview_url)
    WHERE id_song = ?
");

$checkTrackIdStmt = $pdo->prepare("
    SELECT id_song FROM songs WHERE spotify_track_id = ? AND id_song != ? LIMIT 1
");

$successCount = 0;
$notFoundCount = 0;
$total = count($songs);

foreach ($songs as $idx => $s) {
    $num = $idx + 1;
    echo "[{$num}/{$total}] Mencari cover musik: '{$s['judul_lagu']}' ({$s['nama_artis']})... ";
    $meta = $spotify->searchTrackByTitleArtist($s['judul_lagu'], $s['nama_artis']);

    if ($meta && !empty($meta['album_cover_url'])) {
        $previewUrl = !empty($meta['preview_url']) ? $meta['preview_url'] : null;
        $newTrackId = $meta['spotify_track_id'];

        $checkTrackIdStmt->execute([$newTrackId, $s['id_song']]);
        if ($checkTrackIdStmt->fetch()) {
            $updateCoverOnlyStmt->execute([$meta['album_cover_url'], $previewUrl, $s['id_song']]);
        } else {
            $updateStmt->execute([$meta['album_cover_url'], $newTrackId, $previewUrl, $s['id_song']]);
        }
        $successCount++;
        echo "BERHASIL!\n";
    } else {
        $notFoundCount++;
        echo "Tidak ditemukan.\n";
    }
}

echo "\n=== Selesai! Berhasil: {$successCount}, Tidak Ditemukan: {$notFoundCount} ===\n";
