<?php
require_once __DIR__ . '/../app/Core/Helpers.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Song.php';
require_once __DIR__ . '/../app/Models/Rating.php';
require_once __DIR__ . '/../app/Services/TfIdfService.php';
require_once __DIR__ . '/../app/Services/RecommendationService.php';

$rec = new \App\Services\RecommendationService();
$result = $rec->getRecommendations(3, 8);
echo "Recommendations for user 3 (intania):\n";
echo "Mode: " . $result['mode'] . "\n";
foreach ($result['items'] as $item) {
    echo "- " . $item['id_song'] . " : " . $item['judul_lagu'] . " (" . $item['nama_artis'] . ") | Skor: " . $item['skor'] . "% | Genre: " . $item['genre'] . "\n";
}

