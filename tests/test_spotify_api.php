<?php
// tests/test_spotify_api.php

require_once __DIR__ . '/../app/Services/SpotifyService.php';

use App\Services\SpotifyService;

echo "=== Menguji Koneksi Handshake ke Spotify Web API ===\n";

$spotify = new SpotifyService();

if (!$spotify->isConfigured()) {
    echo "ERROR: Kredensial belum terkonfigurasi!\n";
    exit(1);
}

echo "1. Melakukan Autentikasi OAuth Client Credentials... ";
$token = $spotify->getAccessToken();

if ($token) {
    echo "BERHASIL!\n";
    echo "   Access Token Spotify diperoleh (Awalan: " . substr($token, 0, 20) . "...)\n\n";

    echo "2. Menguji Pengambilan Metadata Track (Blinding Lights: 0VjIjW4GlUZAMYd2vXMi3b)... \n";
    $metadata = $spotify->getTrackMetadata('0VjIjW4GlUZAMYd2vXMi3b');

    if ($metadata) {
        echo "   Judul Lagu : " . $metadata['judul_lagu'] . "\n";
        echo "   Nama Artis : " . $metadata['nama_artis'] . "\n";
        echo "   Cover Album: " . ($metadata['album_cover_url'] ?? 'Tidak ada') . "\n";
        echo "   Preview URL: " . ($metadata['preview_url'] ?? 'Null (Menggunakan Spotify Embed Player)') . "\n\n";
        echo "=== SPOTIFY WEB API RESMI AKTIF & 100% TERHUBUNG! ===\n";
    } else {
        echo "   Gagal mengambil detail track.\n";
    }
} else {
    echo "GAGAL! Periksa kembali Client ID atau Client Secret.\n";
}
