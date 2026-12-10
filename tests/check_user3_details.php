<?php
require_once __DIR__ . '/../app/Core/Helpers.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/User.php';
$pdo = \App\Core\Database::getConnection();
$user3 = \App\Models\User::findById(3);
echo "User 3:\n";
print_r($user3);
$songsRated = $pdo->query('SELECT id_song, judul_lagu, nama_artis, genre, lirik IS NOT NULL as has_lirik FROM songs WHERE id_song IN (382, 383, 384, 385)')->fetchAll(PDO::FETCH_ASSOC);
echo "Songs rated by user 3:\n";
print_r($songsRated);

