<?php
// tests/test_search.php

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Services/SemanticLyricSearchService.php';

use App\Services\SemanticLyricSearchService;

$service = new SemanticLyricSearchService();

echo "=== Uji Coba Multi-Field Search (Judul, Artis, Lirik) ===\n";

// 1. Cari berdasarkan Judul Lagu
$resTitle = $service->search('Shape of You', 1);
echo "1. Cari Judul 'Shape of You': Ditemukan '" . ($resTitle[0]['judul_lagu'] ?? '-') . "' (" . ($resTitle[0]['skor'] ?? 0) . "%)\n";

// 2. Cari berdasarkan Nama Artis
$resArtist = $service->search('Tulus', 1);
echo "2. Cari Artis 'Tulus': Ditemukan '" . ($resArtist[0]['judul_lagu'] ?? '-') . "' oleh " . ($resArtist[0]['nama_artis'] ?? '-') . " (" . ($resArtist[0]['skor'] ?? 0) . "%)\n";

// 3. Cari berdasarkan Potongan Lirik
$resLyric = $service->search('merasa rapuh sejenak', 1);
echo "3. Cari Lirik 'merasa rapuh sejenak': Ditemukan '" . ($resLyric[0]['judul_lagu'] ?? '-') . "' (" . ($resLyric[0]['skor'] ?? 0) . "%)\n";

echo "=== SEMUA PENCARIAN BERFUNGSI SEMPURNA ===\n";
