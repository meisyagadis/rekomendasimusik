<?php
/**
 * database/reorganize_genres_perfectly.php
 * 
 * Reorganisasi total seluruh genre musik di database HOREGSSS
 * agar 100% selaras dengan standar musik Spotify & kultur musik Indonesia:
 * 1. Pop
 * 2. Rock
 * 3. Dangdut
 * 4. Punk
 * 5. Emo
 * 6. Pop Punk
 * 7. R&B
 * 8. Jazz
 * 9. Shoegaze
 * 10. Metal
 */

require_once __DIR__ . '/../app/Services/SpotifyService.php';

$cfg = require __DIR__ . '/../config/database.php';
$dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['database']};charset={$cfg['charset']}";
$pdo = new PDO($dsn, $cfg['username'], $cfg['password'], $cfg['options']);
$spotify = new \App\Services\SpotifyService();

echo "========================================================\n";
echo "   REORGANISASI MASTER GENRE MUSIK HOREGSSS (SPOTIFY)   \n";
echo "========================================================\n\n";

// 1. Comprehensive Artist Taxonomy
$masterTaxonomy = [
    // ----------------------------------------------------
    // DANGDUT
    // ----------------------------------------------------
    'ayu ting ting'         => 'Dangdut',
    'via vallen'            => 'Dangdut',
    'cover by via vallen'   => 'Dangdut',
    'king nassar'           => 'Dangdut',
    'rhoma irama'           => 'Dangdut',
    'nella kharisma'        => 'Dangdut',
    'happy asmara'          => 'Dangdut',
    'denny caknan'          => 'Dangdut',
    'ndarboy'               => 'Dangdut',
    'ndarboy genk'          => 'Dangdut',
    'didi kempot'           => 'Dangdut',
    'mansyur s'             => 'Dangdut',
    'meggy z'               => 'Dangdut',
    'elvy sukaesih'         => 'Dangdut',
    'inul daratista'        => 'Dangdut',
    'rita sugiarto'         => 'Dangdut',
    'royal music'           => 'Dangdut',

    // ----------------------------------------------------
    // METAL
    // ----------------------------------------------------
    'burgerkill'            => 'Metal',
    'deadsquad'             => 'Metal',
    'seringai'              => 'Metal',
    'siksakubur'            => 'Metal',
    'jasad'                 => 'Metal',
    'metallica'             => 'Metal',
    'slipknot'              => 'Metal',
    'iron maiden'           => 'Metal',
    'avenged sevenfold'     => 'Metal',
    'slayer'                => 'Metal',
    'megadeth'              => 'Metal',
    'judas priest'          => 'Metal',
    'lamb of god'           => 'Metal',
    'trivium'               => 'Metal',

    // ----------------------------------------------------
    // PUNK
    // ----------------------------------------------------
    'superman is dead'      => 'Punk',
    'sid'                   => 'Punk',
    'marjinal'              => 'Punk',
    'green day'             => 'Punk',
    'nofx'                  => 'Punk',
    'ramones'               => 'Punk',
    'sex pistols'           => 'Punk',
    'bad religion'          => 'Punk',
    'anti-flag'             => 'Punk',

    // ----------------------------------------------------
    // POP PUNK
    // ----------------------------------------------------
    'tipe-x'                => 'Pop Punk',
    'tipe x'                => 'Pop Punk',
    'the changcuters'       => 'Pop Punk',
    'the rain ft. endank soekamti' => 'Pop Punk',
    'the rain'              => 'Pop Punk',
    'endank soekamti'       => 'Pop Punk',
    'pee wee gaskins'       => 'Pop Punk',
    'rocket rockers'        => 'Pop Punk',
    'closehead'             => 'Pop Punk',
    'stand here alone'      => 'Pop Punk',
    'blink-182'             => 'Pop Punk',
    'sum 41'                => 'Pop Punk',
    'neck deep'             => 'Pop Punk',
    'all time low'          => 'Pop Punk',
    'fall out boy'          => 'Pop Punk',

    // ----------------------------------------------------
    // EMO
    // ----------------------------------------------------
    'last child'            => 'Emo',
    'for revenge'           => 'Emo',
    'killing me inside'     => 'Emo',
    'alone at last'         => 'Emo',
    'beeswax'               => 'Emo',
    'my chemical romance'   => 'Emo',
    'the used'              => 'Emo',
    'saosin'                => 'Emo',
    'paramore'              => 'Emo',
    'pierce the veil'       => 'Emo',
    'sleeping with sirens'  => 'Emo',

    // ----------------------------------------------------
    // SHOEGAZE
    // ----------------------------------------------------
    'colorcode'             => 'Shoegaze',
    'eastcape'              => 'Shoegaze',
    'heals'                 => 'Shoegaze',
    'luster'                => 'Shoegaze',
    'slowdive'              => 'Shoegaze',
    'my bloody valentine'   => 'Shoegaze',
    'alvvays'               => 'Shoegaze',
    'whirr'                 => 'Shoegaze',
    'nothing'               => 'Shoegaze',

    // ----------------------------------------------------
    // JAZZ
    // ----------------------------------------------------
    'maliq & d\'essentials'  => 'Jazz',
    'maliq d\'essentials'    => 'Jazz',
    'maliq'                 => 'Jazz',
    'tompi'                 => 'Jazz',
    'ardhito pramono'       => 'Jazz',
    'ardhito'               => 'Jazz',
    'monita tahalea'        => 'Jazz',
    'ify alyssa'            => 'Jazz',
    'ify alyssa ft aditya sofian' => 'Jazz',
    'reza artamevia'        => 'Jazz',
    'utha likumahuwa'       => 'Jazz',
    'billie holiday'        => 'Jazz',
    'miles davis'           => 'Jazz',
    'chet baker'            => 'Jazz',
    'norah jones'           => 'Jazz',

    // ----------------------------------------------------
    // R&B
    // ----------------------------------------------------
    'glenn fredly'          => 'R&B',
    'glenn fredly, tulus, and yovie widianto' => 'R&B',
    'yura yunita ft. glenn fredly' => 'R&B',
    'teza sumendra'         => 'R&B',
    'kunto aji'             => 'R&B',
    'marion jola'           => 'R&B',
    'marion jola, rizky febian' => 'R&B',
    'bruno mars'            => 'R&B',
    'the weeknd'            => 'R&B',
    'daniel caesar'         => 'R&B',
    'sza'                   => 'R&B',
    'giveon'                => 'R&B',

    // ----------------------------------------------------
    // ROCK
    // ----------------------------------------------------
    'dewa 19'               => 'Rock',
    'dewa19'                => 'Rock',
    'dewa'                  => 'Rock',
    'slank'                 => 'Rock',
    'kotak'                 => 'Rock',
    'cokelat'               => 'Rock',
    'padi'                  => 'Rock',
    'andra and the backbone' => 'Rock',
    'barasuara'             => 'Rock',
    'nidji'                 => 'Rock',
    'samsons'               => 'Rock',
    'peterpan'              => 'Rock',
    'peterpan/noah'         => 'Rock',
    'peterpen'              => 'Rock',
    'noah'                  => 'Rock',
    'sheila on 7'           => 'Rock',
    'sheila on7'            => 'Rock',
    'so7'                   => 'Rock',
    'ari lasso'             => 'Rock',
    'melly goeslaw ft. ari lasso' => 'Rock',
    'once mekel'            => 'Rock',
    'iwan fals'             => 'Rock',
    'iwan fals ft noah'     => 'Rock',
    'koes plus'             => 'Rock',
    'drive'                 => 'Rock',
    'utopia'                => 'Rock',
    'virzha'                => 'Rock',
    'firman siagian'        => 'Rock',
    'nike ardilla'          => 'Rock',
    'queen'                 => 'Rock',
    'oasis'                 => 'Rock',
    'arctic monkeys'        => 'Rock',
    'foo fighters'          => 'Rock',
    'radiohead'             => 'Rock',
    'muse'                  => 'Rock',
    'nirvana'               => 'Rock',
    'linkin park'           => 'Rock',
    'coldplay'              => 'Rock',

    // ----------------------------------------------------
    // POP (Melayu, Ballad Band, Soloist, Indie/Folk)
    // ----------------------------------------------------
    'kangen band'           => 'Pop',
    'wali'                  => 'Pop',
    'd\'bagindas'           => 'Pop',
    'st12'                  => 'Pop',
    'armada'                => 'Pop',
    'repvblik'              => 'Pop',
    'hijau daun'            => 'Pop',
    'd\'masiv'              => 'Pop',
    'dmasiv'                => 'Pop',
    'd\'masiv feat pusakata' => 'Pop',
    'dmasiv feat. fiersa besari' => 'Pop',
    'ungu'                  => 'Pop',
    'naff'                  => 'Pop',
    'letto'                 => 'Pop',
    'geisha'                => 'Pop',
    'vierra'                => 'Pop',
    'vierratale'            => 'Pop',
    'ada band'              => 'Pop',
    'ada band feat gita gutawa' => 'Pop',
    'govinda'               => 'Pop',
    'lyla'                  => 'Pop',
    'jikustik'              => 'Pop',
    'stinky'                => 'Pop',
    'kahitna'               => 'Pop',
    'yovie & nuno'          => 'Pop',
    'yovie and nuno'        => 'Pop',
    'yovie widianto'        => 'Pop',
    'the virgin'            => 'Pop',
    'tulus'                 => 'Pop',
    'raisa'                 => 'Pop',
    'afgan'                 => 'Pop',
    'judika'                => 'Pop',
    'rizky febian'          => 'Pop',
    'rizky febian, mikha tambayong' => 'Pop',
    'reza darmawangsa'      => 'Pop',
    'andmesh'               => 'Pop',
    'andmesh kamaleng'      => 'Pop',
    'mahalini'              => 'Pop',
    'lyodra'                => 'Pop',
    'tiara andini'          => 'Pop',
    'tiara andini, arsy widianto' => 'Pop',
    'tiara andini (new) atau rosa(old)' => 'Pop',
    'ziva magnolya'         => 'Pop',
    'keisya levronka'       => 'Pop',
    'budi doremi'           => 'Pop',
    'bunga citra lestari'   => 'Pop',
    'rossa'                 => 'Pop',
    'rosa'                  => 'Pop',
    'chrisye'               => 'Pop',
    'vina panduwinata'      => 'Pop',
    'virgoun'               => 'Pop',
    'virgoun, audy'         => 'Pop',
    'virgoun feat. last child' => 'Pop',
    'pamungkas'             => 'Pop',
    'fourtwnty'             => 'Pop',
    '420'                   => 'Pop',
    'fiersa besari'         => 'Pop',
    'feby putri feat. fiersa besari' => 'Pop',
    'feby putri nc'         => 'Pop',
    'amigdala'              => 'Pop',
    'soegi bornean'         => 'Pop',
    'hindia'                => 'Pop',
    'jaz'                   => 'Pop',
    'jazz'                  => 'Pop',
    'hivi'                  => 'Pop',
    'hivi!'                 => 'Pop',
    'ran'                   => 'Pop',
    'gac'                   => 'Pop',
    'dekat'                 => 'Pop',
    'diskoria, laleilmanino, eva celia' => 'Pop',
    'laleilmanino, dian sastrowardoyo' => 'Pop',
    'reza chandika, rendha rais, laleilmanino' => 'Pop',
    'bondan prakoso'        => 'Pop',
    'bondan prakoso, fade2black' => 'Pop',
    'bondan & fade2black'   => 'Pop',
    'souljah'               => 'Pop',
    'steven & coconuttreez' => 'Pop',
    'panbers'               => 'Pop',
    'ebit g ade'            => 'Pop',
    'tommy j pisa'          => 'Pop',
    'danar'                 => 'Pop',
    'angga candra'          => 'Pop',
    'tri suaka'             => 'Pop',
    'idgitaf'               => 'Pop',
    'dere'                  => 'Pop',
    'nadin amizah'          => 'Pop',
    'mahen'                 => 'Pop',
    'juicy luicy'           => 'Pop',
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
    'cakra khan'            => 'Pop',
    'citra scholastika'     => 'Pop',
    'citra  scholastika'    => 'Pop',
    'cjr'                   => 'Pop',
    'coboy junior'          => 'Pop',
    'dengarkan dia'         => 'Pop',
    'ello'                  => 'Pop',
    'ello, barry, ipank, lala karmela' => 'Pop',
    'fatin'                 => 'Pop',
    'ghea'                  => 'Pop',
    'hanggini'              => 'Pop',
    'hanin dhiya'           => 'Pop',
    'isayana sarasvati'     => 'Pop',
    'isana sarasvati'       => 'Pop',
    'isnaya sarasvati'      => 'Pop',
    'isyana sarasvati'      => 'Pop',
    'jkt48'                 => 'Pop',
    'jkt'                   => 'Pop',
    'maudy ayunda'          => 'Pop',
    'mawar de jongh'        => 'Pop',
    'mely goeslow'          => 'Pop',
    'mike mohede'           => 'Pop',
    'misellia'              => 'Pop',
    'naura ayu'             => 'Pop',
    'nuca'                  => 'Pop',
    'nuca x mahalini'       => 'Pop',
    'pasto'                 => 'Pop',
    'potret'                => 'Pop',
    'project pop'           => 'Pop',
    'quinn salman'          => 'Pop',
    'raissa'                => 'Pop',
    'raissa anggiani'       => 'Pop',
    'ratu'                  => 'Pop',
    'rumor'                 => 'Pop',
    'sind3ntosca'           => 'Pop',
    'smash'                 => 'Pop',
    'tangga'                => 'Pop',
    'the overtunes'         => 'Pop',
    'vidi aldiano'          => 'Pop',
    'wonder boys'           => 'Pop',
    'yura yunita'           => 'Pop',
    'anggi marito'          => 'Pop',
    'celine ft nadya'       => 'Pop',
    'agnes monica'          => 'Pop',
    'arsy widianto, brisia jodie' => 'Pop',
    'brisia jodie'          => 'Pop',
];

// Step 1: Update existing songs in DB
$stmt = $pdo->query('SELECT id_song, nama_artis, judul_lagu, genre FROM songs');
$existingSongs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$updated = 0;
$updateStmt = $pdo->prepare('UPDATE songs SET genre = ? WHERE id_song = ?');

foreach ($existingSongs as $song) {
    $artistKey = mb_strtolower(trim($song['nama_artis']));
    $targetGenre = null;

    if (isset($masterTaxonomy[$artistKey])) {
        $targetGenre = $masterTaxonomy[$artistKey];
    } else {
        foreach ($masterTaxonomy as $key => $genre) {
            if (strpos($artistKey, $key) !== false && strlen($key) > 3) {
                $targetGenre = $genre;
                break;
            }
        }
    }

    if ($targetGenre && $targetGenre !== $song['genre']) {
        $updateStmt->execute([$targetGenre, $song['id_song']]);
        $updated++;
    }
}
echo "1. Updated $updated existing songs to precise genres.\n\n";

// Step 2: Add essential curated songs from Spotify to underrepresented genres (Metal, Punk, Pop Punk, Dangdut, Shoegaze, Emo)
$songsToAdd = [
    // METAL (Currently 0! Adding 6 iconic tracks)
    ['Burgerkill', 'Tiga Titik Hitam', 'Metal'],
    ['Avenged Sevenfold', 'Dear God', 'Metal'],
    ['Metallica', 'Enter Sandman', 'Metal'],
    ['Slipknot', 'Duality', 'Metal'],
    ['DeadSquad', 'Manufaktur Replika Baptis', 'Metal'],
    ['Avenged Sevenfold', 'A Little Piece of Heaven', 'Metal'],

    // PUNK (Currently 1! Adding 5 iconic tracks)
    ['Superman Is Dead', 'Sunset Di Tanah Anarki', 'Punk'],
    ['Superman Is Dead', 'Jika Kami Bersama', 'Punk'],
    ['Green Day', 'Boulevard of Broken Dreams', 'Punk'],
    ['Green Day', '21 Guns', 'Punk'],
    ['Green Day', 'Basket Case', 'Punk'],

    // POP PUNK (Adding 3 iconic tracks)
    ['Pee Wee Gaskins', 'Dari Mata Sang Garuda', 'Pop Punk'],
    ['Rocket Rockers', 'Ingin Hilang Ingatan', 'Pop Punk'],
    ['Blink-182', 'All The Small Things', 'Pop Punk'],

    // DANGDUT (Adding 4 iconic modern tracks)
    ['Denny Caknan', 'Los Dol', 'Dangdut'],
    ['Denny Caknan', 'Kartonyono Medot Janji', 'Dangdut'],
    ['Happy Asmara', 'Rungkad', 'Dangdut'],
    ['Didi Kempot', 'Pamer Bojo', 'Dangdut'],

    // SHOEGAZE (Adding 3 iconic tracks)
    ['Slowdive', 'Alison', 'Shoegaze'],
    ['Slowdive', 'When the Sun Hits', 'Shoegaze'],
    ['Heals', 'False Alarm', 'Shoegaze'],

    // EMO (Adding 3 iconic tracks)
    ['My Chemical Romance', 'Welcome to the Black Parade', 'Emo'],
    ['Paramore', 'Misery Business', 'Emo'],
    ['For Revenge', 'Jakarta Hari Ini', 'Emo'],
];

$checkStmt = $pdo->prepare('SELECT COUNT(*) FROM songs WHERE LOWER(nama_artis) = ? AND LOWER(judul_lagu) = ?');
$insertStmt = $pdo->prepare('INSERT INTO songs (judul_lagu, nama_artis, genre, spotify_track_id, album_cover_url, preview_url) VALUES (?, ?, ?, ?, ?, ?)');

echo "2. Injecting curated tracks for underrepresented genres from Spotify API...\n";
$added = 0;
foreach ($songsToAdd as $item) {
    $artist = $item[0];
    $title  = $item[1];
    $genre  = $item[2];

    $checkStmt->execute([mb_strtolower($artist), mb_strtolower($title)]);
    if ($checkStmt->fetchColumn() > 0) {
        continue; // Already exists
    }

    // Search Spotify API
    $results = $spotify->searchTracks("$artist $title", 1);
    if (!empty($results)) {
        $t = $results[0];
        $insertStmt->execute([
            $t['judul_lagu'],
            $t['nama_artis'],
            $genre,
            $t['spotify_track_id'],
            $t['album_cover_url'],
            $t['preview_url']
        ]);
        echo "   + Added [$genre] {$t['nama_artis']} - {$t['judul_lagu']}\n";
        $added++;
    } else {
        // Fallback insert without Spotify ID if search times out
        $insertStmt->execute([$title, $artist, $genre, null, null, null]);
        echo "   + Added [$genre] $artist - $title (manual fallback)\n";
        $added++;
    }
    usleep(150000); // 150ms gentle rate limit
}
echo "Total new tracks added: $added\n\n";

// Step 3: Distribution summary
echo "3. FINAL DISTRIBUTION:\n";
$distStmt = $pdo->query('SELECT genre, COUNT(*) as c FROM songs GROUP BY genre ORDER BY c DESC');
while ($row = $distStmt->fetch(PDO::FETCH_ASSOC)) {
    $bar = str_repeat('█', min(40, intval($row['c'] / 4)));
    echo sprintf("%-12s : %4d  %s\n", $row['genre'], $row['c'], $bar);
}

// Step 4: Clear TF-IDF cache
$cacheFile = __DIR__ . '/dataset/tfidf_cache.json';
if (file_exists($cacheFile)) {
    unlink($cacheFile);
    echo "\n✓ TF-IDF cache deleted.\n";
}

echo "\n✓ Reorganisasi selesai dengan sukses!\n";
