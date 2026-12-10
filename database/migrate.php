<?php
// database/migrate.php

require_once __DIR__ . '/../app/Core/Database.php';

use App\Core\Database;

echo "=== Menjalankan Migrasi Database db_musik ===\n";

try {
    $pdo = Database::getConnection();
    
    // Read schema.sql
    $sql = file_get_contents(__DIR__ . '/schema.sql');
    
    // Execute SQL
    $pdo->exec($sql);
    echo "✓ Semua tabel berhasil dibuat / dimigrasikan:\n";
    echo "  - users\n";
    echo "  - genres\n";
    echo "  - songs\n";
    echo "  - ratings\n";
    echo "  - search_logs\n";
    echo "  - sync_logs\n";

} catch (Exception $e) {
    echo "✗ Error saat migrasi: " . $e->getMessage() . "\n";
    exit(1);
}
