<?php
require_once __DIR__ . '/../app/Services/SpotifyService.php';

$s = new \App\Services\SpotifyService();
$res = $s->searchTrackByTitleArtist('Sial', 'Mahalini');
print_r($res);
