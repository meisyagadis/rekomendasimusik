<?php
require_once __DIR__ . '/../app/Core/Database.php';

$pdo = \App\Core\Database::getConnection();

/**
 * Peta Genre Eksplisit & Presisi untuk Seluruh Artis di Database (213 Artis)
 * Kategori: Pop, Rock, Dangdut, Punk, Emo, Pop Punk, R&B, Jazz, Shoegaze, Metal
 */
$accurateArtistGenre = [
    // --- SHOEGAZE ---
    'colorcode' => 'Shoegaze',
    'eastcape' => 'Shoegaze',
    'slowdive' => 'Shoegaze',
    'my bloody valentine' => 'Shoegaze',
    'luster' => 'Shoegaze',
    'heals' => 'Shoegaze',
    'alvvays' => 'Shoegaze',
    'under the big bright yellow sun' => 'Shoegaze',

    // --- EMO ---
    'beeswax' => 'Emo',
    'killing me inside' => 'Emo',
    'for revenge' => 'Emo',
    'alone at last' => 'Emo',
    'diary depresiku' => 'Emo', // lagu Last Child bertema emo rock
    'my chemical romance' => 'Emo',
    'saosin' => 'Emo',
    'the used' => 'Emo',
    'paramore' => 'Emo',

    // --- POP PUNK & PUNK ---
    'tipe-x' => 'Pop Punk',
    'tipe x' => 'Pop Punk',
    'the changcuters' => 'Pop Punk',
    'pee wee gaskins' => 'Pop Punk',
    'the rain ft. endank soekamti' => 'Pop Punk',
    'endank soekamti' => 'Pop Punk',
    'closehead' => 'Pop Punk',
    'rocket rockers' => 'Pop Punk',
    'blink-182' => 'Pop Punk',
    'superman is dead' => 'Punk',
    'marjinal' => 'Punk',
    'green day' => 'Punk',

    // --- METAL ---
    'burgerkill' => 'Metal',
    'deadsquad' => 'Metal',
    'seringai' => 'Metal',
    'metallica' => 'Metal',
    'iron maiden' => 'Metal',
    'slipknot' => 'Metal',
    'avenged sevenfold' => 'Metal',

    // --- DANGDUT ---
    'ayu ting ting' => 'Dangdut',
    'king nassar' => 'Dangdut',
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

    // --- JAZZ ---
    'tulus' => 'Jazz',
    'ardhito pramono' => 'Jazz',
    'maliq & d\'essentials' => 'Jazz',
    'tompi' => 'Jazz',
    'monita tahalea' => 'Jazz',
    'ify alyssa' => 'Jazz',
    'ify alyssa ft aditya sofian' => 'Jazz',
    'jazz' => 'Jazz',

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
    'reza chandika, rendha rais, laleilmanino' => 'R&B',
    'diskoria, laleilmanino, eva celia' => 'R&B',
    'laleilmanino, dian sastrowardoyo' => 'R&B',
    'utha likumahuwa' => 'R&B',

    // --- ROCK ---
    'sheila on 7' => 'Rock',
    'sheila on7' => 'Rock',
    'so7' => 'Rock',
    'peterpan' => 'Rock',
    'peterpen' => 'Rock',
    'noah' => 'Rock',
    'peterpan/noah' => 'Rock',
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
    'd\'masiv feat pusakata' => 'Rock',
    'dmasiv feat. fiersa besari' => 'Rock',
    'geisha' => 'Rock',
    'last child' => 'Rock',
    'fiersa besari' => 'Rock',
    'feby putri feat. fiersa besari' => 'Rock',
    'hindia' => 'Rock',
    'barasuara' => 'Rock',
    'iwan fals' => 'Rock',
    'iwan fals ft noah' => 'Rock',
    'koes plus' => 'Rock',
    'panbers' => 'Rock',
    'god bless' => 'Rock',
    'jamrud' => 'Rock',
    'boomerang' => 'Rock',
    'edane' => 'Rock',
    'gigi' => 'Rock',
    'naff' => 'Rock',
    'letto' => 'Rock',
    'lyla' => 'Rock',
    'drive' => 'Rock',
    'hijau daun' => 'Rock',
    'kangen band' => 'Rock',
    'st12' => 'Rock',
    'stinky' => 'Rock',
    'repvblik' => 'Rock',
    'armada' => 'Rock',
    'wali' => 'Rock',
    'd\'bagindas' => 'Rock',
    'virzha' => 'Rock',
    'firman siagian' => 'Rock',
    'govinda' => 'Rock',
    'the virgin' => 'Rock',
    'utopia' => 'Rock',
    'once mekel' => 'Rock',
    'amigdala' => 'Rock',
    'soegi bornean' => 'Rock',
    'souljah' => 'Rock',
    'steven & coconuttreez' => 'Rock',
    '420' => 'Rock',
    'fana merah jambu' => 'Rock',
    'kota mati' => 'Rock',
    'khayalan tingkat tinggi' => 'Rock',
    'yang terdalam' => 'Rock'
];

echo "=== Menerapkan Pemetaan Genre Selaras ke Seluruh Lagu ===\n";

$songs = $pdo->query("SELECT id_song, nama_artis, judul_lagu, genre FROM songs")->fetchAll(PDO::FETCH_ASSOC);

$stmtUpdate = $pdo->prepare("UPDATE songs SET genre = ? WHERE id_song = ?");

$stats = [
    'Pop' => 0,
    'Rock' => 0,
    'Dangdut' => 0,
    'Punk' => 0,
    'Emo' => 0,
    'Pop Punk' => 0,
    'R&B' => 0,
    'Jazz' => 0,
    'Shoegaze' => 0,
    'Metal' => 0
];

foreach ($songs as $s) {
    $sid = (int)$s['id_song'];
    $artist = mb_strtolower(trim($s['nama_artis']));
    $title = mb_strtolower(trim($s['judul_lagu']));

    $assigned = 'Pop'; // default untuk penyanyi pop solo: Chrisye, Judika, Tiara Andini, Lyodra, Mahalini, BCL, dll.

    // 1. Cek dari kamus artis eksplisit
    if (isset($accurateArtistGenre[$artist])) {
        $assigned = $accurateArtistGenre[$artist];
    } else {
        // Cek substring
        foreach ($accurateArtistGenre as $key => $gVal) {
            if (strpos($artist, $key) !== false || strpos($title, $key) !== false) {
                $assigned = $gVal;
                break;
            }
        }
    }

    $stmtUpdate->execute([$assigned, $sid]);
    $stats[$assigned]++;
}

echo "Hasil Penyelarasan Genre Lagu:\n";
foreach ($stats as $genre => $count) {
    echo sprintf("- %-10s : %d lagu\n", $genre, $count);
}

echo "\n✓ Berhasil menyelaraskan seluruh genre lagu dengan akurat!\n";

