<?php
/**
 * sync_genres_spotify_style.php
 * 
 * Menyinkronkan genre semua lagu di database menggunakan mapping komprehensif
 * yang selaras dengan genre di Spotify untuk artis-artis Indonesia.
 * 
 * Genre yang didukung (10 genre master):
 * Pop, Rock, Dangdut, Punk, Emo, Pop Punk, R&B, Jazz, Shoegaze, Metal
 */

$cfg = require __DIR__ . '/../config/database.php';
$dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['database']};charset={$cfg['charset']}";
$pdo = new PDO($dsn, $cfg['username'], $cfg['password'], $cfg['options']);

echo "=== SYNC GENRE LAGU (Spotify-style mapping) ===" . PHP_EOL;
echo "Genre master: Pop, Rock, Dangdut, Punk, Emo, Pop Punk, R&B, Jazz, Shoegaze, Metal" . PHP_EOL . PHP_EOL;

// ===========================================================
// MAPPING ARTIS → GENRE (berdasarkan genre Spotify yang nyata)
// ===========================================================
$artistGenreMap = [
    // ======== DANGDUT ========
    'rhoma irama'           => 'Dangdut',
    'via vallen'            => 'Dangdut',
    'ayu ting ting'         => 'Dangdut',
    'nella kharisma'        => 'Dangdut',
    'happy asmara'          => 'Dangdut',
    'denny caknan'          => 'Dangdut',
    'ndarboy genk'          => 'Dangdut',
    'ndarboy'               => 'Dangdut',
    'mansyur s'             => 'Dangdut',
    'meggy z'               => 'Dangdut',
    'elvy sukaesih'         => 'Dangdut',
    'didi kempot'           => 'Dangdut',
    'king nassar'           => 'Dangdut',
    'cover by via vallen'   => 'Dangdut',
    'sodiq'                 => 'Dangdut',
    'inul daratista'        => 'Dangdut',
    'rita sugiarto'         => 'Dangdut',
    'hamdan att'            => 'Dangdut',
    'ikke nurjanah'         => 'Dangdut',
    'evie tamala'           => 'Dangdut',

    // ======== METAL ========
    'burgerkill'            => 'Metal',
    'deadsquad'             => 'Metal',
    'seringai'              => 'Metal',
    'siksakubur'            => 'Metal',
    'jasad'                 => 'Metal',
    'tengkorak'             => 'Metal',
    'metallica'             => 'Metal',
    'slipknot'              => 'Metal',
    'iron maiden'           => 'Metal',
    'avenged sevenfold'     => 'Metal',
    'slayer'                => 'Metal',
    'megadeth'              => 'Metal',
    'judas priest'          => 'Metal',
    'sepultura'             => 'Metal',
    'lamb of god'           => 'Metal',
    'trivium'               => 'Metal',
    'as i lay dying'        => 'Metal',
    'killswitch engage'     => 'Metal',
    'parkway drive'         => 'Metal',

    // ======== PUNK ========
    'superman is dead'      => 'Punk',
    'sid'                   => 'Punk',  // Superman Is Dead
    'marjinal'              => 'Punk',
    'green day'             => 'Punk',
    'nofx'                  => 'Punk',
    'ramones'               => 'Punk',
    'sex pistols'           => 'Punk',
    'bad religion'          => 'Punk',
    'mxpx'                  => 'Punk',
    'anti-flag'             => 'Punk',
    'rise against'          => 'Punk',
    'lagizi'                => 'Punk',
    'profane'               => 'Punk',
    'rocket rockers'        => 'Pop Punk', // masuk pop punk

    // ======== POP PUNK ========
    'tipe-x'                => 'Pop Punk',
    'tipe x'                => 'Pop Punk',
    'the changcuters'       => 'Pop Punk',
    'pee wee gaskins'       => 'Pop Punk',
    'blink-182'             => 'Pop Punk',
    'sum 41'                => 'Pop Punk',
    'all time low'          => 'Pop Punk',
    'fall out boy'          => 'Pop Punk',
    'panic at the disco'    => 'Pop Punk',
    'neck deep'             => 'Pop Punk',
    'stand here alone'      => 'Pop Punk',
    'closehead'             => 'Pop Punk',
    'five minutes'          => 'Pop Punk',
    'endank soekamti'       => 'Pop Punk',
    'the rain'              => 'Pop Punk',
    'the rain ft. endank soekamti' => 'Pop Punk',

    // ======== EMO ========
    'beeswax'               => 'Emo',
    'alone at last'         => 'Emo',
    'killing me inside'     => 'Emo',
    'for revenge'           => 'Emo',
    'my chemical romance'   => 'Emo',
    'the used'              => 'Emo',
    'saosin'                => 'Emo',
    'paramore'              => 'Emo',
    'pierce the veil'       => 'Emo',
    'sleeping with sirens'  => 'Emo',
    'diary depresiku'       => 'Emo',
    'payung teduh'          => 'Emo',  // indie folk-emo
    'efek rumah kaca'       => 'Emo',
    'the fiction'           => 'Emo',
    'ten2five'              => 'Emo',

    // ======== SHOEGAZE ========
    'eastcape'              => 'Shoegaze',
    'colorcode'             => 'Shoegaze',
    'color code'            => 'Shoegaze',
    'slowdive'              => 'Shoegaze',
    'my bloody valentine'   => 'Shoegaze',
    'alvvays'               => 'Shoegaze',
    'luster'                => 'Shoegaze',
    'heals'                 => 'Shoegaze',
    'whirr'                 => 'Shoegaze',
    'nothing'               => 'Shoegaze',
    'beach house'           => 'Shoegaze',
    'cigarettes after sex'  => 'Shoegaze',
    'half·alive'            => 'Shoegaze',
    'meet me @ the altar'   => 'Shoegaze',
    'gleam'                 => 'Shoegaze',

    // ======== JAZZ ========
    'maliq'                 => 'Jazz',
    "maliq & d'essentials"  => 'Jazz',
    "maliq d'essentials"    => 'Jazz',
    'tulus'                 => 'Jazz',
    'ardhito pramono'       => 'Jazz',
    'ardhito'               => 'Jazz',
    'tompi'                 => 'Jazz',
    'yura yunita'           => 'Jazz',
    'monita tahalea'        => 'Jazz',
    'ify alyssa'            => 'Jazz',
    'ify alyssa ft aditya sofian' => 'Jazz',
    'billie holiday'        => 'Jazz',
    'miles davis'           => 'Jazz',
    'chet baker'            => 'Jazz',
    'frank sinatra'         => 'Jazz',
    'dean martin'           => 'Jazz',
    'norah jones'           => 'Jazz',
    'jazz'                  => 'Jazz',
    'the jazz'              => 'Jazz',
    'reza artamevia'        => 'Jazz',  // jazz pop
    'utha likumahuwa'       => 'Jazz',  // jazz indonesia

    // ======== R&B ========
    'afgan'                 => 'R&B',
    'raisa'                 => 'R&B',
    'rizky febian'          => 'R&B',
    'kunto aji'             => 'R&B',
    'glenn fredly'          => 'R&B',
    'ran'                   => 'R&B',
    'teza sumendra'         => 'R&B',
    'marion jola'           => 'R&B',
    'marion jola, rizky febian' => 'R&B',
    'yura yunita ft. glenn fredly' => 'R&B',
    'glenn fredly, tulus, and yovie widianto' => 'R&B',
    'diskoria'              => 'R&B',
    'diskoria, laleilmanino, eva celia' => 'R&B',
    'laleilmanino'          => 'R&B',
    'laleilmanino, dian sastrowardoyo' => 'R&B',
    'reza chandika, rendha rais, laleilmanino' => 'R&B',
    'rizky febian, mikha tambayong' => 'R&B',
    'gac'                   => 'R&B',
    'judika'                => 'R&B',  // R&B/soul
    'reza darmawangsa'      => 'R&B',
    'bruno mars'            => 'R&B',
    'the weeknd'            => 'R&B',
    'daniel caesar'         => 'R&B',
    'h.e.r.'                => 'R&B',
    'ella mai'              => 'R&B',
    'sza'                   => 'R&B',
    'anderson .paak'        => 'R&B',
    'giveon'                => 'R&B',

    // ======== ROCK ========
    'slank'                 => 'Rock',
    'dewa 19'               => 'Rock',
    'dewa19'                => 'Rock',
    'dewa'                  => 'Rock',
    'kotak'                 => 'Rock',
    'jamrud'                => 'Rock',
    'boomerang'             => 'Rock',
    'edane'                 => 'Rock',
    'gigi'                  => 'Rock',
    'sheila on 7'           => 'Rock',
    'sheila on7'            => 'Rock',
    'peterpan'              => 'Rock',
    'peterpan/noah'         => 'Rock',
    'peterpen'              => 'Rock',
    'noah'                  => 'Rock',
    'padi'                  => 'Rock',
    'ada band'              => 'Rock',
    'ada band feat gita gutawa' => 'Rock',
    'samsons'               => 'Rock',
    'ari lasso'             => 'Rock',
    'god bless'             => 'Rock',
    'queen'                 => 'Rock',
    'oasis'                 => 'Rock',
    'arctic monkeys'        => 'Rock',
    'radiohead'             => 'Rock',
    'muse'                  => 'Rock',
    'foo fighters'          => 'Rock',
    'nirvana'               => 'Rock',
    'linkin park'           => 'Rock',
    'coldplay'              => 'Rock',
    'feast'                 => 'Rock',
    'hindia'                => 'Rock',
    'iwan fals'             => 'Rock',
    'iwan fals ft noah'     => 'Rock',
    'nidji'                 => 'Rock',
    'd\'masiv'              => 'Rock',
    "d'masiv"               => 'Rock',
    "d'masiv feat pusakata" => 'Rock',
    'dmasiv feat. fiersa besari' => 'Rock',
    'fiersa besari'         => 'Rock',
    'feby putri feat. fiersa besari' => 'Rock',
    'barasuara'             => 'Rock',
    'naff'                  => 'Rock',
    'last child'            => 'Rock',
    'andra and the backbone' => 'Rock',
    'andra'                 => 'Rock',
    'cokelat'               => 'Rock',
    'drive'                 => 'Rock',
    'geisha'                => 'Rock',
    'armada'                => 'Rock',
    'kangen band'           => 'Rock',
    'repvblik'              => 'Rock',
    'letto'                 => 'Rock',
    'lyla'                  => 'Rock',
    'hijau daun'            => 'Rock',
    'govinda'               => 'Rock',
    'amigdala'              => 'Rock',
    'koes plus'             => 'Rock',
    'panbers'               => 'Rock',
    'once mekel'            => 'Rock',
    'd\'bagindas'           => 'Rock',
    "d'bagindas"            => 'Rock',
    'melly goeslaw ft. ari lasso' => 'Rock',
    '420'                   => 'Rock',  // rock band
    'firman siagian'        => 'Rock',
    'bondan prakoso'        => 'Rock',  // rock/hip-hop
    'bondan & fade2black'   => 'Rock',
    'bondan prakoso, fade2black' => 'Rock',
    'ungu'                  => 'Rock',  // rock
    'vierra'                => 'Rock',
    'vierratale'            => 'Rock',
    'jikustik'              => 'Rock',

    // ======== POP ========
    // Artis-artis yang genre utamanya Pop di Spotify
    'isyana sarasvati'      => 'Pop',
    'isnaya sarasvati'      => 'Pop',
    'raissa'                => 'Pop',
    'raissa anggiani'       => 'Pop',
    'andmesh'               => 'Pop',
    'andmesh kamaleng'      => 'Pop',
    'mahalini'              => 'Pop',
    'nuca'                  => 'Pop',
    'nuca x mahalini'       => 'Pop',
    'tiara andini'          => 'Pop',
    'tiara andini, arsy widianto' => 'Pop',
    'tiara andini (new) atau rosa(old)' => 'Pop',
    'arsy widianto, brisia jodie' => 'Pop',
    'brisia jodie'          => 'Pop',
    'keisya levronka'       => 'Pop',
    'lyodra'                => 'Pop',
    'nadin amizah'          => 'Pop',
    'maher zain'            => 'Pop',
    'mahen'                 => 'Pop',
    'juicy luicy'           => 'Pop',
    'budi doremi'           => 'Pop',
    'idgitaf'               => 'Pop',
    'dere'                  => 'Pop',
    'feby putri nc'         => 'Pop',
    'angga candra'          => 'Pop',
    'tri suaka'             => 'Pop',
    'nuca'                  => 'Pop',
    'eclat'                 => 'Pop',
    'alffy rev ft. farhad'  => 'Pop',
    'awdella'               => 'Pop',
    'adera'                 => 'Pop',
    'anggun'                => 'Pop',
    'anji'                  => 'Pop',
    'anneth'                => 'Pop',
    'ashanty'               => 'Pop',
    'astrid'                => 'Pop',
    'audy'                  => 'Pop',
    'bebi roomeo'           => 'Pop',
    'bunga citra lestari'   => 'Pop',
    'cakra khan'            => 'Pop',
    'chrisye'               => 'Pop',
    'citra scholastika'     => 'Pop',
    'citra  scholastika'    => 'Pop',
    'cjr'                   => 'Pop',
    'coboy junior'          => 'Pop',
    'ebit g ade'            => 'Pop',
    'ello'                  => 'Pop',
    'ello, barry, ipank, lala karmela' => 'Pop',
    'fatin'                 => 'Pop',
    'ghea'                  => 'Pop',
    'hanggini'              => 'Pop',
    'hanin dhiya'           => 'Pop',
    'hivi'                  => 'Pop',
    'hivi!'                 => 'Pop',
    'jkt48'                 => 'Pop',
    'jkt'                   => 'Pop',
    'kahitna'               => 'Pop',
    'maudy ayunda'          => 'Pop',
    'mawar de jongh'        => 'Pop',
    'mely goeslow'          => 'Pop',
    'mike mohede'           => 'Pop',
    'misellia'              => 'Pop',
    'naura ayu'             => 'Pop',
    'nike ardilla'          => 'Pop',
    'pasto'                 => 'Pop',
    'potret'                => 'Pop',
    'project pop'           => 'Pop',
    'quinn salman'          => 'Pop',
    'ratu'                  => 'Pop',
    'rosa'                  => 'Pop',
    'rossa'                 => 'Pop',
    'sind3ntosca'           => 'Pop',
    'smash'                 => 'Pop',
    'tangga'                => 'Pop',
    'the overtunes'         => 'Pop',
    'tommy j pisa'          => 'Pop',
    'vidi aldiano'          => 'Pop',
    'vina panduwinata'      => 'Pop',
    'virgoun'               => 'Pop',
    'virgoun, audy'         => 'Pop',
    'wonder boys'           => 'Pop',
    'yovie & nuno'          => 'Pop',
    'yovie and nuno'        => 'Pop',
    'yovie widianto'        => 'Pop',
    'ziva magnolya'         => 'Pop',
    'agnes monica'          => 'Pop',
    'celine ft nadya'       => 'Pop',
    'danar'                 => 'Pop',
    'ego'                   => 'Pop',
    'misellia'              => 'Pop',
    'vierratale'            => 'Pop',
];

// ===========================================================
// MAPPING KATA KUNCI DI JUDUL/LIRIK → GENRE (fallback)
// ===========================================================
$titleGenreMap = [
    'dangdut'   => 'Dangdut',
    'koplo'     => 'Dangdut',
    'metal'     => 'Metal',
    'hardcore'  => 'Metal',
    'punk'      => 'Punk',
    'emo'       => 'Emo',
    'jazz'      => 'Jazz',
    'shoegaze'  => 'Shoegaze',
    'pop punk'  => 'Pop Punk',
];

// Ambil semua lagu
$stmt = $pdo->query('SELECT id_song, judul_lagu, nama_artis, genre FROM songs');
$songs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$updated = 0;
$skipped = 0;
$byGenre = array_fill_keys(['Pop', 'Rock', 'Dangdut', 'Punk', 'Emo', 'Pop Punk', 'R&B', 'Jazz', 'Shoegaze', 'Metal'], 0);
$changes = [];

$updateStmt = $pdo->prepare('UPDATE songs SET genre = ? WHERE id_song = ?');

foreach ($songs as $song) {
    $artistLower = mb_strtolower(trim($song['nama_artis']));
    $titleLower  = mb_strtolower(trim($song['judul_lagu']));
    $newGenre    = null;

    // 1. Cek exact match di artis
    if (isset($artistGenreMap[$artistLower])) {
        $newGenre = $artistGenreMap[$artistLower];
    }

    // 2. Cek partial match di artis (artis mungkin punya feat/collab)
    if (!$newGenre) {
        foreach ($artistGenreMap as $artistKey => $genre) {
            if (strpos($artistLower, $artistKey) !== false && strlen($artistKey) > 4) {
                $newGenre = $genre;
                break;
            }
        }
    }

    // 3. Fallback: cek kata kunci di judul
    if (!$newGenre) {
        foreach ($titleGenreMap as $kw => $genre) {
            if (strpos($titleLower, $kw) !== false) {
                $newGenre = $genre;
                break;
            }
        }
    }

    // 4. Jika masih null, pertahankan genre lama
    if (!$newGenre) {
        $newGenre = $song['genre'];
        $skipped++;
    }

    // Update jika berbeda
    if ($newGenre !== $song['genre']) {
        $updateStmt->execute([$newGenre, $song['id_song']]);
        $changes[] = "[CHANGED] id={$song['id_song']} | {$song['nama_artis']} | {$song['genre']} → {$newGenre} | {$song['judul_lagu']}";
        $updated++;
    }

    if (isset($byGenre[$newGenre])) {
        $byGenre[$newGenre]++;
    } else {
        $byGenre['Pop']++; // default fallback
    }
}

// Tampilkan perubahan
if (!empty($changes)) {
    echo "PERUBAHAN GENRE:" . PHP_EOL;
    foreach ($changes as $c) {
        echo $c . PHP_EOL;
    }
    echo PHP_EOL;
}

echo "=== HASIL SYNC ===" . PHP_EOL;
echo "Total lagu    : " . count($songs) . PHP_EOL;
echo "Diupdate      : " . $updated . PHP_EOL;
echo "Tidak berubah : " . (count($songs) - $updated) . PHP_EOL . PHP_EOL;

echo "DISTRIBUSI GENRE BARU:" . PHP_EOL;
arsort($byGenre);
foreach ($byGenre as $g => $c) {
    $bar = str_repeat('█', min(50, intval($c / 3)));
    echo str_pad($g, 10) . " : " . str_pad($c, 4) . " $bar" . PHP_EOL;
}

// Hapus TF-IDF cache
$cacheFile = __DIR__ . '/dataset/tfidf_cache.json';
if (file_exists($cacheFile)) {
    unlink($cacheFile);
    echo PHP_EOL . "✓ TF-IDF cache dihapus (akan direbuild otomatis)" . PHP_EOL;
}

echo PHP_EOL . "✓ Sync selesai!" . PHP_EOL;

