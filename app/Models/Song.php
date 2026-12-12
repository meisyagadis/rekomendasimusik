<?php
// app/Models/Song.php

namespace App\Models;

use App\Core\Database;
use PDO;

class Song
{
    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM songs WHERE id_song = ?");
        $stmt->execute([$id]);
        $song = $stmt->fetch();
        return $song ?: null;
    }

    public static function findBySpotifyTrackId(string $spotifyTrackId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM songs WHERE spotify_track_id = ?");
        $stmt->execute([$spotifyTrackId]);
        $song = $stmt->fetch();
        return $song ?: null;
    }

    public static function findByTitleAndArtist(string $title, string $artist): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM songs 
            WHERE LOWER(TRIM(judul_lagu)) = LOWER(TRIM(?)) 
              AND LOWER(TRIM(nama_artis)) = LOWER(TRIM(?))
            LIMIT 1
        ");
        $stmt->execute([$title, $artist]);
        $song = $stmt->fetch();
        return $song ?: null;
    }

    private static function clamp(?string $value, int $maxLength): ?string
    {
        if ($value === null) {
            return null;
        }
        return mb_strlen($value, 'UTF-8') > $maxLength
            ? mb_substr($value, 0, $maxLength, 'UTF-8')
            : $value;
    }

    public static function upsert(array $data): int
    {
        $pdo = Database::getConnection();

        $spotifyTrackId = self::clamp($data['spotify_track_id'] ?? null, 100) ?? '';
        $judulLagu = self::clamp($data['judul_lagu'] ?? null, 150) ?? '';
        $namaArtis = self::clamp($data['nama_artis'] ?? null, 150) ?? '';
        $genre = self::clamp($data['genre'] ?? null, 100);
        $emotion = self::clamp($data['emotion'] ?? null, 50);

        // 1. Cek apakah lagu sudah ada berdasarkan spotify_track_id
        $existing = self::findBySpotifyTrackId($spotifyTrackId);

        // 2. Jika tidak ada via track_id, cek apakah sudah ada lagu dengan Judul & Artis yang sama (Deduplikasi Otomatis)
        if (!$existing && $judulLagu !== '' && $namaArtis !== '') {
            $existing = self::findByTitleAndArtist($judulLagu, $namaArtis);
        }

        if ($existing) {
            // Update lagu yang sudah ada (merge metadata)
            $stmt = $pdo->prepare("
                UPDATE songs SET
                    spotify_track_id = COALESCE(?, spotify_track_id),
                    genre = COALESCE(?, genre),
                    emotion = COALESCE(?, emotion),
                    lirik = CASE WHEN ? IS NOT NULL AND CHAR_LENGTH(?) > 20 THEN ? ELSE lirik END,
                    reff = COALESCE(?, reff),
                    album_cover_url = COALESCE(?, album_cover_url),
                    preview_url = COALESCE(?, preview_url),
                    embedded_at = COALESCE(?, embedded_at)
                WHERE id_song = ?
            ");
            $stmt->execute([
                $spotifyTrackId !== '' ? $spotifyTrackId : null,
                $genre,
                $emotion,
                $data['lirik'] ?? null,
                $data['lirik'] ?? '',
                $data['lirik'] ?? null,
                $data['reff'] ?? null,
                $data['album_cover_url'] ?? null,
                $data['preview_url'] ?? null,
                $data['embedded_at'] ?? null,
                $existing['id_song']
            ]);
            return (int)$existing['id_song'];
        }

        // 3. Jika benar-benar baru, insert ke tabel
        $stmt = $pdo->prepare("
            INSERT INTO songs (spotify_track_id, judul_lagu, nama_artis, genre, emotion, lirik, reff, album_cover_url, preview_url, embedded_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $spotifyTrackId,
            $judulLagu,
            $namaArtis,
            $genre,
            $emotion,
            $data['lirik'] ?? null,
            $data['reff'] ?? null,
            $data['album_cover_url'] ?? null,
            $data['preview_url'] ?? null,
            $data['embedded_at'] ?? null
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function getAllWithRatingByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT s.*, r.rating_val as rating_saya
            FROM songs s
            LEFT JOIN ratings r ON s.id_song = r.id_song AND r.id_user = ?
            ORDER BY s.id_song DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function getRecentCatalogWithRatingByUser(int $userId, int $limit = 24): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT s.*, r.rating_val as rating_saya
            FROM songs s
            LEFT JOIN ratings r ON s.id_song = r.id_song AND r.id_user = ?
            ORDER BY s.id_song DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $userId, \PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getByIdsWithUserRating(array $songIds, int $userId): array
    {
        if (empty($songIds)) return [];

        $pdo = Database::getConnection();
        $placeholders = implode(',', array_fill(0, count($songIds), '?'));
        
        $sql = "
            SELECT s.*, r.rating_val as rating_saya
            FROM songs s
            LEFT JOIN ratings r ON s.id_song = r.id_song AND r.id_user = ?
            WHERE s.id_song IN ($placeholders)
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array_merge([$userId], $songIds));
        
        $results = $stmt->fetchAll();
        $map = [];
        foreach ($results as $item) {
            $map[$item['id_song']] = $item;
        }

        // Return sorted according to original order
        $ordered = [];
        foreach ($songIds as $id) {
            if (isset($map[$id])) {
                $ordered[] = $map[$id];
            }
        }
        return $ordered;
    }

    public static function countAll(): int
    {
        $pdo = Database::getConnection();
        return (int)$pdo->query("SELECT COUNT(*) FROM songs")->fetchColumn();
    }

    public static function paginate(int $page = 1, int $perPage = 10, string $search = ''): array
    {
        $pdo = Database::getConnection();
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        $whereClause = "";
        $params = [];
        if ($search !== '') {
            $whereClause = "WHERE judul_lagu LIKE ? OR nama_artis LIKE ? OR genre LIKE ?";
            $term = "%{$search}%";
            $params = [$term, $term, $term];
        }

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM songs $whereClause");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $dataStmt = $pdo->prepare("
            SELECT id_song, spotify_track_id, judul_lagu, nama_artis, genre, emotion, lirik, album_cover_url, created_at
            FROM songs
            $whereClause
            ORDER BY id_song DESC
            LIMIT ? OFFSET ?
        ");
        foreach ($params as $k => $v) {
            $dataStmt->bindValue($k + 1, $v);
        }
        $dataStmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
        $dataStmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
        $dataStmt->execute();

        return [
            'data' => $dataStmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => max(1, (int)ceil($total / $perPage))
        ];
    }

    public static function delete(int $idSong): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM songs WHERE id_song = ?");
        $stmt->execute([$idSong]);
        return $stmt->rowCount() > 0;
    }
}
