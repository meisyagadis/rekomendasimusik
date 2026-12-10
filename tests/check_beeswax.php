<?php
require_once __DIR__ . '/../app/Core/Database.php';
$pdo = \App\Core\Database::getConnection();
$songs = $pdo->query('SELECT id_song, judul_lagu, nama_artis, genre FROM songs WHERE id_song IN (386, 387)')->fetchAll(PDO::FETCH_ASSOC);
print_r($songs);

