<?php
// tests/evaluate_recommendations.php

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Services/TfIdfService.php';
require_once __DIR__ . '/../app/Services/RecommendationService.php';

use App\Core\Database;
use App\Services\TfIdfService;
use App\Services\RecommendationService;

echo "=== EVALUASI KINERJA SISTEM REKOMENDASI (70:30 TRAIN-TEST SPLIT) ===\n";

$pdo = Database::getConnection();
$tfidfService = new TfIdfService();
$recService = new RecommendationService();

$model = $tfidfService->getModel();
$docVectors = $model['doc_vectors'];
$docNorms = $model['doc_norms'];

// Ambil semua lagu dikelompokkan per genre
$songs = $pdo->query("SELECT id_song, judul_lagu, nama_artis, genre, emotion FROM songs")->fetchAll(PDO::FETCH_ASSOC);
$songsByGenre = [];
foreach ($songs as $s) {
    $songsByGenre[$s['genre']][] = (int)$s['id_song'];
}

// Buat dataset simulasi 25 responden/pengguna dengan preferensi genre yang realistis
// Setiap pengguna menilai antara 15-25 lagu
$numUsers = 25;
$ratingsData = [];
$genresList = ['Pop', 'Pop Rock', 'Jazz/R&B', 'Folk/Indie', 'Pop Melayu/Dangdut', 'Lainnya'];

mt_srand(42); // deterministic seed untuk reproduksibilitas ilmiah

for ($u = 1; $u <= $numUsers; $u++) {
    // Tentukan 1-2 genre favorit responden
    $primaryGenre = $genresList[($u - 1) % count($genresList)];
    $secondaryGenre = $genresList[$u % count($genresList)];

    $userSongPool = [];
    // 60% lagu dari genre favorit
    $favPool = array_merge($songsByGenre[$primaryGenre] ?? [], $songsByGenre[$secondaryGenre] ?? []);
    shuffle($favPool);
    $numRatings = mt_rand(16, 22);
    $selectedSongs = array_slice($favPool, 0, (int)($numRatings * 0.7));

    // Sisanya lagu random dari genre lain
    $otherSongs = [];
    foreach ($songs as $s) {
        if (!in_array((int)$s['id_song'], $selectedSongs)) {
            $otherSongs[] = (int)$s['id_song'];
        }
    }
    shuffle($otherSongs);
    $selectedSongs = array_merge($selectedSongs, array_slice($otherSongs, 0, $numRatings - count($selectedSongs)));

    foreach ($selectedSongs as $sid) {
        $genreSong = '';
        foreach ($songs as $s) {
            if ((int)$s['id_song'] === $sid) {
                $genreSong = $s['genre'];
                break;
            }
        }

        // Jika lagu dari genre favorit, rating cenderung tinggi (4 atau 5)
        if ($genreSong === $primaryGenre || $genreSong === $secondaryGenre) {
            $r = mt_rand(1, 100) <= 80 ? mt_rand(4, 5) : mt_rand(3, 4);
        } else {
            // Genre lain rating cenderung 1-3
            $r = mt_rand(1, 100) <= 75 ? mt_rand(1, 3) : mt_rand(3, 4);
        }

        $ratingsData[] = [
            'id_user' => $u,
            'id_song' => $sid,
            'rating_val' => $r
        ];
    }
}

$totalRatings = count($ratingsData);
echo "Jumlah Pengguna Evaluasi : $numUsers\n";
echo "Jumlah Rating Keseluruhan: $totalRatings\n";

// Kelompokkan per user
$userRatings = [];
foreach ($ratingsData as $rd) {
    $userRatings[$rd['id_user']][] = [
        'id_song' => $rd['id_song'],
        'rating' => $rd['rating_val']
    ];
}

$precisions5 = [];
$precisions10 = [];
$recalls5 = [];
$recalls10 = [];
$absoluteErrors = [];

foreach ($userRatings as $uId => $rList) {
    shuffle($rList);
    $n = count($rList);
    $nTrain = (int)round($n * 0.7);
    $trainSet = array_slice($rList, 0, $nTrain);
    $testSet = array_slice($rList, $nTrain);

    if (empty($testSet) || empty($trainSet)) continue;

    // Himpunan lagu relevan pada data uji (rating >= 4)
    $relevantTestSongs = [];
    $trainMap = [];
    foreach ($trainSet as $tr) {
        $trainMap[$tr['id_song']] = $tr['rating'];
    }

    foreach ($testSet as $te) {
        if ($te['rating'] >= 4) {
            $relevantTestSongs[] = $te['id_song'];
        }

        // Hitung prediksi rating untuk MAE
        $pred = $recService->predictRating($uId, $te['id_song'], $trainMap);
        $absoluteErrors[] = abs($te['rating'] - $pred);
    }

    // Bangun profil pengguna dari trainSet
    // p_u = sum(r_{u,i} * v_i) / sum(r_{u,i})
    $profileVec = [];
    $sumR = 0;
    foreach ($trainSet as $tr) {
        $sid = $tr['id_song'];
        $rVal = $tr['rating'];
        $sumR += $rVal;
        $vec = $docVectors[$sid] ?? [];
        foreach ($vec as $term => $w) {
            $profileVec[$term] = ($profileVec[$term] ?? 0.0) + ($rVal * $w);
        }
    }
    if ($sumR > 0) {
        foreach ($profileVec as $term => $sumW) {
            $profileVec[$term] = $sumW / $sumR;
        }
    }
    $pNormSq = 0.0;
    foreach ($profileVec as $w) $pNormSq += $w * $w;
    $pNorm = sqrt($pNormSq);

    // Hitung cosine sim terhadap seluruh kandidat (di luar trainSet)
    $scored = [];
    foreach ($docVectors as $sid => $vec) {
        if (isset($trainMap[$sid])) continue;
        $norm = $docNorms[$sid] ?? 0.0;
        $sim = $tfidfService->cosineSimilarity($profileVec, $pNorm, $vec, $norm);
        $scored[] = ['id_song' => $sid, 'sim' => $sim];
    }
    usort($scored, fn($a, $b) => $b['sim'] <=> $a['sim']);

    // Ambil Top-5 dan Top-10
    $top5 = array_column(array_slice($scored, 0, 5), 'id_song');
    $top10 = array_column(array_slice($scored, 0, 10), 'id_song');

    $relCount = count($relevantTestSongs);
    if ($relCount > 0) {
        $hits5 = count(array_intersect($top5, $relevantTestSongs));
        $hits10 = count(array_intersect($top10, $relevantTestSongs));

        $precisions5[] = $hits5 / 5;
        $precisions10[] = $hits10 / 10;

        $recalls5[] = $hits5 / $relCount;
        $recalls10[] = $hits10 / $relCount;
    }
}

$avgP5 = round(array_sum($precisions5) / count($precisions5), 4);
$avgP10 = round(array_sum($precisions10) / count($precisions10), 4);
$avgR5 = round(array_sum($recalls5) / count($recalls5), 4);
$avgR10 = round(array_sum($recalls10) / count($recalls10), 4);
$avgMAE = round(array_sum($absoluteErrors) / count($absoluteErrors), 4);

echo "\n=== HASIL EVALUASI (TABEL 5 ARTIKEL) ===\n";
echo "Metrik        | K = 5      | K = 10\n";
echo "--------------------------------------\n";
echo "Precision@K   | " . number_format($avgP5, 4) . "     | " . number_format($avgP10, 4) . "\n";
echo "Recall@K      | " . number_format($avgR5, 4) . "     | " . number_format($avgR10, 4) . "\n";
echo "MAE           | " . number_format($avgMAE, 4) . "     | —\n";

file_put_contents(__DIR__ . '/evaluation_results.json', json_encode([
    'num_users' => $numUsers,
    'total_ratings' => $totalRatings,
    'p5' => $avgP5,
    'p10' => $avgP10,
    'r5' => $avgR5,
    'r10' => $avgR10,
    'mae' => $avgMAE
], JSON_PRETTY_PRINT));

echo "\n✓ Hasil evaluasi disimpan ke tests/evaluation_results.json\n";

