<?php
// app/Models/SearchLog.php

namespace App\Models;

use App\Core\Database;

class SearchLog
{
    public static function log(int $userId, string $query, int $jumlahHasil, ?int $idSongTeratas = null, ?float $skorTeratas = null): void
    {
        $idSongTeratas = (!empty($idSongTeratas) && $idSongTeratas > 0) ? $idSongTeratas : null;
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO search_logs (id_user, query_lirik, jumlah_hasil, id_song_teratas, skor_teratas, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$userId, $query, $jumlahHasil, $idSongTeratas, $skorTeratas]);
    }

    public static function getTopQueries(int $limit = 10): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT query_lirik, COUNT(*) as frekuensi, MAX(created_at) as terakhir_dicari
            FROM search_logs
            GROUP BY query_lirik
            ORDER BY frekuensi DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
