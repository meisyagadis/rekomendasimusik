<?php
// database/import_and_sync_spotify.php

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Services/SpotifyService.php';

use App\Core\Database;
use App\Services\SpotifyService;

echo "=== MEMULAI IMPORT DATASET 361 LAGU INDONESIA & SINKRONISASI SPOTIFY ===\n";

$pdo = Database::getConnection();
$spotify = new SpotifyService();

$csvFile = __DIR__ . '/dataset/indonesian_song_lyric_emotion.csv';
if (!file_exists($csvFile)) {
    die("File dataset tidak ditemukan di: $csvFile\n");
}

// 1. Kosongkan lagu sebelumnya (Disable FK checks sementara)
echo "1. Menghapus lagu & data lama...\n";
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
$pdo->exec("TRUNCATE TABLE songs");
$pdo->exec("TRUNCATE TABLE ratings");
$pdo->exec("TRUNCATE TABLE search_logs");
$pdo->exec("TRUNCATE TABLE sync_logs");
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
echo "✓ Tabel songs, ratings, search_logs, sync_logs telah dikosongkan.\n";

// 2. Baca file CSV
$handle = fopen($csvFile, 'r');
$header = fgetcsv($handle);
echo "2. Membaca CSV (Header: " . implode(', ', $header) . ")\n";

$rows = [];
while (($row = fgetcsv($handle)) !== false) {
    if (!empty($row) && isset($row[0]) && trim($row[0]) !== '') {
        $rows[] = $row;
    }
}
fclose($handle);

$totalRows = count($rows);
echo "Total baris lagu: $totalRows\n";

$matchedSpotify = 0;
$fallbackSpotify = 0;
$imported = 0;

$stmtInsert = $pdo->prepare("
    INSERT INTO songs (
        spotify_track_id, judul_lagu, nama_artis, genre, emotion, lirik, reff, album_cover_url, preview_url, embedded_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
");

// Siapkan cover fallback elegan
$defaultCovers = [
    'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=500&auto=format&fit=crop&q=60',
    'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=500&auto=format&fit=crop&q=60',
    'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=500&auto=format&fit=crop&q=60',
    'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=500&auto=format&fit=crop&q=60'
];

$startTime = microtime(true);

foreach ($rows as $idx => $r) {
    // Header: title, artist, full, reff, emotion, genre, genre_status
    $title = trim($r[0]);
    $artist = trim($r[1]);
    $fullLyric = trim($r[2]);
    $reff = trim($r[3] ?? '');
    $emotion = trim($r[4] ?? '');
    $genre = trim($r[5] ?? 'Pop');

    // Title case untuk tampilan indah
    $displayTitle = ucwords(mb_strtolower($title, 'UTF-8'));
    $displayArtist = ucwords(mb_strtolower($artist, 'UTF-8'));

    $spotifyTrackId = null;
    $albumCoverUrl = null;
    $previewUrl = null;

    // Bersihkan nama artis untuk kueri Spotify
    $cleanArtist = preg_replace('/\s*(ft\.|feat\.|,|x|\/|and|\&).*/i', '', $artist);
    $cleanArtist = trim($cleanArtist);

    // Cari di Spotify Web API
    if ($spotify->isConfigured()) {
        $meta = $spotify->searchTrackByTitleArtist($title, $cleanArtist);
        if (!$meta && !empty($cleanArtist)) {
            // Coba dengan judul saja jika tidak ketemu
            $meta = $spotify->searchTrackByTitleArtist($title, '');
        }

        if ($meta) {
            $spotifyTrackId = $meta['spotify_track_id'];
            $albumCoverUrl = $meta['album_cover_url'];
            $previewUrl = $meta['preview_url'];
            $matchedSpotify++;
        }
    }

    if (!$spotifyTrackId) {
        $spotifyTrackId = 'id_' . substr(md5($title . $artist), 0, 20);
        $albumCoverUrl = $defaultCovers[$idx % count($defaultCovers)];
        $fallbackSpotify++;
    }

    // Pastikan spotify_track_id unik (bila duplikat ID Spotify untuk 2 lagu berbeda)
    // Cek apakah spotify_track_id sudah ada di DB
    $stmtCheck = $pdo->prepare("SELECT id_song FROM songs WHERE spotify_track_id = ?");
    $stmtCheck->execute([$spotifyTrackId]);
    if ($stmtCheck->fetch()) {
        $spotifyTrackId .= '_' . ($idx + 1);
    }

    $stmtInsert->execute([
        $spotifyTrackId,
        $displayTitle,
        $displayArtist,
        $genre,
        $emotion,
        $fullLyric,
        $reff,
        $albumCoverUrl,
        $previewUrl
    ]);

    $imported++;

    if (($idx + 1) % 25 === 0 || ($idx + 1) === $totalRows) {
        $elapsed = round(microtime(true) - $startTime, 1);
        echo "  [Progress: " . ($idx + 1) . "/$totalRows] - Matched Spotify: $matchedSpotify, Fallback: $fallbackSpotify ({$elapsed}s)\n";
    }
}

$totalTime = round(microtime(true) - $startTime, 1);
echo "\n=== SELESAI IMPORT DATASET ===\n";
echo "Total Lagu Diimpor : $imported / $totalRows\n";
echo "Cocok di Spotify   : $matchedSpotify (" . round(($matchedSpotify / $totalRows) * 100, 1) . "%)\n";
echo "Fallback Cover     : $fallbackSpotify\n";
echo "Total Waktu        : {$totalTime} detik\n";

// 3. Buat sync_logs audit
$stmtAdmin = $pdo->query("SELECT id_user FROM users WHERE role = 'admin' LIMIT 1");
$admin = $stmtAdmin->fetch();
$idAdmin = $admin ? $admin['id_user'] : null;

$stmtSync = $pdo->prepare("
    INSERT INTO sync_logs (id_admin, sumber, status, total_baris, berhasil, gagal, mulai_at, selesai_at)
    VALUES (?, 'kaggle', 'sukses', ?, ?, 0, NOW(), NOW())
");
$stmtSync->execute([$idAdmin, $totalRows, $imported]);

echo "✓ Log sinkronisasi (sync_logs) berhasil dicatat.\n";

