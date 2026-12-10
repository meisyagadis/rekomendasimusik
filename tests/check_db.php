<?php
require_once __DIR__ . '/../app/Core/Database.php';
$pdo = App\Core\Database::getConnection();

echo "=== CHECK DB STATUS ===\n";
$cnt = $pdo->query("SELECT count(*) FROM songs")->fetchColumn();
echo "Total songs: $cnt\n";

$users = $pdo->query("SELECT count(*) FROM users")->fetchColumn();
echo "Total users: $users\n";

$ratings = $pdo->query("SELECT count(*) FROM ratings")->fetchColumn();
echo "Total ratings: $ratings\n";

$genres = $pdo->query("SELECT genre, count(*) as c FROM songs GROUP BY genre ORDER BY c DESC")->fetchAll(PDO::FETCH_ASSOC);
echo "Genres in songs table:\n";
foreach ($genres as $g) {
    echo "  - " . ($g['genre'] ?? 'NULL') . ": " . $g['c'] . "\n";
}

$artists = $pdo->query("SELECT count(DISTINCT nama_artis) FROM songs")->fetchColumn();
echo "Total distinct artists: $artists\n";

$sample = $pdo->query("SELECT id_song, judul_lagu, nama_artis, genre, spotify_track_id FROM songs LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
echo "Sample songs:\n";
print_r($sample);

