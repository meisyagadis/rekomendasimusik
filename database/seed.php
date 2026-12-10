<?php
// database/seed.php

require_once __DIR__ . '/../app/Core/Database.php';

use App\Core\Database;

echo "=== Menjalankan Seeder Database db_musik ===\n";

try {
    $pdo = Database::getConnection();

    // 1. Seed Genres (6 Genre sesuai dataset Indonesian Song Lyric Emotion)
    $genres = [
        'Pop',
        'Pop Rock',
        'Jazz/R&B',
        'Folk/Indie',
        'Pop Melayu/Dangdut',
        'Lainnya'
    ];

    $stmtGenre = $pdo->prepare("INSERT INTO genres (nama_genre) VALUES (?) ON DUPLICATE KEY UPDATE nama_genre=nama_genre");
    foreach ($genres as $g) {
        $stmtGenre->execute([$g]);
    }
    echo "✓ Seed master genres berhasil (6 genre).\n";

    // 2. Seed Admin Default
    $adminEmail = 'admin@musicrec.local';
    $adminPass = password_hash('password', PASSWORD_BCRYPT);
    $stmtAdmin = $pdo->prepare("SELECT id_user FROM users WHERE email = ?");
    $stmtAdmin->execute([$adminEmail]);
    if (!$stmtAdmin->fetch()) {
        $stmtInsertAdmin = $pdo->prepare("INSERT INTO users (nama, email, password, role, genre_favorit, onboarding_selesai) VALUES (?, ?, ?, 'admin', 'Pop, Pop Rock, Jazz/R&B', 1)");
        $stmtInsertAdmin->execute(['Administrator MusicRec', $adminEmail, $adminPass]);
        echo "✓ Seed admin berhasil: email 'admin@musicrec.local' (password: 'password')\n";
    } else {
        $pdo->prepare("UPDATE users SET genre_favorit = 'Pop, Pop Rock, Jazz/R&B' WHERE email = ?")->execute([$adminEmail]);
        echo "ℹ Admin 'admin@musicrec.local' sudah ada (genre_favorit diperbarui).\n";
    }

    // 3. Seed Demo User
    $userEmail = 'user@musicrec.local';
    $stmtUser = $pdo->prepare("SELECT id_user FROM users WHERE email = ?");
    $stmtUser->execute([$userEmail]);
    $user = $stmtUser->fetch();
    if (!$user) {
        $userPass = password_hash('password', PASSWORD_BCRYPT);
        $stmtInsertUser = $pdo->prepare("INSERT INTO users (nama, email, password, role, genre_favorit, onboarding_selesai) VALUES (?, ?, ?, 'user', 'Pop, Pop Rock, Folk/Indie', 1)");
        $stmtInsertUser->execute(['User Demo', $userEmail, $userPass]);
        $idUser = (int)$pdo->lastInsertId();
        echo "✓ Seed user demo berhasil: email 'user@musicrec.local' (password: 'password')\n";
    } else {
        $idUser = (int)$user['id_user'];
        $pdo->prepare("UPDATE users SET genre_favorit = 'Pop, Pop Rock, Folk/Indie' WHERE id_user = ?")->execute([$idUser]);
        echo "ℹ User demo 'user@musicrec.local' sudah ada (genre_favorit diperbarui).\n";
    }

    // 4. Seed Beberapa Rating Awal untuk User Demo (jika belum ada rating)
    $stmtRatingCount = $pdo->prepare("SELECT COUNT(*) FROM ratings WHERE id_user = ?");
    $stmtRatingCount->execute([$idUser]);
    if ((int)$stmtRatingCount->fetchColumn() === 0) {
        // Ambil 6 lagu pertama untuk diberi rating
        $songs = $pdo->query("SELECT id_song FROM songs ORDER BY id_song ASC LIMIT 6")->fetchAll(PDO::FETCH_COLUMN);
        $ratingsSample = [5, 5, 4, 4, 3, 5];
        $stmtR = $pdo->prepare("INSERT INTO ratings (id_user, id_song, rating_val) VALUES (?, ?, ?)");
        foreach ($songs as $idx => $sid) {
            $val = $ratingsSample[$idx] ?? 4;
            $stmtR->execute([$idUser, $sid, $val]);
        }
        echo "✓ Seed 6 rating awal untuk User Demo berhasil.\n";
    }

    echo "=== SEEDER SELESAI DENGAN SUKSES ===\n";

} catch (\Exception $e) {
    echo "✗ Error saat seeder: " . $e->getMessage() . "\n";
}
