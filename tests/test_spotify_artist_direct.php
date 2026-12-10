<?php
require_once __DIR__ . '/../app/Services/SpotifyService.php';

$spotify = new \App\Services\SpotifyService();
$token = $spotify->getAccessToken();

$ch = curl_init('https://api.spotify.com/v1/artists/06HL4z0CvFAxyc27GXpf02'); // Taylor Swift
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$data = json_decode(curl_exec($ch), true);
print_r($data);

