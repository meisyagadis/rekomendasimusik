<?php
// app/Models/User.php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO users (nama, email, password, role, genre_favorit, onboarding_selesai)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['nama'],
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['role'] ?? 'user',
            $data['genre_favorit'] ?? null,
            $data['onboarding_selesai'] ?? 0
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $fields = [];
        $values = [];

        if (isset($data['nama'])) {
            $fields[] = "nama = ?";
            $values[] = $data['nama'];
        }
        if (isset($data['email'])) {
            $fields[] = "email = ?";
            $values[] = $data['email'];
        }
        if (!empty($data['password'])) {
            $fields[] = "password = ?";
            $values[] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        if (isset($data['role'])) {
            $fields[] = "role = ?";
            $values[] = $data['role'];
        }
        if (array_key_exists('genre_favorit', $data)) {
            $fields[] = "genre_favorit = ?";
            $values[] = $data['genre_favorit'];
        }
        if (isset($data['onboarding_selesai'])) {
            $fields[] = "onboarding_selesai = ?";
            $values[] = $data['onboarding_selesai'] ? 1 : 0;
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;
        $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id_user = ?";
        return $pdo->prepare($sql)->execute($values);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM users WHERE id_user = ?");
        return $stmt->execute([$id]);
    }

    public static function paginate(int $page = 1, int $perPage = 10, string $search = ''): array
    {
        $pdo = Database::getConnection();
        $offset = ($page - 1) * $perPage;

        $whereClause = "";
        $params = [];
        if (!empty($search)) {
            $whereClause = "WHERE nama LIKE ? OR email LIKE ? OR role LIKE ?";
            $term = "%{$search}%";
            $params = [$term, $term, $term];
        }

        // Count
        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM users $whereClause");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        // Data
        $dataStmt = $pdo->prepare("
            SELECT id_user, nama, email, role, genre_favorit, onboarding_selesai, created_at 
            FROM users 
            $whereClause 
            ORDER BY id_user DESC 
            LIMIT ? OFFSET ?
        ");
        $allParams = array_merge($params, [$perPage, $offset]);
        // Binding limit and offset explicitly as INT if needed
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
            'total_pages' => (int)ceil($total / $perPage)
        ];
    }

    public static function countRatings(int $userId): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM ratings WHERE id_user = ?");
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }
}
