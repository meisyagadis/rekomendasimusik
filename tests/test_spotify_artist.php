<?php
require_once __DIR__ . '/../app/Services/SpotifyService.php';

$spotify = new \App\Services\SpotifyService();
$token = $spotify->getAccessToken();

$ch = curl_init('https://api.spotify.com/v1/search?q=Beeswax&type=artist&limit=1');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$res = json_decode(curl_exec($ch), true);
print_r($res['artists']['items'][0] ?? null);

