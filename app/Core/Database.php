<?php
// app/Core/Database.php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../../config/database.php';
            $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";

            try {
                self::$instance = new PDO($dsn, $config['username'], $config['password'], $config['options']);
            } catch (PDOException $e) {
                // If database doesn't exist, try connecting without dbname and create it
                if ($e->getCode() === 1049) {
                    $adminDsn = "mysql:host={$config['host']};port={$config['port']};charset={$config['charset']}";
                    $adminPdo = new PDO($adminDsn, $config['username'], $config['password']);
                    $adminPdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['database']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    self::$instance = new PDO($dsn, $config['username'], $config['password'], $config['options']);
                } else {
                    error_log("Database connection failed: " . $e->getMessage());
                    http_response_code(500);
                    die("Terjadi kesalahan koneksi database.");
                }
            }
        }

        return self::$instance;
    }
}
