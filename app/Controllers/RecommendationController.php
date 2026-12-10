<?php
// app/Controllers/RecommendationController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Rating;
use App\Models\Song;
use App\Services\RecommendationService;

class RecommendationController extends Controller
{
    public function index()
    {
        $user = auth_user();
        $userId = $user['id_user'];

        // Ambil parameter mood (jika ada)
        $moodParam = trim($_GET['mood'] ?? '');
        $allowedMoods = ['bahagia', 'sedih', 'marah', 'takut'];
        $activeMood = in_array(mb_strtolower($moodParam), $allowedMoods) ? mb_strtolower($moodParam) : null;

        $service = new RecommendationService();
        $rec = $service->getRecommendations($userId, 20, $activeMood);

        // Pasangkan status rating pengguna
        $songIds = array_column($rec['items'], 'id_song');
        $ratedSongs = Song::getByIdsWithUserRating($songIds, $userId);
        $ratingMap = [];
        foreach ($ratedSongs as $rs) {
            $ratingMap[$rs['id_song']] = $rs['rating_saya'];
        }

        foreach ($rec['items'] as &$item) {
            $item['rating_saya'] = $ratingMap[$item['id_song']] ?? null;
        }
        unset($item);

        $this->view('user.recommendations', [
            'title' => 'Rekomendasi Spesial Untukmu — HOREGSSS',
            'items' => $rec['items'],
            'mode' => $rec['mode'],
            'activeMood' => $activeMood
        ]);
    }
}
