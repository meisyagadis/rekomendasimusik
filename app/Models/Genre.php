<?php
// app/Models/Genre.php

namespace App\Models;

use App\Core\Database;

class Genre
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT * FROM genres ORDER BY nama_genre ASC")->fetchAll();
    }

    public static function pluckNames(): array
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT nama_genre FROM genres ORDER BY nama_genre ASC")->fetchAll(\PDO::FETCH_COLUMN);
    }
}
