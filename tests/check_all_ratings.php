<?php
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/User.php';
$pdo = \App\Core\Database::getConnection();
$ratings = $pdo->query('SELECT r.*, s.judul_lagu, s.nama_artis FROM ratings r JOIN songs s ON r.id_song = s.id_song ORDER BY r.id_rating DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
echo "Recent ratings across all users:\n";
print_r($ratings);
$users = $pdo->query('SELECT id_user, nama, email FROM users')->fetchAll(PDO::FETCH_ASSOC);
echo "Users:\n";
print_r($users);

