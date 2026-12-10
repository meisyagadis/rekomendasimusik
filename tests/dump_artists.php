<?php
require_once __DIR__ . '/../app/Core/Database.php';
$pdo = \App\Core\Database::getConnection();
$artists = $pdo->query("SELECT DISTINCT nama_artis FROM songs ORDER BY nama_artis ASC")->fetchAll(PDO::FETCH_COLUMN);

file_put_contents(__DIR__ . '/all_unique_artists.json', json_encode($artists, JSON_PRETTY_PRINT));
echo "Total unique artists in DB: " . count($artists) . "\n";

