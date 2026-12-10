<?php
$f2 = 'C:/Users/meisy/.gemini/antigravity/brain/757030b2-0e01-4445-b731-8062fda91c5e/.user_uploaded/media_1794983873251_cbcbe1e6.csv';
$h = fopen($f2, 'r');
$header = fgetcsv($h);

$stopwords = [
    'dan', 'di', 'ke', 'dari', 'yang', 'ini', 'itu', 'untuk', 'pada', 'dengan', 'adalah',
    'ku', 'kau', 'aku', 'kamu', 'kita', 'dia', 'mereka', 'tak', 'tidak', 'ada',
    'the', 'and', 'to', 'of', 'a', 'in', 'is', 'it', 'you', 'that', 'he', 'was', 'for', 'on', 'are', 'as', 'with'
];
$stopwordsMap = array_flip($stopwords);

$allUnigrams = [];
$allBigrams = [];

$rowCount = 0;
while (($row = fgetcsv($h)) !== false) {
    $rowCount++;
    $text = $row[2] ?? ''; // full lyric
    $text = mb_strtolower($text, 'UTF-8');
    // Bersihkan tanda baca dan spasi berlebih
    $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
    $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);

    // Stopword removal & single-char removal
    $cleanWords = [];
    foreach ($words as $w) {
        if (mb_strlen($w) > 1 && !isset($stopwordsMap[$w])) {
            $cleanWords[] = $w;
            $allUnigrams[$w] = true;
        }
    }

    // Bi-gram generation: dua kata berurutan digabung
    // Wait, are bigrams formed from $words (original words) or $cleanWords (after stopword removal)?
    // The paper says:
    // "Sebagai ilustrasi, urutan kata 'hati patah rindu' setelah penghapusan stopword menghasilkan bi-gram 'hati patah' dan 'patah rindu'."
    // So bigrams are formed from $cleanWords!
    $count = count($cleanWords);
    for ($i = 0; $i < $count - 1; $i++) {
        $bg = $cleanWords[$i] . ' ' . $cleanWords[$i + 1];
        $allBigrams[$bg] = true;
    }
}
fclose($h);

echo "Total rows: $rowCount\n";
echo "Unique unigrams: " . count($allUnigrams) . "\n";
echo "Unique bigrams: " . count($allBigrams) . "\n";
echo "Total unique terms: " . (count($allUnigrams) + count($allBigrams)) . "\n";

