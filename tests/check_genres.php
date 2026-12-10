<?php
require_once __DIR__ . '/../app/Core/Database.php';
$pdo = \App\Core\Database::getConnection();
$genres = $pdo->query('SELECT * FROM genres')->fetchAll(PDO::FETCH_ASSOC);
print_r($genres);

