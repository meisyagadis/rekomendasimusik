<?php
// app/Models/SyncLog.php

namespace App\Models;

use App\Core\Database;

class SyncLog
{
    public static function create(int $adminId, string $sumber): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO sync_logs (id_admin, sumber, status, total_baris, berhasil, gagal, mulai_at)
            VALUES (?, ?, 'berjalan', 0, 0, 0, NOW())
        ");
        $stmt->execute([$adminId, $sumber]);
        return (int)$pdo->lastInsertId();
    }

    public static function finish(int $idSync, string $status, int $total, int $berhasil, int $gagal, ?string $pesanError = null): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE sync_logs
            SET status = ?, total_baris = ?, berhasil = ?, gagal = ?, pesan_error = ?, selesai_at = NOW()
            WHERE id_sync = ?
        ");
        return $stmt->execute([$status, $total, $berhasil, $gagal, $pesanError, $idSync]);
    }

    public static function getRecent(int $limit = 10): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT sl.*, u.nama as nama_admin
            FROM sync_logs sl
            LEFT JOIN users u ON sl.id_admin = u.id_user
            ORDER BY sl.id_sync DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function delete(int $idSync): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM sync_logs WHERE id_sync = ?");
        $stmt->execute([$idSync]);
        return $stmt->rowCount() > 0;
    }
}
