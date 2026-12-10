<?php
// database/migrate_new_dataset.php

require_once __DIR__ . '/../app/Core/Database.php';

use App\Core\Database;

echo "=== Memperbarui Struktur Tabel & Kolom db_musik ===\n";

$pdo = Database::getConnection();

// 1. Tambahkan kolom reff dan emotion jika belum ada
$cols = $pdo->query("DESCRIBE songs")->fetchAll(PDO::FETCH_COLUMN);

if (!in_array('reff', $cols)) {
    $pdo->exec("ALTER TABLE songs ADD COLUMN reff LONGTEXT NULL AFTER lirik");
    echo "✓ Kolom 'reff' berhasil ditambahkan ke tabel songs.\n";
} else {
    echo "ℹ Kolom 'reff' sudah ada.\n";
}

if (!in_array('emotion', $cols)) {
    $pdo->exec("ALTER TABLE songs ADD COLUMN emotion VARCHAR(50) NULL AFTER genre, ADD INDEX idx_emotion (emotion)");
    echo "✓ Kolom 'emotion' berhasil ditambahkan ke tabel songs.\n";
} else {
    echo "ℹ Kolom 'emotion' sudah ada.\n";
}

// 2. Perbarui master genres (6 genre sesuai dataset Indonesian Song Lyric Emotion)
echo "\n=== Memperbarui Master Data Genre ===\n";
$targetGenres = [
    'Pop',
    'Pop Rock',
    'Jazz/R&B',
    'Folk/Indie',
    'Pop Melayu/Dangdut',
    'Lainnya'
];

// Kosongkan dan masukkan 6 genre
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
$pdo->exec("TRUNCATE TABLE genres");
$stmtG = $pdo->prepare("INSERT INTO genres (nama_genre) VALUES (?)");
foreach ($targetGenres as $g) {
    $stmtG->execute([$g]);
    echo "  + Genre: $g\n";
}
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

echo "✓ Master genres berhasil diperbarui (6 genre).\n";

