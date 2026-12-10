<?php
require_once __DIR__ . '/../app/Core/Database.php';
$pdo = \App\Core\Database::getConnection();
$ratings = $pdo->query('SELECT r.*, s.judul_lagu, s.nama_artis, s.genre FROM ratings r JOIN songs s ON r.id_song = s.id_song WHERE r.id_user = 2')->fetchAll(PDO::FETCH_ASSOC);
echo "User 2 ratings count: " . count($ratings) . "\n";
print_r($ratings);

