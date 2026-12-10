<?php
require_once __DIR__ . '/../app/Core/Database.php';

$pdo = \App\Core\Database::getConnection();

// 1. Definisikan 10 Genre Baru
$targetGenres = [
    'Pop',
    'Rock',
    'Dangdut',
    'Punk',
    'Emo',
    'Pop Punk',
    'R&B',
    'Jazz',
    'Shoegaze',
    'Metal'
];

echo "=== Memperbarui Master Genres ===\n";

// Disable foreign key checks sementara jika ada relasi
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
$pdo->exec("TRUNCATE TABLE genres");

$stmtInsert = $pdo->prepare("INSERT INTO genres (id_genre, nama_genre, created_at, updated_at) VALUES (?, ?, NOW(), NOW())");
$genreIdMap = [];
foreach ($targetGenres as $idx => $genreName) {
    $id = $idx + 1;
    $stmtInsert->execute([$id, $genreName]);
    $genreIdMap[$genreName] = $id;
    echo "✓ Added Genre #{$id}: {$genreName}\n";
}

$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

// 2. Mapping artis dataset lokal ke 10 genre baru
// Aturan cerdas pemetaan artis ke 10 genre
$artistMap = [
    // Dangdut
    'dangdut' => 'Dangdut',
    'rhoma irama' => 'Dangdut',
    'via vallen' => 'Dangdut',
    'nella kharisma' => 'Dangdut',
    'happy asmara' => 'Dangdut',
    'denny caknan' => 'Dangdut',
    'ndarboy genk' => 'Dangdut',
    'elvy sukaesih' => 'Dangdut',
    'meggy z' => 'Dangdut',
    'mansyur s' => 'Dangdut',
    'ayutingting' => 'Dangdut',
    'siti badriah' => 'Dangdut',
    'cita citata' => 'Dangdut',
    'zaskia gotik' => 'Dangdut',
    'didi kempot' => 'Dangdut',

    // Metal
    'burgerkill' => 'Metal',
    'deadsquad' => 'Metal',
    'seringai' => 'Metal',
    'j貌ks' => 'Metal',
    'siksakubur' => 'Metal',
    'besok bubar' => 'Metal',
    'avenged sevenfold' => 'Metal',
    'metallica' => 'Metal',
    'slipknot' => 'Metal',
    'iron maiden' => 'Metal',

    // Punk / Pop Punk
    'tipe-x' => 'Pop Punk',
    'the changcuters' => 'Pop Punk',
    'pee wee gaskins' => 'Pop Punk',
    'superman is dead' => 'Punk',
    'marjinal' => 'Punk',
    'blink-182' => 'Pop Punk',
    'green day' => 'Punk',
    'sum 41' => 'Pop Punk',
    'rocket rockers' => 'Pop Punk',
    'closehead' => 'Pop Punk',

    // Emo / Shoegaze
    'beeswax' => 'Emo',
    'alone at last' => 'Emo',
    'killing me inside' => 'Emo',
    'for revenge' => 'Emo',
    'my chemical romance' => 'Emo',
    'the used' => 'Emo',
    'saosin' => 'Emo',
    'paramore' => 'Emo',
    'slowdive' => 'Shoegaze',
    'my bloody valentine' => 'Shoegaze',
    'alvvays' => 'Shoegaze',
    'luster' => 'Shoegaze',
    'heals' => 'Shoegaze',
    'under the big bright yellow sun' => 'Shoegaze',
    'eastcape' => 'Shoegaze',
    'colorcode' => 'Shoegaze',

    // Jazz / R&B
    'maliq & d\'essentials' => 'Jazz',
    'tulus' => 'Jazz',
    'tomi j' => 'Jazz',
    'ardhito pramono' => 'Jazz',
    'glenn fredly' => 'R&B',
    'tompi' => 'Jazz',
    'ran' => 'R&B',
    'teza sumendra' => 'R&B',
    'marion jola' => 'R&B',
    'afgan' => 'R&B',
    'raisa' => 'R&B',
    'rizky febian' => 'R&B',
    'yura yunita' => 'Jazz',
    'kunto aji' => 'R&B',

    // Rock
    'slank' => 'Rock',
    'dewa 19' => 'Rock',
    'kotak' => 'Rock',
    'jamrud' => 'Rock',
    'boomerang' => 'Rock',
    'edane' => 'Rock',
    'gigi' => 'Rock',
    'sheila on 7' => 'Rock',
    'peterpan' => 'Rock',
    'noah' => 'Rock',
    'padi' => 'Rock',
    'ada band' => 'Rock',
    'samsons' => 'Rock',
    'ari lasso' => 'Rock',
    'andra and the backbone' => 'Rock',
    'god bless' => 'Rock',
    'rif' => 'Rock',
    'j-rocks' => 'Rock',
    'barasuara' => 'Rock',
    'efek rumah kaca' => 'Rock',
    'feast' => 'Rock',
    '.feast' => 'Rock',
    'hindia' => 'Rock',
    'fourtwnty' => 'Rock'
];

echo "\n=== Mengupdate Genre Lagu di Database ===\n";
$songs = $pdo->query("SELECT id_song, nama_artis, judul_lagu, genre FROM songs")->fetchAll(PDO::FETCH_ASSOC);

$stmtUpdateSong = $pdo->prepare("UPDATE songs SET genre = ? WHERE id_song = ?");

$counts = array_fill_keys($targetGenres, 0);

foreach ($songs as $s) {
    $sid = (int)$s['id_song'];
    $artistLower = mb_strtolower(trim($s['nama_artis']));
    $titleLower = mb_strtolower(trim($s['judul_lagu']));
    $oldGenre = $s['genre'] ?? '';

    $newGenre = 'Pop'; // default

    // Cek kecocokan artis
    $matched = false;
    foreach ($artistMap as $keyArtist => $gVal) {
        if (strpos($artistLower, $keyArtist) !== false || strpos($titleLower, $keyArtist) !== false) {
            $newGenre = $gVal;
            $matched = true;
            break;
        }
    }

    if (!$matched) {
        // Pemetaan dari genre lama jika belum terpetakan
        if (stripos($oldGenre, 'Rock') !== false) {
            $newGenre = 'Rock';
        } elseif (stripos($oldGenre, 'Dangdut') !== false || stripos($oldGenre, 'Melayu') !== false) {
            $newGenre = 'Dangdut';
        } elseif (stripos($oldGenre, 'Jazz') !== false) {
            $newGenre = 'Jazz';
        } elseif (stripos($oldGenre, 'R&B') !== false) {
            $newGenre = 'R&B';
        } elseif (stripos($oldGenre, 'Folk') !== false || stripos($oldGenre, 'Indie') !== false) {
            $newGenre = 'Rock';
        } else {
            $newGenre = 'Pop';
        }
    }

    $stmtUpdateSong->execute([$newGenre, $sid]);
    $counts[$newGenre]++;
}

echo "\nDistribusi 10 Genre pada Lagu:\n";
foreach ($counts as $g => $c) {
    echo "- {$g}: {$c} lagu\n";
}

echo "\n✓ Selesai migrasi 10 genre!\n";
