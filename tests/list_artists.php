<?php
require_once __DIR__ . '/../app/Core/Database.php';
$pdo = \App\Core\Database::getConnection();
$artists = $pdo->query("SELECT nama_artis, genre, COUNT(*) as cnt FROM songs GROUP BY nama_artis, genre ORDER BY cnt DESC, nama_artis ASC")->fetchAll(PDO::FETCH_ASSOC);

echo "Total artist groups: " . count($artists) . "\n";
foreach (array_slice($artists, 0, 50) as $a) {
    echo sprintf("%-30s | %-12s | %d lagu\n", $a['nama_artis'], $a['genre'], $a['cnt']);
}

