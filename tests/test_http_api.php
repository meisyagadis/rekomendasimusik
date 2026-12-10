<?php
// tests/test_http_api.php

$url = 'http://127.0.0.1/rekomendasimusik/api/songs';
$res = @file_get_contents($url);

if ($res === false) {
    echo "ERROR_CONNECT: Gagal menghubungi $url\n";
    print_r(error_get_last());
} else {
    echo "SUCCESS_CONNECT: " . substr($res, 0, 100) . "...\n";
}
