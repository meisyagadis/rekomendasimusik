<?php
require_once __DIR__ . '/../app/Core/Database.php';
$pdo = \App\Core\Database::getConnection();
$cnt = (int)$pdo->query("SELECT COUNT(*) FROM songs")->fetchColumn();
echo "Total songs in DB: " . $cnt . "\n";
$first = $pdo->query("SELECT id_song, judul_lagu, nama_artis FROM songs ORDER BY id_song ASC LIMIT 1")->fetch();
$last = $pdo->query("SELECT id_song, judul_lagu, nama_artis FROM songs ORDER BY id_song DESC LIMIT 1")->fetch();
echo "First song: " . $first['id_song'] . " - " . $first['judul_lagu'] . " (" . $first['nama_artis'] . ")\n";
echo "Last song: " . $last['id_song'] . " - " . $last['judul_lagu'] . " (" . $last['nama_artis'] . ")\n";
