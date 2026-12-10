<?php
$cfg = require __DIR__ . '/../config/database.php';
$pdo = new PDO("mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['database']}", $cfg['username'], $cfg['password']);

// Map of ID => [correct_artis, correct_judul]
$fixes = [
    63  => ['Peterpan', 'Yang Terdalam'],
    91  => ['Rizky Febian', 'Hingga Tua Bersama'],
    92  => ['Tiara Andini', 'Usai'],
    93  => ['Bunga Citra Lestari', 'Kecewa'],
    94  => ['Anggi Marito', 'Tak Segampang Itu'],
    96  => ['Lyodra', 'Ego'],
    97  => ['Fourtwnty', 'Fana Merah Jambu'],
    98  => ['Hivi!', 'Orang Ke 3'],
    99  => ['Afgan', 'Jodoh Pasti Bertemu'],
    100 => ['Gac', 'Bahagia'],
    133 => ['Jaz', 'Teman Bahagia'],
    148 => ['Jaz', 'Dari Mata'],
    331 => ['Virgoun', 'Surat Cinta Untuk Starla'],
    332 => ['Noah', 'Yang Terdalam'],
    333 => ['Last Child', 'Diary Depresiku'],
    334 => ['Virgoun', 'Orang Yang Sama'],
    335 => ['Vidi Aldiano', 'Status Palsu'],
    336 => ['Virgoun Feat. Last Child', 'Maha Pemilik Hati'],
    337 => ['Pamungkas', 'Kenangan Manis'],
    338 => ['Noah', 'Kota Mati'],
    339 => ['Noah', 'Wanitaku'],
    340 => ['Noah', 'Khayalan Tingkat Tinggi'],
];

$stmt = $pdo->prepare("UPDATE songs SET nama_artis = ?, judul_lagu = ? WHERE id_song = ?");
$count = 0;
foreach ($fixes as $id => $data) {
    $stmt->execute([$data[0], $data[1], $id]);
    echo "Fixed ID $id: {$data[0]} - {$data[1]}\n";
    $count++;
}
echo "\nTotal fixed: $count songs!\n";

