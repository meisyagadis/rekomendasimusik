<?php
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Services/TfIdfService.php';

use App\Services\TfIdfService;

$service = new TfIdfService();
$t0 = microtime(true);
$model = $service->rebuildModel();
$took = round((microtime(true) - $t0) * 1000, 2);

echo "=== HASIL PEMBANGUNAN MODEL TF-IDF ===\n";
echo "Total Lagu (N)        : " . $model['N'] . "\n";
echo "Total Kosakata (DF)   : " . $model['vocab_count'] . "\n";
echo "Total Vektor Dokumen  : " . count($model['doc_vectors']) . "\n";
echo "Waktu Pembuatan       : {$took} ms\n";

// Cek sim antara lagu 1 (Surat Cinta) dan lagu 2 (Ya Sudahlah)
$vec1 = $model['doc_vectors'][1] ?? [];
$norm1 = $model['doc_norms'][1] ?? 0;
$vec2 = $model['doc_vectors'][2] ?? [];
$norm2 = $model['doc_norms'][2] ?? 0;

$sim12 = $service->cosineSimilarity($vec1, $norm1, $vec2, $norm2);
echo "Sim Lagu 1 & Lagu 2   : " . round($sim12, 4) . "\n";

// Cek sim lagu 1 dengan dirinya sendiri (harus 1.0)
$sim11 = $service->cosineSimilarity($vec1, $norm1, $vec1, $norm1);
echo "Sim Lagu 1 & Lagu 1   : " . round($sim11, 4) . "\n";

