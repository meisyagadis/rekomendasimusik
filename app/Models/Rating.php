<?php
// app/Models/Rating.php

namespace App\Models;

use App\Core\Database;
use PDO;

class Rating
{
    public static function upsert(int $userId, int $songId, int $ratingVal): bool
    {
        if ($ratingVal < 1 || $ratingVal > 5) {
            return false;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO ratings (id_user, id_song, rating_val, created_at, updated_at)
            VALUES (?, ?, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                rating_val = VALUES(rating_val),
                updated_at = NOW()
        ");
        return $stmt->execute([$userId, $songId, $ratingVal]);
    }

    public static function delete(int $idRating, int $userId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM ratings WHERE id_rating = ? AND id_user = ?");
        return $stmt->execute([$idRating, $userId]);
    }

    public static function getHistoryByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT r.*, s.judul_lagu, s.nama_artis, s.genre, s.album_cover_url, s.preview_url, s.spotify_track_id
            FROM ratings r
            JOIN songs s ON r.id_song = s.id_song
            WHERE r.id_user = ?
            ORDER BY r.updated_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function getRatedSongIds(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT id_song FROM ratings WHERE id_user = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function getStatsByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_rating,
                COALESCE(AVG(rating_val), 0) as avg_rating
            FROM ratings 
            WHERE id_user = ?
        ");
        $stmt->execute([$userId]);
        $stat = $stmt->fetch();

        return [
            'total' => (int)($stat['total_rating'] ?? 0),
            'avg' => round((float)($stat['avg_rating'] ?? 0), 1)
        ];
    }

    public static function getGlobalStats(): array
    {
        $pdo = Database::getConnection();
        
        $totalRating = (int)$pdo->query("SELECT COUNT(*) FROM ratings")->fetchColumn();
        $avgRating = round((float)$pdo->query("SELECT COALESCE(AVG(rating_val), 0) FROM ratings")->fetchColumn(), 2);

        // Distribusi bintang (1..5)
        $stmtDist = $pdo->query("
            SELECT rating_val, COUNT(*) as jumlah 
            FROM ratings 
            GROUP BY rating_val 
            ORDER BY rating_val ASC
        ");
        $distRows = $stmtDist->fetchAll();
        $distribution = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
        foreach ($distRows as $r) {
            $distribution[(int)$r['rating_val']] = (int)$r['jumlah'];
        }

        return [
            'total' => $totalRating,
            'avg' => $avgRating,
            'distribution' => $distribution
        ];
    }

    public static function getAllRatingsMatrix(): array
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT id_user, id_song, rating_val FROM ratings")->fetchAll();
    }
}
