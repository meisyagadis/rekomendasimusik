<?php
// tests/test_core.php

require_once __DIR__ . '/../app/Core/Helpers.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Genre.php';
require_once __DIR__ . '/../app/Models/Song.php';
require_once __DIR__ . '/../app/Models/Rating.php';
require_once __DIR__ . '/../app/Models/SearchLog.php';
require_once __DIR__ . '/../app/Models/SyncLog.php';
require_once __DIR__ . '/../app/Services/TfIdfService.php';
require_once __DIR__ . '/../app/Services/SpotifyService.php';
require_once __DIR__ . '/../app/Services/SemanticLyricSearchService.php';
require_once __DIR__ . '/../app/Services/RecommendationService.php';

use App\Models\User;
use App\Models\Song;
use App\Models\Rating;
use App\Models\Genre;
use App\Services\SemanticLyricSearchService;
use App\Services\RecommendationService;

echo "=== Menjalankan Unit & Feature Test MusicRec ===\n";

// 1. Uji Database & User
$user = User::findByEmail('user@musicrec.local');
if (!$user) {
    throw new Exception("User demo 'user@musicrec.local' tidak ditemukan!");
}
echo "✓ Test User DB OK: " . $user['nama'] . " (" . $user['email'] . ")\n";

// 2. Uji Master Genre
$genres = Genre::all();
if (count($genres) < 5) {
    throw new Exception("Master genre kurang dari 5!");
}
echo "✓ Test Master Genres OK: " . count($genres) . " genre terdaftar\n";

// 3. Uji Semantic Lyric Search
$lyricService = new SemanticLyricSearchService();
$searchQuery = "surat cinta";
$results = $lyricService->search($searchQuery, 5);
if (empty($results)) {
    throw new Exception("Pencarian lirik gagal menemukan lagu!");
}
$topResult = $results[0];
echo "✓ Test Semantic Lyric Search OK: Query '{$searchQuery}' -> Lagu teratas: '{$topResult['judul_lagu']}' ({$topResult['nama_artis']}) skor: {$topResult['skor']}%\n";

// 4. Uji Rating Upsert (1-5 validasi)
$songId = $topResult['id_song'];
$upsertSuccess = Rating::upsert($user['id_user'], $songId, 5);
if (!$upsertSuccess) {
    throw new Exception("Rating upsert gagal!");
}
echo "✓ Test Rating Upsert OK: User {$user['id_user']} memberi rating 5 ke Song {$songId}\n";

// Uji validasi rating di luar 1-5 harus ditolak
$invalidRating = Rating::upsert($user['id_user'], $songId, 6);
if ($invalidRating !== false) {
    throw new Exception("Rating 6 seharusnya ditolak!");
}
echo "✓ Test Validasi Rating Nilai Di Luar 1-5 OK (Ditolak)\n";

// 5. Uji Hybrid Recommendation
$recService = new RecommendationService();
$rec = $recService->getRecommendations($user['id_user'], 5);
if (empty($rec['items'])) {
    throw new Exception("Rekomendasi menghasilkan daftar kosong!");
}
echo "✓ Test Recommendation Engine OK: Mode '{$rec['mode']}', Rekomendasi Teratas: '{$rec['items'][0]['judul_lagu']}' dengan skor S_final: {$rec['items'][0]['s_final']} (Label: {$rec['items'][0]['label']})\n";

// 6. Uji Statistik Global
$stats = Rating::getGlobalStats();
echo "✓ Test Global Stats OK: Total Rating: {$stats['total']}, Rata-rata: {$stats['avg']}\n";

echo "=== SEMUA TEST BERHASIL DENGAN SEMPURNA (100% PASS) ===\n";
