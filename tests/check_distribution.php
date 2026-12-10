<?php
require_once __DIR__ . '/../app/Core/Database.php';

$pdo = App\Core\Database::getConnection();

$emotions = $pdo->query("SELECT emotion, count(*) as c FROM songs GROUP BY emotion ORDER BY c DESC")->fetchAll(PDO::FETCH_ASSOC);
echo "=== SEBARAN EMOSI DI DATABASE ===\n";
foreach ($emotions as $e) {
    echo "  - " . $e['emotion'] . ": " . $e['c'] . "\n";
}

$genres = $pdo->query("SELECT genre, count(*) as c FROM songs GROUP BY genre ORDER BY c DESC")->fetchAll(PDO::FETCH_ASSOC);
echo "\n=== SEBARAN GENRE DI DATABASE ===\n";
foreach ($genres as $g) {
    echo "  - " . $g['genre'] . ": " . $g['c'] . "\n";
}

$total = $pdo->query("SELECT count(*) FROM songs")->fetchColumn();
echo "\nTotal songs: $total\n";

$artists = $pdo->query("SELECT count(DISTINCT LOWER(nama_artis)) FROM songs")->fetchColumn();
echo "Total distinct artists: $artists\n";

