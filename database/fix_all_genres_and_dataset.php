<?php
// database/fix_all_genres_and_dataset.php

require_once __DIR__ . '/../app/Core/Database.php';

use App\Core\Database;

$pdo = Database::getConnection();

echo "==========================================================\n";
echo "   MEMPERBAIKI & MENYINKRONKAN GENRE DATASET & DATABASE   \n";
echo "==========================================================\n\n";

// 1. MASTER 10 GENRE RESMI & ELEGAN
$masterGenres = [
    1  => 'Pop',
    2  => 'Rock',
    3  => 'Folk/Indie',
    4  => 'R&B',
    5  => 'Jazz',
    6  => 'Dangdut',
    7  => 'Pop Punk',
    8  => 'Punk',
    9  => 'Emo',
    10 => 'Metal'
];

echo "1. Memperbarui tabel master `genres`...\n";
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
$pdo->exec("TRUNCATE TABLE genres");
$stmtG = $pdo->prepare("INSERT INTO genres (id_genre, nama_genre, created_at, updated_at) VALUES (?, ?, NOW(), NOW())");
foreach ($masterGenres as $id => $name) {
    $stmtG->execute([$id, $name]);
    echo "   [✓] Genre #{$id}: {$name}\n";
}
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

// 2. PEMETAAN ARTIS & JUDUL KE GENRE YANG AKURAT
$taxonomy = [
    // --- FOLK / INDIE ---
    'fourtwnty' => 'Folk/Indie',
    '420' => 'Folk/Indie',
    'fiersa besari' => 'Folk/Indie',
    'dmasiv feat. fiersa besari' => 'Folk/Indie',
    'feby putri feat. fiersa besari' => 'Folk/Indie',
    'feby putri nc' => 'Folk/Indie',
    'feby putri' => 'Folk/Indie',
    'nadin amizah' => 'Folk/Indie',
    'hindia' => 'Folk/Indie',
    'pamungkas' => 'Folk/Indie',
    'barasuara' => 'Folk/Indie',
    'soegi bornean' => 'Folk/Indie',
    'amigdala' => 'Folk/Indie',
    'idgitaf' => 'Folk/Indie',
    'dere' => 'Folk/Indie',
    'danar' => 'Folk/Indie',
    'raissa anggiani' => 'Folk/Indie',
    'raissa' => 'Folk/Indie',
    'misellia' => 'Folk/Indie',
    'budi doremi' => 'Folk/Indie',
    'dengarkan dia' => 'Folk/Indie',
    'reza darmawangsa' => 'Folk/Indie',
    'd\'masiv feat pusakata' => 'Folk/Indie',

    // --- POP PUNK & PUNK ---
    'tipe-x' => 'Pop Punk',
    'tipe x' => 'Pop Punk',
    'the changcuters' => 'Pop Punk',
    'the rain ft. endank soekamti' => 'Pop Punk',
    'endank soekamti' => 'Pop Punk',
    'pee wee gaskins' => 'Pop Punk',
    'closehead' => 'Pop Punk',
    'rocket rockers' => 'Pop Punk',
    'sind3ntosca' => 'Pop Punk',
    'superman is dead' => 'Punk',
    'marjinal' => 'Punk',

    // --- EMO ---
    'last child' => 'Emo',
    'virgoun, last child' => 'Emo',
    'virgoun feat. last child' => 'Emo',
    'for revenge' => 'Emo',
    'killing me inside' => 'Emo',
    'alone at last' => 'Emo',

    // --- DANGDUT / POP MELAYU ---
    'via vallen' => 'Dangdut',
    'cover by via vallen' => 'Dangdut',
    'rhoma irama' => 'Dangdut',
    'denny caknan' => 'Dangdut',
    'happy asmara' => 'Dangdut',
    'ndarboy genk' => 'Dangdut',
    'didi kempot' => 'Dangdut',
    'meggy z' => 'Dangdut',
    'mansyur s' => 'Dangdut',
    'nella kharisma' => 'Dangdut',
    'king nassar' => 'Dangdut',
    'ayu ting ting' => 'Dangdut',
    'wali' => 'Dangdut',
    'kangen band' => 'Dangdut',
    'st12' => 'Dangdut',
    'd\'bagindas' => 'Dangdut',
    'tommy j pisa' => 'Dangdut',

    // --- JAZZ ---
    'tompi' => 'Jazz',
    'ardhito pramono' => 'Jazz',
    'maliq & d\'essentials' => 'Jazz',
    'monita tahalea' => 'Jazz',
    'ify alyssa' => 'Jazz',
    'ify alyssa ft aditya sofian' => 'Jazz',

    // --- R&B ---
    'glenn fredly' => 'R&B',
    'glenn fredly, tulus, and yovie widianto' => 'R&B',
    'raisa' => 'R&B',
    'rizky febian' => 'R&B',
    'rizky febian, mikha tambayong' => 'R&B',
    'marion jola' => 'R&B',
    'marion jola, rizky febian' => 'R&B',
    'ran' => 'R&B',
    'afgan' => 'R&B',
    'kunto aji' => 'R&B',
    'teza sumendra' => 'R&B',
    'yura yunita' => 'R&B',
    'yura yunita ft. glenn fredly' => 'R&B',
    'gac' => 'R&B',
    'reza artamevia' => 'R&B',
    'diskoria, laleilmanino, eva celia' => 'R&B',
    'laleilmanino, dian sastrowardoyo' => 'R&B',
    'reza chandika, rendha rais, laleilmanino' => 'R&B',
    'utha likumahuwa' => 'R&B',
    'dekat' => 'R&B',
    'tangga' => 'R&B',
    'wonder boys' => 'R&B',

    // --- ROCK ---
    'sheila on 7' => 'Rock',
    'sheila on7' => 'Rock',
    'so7' => 'Rock',
    'peterpan' => 'Rock',
    'peterpan/noah' => 'Rock',
    'peterpen' => 'Rock',
    'noah' => 'Rock',
    'dewa' => 'Rock',
    'dewa 19' => 'Rock',
    'dewa19' => 'Rock',
    'slank' => 'Rock',
    'kotak' => 'Rock',
    'cokelat' => 'Rock',
    'andra and the backbone' => 'Rock',
    'ari lasso' => 'Rock',
    'padi' => 'Rock',
    'ada band' => 'Rock',
    'ada band feat gita gutawa' => 'Rock',
    'samsons' => 'Rock',
    'nidji' => 'Rock',
    'd\'masiv' => 'Rock',
    'geisha' => 'Rock',
    'iwan fals' => 'Rock',
    'iwan fals ft noah' => 'Rock',
    'koes plus' => 'Rock',
    'panbers' => 'Rock',
    'naff' => 'Rock',
    'letto' => 'Rock',
    'lyla' => 'Rock',
    'drive' => 'Rock',
    'hijau daun' => 'Rock',
    'stinky' => 'Rock',
    'repvblik' => 'Rock',
    'armada' => 'Rock',
    'virzha' => 'Rock',
    'firman siagian' => 'Rock',
    'govinda' => 'Rock',
    'the virgin' => 'Rock',
    'utopia' => 'Rock',
    'once mekel' => 'Rock',
    'bondan prakoso' => 'Rock',
    'bondan & fade2black' => 'Rock',
    'bondan prakoso, fade2black' => 'Rock',
    'potret' => 'Rock',
    'jikustik' => 'Rock',
    'souljah' => 'Rock',
    'steven & coconuttreez' => 'Rock',

    // --- METAL ---
    'burgerkill' => 'Metal',
    'deadsquad' => 'Metal',
    'seringai' => 'Metal',
    'siksakubur' => 'Metal',
    'jasad' => 'Metal'
];

// 3. DAFTAR PERBAIKAN BARIS SWAPPED (ARTIS/JUDUL TERBALIK) DI DATASET
$swappedFixes = [
    63  => ['peterpan/noah', 'bintang di surga'],
    90  => ['rizky febian', 'hingga tua bersama'],
    91  => ['tiara andini', 'usai'],
    92  => ['bunga citra lestari', 'kecewa'],
    93  => ['anggi marito', 'tak segampang itu'],
    95  => ['lyodra', 'ego'],
    96  => ['fourtwnty', 'fana merah jambu'],
    97  => ['hivi!', 'orang ke 3'],
    98  => ['afgan', 'jodoh pasti bertemu'],
    99  => ['gac', 'bahagia'],
    330 => ['virgoun', 'surat cinta untuk starla'],
    331 => ['noah', 'yang terdalam'],
    332 => ['last child', 'diary depresiku'],
    333 => ['virgoun', 'orang yang sama'],
    334 => ['vidi aldiano', 'status palsu'],
    335 => ['virgoun, last child', 'maha pemilik hati'],
    336 => ['pamungkas', 'kenangan manis'],
    337 => ['noah', 'kota mati'],
    338 => ['noah', 'wanitaku'],
    339 => ['noah', 'khayalan tingkat tinggi'],
];

// Helper penentu genre
function resolveGenre(string $artist, string $title, array $taxonomy): string {
    $a = mb_strtolower(trim($artist));
    $t = mb_strtolower(trim($title));

    // Cek judul spesifik
    if (strpos($t, 'fana merah jambu') !== false) return 'Folk/Indie';
    if (strpos($t, 'diary depresiku') !== false || strpos($t, 'duka') !== false) return 'Emo';
    if (strpos($t, 'asmalibrasi') !== false) return 'Folk/Indie';
    if (strpos($t, 'runtuh') !== false) return 'Folk/Indie';
    if (strpos($t, 'surat cinta untuk starla') !== false) return 'Pop';

    // Cek artis di taksonomi
    if (isset($taxonomy[$a])) {
        return $taxonomy[$a];
    }

    foreach ($taxonomy as $pattern => $genre) {
        if (strpos($a, $pattern) !== false) {
            return $genre;
        }
    }

    return 'Pop';
}

echo "\n2. Memproses berkas `indo-song-emot (1).csv`...\n";
$inputCsv = __DIR__ . '/../indo-song-emot (1).csv';
$fh = fopen($inputCsv, 'r');
if (!$fh) {
    die("Gagal membuka $inputCsv\n");
}

$header = fgetcsv($fh);
$outputRows = [];
$genreCounts = [];

while (($row = fgetcsv($fh)) !== false) {
    if (empty($row) || !isset($row[1])) continue;
    $idx = (int)$row[0];
    $rawTitle = trim($row[1]);
    $rawArtist = trim($row[2]);
    $full = $row[3] ?? '';
    $reff = $row[4] ?? '';
    $emotion = $row[5] ?? '';

    // Cek apakah tertukar
    if (isset($swappedFixes[$idx])) {
        $cleanArtist = $swappedFixes[$idx][0];
        $cleanTitle = $swappedFixes[$idx][1];
    } else {
        $cleanTitle = $rawTitle;
        $cleanArtist = $rawArtist;
    }

    $genre = resolveGenre($cleanArtist, $cleanTitle, $taxonomy);
    $genreCounts[$genre] = ($genreCounts[$genre] ?? 0) + 1;

    // Susun baris baru dengan kolom genre
    $outputRows[] = [
        'id' => $idx,
        'title' => $cleanTitle,
        'artist' => $cleanArtist,
        'genre' => $genre,
        'emotion' => $emotion,
        'full' => $full,
        'reff' => $reff
    ];
}
fclose($fh);

// Tulis kembali indo-song-emot (1).csv dengan kolom genre
$fhOut = fopen($inputCsv, 'w');
fputcsv($fhOut, ['id', 'title', 'artist', 'genre', 'emotion', 'full', 'reff']);
foreach ($outputRows as $r) {
    fputcsv($fhOut, [$r['id'], $r['title'], $r['artist'], $r['genre'], $r['emotion'], $r['full'], $r['reff']]);
}
fclose($fhOut);
echo "   [✓] Berkas `indo-song-emot (1).csv` berhasil diperbarui (" . count($outputRows) . " lagu)!\n";

// 3. TULIS JUGA KE `database/dataset/indonesian_song_lyric_emotion.csv`
$datasetCsv = __DIR__ . '/dataset/indonesian_song_lyric_emotion.csv';
$fhDs = fopen($datasetCsv, 'w');
fputcsv($fhDs, ['title', 'artist', 'full', 'reff', 'emotion', 'genre', 'genre_status']);
foreach ($outputRows as $r) {
    fputcsv($fhDs, [$r['title'], $r['artist'], $r['full'], $r['reff'], $r['emotion'], $r['genre'], 'tinggi']);
}
fclose($fhDs);
echo "   [✓] Berkas `database/dataset/indonesian_song_lyric_emotion.csv` berhasil diselaraskan!\n";

// 4. PERBARUI DATABASE TABEL SONGS
echo "\n3. Memperbarui tabel `songs` di database MySQL...\n";
$updateSongStmt = $pdo->prepare("
    UPDATE songs 
    SET judul_lagu = ?, nama_artis = ?, genre = ?, emotion = ?
    WHERE id_song = ?
");

$dbUpdated = 0;
foreach ($outputRows as $r) {
    $dbId = $r['id'] + 1; // ID di database berbasis 1
    $displayTitle = ucwords(mb_strtolower($r['title'], 'UTF-8'));
    $displayArtist = ucwords(mb_strtolower($r['artist'], 'UTF-8'));
    $updateSongStmt->execute([$displayTitle, $displayArtist, $r['genre'], $r['emotion'], $dbId]);
    $dbUpdated++;
}
echo "   [✓] Berhasil memperbarui genre & identitas {$dbUpdated} lagu di database!\n\n";

echo "=== DISTRIBUSI GENRE FINAL (361 LAGU) ===\n";
arsort($genreCounts);
foreach ($genreCounts as $g => $c) {
    printf("   • %-15s : %3d lagu\n", $g, $c);
}
echo "==========================================\n";
